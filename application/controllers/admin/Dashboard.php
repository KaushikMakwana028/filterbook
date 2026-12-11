<?php

defined('BASEPATH') or exit('No direct script access allowed');



class Dashboard extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->library('subscription_guard');
        $this->load->model('Dashboard_model', 'dashboard_model');
        $this->load->model('Plan_model');
        $this->load->model('general_model');

        if (!$this->session->userdata('admin')) {
            redirect(site_url('admin/login'));
        }

        $admin = $this->session->userdata('admin');

        if ((int) ($admin['role'] ?? 0) !== 2) {
            redirect(site_url('super-admin/dashboard'));
        }

        // Home page (Dashboard) remains accessible even when plan is expired; keep session status live from DB.
        $planSummary = $this->Plan_model->get_plan_summary((int) $admin['id']);
        $admin['plan_expired']    = !empty($planSummary['is_expired']);
        $admin['has_active_plan'] = !empty($planSummary['has_active_paid_plan']);
        $this->session->set_userdata('admin', $admin);
    }



    public function index()
    {
        $store_id = $this->session->userdata('admin')['id'];
        // $this->data['upcoming_emi'] = $this->dashboard_model->get_upcoming_emi($store_id);
        $this->data['upcoming_emi'] = [];


        $this->data['upcoming_services'] = $this->dashboard_model->get_upcoming_services($store_id);
        $this->data['upcoming_amc_expiry'] = $this->dashboard_model->get_upcoming_amc_expiry($store_id);
        $this->data['latest_complaints'] = $this->dashboard_model->get_latest_complaints($store_id, 3);
        $this->data['customers'] = $this->general_model->getCount('customers', array('store_id' => $store_id));
        $this->data['plan_status'] = $this->Plan_model->get_plan_status($store_id);
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');

        $this->data['thismonth_customers'] = $this->general_model->getCount(
            'customers',
            array('store_id' => $store_id),
            null,
            'created_at',
            array('start' => $start_date, 'end' => $end_date)
        );
        $this->data['thismonth_amc'] = $this->general_model->getCount(
            'amc_customer',
            array('store_id' => $store_id),
            null,
            'created_at',
            array('start' => $start_date, 'end' => $end_date)
        );
        $this->data['total_amc'] = $this->general_model->getCount('amc_customer', array('store_id' => $store_id));


        $this->data['order'] = $this->general_model->getCount('orders', array('store_id' => $store_id));
        $this->data['thismonth_orders'] = $this->general_model->getCount(
            'orders',
            array('store_id' => $store_id),
            null,
            'created_at',
            array('start' => $start_date, 'end' => $end_date)
        );



        $this->data['complaints'] = $this->general_model->getCount('complaint', array('store_id' => $store_id, 'status' => '1'));
        $this->data['thismonth_complaints'] = $this->general_model->getCount(
            'complaint',
            array('store_id' => $store_id, 'status' => 1),
            null,
            'created_at',
            array('start' => $start_date, 'end' => $end_date)
        );
        $this->data['thismonth_services'] = $this->general_model->getServiceCountThisMonth($store_id);
        $service_counts = $this->general_model->getServiceStatusCountsThisMonth($store_id);
        $this->data['thismonth_pending_services'] = $service_counts['pending_services'];
        $this->data['thismonth_fulfilled_services'] = $service_counts['fulfilled_services'];
        // $emi_counts = $this->general_model->getEmiStatusCountsThisMonth($store_id);
        // $this->data['thismonth_emi_customers'] = $emi_counts['emi_customers'];
        // $this->data['thismonth_pending_emis'] = $emi_counts['pending_emis'];
        // $this->data['thismonth_paid_emis'] = $emi_counts['paid_emis'];
        $this->data['thismonth_emi_customers'] = 0;
        $this->data['thismonth_pending_emis'] = 0;
        $this->data['thismonth_paid_emis'] = 0;
        $current_year = date('Y');

        $salesSummary = $this->dashboard_model->get_sales_summary($store_id);
        $monthlySalesSummary = $this->dashboard_model->get_sales_summary($store_id, date('Y-m-01'), date('Y-m-t'));
        $inventorySummary = $this->dashboard_model->get_inventory_summary($store_id);
        $monthlyInventorySummary = $this->dashboard_model->get_inventory_summary($store_id, date('Y-m-01'), date('Y-m-t'));
        $monthlyMetrics = $this->dashboard_model->get_monthly_sales_metrics($store_id, $current_year);

        $monthly_orders = [];
        $monthly_revenue = [];
        $monthly_profit = [];

        for ($month = 1; $month <= 12; $month++) {
            $yearMonth = $current_year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
            $monthly_orders[$yearMonth] = (int) ($monthlyMetrics[$yearMonth]['orders'] ?? 0);
            $monthly_revenue[$yearMonth] = (float) ($monthlyMetrics[$yearMonth]['sales'] ?? 0);
            $monthly_profit[$yearMonth] = (float) ($monthlyMetrics[$yearMonth]['profit'] ?? 0);
        }

        $this->data['total_sales'] = (float) ($salesSummary['total_sales'] ?? 0);
        $this->data['thismonth_sales'] = (float) ($monthlySalesSummary['total_sales'] ?? 0);
        $this->data['total_profit'] = (float) ($salesSummary['total_profit'] ?? 0);
        $this->data['thismonth_profit'] = (float) ($monthlySalesSummary['total_profit'] ?? 0);
        $this->data['active_products'] = (int) ($inventorySummary['total_products'] ?? 0);
        $this->data['low_stock_items'] = (int) ($inventorySummary['low_stock_items'] ?? 0);
        $this->data['total_purchase'] = (float) ($inventorySummary['total_purchase'] ?? 0);
        $this->data['thismonth_purchase'] = (float) ($monthlyInventorySummary['total_purchase'] ?? 0);
        $this->data['monthly_orders'] = $monthly_orders;
        $this->data['monthly_revenue'] = $monthly_revenue;
        $this->data['monthly_profit'] = $monthly_profit;
        $this->data['plan_summary'] = $this->Plan_model->get_plan_summary($store_id);

        $this->load->view('admin/header');

        $this->load->view('admin/dashboard_view', $this->data);

        $this->load->view('admin/footer', $this->data);
    }

    private function writeAdminNotifLog($stage, $message, $context = [], $level = 'info')
    {
        $logFile = APPPATH . 'logs/notification_flow-' . date('Y-m-d') . '.php';
        if (!file_exists($logFile)) {
            @file_put_contents($logFile, "<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>\n", LOCK_EX);
        }
        $ctx = !empty($context) ? (' | ' . json_encode($context, JSON_UNESCAPED_SLASHES)) : '';
        $line = sprintf("[%s] [%s] [ADMIN][%s] %s%s\n", date('Y-m-d H:i:s'), strtoupper($level), $stage, $message, $ctx);
        @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    }

    /**
     * Triggered from Web Admin detail pages. Every click creates a new notification
     * record and pushes immediately to the store owner's registered devices.
     */
    public function send_detail_notification()
    {
        header('Content-Type: application/json');

        if (strtoupper((string) $this->input->method(TRUE)) !== 'POST') {
            echo json_encode(['status' => false, 'message' => 'Invalid request method.']);
            return;
        }

        $admin = $this->session->userdata('admin');
        $storeId = (int) ($admin['id'] ?? 0);
        if ($storeId <= 0) {
            echo json_encode(['status' => false, 'message' => 'Admin session expired. Please login again.']);
            return;
        }

        $planSummary = $this->Plan_model->get_plan_summary($storeId);
        if (!empty($planSummary['is_expired'])) {
            http_response_code(403);
            echo json_encode([
                'status'       => false,
                'plan_expired' => true,
                'message'      => $planSummary['message'] ?? 'Your plan has expired. Please buy a plan to send notifications.',
            ]);
            return;
        }

        $rawInput = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($rawInput)) {
            $rawInput = $_POST;
        }

        $entityType = strtolower(trim((string) ($rawInput['entity_type'] ?? '')));
        $entityId   = (int) ($rawInput['entity_id'] ?? 0);

        if ($entityType === '' || $entityId <= 0) {
            echo json_encode(['status' => false, 'message' => 'Invalid detail reference.']);
            return;
        }

        $notifType = $entityType;
        $title     = 'Reminder Notification';
        $message   = 'You have a new update in FilterBook.';
        $extraData = [];

        if ($entityType === 'service') {
            $row = $this->db
                ->select('service_log.*, customers.name AS customer_name, orders.product_name')
                ->from('service_log')
                ->join('orders', 'orders.id = service_log.order_id')
                ->join('customers', 'customers.id = service_log.customer_id', 'left')
                ->where('service_log.id', $entityId)
                ->where('orders.store_id', $storeId)
                ->get()
                ->row();
            if (!$row) {
                echo json_encode(['status' => false, 'message' => 'Service record not found.']);
                return;
            }
            $cust = trim((string) ($row->customer_name ?? '')) ?: 'Customer';
            $prod = trim((string) ($row->product_name ?? ''));
            $num  = (int) ($row->service_number ?? 0);
            $prodPart = $prod !== '' ? " ({$prod})" : '';
            $svcLabel = $num > 0 ? "Service #{$num}" : 'Service';
            $dueYmd = !empty($row->service_date) ? (string) $row->service_date : '';
            $dateLabel = $dueYmd !== '' ? date('d M Y', strtotime($dueYmd)) : '';
            $todayYmd = date('Y-m-d');
            if ($dueYmd !== '' && $dueYmd < $todayYmd && (int) ($row->status ?? 0) === 0) {
                $days = max(1, (int) round((strtotime($todayYmd) - strtotime($dueYmd)) / 86400));
                $dayWord = $days === 1 ? '1 Day' : "{$days} Days";
                $title = "{$svcLabel} Overdue ({$dayWord})";
                $message = "Overdue Alert: {$cust}'s {$svcLabel}{$prodPart} was due on {$dateLabel} ({$dayWord} overdue).";
            } elseif ($dueYmd === $todayYmd) {
                $title = "{$svcLabel} Due Today";
                $message = "Reminder: {$cust}'s {$svcLabel}{$prodPart} is due today ({$dateLabel}).";
            } else {
                $title = "{$svcLabel} Reminder";
                $message = "Reminder: {$cust}'s {$svcLabel}{$prodPart}" . ($dateLabel !== '' ? " is scheduled on {$dateLabel}." : '.');
            }
            $extraData = ['service_id' => $entityId, 'service_number' => $num];
        } elseif ($entityType === 'emi') {
            $row = $this->db
                ->select('emi_logs.*, customers.name AS customer_name, orders.product_name, orders.emi_amount')
                ->from('emi_logs')
                ->join('orders', 'orders.id = emi_logs.order_id')
                ->join('customers', 'customers.id = emi_logs.customer_id', 'left')
                ->where('emi_logs.id', $entityId)
                ->where('orders.store_id', $storeId)
                ->get()
                ->row();
            if (!$row) {
                echo json_encode(['status' => false, 'message' => 'EMI record not found.']);
                return;
            }
            $cust = trim((string) ($row->customer_name ?? '')) ?: 'Customer';
            $prod = trim((string) ($row->product_name ?? ''));
            $num  = (int) ($row->emi_number ?? 0);
            $amt  = (float) ($row->emi_amount ?? 0);
            $amtPart = $amt > 0 ? (' - Rs.' . number_format($amt, 0)) : '';
            $prodPart = $prod !== '' ? " ({$prod}{$amtPart})" : ($amtPart !== '' ? " ({$amtPart})" : '');
            $emiLabel = $num > 0 ? "EMI #{$num}" : 'EMI';
            $dueYmd = !empty($row->emi_date) ? (string) $row->emi_date : '';
            $dateLabel = $dueYmd !== '' ? date('d M Y', strtotime($dueYmd)) : '';
            $todayYmd = date('Y-m-d');
            if ($dueYmd !== '' && $dueYmd < $todayYmd && (int) ($row->status ?? 0) === 0) {
                $days = max(1, (int) round((strtotime($todayYmd) - strtotime($dueYmd)) / 86400));
                $dayWord = $days === 1 ? '1 Day' : "{$days} Days";
                $title = "{$emiLabel} Overdue ({$dayWord})";
                $message = "Overdue Alert: {$cust}'s {$emiLabel}{$prodPart} was due on {$dateLabel} ({$dayWord} overdue).";
            } elseif ($dueYmd === $todayYmd) {
                $title = "{$emiLabel} Due Today";
                $message = "Reminder: {$cust}'s {$emiLabel}{$prodPart} is due today ({$dateLabel}).";
            } else {
                $title = "{$emiLabel} Reminder";
                $message = "Reminder: {$cust}'s {$emiLabel}{$prodPart}" . ($dateLabel !== '' ? " is due on {$dateLabel}." : '.');
            }
            $extraData = ['emi_id' => $entityId, 'emi_number' => $num];
        } elseif ($entityType === 'amc') {
            $row = $this->db
                ->select('amc_customer.*, customers.name AS customer_name')
                ->from('amc_customer')
                ->join('customers', 'customers.id = amc_customer.customer_id', 'left')
                ->where('amc_customer.id', $entityId)
                ->where('amc_customer.store_id', $storeId)
                ->get()
                ->row();
            if (!$row) {
                echo json_encode(['status' => false, 'message' => 'AMC contract not found.']);
                return;
            }
            $cust = trim((string) ($row->customer_name ?? '')) ?: 'Customer';
            $prod = trim((string) ($row->product_name ?? ''));
            $prodPart = $prod !== '' ? " ({$prod})" : '';
            $endYmd = !empty($row->end_date) ? (string) $row->end_date : '';
            $endLabel = $endYmd !== '' ? date('d M Y', strtotime($endYmd)) : '';
            $todayYmd = date('Y-m-d');
            if ($endYmd !== '' && $endYmd < $todayYmd) {
                $days = max(1, (int) round((strtotime($todayYmd) - strtotime($endYmd)) / 86400));
                $dayWord = $days === 1 ? '1 Day' : "{$days} Days";
                $title = "AMC #{$entityId} Expired ({$dayWord} Ago)";
                $message = "Overdue Alert: {$cust}'s AMC #{$entityId}{$prodPart} expired on {$endLabel} ({$dayWord} ago). Renew AMC contract.";
            } elseif ($endYmd === $todayYmd) {
                $title = "AMC #{$entityId} Expiring Today";
                $message = "Reminder: {$cust}'s AMC #{$entityId}{$prodPart} expires today ({$endLabel}).";
            } else {
                $title = "AMC #{$entityId} Reminder";
                $message = "Reminder: {$cust}'s AMC #{$entityId}{$prodPart}" . ($endLabel !== '' ? " expires on {$endLabel}." : '.');
            }
            $extraData = ['amc_id' => $entityId];
        } elseif ($entityType === 'complaint') {
            $row = $this->db
                ->where('id', $entityId)
                ->where('store_id', $storeId)
                ->get('complaint')
                ->row();
            if (!$row) {
                echo json_encode(['status' => false, 'message' => 'Complaint record not found.']);
                return;
            }
            $cust = trim((string) ($row->name ?? '')) ?: 'Customer';
            $prod = trim((string) ($row->product_name ?? ''));
            $title = "Complaint #{$entityId} Alert";
            $message = "Complaint reminder from {$cust}" . ($prod !== '' ? " for {$prod}" : '') . '.';
            $extraData = ['complaint_id' => $entityId];
        } elseif ($entityType === 'order') {
            $row = $this->db
                ->select('orders.*, customers.name AS customer_name')
                ->from('orders')
                ->join('customers', 'customers.id = orders.customer_id', 'left')
                ->where('orders.id', $entityId)
                ->where('orders.store_id', $storeId)
                ->get()
                ->row();
            if (!$row) {
                echo json_encode(['status' => false, 'message' => 'Order not found.']);
                return;
            }
            $cust = trim((string) ($row->customer_name ?? '')) ?: 'Customer';
            $prod = trim((string) ($row->product_name ?? 'Product'));
            $title = "Order #{$entityId} Update";
            $message = "Order alert for {$cust} ({$prod}).";
            $extraData = ['order_id' => $entityId];
        } elseif ($entityType === 'customer') {
            $row = $this->db
                ->where('id', $entityId)
                ->where('store_id', $storeId)
                ->get('customers')
                ->row();
            if (!$row) {
                echo json_encode(['status' => false, 'message' => 'Customer not found.']);
                return;
            }
            $cust = trim((string) ($row->name ?? 'Customer'));
            $title = "Customer Alert: {$cust}";
            $message = "Follow-up reminder for customer {$cust}.";
            $extraData = ['customer_id' => $entityId];
        } elseif ($entityType === 'product') {
            $row = $this->db
                ->where('id', $entityId)
                ->where('user_id', $storeId)
                ->get('products')
                ->row();
            if (!$row) {
                echo json_encode(['status' => false, 'message' => 'Product not found.']);
                return;
            }
            $prod = trim((string) ($row->name ?? 'Product'));
            $qty  = (int) ($row->quantity ?? 0);
            $title = "Product Alert: {$prod}";
            $message = "Inventory update for {$prod} (Current stock: {$qty}).";
            $extraData = ['product_id' => $entityId];
        } else {
            echo json_encode(['status' => false, 'message' => 'Unsupported notification type.']);
            return;
        }

        $now = date('Y-m-d H:i:s');
        $inserted = (bool) $this->db->insert('notifications', [
            'store_id'     => $storeId,
            'type'         => $notifType,
            'title'        => $title,
            'message'      => $message,
            'reference_id' => $entityId,
            'is_read'      => 0,
            'created_at'   => $now,
        ]);

        $notificationId = $inserted ? (int) $this->db->insert_id() : 0;
        $pushData = array_merge([
            'type'            => $notifType,
            'store_id'        => $storeId,
            'notification_id' => $notificationId,
        ], $extraData);

        $this->load->library('fcm_push_service');

        $expoSent = 0;
        $deviceRows = $this->db->where('store_id', $storeId)->get('user_devices')->result();
        $validTokens = [];
        foreach ($deviceRows as $d) {
            $tok = trim((string) ($d->fcm_token ?? ''));
            if (preg_match('/^(ExponentPushToken|ExpoPushToken)\[[^\s\[\]]+\]$/', $tok) === 1) {
                $validTokens[] = $tok;
            }
        }
        $validTokens = array_values(array_unique($validTokens));

        if (!empty($validTokens)) {
            $expoRes = $this->fcm_push_service->sendExpoTokens(
                $storeId,
                $validTokens,
                $title,
                $message,
                $pushData,
                null,
                function ($stage, $msg, $ctx, $lvl) {
                    $this->writeAdminNotifLog($stage, $msg, $ctx, $lvl);
                }
            );
            $expoSent = (int) ($expoRes['sent_count'] ?? 0);
            if (!empty($expoRes['tokens_to_delete'])) {
                $this->db->where('store_id', $storeId)->where_in('fcm_token', $expoRes['tokens_to_delete'])->delete('user_devices');
            }
        }

        $directFcm = $this->fcm_push_service->sendToStore(
            $storeId,
            $title,
            $message,
            $pushData,
            function ($stage, $msg, $ctx, $lvl) {
                $this->writeAdminNotifLog($stage, $msg, $ctx, $lvl);
            }
        );
        $directSent = is_array($directFcm) ? (int) ($directFcm['sent_count'] ?? 0) : 0;
        $totalSent  = max($expoSent, $directSent);

        $this->writeAdminNotifLog('ADMIN_DETAIL_PUSH', 'Manual detail notification triggered', [
            'store_id'        => $storeId,
            'entity_type'     => $entityType,
            'entity_id'       => $entityId,
            'notification_id' => $notificationId,
            'expo_sent'       => $expoSent,
            'direct_fcm_sent' => $directSent,
        ]);

        echo json_encode([
            'status'          => true,
            'notification_id' => $notificationId,
            'sent_count'      => $totalSent,
            'expo_sent'       => $expoSent,
            'direct_fcm_sent' => $directSent,
            'sent_at'         => date('h:i:s A', strtotime($now)),
            'message'         => $totalSent > 0
                ? 'Notification sent to phone!'
                : 'Saved notification, but no active phone push token delivered.',
        ]);
    }
}
