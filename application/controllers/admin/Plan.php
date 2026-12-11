<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Plan extends CI_Controller
{
    private $admin;
    private $userId;

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Plan_model');
        $this->config->load('razorpay');

        $this->admin = $this->session->userdata('admin');
        if (!$this->admin) {
            redirect(site_url('admin/login'));
        }

        if ((int) ($this->admin['role'] ?? 2) !== 2) {
            redirect(site_url('super-admin/dashboard'));
        }

        $this->userId = (int) (is_array($this->admin) ? ($this->admin['id'] ?? 0) : 0);
        if ($this->userId <= 0) {
            redirect(site_url('admin/login'));
        }
    }

    private function writePlanFlowLog($stage, $message, $context = [], $level = 'info')
    {
        $line = '[' . date('Y-m-d H:i:s') . '] [WEB][' . strtoupper(trim((string) $stage)) . '] ' . $message;
        if (!empty($context) && is_array($context)) {
            $encoded = json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            if ($encoded !== false) {
                $line .= ' | ' . $encoded;
            }
        }
        try {
            $logDir = APPPATH . 'logs/';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0755, true);
            }
            $logFile = $logDir . 'plan_payment_flow-' . date('Y-m-d') . '.php';
            $prefix = !file_exists($logFile)
                ? "<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>\n\n"
                : '';
            @file_put_contents($logFile, $prefix . $line . "\n", FILE_APPEND | LOCK_EX);
        } catch (\Throwable $e) {
            log_message($level === 'error' ? 'error' : 'info', $line);
        }
    }

    private function getRequestPayload()
    {
        $raw = (string) file_get_contents('php://input');
        $decoded = $raw !== '' ? json_decode($raw, true) : null;
        if (is_array($decoded)) {
            return $decoded;
        }
        return is_array($_POST) ? $_POST : [];
    }

    private function wantsJsonResponse()
    {
        $accept = strtolower((string) $this->input->get_request_header('Accept', true));
        return $this->input->is_ajax_request() || strpos($accept, 'application/json') !== false;
    }

    private function syncAdminSessionPlanState($planSummary)
    {
        $admin = $this->session->userdata('admin');
        if (!is_array($admin)) {
            return;
        }

        $isExpired   = !empty($planSummary['is_expired']);
        $hasPaidPlan = !empty($planSummary['has_active_paid_plan']);

        $admin['plan_expired']    = $isExpired;
        $admin['has_active_plan'] = $hasPaidPlan;
        $this->session->set_userdata('admin', $admin);
        $this->admin = $admin;

        if (!$isExpired) {
            setcookie(
                $this->config->item('sess_cookie_name'),
                $this->session->session_id,
                time() + (30 * 24 * 60 * 60),
                '/',
                '',
                false,
                true
            );
        }
    }

    private function fetchRazorpayCapturedPaymentForOrder($razorpayOrderId, $preferredPaymentId = '')
    {
        $razorpayOrderId    = trim((string) $razorpayOrderId);
        $preferredPaymentId = trim((string) $preferredPaymentId);
        $keyId              = trim((string) config_item('razorpay_key_id'));
        $keySecret          = trim((string) config_item('razorpay_key_secret'));

        if ($razorpayOrderId === '' || $keyId === '' || $keySecret === '' || !function_exists('curl_init')) {
            return null;
        }

        $res = $this->razorpayApiRequest(
            'GET',
            'https://api.razorpay.com/v1/orders/' . rawurlencode($razorpayOrderId) . '/payments',
            [],
            $keyId,
            $keySecret,
            'Unable to inspect Razorpay order payments.'
        );

        if (empty($res['status']) || empty($res['data']['items']) || !is_array($res['data']['items'])) {
            return null;
        }

        $capturedMatch = null;
        $firstCaptured = null;

        foreach ($res['data']['items'] as $item) {
            if (!is_array($item)) {
                continue;
            }
            $payId     = trim((string) ($item['id'] ?? ''));
            $payStatus = strtolower(trim((string) ($item['status'] ?? '')));
            if ($payStatus === 'captured') {
                if ($firstCaptured === null) {
                    $firstCaptured = $item;
                }
                if ($preferredPaymentId !== '' && $payId === $preferredPaymentId) {
                    $capturedMatch = $item;
                }
            }
        }

        return $capturedMatch ?: $firstCaptured;
    }

    private function reconcilePendingPayments($specificOrderId = '', $preferredPaymentId = '')
    {
        $specificOrderId = trim((string) $specificOrderId);
        $orders = [];

        if ($specificOrderId !== '') {
            $order = $this->Plan_model->get_payment_order($this->userId, $specificOrderId);
            if ($order) {
                $orders[] = $order;
            }
        } else {
            $orders = $this->Plan_model->get_recent_pending_payment_orders($this->userId, 24, 3);
        }

        $result = [
            'activated'    => false,
            'already_paid' => false,
            'error'        => '',
            'order_id'     => '',
            'payment_id'   => '',
        ];

        foreach ($orders as $order) {
            $orderId = trim((string) ($order->razorpay_order_id ?? ''));
            if ($orderId === '') {
                continue;
            }
            if ((string) ($order->status ?? '') === 'paid') {
                $result['already_paid'] = true;
                $result['order_id']     = $orderId;
                continue;
            }

            $capturedPayment = $this->fetchRazorpayCapturedPaymentForOrder($orderId, $preferredPaymentId);
            if (!$capturedPayment || empty($capturedPayment['id'])) {
                continue;
            }

            $capturedPaymentId = (string) $capturedPayment['id'];
            $saved = $this->Plan_model->complete_payment_and_activate_plan(
                $this->userId,
                (int) $order->id,
                [
                    'razorpay_payment_id'       => $capturedPaymentId,
                    'razorpay_order_id'         => $orderId,
                    'razorpay_signature'        => 'verified_via_razorpay_api_web',
                    'razorpay_payment_snapshot' => $capturedPayment,
                    'source'                    => 'web_reconcile',
                ]
            );

            if ($saved) {
                $this->writePlanFlowLog('WEB_RECONCILE_OK', 'Recovered captured payment and activated plan', [
                    'user_id'             => $this->userId,
                    'razorpay_order_id'   => $orderId,
                    'razorpay_payment_id' => $capturedPaymentId,
                ]);
                $result['activated']  = true;
                $result['order_id']   = $orderId;
                $result['payment_id'] = $capturedPaymentId;
                return $result;
            }

            $result['error'] = $this->Plan_model->get_last_error();
        }

        return $result;
    }

    public function index()
    {
        try {
            $reconcile = $this->reconcilePendingPayments();
            if (!empty($reconcile['activated']) && !$this->session->flashdata('success')) {
                $freshSummary = $this->Plan_model->get_plan_summary($this->userId);
                $this->session->set_flashdata(
                    'success',
                    ($freshSummary['plan_name'] ?? 'Subscription Plan') . ' payment confirmed and activated successfully!'
                );
            }
        } catch (\Throwable $e) {
            $this->writePlanFlowLog('WEB_INDEX_RECONCILE_ERR', $e->getMessage(), ['user_id' => $this->userId], 'error');
        }

        $planSummary = $this->Plan_model->get_plan_summary($this->userId);
        $this->syncAdminSessionPlanState($planSummary);

        $data['plans']                 = $this->Plan_model->get_plan_catalog();
        $data['plan_summary']          = $planSummary;
        $data['user']                  = $this->db->get_where('users', ['id' => $this->userId])->row();
        $data['razorpay_key_id']       = (string) config_item('razorpay_key_id');
        $data['razorpay_company_name'] = (string) (config_item('razorpay_company_name') ?: 'FilterBook');
        $data['razorpay_logo_url']     = (string) config_item('razorpay_logo_url');
        $data['razorpay_theme_color']  = (string) (config_item('razorpay_theme_color') ?: '#0B5CAD');

        $this->load->view('admin/header');
        $this->load->view('admin/plan', $data);
        $this->load->view('admin/footer');
    }

    public function activate($planCode = '')
    {
        $planCode = trim((string) $planCode);
        if ($planCode === '') {
            show_404();
        }

        $catalog = $this->Plan_model->get_plan_catalog();
        $targetPlan = $catalog[$planCode] ?? null;

        if (!$targetPlan || (float) ($targetPlan['price'] ?? 0) > 0) {
            $this->session->set_flashdata('error', 'Please complete Razorpay payment to activate this paid plan.');
            redirect(site_url('admin/plan'));
            return;
        }

        $activated = $this->Plan_model->activate_plan($this->userId, $planCode);

        if ($activated) {
            $summary = $this->Plan_model->get_plan_summary($this->userId);
            $this->syncAdminSessionPlanState($summary);
            $this->session->set_flashdata('success', ($summary['plan_name'] ?? 'Plan') . ' activated successfully.');
        } else {
            $blockMessage = $this->Plan_model->get_plan_change_block_message($this->userId);
            $this->session->set_flashdata('error', $blockMessage !== '' ? $blockMessage : 'Unable to activate the selected plan.');
        }

        redirect(site_url('admin/plan'));
    }

    public function create_order()
    {
        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) !== 'POST') {
            return $this->jsonResponse(['status' => false, 'message' => 'Invalid request method.'], 405);
        }

        $keyId     = trim((string) config_item('razorpay_key_id'));
        $keySecret = trim((string) config_item('razorpay_key_secret'));
        $currency  = trim((string) (config_item('razorpay_currency') ?: 'INR'));

        if ($keyId === '' || $keySecret === '') {
            return $this->jsonResponse([
                'status'  => false,
                'message' => 'Razorpay keys are missing on server.',
            ], 500);
        }

        // First check if user already has a captured pending payment waiting reconciliation
        $preReconcile = $this->reconcilePendingPayments();
        if (!empty($preReconcile['activated'])) {
            $summary = $this->Plan_model->get_plan_summary($this->userId);
            $this->syncAdminSessionPlanState($summary);
            return $this->jsonResponse([
                'status'         => true,
                'plan_activated' => true,
                'message'        => ($summary['plan_name'] ?? 'Plan') . ' was already paid and is now active!',
                'redirect_url'   => site_url('admin/plan'),
            ]);
        }

        if (!$this->Plan_model->can_activate_plan($this->userId)) {
            return $this->jsonResponse([
                'status'  => false,
                'message' => $this->Plan_model->get_plan_change_block_message($this->userId),
            ], 422);
        }

        $payload       = $this->getRequestPayload();
        $planCode      = trim((string) ($payload['plan_code'] ?? $this->input->post('plan_code', true)));
        $plan          = $this->Plan_model->get_checkout_plan($planCode);
        $displayAmount = $this->getPayableAmount($plan);

        if (!$plan || $displayAmount <= 0) {
            return $this->jsonResponse(['status' => false, 'message' => 'Selected plan is not available.'], 422);
        }

        $receipt = 'plan_w_' . $this->userId . '_' . time();
        $orderPayload = [
            'amount'   => (int) round($displayAmount * 100),
            'currency' => $currency !== '' ? $currency : 'INR',
            'receipt'  => $receipt,
            'notes'    => [
                'user_id'   => (string) $this->userId,
                'plan_code' => (string) $plan['code'],
                'plan_name' => (string) $plan['name'],
                'source'    => 'web_admin',
            ],
        ];

        $gatewayResponse = $this->createRazorpayOrder($orderPayload, $keyId, $keySecret);
        if (empty($gatewayResponse['status'])) {
            $this->writePlanFlowLog('WEB_CREATE_ORDER_ERR', 'Razorpay order creation failed', [
                'user_id'   => $this->userId,
                'plan_code' => $planCode,
                'error'     => $gatewayResponse['message'] ?? '',
            ], 'error');
            return $this->jsonResponse([
                'status'  => false,
                'message' => (string) ($gatewayResponse['message'] ?? 'Unable to create Razorpay order.'),
            ], 502);
        }

        $paymentOrder = $this->Plan_model->create_payment_order($this->userId, $plan, $gatewayResponse['data']);
        if (!$paymentOrder) {
            return $this->jsonResponse([
                'status'  => false,
                'message' => $this->Plan_model->get_last_error() ?: 'Unable to save payment order.',
            ], 500);
        }

        $userRow = $this->db->get_where('users', ['id' => $this->userId])->row();
        $rawPhone = preg_replace('/\D+/', '', (string) ($userRow->mobile ?? ($this->admin['phone'] ?? '')));
        if (strlen($rawPhone) > 10) {
            $rawPhone = substr($rawPhone, -10);
        }

        return $this->jsonResponse([
            'status'  => true,
            'message' => 'Order created successfully.',
            'order'   => $gatewayResponse['data'],
            'plan'    => [
                'code'        => $plan['code'],
                'name'        => $plan['name'],
                'price'       => $displayAmount,
                'price_label' => '₹' . number_format($displayAmount, 0),
            ],
            'prefill' => [
                'name'    => (string) ($userRow->name ?? ($this->admin['name'] ?? '')),
                'email'   => (string) ($userRow->email ?? ($this->admin['email'] ?? '')),
                'contact' => $rawPhone,
            ],
        ]);
    }

    public function verify_payment()
    {
        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) !== 'POST') {
            show_404();
        }

        $input             = $this->getRequestPayload();
        $wantsJson         = $this->wantsJsonResponse();
        $keySecret         = trim((string) config_item('razorpay_key_secret'));
        $razorpayPaymentId = trim((string) ($input['razorpay_payment_id'] ?? $this->input->post('razorpay_payment_id', true)));
        $razorpayOrderId   = trim((string) ($input['razorpay_order_id'] ?? $this->input->post('razorpay_order_id', true)));
        $razorpaySignature = trim((string) ($input['razorpay_signature'] ?? $this->input->post('razorpay_signature', true)));

        $failResponse = function ($message, $status = 422) use ($wantsJson) {
            if ($wantsJson) {
                return $this->jsonResponse(['status' => false, 'message' => $message], $status);
            }
            $this->session->set_flashdata('error', $message);
            redirect(site_url('admin/plan'));
        };

        if ($keySecret === '' || $razorpayPaymentId === '' || $razorpayOrderId === '' || $razorpaySignature === '') {
            return $failResponse('Payment verification failed because required payment details were missing.', 422);
        }

        $paymentOrder = $this->Plan_model->get_payment_order($this->userId, $razorpayOrderId);
        if (!$paymentOrder) {
            return $failResponse('Payment order not found for verification.', 404);
        }

        if ((string) ($paymentOrder->status ?? '') === 'paid') {
            $summary = $this->Plan_model->get_plan_summary($this->userId);
            $this->syncAdminSessionPlanState($summary);
            $msg = ($summary['plan_name'] ?? 'Plan') . ' is active!';
            if ($wantsJson) {
                return $this->jsonResponse([
                    'status'         => true,
                    'plan_activated' => true,
                    'message'        => $msg,
                    'plan_summary'   => $summary,
                    'redirect_url'   => site_url('admin/plan'),
                ]);
            }
            $this->session->set_flashdata('success', $msg);
            redirect(site_url('admin/plan'));
            return;
        }

        $generatedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $keySecret);
        if (!hash_equals($generatedSignature, $razorpaySignature)) {
            // Double-check Razorpay API directly before failing in case signature payload differed
            $reconcile = $this->reconcilePendingPayments($razorpayOrderId, $razorpayPaymentId);
            if (!empty($reconcile['activated'])) {
                $summary = $this->Plan_model->get_plan_summary($this->userId);
                $this->syncAdminSessionPlanState($summary);
                $msg = ($summary['plan_name'] ?? 'Plan') . ' activated successfully after payment.';
                if ($wantsJson) {
                    return $this->jsonResponse([
                        'status'         => true,
                        'plan_activated' => true,
                        'message'        => $msg,
                        'plan_summary'   => $summary,
                        'redirect_url'   => site_url('admin/plan'),
                    ]);
                }
                $this->session->set_flashdata('success', $msg);
                redirect(site_url('admin/plan'));
                return;
            }

            $this->Plan_model->mark_payment_failed((int) $paymentOrder->id, $input ?: []);
            $this->writePlanFlowLog('WEB_VERIFY_SIG_ERR', 'Razorpay signature mismatch', [
                'user_id'             => $this->userId,
                'razorpay_order_id'   => $razorpayOrderId,
                'razorpay_payment_id' => $razorpayPaymentId,
            ], 'error');
            return $failResponse('Payment signature verification failed. Please contact support if amount was debited.', 422);
        }

        $saved = $this->Plan_model->complete_payment_and_activate_plan($this->userId, (int) $paymentOrder->id, [
            'razorpay_payment_id' => $razorpayPaymentId,
            'razorpay_order_id'   => $razorpayOrderId,
            'razorpay_signature'  => $razorpaySignature,
            'source'              => 'web_verify',
        ]);

        if (!$saved) {
            $errMsg = $this->Plan_model->get_last_error() ?: 'Payment was received, but the plan could not be activated.';
            $this->writePlanFlowLog('WEB_VERIFY_ACTIVATE_ERR', $errMsg, [
                'user_id'             => $this->userId,
                'razorpay_order_id'   => $razorpayOrderId,
                'razorpay_payment_id' => $razorpayPaymentId,
            ], 'error');
            return $failResponse($errMsg, 500);
        }

        $summary = $this->Plan_model->get_plan_summary($this->userId);
        $this->syncAdminSessionPlanState($summary);

        $this->writePlanFlowLog('WEB_VERIFY_OK', 'Web payment verified and plan activated', [
            'user_id'             => $this->userId,
            'razorpay_order_id'   => $razorpayOrderId,
            'razorpay_payment_id' => $razorpayPaymentId,
            'plan_name'           => $summary['plan_name'] ?? '',
        ]);

        $successMessage = ($summary['plan_name'] ?? 'Subscription Plan') . ' activated successfully after payment.';
        if ($wantsJson) {
            return $this->jsonResponse([
                'status'         => true,
                'plan_activated' => true,
                'message'        => $successMessage,
                'plan_summary'   => $summary,
                'redirect_url'   => site_url('admin/plan'),
            ]);
        }

        $this->session->set_flashdata('success', $successMessage);
        redirect(site_url('admin/plan'));
    }

    public function sync_payment()
    {
        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) !== 'POST') {
            return $this->jsonResponse(['status' => false, 'message' => 'Invalid request method.'], 405);
        }

        $input           = $this->getRequestPayload();
        $razorpayOrderId = trim((string) ($input['razorpay_order_id'] ?? $this->input->post('razorpay_order_id', true)));
        $markFailed      = !empty($input['mark_failed_if_unpaid']);

        $reconcile = $this->reconcilePendingPayments($razorpayOrderId);
        if (!empty($reconcile['activated']) || !empty($reconcile['already_paid'])) {
            $summary = $this->Plan_model->get_plan_summary($this->userId);
            $this->syncAdminSessionPlanState($summary);
            $msg = ($summary['plan_name'] ?? 'Subscription Plan') . ' confirmed and activated!';
            $this->session->set_flashdata('success', $msg);
            return $this->jsonResponse([
                'status'         => true,
                'plan_activated' => true,
                'already_paid'   => !empty($reconcile['already_paid']),
                'message'        => $msg,
                'redirect_url'   => site_url('admin/plan'),
            ]);
        }

        if ($markFailed && $razorpayOrderId !== '') {
            $paymentOrder = $this->Plan_model->get_payment_order($this->userId, $razorpayOrderId);
            if ($paymentOrder && (string) ($paymentOrder->status ?? '') !== 'paid') {
                $this->Plan_model->mark_payment_failed((int) $paymentOrder->id, [
                    'reason'      => (string) ($input['reason'] ?? 'payment_cancelled'),
                    'description' => (string) ($input['description'] ?? ''),
                ]);
            }
        }

        return $this->jsonResponse([
            'status'         => true,
            'plan_activated' => false,
            'message'        => 'No captured payment found yet.',
        ]);
    }

    public function payment_failed()
    {
        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) !== 'POST') {
            return $this->jsonResponse(['status' => false, 'message' => 'Invalid request method.'], 405);
        }

        $input           = $this->getRequestPayload();
        $razorpayOrderId = trim((string) ($input['razorpay_order_id'] ?? $this->input->post('razorpay_order_id', true)));

        if ($razorpayOrderId !== '') {
            // Never mark failed if Razorpay actually captured the payment
            $reconcile = $this->reconcilePendingPayments($razorpayOrderId);
            if (!empty($reconcile['activated']) || !empty($reconcile['already_paid'])) {
                $summary = $this->Plan_model->get_plan_summary($this->userId);
                $this->syncAdminSessionPlanState($summary);
                return $this->jsonResponse([
                    'status'         => true,
                    'plan_activated' => true,
                    'message'        => ($summary['plan_name'] ?? 'Plan') . ' was captured and activated!',
                    'redirect_url'   => site_url('admin/plan'),
                ]);
            }

            $paymentOrder = $this->Plan_model->get_payment_order($this->userId, $razorpayOrderId);
            if ($paymentOrder) {
                $this->Plan_model->mark_payment_failed((int) $paymentOrder->id, $input ?: []);
            }
        }

        return $this->jsonResponse(['status' => true, 'plan_activated' => false]);
    }

    private function createRazorpayOrder(array $payload, $keyId, $keySecret)
    {
        return $this->razorpayApiRequest('POST', 'https://api.razorpay.com/v1/orders', $payload, $keyId, $keySecret, 'Unable to create Razorpay order.');
    }

    private function razorpayApiRequest($method, $url, array $payload, $keyId, $keySecret, $defaultErrorMessage = 'Unable to connect to Razorpay.')
    {
        $method = strtoupper((string) $method);
        $ch = curl_init($url);
        if ($ch === false) {
            return ['status' => false, 'message' => 'Unable to initialize payment gateway request.'];
        }

        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPAUTH       => CURLAUTH_BASIC,
            CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => 30,
        ];

        if ($method === 'POST') {
            $options[CURLOPT_POST]       = true;
            $options[CURLOPT_POSTFIELDS] = json_encode($payload);
        } elseif ($method !== 'GET') {
            $options[CURLOPT_CUSTOMREQUEST] = $method;
        }

        curl_setopt_array($ch, $options);

        $response   = curl_exec($ch);
        $curlError  = curl_error($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            return ['status' => false, 'message' => $curlError !== '' ? $curlError : $defaultErrorMessage];
        }

        $decoded = json_decode($response, true);
        if ($statusCode < 200 || $statusCode >= 300 || !is_array($decoded)) {
            $message = $defaultErrorMessage;
            if (is_array($decoded) && !empty($decoded['error']['description'])) {
                $message = (string) $decoded['error']['description'];
            }
            return ['status' => false, 'message' => $message, 'data' => $decoded];
        }

        return ['status' => true, 'data' => $decoded];
    }

    private function getPayableAmount($plan)
    {
        return round((float) ($plan['price'] ?? 0), 2);
    }

    private function jsonResponse(array $payload, $statusCode = 200)
    {
        return $this->output
            ->set_status_header((int) $statusCode)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
    }
}
