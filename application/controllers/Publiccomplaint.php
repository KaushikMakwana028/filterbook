<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Publiccomplaint extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
    }

    private function writeNotificationLog($stage, $message, $context = [], $level = 'info')
    {
        $stage = strtoupper(trim((string) $stage));
        $line = '[' . date('Y-m-d H:i:s') . '] [' . $stage . '] ' . $message;

        if (!empty($context) && is_array($context)) {
            $encoded = json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            if ($encoded !== false) {
                $line .= ' | ' . $encoded;
            }
        }

        log_message($level === 'error' ? 'error' : 'info', '[NOTIF_FLOW] [' . $stage . '] ' . $message);

        try {
            $logDir = APPPATH . 'logs/';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0755, true);
            }
            $logFile = $logDir . 'notification_flow-' . date('Y-m-d') . '.php';
            $prefix = '';
            if (!file_exists($logFile)) {
                $prefix = "<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>\n\n";
            }
            @file_put_contents($logFile, $prefix . $line . "\n", FILE_APPEND | LOCK_EX);
        } catch (\Throwable $e) {
            log_message('error', 'Publiccomplaint failed to write notification_flow log: ' . $e->getMessage());
        }
    }

    public function form($customer_id = 0)
    {
        $customer_id = (int) $customer_id;
        $customer = $this->db->get_where('customers', ['id' => $customer_id])->row();

        if (!$customer) {
            show_404();
        }

        $vendor = $this->db->get_where('users', ['id' => (int) $customer->store_id])->row();

        if (!$vendor) {
            show_404();
        }

        $orders = $this->db
            ->from('orders')
            ->where('customer_id', $customer_id)
            ->where('store_id', (int) $customer->store_id)
            ->order_by('date_of_purchase', 'DESC')
            ->order_by('id', 'DESC')
            ->get()
            ->result();

        if (empty($orders)) {
            $this->session->set_flashdata('error', 'No purchased product found for this customer.');
            redirect(site_url('admin/complaint'));
        }

        $data['vendor'] = $vendor;
        $data['customer'] = $customer;
        $data['customer_id'] = $customer_id;
        $data['orders'] = $orders;
        $data['issue_options'] = [
            'Water leakage',
            'No cooling',
            'Bad taste / smell',
            'Low pressure',
            'Power issue',
            'Filter replacement',
            'Installation issue',
            'Other'
        ];

        $this->load->view('complaint_public', $data);
    }

    public function save($customer_id = 0)
    {
        $customer_id = (int) $customer_id;
        $customer = $this->db->get_where('customers', ['id' => $customer_id])->row();

        if (!$customer) {
            show_404();
        }

        $store_id = (int) ($customer->store_id ?? 0);
        $vendor = $store_id > 0 ? $this->db->get_where('users', ['id' => $store_id])->row() : null;
        if (!$vendor) {
            show_404();
        }

        $order_id = (int) $this->input->post('order_id', true);
        $issue = trim((string) $this->input->post('issue', true));
        $details = trim((string) $this->input->post('complain_details', true));

        $order = $this->db
            ->from('orders')
            ->where('id', $order_id)
            ->where('customer_id', $customer_id)
            ->where('store_id', $store_id)
            ->get()
            ->row();

        if (!$order || $issue === '' || $details === '') {
            $this->session->set_flashdata('error', 'Please select your product and fill all required fields.');
            redirect(site_url('complaint/' . $customer_id));
        }

        if (str_word_count($details) > 250) {
            $this->session->set_flashdata('error', 'Complaint details must be 250 words or less.');
            redirect(site_url('complaint/' . $customer_id));
        }

        $area = '';
        if (!empty($customer->customer_area)) {
            $area = (string) $customer->customer_area;
        } elseif (!empty($customer->area)) {
            $area = (string) $customer->area;
        } else {
            $area = (string) $customer->address;
        }

        $inserted = $this->db->insert('complaint', [
            'store_id' => (int) $customer->store_id,
            'name' => (string) $customer->name,
            'mobile' => (string) $customer->mobile,
            'address' => (string) $customer->address,
            'area' => $area,
            'product_name' => (string) $order->product_name,
            'status' => 1,
            'status_customer' => 1,
            'assign_to' => 0,
            'issue' => $issue,
            'serial_number' => (string) $order->product_modal,
            'created_at' => date('Y-m-d H:i:s'),
            'complain_details' => $details
        ]);

        // ✅ Get inserted complaint ID
        $complaint_id = (int) $this->db->insert_id();

        if ($inserted && $complaint_id > 0) {
            $type    = 'complaint';
            $title   = 'New Complaint Received';
            $message = $customer->name . ' raised a complaint for ' . $order->product_name;

            try {
                $this->load->model('Plan_model');
                $planSummary = $this->Plan_model->get_plan_summary((int) $customer->store_id);
                if (!empty($planSummary['is_expired'])) {
                    $this->writeNotificationLog('PUBLIC_COMPLAINT_PLAN_BLOCK', 'Skipped complaint notification: store plan is expired', [
                        'store_id'     => (int) $customer->store_id,
                        'complaint_id' => $complaint_id,
                    ]);
                    $this->session->set_flashdata('success', 'Complaint submitted successfully.');
                    redirect(site_url('complaint/' . $customer_id));
                    return;
                }

                $prevDbDebug = $this->db->db_debug;
                $this->db->db_debug = false;
                $notification_id = 0;

                $notifInserted = $this->db->insert('notifications', [
                    'store_id'     => (int) $customer->store_id,
                    'type'         => $type,
                    'title'        => $title,
                    'message'      => $message,
                    'reference_id' => $complaint_id,
                    'is_read'      => 0,
                    'created_at'   => date('Y-m-d H:i:s')
                ]);
                if ($notifInserted) {
                    $notification_id = (int) $this->db->insert_id();
                    $this->writeNotificationLog('PUBLIC_COMPLAINT_DB_OK', 'Public complaint notification inserted', [
                        'store_id'        => (int) $customer->store_id,
                        'complaint_id'    => $complaint_id,
                        'notification_id' => $notification_id,
                    ]);
                } else {
                    $dbErr = $this->db->error();
                    $this->writeNotificationLog('PUBLIC_COMPLAINT_DB_ERR', 'Public complaint notification insert failed', [
                        'store_id'     => (int) $customer->store_id,
                        'complaint_id' => $complaint_id,
                        'db_error'     => $dbErr['message'] ?? 'unknown',
                    ], 'error');
                }
                $this->db->db_debug = $prevDbDebug;

                $pushResult = $this->send_expo_push(
                    (int) $customer->store_id,
                    $title,
                    $message,
                    [
                        'type'            => $type,
                        'complaint_id'    => $complaint_id,
                        'notification_id' => $notification_id
                    ]
                );
                $this->writeNotificationLog('PUBLIC_COMPLAINT_PUSH_DONE', 'Public complaint push dispatch finished', [
                    'store_id'        => (int) $customer->store_id,
                    'complaint_id'    => $complaint_id,
                    'notification_id' => $notification_id,
                    'push_sent'       => is_array($pushResult) ? ($pushResult['sent_count'] ?? 0) : 0,
                    'push_failed'     => is_array($pushResult) ? ($pushResult['failed_count'] ?? 0) : 0,
                    'no_tokens'       => $pushResult === false,
                ]);
            } catch (\Throwable $e) {
                if (isset($prevDbDebug)) {
                    $this->db->db_debug = $prevDbDebug;
                }
                $this->writeNotificationLog('PUBLIC_COMPLAINT_ERR', 'Public complaint push exception', [
                    'store_id'     => (int) $customer->store_id,
                    'complaint_id' => $complaint_id,
                    'error'        => $e->getMessage(),
                ], 'error');
            }
        }

        $this->session->set_flashdata('success', 'Complaint submitted successfully.');
        redirect(site_url('complaint/' . $customer_id));
    }

    private function is_valid_expo_token($token)
    {
        $token = trim((string) $token);
        if ($token === '') {
            return false;
        }

        return preg_match('/^(ExponentPushToken|ExpoPushToken)\[[^\s\[\]]+\]$/', $token) === 1;
    }

    private function mask_expo_token($token)
    {
        $token = trim((string) $token);
        if (preg_match('/^(ExponentPushToken|ExpoPushToken)\[([^\]]+)\]$/', $token, $matches)) {
            $tail = strlen($matches[2]) > 4 ? substr($matches[2], -4) : '****';
            return $matches[1] . '[***' . $tail . ']';
        }
        return '[invalid]';
    }

    private function get_valid_expo_tokens($store_id)
    {
        $storeId = (int) $store_id;
        if ($storeId <= 0) {
            return [];
        }

        $prevDbDebug = $this->db->db_debug;
        $this->db->db_debug = false;

        try {
            $rows = $this->db
                ->select('fcm_token')
                ->where('store_id', $storeId)
                ->order_by('id', 'DESC')
                ->get('user_devices')
                ->result();
        } catch (\Throwable $e) {
            log_message('error', 'Publiccomplaint get_valid_expo_tokens failed for store_id ' . $storeId . ': ' . $e->getMessage());
            return [];
        } finally {
            $this->db->db_debug = $prevDbDebug;
        }

        $validTokens = [];
        $maskedValid = [];
        $invalidCount = 0;
        $seen = [];
        foreach ($rows as $row) {
            $token = isset($row->fcm_token) ? trim((string) $row->fcm_token) : '';
            if (!$this->is_valid_expo_token($token)) {
                $invalidCount++;
                continue;
            }
            if (!isset($seen[$token])) {
                $seen[$token] = true;
                $validTokens[] = $token;
                $maskedValid[] = $this->mask_expo_token($token);
            }
        }

        $this->writeNotificationLog('PUBLIC_TOKEN_LOOKUP', 'Looked up Expo tokens for public complaint', [
            'store_id'      => $storeId,
            'db_rows'       => count($rows),
            'valid_count'   => count($validTokens),
            'invalid_count' => $invalidCount,
            'tokens'        => $maskedValid,
        ], count($validTokens) === 0 ? 'error' : 'info');

        return $validTokens;
    }

    private function delete_expo_tokens($tokens, $store_id = 0)
    {
        if (!is_array($tokens) || empty($tokens)) {
            return 0;
        }
        $uniqueTokens = array_values(array_unique(array_filter($tokens)));
        if (empty($uniqueTokens)) {
            return 0;
        }

        $prevDbDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        try {
            if ((int) $store_id > 0) {
                $this->db->where('store_id', (int) $store_id);
            }
            $this->db->where_in('fcm_token', $uniqueTokens)->delete('user_devices');
            return (int) $this->db->affected_rows();
        } catch (\Throwable $e) {
            log_message('error', 'Publiccomplaint delete_expo_tokens failed: ' . $e->getMessage());
            return 0;
        } finally {
            $this->db->db_debug = $prevDbDebug;
        }
    }

    private function send_expo_push($user_id, $title, $message, $data = [])
    {
        $storeId = (int) $user_id;
        if ($storeId <= 0 || !function_exists('curl_init')) {
            return false;
        }

        $dataArray = is_array($data) ? $data : [];
        if (!isset($dataArray['store_id'])) {
            $dataArray['store_id'] = $storeId;
        }

        $tokens = $this->get_valid_expo_tokens($storeId);
        if (empty($tokens)) {
            $this->load->library('fcm_push_service');
            $directOnly = $this->fcm_push_service->sendToStore(
                $storeId,
                $title,
                $message,
                $dataArray,
                function ($stage, $msg, $ctx, $lvl) {
                    $this->writeNotificationLog($stage, $msg, $ctx, $lvl);
                }
            );
            if (is_array($directOnly) && !empty($directOnly['sent_count'])) {
                return [
                    'success'      => true,
                    'sent_count'   => (int) $directOnly['sent_count'],
                    'failed_count' => (int) ($directOnly['failed_count'] ?? 0),
                ];
            }
            log_message('info', 'Publiccomplaint push skipped: no valid Expo tokens for store_id ' . $storeId . '.');
            return false;
        }

        $this->load->library('fcm_push_service');
        $expoRes = $this->fcm_push_service->sendExpoTokens(
            $storeId,
            $tokens,
            $title,
            $message,
            $dataArray,
            function ($tok) {
                return $this->mask_expo_token($tok);
            },
            function ($stage, $msg, $ctx, $lvl) {
                $this->writeNotificationLog($stage, $msg, $ctx, $lvl);
            }
        );
        $sentCount      = (int) ($expoRes['sent_count'] ?? 0);
        $failedCount    = (int) ($expoRes['failed_count'] ?? 0);
        $tokensToDelete = $expoRes['tokens_to_delete'] ?? [];

        if (!empty($tokensToDelete)) {
            $this->delete_expo_tokens($tokensToDelete, $storeId);
        }

        $directFcm = $this->fcm_push_service->sendToStore(
            $storeId,
            $title,
            $message,
            $dataArray,
            function ($stage, $msg, $ctx, $lvl) {
                $this->writeNotificationLog($stage, $msg, $ctx, $lvl);
            }
        );
        if (is_array($directFcm) && !empty($directFcm['sent_count'])) {
            $sentCount = max($sentCount, (int) $directFcm['sent_count']);
        }

        return [
            'success'      => $sentCount > 0 && $failedCount === 0,
            'sent_count'   => $sentCount,
            'failed_count' => $failedCount,
        ];
    }

    public function order($order_id = 0)
    {
        $order_id = (int) $order_id;
        $order = $this->db
            ->select('orders.*, customers.name AS customer_name, customers.mobile AS customer_mobile, customers.address AS customer_address, users.store_name AS vendor_name, users.mobile AS vendor_mobile, users.email AS vendor_email')
            ->from('orders')
            ->join('customers', 'customers.id = orders.customer_id', 'inner')
            ->join('users', 'users.id = orders.store_id', 'inner')
            ->where('orders.id', $order_id)
            ->get()
            ->row();

        if (!$order) {
            show_404();
        }

        $services = $this->db
            ->where('order_id', $order_id)
            ->order_by('service_number', 'ASC')
            ->get('service_log')
            ->result();

        $emis = [];
        if ((int) $order->payment_type === 1) {
            $emis = $this->db
                ->where('order_id', $order_id)
                ->order_by('emi_number', 'ASC')
                ->get('emi_logs')
                ->result();
        }

        $data['order'] = $order;
        $data['services'] = $services;
        $data['emis'] = $emis;

        $this->load->view('order_public_view', $data);
    }
}
