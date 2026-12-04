<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Publiccomplaint extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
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
                } else {
                    log_message('error', 'Publiccomplaint notification insert failed for complaint_id ' . $complaint_id);
                }
                $this->db->db_debug = $prevDbDebug;

                $this->send_expo_push(
                    (int) $customer->store_id,
                    $title,
                    $message,
                    [
                        'type'            => $type,
                        'complaint_id'    => $complaint_id,
                        'notification_id' => $notification_id
                    ]
                );
            } catch (\Throwable $e) {
                if (isset($prevDbDebug)) {
                    $this->db->db_debug = $prevDbDebug;
                }
                log_message('error', 'Publiccomplaint push error for complaint_id ' . $complaint_id . ': ' . $e->getMessage());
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
        $seen = [];
        foreach ($rows as $row) {
            $token = isset($row->fcm_token) ? trim((string) $row->fcm_token) : '';
            if (!$this->is_valid_expo_token($token) || isset($seen[$token])) {
                continue;
            }
            $seen[$token] = true;
            $validTokens[] = $token;
        }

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

        $tokens = $this->get_valid_expo_tokens($storeId);
        if (empty($tokens)) {
            log_message('info', 'Publiccomplaint push skipped: no valid Expo tokens for store_id ' . $storeId . '.');
            return false;
        }

        $dataArray = is_array($data) ? $data : [];
        if (!isset($dataArray['store_id'])) {
            $dataArray['store_id'] = $storeId;
        }
        $payloadData    = !empty($dataArray) ? (object) $dataArray : (object) [];
        $batches        = array_chunk($tokens, 100);
        $sentCount      = 0;
        $failedCount    = 0;
        $tokensToDelete = [];

        foreach ($batches as $batchIndex => $batchTokens) {
            $messages = [];
            foreach ($batchTokens as $expoToken) {
                $messages[] = [
                    'to'        => $expoToken,
                    'title'     => (string) $title,
                    'body'      => (string) $message,
                    'sound'     => 'default',
                    'priority'  => 'high',
                    'channelId' => 'default',
                    'data'      => $payloadData,
                ];
            }

            $encodedBody = json_encode($messages);
            if ($encodedBody === false) {
                $failedCount += count($batchTokens);
                continue;
            }

            $ch = curl_init('https://exp.host/--/api/v2/push/send');
            if ($ch === false) {
                $failedCount += count($batchTokens);
                continue;
            }

            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_HTTPHEADER     => [
                    'Accept: application/json',
                    'Accept-Encoding: gzip, deflate',
                    'Content-Type: application/json',
                ],
                CURLOPT_POSTFIELDS     => $encodedBody,
            ]);

            $rawResponse = curl_exec($ch);
            $curlErrno   = curl_errno($ch);
            $curlError   = curl_error($ch);
            $httpCode    = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($curlErrno !== 0 || $rawResponse === false) {
                log_message('error', 'Publiccomplaint push cURL error (store_id ' . $storeId . '): [' . $curlErrno . '] ' . $curlError);
                $failedCount += count($batchTokens);
                continue;
            }

            $decoded = is_string($rawResponse) ? json_decode($rawResponse, true) : null;
            if ($httpCode < 200 || $httpCode >= 300 || !is_array($decoded) || !isset($decoded['data']) || !is_array($decoded['data'])) {
                log_message('error', 'Publiccomplaint push HTTP/response error ' . $httpCode . ' (store_id ' . $storeId . ', batch ' . $batchIndex . ').');
                $failedCount += count($batchTokens);
                continue;
            }

            $tickets = array_values($decoded['data']);
            foreach ($batchTokens as $idx => $expoToken) {
                $ticket = (isset($tickets[$idx]) && is_array($tickets[$idx])) ? $tickets[$idx] : null;
                if ($ticket && ($ticket['status'] ?? '') === 'ok') {
                    $sentCount++;
                    continue;
                }
                $failedCount++;
                $errCode = isset($ticket['details']['error']) ? (string) $ticket['details']['error'] : 'UnknownError';
                log_message('error', 'Publiccomplaint push ticket error [' . $errCode . '] for ' . $this->mask_expo_token($expoToken) . ' (store_id ' . $storeId . ').');
                if ($errCode === 'DeviceNotRegistered') {
                    $tokensToDelete[] = $expoToken;
                }
            }
        }

        if (!empty($tokensToDelete)) {
            $this->delete_expo_tokens($tokensToDelete, $storeId);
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
