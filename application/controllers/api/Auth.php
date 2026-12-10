<?php
defined('BASEPATH') or exit('No direct script access allowed');
if (file_exists(FCPATH . 'vendor/autoload.php')) {
    require_once FCPATH . 'vendor/autoload.php';
}

class Auth extends CI_Controller
{
    private $tokenTtl = 86400;
    private $requestPayloadCache = null;
    private $customerMobileIndexChecked = false;
    private $userDevicesFieldsCache = null;
    private $tableColumnCache = [];

    private function writeFlowLog($channel, $filePrefix, $stage, $message, $context = [], $level = 'info')
    {
        $stage = strtoupper(trim((string) $stage));
        $line = '[' . date('Y-m-d H:i:s') . '] [' . $stage . '] ' . $message;

        if (!empty($context) && is_array($context)) {
            $encoded = json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            if ($encoded !== false) {
                $line .= ' | ' . $encoded;
            }
        }

        log_message($level === 'error' ? 'error' : 'info', '[' . $channel . '] [' . $stage . '] ' . $message);

        try {
            $logDir = APPPATH . 'logs/';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0755, true);
            }
            $logFile = $logDir . $filePrefix . '-' . date('Y-m-d') . '.php';
            $prefix = !file_exists($logFile)
                ? "<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>\n\n"
                : '';
            @file_put_contents($logFile, $prefix . $line . "\n", FILE_APPEND | LOCK_EX);
        } catch (\Throwable $e) {
            log_message('error', 'Failed to write ' . $filePrefix . ' log: ' . $e->getMessage());
        }
    }

    private function writeNotificationLog($stage, $message, $context = [], $level = 'info')
    {
        $this->writeFlowLog('NOTIF_FLOW', 'notification_flow', $stage, $message, $context, $level);
    }

    private function writePlanFlowLog($stage, $message, $context = [], $level = 'info')
    {
        $this->writeFlowLog('PLAN_FLOW', 'plan_payment_flow', $stage, $message, $context, $level);
    }

    private function tableHasColumnCached($table, $column)
    {
        $table = (string) $table;
        $column = strtolower((string) $column);
        if (!isset($this->tableColumnCache[$table])) {
            $this->tableColumnCache[$table] = [];
            $prevDbDebug = $this->db->db_debug;
            $this->db->db_debug = false;
            try {
                if ($this->db->table_exists($table)) {
                    foreach ($this->db->list_fields($table) as $field) {
                        $this->tableColumnCache[$table][strtolower((string) $field)] = true;
                    }
                }
            } catch (\Throwable $e) {
                $this->writeNotificationLog('SCHEMA_ERR', 'Failed to inspect columns for table ' . $table, ['error' => $e->getMessage()], 'error');
            } finally {
                $this->db->db_debug = $prevDbDebug;
            }
        }
        return isset($this->tableColumnCache[$table][$column]);
    }

    private function filterUserDevicesPayload(array $data)
    {
        if ($this->userDevicesFieldsCache === null) {
            $this->userDevicesFieldsCache = [];
            $prevDbDebug = $this->db->db_debug;
            $this->db->db_debug = false;
            try {
                if ($this->db->table_exists('user_devices')) {
                    foreach ($this->db->list_fields('user_devices') as $field) {
                        $this->userDevicesFieldsCache[strtolower((string) $field)] = true;
                    }
                }
            } catch (\Throwable $e) {
                $this->writeNotificationLog('TOKEN_SCHEMA_ERR', 'Failed to list user_devices columns', ['error' => $e->getMessage()], 'error');
            } finally {
                $this->db->db_debug = $prevDbDebug;
            }
        }

        if (empty($this->userDevicesFieldsCache)) {
            return $data;
        }

        $filtered = [];
        foreach ($data as $key => $val) {
            if (isset($this->userDevicesFieldsCache[strtolower((string) $key)])) {
                $filtered[$key] = $val;
            }
        }
        return $filtered;
    }

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('jwt_service');
        $this->load->model('Plan_model');
        $this->load->config('whatsapp');
        $this->load->config('razorpay');


        $this->output->set_content_type('application/json');
    }

    private function respond($payload, $statusCode = 200)
    {
        while (ob_get_level() > 0) {
            $buffered = ob_get_contents();
            if ($buffered !== false && $buffered !== '') {
                @ob_end_clean();
            } else {
                break;
            }
        }

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($json === false) {
            $json = json_encode([
                'code'    => 500,
                'status'  => false,
                'message' => 'Unable to encode server response.',
            ]);
            $statusCode = 500;
        }

        return $this->output
            ->set_status_header($statusCode)
            ->set_content_type('application/json', 'utf-8')
            ->set_output($json);
    }


    private function ensureMethod($expectedMethod)
    {
        $method = strtoupper((string) $this->input->method(true));
        $expectedMethod = strtoupper((string) $expectedMethod);
        $overrideMethod = strtoupper((string) $this->input->get_request_header('X-HTTP-Method-Override', true));

        if ($overrideMethod === '' && isset($_POST['_method'])) {
            $overrideMethod = strtoupper(trim((string) $_POST['_method']));
        }

        if ($method === 'POST' && in_array($overrideMethod, ['PUT', 'DELETE', 'PATCH'], true)) {
            $method = $overrideMethod;
        }

        if ($method !== $expectedMethod) {
            return $this->respond([
                'code' => 400,
                'status' => false,
                'message' => 'Invalid request method. Use ' . $expectedMethod . '.',
            ], 400);
        }

        return null;
    }



    private function getJsonInput()
    {
        $raw = trim((string) $this->input->raw_input_stream);

        if ($raw === '') {
            return [];
        }

        $data = json_decode($raw, true);

        return is_array($data) ? $data : [];
    }

    private function getRequestPayload()
    {
        if ($this->requestPayloadCache !== null) {
            return $this->requestPayloadCache;
        }

        $payload = [];
        $raw = trim((string) $this->input->raw_input_stream);
        $jsonData = $this->getJsonInput();

        if ($raw !== '' && empty($jsonData)) {
            $rawFormData = [];
            parse_str($raw, $rawFormData);

            if (is_array($rawFormData)) {
                $payload = $rawFormData;
            }
        }

        $payload = array_merge($_GET ?? [], $_POST ?? [], $payload, $jsonData);
        $this->requestPayloadCache = $payload;

        return $this->requestPayloadCache;
    }

    private function getPaginationParams($defaultPerPage = 10, $maxPerPage = 100)
    {
        $requestData = $this->getRequestPayload();
        $page = (int) ($requestData['page'] ?? 1);
        $perPage = (int) ($requestData['per_page'] ?? $requestData['limit'] ?? $defaultPerPage);

        if ($page < 1) {
            $page = 1;
        }

        if ($perPage < 1) {
            $perPage = $defaultPerPage;
        }

        if ($perPage > $maxPerPage) {
            $perPage = $maxPerPage;
        }

        return [
            'page' => $page,
            'per_page' => $perPage,
        ];
    }

    private function buildPaginationMeta($totalItems, $pagination, $extra = [])
    {
        $perPage = max(1, (int) ($pagination['per_page'] ?? 10));
        $totalItems = max(0, (int) $totalItems);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page = min(max(1, (int) ($pagination['page'] ?? 1)), $totalPages);
        $offset = ($page - 1) * $perPage;
        $count = $totalItems > 0 ? min($perPage, $totalItems - $offset) : 0;

        return array_merge([
            'page' => $page,
            'per_page' => $perPage,
            'total' => $totalItems,
            'total_pages' => $totalPages,
            'count' => $count,
            'has_previous' => $page > 1,
            'has_next' => $page < $totalPages,
        ], $extra);
    }

    private function normalizeMobile($mobile)
    {
        return preg_replace('/\D+/', '', (string) $mobile);
    }

    private function getMobileCandidates($mobile)
    {
        $normalized = $this->normalizeMobile($mobile);

        if ($normalized === '') {
            return [];
        }

        $lastTen = strlen($normalized) > 10 ? substr($normalized, -10) : $normalized;

        return array_values(array_unique([
            $normalized,
            $lastTen,
            '+' . $normalized,
            '+91' . $lastTen,
        ]));
    }

    private function findUserByMobile($mobile)
    {
        $mobiles = $this->getMobileCandidates($mobile);

        if (empty($mobiles)) {
            return null;
        }

        return $this->db
            ->where_in('mobile', $mobiles)
            ->where('role', 2)
            ->get('users')
            ->row();
    }

    private function findUserByEmail($email)
    {
        $email = trim((string) $email);

        if ($email === '') {
            return null;
        }

        return $this->db
            ->where('email', $email)
            ->where('role', 2)
            ->get('users')
            ->row();
    }

    private function isPasswordValid($plainPassword, $storedPassword)
    {
        if ($plainPassword === '' || $storedPassword === '') {
            return false;
        }

        if ($storedPassword === $plainPassword) {
            return true;
        }

        if ($storedPassword === md5($plainPassword)) {
            return true;
        }

        if (function_exists('password_verify') && password_verify($plainPassword, $storedPassword)) {
            return true;
        }

        return false;
    }

    private function buildUserPayload($user)
    {
        $defaultImage = 'https://filterbook.visiontechnolabs.com/assets/images/filter.jpeg';

        // Check profile image
        if (!empty($user->profile_image)) {

            // If already full URL
            if (filter_var($user->profile_image, FILTER_VALIDATE_URL)) {
                $profileImage = $user->profile_image;
            } else {
                // Build full URL from local path
                $profileImage = base_url($user->profile_image);
            }
        } else {
            $profileImage = $defaultImage;
        }

        return [
            'id'            => (int) $user->id,
            'name'          => (string) $user->name,
            'store_name'    => isset($user->store_name) ? (string) $user->store_name : '',
            'email'         => isset($user->email) ? (string) $user->email : '',
            'mobile'        => (string) $user->mobile,
            'address'       => isset($user->address) ? (string) $user->address : '',
            'instagram'     => isset($user->instagram) ? (string) $user->instagram : '',
            'facebook'      => isset($user->facebook) ? (string) $user->facebook : '',
            'website'       => isset($user->website) ? (string) $user->website : '',
            'created_on'    => isset($user->created_on) ? (string) $user->created_on : '',
            'profile_image' => $profileImage,
            'role'          => isset($user->role) ? (int) $user->role : 0,
        ];
    }
    private function issueToken($user)
    {
        return $this->jwt_service->encode([
            'sub'           => (int) $user->id,
            'mobile'        => (string) $user->mobile,
            'role'          => isset($user->role) ? (int) $user->role : 0,
            'name'          => (string) $user->name,
            'token_version' => isset($user->token_version) ? (int) $user->token_version : 1,
        ], $this->tokenTtl);
    }

    private function getBearerToken()
    {
        $authorization = (string) $this->input->get_request_header('Authorization', true);

        if (preg_match('/Bearer\s+(\S+)/i', $authorization, $matches)) {
            return $matches[1];
        }

        return '';
    }

    private function getAuthenticatedUserFromToken()
    {
        $token = $this->getBearerToken();

        if ($token === '') {
            return [
                null,
                null,
                $this->respond([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Authorization token is required.',
                ], 400)
            ];
        }

        try {
            $payload = $this->jwt_service->decode($token);
        } catch (Exception $e) {
            return [
                null,
                null,
                $this->respond([
                    'code' => 401,
                    'status' => false,
                    'message' => $e->getMessage(),
                ], 401)
            ];
        }

        $userId = isset($payload['sub']) ? (int) $payload['sub'] : 0;
        $user = $this->db
            ->where('id', $userId)
            ->where('role', 2)
            ->get('users')
            ->row();

        if (!$user) {
            return [
                null,
                null,
                $this->respond([
                    'code' => 401,
                    'status' => false,
                    'message' => 'User not found.',
                ], 401)
            ];
        }

        if (isset($user->isActive) && (string) $user->isActive === '0') {
            return [
                null,
                null,
                $this->respond([
                    'code' => 403,
                    'status' => false,
                    'message' => 'Your account is inactive. Please contact administrator.',
                ], 403)
            ];
        }

        if (isset($payload['token_version'], $user->token_version) && (int) $payload['token_version'] !== (int) $user->token_version) {
            return [
                null,
                null,
                $this->respond([
                    'code'    => 401,
                    'status'  => false,
                    'message' => 'Token expired. Please login again.',
                    'data'    => null,
                ], 401)
            ];
        }

        $methodName = strtolower((string) $this->router->fetch_method());
        $planExemptMethods = [
            'me',
            'logout',
            'dashboard',
            'get_profile',
            'profile_details',
            'delete_account',
            'get_plans',
            'buy_plan',
            'verify_payment',
            'sync_payment',
            'payment_failed',
            'check_plan',
            'save_plan',
            'save_device_token',
            'test_notification',
            'check_push_receipts',
            'notification_diagnostics',
            'notification_schedule',
        ];
        if (!in_array($methodName, $planExemptMethods, true)) {
            $planError = $this->ensureActiveSubscriptionOrRespond((int) $user->id);
            if ($planError !== null) {
                return [null, null, $planError];
            }
        }

        return [$user, $payload, null];
    }

    private function ensureActiveSubscriptionOrRespond($userId)
    {
        $userId = (int) $userId;
        $summary = $this->Plan_model->get_plan_summary($userId);

        if ($summary && !empty($summary['is_expired'])) {
            // If user just paid on low-RAM phone and returned without verify_payment finishing, reconcile once
            $reconcile = $this->reconcileUserPendingPlanPayments($userId);
            if (!empty($reconcile['activated'])) {
                $summary = $this->Plan_model->get_plan_summary($userId);
            }
        }

        if ($summary && !empty($summary['is_expired'])) {
            $planPayload = $this->buildPlanSummaryPayload($summary);
            return $this->respond([
                'code'         => 403,
                'status'       => false,
                'plan_expired' => true,
                'action'       => 'buy_plan',
                'message'      => !empty($summary['message'])
                    ? (string) $summary['message']
                    : 'Your plan has expired. Please purchase a plan to continue.',
                'plan_status'  => $planPayload,
            ], 403);
        }

        return null;
    }

    private function attachPlanSummaryToUserPayload(array $userPayload, $userId)
    {
        if (isset($userPayload['subscription'])) {
            unset($userPayload['subscription']);
        }
        $planSummary = $this->getPlanStatusPayload((int) $userId);
        $planExpired = !empty($planSummary['is_expired']);
        $userPayload['has_plan']     = $planSummary ? !$planExpired : false;
        $userPayload['plan_expired'] = $planExpired;
        $userPayload['plan_details'] = [
            'plan_name'  => (string) ($planSummary['plan_name'] ?? ''),
            'start_date' => (string) ($planSummary['start_date'] ?? ''),
            'end_date'   => (string) ($planSummary['end_date'] ?? ''),
            'is_expired' => $planExpired,
            'is_trial'   => !empty($planSummary['is_trial']),
            'days_left'  => (int) ($planSummary['days_left'] ?? 0),
        ];
        $userPayload['plan_status']  = $planSummary;
        return $userPayload;
    }

    private function findUserForLogin($identifier)
    {
        $identifier = trim((string) $identifier);

        if ($identifier === '') {
            return null;
        }

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return $this->findUserByEmail($identifier);
        }

        return $this->findUserByMobile($identifier);
    }

    private function getCategoryById($categoryId, $userId)
    {
        return $this->db
            ->where('id', (int) $categoryId)
            ->where('user_id', (int) $userId)
            ->get('categories')
            ->row();
    }

    private function categoryNameExists($name, $userId, $excludeId = 0)
    {
        $this->db->from('categories');
        $this->db->where('user_id', (int) $userId);
        $this->db->where('LOWER(name)', strtolower(trim((string) $name)));

        if ((int) $excludeId > 0) {
            $this->db->where('id !=', (int) $excludeId);
        }

        return $this->db->count_all_results() > 0;
    }

    private function buildCategoryPayload($category, $userId)
    {
        $productCount = (int) $this->db
            ->where('category_id', (int) $category->id)
            ->where('user_id', (int) $userId)
            ->count_all_results('products');

        return [
            'id' => (int) $category->id,
            'name' => (string) $category->name,
            'user_id' => (int) $category->user_id,
            'product_count' => $productCount,
        ];
    }

    private function getCategoryRequestData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'id' => (int) ($requestData['id'] ?? $requestData['category_id'] ?? 0),
            'name' => trim((string) ($requestData['name'] ?? '')),
        ];
    }

    private function getOwnedCategory($categoryId, $userId)
    {
        return $this->db
            ->where('id', (int) $categoryId)
            ->where('user_id', (int) $userId)
            ->get('categories')
            ->row();
    }

    private function getProductById($productId, $userId)
    {
        return $this->db
            ->select('products.*, categories.name AS category_name, users.name AS user_name')
            ->from('products')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('users', 'users.id = products.user_id', 'left')
            ->where('products.id', (int) $productId)
            ->where('products.user_id', (int) $userId)
            ->get()
            ->row();
    }

    private function getCatalogById($catalogId, $userId)
    {
        return $this->db
            ->where('id', (int) $catalogId)
            ->where('admin_id', (int) $userId)
            ->get('catalog')
            ->row();
    }

    private function buildCatalogPayload($catalog)
    {
        $image = isset($catalog->image) ? (string) $catalog->image : '';

        return [
            'id' => (int) $catalog->id,
            'admin_id' => (int) $catalog->admin_id,
            'name' => isset($catalog->name) ? (string) $catalog->name : '',
            'description' => isset($catalog->description) ? (string) $catalog->description : '',
            'price' => isset($catalog->price) ? (float) $catalog->price : 0,
            'image' => $image,
            'image_url' => $image !== '' ? base_url('uploads/catalog/' . $image) : null,
            'status' => 'Active',
            'created_at' => isset($catalog->created_at) ? (string) $catalog->created_at : null,
        ];
    }

    private function getCatalogRequestData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'id' => (int) ($requestData['id'] ?? $requestData['catalog_id'] ?? 0),
            'name' => trim((string) ($requestData['name'] ?? '')),
            'description' => trim((string) ($requestData['description'] ?? '')),
            'price' => trim((string) ($requestData['price'] ?? '')),
        ];
    }

    private function buildProductPayload($product)
    {
        return [
            'id' => (int) $product->id,
            'user_id' => (int) $product->user_id,
            'name' => (string) $product->name,
            'category_id' => (int) $product->category_id,
            'category_name' => (string) ($product->category_name ?? ''),
            'brand' => isset($product->brand) ? (string) $product->brand : '',
            'unit' => isset($product->unit) ? (string) $product->unit : '',
            'quantity' => isset($product->quantity) ? (float) $product->quantity : 0,
            'purchase_price' => isset($product->purchase_price) ? (float) $product->purchase_price : 0,
            'sell_price' => isset($product->sell_price) && $product->sell_price !== null ? (float) $product->sell_price : null,
            'user_name' => isset($product->user_name) ? (string) $product->user_name : '',
            'created_at' => isset($product->created_at) ? (string) $product->created_at : null,
        ];
    }

    private function getProductRequestData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'id' => (int) ($requestData['id'] ?? $requestData['product_id'] ?? 0),
            'name' => trim((string) ($requestData['name'] ?? '')),
            'category_id' => (int) ($requestData['category_id'] ?? 0),
            'brand' => trim((string) ($requestData['brand'] ?? '')),
            'unit' => trim((string) ($requestData['unit'] ?? '')),
            'quantity' => (string) ($requestData['quantity'] ?? ''),
            'purchase_price' => (string) ($requestData['purchase_price'] ?? ''),
            'sell_price' => (string) ($requestData['sell_price'] ?? ''),
        ];
    }

    private function buildProfilePayload($user)
    {
        $profileImage = isset($user->profile_image) ? (string) $user->profile_image : '';

        return [
            'id' => (int) $user->id,
            'name' => (string) $user->name,
            'store_name' => isset($user->store_name) ? (string) $user->store_name : '',
            'email' => isset($user->email) ? (string) $user->email : '',
            'mobile' => isset($user->mobile) ? (string) $user->mobile : '',
            'address' => isset($user->address) ? (string) $user->address : '',
            'instagram' => isset($user->instagram) ? (string) $user->instagram : '',
            'facebook' => isset($user->facebook) ? (string) $user->facebook : '',
            'website' => isset($user->website) ? (string) $user->website : '',
            'profile_image' => $profileImage,
            'profile_image_url' => $profileImage !== '' ? base_url($profileImage) : base_url('assets/images/icons/user.png'),
            'role' => isset($user->role) ? (int) $user->role : 0,
            'is_active' => isset($user->isActive) ? (int) $user->isActive : 0,
        ];
    }

    private function getComplaintById($complaintId, $storeId)
    {
        return $this->db
            ->where('id', (int) $complaintId)
            ->where('store_id', (int) $storeId)
            ->get('complaint')
            ->row();
    }

    private function buildComplaintPayload($complaint)
    {
        $status = isset($complaint->status) ? (int) $complaint->status : 0;
        $statusLabel = 'Unknown';

        if ($status === 1) {
            $statusLabel = 'Pending';
        } elseif ($status === 0 || $status === 2) {
            $statusLabel = 'Approved';
        } elseif ($status === 3) {
            $statusLabel = 'Reject';
        }

        return [
            'id' => (int) $complaint->id,
            'store_id' => (int) $complaint->store_id,
            'name' => isset($complaint->name) ? (string) $complaint->name : '',
            'mobile' => isset($complaint->mobile) ? (string) $complaint->mobile : '',
            'address' => isset($complaint->address) ? (string) $complaint->address : '',
            'area' => isset($complaint->area) ? (string) $complaint->area : '',
            'product_name' => isset($complaint->product_name) ? (string) $complaint->product_name : '',
            'serial_number' => isset($complaint->serial_number) ? (string) $complaint->serial_number : '',
            'issue' => isset($complaint->issue) ? (string) $complaint->issue : '',
            'complain_details' => isset($complaint->complain_details) ? (string) $complaint->complain_details : '',
            'status' => $status,
            'status_label' => $statusLabel,
            'created_at' => isset($complaint->created_at) ? (string) $complaint->created_at : null,
        ];
    }

    private function getComplaintRequestData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'id' => (int) ($requestData['id'] ?? $requestData['complaint_id'] ?? 0),
            'name' => trim((string) ($requestData['name'] ?? '')),
            'mobile' => trim((string) ($requestData['mobile'] ?? '')),
            'address' => trim((string) ($requestData['address'] ?? '')),
            'area' => trim((string) ($requestData['area'] ?? '')),
            'product_name' => trim((string) ($requestData['product_name'] ?? '')),
            'serial_number' => trim((string) ($requestData['serial_number'] ?? '')),
            'issue' => trim((string) ($requestData['issue'] ?? '')),
            'complain_details' => trim((string) ($requestData['complain_details'] ?? $requestData['details'] ?? '')),
            'status' => (int) ($requestData['status'] ?? 1),
        ];
    }

    private function normalizeComplaintStatus($status)
    {
        if (is_string($status)) {
            $normalized = strtolower(trim($status));

            if ($normalized === 'pending') {
                return 1;
            }

            if ($normalized === 'approved' || $normalized === 'approve') {
                return 2;
            }

            if ($normalized === 'reject' || $normalized === 'rejected') {
                return 3;
            }
        }

        $status = (int) $status;

        return in_array($status, [1, 2, 3], true) ? $status : 0;
    }

    private function getAmcById($amcId, $storeId)
    {
        return $this->db
            ->select('
                amc_customer.*,
                customers.name AS customer_name,
                customers.mobile AS customer_mobile,
                customers.address AS customer_address,
                orders.product_modal,
                orders.date_of_purchase,
                orders.price
            ')
            ->from('amc_customer')
            ->join('customers', 'customers.id = amc_customer.customer_id', 'left')
            ->join('orders', 'orders.id = amc_customer.product_id', 'left')
            ->where('amc_customer.id', (int) $amcId)
            ->where('amc_customer.store_id', (int) $storeId)
            ->get()
            ->row();
    }

    private function getOwnedCustomer($customerId, $storeId)
    {
        return $this->db
            ->where('id', (int) $customerId)
            ->where('store_id', (int) $storeId)
            ->get('customers')
            ->row();
    }

    private function ensureCustomerStoreMobileIndex()
    {
        if ($this->customerMobileIndexChecked) {
            return;
        }
        $this->customerMobileIndexChecked = true;

        $prevDbDebug = $this->db->db_debug;
        $this->db->db_debug = false;

        try {
            $query = $this->db->query("SHOW INDEX FROM `customers` WHERE Key_name = 'mobile' AND Non_unique = 0");
            if ($query && $query->num_rows() > 0) {
                $this->db->query("ALTER TABLE `customers` DROP INDEX `mobile`, ADD UNIQUE KEY `uniq_store_mobile` (`store_id`, `mobile`)");
            }
        } catch (\Throwable $e) {
            log_message('error', 'ensureCustomerStoreMobileIndex failed: ' . $e->getMessage());
        } finally {
            $this->db->db_debug = $prevDbDebug;
        }
    }

    private function getOwnedCustomerByMobile($mobile, $storeId)
    {
        $mobile = $this->normalizeMobile($mobile);
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }

        if ($mobile === '') {
            return null;
        }

        return $this->db
            ->where('mobile', $mobile)
            ->where('store_id', (int) $storeId)
            ->get('customers')
            ->row();
    }

    private function getOwnedOrderForCustomer($orderId, $customerId, $storeId)
    {
        return $this->db
            ->where('id', (int) $orderId)
            ->where('customer_id', (int) $customerId)
            ->where('store_id', (int) $storeId)
            ->get('orders')
            ->row();
    }

    private function getOwnedOrderForCustomerByProductName($productName, $customerId, $storeId)
    {
        $productName = trim((string) $productName);

        if ($productName === '') {
            return null;
        }

        return $this->db
            ->where('customer_id', (int) $customerId)
            ->where('store_id', (int) $storeId)
            ->where('LOWER(product_name)', strtolower($productName))
            ->order_by('id', 'DESC')
            ->get('orders')
            ->row();
    }

    private function getOwnedOrder($orderId, $storeId)
    {
        return $this->db
            ->where('id', (int) $orderId)
            ->where('store_id', (int) $storeId)
            ->get('orders')
            ->row();
    }

    private function buildCustomerPayload($customer)
    {
        $totalOrders = (int) $this->db
            ->where('customer_id', (int) $customer->id)
            ->where('store_id', (int) $customer->store_id)
            ->count_all_results('orders');

        return [
            'id' => (int) $customer->id,
            'store_id' => (int) $customer->store_id,
            'name' => isset($customer->name) ? (string) $customer->name : '',
            'mobile' => isset($customer->mobile) ? (string) $customer->mobile : '',
            'customer_area' => isset($customer->customer_area) ? (string) $customer->customer_area : '',
            'address' => isset($customer->address) ? (string) $customer->address : '',
            'total_orders' => $totalOrders,
            'created_at' => isset($customer->created_at) ? (string) $customer->created_at : null,
        ];
    }

    private function getCustomerById($customerId, $storeId)
    {
        return $this->db
            ->where('id', (int) $customerId)
            ->where('store_id', (int) $storeId)
            ->get('customers')
            ->row();
    }

    private function getCustomerRequestData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'id' => (int) ($requestData['id'] ?? $requestData['customer_id'] ?? 0),
            'name' => trim((string) ($requestData['name'] ?? $requestData['customer_name'] ?? '')),
            'mobile' => $this->normalizeMobile($requestData['mobile'] ?? $requestData['customer_mobile'] ?? ''),
            'customer_area' => trim((string) ($requestData['customer_area'] ?? $requestData['area'] ?? '')),
            'address' => trim((string) ($requestData['address'] ?? '')),
        ];
    }

    private function getServiceById($serviceId, $storeId)
    {
        return $this->db
            ->select('
                service_log.*,
                customers.name AS customer_name,
                customers.mobile AS customer_mobile,
                customers.address AS customer_address,
                orders.product_name,
                orders.product_modal,
                orders.price,
                orders.date_of_purchase,
                orders.service_interval,
                orders.total_services
            ')
            ->from('service_log')
            ->join('orders', 'orders.id = service_log.order_id', 'left')
            ->join('customers', 'customers.id = service_log.customer_id', 'left')
            ->where('service_log.id', (int) $serviceId)
            ->where('orders.store_id', (int) $storeId)
            ->get()
            ->row();
    }

    private function buildServicePayload($service)
    {
        return [
            'id' => (int) $service->id,
            'order_id' => isset($service->order_id) ? (int) $service->order_id : 0,
            'customer_id' => isset($service->customer_id) ? (int) $service->customer_id : 0,
            'service_number' => isset($service->service_number) ? (int) $service->service_number : 0,
            'assign_to' => isset($service->assign_to) ? (int) $service->assign_to : 0,
            'status' => isset($service->status) ? (int) $service->status : 0,
            'status_label' => (int) ($service->status ?? 0) === 1 ? 'Done' : 'Pending',
            'customer_status' => isset($service->customer_status) ? (int) $service->customer_status : 0,
            'service_date' => isset($service->service_date) ? (string) $service->service_date : null,
            'update_at' => isset($service->update_at) ? (string) $service->update_at : null,
            'created_at' => isset($service->created_at) ? (string) $service->created_at : null,
            'customer_name' => isset($service->customer_name) ? (string) $service->customer_name : '',
            'customer_mobile' => isset($service->customer_mobile) ? (string) $service->customer_mobile : '',
            'customer_address' => isset($service->customer_address) ? (string) $service->customer_address : '',
            'product_name' => isset($service->product_name) ? (string) $service->product_name : '',
            'product_modal' => isset($service->product_modal) ? (string) $service->product_modal : '',
            'price' => isset($service->price) ? (float) $service->price : 0,
            'date_of_purchase' => isset($service->date_of_purchase) ? (string) $service->date_of_purchase : null,
            'service_interval' => isset($service->service_interval) ? (int) $service->service_interval : 0,
            'total_services' => isset($service->total_services) ? (int) $service->total_services : 0,
        ];
    }

    private function getServiceRequestData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'id' => (int) ($requestData['id'] ?? $requestData['service_id'] ?? 0),
            'status' => array_key_exists('status', $requestData) ? (int) $requestData['status'] : null,
        ];
    }

    private function getCustomServiceRequestData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'id' => (int) ($requestData['id'] ?? $requestData['order_id'] ?? 0),
            'order_id' => (int) ($requestData['order_id'] ?? $requestData['id'] ?? 0),
            'service_id' => (int) ($requestData['service_id'] ?? 0),
            'customer_name' => trim((string) ($requestData['customer_name'] ?? $requestData['name'] ?? '')),
            'mobile' => $this->normalizeMobile($requestData['mobile'] ?? $requestData['customer_mobile'] ?? ''),
            'address' => trim((string) ($requestData['address'] ?? '')),
            'product_name' => trim((string) ($requestData['product_name'] ?? '')),
            'total_services' => (int) ($requestData['total_services'] ?? 0),
            'service_interval' => (int) ($requestData['service_interval'] ?? 0),
            'start_service_date' => trim((string) ($requestData['start_service_date'] ?? $requestData['date_of_purchase'] ?? '')),
        ];
    }

    private function getOrderIdFromServiceId($serviceId, $storeId)
    {
        $service = $this->db
            ->select('service_log.order_id')
            ->from('service_log')
            ->join('orders', 'orders.id = service_log.order_id', 'inner')
            ->where('service_log.id', (int) $serviceId)
            ->where('orders.store_id', (int) $storeId)
            ->get()
            ->row();

        return $service ? (int) $service->order_id : 0;
    }

    private function addMonthsClamped($startDateStr, $monthsToAdd)
    {
        if ((int) $monthsToAdd === 0) {
            return $startDateStr;
        }

        try {
            $date = new DateTime($startDateStr);
            $day = (int) $date->format('j');
            $date->modify('first day of +' . (int) $monthsToAdd . ' month');
            $lastDay = (int) $date->format('t');
            $date->setDate((int) $date->format('Y'), (int) $date->format('n'), min($day, $lastDay));
            return $date->format('Y-m-d');
        } catch (Exception $e) {
            return date('Y-m-d', strtotime('+' . (int) $monthsToAdd . ' month', strtotime($startDateStr)));
        }
    }

    private function replaceServiceSchedule($orderId, $customerId, $startServiceDate, $serviceInterval, $totalServices)
    {
        $this->db->where('order_id', (int) $orderId)->delete('service_log');
        $hasNotifyToday = $this->tableHasColumnCached('service_log', 'notify_today');
        $hasNotifyTomorrow = $this->tableHasColumnCached('service_log', 'notify_tomorrow');

        for ($i = 1; $i <= $totalServices; $i++) {
            $serviceDate = $this->addMonthsClamped($startServiceDate, $serviceInterval * ($i - 1));
            $row = [
                'order_id' => (int) $orderId,
                'customer_id' => (int) $customerId,
                'service_number' => $i,
                'assign_to' => 0,
                'status' => 0,
                'customer_status' => 0,
                'service_date' => $serviceDate,
                'created_at' => date('Y-m-d H:i:s'),
                'update_at' => date('Y-m-d'),
            ];
            if ($hasNotifyToday) {
                $row['notify_today'] = 0;
            }
            if ($hasNotifyTomorrow) {
                $row['notify_tomorrow'] = 0;
            }
            $this->db->insert('service_log', $row);
        }
    }

    private function getEmiById($emiId, $storeId = null)
    {
        $this->db
            ->select('
                emi_logs.*,
                customers.name AS customer_name,
                customers.mobile AS customer_mobile,
                customers.address AS customer_address,
                orders.product_name,
                orders.product_modal,
                orders.price,
                orders.down_payment,
                orders.emi_amount,
                orders.date_of_purchase,
                orders.emi_duration
            ')
            ->from('emi_logs')
            ->join('orders', 'orders.id = emi_logs.order_id', 'left')
            ->join('customers', 'customers.id = emi_logs.customer_id', 'left')
            ->where('emi_logs.id', (int) $emiId);

        if ($storeId !== null) {
            $this->db->where('orders.store_id', (int) $storeId);
        }

        return $this->db->get()->row();
    }

    private function buildEmiPayload($emi)
    {
        // ✅ EMI start date logic
        $emiStartDate = null;

        if (isset($emi->emi_number) && (int)$emi->emi_number === 1) {
            $emiStartDate = $emi->emi_date;
        }

        return [
            'id' => (int) $emi->id,

            'order_id' => isset($emi->order_id)
                ? (int) $emi->order_id
                : 0,

            'customer_id' => isset($emi->customer_id)
                ? (int) $emi->customer_id
                : 0,

            'emi_number' => isset($emi->emi_number)
                ? (int) $emi->emi_number
                : 0,

            'status' => isset($emi->status)
                ? (int) $emi->status
                : 0,

            'status_label' => (int)($emi->status ?? 0) === 1
                ? 'Paid'
                : 'Pending',

            'customer_status' => isset($emi->status_customer)
                ? (int) $emi->status_customer
                : 0,

            'emi_date' => isset($emi->emi_date)
                ? (string) $emi->emi_date
                : null,

            // ✅ ONLY EMI NUMBER 1 GETS VALUE
            'emi_start_date' => $emiStartDate,

            'update_at' => isset($emi->update_at)
                ? (string) $emi->update_at
                : null,

            'created_at' => isset($emi->created_at)
                ? (string) $emi->created_at
                : null,

            'customer_name' => isset($emi->customer_name)
                ? (string) $emi->customer_name
                : '',

            'customer_mobile' => isset($emi->customer_mobile)
                ? (string) $emi->customer_mobile
                : '',

            'customer_address' => isset($emi->customer_address)
                ? (string) $emi->customer_address
                : '',

            'product_name' => isset($emi->product_name)
                ? (string) $emi->product_name
                : '',

            'product_modal' => isset($emi->product_modal)
                ? (string) $emi->product_modal
                : '',

            'price' => isset($emi->price)
                ? (int) round((float) $emi->price)
                : 0,

            'down_payment' => isset($emi->down_payment)
                ? (int) round((float) $emi->down_payment)
                : 0,

            'emi_amount' => isset($emi->emi_amount)
                ? (int) round((float) $emi->emi_amount)
                : 0,

            'date_of_purchase' => isset($emi->date_of_purchase)
                ? (string) $emi->date_of_purchase
                : null,

            'emi_duration' => isset($emi->emi_duration)
                ? (int) $emi->emi_duration
                : 0,
        ];
    }
    private function getEmiRequestData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'id' => (int) ($requestData['id'] ?? $requestData['emi_id'] ?? 0),
            'status' => array_key_exists('status', $requestData) ? (int) $requestData['status'] : null,
        ];
    }

    private function buildAmcPayload($amc)
    {
        $today = strtotime(date('Y-m-d'));
        $endTs = !empty($amc->end_date) ? strtotime($amc->end_date) : null;
        $isActive = (int) ($amc->status ?? 0) === 1 && $endTs && $endTs >= $today;
        $daysLeft = $endTs ? (int) floor(($endTs - $today) / 86400) : 0;

        return [
            'id' => (int) $amc->id,
            'store_id' => (int) $amc->store_id,
            'customer_id' => (int) $amc->customer_id,
            'product_id' => (int) $amc->product_id,
            'customer_name' => isset($amc->customer_name) ? (string) $amc->customer_name : '',
            'customer_mobile' => isset($amc->customer_mobile) ? (string) $amc->customer_mobile : '',
            'customer_address' => isset($amc->customer_address) ? (string) $amc->customer_address : '',
            'product_name' => isset($amc->product_name) ? (string) $amc->product_name : '',
            'product_modal' => isset($amc->product_modal) ? (string) $amc->product_modal : '',
            'purchase_date' => isset($amc->date_of_purchase) ? (string) $amc->date_of_purchase : null,
            'purchase_price' => isset($amc->price) ? (float) $amc->price : 0,
            'start_date' => isset($amc->start_date) ? (string) $amc->start_date : '',
            'end_date' => isset($amc->end_date) ? (string) $amc->end_date : '',
            'amc_amount' => isset($amc->amc_amount) ? (float) $amc->amc_amount : 0,
            'status' => isset($amc->status) ? (int) $amc->status : 0,
            'status_label' => $isActive ? 'Active' : 'Expired',
            'days_left' => max($daysLeft, 0),
            'created_at' => isset($amc->created_at) ? (string) $amc->created_at : null,
        ];
    }

    private function getAmcRequestData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'id' => (int) ($requestData['id'] ?? $requestData['amc_id'] ?? 0),
            'customer_id' => (int) ($requestData['customer_id'] ?? 0),
            'customer_mobile' => $this->normalizeMobile($requestData['customer_mobile'] ?? $requestData['mobile'] ?? ''),
            'product_id' => (int) ($requestData['product_id'] ?? 0),
            'product_name' => trim((string) ($requestData['product_name'] ?? '')),
            'start_date' => trim((string) ($requestData['start_date'] ?? '')),
            'end_date' => trim((string) ($requestData['end_date'] ?? '')),
            'amc_amount' => trim((string) ($requestData['amc_amount'] ?? '')),
            'special_notes' => trim((string) ($requestData['special_notes'] ?? '')),
        ];
    }

    private function getOrderRequestData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'id' => (int) ($requestData['id'] ?? $requestData['order_id'] ?? 0),
            'customer_id' => (int) ($requestData['customer_id'] ?? 0),
            'customer_name' => trim((string) ($requestData['customer_name'] ?? $requestData['customerName'] ?? '')),
            'customer_mobile' => $this->normalizeMobile($requestData['customer_mobile'] ?? $requestData['customerMobile'] ?? ''),
            'address' => trim((string) ($requestData['address'] ?? '')),
            'product_name' => trim((string) ($requestData['product_name'] ?? '')),
            'product_modal' => trim((string) ($requestData['product_modal'] ?? $requestData['modal_numb'] ?? '')),
            'date_of_purchase' => trim((string) ($requestData['date_of_purchase'] ?? $requestData['purchasedate'] ?? '')),
            'start_service_date' => trim((string) ($requestData['start_service_date'] ?? '')),
            'price' => trim((string) ($requestData['price'] ?? '')),
            'down_payment' => trim((string) ($requestData['down_payment'] ?? '')),
            'emi_month' => (int) ($requestData['emi_month'] ?? $requestData['emi_duration'] ?? 0),
            'emi_date' => trim((string) ($requestData['emi_date'] ?? '')),
            'payment_type' => $requestData['payment_type'] ?? $requestData['customRadio'] ?? '',
            'service_interval' => (int) ($requestData['service_interval'] ?? 0),
            'total_services' => (int) ($requestData['total_services'] ?? 0),
        ];
    }

    private function isValidDate($date)
    {
        if (!is_string($date) || trim($date) === '') {
            return false;
        }

        $dt = DateTime::createFromFormat('Y-m-d', trim($date));

        return $dt && $dt->format('Y-m-d') === trim($date);
    }

    private function normalizePaymentType($paymentType)
    {
        $paymentType = strtolower(trim((string) $paymentType));

        if (in_array($paymentType, ['1', 'emi', 'installment'], true)) {
            return 1;
        }

        return 0;
    }

    private function getOrderById($orderId, $storeId)
    {
        return $this->db
            ->select('orders.*, customers.name AS customer_name, customers.mobile AS customer_mobile, customers.address AS customer_address')
            ->from('orders')
            ->join('customers', 'customers.id = orders.customer_id', 'left')
            ->where('orders.id', (int) $orderId)
            ->where('orders.store_id', (int) $storeId)
            ->get()
            ->row();
    }

    private function buildOrderPayload($order)
    {
        $emiLogs = $this->db
            ->where('order_id', (int) $order->id)
            ->order_by('emi_number', 'ASC')
            ->get('emi_logs')
            ->result();

        $serviceLogs = $this->db
            ->where('order_id', (int) $order->id)
            ->order_by('service_number', 'ASC')
            ->get('service_log')
            ->result();

        $completedServices = 0;
        foreach ($serviceLogs as $serviceLog) {
            if ((int) ($serviceLog->status ?? 0) === 1) {
                $completedServices++;
            }
        }
        $totalServicesCount = count($serviceLogs);

        return [
            'id' => (int) $order->id,
            'order_code' => 'ORD-' . str_pad((int) $order->id, 5, '0', STR_PAD_LEFT),
            'store_id' => (int) $order->store_id,
            'customer_id' => (int) $order->customer_id,
            'customer_name' => (string) ($order->customer_name ?? ''),
            'customer_mobile' => (string) ($order->customer_mobile ?? ''),
            'customer_address' => (string) ($order->customer_address ?? ''),
            'product_name' => isset($order->product_name) ? (string) $order->product_name : '',
            'product_modal' => isset($order->product_modal) ? (string) $order->product_modal : '',
            'date_of_purchase' => isset($order->date_of_purchase) ? (string) $order->date_of_purchase : null,
            'start_service_date' => isset($order->start_service_date) ? (string) $order->start_service_date : null,
            'price' => isset($order->price) ? (int) round((float) $order->price) : 0,
            'down_payment' => isset($order->down_payment) ? (int) round((float) $order->down_payment) : 0,
            'emi_amount' => isset($order->emi_amount) ? (int) round((float) $order->emi_amount) : 0,
            'emi_duration' => isset($order->emi_duration) ? (int) $order->emi_duration : 0,
            'emi_start_date'    => !empty($order->emi_date)
                ? date('Y-m-d', strtotime($order->emi_date))
                : null,

            'payment_type' => isset($order->payment_type) ? (int) $order->payment_type : 0,
            'payment_type_label' => (int) ($order->payment_type ?? 0) === 1 ? 'EMI' : 'Cash',
            'service_interval' => isset($order->service_interval) ? (int) $order->service_interval : 0,
            'total_services' => isset($order->total_services) ? (int) $order->total_services : 0,
            'completed_services' => $completedServices,
            'pending_services' => max(0, $totalServicesCount - $completedServices),
            'created_at' => isset($order->created_at) ? (string) $order->created_at : null,
            'emi_logs' => array_map(function ($emi) {
                return [
                    'id' => (int) $emi->id,
                    'emi_number' => isset($emi->emi_number) ? (int) $emi->emi_number : 0,
                    'status' => isset($emi->status) ? (int) $emi->status : 0,
                    'status_label' => (int) ($emi->status ?? 0) === 1 ? 'Paid' : 'Pending',
                    'status_customer' => isset($emi->status_customer) ? (int) $emi->status_customer : 0,
                    'emi_date' => isset($emi->emi_date) ? (string) $emi->emi_date : null,
                    'created_at' => isset($emi->created_at) ? (string) $emi->created_at : null,
                ];
            }, $emiLogs),
            'service_logs' => array_map(function ($service) {
                return [
                    'id' => (int) $service->id,
                    'service_number' => isset($service->service_number) ? (int) $service->service_number : 0,
                    'assign_to' => isset($service->assign_to) ? (int) $service->assign_to : 0,
                    'status' => isset($service->status) ? (int) $service->status : 0,
                    'customer_status' => isset($service->customer_status) ? (int) $service->customer_status : 0,
                    'service_date' => isset($service->service_date) ? (string) $service->service_date : null,
                    'created_at' => isset($service->created_at) ? (string) $service->created_at : null,
                ];
            }, $serviceLogs),
        ];
    }

    private function buildPlanCatalogPayload($plans)
    {
        $items = [];

        foreach ($plans as $plan) {
            $items[] = [
                'code' => (string) ($plan['code'] ?? ''),
                'name' => (string) ($plan['name'] ?? ''),
                'duration_days' => (int) ($plan['duration_days'] ?? 0),
                'duration_label' => (string) ($plan['duration_label'] ?? ''),
                'price' => (float) ($plan['price'] ?? 0),
                'price_label' => (string) ($plan['price_label'] ?? ''),
                'tag' => (string) ($plan['tag'] ?? ''),
                'accent' => (string) ($plan['accent'] ?? ''),
                'is_trial' => !empty($plan['is_trial']),
                'features' => array_values($plan['features'] ?? []),
            ];
        }

        return $items;
    }

    private function buildPlanSummaryPayload($summary)
    {
        if (!$summary) {
            return null;
        }

        $subscription = $summary['subscription'] ?? null;

        return [
            'is_trial' => !empty($summary['is_trial']),
            'is_expired' => !empty($summary['is_expired']),
            'is_last_day' => !empty($summary['is_last_day']),
            'days_left' => (int) ($summary['days_left'] ?? 0),
            'status_label' => (string) ($summary['status_label'] ?? ''),
            'plan_name' => (string) ($summary['plan_name'] ?? ''),
            'start_date' => (string) ($summary['start_date'] ?? ''),
            'end_date' => (string) ($summary['end_date'] ?? ''),
            'start_at' => (string) ($summary['start_at'] ?? ''),
            'end_at' => (string) ($summary['end_at'] ?? ''),
            'server_time' => date('Y-m-d H:i:s'),
            'server_timestamp' => time(),
            'amount' => (float) ($summary['amount'] ?? 0),
            'message' => (string) ($summary['message'] ?? ''),
            'trial_used' => !empty($summary['trial_used']),
            'can_purchase_plan' => !empty($summary['can_purchase_plan']),
            'purchase_locked_message' => (string) ($summary['purchase_locked_message'] ?? ''),
            'subscription' => $subscription ? [
                'id' => (int) ($subscription->id ?? 0),
                'user_id' => (int) ($subscription->user_id ?? 0),
                'plan_code' => (string) ($subscription->plan_code ?? ''),
                'plan_name' => (string) ($subscription->plan_name ?? ''),
                'duration_days' => (int) ($subscription->duration_days ?? 0),
                'amount' => (float) ($subscription->amount ?? 0),
                'is_trial' => (int) ($subscription->is_trial ?? 0),
                'status' => (string) ($subscription->status ?? ''),
                'start_date' => (string) ($subscription->start_date ?? ''),
                'start_at' => (string) ($subscription->start_at ?? ''),
                'end_date' => (string) ($subscription->end_date ?? ''),
                'end_at' => (string) ($subscription->end_at ?? ''),
                'created_at' => (string) ($subscription->created_at ?? ''),
                'updated_at' => (string) ($subscription->updated_at ?? ''),
            ] : null,
        ];
    }

    private function getPlanStatusPayload($userId)
    {
        $summary = $this->Plan_model->get_plan_summary((int) $userId);
        return $this->buildPlanSummaryPayload($summary);
    }

    private function resolvePlanTargetUser($authenticatedUser)
    {
        $targetUserId = (int) ($authenticatedUser->id ?? 0);

        if ($targetUserId <= 0) {
            return [
                null,
                $this->respond([
                    'status' => false,
                    'message' => 'Authenticated user not found.',
                ], 422)
            ];
        }

        $targetUser = $this->db
            ->where('id', $targetUserId)
            ->where('role', 2)
            ->get('users')
            ->row();

        if (!$targetUser) {
            return [
                null,
                $this->respond([
                    'status' => false,
                    'message' => 'Authenticated user not found.',
                ], 404)
            ];
        }

        return [$targetUser, null];
    }

    private function getProfileUpdateData()
    {
        $requestData = $this->getRequestPayload();
        $fields = ['name', 'store_name', 'email', 'mobile', 'address', 'instagram', 'facebook', 'website'];
        $data = [];

        foreach ($fields as $field) {
            if (array_key_exists($field, $requestData)) {
                $data[$field] = trim((string) $requestData[$field]);
            }
        }

        return $data;
    }

    private function getChangePasswordData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'mobile' => $this->normalizeMobile($requestData['mobile'] ?? ''),
            'password' => (string) ($requestData['password'] ?? ''),
            'confirm_password' => (string) ($requestData['confirm_password'] ?? ''),
        ];
    }

    private function getForgotPasswordData()
    {
        $requestData = $this->getRequestPayload();

        return [
            'identifier' => trim((string) ($requestData['identifier'] ?? $requestData['mobile'] ?? $requestData['email'] ?? '')),
            'password' => (string) ($requestData['password'] ?? ''),
            'confirm_password' => (string) ($requestData['confirm_password'] ?? ''),
        ];
    }

    public function register_send_otp()
    {
        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        $this->output->set_content_type('application/json');

        $data = $this->getRequestPayload();

        $name       = trim((string) ($data['name'] ?? ''));
        $store_name = trim((string) ($data['store_name'] ?? ''));
        $email      = trim((string) ($data['email'] ?? ''));
        $mobile     = $this->normalizeMobile($data['mobile'] ?? $data['phone'] ?? '');
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }

        if ($store_name === '' && $name !== '') {
            $store_name = $name;
        }

        if (
            empty($name) ||
            empty($email) ||
            empty($mobile)
        ) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Name, email and mobile are required.'
                ]));
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Please enter valid email address.'
                ]));
        }

        if (!preg_match('/^[0-9]{10}$/', $mobile)) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Please enter valid mobile number.'
                ]));
        }

        $mobileCandidates = $this->getMobileCandidates($mobile);
        if (!empty($mobileCandidates) && $this->db->where_in('mobile', $mobileCandidates)->get('users')->row()) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Mobile number already registered.'
                ]));
        }

        if ($this->db->where('email', $email)->get('users')->row()) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Email address already registered.'
                ]));
        }

        $otp = '123456';

        $this->db->where('mobile', $mobile)->delete('user_register_otps');

        $this->db->insert('user_register_otps', [
            'name' => $name,
            'store_name' => $store_name,
            'email' => $email,
            'mobile' => $mobile,
            'otp' => $otp,
            'expires_at' => date('Y-m-d H:i:s', strtotime('+10 minutes')),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code' => 200,
                'status' => true,
                'message' => 'OTP sent successfully.',
                'masked_mobile' => '******' . substr($mobile, -4)
            ]));
    }
    public function verify_register_otp()
    {
        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        $this->output->set_content_type('application/json');

        $data = $this->getRequestPayload();

        $mobile = $this->normalizeMobile($data['mobile'] ?? $data['phone'] ?? '');
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }
        $otp    = trim((string) ($data['otp'] ?? ''));

        if (empty($mobile) || empty($otp)) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Mobile and OTP are required.'
                ]));
        }

        $otp_row = $this->db
            ->where('mobile', $mobile)
            ->where('otp', $otp)
            ->order_by('id', 'DESC')
            ->get('user_register_otps')
            ->row();

        if (!$otp_row) {
            return $this->output
                ->set_status_header(401)
                ->set_output(json_encode([
                    'code' => 401,
                    'status' => false,
                    'message' => 'Invalid OTP.'
                ]));
        }

        if (strtotime($otp_row->expires_at) < time()) {
            return $this->output
                ->set_status_header(401)
                ->set_output(json_encode([
                    'code' => 401,
                    'status' => false,
                    'message' => 'OTP expired.'
                ]));
        }

        $mobileCandidates = $this->getMobileCandidates($otp_row->mobile);
        if (!empty($mobileCandidates) && $this->db->where_in('mobile', $mobileCandidates)->get('users')->row()) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Mobile number already registered.'
                ]));
        }

        if ($this->db->where('email', $otp_row->email)->get('users')->row()) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Email address already registered.'
                ]));
        }

        $this->db->insert('users', [
            'name' => $otp_row->name,
            'store_name' => $otp_row->store_name,
            'email' => $otp_row->email,
            'mobile' => $otp_row->mobile,
            'password' => '',
            'profile_image' => '',
            'role' => 2,
            'isActive' => 1,
            'created_on' => date('Y-m-d H:i:s')
        ]);

        $user_id = $this->db->insert_id();

        $start_date = date('Y-m-d');
        $end_date   = date('Y-m-d', strtotime('+1 day'));

        $this->db->insert('user_subscriptions', [
            'user_id' => $user_id,
            'plan_code' => 'trial',
            'plan_name' => 'Free Trial',
            'duration_days' => 1,
            'amount' => 0,
            'is_trial' => 1,
            'status' => 'trial',
            'start_date' => $start_date,
            'start_at' => date('Y-m-d H:i:s'),
            'end_date' => $end_date,
            'end_at' => date('Y-m-d H:i:s', strtotime('+1 day')),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $user = $this->db->where('id', $user_id)->get('users')->row();

        $this->db->where('mobile', $mobile)->delete('user_register_otps');

        if ($user && isset($user->id)) {
            $this->save_login_device_token((int) $user->id);
        }

        $userPayload = $this->attachPlanSummaryToUserPayload($this->buildUserPayload($user), (int) $user->id);

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code' => 200,
                'status' => true,
                'message' => 'Registered successfully.',
                'token' => $this->issueToken($user),
                'token_type' => 'Bearer',
                'data' => $userPayload
            ]));
    }
    public function login_send_otp()
    {
        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        $this->output->set_content_type('application/json');

        $input_data = $this->getRequestPayload();

        $mobile = $this->normalizeMobile($input_data['mobile'] ?? $input_data['phone'] ?? '');
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }

        // =========================
        // VALIDATION
        // =========================
        if (
            empty($mobile) ||
            !preg_match('/^[0-9]{10}$/', $mobile)
        ) {

            return $this->output
                ->set_status_header(422)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 422,
                    'message' => 'Valid mobile number is required',
                    'data' => null
                ]));
        }

        // =========================
        // CHECK USER
        // =========================
        $user = $this->findUserByMobile($mobile);

        if (!$user) {

            return $this->output
                ->set_status_header(404)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 404,
                    'message' => 'User not found',
                    'data' => null
                ]));
        }

        // =========================
        // ACCOUNT ACTIVE CHECK
        // =========================
        if (
            isset($user->isActive) &&
            (string)$user->isActive === '0'
        ) {

            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 400,
                    'message' => 'Your account is inactive. Please contact administrator.',
                    'data' => null
                ]));
        }

        // =========================
        // GENERATE OTP
        // =========================

        // Testing / Development uses 123456; Production uses random OTP + SMS
        if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
            $otp = (string) rand(100000, 999999);
            $this->send_otp_via_sms($mobile, $otp);
        } else {
            $otp = '123456';
        }

        // =========================
        // DELETE OLD OTP
        // =========================
        $this->db
            ->where('mobile', $mobile)
            ->delete('user_login_otps');

        // =========================
        // INSERT OTP
        // =========================
        $this->db->insert('user_login_otps', [
            'mobile' => $mobile,
            'otp' => $otp,
            'expires_at' => date(
                'Y-m-d H:i:s',
                strtotime('+10 minutes')
            ),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'status' => true,
                'code' => 200,
                'message' => 'OTP sent successfully',
                'masked_mobile' => '******' . substr($mobile, -4)
            ]));
    }
    public function verify_login_otp()
    {
        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        $this->output->set_content_type('application/json');

        $input_data = $this->getRequestPayload();

        $mobile = $this->normalizeMobile($input_data['mobile'] ?? $input_data['phone'] ?? '');
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }
        $otp    = trim((string) ($input_data['otp'] ?? ''));

        // =========================
        // VALIDATION
        // =========================
        if (
            empty($mobile) ||
            empty($otp)
        ) {

            return $this->output
                ->set_status_header(422)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 422,
                    'message' => 'Mobile and OTP are required',
                    'data' => null
                ]));
        }

        // =========================
        // CHECK USER
        // =========================
        $user = $this->findUserByMobile($mobile);

        if (!$user) {

            return $this->output
                ->set_status_header(404)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 404,
                    'message' => 'User not found',
                    'data' => null
                ]));
        }

        // =========================
        // ACCOUNT ACTIVE CHECK
        // =========================
        if (
            isset($user->isActive) &&
            (string)$user->isActive === '0'
        ) {

            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 400,
                    'message' => 'Your account is inactive. Please contact administrator.',
                    'data' => null
                ]));
        }

        // =========================
        // VERIFY OTP
        // =========================
        $otp_row = $this->db
            ->where('mobile', $mobile)
            ->where('otp', $otp)
            ->order_by('id', 'DESC')
            ->get('user_login_otps')
            ->row();

        if (!$otp_row) {

            return $this->output
                ->set_status_header(401)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 401,
                    'message' => 'Invalid OTP',
                    'data' => null
                ]));
        }

        // =========================
        // OTP EXPIRY CHECK
        // =========================
        if (
            strtotime($otp_row->expires_at) < time()
        ) {

            return $this->output
                ->set_status_header(401)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 401,
                    'message' => 'OTP expired',
                    'data' => null
                ]));
        }

        // =========================
        // DELETE USED OTP
        // =========================
        $this->db
            ->where('mobile', $mobile)
            ->delete('user_login_otps');

        if ($user && isset($user->id)) {
            $this->save_login_device_token((int) $user->id);
        }

        // =========================
        // BUILD USER PAYLOAD
        // =========================
        $userPayload = $this->attachPlanSummaryToUserPayload($this->buildUserPayload($user), (int) $user->id);

        // =========================
        // SUCCESS RESPONSE
        // =========================
        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'Login successful.',
                'token'   => $this->issueToken($user),
                'data'    => $userPayload,
            ]));
    }

    public function login()
    {
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Invalid request method.',
                ]));
        }

        $data = $this->getJsonInput();

        $identifier = trim((string) (
            $data['mobile']
            ?? $data['email']
            ?? $data['login']
            ?? $this->input->post('mobile', true)
            ?? $this->input->post('email', true)
            ?? $this->input->post('login', true)
        ));

        $password = (string) (
            $data['password']
            ?? $this->input->post('password', true)
        );

        // ✅ Validation
        if ($identifier === '' || $password === '') {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Mobile/email and password are required.',
                ]));
        }

        // ✅ Find user
        $user = $this->findUserForLogin($identifier);

        if (!$user) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'User not found with the provided mobile/email.',
                ]));
        }

        // ✅ Account active check
        if (isset($user->isActive) && (string) $user->isActive === '0') {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Your account is inactive. Please contact administrator.',
                ]));
        }

        // ✅ Password check
        if (!$this->isPasswordValid($password, (string) $user->password)) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Invalid password.',
                ]));
        }

        if ($user && isset($user->id)) {
            $this->save_login_device_token((int) $user->id);
        }

        // ✅ User Payload
        $userPayload = $this->attachPlanSummaryToUserPayload($this->buildUserPayload($user), (int) $user->id);

        // ✅ Final response
        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'Login successful.',
                'token'   => $this->issueToken($user),
                'data'    => $userPayload,
            ]));
    }
    public function send_otp_via_sms($mobileNo, $otp)
    {

        $message = "Hi $mobileNo\n\nYour Verification OTP is $otp Do not share this OTP with anyone for security reasons.\n\nRegards\nOMKARENT";



        $params = [

            'user' => 'Fitcketsp',

            'key' => '81a6b2f99cXX',

            'mobile' => '91' . $mobileNo,

            'message' => $message,

            'senderid' => 'OENTER',

            'accusage' => '1',

            'entityid' => '1401487200000053882',

            'tempid' => '1407168611506367587'

        ];



        $url = 'http://mobicomm.dove-sms.com/submitsms.jsp?' . http_build_query($params);



        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);



        if (curl_errno($ch)) {

            log_message('error', 'OTP SMS cURL Error: ' . curl_error($ch));

            curl_close($ch);

            return false;
        }



        curl_close($ch);

        log_message('info', "OTP sent to $mobileNo. Response: $response");

        // echo "<pre>";

        // print_r($response);

        // exit;

        // redirect('provider/dashboard');



        return $response;
    }
    public function me()
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        // ✅ Get fresh plan summary
        $planSummary = $this->getPlanStatusPayload((int) $user->id);
        $planExpired = !empty($planSummary['is_expired']);

        return $this->respond([
            'code'         => 200,
            'status'       => true,
            'message'      => 'User profile fetched successfully.',
            'plan_expired' => $planExpired,
            // ✅ If expired, send warning message for app to show alert
            'plan_alert'   => $planExpired ? [
                'show'    => true,
                'title'   => 'Plan Expired!',
                'message' => $planSummary['message'] ?? 'Your plan has expired. Please purchase a new plan.',
                'action'  => 'buy_plan',
            ] : null,
            'data'         => $this->buildUserPayload($user),
            'plan_status'  => $planSummary,
            'token_data'   => $payload,
        ]);
    }

    public function logout()
    {
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $this->remove_logout_device_token((int) $user->id);

        return $this->respond([
            'code' => 200,
            'status' => true,
            'message' => 'Logout successful. Please remove the token on the client side.',
            'data' => [
                'user' => $this->buildUserPayload($user),
                'logged_out_at' => date('Y-m-d H:i:s'),
                'token_expires_at' => isset($payload['exp']) ? date('Y-m-d H:i:s', (int) $payload['exp']) : null,
            ],
        ]);
    }

    public function category_list()
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $search = trim((string) ($this->getRequestPayload()['search'] ?? ''));
        $pagination = $this->getPaginationParams();
        $buildCategoryQuery = function () use ($user, $search) {
            $this->db
                ->from('categories')
                ->where('user_id', (int) $user->id);

            if ($search !== '') {
                $this->db->group_start()
                    ->like('name', $search)
                    ->group_end();
            }

            return $this->db;
        };
        $totalCategories = (int) $buildCategoryQuery()->count_all_results();
        $meta = $this->buildPaginationMeta($totalCategories, $pagination, [
            'user_id' => (int) $user->id,
            'search' => $search,
        ]);

        $categories = $buildCategoryQuery()
            ->order_by('id', 'DESC')
            ->limit($meta['per_page'], ($meta['page'] - 1) * $meta['per_page'])
            ->get()
            ->result();

        $categoryData = array_map(function ($category) use ($user) {
            return $this->buildCategoryPayload($category, $user->id);
        }, $categories);

        return $this->respond([
            'code' => 200,
            'status' => true,
            'message' => 'Category list fetched successfully.',
            'data' => $categoryData,
            'meta' => $meta,
        ]);
    }

    public function add_category()
    {
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCategoryRequestData();
        $name = $request['name'];

        if ($name === '') {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Category name is required.',
                ]));
        }

        if ($this->categoryNameExists($name, $user->id)) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Category name already exists.',
                ]));
        }

        // Insert category
        $this->db->insert('categories', [
            'user_id' => (int) $user->id,
            'name' => $name,
        ]);

        $categoryId = (int) $this->db->insert_id();
        $category = $this->getCategoryById($categoryId, $user->id);

        // Success
        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code' => 200,
                'status' => true,
                'message' => 'Category added successfully.',
                'data' => $this->buildCategoryPayload($category, $user->id),
            ]));
    }

    public function edit_category($id = 0)
    {
        $methodError = $this->ensureMethod('PUT');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCategoryRequestData();
        $categoryId = (int) ($id > 0 ? $id : $request['id']);
        $name = $request['name'];

        if ($categoryId <= 0 || $name === '') {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Category id and name are required.',
            ]);
            return;
        }

        $category = $this->getCategoryById($categoryId, $user->id);

        if (!$category) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Category not found.',
            ]);
            return;
        }

        if ($this->categoryNameExists($name, $user->id, $categoryId)) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Category name already exists.',
            ]);
            return;
        }

        $this->db
            ->where('id', $categoryId)
            ->where('user_id', (int) $user->id)
            ->update('categories', [
                'name' => $name,
            ]);

        $updatedCategory = $this->getCategoryById($categoryId, $user->id);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Category updated successfully.',
            'data' => $this->buildCategoryPayload($updatedCategory, $user->id),
        ]);
    }

    public function delete_category($id = 0)
    {
        $methodError = $this->ensureMethod('DELETE');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCategoryRequestData();
        $categoryId = (int) ($id > 0 ? $id : $request['id']);

        if ($categoryId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Category id is required.',
            ]);
            return;
        }

        $category = $this->getCategoryById($categoryId, $user->id);

        if (!$category) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Category not found.',
            ]);
            return;
        }

        $deletedProducts = (int) $this->db
            ->where('category_id', $categoryId)
            ->where('user_id', (int) $user->id)
            ->count_all_results('products');

        $this->db->delete('products', [
            'category_id' => $categoryId,
            'user_id' => (int) $user->id,
        ]);

        $this->db->delete('categories', [
            'id' => $categoryId,
            'user_id' => (int) $user->id,
        ]);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Category deleted successfully.',
            'data' => [
                'id' => $categoryId,
                'name' => (string) $category->name,
                'deleted_products' => $deletedProducts,
            ],
        ]);
    }

    public function product_list()
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $search = trim((string) ($this->getRequestPayload()['search'] ?? ''));
        $pagination = $this->getPaginationParams();
        $buildProductQuery = function () use ($user, $search) {
            $this->db
                ->select('products.*, categories.name AS category_name, users.name AS user_name')
                ->from('products')
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->join('users', 'users.id = products.user_id', 'left')
                ->where('products.user_id', (int) $user->id);

            if ($search !== '') {
                $this->db->group_start()
                    ->like('products.name', $search)
                    ->or_like('products.brand', $search)
                    ->or_like('products.unit', $search)
                    ->or_like('categories.name', $search)
                    ->group_end();
            }

            return $this->db;
        };
        $totalProducts = (int) $buildProductQuery()->count_all_results();
        $meta = $this->buildPaginationMeta($totalProducts, $pagination, [
            'user_id' => (int) $user->id,
            'search' => $search,
        ]);

        $products = $buildProductQuery()
            ->order_by('products.id', 'DESC')
            ->limit($meta['per_page'], ($meta['page'] - 1) * $meta['per_page'])
            ->get()
            ->result();

        $productData = array_map(function ($product) {
            return $this->buildProductPayload($product);
        }, $products);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Product list fetched successfully.',
            'data' => $productData,
            'meta' => $meta,
        ]);
    }

    public function catalog_list()
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $pagination = $this->getPaginationParams();
        $buildCatalogQuery = function () use ($user) {
            return $this->db
                ->from('catalog')
                ->where('admin_id', (int) $user->id);
        };
        $totalCatalogs = (int) $buildCatalogQuery()->count_all_results();
        $meta = $this->buildPaginationMeta($totalCatalogs, $pagination, [
            'admin_id' => (int) $user->id,
        ]);

        $catalogs = $buildCatalogQuery()
            ->order_by('id', 'DESC')
            ->limit($meta['per_page'], ($meta['page'] - 1) * $meta['per_page'])
            ->get()
            ->result();

        $catalogData = array_map(function ($catalog) {
            return $this->buildCatalogPayload($catalog);
        }, $catalogs);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Catalog list fetched successfully.',
            'data' => $catalogData,
            'meta' => $meta,
        ]);
    }

    public function add_catalog()
    {
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCatalogRequestData();

        if ($request['name'] === '' || $request['price'] === '') {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Catalog name and price are required.',
            ]);
            return;
        }

        if (!is_numeric($request['price']) || (float) $request['price'] < 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Please enter a valid price.',
            ]);
            return;
        }

        $uploadPath = FCPATH . 'uploads/catalog/';

        if (!is_dir($uploadPath)) {
            @mkdir($uploadPath, 0777, true);
        }

        if (!is_dir($uploadPath) || !is_writable($uploadPath)) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Catalog image upload folder is not writable.',
            ]);
            return;
        }

        $imageName = null;

        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = $uploadPath;
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 5120;
            $config['encrypt_name'] = true;

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                $imageName = $uploadData['file_name'];
            } else {
                http_response_code(400);
                echo json_encode([
                    'code' => 400,

                    'status' => false,
                    'message' => strip_tags($this->upload->display_errors('', '')),
                ]);
                return;
            }
        }

        $this->db->insert('catalog', [
            'admin_id' => (int) $user->id,
            'name' => $request['name'],
            'description' => $request['description'],
            'price' => (float) $request['price'],
            'image' => $imageName,
        ]);

        $catalogId = (int) $this->db->insert_id();
        $catalog = $this->getCatalogById($catalogId, (int) $user->id);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Catalog item added successfully.',
            'data' => $this->buildCatalogPayload($catalog),
        ]);
    }

    public function edit_catalog($id = 0)
    {
        $methodError = $this->ensureMethod('PUT');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCatalogRequestData();
        $catalogId = (int) ($id > 0 ? $id : $request['id']);

        if ($catalogId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Catalog id is required.',
            ]);
            return;
        }

        $catalog = $this->getCatalogById($catalogId, (int) $user->id);

        if (!$catalog) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Catalog item not found.',
            ]);
            return;
        }

        $uploadPath = FCPATH . 'uploads/catalog/';

        if (!is_dir($uploadPath)) {
            @mkdir($uploadPath, 0777, true);
        }

        $hasImage = !empty($_FILES['image']['name']);
        $hasTextField = ($request['name'] !== '' || $request['description'] !== '' || $request['price'] !== '');

        if (!$hasImage && !$hasTextField) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Please send at least one field or image to update.',
            ]);
            return;
        }

        $name = $request['name'] !== '' ? $request['name'] : (string) $catalog->name;
        $description = $request['description'] !== '' ? $request['description'] : (string) $catalog->description;
        $price = $request['price'] !== '' ? $request['price'] : $catalog->price;

        if ($name === '') {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Catalog name cannot be empty.',
            ]);
            return;
        }

        if ($price === '' || !is_numeric($price) || (float) $price < 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Please enter a valid price.',
            ]);
            return;
        }

        $imageName = $catalog->image;

        if ($hasImage) {
            $config['upload_path'] = $uploadPath;
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 5120;
            $config['encrypt_name'] = true;

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                $imageName = $uploadData['file_name'];

                if (!empty($catalog->image) && file_exists($uploadPath . $catalog->image)) {
                    @unlink($uploadPath . $catalog->image);
                }
            } else {
                http_response_code(400);
                echo json_encode([
                    'code' => 400,

                    'status' => false,
                    'message' => strip_tags($this->upload->display_errors('', '')),
                ]);
                return;
            }
        }

        $this->db
            ->where('id', $catalogId)
            ->where('admin_id', (int) $user->id)
            ->update('catalog', [
                'name' => $name,
                'description' => $description,
                'price' => (float) $price,
                'image' => $imageName,
            ]);

        $updatedCatalog = $this->getCatalogById($catalogId, (int) $user->id);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Catalog item updated successfully.',
            'data' => $this->buildCatalogPayload($updatedCatalog),
        ]);
    }

    public function delete_catalog($id = 0)
    {
        $methodError = $this->ensureMethod('DELETE');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCatalogRequestData();
        $catalogId = (int) ($id > 0 ? $id : $request['id']);

        if ($catalogId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Catalog id is required.',
            ]);
            return;
        }

        $catalog = $this->getCatalogById($catalogId, (int) $user->id);

        if (!$catalog) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Catalog item not found.',
            ]);
            return;
        }

        if (!empty($catalog->image) && file_exists(FCPATH . 'uploads/catalog/' . $catalog->image)) {
            @unlink(FCPATH . 'uploads/catalog/' . $catalog->image);
        }

        $this->db->delete('catalog', [
            'id' => $catalogId,
            'admin_id' => (int) $user->id,
        ]);

        http_response_code(200);
        echo json_encode([
            'status' => true,
            'message' => 'Catalog item deleted successfully.',
            'data' => [
                'id' => $catalogId,
                'name' => (string) $catalog->name,
            ],
        ]);
    }
    public function product_details($id = 0)
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $id = (int) $id;
        $product = $this->getProductById($id, $user->id);

        if (!$product) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Product not found.',
            ]);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Product details fetched successfully.',
            'data' => $this->buildProductPayload($product),
        ]);
    }

    public function add_product()
    {
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getProductRequestData();

        if ($request['name'] === '') {
            http_response_code(400);
            echo json_encode([
                'code' => 400,
                'status' => false,
                'message' => 'Product name is required.',
            ]);
            return;
        }

        if ($request['category_id'] > 0) {
            $category = $this->getOwnedCategory($request['category_id'], $user->id);

            if (!$category) {
                http_response_code(400);
                echo json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Invalid category selected.',
                ]);
                return;
            }
        }

        $insertData = [
            'user_id' => (int) $user->id,
            'name' => $request['name'],
            'category_id' => $request['category_id'] > 0 ? (int) $request['category_id'] : null,
            'brand' => $request['brand'],
            'unit' => $request['unit'] !== '' ? $request['unit'] : 'pcs',
            'quantity' => $request['quantity'] === '' ? 0 : (int) $request['quantity'],
            'purchase_price' => $request['purchase_price'] === '' ? 0 : (int) $request['purchase_price'],
            'sell_price' => $request['sell_price'] === '' ? null : (float) $request['sell_price'],
        ];

        $this->db->insert('products', $insertData);
        $productId = (int) $this->db->insert_id();
        $product = $this->getProductById($productId, $user->id);

        http_response_code(200);
        echo json_encode([
            'code' => 200,
            'status' => true,
            'message' => 'Product added successfully.',
            'data' => $this->buildProductPayload($product),
        ]);
    }

    public function edit_product($id = 0)
    {
        $methodError = $this->ensureMethod('PUT');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getProductRequestData();
        $productId = (int) ($id > 0 ? $id : $request['id']);

        if ($productId <= 0 || $request['name'] === '') {
            http_response_code(400);
            echo json_encode([
                'code' => 400,
                'status' => false,
                'message' => 'Product id and name are required.',
            ]);
            return;
        }

        $product = $this->getProductById($productId, $user->id);

        if (!$product) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,
                'status' => false,
                'message' => 'Product not found.',
            ]);
            return;
        }

        if ($request['category_id'] > 0) {
            $category = $this->getOwnedCategory($request['category_id'], $user->id);

            if (!$category) {
                http_response_code(400);
                echo json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Invalid category selected.',
                ]);
                return;
            }
        }

        $this->db
            ->where('id', $productId)
            ->where('user_id', (int) $user->id)
            ->update('products', [
                'name' => $request['name'],
                'category_id' => $request['category_id'] > 0 ? (int) $request['category_id'] : null,
                'brand' => $request['brand'],
                'unit' => $request['unit'] !== '' ? $request['unit'] : ($product->unit ?: 'pcs'),
                'quantity' => $request['quantity'] === '' ? 0 : (int) $request['quantity'],
                'purchase_price' => $request['purchase_price'] === '' ? 0 : (int) $request['purchase_price'],
                'sell_price' => $request['sell_price'] === '' ? null : (float) $request['sell_price'],
            ]);

        $updatedProduct = $this->getProductById($productId, $user->id);

        http_response_code(200);
        echo json_encode([
            'code' => 200,
            'status' => true,
            'message' => 'Product updated successfully.',
            'data' => $this->buildProductPayload($updatedProduct),
        ]);
    }

    public function delete_product($id = 0)
    {
        $methodError = $this->ensureMethod('DELETE');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getProductRequestData();
        $productId = (int) ($id > 0 ? $id : $request['id']);

        if ($productId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Product id is required.',
            ]);
            return;
        }

        $product = $this->getProductById($productId, $user->id);

        if (!$product) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Product not found.',
            ]);
            return;
        }

        $this->db->delete('products', [
            'id' => $productId,
            'user_id' => (int) $user->id,
        ]);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Product deleted successfully.',
            'data' => [
                'id' => $productId,
                'name' => (string) $product->name,
            ],
        ]);
    }

    public function profile_details()
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Profile details fetched successfully.',
            'data' => $this->buildProfilePayload($user),
        ]);
    }

    public function edit_profile()
    {
        $methodError = $this->ensureMethod('PUT');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $data = $this->getProfileUpdateData();

        if (isset($data['email'])) {
            if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode([
                    'code' => 400,

                    'status' => false,
                    'message' => 'Please enter a valid email address.',
                ]);
                return;
            }

            $emailExists = $this->db
                ->where('email', $data['email'])
                ->where('id !=', (int) $user->id)
                ->count_all_results('users');

            if ($emailExists > 0) {
                http_response_code(400);
                echo json_encode([
                    'code' => 400,

                    'status' => false,
                    'message' => 'Email address already registered.',
                ]);
                return;
            }
        }

        if (isset($data['name']) && $data['name'] === '') {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Name cannot be empty.',
            ]);
            return;
        }

        if (isset($data['store_name']) && $data['store_name'] === '') {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Store name cannot be empty.',
            ]);
            return;
        }

        if (!empty($_FILES['profile_image']['name'])) {
            $uploadPath = FCPATH . 'uploads/profile_img/';

            if (!is_dir($uploadPath)) {
                @mkdir($uploadPath, 0777, true);
            }

            $config['upload_path'] = $uploadPath;
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = true;

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('profile_image')) {
                $uploadData = $this->upload->data();
                $data['profile_image'] = 'uploads/profile_img/' . $uploadData['file_name'];
            } else {
                http_response_code(400);
                echo json_encode([
                    'code' => 400,

                    'status' => false,
                    'message' => strip_tags($this->upload->display_errors('', '')),
                ]);
                return;
            }
        }

        if (empty($data)) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Please send at least one field or profile image to update.',
            ]);
            return;
        }

        $this->db->where('id', (int) $user->id);
        $updated = $this->db->update('users', $data);

        if (!$updated) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Profile update failed.',
            ]);
            return;
        }

        $updatedUser = $this->db->get_where('users', ['id' => (int) $user->id])->row();

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Profile updated successfully.',
            'data' => $this->buildProfilePayload($updatedUser),
        ]);
    }

    public function change_password()
    {
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $data = $this->getChangePasswordData();
        $mobile = $data['mobile'];
        $password = $data['password'];
        $confirmPassword = $data['confirm_password'];

        if ($mobile === '' || $password === '' || $confirmPassword === '') {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Mobile number, password and confirm password are required.',
            ]);
            return;
        }

        if (strlen($mobile) < 10) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Please enter a valid mobile number.',
            ]);
            return;
        }

        if ($password !== $confirmPassword) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Password and confirm password do not match.',
            ]);
            return;
        }

        if (strlen($password) < 6) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Password must be at least 6 characters long.',
            ]);
            return;
        }

        $validMobiles = $this->getMobileCandidates($user->mobile);

        if (!in_array($mobile, $validMobiles, true)) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Entered mobile number does not match the logged in account.',
            ]);
            return;
        }

        $this->db->where('id', (int) $user->id);
        $updated = $this->db->update('users', [
            'password' => md5($password),
        ]);

        if (!$updated) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Failed to update password. Please try again.',
            ]);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Password changed successfully.',
            'data' => [
                'id' => (int) $user->id,
                'mobile' => (string) $user->mobile,
            ],
        ]);
    }

    public function complaint_list()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $store_id  = (int) $user->id;
        $search    = trim((string) ($this->input->get('search') ?? ''));
        $status    = strtolower(trim((string) ($this->input->get('status') ?? '')));
        $page      = max(1, (int) ($this->input->get('page') ?? 1));
        $per_page  = max(1, min(50, (int) ($this->input->get('per_page') ?? 10)));
        $offset    = ($page - 1) * $per_page;

        $counts = $this->db
            ->select('
            COUNT(*) AS total_complaints,
            SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS pending_complaints,
            SUM(CASE WHEN status IN (0, 2) THEN 1 ELSE 0 END) AS solved_complaints,
            SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) AS rejected_complaints
        ')
            ->from('complaint')
            ->where('store_id', $store_id)
            ->get()
            ->row();

        $applyComplaintFilters = function () use ($store_id, $status, $search) {
            $this->db->where('complaint.store_id', $store_id);

            if ($status === 'pending' || $status === '1') {
                $this->db->where('complaint.status', 1);
            } elseif (in_array($status, ['solved', 'approved', 'approve', '2', '0'], true)) {
                $this->db->where_in('complaint.status', [0, 2]);
            } elseif (in_array($status, ['reject', 'rejected', '3'], true)) {
                $this->db->where('complaint.status', 3);
            }

            if ($search !== '') {
                $this->db->group_start()
                    ->like('complaint.name', $search)
                    ->or_like('complaint.mobile', $search)
                    ->or_like('complaint.product_name', $search)
                    ->or_like('complaint.issue', $search)
                    ->group_end();
            }
        };

        $applyComplaintFilters();
        $total = (int) $this->db->from('complaint')->count_all_results();

        $applyComplaintFilters();
        $complaints = $this->db
            ->from('complaint')
            ->order_by('id', 'DESC')
            ->limit($per_page, $offset)
            ->get()
            ->result();

        $complaintData = array_map(function ($complaint) {
            return $this->buildComplaintPayload($complaint);
        }, $complaints);

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'code'                => 200,
                'status'              => true,
                'message'             => 'Complaint list fetched successfully.',
                'total_complaints'    => (int) ($counts->total_complaints ?? 0),
                'pending_complaints'  => (int) ($counts->pending_complaints ?? 0),
                'solved_complaints'   => (int) ($counts->solved_complaints ?? 0),
                'rejected_complaints' => (int) ($counts->rejected_complaints ?? 0),
                'data'                => $complaintData,
                'meta'                => [
                    'total'     => $total,
                    'page'      => $page,
                    'per_page'  => $per_page,
                    'last_page' => max(1, (int) ceil($total / $per_page)),
                ]
            ]));
    }
    private function getComplaintStatusLabel($status)
    {
        switch ((int) $status) {
            case 1:
                return 'Pending';
            case 0:
            case 2:
                return 'Approved';
            case 3:
                return 'Reject';
            default:
                return 'Unknown';
        }
    }
    public function complaint_details($id = 0)
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $store_id = (int) $user->id;
        $id       = (int) $id;

        if ($id <= 0) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Invalid complaint ID.',
                ]));
        }

        $complaint = $this->db
            ->from('complaint')
            ->where('id', $id)
            ->where('store_id', $store_id)
            ->get()
            ->row();

        if (!$complaint) {
            return $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'code'    => 404,
                    'status'  => false,
                    'message' => 'Complaint not found.',
                ]));
        }

        $data = $this->buildComplaintPayload($complaint);

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'Complaint details fetched successfully.',
                'data'    => $data,
            ]));
    }

    public function add_complaint()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $store_id = (int) $user->id;
        $raw = $this->getRequestPayload();
        $request = $this->getComplaintRequestData();

        $customerId = (int) ($raw['customer_id'] ?? 0);
        $orderId    = (int) ($raw['order_id'] ?? 0);

        $name          = $request['name'];
        $mobile        = $this->normalizeMobile($request['mobile']);
        $address       = $request['address'];
        $area          = $request['area'];
        $productName   = $request['product_name'];
        $serialNumber  = $request['serial_number'];
        $issue         = $request['issue'];
        $details       = $request['complain_details'];

        if ($customerId > 0) {
            $customer = $this->getOwnedCustomer($customerId, $store_id);
            if (!$customer) {
                return $this->errorResponse('Customer not found.');
            }
            if ($name === '') {
                $name = (string) ($customer->name ?? '');
            }
            if ($mobile === '') {
                $mobile = (string) ($customer->mobile ?? '');
            }
            if ($address === '') {
                $address = (string) ($customer->address ?? '');
            }
            if ($area === '') {
                $area = (string) ($customer->customer_area ?? $customer->address ?? '');
            }
        }

        if ($orderId > 0) {
            $order = $this->getOwnedOrder($orderId, $store_id);
            if (!$order) {
                return $this->errorResponse('Order not found.');
            }
            if ($customerId > 0 && (int) $order->customer_id !== $customerId) {
                return $this->errorResponse('Selected order does not belong to this customer.');
            }
            if ($productName === '') {
                $productName = (string) ($order->product_name ?? '');
            }
            if ($serialNumber === '') {
                $serialNumber = (string) ($order->product_modal ?? '');
            }
        }

        if ($name === '' || $mobile === '' || $productName === '' || $issue === '') {
            return $this->errorResponse('Name, mobile, product name and issue are required.');
        }

        if (strlen($mobile) < 10) {
            return $this->errorResponse('Please enter a valid mobile number.');
        }

        $insertData = [
            'store_id'         => $store_id,
            'name'             => $name,
            'mobile'           => $mobile,
            'address'          => $address,
            'area'             => $area !== '' ? $area : $address,
            'product_name'     => $productName,
            'status'           => 1,
            'status_customer'  => 1,
            'assign_to'        => 0,
            'issue'            => $issue,
            'serial_number'    => $serialNumber,
            'created_at'       => date('Y-m-d H:i:s'),
            'complain_details' => $details,
        ];

        $inserted    = $this->db->insert('complaint', $insertData);
        $complaintId = (int) $this->db->insert_id();

        if (!$inserted || $complaintId <= 0) {
            return $this->errorResponse('Failed to save complaint.');
        }

        $notifTitle   = 'New Complaint Received';
        $notifMessage = $name . ' raised a complaint for ' . $productName;

        try {
            $prevDbDebug = $this->db->db_debug;
            $this->db->db_debug = false;
            $notificationId = 0;

            $notifInserted = $this->db->insert('notifications', [
                'store_id'     => $store_id,
                'type'         => 'complaint',
                'title'        => $notifTitle,
                'message'      => $notifMessage,
                'reference_id' => $complaintId,
                'is_read'      => 0,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
            if ($notifInserted) {
                $notificationId = (int) $this->db->insert_id();
                $this->writeNotificationLog('COMPLAINT_DB_OK', 'Complaint notification saved in DB', [
                    'store_id' => $store_id,
                    'complaint_id' => $complaintId,
                    'notification_id' => $notificationId,
                ]);
            } else {
                $dbErr = $this->db->error();
                $this->writeNotificationLog('COMPLAINT_DB_ERR', 'Complaint notification DB insert failed', [
                    'store_id' => $store_id,
                    'complaint_id' => $complaintId,
                    'db_error' => $dbErr['message'] ?? 'unknown',
                ], 'error');
            }
            $this->db->db_debug = $prevDbDebug;

            $pushResult = $this->send_expo_push($store_id, $notifTitle, $notifMessage, [
                'type'            => 'complaint',
                'complaint_id'    => $complaintId,
                'notification_id' => $notificationId,
            ]);
            $this->writeNotificationLog('COMPLAINT_PUSH_DONE', 'Complaint push dispatch finished', [
                'store_id' => $store_id,
                'complaint_id' => $complaintId,
                'notification_id' => $notificationId,
                'push_sent' => is_array($pushResult) ? ($pushResult['sent_count'] ?? 0) : 0,
                'push_failed' => is_array($pushResult) ? ($pushResult['failed_count'] ?? 0) : 0,
                'no_tokens' => $pushResult === false,
            ]);
        } catch (\Throwable $e) {
            if (isset($prevDbDebug)) {
                $this->db->db_debug = $prevDbDebug;
            }
            $this->writeNotificationLog('COMPLAINT_ERR', 'Complaint push notification exception', [
                'store_id' => $store_id,
                'complaint_id' => $complaintId,
                'error' => $e->getMessage(),
            ], 'error');
        }

        $complaint = $this->getComplaintById($complaintId, $store_id);

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'Complaint added successfully.',
                'data'    => $this->buildComplaintPayload($complaint),
            ]));
    }

    public function update_complaint_status($id = 0)
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('PUT');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $requestData = $this->getRequestPayload();

        $complaintId = (int) (
            $id > 0
            ? $id
            : ($requestData['id'] ?? $requestData['complaint_id'] ?? 0)
        );

        $rawStatus = $requestData['status'] ?? null;
        $status = null;

        if (is_string($rawStatus)) {
            $normalizedStatus = strtolower(trim($rawStatus));
            if ($normalizedStatus === 'pending' || $normalizedStatus === '1') {
                $status = 1;
            } elseif (in_array($normalizedStatus, ['solved', 'approved', 'approve', '2', '0'], true)) {
                $status = 2;
            } elseif (in_array($normalizedStatus, ['reject', 'rejected', '3'], true)) {
                $status = 3;
            }
        } elseif ($rawStatus === 1) {
            $status = 1;
        } elseif ($rawStatus === 2 || $rawStatus === 0) {
            $status = 2;
        } elseif ($rawStatus === 3) {
            $status = 3;
        }

        if ($complaintId <= 0) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Complaint id is required.',
                ]));
        }

        if ($rawStatus === null || !in_array($status, [1, 2, 3], true)) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Status must be pending/1, solved/approved/2, or reject/3.',
                ]));
        }

        $complaint = $this->db
            ->from('complaint')
            ->where('id', $complaintId)
            ->where('store_id', (int) $user->id)
            ->get()
            ->row();

        if (!$complaint) {
            return $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'code'    => 404,
                    'status'  => false,
                    'message' => 'Complaint not found.',
                ]));
        }

        $updated = $this->db
            ->where('id', $complaintId)
            ->where('store_id', (int) $user->id)
            ->update('complaint', [
                'status' => $status
            ]);

        if (!$updated) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Complaint status update failed.',
                ]));
        }

        $updatedComplaint = $this->getComplaintById($complaintId, (int) $user->id);

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'Complaint status updated successfully.',
                'data'    => $this->buildComplaintPayload($updatedComplaint),
            ]));
    }

    public function delete_complaint($id = 0)
    {
        $methodError = $this->ensureMethod('DELETE');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getComplaintRequestData();
        $complaintId = (int) ($id > 0 ? $id : $request['id']);

        if ($complaintId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Complaint id is required.',
            ]);
            return;
        }

        $complaint = $this->getComplaintById($complaintId, $user->id);

        if (!$complaint) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Complaint not found.',
            ]);
            return;
        }

        $this->db->delete('complaint', [
            'id' => $complaintId,
            'store_id' => (int) $user->id,
        ]);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Complaint deleted successfully.',
            'data' => [
                'id' => $complaintId,
                'name' => (string) $complaint->name,
                'product_name' => (string) $complaint->product_name,
            ],
        ]);
    }

    public function amc_list()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) return $methodError;

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) return $errorResponse;

        $store_id  = (int) $user->id;
        $search    = trim((string) ($this->input->get('search') ?? ''));
        $status    = strtolower(trim((string) ($this->input->get('status') ?? '')));
        $page      = max(1, (int) ($this->input->get('page') ?? 1));
        $per_page  = max(1, min(50, (int) ($this->input->get('per_page') ?? 10)));
        $offset    = ($page - 1) * $per_page;
        $today     = date('Y-m-d');

        // Counts using real end_date check so expired contracts are always counted accurately
        $counts = $this->db
            ->select("
            COUNT(*) AS total_amc,
            SUM(CASE WHEN status = 1 AND end_date >= '$today' THEN 1 ELSE 0 END) AS active_amc,
            SUM(CASE WHEN status = 0 OR end_date < '$today' THEN 1 ELSE 0 END) AS expired_amc
        ", false)
            ->from('amc_customer')
            ->where('store_id', $store_id)
            ->get()
            ->row();

        $applyAmcFilters = function () use ($store_id, $status, $search, $today) {
            $this->db->where('amc_customer.store_id', $store_id);

            if ($status === 'active') {
                $this->db->where('amc_customer.status', 1);
                $this->db->where('amc_customer.end_date >=', $today);
            } elseif ($status === 'expired') {
                $this->db->group_start()
                    ->where('amc_customer.status', 0)
                    ->or_where('amc_customer.end_date <', $today)
                    ->group_end();
            }

            if ($search !== '') {
                $this->db->group_start()
                    ->like('customers.name', $search)
                    ->or_like('customers.mobile', $search)
                    ->or_like('amc_customer.product_name', $search)
                    ->group_end();
            }
        };

        $applyAmcFilters();
        $total = (int) $this->db
            ->select('amc_customer.id')
            ->from('amc_customer')
            ->join('customers', 'customers.id = amc_customer.customer_id', 'left')
            ->count_all_results();

        $applyAmcFilters();
        $amcs = $this->db
            ->select('
            amc_customer.*,
            customers.name AS customer_name,
            customers.mobile AS customer_mobile,
            customers.address AS customer_address,
            orders.product_modal,
            orders.date_of_purchase,
            orders.price
        ')
            ->from('amc_customer')
            ->join('customers', 'customers.id = amc_customer.customer_id', 'left')
            ->join('orders', 'orders.id = amc_customer.product_id', 'left')
            ->order_by('amc_customer.id', 'DESC')
            ->limit($per_page, $offset)
            ->get()
            ->result();

        $data = [];
        foreach ($amcs as $amc) {
            $payloadItem = $this->buildAmcPayload($amc);
            $payloadItem['amc_id'] = (int) $amc->id;
            $payloadItem['special_notes'] = isset($amc->special_notes) ? (string) $amc->special_notes : null;
            $data[] = $payloadItem;
        }

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code'        => 200,
                'status'      => true,
                'message'     => 'AMC list fetched successfully.',
                'total_amc'   => (int) ($counts->total_amc ?? 0),
                'active_amc'  => (int) ($counts->active_amc ?? 0),
                'expired_amc' => (int) ($counts->expired_amc ?? 0),
                'data'        => $data,
                'meta'        => [
                    'total'     => $total,
                    'page'      => $page,
                    'per_page'  => $per_page,
                    'last_page' => max(1, (int) ceil($total / $per_page)),
                ]
            ]));
    }

    public function amc_details($amc_id = 0)
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) return $methodError;

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) return $errorResponse;

        $store_id = (int) $user->id;
        $amc_id   = (int) $amc_id;

        if ($amc_id <= 0) {
            return $this->errorResponse('Valid amc_id is required');
        }

        $amc = $this->getAmcById($amc_id, $store_id);

        if (!$amc) {
            return $this->errorResponse('AMC record not found');
        }

        $logs = $this->db
            ->select('*')
            ->from('amc_logs')
            ->where('amc_id', $amc_id)
            ->where('store_id', $store_id)
            ->order_by('id', 'DESC')
            ->get()
            ->result();

        $log_data = [];
        foreach ($logs as $log) {
            $log_data[] = [
                'log_id'     => (int) $log->id,
                'action'     => $log->action,
                'old_data'   => $log->old_data ? json_decode($log->old_data) : null,
                'new_data'   => $log->new_data ? json_decode($log->new_data) : null,
                'created_at' => $log->created_at ?? null,
            ];
        }

        $details = $this->buildAmcPayload($amc);
        $details['amc_id'] = (int) $amc->id;
        $details['special_notes'] = $amc->special_notes ?? null;
        $startTs = !empty($amc->start_date) ? strtotime($amc->start_date) : null;
        $endTs   = !empty($amc->end_date) ? strtotime($amc->end_date) : null;
        $details['total_days'] = ($startTs && $endTs && $endTs >= $startTs)
            ? (int) floor(($endTs - $startTs) / 86400)
            : 0;
        $details['logs'] = $log_data;

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'AMC details fetched successfully.',
                'data'    => $details,
            ]));
    }
    public function get_customer()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $store_id = (int) $user->id;
        $search = trim($this->input->get('search') ?? '');

        // Step 1: Get customers
        $this->db->select('id, name, mobile,address')
            ->from('customers')
            ->where('store_id', $store_id);

        if (!empty($search)) {
            $this->db->group_start()
                ->like('name', $search)
                ->or_like('mobile', $search)
                ->group_end();
        }

        $customers = $this->db->get()->result();

        if (empty($customers)) {
            return $this->output
                ->set_status_header(200)
                ->set_output(json_encode([
                    'code' => 200,
                    'status' => true,
                    'data' => []
                ]));
        }

        // Step 2: Get all customer IDs
        $customer_ids = array_column($customers, 'id');

        // Step 3: Fetch products from orders table
        $orders = $this->db->select('customer_id, product_name')
            ->from('orders')
            ->where('store_id', $store_id)
            ->where_in('customer_id', $customer_ids)
            ->get()
            ->result();

        // Step 4: Map products to customers
        $product_map = [];
        foreach ($orders as $o) {
            $product_map[$o->customer_id][] = $o->product_name;
        }

        // Step 5: Final response
        $data = [];
        foreach ($customers as $c) {
            $data[] = [
                'id' => (int) $c->id,
                'name' => $c->name,
                'address' => $c->address,

                'mobile' => $c->mobile,
                'products' => $product_map[$c->id] ?? [] // empty array if no product
            ];
        }

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'status' => true,
                'code' => 200,
                'message' => 'Customers fetched successfully',
                'data' => $data
            ]));
    }
    // echo "<pre>";
    // print_r($);
    // die;
    public function add_amc()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) return $methodError;

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) return $errorResponse;

        $store_id = (int) $user->id;
        $input = $this->getRequestPayload();

        $required_common = ['start_date', 'end_date', 'amc_amount'];
        foreach ($required_common as $field) {
            if (empty($input[$field]) && $input[$field] !== '0' && $input[$field] !== 0) {
                return $this->errorResponse("$field is required");
            }
        }

        $product_id   = (int) ($input['product_id'] ?? 0);
        $product_name = trim((string) ($input['product_name'] ?? ''));

        if ($product_id <= 0 && $product_name === '') {
            return $this->errorResponse('product_name or product_id is required');
        }

        $startTs = strtotime((string) $input['start_date']);
        $endTs   = strtotime((string) $input['end_date']);
        if ($startTs === false || $endTs === false) {
            return $this->errorResponse('Valid start_date and end_date are required');
        }

        $start_date = date('Y-m-d', $startTs);
        $end_date   = date('Y-m-d', $endTs);
        $amc_amount = (float) $input['amc_amount'];
        $notes      = isset($input['special_notes']) ? trim((string) $input['special_notes']) : null;

        if ($end_date < $start_date) {
            return $this->errorResponse('End date must be greater than or equal to start date');
        }

        $customer_id = null;

        if (!empty($input['customer_id'])) {
            $customer_id = (int) $input['customer_id'];

            $customer = $this->db->get_where('customers', [
                'id' => $customer_id,
                'store_id' => $store_id
            ])->row();

            if (!$customer) {
                return $this->errorResponse('Customer not found');
            }
        } else {
            $newName = trim((string) ($input['name'] ?? $input['customer_name'] ?? ''));
            $newMobile = $this->normalizeMobile($input['mobile'] ?? $input['customer_mobile'] ?? '');
            if (strlen($newMobile) > 10) {
                $newMobile = substr($newMobile, -10);
            }

            if ($newName === '' || $newMobile === '') {
                return $this->errorResponse('name and mobile are required for new customer');
            }

            $existingCustomer = $this->db->get_where('customers', [
                'mobile' => $newMobile,
                'store_id' => $store_id
            ])->row();

            if ($existingCustomer) {
                $customer_id = (int) $existingCustomer->id;
            } else {
                $this->ensureCustomerStoreMobileIndex();
                $customerData = [
                    'store_id'   => $store_id,
                    'name'       => $newName,
                    'mobile'     => $newMobile,
                    'address'    => trim((string) ($input['address'] ?? '')),
                    'qr_path'    => '',
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $this->db->insert('customers', $customerData);
                $customer_id = (int) $this->db->insert_id();
            }
        }

        // Resolve order / product_id if supplied or matchable
        if ($product_id > 0) {
            $order = $this->getOwnedOrderForCustomer($product_id, $customer_id, $store_id);
            if (!$order) {
                return $this->errorResponse('Selected customer order/product not found');
            }
            if ($product_name === '') {
                $product_name = (string) $order->product_name;
            }
        } elseif ($product_name !== '') {
            $matchedOrder = $this->getOwnedOrderForCustomerByProductName($product_name, $customer_id, $store_id);
            if ($matchedOrder) {
                $product_id = (int) $matchedOrder->id;
            }
        }

        // Prevent duplicate active AMC for same customer + product in this store
        $duplicate = $this->db
            ->where('store_id', $store_id)
            ->where('customer_id', $customer_id)
            ->where('product_name', $product_name)
            ->where('status', 1)
            ->where('end_date >=', date('Y-m-d'))
            ->get('amc_customer')
            ->row();

        if ($duplicate) {
            return $this->errorResponse('Active AMC already exists for this product');
        }

        // Active if end_date >= today, otherwise Expired
        $status = (strtotime($end_date) >= strtotime(date('Y-m-d'))) ? 1 : 0;

        $amcData = [
            'customer_id'   => $customer_id,
            'product_id'    => $product_id > 0 ? $product_id : null,
            'store_id'      => $store_id,
            'product_name'  => $product_name,
            'start_date'    => $start_date,
            'end_date'      => $end_date,
            'amc_amount'    => $amc_amount,
            'special_notes' => $notes,
            'status'        => $status,
            'created_at'    => date('Y-m-d H:i:s')
        ];

        $this->db->insert('amc_customer', $amcData);

        if (!$this->db->affected_rows()) {
            return $this->errorResponse('Failed to add AMC');
        }

        $amc_id = (int) $this->db->insert_id();
        $this->db->insert('amc_logs', [
            'amc_id'      => $amc_id,
            'customer_id' => $customer_id,
            'store_id'    => $store_id,
            'action'      => 'created',
            'new_data'    => json_encode($amcData)
        ]);

        $amc = $this->getAmcById($amc_id, $store_id);
        $payloadItem = $this->buildAmcPayload($amc);
        $payloadItem['amc_id'] = (int) $amc->id;
        $payloadItem['special_notes'] = $amc->special_notes ?? null;

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'status'  => true,
                'code'    => 200,
                'message' => 'AMC added successfully',
                'data'    => $payloadItem,
            ]));
    }

    // -------------------------------
    // COMMON ERROR RESPONSE
    // -------------------------------
    private function errorResponse($message)
    {
        return $this->output
            ->set_status_header(400)
            ->set_output(json_encode([
                'status' => false,
                'code' => 400,
                'message' => $message
            ]));
    }


    public function update_amc($id = 0)
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('PUT');
        if ($methodError !== null) return $methodError;

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) return $errorResponse;

        $store_id = (int) $user->id;
        $input = $this->getRequestPayload();
        $amc_id = (int) ($id > 0 ? $id : ($input['amc_id'] ?? $input['id'] ?? 0));

        if ($amc_id <= 0) {
            return $this->errorResponse('amc_id is required');
        }

        $existing = $this->db->get_where('amc_customer', [
            'id' => $amc_id,
            'store_id' => $store_id
        ])->row();

        if (!$existing) {
            return $this->errorResponse('AMC not found');
        }

        $old_data = json_encode($existing);

        $product_id   = isset($input['product_id']) ? (int) $input['product_id'] : (int) ($existing->product_id ?? 0);
        if ($product_id > 0) {
            $ownedOrder = $this->getOwnedOrderForCustomer($product_id, (int) $existing->customer_id, $store_id);
            if (!$ownedOrder) {
                return $this->errorResponse('Selected customer order/product not found');
            }
        }
        $product_name = isset($input['product_name']) && trim((string) $input['product_name']) !== ''
            ? trim((string) $input['product_name'])
            : $existing->product_name;
        $start_date   = !empty($input['start_date']) ? date('Y-m-d', strtotime((string) $input['start_date'])) : $existing->start_date;
        $end_date     = !empty($input['end_date']) ? date('Y-m-d', strtotime((string) $input['end_date'])) : $existing->end_date;
        $amc_amount   = array_key_exists('amc_amount', $input) ? $input['amc_amount'] : $existing->amc_amount;
        $special_notes = array_key_exists('special_notes', $input) ? trim((string) $input['special_notes']) : ($existing->special_notes ?? null);

        if ($end_date < $start_date) {
            return $this->errorResponse('End date must be greater than or equal to start date');
        }

        $status = (strtotime($end_date) >= strtotime(date('Y-m-d'))) ? 1 : 0;

        $duplicate = $this->db
            ->where('store_id', $store_id)
            ->where('customer_id', $existing->customer_id)
            ->where('product_name', $product_name)
            ->where('status', 1)
            ->where('end_date >=', date('Y-m-d'))
            ->where('id !=', $amc_id)
            ->get('amc_customer')
            ->row();

        if ($duplicate) {
            return $this->errorResponse('Active AMC already exists for this product');
        }

        $update = [
            'product_id'    => $product_id > 0 ? $product_id : null,
            'product_name'  => $product_name,
            'start_date'    => $start_date,
            'end_date'      => $end_date,
            'amc_amount'    => $amc_amount,
            'special_notes' => $special_notes,
            'status'        => $status
        ];

        if ($end_date !== (string) ($existing->end_date ?? '')) {
            if ($this->db->field_exists('notify_today', 'amc_customer')) {
                $update['notify_today'] = 0;
            }
            if ($this->db->field_exists('notify_tomorrow', 'amc_customer')) {
                $update['notify_tomorrow'] = 0;
            }
        }

        $this->db->where('id', $amc_id)->where('store_id', $store_id)->update('amc_customer', $update);

        $this->db->insert('amc_logs', [
            'amc_id'      => $amc_id,
            'customer_id' => $existing->customer_id,
            'store_id'    => $store_id,
            'action'      => 'updated',
            'old_data'    => $old_data,
            'new_data'    => json_encode($update)
        ]);

        $updatedAmc = $this->getAmcById($amc_id, $store_id);
        $payloadItem = $this->buildAmcPayload($updatedAmc);
        $payloadItem['amc_id'] = (int) $updatedAmc->id;
        $payloadItem['special_notes'] = $updatedAmc->special_notes ?? null;

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'status'  => true,
                'code'    => 200,
                'message' => 'AMC updated successfully',
                'data'    => $payloadItem,
            ]));
    }

    public function delete_amc($amc_id = null)
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('DELETE');
        if ($methodError !== null) return $methodError;

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) return $errorResponse;

        $store_id = (int) $user->id;
        $request = $this->getAmcRequestData();
        $amc_id = (int) (!empty($amc_id) ? $amc_id : $request['id']);

        if ($amc_id <= 0) {
            return $this->errorResponse('Valid amc_id is required');
        }

        $existing = $this->db->get_where('amc_customer', [
            'id'       => $amc_id,
            'store_id' => $store_id
        ])->row();

        if (!$existing) {
            return $this->errorResponse('AMC not found');
        }

        $this->db->insert('amc_logs', [
            'amc_id'      => $amc_id,
            'customer_id' => $existing->customer_id,
            'store_id'    => $store_id,
            'action'      => 'deleted',
            'old_data'    => json_encode($existing),
            'new_data'    => null
        ]);

        $this->db->where('id', $amc_id)->where('store_id', $store_id)->delete('amc_customer');

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'status'  => true,
                'code'    => 200,
                'message' => 'AMC deleted successfully',
                'data'    => [
                    'id'     => $amc_id,
                    'amc_id' => $amc_id
                ]
            ]));
    }
    public function add_customer()
    {
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCustomerRequestData();
        $mobile  = $request['mobile'];
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }

        if ($request['name'] === '' || $mobile === '') {
            return $this->respond([
                'code' => 400,
                'status' => false,
                'message' => 'Customer name and mobile are required.',
            ], 400);
        }

        if (strlen($mobile) < 10) {
            return $this->respond([
                'code' => 400,
                'status' => false,
                'message' => 'Please enter a valid mobile number.',
            ], 400);
        }

        $existing = $this->db
            ->where('mobile', $mobile)
            ->where('store_id', (int) $user->id)
            ->get('customers')
            ->row();

        if ($existing) {
            return $this->respond([
                'code' => 400,
                'status' => false,
                'message' => 'Customer with this mobile number already exists.',
            ], 400);
        }

        $this->ensureCustomerStoreMobileIndex();
        $this->db->insert('customers', [
            'store_id'      => (int) $user->id,
            'name'          => $request['name'],
            'mobile'        => $mobile,
            'customer_area' => $request['customer_area'],
            'address'       => $request['address'],
            'qr_path'       => '',
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        $customerId = (int) $this->db->insert_id();
        $customer   = $this->getOwnedCustomer($customerId, (int) $user->id);

        return $this->respond([
            'code' => 200,
            'status' => true,
            'message' => 'Customer added successfully.',
            'data' => $this->buildCustomerPayload($customer),
        ], 200);
    }

    public function customer_list()
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $search = trim((string) ($this->getRequestPayload()['search'] ?? ''));
        $pagination = $this->getPaginationParams();
        $buildCustomerQuery = function () use ($user, $search) {
            $this->db->from('customers');
            $this->db->where('store_id', (int) $user->id);

            if ($search !== '') {
                $this->db->group_start()
                    ->like('name', $search)
                    ->or_like('mobile', $search)
                    ->or_like('address', $search)
                    ->group_end();
            }

            return $this->db;
        };
        $totalCustomers = (int) $buildCustomerQuery()->count_all_results();
        $meta = $this->buildPaginationMeta($totalCustomers, $pagination, [
            'store_id' => (int) $user->id,
            'search' => $search,
        ]);

        $customers = $buildCustomerQuery()
            ->order_by('id', 'DESC')
            ->limit($meta['per_page'], ($meta['page'] - 1) * $meta['per_page'])
            ->get()
            ->result();

        $data = array_map(function ($customer) {
            return $this->buildCustomerPayload($customer);
        }, $customers);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Customers fetched successfully.',
            'data' => $data,
            'total' => $meta['total'],
            'meta' => $meta,
        ]);
    }

    public function customer_details($id = 0)
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCustomerRequestData();
        $mobile = $request['mobile'];
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }
        $request['mobile'] = $mobile;
        $customerId = (int) ($id > 0 ? $id : $request['id']);

        if ($customerId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Customer id is required.',
            ]);
            return;
        }

        $customer = $this->getCustomerById($customerId, (int) $user->id);

        if (!$customer) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Customer not found.',
            ]);
            return;
        }

        $pagination = $this->getPaginationParams();
        $buildOrderQuery = function () use ($customerId, $user) {
            return $this->db
                ->select('id, product_name, product_modal, date_of_purchase, price, payment_type, created_at')
                ->from('orders')
                ->where('customer_id', $customerId)
                ->where('store_id', (int) $user->id);
        };
        $totalOrders = (int) $buildOrderQuery()->count_all_results();
        $ordersMeta = $this->buildPaginationMeta($totalOrders, $pagination, [
            'customer_id' => $customerId,
        ]);

        $orders = $buildOrderQuery()
            ->order_by('id', 'DESC')
            ->limit($ordersMeta['per_page'], ($ordersMeta['page'] - 1) * $ordersMeta['per_page'])
            ->get()
            ->result();

        $totalSpentRow = $this->db
            ->select('COALESCE(SUM(CAST(price AS DECIMAL(12,2))), 0) AS total_spent', false)
            ->from('orders')
            ->where('customer_id', $customerId)
            ->where('store_id', (int) $user->id)
            ->get()
            ->row();

        $amcs = $this->db
            ->from('amc_customer')
            ->where('customer_id', $customerId)
            ->where('store_id', (int) $user->id)
            ->order_by('id', 'DESC')
            ->get()
            ->result();

        http_response_code(200);
        echo json_encode([
            'code' => 200,
            'status' => true,
            'message' => 'Customer details fetched successfully.',
            'data' => $this->buildCustomerPayload($customer),
            'total_spent' => isset($totalSpentRow->total_spent) ? (float) $totalSpentRow->total_spent : 0,
            'orders' => array_map(function ($order) {
                return [
                    'id' => (int) $order->id,
                    'order_code' => 'ORD-' . str_pad((int) $order->id, 5, '0', STR_PAD_LEFT),
                    'product_name' => isset($order->product_name) ? (string) $order->product_name : '',
                    'product_modal' => isset($order->product_modal) ? (string) $order->product_modal : '',
                    'date_of_purchase' => isset($order->date_of_purchase) ? (string) $order->date_of_purchase : null,
                    'price' => isset($order->price) ? (float) $order->price : 0,
                    'payment_type' => isset($order->payment_type) ? (int) $order->payment_type : 0,
                    'created_at' => isset($order->created_at) ? (string) $order->created_at : null,
                ];
            }, $orders),
            'amcs' => array_map(function ($amc) {
                return $this->buildAmcPayload($amc);
            }, $amcs),
            'orders_meta' => $ordersMeta,
        ]);
    }

    public function service_list()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) return $methodError;

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) return $errorResponse;

        $store_id = (int) $user->id;
        $status   = strtolower(trim((string) ($this->input->get('status') ?? '')));
        $search   = trim((string) ($this->input->get('search') ?? ''));
        $rawMonth = strtolower(trim((string) ($this->input->get('month') ?? '')));
        $rawYear  = strtolower(trim((string) ($this->input->get('year') ?? '')));
        $forceAll = (string) ($this->input->get('all') ?? '') === '1';
        $page     = max(1, (int) ($this->input->get('page') ?? 1));
        $per_page = max(1, min(100, (int) ($this->input->get('per_page') ?? 10)));
        $offset   = ($page - 1) * $per_page;

        $filterYear  = null;
        $filterMonth = null;
        if (!$forceAll) {
            if ($rawYear !== '' && $rawYear !== 'all' && is_numeric($rawYear) && (int) $rawYear > 0) {
                $filterYear = (int) $rawYear;
            }
            if ($rawMonth !== '' && $rawMonth !== 'all') {
                if (is_numeric($rawMonth)) {
                    $m = (int) $rawMonth;
                    if ($m >= 1 && $m <= 12) {
                        $filterMonth = $m;
                    }
                } else {
                    $ts = strtotime("1 $rawMonth");
                    if ($ts !== false) {
                        $filterMonth = (int) date('m', $ts);
                    }
                }
            }
            if ($rawMonth === '' && $rawYear === '') {
                $filterYear  = (int) date('Y');
                $filterMonth = (int) date('m');
            }
        }

        $statusValue = null;
        if ($status === 'completed' || $status === 'done' || $status === '1') {
            $statusValue = 1;
        } elseif ($status === 'pending' || $status === '0') {
            $statusValue = 0;
        }

        // Get counts (for selected month/year filters)
        $this->db
            ->select('
            COUNT(*) AS total_services,
            SUM(CASE WHEN service_log.status = 0 THEN 1 ELSE 0 END) AS pending_services,
            SUM(CASE WHEN service_log.status = 1 THEN 1 ELSE 0 END) AS completed_services
        ')
            ->from('service_log')
            ->join('orders', 'orders.id = service_log.order_id', 'left')
            ->where('orders.store_id', $store_id);

        if ($filterYear !== null) {
            $this->db->where('YEAR(service_log.service_date)', $filterYear);
        }
        if ($filterMonth !== null) {
            $this->db->where('MONTH(service_log.service_date)', $filterMonth);
        }

        $counts = $this->db->get()->row();

        $applyServiceFilters = function () use ($store_id, $filterYear, $filterMonth, $statusValue, $search) {
            $this->db->where('orders.store_id', $store_id);

            if ($filterYear !== null) {
                $this->db->where('YEAR(service_log.service_date)', $filterYear);
            }
            if ($filterMonth !== null) {
                $this->db->where('MONTH(service_log.service_date)', $filterMonth);
            }

            if ($statusValue !== null) {
                $this->db->where('service_log.status', $statusValue);
            }

            if ($search !== '') {
                $this->db->group_start()
                    ->like('customers.name', $search)
                    ->or_like('customers.mobile', $search)
                    ->or_like('orders.product_name', $search)
                    ->or_like('orders.product_modal', $search)
                    ->group_end();
            }
        };

        $applyServiceFilters();
        $total = (int) $this->db
            ->from('service_log')
            ->join('orders', 'orders.id = service_log.order_id', 'left')
            ->join('customers', 'customers.id = service_log.customer_id', 'left')
            ->count_all_results();

        $applyServiceFilters();
        $services = $this->db
            ->select('
            service_log.*,
            customers.name AS customer_name,
            customers.mobile AS customer_mobile,
            customers.address AS customer_address,
            orders.product_name,
            orders.product_modal,
            orders.price,
            orders.date_of_purchase,
            orders.service_interval,
            orders.total_services
        ')
            ->from('service_log')
            ->join('orders', 'orders.id = service_log.order_id', 'left')
            ->join('customers', 'customers.id = service_log.customer_id', 'left')
            ->order_by('service_log.service_date', 'DESC')
            ->order_by('service_log.service_number', 'DESC')
            ->limit($per_page, $offset)
            ->get()
            ->result();

        $data = array_map(function ($service) {
            return $this->buildServicePayload($service);
        }, $services);

        $totalPages = max(1, (int) ceil($total / $per_page));

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code'                => 200,
                'status'              => true,
                'message'             => 'Services fetched successfully.',
                'total_services'      => (int) ($counts->total_services ?? 0),
                'pending_services'    => (int) ($counts->pending_services ?? 0),
                'completed_services'  => (int) ($counts->completed_services ?? 0),
                'month'               => $filterMonth !== null ? date('F', strtotime("2000-$filterMonth-01")) : 'All',
                'year'                => $filterYear,
                'data'                => $data,
                'meta'                => [
                    'total'        => $total,
                    'per_page'     => $per_page,
                    'current_page' => $page,
                    'total_pages'  => $totalPages,
                    'has_next'     => $page < $totalPages,
                    'has_prev'     => $page > 1,
                ],
            ]));
    }
    public function service_notification_cron()
    {
        header('Content-Type: application/json');
        $force = ((string) $this->input->get('force') === '1');
        $storeFilter = max(0, (int) ($this->input->get('store_id') ?? 0));
        $this->writeNotificationLog('CRON_HTTP', 'service_notification_cron triggered', [
            'ip' => $this->input->ip_address(),
            'force' => $force,
            'store_id' => $storeFilter,
        ]);
        $summary = $this->run_service_notification_cron($storeFilter, $force);

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => true,
                'code'    => 200,
                'message' => 'Service notifications processed successfully.',
                'data'    => $summary,
            ]));
    }

    public function amc_notification_cron()
    {
        header('Content-Type: application/json');
        $force = ((string) $this->input->get('force') === '1');
        $storeFilter = max(0, (int) ($this->input->get('store_id') ?? 0));
        $this->writeNotificationLog('CRON_HTTP', 'amc_notification_cron triggered', [
            'ip' => $this->input->ip_address(),
            'force' => $force,
            'store_id' => $storeFilter,
        ]);
        $summary = $this->run_amc_notification_cron($storeFilter, $force);

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => true,
                'code'    => 200,
                'message' => 'AMC notifications processed successfully.',
                'data'    => $summary,
            ]));
    }

    public function plan_notification_cron()
    {
        header('Content-Type: application/json');
        $force = ((string) $this->input->get('force') === '1');
        $storeFilter = max(0, (int) ($this->input->get('store_id') ?? 0));
        $this->writeNotificationLog('CRON_HTTP', 'plan_notification_cron triggered', [
            'ip' => $this->input->ip_address(),
            'force' => $force,
            'store_id' => $storeFilter,
        ]);
        $summary = [
            'active_plans'  => $this->run_plan_expiry_notification_cron($storeFilter, $force),
            'expired_plans' => $this->run_expired_plan_limited_notifications($storeFilter, $force),
        ];

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => true,
                'code'    => 200,
                'message' => 'Plan expiry notifications processed successfully.',
                'data'    => $summary,
            ]));
    }

    public function daily_notification_cron()
    {
        header('Content-Type: application/json');
        $force = ((string) $this->input->get('force') === '1');
        $storeFilter = max(0, (int) ($this->input->get('store_id') ?? 0));
        $this->writeNotificationLog('CRON_HTTP', 'daily_notification_cron triggered', [
            'ip'          => $this->input->ip_address(),
            'server_time' => date('Y-m-d H:i:s'),
            'timezone'    => date_default_timezone_get(),
            'force'       => $force,
            'store_id'    => $storeFilter,
        ]);

        $summary = [
            'date'          => date('Y-m-d'),
            'server_time'   => date('H:i:s'),
            'timezone'      => date_default_timezone_get(),
            'forced'        => $force,
            'service'       => $this->run_service_notification_cron($storeFilter, $force),
            'emi'           => $this->run_emi_notification_cron($storeFilter, $force),
            'amc'           => $this->run_amc_notification_cron($storeFilter, $force),
            'plan'          => $this->run_plan_expiry_notification_cron($storeFilter, $force),
            'expired_plans' => $this->run_expired_plan_limited_notifications($storeFilter, $force),
        ];

        $this->writeNotificationLog('CRON_DAILY_DONE', 'daily_notification_cron finished', $summary);

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => true,
                'code'    => 200,
                'message' => 'Daily Service, EMI, AMC and Plan notifications processed successfully.',
                'data'    => $summary,
            ]));
    }

    public function service_details($id = 0)
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getServiceRequestData();
        $serviceId = (int) ($id > 0 ? $id : $request['id']);

        if ($serviceId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,
                'status' => false,
                'message' => 'Service id is required.',
            ]);
            return;
        }

        $service = $this->getServiceById($serviceId, (int) $user->id);

        if (!$service) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,
                'status' => false,
                'message' => 'Service not found.',
            ]);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'code' => 200,
            'status' => true,
            'message' => 'Service details fetched successfully.',
            'data' => $this->buildServicePayload($service),
        ]);
    }

    public function update_service($id = 0)
    {
        $methodError = $this->ensureMethod('PUT');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getServiceRequestData();
        $serviceId = (int) ($id > 0 ? $id : $request['id']);

        if ($serviceId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Service id is required.',
            ]);
            return;
        }

        $service = $this->getServiceById($serviceId, (int) $user->id);

        if (!$service) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Service not found.',
            ]);
            return;
        }

        if ($request['status'] === null) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Status is required.',
            ]);
            return;
        }

        if (!in_array((int) $request['status'], [0, 1], true)) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Service status must be 0 or 1.',
            ]);
            return;
        }

        $this->db->where('id', $serviceId)->update('service_log', [
            'status' => (int) $request['status'],
            'update_at' => date('Y-m-d'),
        ]);
        $updatedService = $this->getServiceById($serviceId, (int) $user->id);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Service status updated successfully.',
            'data' => $this->buildServicePayload($updatedService),
        ]);
    }

    public function add_custom_service()
    {
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCustomServiceRequestData();
        $mobile = $request['mobile'];
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }
        $request['mobile'] = $mobile;

        if (
            $request['customer_name'] === '' ||
            $request['mobile'] === '' ||
            $request['address'] === '' ||
            $request['product_name'] === ''
        ) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Customer name, mobile, address and product name are required.',
            ]);
            return;
        }

        if (strlen($request['mobile']) < 10) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Please enter a valid mobile number.',
            ]);
            return;
        }

        if ($request['total_services'] <= 0 || $request['service_interval'] <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Total services and service interval must be greater than 0.',
            ]);
            return;
        }

        if (!$this->isValidDate($request['start_service_date'])) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Start service date must be in Y-m-d format.',
            ]);
            return;
        }

        $customer = $this->getOwnedCustomerByMobile($request['mobile'], (int) $user->id);
        if (!$customer) {
            $this->ensureCustomerStoreMobileIndex();
        }

        $this->db->trans_start();

        if ($customer) {
            $customerId = (int) $customer->id;
            $this->db
                ->where('id', $customerId)
                ->where('store_id', (int) $user->id)
                ->update('customers', [
                    'name' => $request['customer_name'],
                    'address' => $request['address'],
                ]);
        } else {
            $this->db->insert('customers', [
                'store_id' => (int) $user->id,
                'name' => $request['customer_name'],
                'mobile' => $request['mobile'],
                'address' => $request['address'],
                'qr_path' => '',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $customerId = (int) $this->db->insert_id();
        }

        $this->db->insert('orders', [
            'store_id' => (int) $user->id,
            'customer_id' => $customerId,
            'product_name' => $request['product_name'],
            'product_modal' => '',
            'date_of_purchase' => $request['start_service_date'],
            'asign_to' => 0,
            'price' => 0,
            'down_payment' => 0,
            'emi_amount' => 0,
            'emi_duration' => 0,
            'payment_type' => 0,
            'service_interval' => $request['service_interval'],
            'start_service_date' => $request['start_service_date'],
            'total_services' => $request['total_services'],
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $orderId = (int) $this->db->insert_id();

        $this->replaceServiceSchedule(
            $orderId,
            $customerId,
            $request['start_service_date'],
            $request['service_interval'],
            $request['total_services']
        );

        $this->db->trans_complete();

        $order = $this->getOrderById($orderId, (int) $user->id);
        $serviceLogs = $this->db
            ->where('order_id', $orderId)
            ->order_by('service_number', 'ASC')
            ->get('service_log')
            ->result();

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Custom service added successfully.',
            'data' => [
                'order' => $this->buildOrderPayload($order),
                'service_logs' => array_map(function ($service) {
                    return [
                        'id' => (int) $service->id,
                        'service_number' => (int) ($service->service_number ?? 0),
                        'service_date' => isset($service->service_date) ? (string) $service->service_date : null,
                        'status' => (int) ($service->status ?? 0),
                    ];
                }, $serviceLogs),
            ],
        ]);
    }

    public function edit_custom_service($id = 0)
    {
        $method = strtoupper((string) $this->input->method(true));
        if (!in_array($method, ['POST', 'PUT'], true)) {
            return $this->respond([
                'status' => false,
                'message' => 'Invalid request method. Use POST or PUT.',
            ], 405);
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCustomServiceRequestData();
        $mobile = $request['mobile'];
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }
        $request['mobile'] = $mobile;
        $orderId = (int) ($id > 0 ? $id : $request['order_id']);

        if ($orderId <= 0 && $request['service_id'] > 0) {
            $orderId = $this->getOrderIdFromServiceId($request['service_id'], (int) $user->id);
        }

        if ($orderId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Order id or service id is required.',
            ]);
            return;
        }

        $order = $this->getOwnedOrder($orderId, (int) $user->id);

        if (!$order) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Custom service order not found.',
            ]);
            return;
        }

        if (
            $request['customer_name'] === '' ||
            $request['mobile'] === '' ||
            $request['address'] === '' ||
            $request['product_name'] === ''
        ) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Customer name, mobile, address and product name are required.',
            ]);
            return;
        }

        if (strlen($request['mobile']) < 10) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Please enter a valid mobile number.',
            ]);
            return;
        }

        if ($request['total_services'] <= 0 || $request['service_interval'] <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Total services and service interval must be greater than 0.',
            ]);
            return;
        }

        if (!$this->isValidDate($request['start_service_date'])) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Start service date must be in Y-m-d format.',
            ]);
            return;
        }

        $customer = $this->getOwnedCustomerByMobile($request['mobile'], (int) $user->id);
        $customerId = (int) $order->customer_id;

        $this->db->trans_start();

        if ($customer && (int) $customer->id !== $customerId) {
            $customerId = (int) $customer->id;
            $this->db
                ->where('id', $customerId)
                ->where('store_id', (int) $user->id)
                ->update('customers', [
                    'name' => $request['customer_name'],
                    'address' => $request['address'],
                ]);
        } else {
            $this->db
                ->where('id', (int) $order->customer_id)
                ->where('store_id', (int) $user->id)
                ->update('customers', [
                    'name' => $request['customer_name'],
                    'mobile' => $request['mobile'],
                    'address' => $request['address'],
                ]);
        }

        $this->db
            ->where('id', $orderId)
            ->where('store_id', (int) $user->id)
            ->update('orders', [
                'customer_id' => $customerId,
                'product_name' => $request['product_name'],
                'date_of_purchase' => $request['start_service_date'],
                'service_interval' => $request['service_interval'],
                'total_services' => $request['total_services'],
            ]);

        $this->replaceServiceSchedule(
            $orderId,
            $customerId,
            $request['start_service_date'],
            $request['service_interval'],
            $request['total_services']
        );

        $this->db->trans_complete();

        $updatedOrder = $this->getOrderById($orderId, (int) $user->id);
        $serviceLogs = $this->db
            ->where('order_id', $orderId)
            ->order_by('service_number', 'ASC')
            ->get('service_log')
            ->result();

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Custom service updated successfully.',
            'data' => [
                'order' => $this->buildOrderPayload($updatedOrder),
                'service_logs' => array_map(function ($service) {
                    return [
                        'id' => (int) $service->id,
                        'service_number' => (int) ($service->service_number ?? 0),
                        'service_date' => isset($service->service_date) ? (string) $service->service_date : null,
                        'status' => (int) ($service->status ?? 0),
                    ];
                }, $serviceLogs),
            ],
        ]);
    }

    public function emi_list()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) return $methodError;

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) return $errorResponse;

        $store_id = (int) $user->id;
        $status   = strtolower(trim((string) ($this->input->get('status') ?? '')));
        $search   = trim((string) ($this->input->get('search') ?? ''));
        $rawMonth = strtolower(trim((string) ($this->input->get('month') ?? '')));
        $rawYear  = strtolower(trim((string) ($this->input->get('year') ?? '')));
        $forceAll = (string) ($this->input->get('all') ?? '') === '1';
        $page     = max(1, (int) ($this->input->get('page') ?? 1));
        $per_page = max(1, min(100, (int) ($this->input->get('per_page') ?? 10)));
        $offset   = ($page - 1) * $per_page;

        $filterYear  = null;
        $filterMonth = null;
        if (!$forceAll) {
            if ($rawYear !== '' && $rawYear !== 'all' && is_numeric($rawYear) && (int) $rawYear > 0) {
                $filterYear = (int) $rawYear;
            }
            if ($rawMonth !== '' && $rawMonth !== 'all') {
                if (is_numeric($rawMonth)) {
                    $m = (int) $rawMonth;
                    if ($m >= 1 && $m <= 12) {
                        $filterMonth = $m;
                    }
                } else {
                    $ts = strtotime("1 $rawMonth");
                    if ($ts !== false) {
                        $filterMonth = (int) date('m', $ts);
                    }
                }
            }
            if ($rawMonth === '' && $rawYear === '') {
                $filterYear  = (int) date('Y');
                $filterMonth = (int) date('m');
            }
        }

        $statusValue = null;
        if ($status === 'paid' || $status === '1') {
            $statusValue = 1;
        } elseif ($status === 'pending' || $status === '0') {
            $statusValue = 0;
        }

        // Counts (for selected month/year filters)
        $this->db
            ->select('
                COUNT(*) AS total_emi,
                SUM(CASE WHEN emi_logs.status = 0 THEN 1 ELSE 0 END) AS pending_emi,
                SUM(CASE WHEN emi_logs.status = 1 THEN 1 ELSE 0 END) AS paid_emi
            ')
            ->from('emi_logs')
            ->join('orders', 'orders.id = emi_logs.order_id', 'left')
            ->where('orders.store_id', $store_id);

        if ($filterYear !== null) {
            $this->db->where('YEAR(emi_logs.emi_date)', $filterYear);
        }
        if ($filterMonth !== null) {
            $this->db->where('MONTH(emi_logs.emi_date)', $filterMonth);
        }

        $counts = $this->db->get()->row();

        $applyEmiFilters = function () use ($store_id, $filterYear, $filterMonth, $statusValue, $search) {
            $this->db->where('orders.store_id', $store_id);

            if ($filterYear !== null) {
                $this->db->where('YEAR(emi_logs.emi_date)', $filterYear);
            }
            if ($filterMonth !== null) {
                $this->db->where('MONTH(emi_logs.emi_date)', $filterMonth);
            }

            if ($statusValue !== null) {
                $this->db->where('emi_logs.status', $statusValue);
            }

            if ($search !== '') {
                $this->db->group_start()
                    ->like('customers.name', $search)
                    ->or_like('customers.mobile', $search)
                    ->or_like('orders.product_name', $search)
                    ->or_like('orders.product_modal', $search)
                    ->group_end();
            }
        };

        $applyEmiFilters();
        $total = (int) $this->db
            ->from('emi_logs')
            ->join('orders', 'orders.id = emi_logs.order_id', 'left')
            ->join('customers', 'customers.id = emi_logs.customer_id', 'left')
            ->count_all_results();

        $applyEmiFilters();
        $emis = $this->db
            ->select('
                emi_logs.*,
                customers.name AS customer_name,
                customers.mobile AS customer_mobile,
                customers.address AS customer_address,
                orders.product_name,
                orders.product_modal,
                orders.price,
                orders.down_payment,
                orders.emi_amount,
                orders.date_of_purchase,
                orders.emi_duration
            ')
            ->from('emi_logs')
            ->join('orders', 'orders.id = emi_logs.order_id', 'left')
            ->join('customers', 'customers.id = emi_logs.customer_id', 'left')
            ->order_by('emi_logs.emi_date', 'DESC')
            ->order_by('emi_logs.emi_number', 'DESC')
            ->limit($per_page, $offset)
            ->get()
            ->result();

        $data = array_map(function ($emi) {
            return $this->buildEmiPayload($emi);
        }, $emis);

        $totalPages = max(1, (int) ceil($total / $per_page));

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code'         => 200,
                'status'       => true,
                'message'      => 'EMI records fetched successfully.',
                'total_emi'    => (int) ($counts->total_emi ?? 0),
                'pending_emi'  => (int) ($counts->pending_emi ?? 0),
                'paid_emi'     => (int) ($counts->paid_emi ?? 0),
                'month'        => $filterMonth !== null ? date('F', strtotime("2000-$filterMonth-01")) : 'All',
                'year'         => $filterYear,
                'data'         => $data,
                'meta'         => [
                    'total'        => $total,
                    'per_page'     => $per_page,
                    'current_page' => $page,
                    'total_pages'  => $totalPages,
                    'has_next'     => $page < $totalPages,
                    'has_prev'     => $page > 1,
                ],
            ]));
    }
    public function emi_notification_cron()
    {
        header('Content-Type: application/json');
        $force = ((string) $this->input->get('force') === '1');
        $storeFilter = max(0, (int) ($this->input->get('store_id') ?? 0));
        $this->writeNotificationLog('CRON_HTTP', 'emi_notification_cron triggered', [
            'ip' => $this->input->ip_address(),
            'force' => $force,
            'store_id' => $storeFilter,
        ]);
        $summary = $this->run_emi_notification_cron($storeFilter, $force);

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => true,
                'code'    => 200,
                'message' => 'EMI notifications processed successfully.',
                'data'    => $summary,
            ]));
    }

    public function emi_details($id = 0)
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getEmiRequestData();
        $emiId = (int) ($id > 0 ? $id : $request['id']);

        if ($emiId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'EMI id is required.',
            ]);
            return;
        }

        $emi = $this->getEmiById($emiId, (int) $user->id);

        if (!$emi) {
            http_response_code(404);
            echo json_encode([
                'code' => 404,
                'status' => false,
                'message' => 'EMI record not found.',
            ]);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'EMI details fetched successfully.',
            'data' => $this->buildEmiPayload($emi),
        ]);
    }

    public function update_emi($id = 0)
    {
        $methodError = $this->ensureMethod('PUT');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getEmiRequestData();
        $emiId = (int) ($id > 0 ? $id : $request['id']);

        if ($emiId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'EMI id is required.',
            ]);
            return;
        }

        $emi = $this->getEmiById($emiId, (int) $user->id);

        if (!$emi) {
            http_response_code(404);
            echo json_encode([
                'code' => 404,
                'status' => false,
                'message' => 'EMI record not found.',
            ]);
            return;
        }

        if ($request['status'] === null) {
            http_response_code(400);
            echo json_encode([
                'status' => false,
                'code' => 400,

                'message' => 'Status is required.',
            ]);
            return;
        }

        if (!in_array((int) $request['status'], [0, 1], true)) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'EMI status must be 0 or 1.',
            ]);
            return;
        }

        $this->db->where('id', $emiId)->update('emi_logs', [
            'status' => (int) $request['status'],
            'update_at' => date('Y-m-d'),
        ]);
        $updatedEmi = $this->getEmiById($emiId, (int) $user->id);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'EMI status updated successfully.',
            'data' => $this->buildEmiPayload($updatedEmi),
        ]);
    }

    public function edit_customer($id = 0)
    {
        $methodError = $this->ensureMethod('PUT');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCustomerRequestData();
        $mobile = $request['mobile'];
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }
        $request['mobile'] = $mobile;
        $customerId = (int) ($id > 0 ? $id : $request['id']);

        if ($customerId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Customer id is required.',
            ]);
            return;
        }

        if ($request['name'] === '' || $request['mobile'] === '') {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Customer name and mobile are required.',
            ]);
            return;
        }

        if (strlen($request['mobile']) < 10) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Please enter a valid mobile number.',
            ]);
            return;
        }

        $customer = $this->getOwnedCustomer($customerId, (int) $user->id);

        if (!$customer) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Customer not found.',
            ]);
            return;
        }

        $mobileExists = $this->db
            ->where('mobile', $request['mobile'])
            ->where('store_id', (int) $user->id)
            ->where('id !=', $customerId)
            ->count_all_results('customers');

        if ($mobileExists > 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'This mobile number is already used by another customer.',
            ]);
            return;
        }

        $customerUpdateData = [
            'name' => $request['name'],
            'mobile' => $request['mobile'],
            'address' => $request['address'],
        ];
        if ($request['customer_area'] !== '') {
            $customerUpdateData['customer_area'] = $request['customer_area'];
        }

        $this->db
            ->where('id', $customerId)
            ->where('store_id', (int) $user->id)
            ->update('customers', $customerUpdateData);

        $updatedCustomer = $this->getOwnedCustomer($customerId, (int) $user->id);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Customer updated successfully.',
            'data' => $this->buildCustomerPayload($updatedCustomer),
        ]);
    }

    public function delete_customer($id = 0)
    {
        $methodError = $this->ensureMethod('DELETE');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getCustomerRequestData();
        $mobile = $request['mobile'];
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }
        $request['mobile'] = $mobile;
        $customerId = (int) ($id > 0 ? $id : $request['id']);

        if ($customerId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Customer id is required.',
            ]);
            return;
        }

        $customer = $this->getOwnedCustomer($customerId, (int) $user->id);

        if (!$customer) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Customer not found.',
            ]);
            return;
        }

        $orderIds = $this->db
            ->select('id')
            ->where('customer_id', $customerId)
            ->where('store_id', (int) $user->id)
            ->get('orders')
            ->result();

        $this->db->trans_start();

        if (!empty($orderIds)) {
            $orderIds = array_map(function ($order) {
                return (int) $order->id;
            }, $orderIds);

            $this->db->where_in('order_id', $orderIds)->delete('emi_logs');
            $this->db->where_in('order_id', $orderIds)->delete('service_log');
        }

        $this->db
            ->where('customer_id', $customerId)
            ->where('store_id', (int) $user->id)
            ->delete('amc_logs');

        $this->db
            ->where('customer_id', $customerId)
            ->where('store_id', (int) $user->id)
            ->delete('amc_customer');

        $this->db
            ->where('customer_id', $customerId)
            ->where('store_id', (int) $user->id)
            ->delete('orders');

        $this->db
            ->where('id', $customerId)
            ->where('store_id', (int) $user->id)
            ->delete('customers');

        $this->db->trans_complete();

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Customer deleted successfully.',
            'data' => [
                'id' => $customerId,
                'name' => (string) ($customer->name ?? ''),
                'mobile' => (string) ($customer->mobile ?? ''),
            ],
        ]);
    }

    public function order_list()
    {
        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $storeId    = (int) $user->id;
        $search     = trim((string) ($this->input->get('search') ?? ''));
        $customerId = (int) ($this->input->get('customer_id') ?? 0);
        $pagination = $this->getPaginationParams();

        $totalOrdersAll = (int) $this->db
            ->where('store_id', $storeId)
            ->count_all_results('orders');

        $thisMonthOrders = (int) $this->db
            ->where('store_id', $storeId)
            ->where('DATE(created_at) >=', date('Y-m-01'))
            ->where('DATE(created_at) <=', date('Y-m-t'))
            ->count_all_results('orders');

        $buildOrderQuery = function () use ($storeId, $search, $customerId) {
            $this->db
                ->select('orders.*, customers.name AS customer_name, customers.mobile AS customer_mobile, customers.address AS customer_address')
                ->from('orders')
                ->join('customers', 'customers.id = orders.customer_id', 'left')
                ->where('orders.store_id', $storeId);

            if ($customerId > 0) {
                $this->db->where('orders.customer_id', $customerId);
            }

            if ($search !== '') {
                $numericSearch = preg_replace('/\D+/', '', $search);
                $this->db->group_start()
                    ->like('customers.name', $search)
                    ->or_like('customers.mobile', $search)
                    ->or_like('orders.product_name', $search)
                    ->or_like('orders.product_modal', $search);
                if ($numericSearch !== '') {
                    $this->db->or_where('orders.id', (int) $numericSearch);
                }
                $this->db->group_end();
            }

            return $this->db;
        };

        $total = (int) $buildOrderQuery()->count_all_results();
        $meta = $this->buildPaginationMeta($total, $pagination, [
            'store_id' => $storeId,
            'search' => $search,
        ]);

        $orders = $buildOrderQuery()
            ->order_by('orders.id', 'DESC')
            ->limit($meta['per_page'], ($meta['page'] - 1) * $meta['per_page'])
            ->get()
            ->result();

        $orderData = array_map(function ($order) {
            return $this->buildOrderPayload($order);
        }, $orders);

        return $this->respond([
            'code'              => 200,
            'status'            => true,
            'message'           => 'Order list fetched successfully.',
            'total_orders'      => $totalOrdersAll,
            'this_month_orders' => $thisMonthOrders,
            'data'              => $orderData,
            'meta'              => $meta,
        ], 200);
    }

    public function edit_order($id = 0)
    {
        $methodError = $this->ensureMethod('PUT');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getOrderRequestData();
        $orderId = (int) ($id > 0 ? $id : $request['id']);

        if ($orderId <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Order id is required.',
            ]);
            return;
        }

        $order = $this->getOwnedOrder($orderId, (int) $user->id);

        if (!$order) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Order not found.',
            ]);
            return;
        }

        $productName = $request['product_name'];
        $productModal = $request['product_modal'];
        $purchaseDate = $request['date_of_purchase'];
        $price = (float) $request['price'];
        $downPayment = (float) ($request['down_payment'] === '' ? 0 : $request['down_payment']);
        $paymentType = $this->normalizePaymentType($request['payment_type'] === '' ? $order->payment_type : $request['payment_type']);
        $serviceInterval = max(0, (int) $request['service_interval']);
        $totalServices = max(0, (int) $request['total_services']);
        $emiMonths = max(0, (int) $request['emi_month']);

        if ($productName === '' || $purchaseDate === '' || $request['price'] === '') {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Product name, purchase date and price are required.',
            ]);
            return;
        }

        if (!$this->isValidDate($purchaseDate)) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Purchase date must be in Y-m-d format.',
            ]);
            return;
        }

        if ($price <= 0) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Price must be greater than 0.',
            ]);
            return;
        }

        if ($downPayment < 0 || $downPayment > $price) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Down payment must be between 0 and order price.',
            ]);
            return;
        }

        if ($paymentType === 1) {
            if ($emiMonths <= 0) {
                http_response_code(400);
                echo json_encode([
                    'code' => 400,

                    'status' => false,
                    'message' => 'EMI duration is required for EMI orders.',
                ]);
                return;
            }
        }

        $emiAmount = $paymentType === 1 && $emiMonths > 0 ? (int) round(($price - $downPayment) / $emiMonths) : 0;

        $startServiceDate = !empty($request['start_service_date'])
            ? $request['start_service_date']
            : (!empty($order->start_service_date)
                ? (string) $order->start_service_date
                : ($serviceInterval > 0
                    ? $this->addMonthsClamped($purchaseDate, $serviceInterval)
                    : $this->addMonthsClamped($purchaseDate, 1)));

        if (!empty($request['start_service_date']) && !$this->isValidDate($request['start_service_date'])) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,
                'status' => false,
                'message' => 'Start service date must be in Y-m-d format.',
            ]);
            return;
        }

        $emiDate = trim((string) $request['emi_date']);
        if ($paymentType === 1) {
            if ($emiDate === '') {
                $emiDate = !empty($order->emi_date)
                    ? (string) $order->emi_date
                    : $this->addMonthsClamped($purchaseDate, 1);
            } elseif (!$this->isValidDate($emiDate)) {
                http_response_code(400);
                echo json_encode([
                    'code' => 400,
                    'status' => false,
                    'message' => 'EMI date must be in Y-m-d format.',
                ]);
                return;
            }
        } else {
            $emiDate = null;
        }

        $this->db->trans_start();

        $orderUpdateData = [
            'product_name' => $productName,
            'product_modal' => $productModal,
            'date_of_purchase' => $purchaseDate,
            'price' => $price,
            'down_payment' => $downPayment,
            'emi_amount' => $emiAmount,
            'emi_duration' => $paymentType === 1 ? $emiMonths : 0,
            'payment_type' => $paymentType,
            'service_interval' => $serviceInterval,
            'total_services' => $totalServices,
            'emi_date' => $emiDate,
        ];

        if ($this->db->field_exists('start_service_date', 'orders')) {
            $orderUpdateData['start_service_date'] = $startServiceDate;
        }

        $this->db
            ->where('id', $orderId)
            ->where('store_id', (int) $user->id)
            ->update('orders', $orderUpdateData);

        // Keep pending service_log rows aligned if schedule parameters changed (preserve completed services)
        $serviceChanged = (
            (int) ($order->total_services ?? 0) !== $totalServices ||
            (int) ($order->service_interval ?? 0) !== $serviceInterval ||
            (string) ($order->date_of_purchase ?? '') !== $purchaseDate ||
            (!empty($request['start_service_date']) && (string) ($order->start_service_date ?? '') !== $startServiceDate)
        );
        if ($serviceChanged) {
            $completedRows = $this->db
                ->select('service_number')
                ->where('order_id', $orderId)
                ->where('status', 1)
                ->get('service_log')
                ->result();
            $completedNumbers = array_map(function ($r) {
                return (int) $r->service_number;
            }, $completedRows);

            $this->db
                ->where('order_id', $orderId)
                ->where('status', 0)
                ->delete('service_log');

            $hasServiceNotifyToday = $this->tableHasColumnCached('service_log', 'notify_today');
            $hasServiceNotifyTomorrow = $this->tableHasColumnCached('service_log', 'notify_tomorrow');
            for ($i = 1; $i <= $totalServices; $i++) {
                if (in_array($i, $completedNumbers, true)) {
                    continue;
                }
                $serviceDate = $this->addMonthsClamped($startServiceDate, $serviceInterval * ($i - 1));
                $serviceRow = [
                    'order_id' => $orderId,
                    'customer_id' => (int) $order->customer_id,
                    'service_number' => $i,
                    'assign_to' => 0,
                    'status' => 0,
                    'customer_status' => 0,
                    'service_date' => $serviceDate,
                    'created_at' => date('Y-m-d H:i:s'),
                    'update_at' => date('Y-m-d'),
                ];
                if ($hasServiceNotifyToday) {
                    $serviceRow['notify_today'] = 0;
                }
                if ($hasServiceNotifyTomorrow) {
                    $serviceRow['notify_tomorrow'] = 0;
                }
                $this->db->insert('service_log', $serviceRow);
            }
        }

        // Keep unpaid emi_logs aligned with payment_type / duration / dates (preserve paid EMIs)
        if ($paymentType === 0) {
            $this->db
                ->where('order_id', $orderId)
                ->where('status', 0)
                ->delete('emi_logs');
        } else {
            $emiChanged = (
                (int) ($order->payment_type ?? 0) !== 1 ||
                (int) ($order->emi_duration ?? 0) !== $emiMonths ||
                (string) ($order->emi_date ?? '') !== (string) $emiDate ||
                (string) ($order->date_of_purchase ?? '') !== $purchaseDate
            );
            if ($emiChanged) {
                $paidRows = $this->db
                    ->select('emi_number')
                    ->where('order_id', $orderId)
                    ->where('status', 1)
                    ->get('emi_logs')
                    ->result();
                $paidNumbers = array_map(function ($r) {
                    return (int) $r->emi_number;
                }, $paidRows);

                $this->db
                    ->where('order_id', $orderId)
                    ->where('status', 0)
                    ->delete('emi_logs');

                $hasEmiNotifyToday = $this->tableHasColumnCached('emi_logs', 'notify_today');
                $hasEmiNotifyTomorrow = $this->tableHasColumnCached('emi_logs', 'notify_tomorrow');
                for ($i = 1; $i <= $emiMonths; $i++) {
                    if (in_array($i, $paidNumbers, true)) {
                        continue;
                    }
                    $emiRow = [
                        'order_id' => $orderId,
                        'customer_id' => (int) $order->customer_id,
                        'emi_number' => $i,
                        'status' => 0,
                        'status_customer' => 0,
                        'emi_date' => $this->addMonthsClamped($emiDate, $i - 1),
                        'created_at' => date('Y-m-d H:i:s'),
                        'update_at' => date('Y-m-d'),
                    ];
                    if ($hasEmiNotifyToday) {
                        $emiRow['notify_today'] = 0;
                    }
                    if ($hasEmiNotifyTomorrow) {
                        $emiRow['notify_tomorrow'] = 0;
                    }
                    $this->db->insert('emi_logs', $emiRow);
                }
            }
        }

        $this->db->trans_complete();

        $updatedOrder = $this->getOrderById($orderId, (int) $user->id);

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Order updated successfully.',
            'data' => $this->buildOrderPayload($updatedOrder),
        ]);
    }

    public function add_order()
    {
        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) return $methodError;

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) return $errorResponse;

        $request = $this->getOrderRequestData();
        $paymentType = $this->normalizePaymentType($request['payment_type']);
        $price = (float) $request['price'];
        $downPayment = (float) ($request['down_payment'] === '' ? 0 : $request['down_payment']);
        $emiMonths = max(0, (int) $request['emi_month']);
        $serviceInterval = max(0, (int) $request['service_interval']);
        $totalServices = max(0, (int) $request['total_services']);

        // ── Required fields ──────────────────────────────────────────
        if (
            $request['product_name'] === '' || $request['customer_mobile'] === '' ||
            $request['date_of_purchase'] === '' || $request['price'] === ''
        ) {
            http_response_code(400);
            echo json_encode([
                'code'    => 400,
                'status'  => false,
                'message' => 'Customer mobile, product name, purchase date and price are required.',
            ]);
            return;
        }

        if (!$this->isValidDate($request['date_of_purchase'])) {
            http_response_code(400);
            echo json_encode([
                'code'    => 400,
                'status'  => false,
                'message' => 'Purchase date must be in Y-m-d format.',
            ]);
            return;
        }

        if (!empty($request['start_service_date']) && !$this->isValidDate($request['start_service_date'])) {
            http_response_code(400);
            echo json_encode([
                'code'    => 400,
                'status'  => false,
                'message' => 'Start service date must be in Y-m-d format.',
            ]);
            return;
        }

        if (strlen($request['customer_mobile']) < 10) {
            http_response_code(400);
            echo json_encode([
                'code'    => 400,
                'status'  => false,
                'message' => 'Please enter a valid customer mobile number.',
            ]);
            return;
        }

        if ($price <= 0) {
            http_response_code(400);
            echo json_encode([
                'code'    => 400,
                'status'  => false,
                'message' => 'Price must be greater than 0.',
            ]);
            return;
        }

        if ($downPayment < 0 || $downPayment > $price) {
            http_response_code(400);
            echo json_encode([
                'code'    => 400,
                'status'  => false,
                'message' => 'Down payment must be between 0 and order price.',
            ]);
            return;
        }

        // ── EMI validation ────────────────────────────────────────────
        $emiDate = trim((string) $request['emi_date']);
        if ($paymentType === 1) {
            if ($emiMonths <= 0) {
                http_response_code(400);
                echo json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'EMI duration is required for EMI orders.',
                ]);
                return;
            }

            if ($emiDate === '') {
                $emiDate = $this->addMonthsClamped($request['date_of_purchase'], 1);
            } elseif (!$this->isValidDate($emiDate)) {
                http_response_code(400);
                echo json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'EMI date must be in Y-m-d format.',
                ]);
                return;
            }
        }

        // ── Customer handling ─────────────────────────────────────────
        $customerId = (int) $request['customer_id'];
        $customer   = null;
        $customerMobile = substr($request['customer_mobile'], -10);

        if ($customerId > 0) {
            $customer = $this->getOwnedCustomer($customerId, (int) $user->id);

            if (!$customer) {
                http_response_code(400);
                echo json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Customer not found.',
                ]);
                return;
            }
        } else {
            $customer = $this->db
                ->where('mobile', $customerMobile)
                ->where('store_id', (int) $user->id)
                ->get('customers')
                ->row();

            if (!$customer) {
                if ($request['customer_name'] === '') {
                    http_response_code(400);
                    echo json_encode([
                        'code'    => 400,
                        'status'  => false,
                        'message' => 'Customer name is required when customer_id is not provided.',
                    ]);
                    return;
                }

                $this->ensureCustomerStoreMobileIndex();

                $prevDbDebug = $this->db->db_debug;
                $this->db->db_debug = false;
                $custInserted = $this->db->insert('customers', [
                    'store_id'   => (int) $user->id,
                    'name'       => substr($request['customer_name'], 0, 50),
                    'mobile'     => $customerMobile,
                    'address'    => $request['address'],
                    'qr_path'    => '',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
                $customerId = (int) $this->db->insert_id();
                $this->db->db_debug = $prevDbDebug;

                if (!$custInserted || $customerId <= 0) {
                    http_response_code(400);
                    echo json_encode([
                        'code'    => 400,
                        'status'  => false,
                        'message' => 'Unable to save customer. Please check customer mobile and try again.',
                    ]);
                    return;
                }

                $customer = $this->getOwnedCustomer($customerId, (int) $user->id);
            } else {
                $customerId = (int) $customer->id;
            }
        }

        // ── EMI amount ────────────────────────────────────────────────
        $emiAmount = ($paymentType === 1 && $emiMonths > 0)
            ? (int) round(($price - $downPayment) / $emiMonths)
            : 0;

        // ── Service start date ────────────────────────────────────────
        // If provided -> use it as service 1
        // If empty    -> purchase_date + service_interval months (or +1 month if interval is 0)
        $startServiceDate = (!empty($request['start_service_date']))
            ? $request['start_service_date']
            : ($serviceInterval > 0
                ? $this->addMonthsClamped($request['date_of_purchase'], $serviceInterval)
                : $this->addMonthsClamped($request['date_of_purchase'], 1));

        $prevDbDebug = $this->db->db_debug;
        $this->db->db_debug = false;

        $this->db->trans_start();

        // ── Insert order ──────────────────────────────────────────────
        $orderInsertData = [
            'store_id'           => (int) $user->id,
            'customer_id'        => $customerId,
            'product_name'       => substr($request['product_name'], 0, 50),
            'product_modal'      => substr($request['product_modal'], 0, 50),
            'date_of_purchase'   => $request['date_of_purchase'],
            'asign_to'           => 0,
            'price'              => round($price),
            'down_payment'       => round($downPayment),
            'emi_amount'         => $emiAmount,
            'emi_duration'       => $paymentType === 1 ? $emiMonths : 0,
            'payment_type'       => $paymentType,
            'service_interval'   => $serviceInterval,
            'total_services'     => $totalServices,
            'emi_date'           => $paymentType === 1 && $emiDate !== '' ? $emiDate : null,
            'created_at'         => date('Y-m-d H:i:s'),
        ];

        if ($this->db->field_exists('start_service_date', 'orders')) {
            $orderInsertData['start_service_date'] = $startServiceDate;
        }

        $this->db->insert('orders', $orderInsertData);

        $orderId = (int) $this->db->insert_id();

        // ── Service log ───────────────────────────────────────────────
        // Service 1 = start_service_date
        // Service N = start_service_date + (service_interval * (N-1)) months
        $hasServiceNotifyToday = $this->tableHasColumnCached('service_log', 'notify_today');
        $hasServiceNotifyTomorrow = $this->tableHasColumnCached('service_log', 'notify_tomorrow');
        for ($i = 1; $i <= $totalServices; $i++) {
            $serviceDate = $this->addMonthsClamped($startServiceDate, $serviceInterval * ($i - 1));
            $serviceRow = [
                'order_id'        => $orderId,
                'customer_id'     => $customerId,
                'service_number'  => $i,
                'assign_to'       => 0,
                'status'          => 0,
                'customer_status' => 0,
                'service_date'    => $serviceDate,
                'created_at'      => date('Y-m-d H:i:s'),
                'update_at'       => date('Y-m-d'),
            ];
            if ($hasServiceNotifyToday) {
                $serviceRow['notify_today'] = 0;
            }
            if ($hasServiceNotifyTomorrow) {
                $serviceRow['notify_tomorrow'] = 0;
            }
            $this->db->insert('service_log', $serviceRow);
        }

        // ── EMI log ───────────────────────────────────────────────────
        if ($paymentType === 1) {
            $hasEmiNotifyToday = $this->tableHasColumnCached('emi_logs', 'notify_today');
            $hasEmiNotifyTomorrow = $this->tableHasColumnCached('emi_logs', 'notify_tomorrow');
            for ($i = 1; $i <= $emiMonths; $i++) {
                $emiRow = [
                    'order_id'        => $orderId,
                    'customer_id'     => $customerId,
                    'emi_number'      => $i,
                    'status'          => 0,
                    'status_customer' => 0,
                    'emi_date'        => $this->addMonthsClamped($emiDate, $i - 1),
                    'created_at'      => date('Y-m-d H:i:s'),
                    'update_at'       => date('Y-m-d'),
                ];
                if ($hasEmiNotifyToday) {
                    $emiRow['notify_today'] = 0;
                }
                if ($hasEmiNotifyTomorrow) {
                    $emiRow['notify_tomorrow'] = 0;
                }
                $this->db->insert('emi_logs', $emiRow);
            }
        }

        $this->db->trans_complete();
        $transOk = $this->db->trans_status();
        $dbErr = $this->db->error();
        $this->db->db_debug = $prevDbDebug;

        if ($transOk === false || $orderId <= 0) {
            log_message('error', 'add_order transaction failed: ' . ($dbErr['message'] ?? 'unknown DB error'));
            http_response_code(500);
            echo json_encode([
                'code'    => 500,
                'status'  => false,
                'message' => 'Unable to save order right now. Please try again.',
            ]);
            return;
        }

        $order    = $this->getOrderById($orderId, (int) $user->id);
        $store    = $user;
        $customer = $this->getOwnedCustomer($customerId, (int) $user->id);

        if (!$order) {
            http_response_code(500);
            echo json_encode([
                'code'    => 500,
                'status'  => false,
                'message' => 'Order was saved but could not be loaded.',
            ]);
            return;
        }

        // ── Send WhatsApp bill ────────────────────────────────────────
        $whatsappSent  = false;
        $whatsappError = null;

        try {
            log_message('info', '[WA] Starting WhatsApp bill for order #' . $orderId);

            // Step 1 — Generate PDF
            log_message('info', '[WA] Generating PDF...');
            $pdfPath = $this->generateBillPDF($order, $store, $customer);
            log_message('info', '[WA] PDF generated at: ' . $pdfPath);

            // Step 2 — Check file exists and has size
            if (!file_exists($pdfPath)) {
                throw new Exception('PDF file not found at path: ' . $pdfPath);
            }
            log_message('info', '[WA] PDF size: ' . filesize($pdfPath) . ' bytes');

            // Step 3 — Upload to Meta
            log_message('info', '[WA] Uploading PDF to Meta...');
            $uploadResult = $this->uploadPDFToWhatsApp($pdfPath);
            log_message('info', '[WA] Upload result: ' . json_encode($uploadResult));

            $mediaId = $uploadResult['media_id'] ?? null;
            $uploadError = $uploadResult['error'] ?? null;

            if ($uploadError) {
                throw new Exception('Meta upload error: ' . json_encode($uploadError));
            }

            if (!$mediaId) {
                throw new Exception('No media_id returned from Meta. Full response: ' . json_encode($uploadResult));
            }

            log_message('info', '[WA] Media ID: ' . $mediaId);

            // Step 4 — Send WhatsApp message
            log_message('info', '[WA] Sending WhatsApp message to: ' . $customer->mobile);
            $sendResult = $this->sendWhatsAppBill($customer->mobile, $mediaId, $order, $customer, $store);
            log_message('info', '[WA] Send result: ' . json_encode($sendResult));

            if (isset($sendResult['error'])) {
                throw new Exception('Meta send error: ' . json_encode($sendResult['error']));
            }

            $whatsappSent = true;
            log_message('info', '[WA] WhatsApp bill sent successfully for order #' . $orderId);

            // Step 5 — Cleanup
            if (file_exists($pdfPath)) {
                unlink($pdfPath);
                log_message('info', '[WA] Temp PDF deleted.');
            }
        } catch (Throwable $e) {
            $whatsappError = $e->getMessage();
            log_message('error', '[WA] FAILED for order #' . $orderId . ': ' . $whatsappError);
        }

        http_response_code(200);
        echo json_encode([
            'code'            => 200,
            'status'          => true,
            'message'         => 'Order added successfully.',
            'whatsapp_bill'   => $whatsappSent,
            'whatsapp_error'  => $whatsappError,
            'data'            => $this->buildOrderPayload($order),
        ]);
    }
    private function generateBillPDF($order, $store, $customer)
    {
        $tcpdfPath = FCPATH . 'vendor/tecnickcom/tcpdf/tcpdf.php';
        if (!file_exists($tcpdfPath)) {
            $tcpdfPath = APPPATH . '../vendor/tecnickcom/tcpdf/tcpdf.php';
        }

        if (file_exists($tcpdfPath)) {
            require_once $tcpdfPath;
        } elseif (file_exists(FCPATH . 'vendor/autoload.php')) {
            if (file_exists(FCPATH . 'vendor/autoload.php')) {
    require_once FCPATH . 'vendor/autoload.php';
}
        }

        if (!class_exists('TCPDF')) {
            throw new Exception('TCPDF library not found.');
        }

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        // ── Page setup ────────────────────────────────────────────────
        $pdf->SetCreator('FilterBook');
        $pdf->SetAuthor($store->name);
        $pdf->SetTitle('Invoice #' . str_pad($order->id, 6, '0', STR_PAD_LEFT));
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->AddPage();

        // ── Store header ──────────────────────────────────────────────
        $pdf->SetFont('helvetica', 'B', 18);
        $pdf->Cell(0, 10, $store->name, 0, 1, 'C');

        $pdf->SetFont('helvetica', '', 10);
        if (!empty($store->address)) {
            $pdf->Cell(0, 6, $store->address, 0, 1, 'C');
        }
        $pdf->Cell(0, 6, 'Mobile: ' . $store->mobile, 0, 1, 'C');
        if (!empty($store->email)) {
            $pdf->Cell(0, 6, 'Email: ' . $store->email, 0, 1, 'C');
        }

        $pdf->Ln(3);
        $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
        $pdf->Ln(4);

        // ── Invoice title + meta ──────────────────────────────────────
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 8, 'INVOICE', 0, 1, 'C');

        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(95, 6, 'Invoice No: #' . str_pad($order->id, 6, '0', STR_PAD_LEFT), 0, 0, 'L');
        $pdf->Cell(95, 6, 'Date: ' . date('d-m-Y', strtotime($order->date_of_purchase)), 0, 1, 'R');

        $pdf->Ln(3);
        $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
        $pdf->Ln(4);

        // ── Customer details ──────────────────────────────────────────
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->Cell(0, 7, 'Bill To:', 0, 1);

        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 6, 'Name    : ' . $customer->name, 0, 1);
        $pdf->Cell(0, 6, 'Mobile  : ' . $customer->mobile, 0, 1);
        if (!empty($customer->address)) {
            $pdf->Cell(0, 6, 'Address : ' . $customer->address, 0, 1);
        }

        $pdf->Ln(3);
        $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
        $pdf->Ln(4);

        // ── Product table header ──────────────────────────────────────
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->SetFillColor(230, 230, 230);
        $pdf->Cell(90, 8, 'Product', 1, 0, 'L', true);
        $pdf->Cell(40, 8, 'Model', 1, 0, 'C', true);
        $pdf->Cell(45, 8, 'Price', 1, 1, 'R', true);

        // ── Product table row ─────────────────────────────────────────
        $pdf->SetFont('helvetica', '', 10);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Cell(90, 8, $order->product_name, 1, 0, 'L');
        $pdf->Cell(40, 8, !empty($order->product_modal) ? $order->product_modal : '-', 1, 0, 'C');
        $pdf->Cell(45, 8, 'Rs. ' . number_format(round((float) $order->price), 0), 1, 1, 'R');

        $pdf->Ln(3);

        // ── Payment summary ───────────────────────────────────────────
        if ($order->payment_type == 1) {
            // EMI
            $pdf->SetFont('helvetica', '', 10);
            $pdf->Cell(130, 7, 'Down Payment:', 0, 0, 'R');
            $pdf->Cell(55, 7, 'Rs. ' . number_format(round((float) $order->down_payment), 0), 0, 1, 'R');

            $pdf->Cell(130, 7, 'EMI Amount (x' . $order->emi_duration . ' months):', 0, 0, 'R');
            $pdf->Cell(55, 7, 'Rs. ' . number_format(round((float) $order->emi_amount), 0) . '/mo', 0, 1, 'R');

            $pdf->SetFont('helvetica', 'B', 10);
            $pdf->Cell(130, 7, 'Total Payable:', 0, 0, 'R');
            $pdf->Cell(55, 7, 'Rs. ' . number_format(round((float) $order->price), 0), 0, 1, 'R');

            $pdf->SetFont('helvetica', '', 10);
            $pdf->Cell(130, 7, 'Payment Type:', 0, 0, 'R');
            $pdf->Cell(55, 7, 'EMI', 0, 1, 'R');
        } else {
            // Cash
            $pdf->SetFont('helvetica', 'B', 10);
            $pdf->Cell(130, 7, 'Total Amount:', 0, 0, 'R');
            $pdf->Cell(55, 7, 'Rs. ' . number_format(round((float) $order->price), 0), 0, 1, 'R');

            $pdf->SetFont('helvetica', '', 10);
            $pdf->Cell(130, 7, 'Payment Type:', 0, 0, 'R');
            $pdf->Cell(55, 7, 'Cash', 0, 1, 'R');
        }

        // ── Service schedule ──────────────────────────────────────────
        if ($order->total_services > 0) {
            $pdf->Ln(4);
            $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
            $pdf->Ln(4);

            $pdf->SetFont('helvetica', 'B', 11);
            $pdf->Cell(0, 7, 'Service Schedule:', 0, 1);

            $pdf->SetFont('helvetica', 'B', 10);
            $pdf->SetFillColor(230, 230, 230);
            $pdf->Cell(40, 7, 'Service #', 1, 0, 'C', true);
            $pdf->Cell(85, 7, 'Scheduled Date', 1, 0, 'C', true);
            $pdf->Cell(60, 7, 'Status', 1, 1, 'C', true);

            $serviceLogs = $this->db
                ->where('order_id', $order->id)
                ->order_by('service_number', 'ASC')
                ->get('service_log')
                ->result();

            $pdf->SetFont('helvetica', '', 10);
            $pdf->SetFillColor(255, 255, 255);
            foreach ($serviceLogs as $log) {
                $pdf->Cell(40, 7, 'Service ' . $log->service_number, 1, 0, 'C');
                $pdf->Cell(85, 7, date('d-m-Y', strtotime($log->service_date)), 1, 0, 'C');
                $pdf->Cell(60, 7, 'Scheduled', 1, 1, 'C');
            }
        }

        // ── Footer ────────────────────────────────────────────────────
        $pdf->Ln(8);
        $pdf->SetFont('helvetica', 'I', 9);
        $pdf->Cell(0, 6, 'Thank you for your purchase!', 0, 1, 'C');
        $pdf->Cell(0, 6, $store->name . ' | ' . $store->mobile, 0, 1, 'C');

        // ── Save to tmp ───────────────────────────────────────────────
        $fileName = 'bill_order_' . $order->id . '_' . time() . '.pdf';
        $filePath = sys_get_temp_dir() . '/' . $fileName;
        $pdf->Output($filePath, 'F');

        return $filePath;
    }
    private function uploadPDFToWhatsApp($filePath)
    {
        $phoneNumberId = $this->config->item('whatsapp_phone_number_id');
        $accessToken   = $this->config->item('whatsapp_access_token');

        $url = 'https://graph.facebook.com/v19.0/' . $phoneNumberId . '/media';

        log_message('info', '[WA] Upload URL: ' . $url);
        log_message('info', '[WA] Phone Number ID: ' . $phoneNumberId);
        log_message('info', '[WA] Access Token (first 20 chars): ' . substr($accessToken, 0, 20) . '...');

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $accessToken,
            ],
            CURLOPT_POSTFIELDS => [
                'messaging_product' => 'whatsapp',
                'type'              => 'application/pdf',
                'file'              => new CURLFile($filePath, 'application/pdf', basename($filePath)),
            ],
        ]);

        $response = curl_exec($curl);
        $curlError = curl_error($curl);
        $httpCode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        log_message('info', '[WA] Upload HTTP code: ' . $httpCode);
        log_message('info', '[WA] Upload raw response: ' . $response);

        if ($curlError) {
            log_message('error', '[WA] cURL error on upload: ' . $curlError);
            return ['media_id' => null, 'error' => $curlError];
        }

        $result = json_decode($response, true);

        return [
            'media_id' => $result['id'] ?? null,
            'error'    => $result['error'] ?? null,
        ];
    }
    private function sendWhatsAppBill($customerMobile, $mediaId, $order, $customer, $store)
    {
        $phoneNumberId = $this->config->item('whatsapp_phone_number_id');
        $accessToken   = $this->config->item('whatsapp_access_token');

        $url = 'https://graph.facebook.com/v19.0/' . $phoneNumberId . '/messages';

        $mobile = '91' . ltrim($customerMobile, '0');

        log_message('info', '[WA] Sending to mobile: ' . $mobile);
        log_message('info', '[WA] Send URL: ' . $url);

        $body = [
            'messaging_product' => 'whatsapp',
            'to'                => $mobile,
            'type'              => 'document',
            'document'          => [
                'id'       => $mediaId,
                'filename' => 'Invoice_' . str_pad($order->id, 6, '0', STR_PAD_LEFT) . '.pdf',
                'caption'  =>
                'Hello ' . $customer->name . "!\n\n" .
                    'Thank you for your purchase at *' . $store->name . '*.' . "\n" .
                    'Please find your invoice attached.' . "\n\n" .
                    '*Order Summary*' . "\n" .
                    'Product  : ' . $order->product_name . "\n" .
                    'Amount   : Rs. ' . number_format($order->price, 2) . "\n" .
                    'Payment  : ' . ($order->payment_type == 1 ? 'EMI - Rs.' . number_format($order->emi_amount, 2) . '/mo' : 'Cash') . "\n\n" .
                    $store->name . ' | ' . $store->mobile,
            ],
        ];

        log_message('info', '[WA] Send body: ' . json_encode($body));

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode($body),
        ]);

        $response  = curl_exec($curl);
        $httpCode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        log_message('info', '[WA] Send HTTP code: ' . $httpCode);
        log_message('info', '[WA] Send raw response: ' . $response);

        return json_decode($response, true);
    }

    public function order_details($id = 0)
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $order = $this->getOrderById((int) $id, (int) $user->id);

        if (!$order) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,
                'status' => false,
                'message' => 'Order not found.',
            ]);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'code' => 200,
            'status' => true,
            'message' => 'Order details fetched successfully.',
            'data' => $this->buildOrderPayload($order),
        ]);
    }

    public function send_order_whatsapp($id = 0)
    {
        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getOrderRequestData();
        $orderId = (int) ($id > 0 ? $id : $request['id']);

        if ($orderId <= 0) {
            return $this->respond([
                'code' => 400,
                'status' => false,
                'message' => 'Order id is required.',
            ], 400);
        }

        $order = $this->getOrderById($orderId, (int) $user->id);
        if (!$order) {
            return $this->respond([
                'code' => 404,
                'status' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        $customer = $this->getOwnedCustomer((int) $order->customer_id, (int) $user->id);
        if (!$customer || empty($customer->mobile)) {
            return $this->respond([
                'code' => 400,
                'status' => false,
                'message' => 'Customer mobile number not found.',
            ], 400);
        }

        try {
            $pdfPath = $this->generateBillPDF($order, $user, $customer);
            if (!file_exists($pdfPath)) {
                throw new Exception('PDF generation failed.');
            }

            $uploadResult = $this->uploadPDFToWhatsApp($pdfPath);
            $mediaId = $uploadResult['media_id'] ?? null;
            $uploadError = $uploadResult['error'] ?? null;

            if (file_exists($pdfPath)) {
                @unlink($pdfPath);
            }

            if ($uploadError || !$mediaId) {
                throw new Exception($uploadError ? json_encode($uploadError) : 'Failed to upload PDF to WhatsApp.');
            }

            $sendResult = $this->sendWhatsAppBill($customer->mobile, $mediaId, $order, $customer, $user);
            if (isset($sendResult['error'])) {
                throw new Exception(json_encode($sendResult['error']));
            }

            return $this->respond([
                'code' => 200,
                'status' => true,
                'message' => 'Invoice sent on WhatsApp successfully.',
                'data' => $sendResult,
            ], 200);
        } catch (Throwable $e) {
            return $this->respond([
                'code' => 400,
                'status' => false,
                'message' => 'Failed to send WhatsApp invoice: ' . $e->getMessage(),
            ], 400);
        }
    }

    public function delete_order($id = 0)
    {
        $methodError = $this->ensureMethod('DELETE');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $request = $this->getOrderRequestData();
        $orderId = (int) ($id > 0 ? $id : $request['id']);

        if ($orderId <= 0) {
            http_response_code(400);
            echo json_encode([
                'status' => false,
                'message' => 'Order id is required.',
            ]);
            return;
        }

        $order = $this->getOrderById($orderId, (int) $user->id);

        if (!$order) {
            http_response_code(400);
            echo json_encode([
                'code' => 400,

                'status' => false,
                'message' => 'Order not found.',
            ]);
            return;
        }

        $this->db->trans_start();

        $this->db->where('order_id', $orderId)->delete('emi_logs');
        $this->db->where('order_id', $orderId)->delete('service_log');
        $this->db->where('product_id', $orderId)->where('store_id', (int) $user->id)->update('amc_customer', ['product_id' => null]);
        $this->db->where('id', $orderId)->where('store_id', (int) $user->id)->delete('orders');

        $this->db->trans_complete();

        http_response_code(200);
        echo json_encode([
            'code' => 200,

            'status' => true,
            'message' => 'Order deleted successfully.',
            'data' => [
                'id' => $orderId,
                'customer_id' => (int) $order->customer_id,
                'customer_name' => (string) ($order->customer_name ?? ''),
                'product_name' => (string) ($order->product_name ?? ''),
            ],
        ]);
    }
    public function save_plan()
    {
        return $this->respond([
            'code' => 400,
            'status' => false,
            'message' => 'Plan feature is disabled.',
        ], 400);

        /*
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $data = $this->getRequestPayload();
        list($targetUser, $targetError) = $this->resolvePlanTargetUser($user);

        if ($targetError !== null) {
            return $targetError;
        }

        $planCode = trim((string) ($data['plan'] ?? $data['plan_code'] ?? ''));

        if ($planCode === '') {
            return $this->respond([
                'code' => 400,

                'status' => false,
                'message' => 'Plan is required.',
            ], 400);
        }

        $data['plan'] = $planCode;
        $data['plan_code'] = $planCode;

        $saved = $this->Plan_model->save_plan((int) $targetUser->id, $data);

        if (!$saved) {
            $blockMessage = $this->Plan_model->get_plan_change_block_message((int) $targetUser->id);

            return $this->respond([
                'status' => false,
                'message' => $blockMessage !== '' ? $blockMessage : 'Unable to save plan. Please provide a valid plan.',
            ], 422);
        }

        $summary = $this->Plan_model->get_plan_summary((int) $targetUser->id);

        return $this->respond([
            'status' => true,
            'message' => 'Plan saved successfully.',
            'data' => $this->buildPlanSummaryPayload($summary),
        ]);
        */
    }

    private function fetchRazorpayCapturedPaymentForOrder($razorpayOrderId, $preferredPaymentId = '')
    {
        $razorpayOrderId = trim((string) $razorpayOrderId);
        $preferredPaymentId = trim((string) $preferredPaymentId);
        $keyId = trim((string) $this->config->item('razorpay_key_id'));
        $keySecret = trim((string) $this->config->item('razorpay_key_secret'));

        if ($razorpayOrderId === '' || $keyId === '' || $keySecret === '') {
            return null;
        }

        $ch = curl_init('https://api.razorpay.com/v1/orders/' . rawurlencode($razorpayOrderId) . '/payments');
        if ($ch === false) {
            return null;
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError !== '' || $response === false) {
            $this->writePlanFlowLog('RZP_PAYMENTS_CURL_ERR', 'Razorpay order payments fetch failed', [
                'razorpay_order_id' => $razorpayOrderId,
                'error' => $curlError,
            ], 'error');
            return null;
        }

        $decoded = json_decode($response, true);
        if ($httpCode !== 200 || !is_array($decoded)) {
            $this->writePlanFlowLog('RZP_PAYMENTS_HTTP_ERR', 'Unexpected Razorpay order payments response', [
                'razorpay_order_id' => $razorpayOrderId,
                'http_code' => $httpCode,
                'response' => substr((string) $response, 0, 500),
            ], 'error');
            return null;
        }

        $items = isset($decoded['items']) && is_array($decoded['items']) ? $decoded['items'] : [];

        $summary = [];
        $capturedMatch = null;
        $firstCaptured = null;

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }
            $payId = trim((string) ($item['id'] ?? ''));
            $payStatus = strtolower(trim((string) ($item['status'] ?? '')));
            $summary[] = [
                'id' => $payId,
                'status' => $payStatus,
                'method' => (string) ($item['method'] ?? ''),
                'amount' => $item['amount'] ?? null,
            ];
            if ($payStatus === 'captured') {
                if ($firstCaptured === null) {
                    $firstCaptured = $item;
                }
                if ($preferredPaymentId !== '' && $payId === $preferredPaymentId) {
                    $capturedMatch = $item;
                }
            }
        }

        $this->writePlanFlowLog('RZP_PAYMENTS_INSPECT', 'Checked Razorpay payments for order', [
            'razorpay_order_id' => $razorpayOrderId,
            'count' => count($items),
            'payments' => $summary,
        ]);

        return $capturedMatch ?: $firstCaptured;
    }

    private function reconcileUserPendingPlanPayments($userId, $specificOrderId = '', $preferredPaymentId = '')
    {
        $userId = (int) $userId;
        $specificOrderId = trim((string) $specificOrderId);
        $orders = [];

        if ($specificOrderId !== '') {
            $order = $this->Plan_model->get_payment_order($userId, $specificOrderId);
            if ($order) {
                $orders[] = $order;
            }
        } else {
            $orders = $this->Plan_model->get_recent_pending_payment_orders($userId, 24, 3);
        }

        $result = [
            'activated' => false,
            'already_paid' => false,
            'error' => '',
            'order_id' => '',
            'payment_id' => '',
        ];

        foreach ($orders as $order) {
            $orderId = trim((string) ($order->razorpay_order_id ?? ''));
            if ($orderId === '') {
                continue;
            }
            if ((string) ($order->status ?? '') === 'paid') {
                $result['already_paid'] = true;
                $result['order_id'] = $orderId;
                continue;
            }

            $capturedPayment = $this->fetchRazorpayCapturedPaymentForOrder($orderId, $preferredPaymentId);
            if (!$capturedPayment || empty($capturedPayment['id'])) {
                continue;
            }

            $capturedPaymentId = (string) $capturedPayment['id'];
            $saved = $this->Plan_model->complete_payment_and_activate_plan(
                $userId,
                (int) $order->id,
                [
                    'razorpay_payment_id' => $capturedPaymentId,
                    'razorpay_order_id' => $orderId,
                    'razorpay_signature' => 'verified_via_razorpay_api',
                    'razorpay_payment_snapshot' => $capturedPayment,
                    'source' => 'server_reconcile',
                ]
            );

            if ($saved) {
                $this->writePlanFlowLog('RECONCILE_ACTIVATED', 'Recovered captured Razorpay payment and activated plan', [
                    'user_id' => $userId,
                    'razorpay_order_id' => $orderId,
                    'razorpay_payment_id' => $capturedPaymentId,
                ]);
                $result['activated'] = true;
                $result['order_id'] = $orderId;
                $result['payment_id'] = $capturedPaymentId;
                return $result;
            }

            $result['error'] = $this->Plan_model->get_last_error();
            $this->writePlanFlowLog('RECONCILE_ACTIVATE_ERR', 'Captured payment found on Razorpay but activation failed', [
                'user_id' => $userId,
                'razorpay_order_id' => $orderId,
                'razorpay_payment_id' => $capturedPaymentId,
                'error' => $result['error'],
            ], 'error');
        }

        return $result;
    }

    public function get_plans()
    {
        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $userId = (int) $user->id;
        try {
            $this->reconcileUserPendingPlanPayments($userId);
        } catch (\Throwable $e) {
            $this->writePlanFlowLog('GET_PLANS_RECONCILE_ERR', 'Pending plan reconcile failed safely', [
                'user_id' => $userId,
                'error'   => $e->getMessage(),
            ], 'error');
        }
        $catalog = $this->Plan_model->get_plan_catalog();
        $plans   = [];

        foreach ($catalog as $plan) {
            if (empty($plan['is_active']) || !empty($plan['is_trial'])) {
                continue;
            }
            $price = round((float) ($plan['price'] ?? 0));
            if ($price <= 0) {
                continue;
            }

            $plans[] = [
                'id'             => (int) ($plan['id'] ?? 0),
                'code'           => (string) ($plan['code'] ?? ''),
                'name'           => (string) ($plan['name'] ?? ''),
                'duration_days'  => (int) ($plan['duration_days'] ?? 0),
                'duration_label' => (string) ($plan['duration_label'] ?? ''),
                'price'          => $price,
                'price_label'    => '₹' . number_format($price, 0),
                'tag'            => (string) ($plan['tag'] ?? ''),
                'accent'         => (string) ($plan['accent'] ?? 'monthly'),
                'features'       => array_values($plan['features'] ?? []),
            ];
        }

        $planSummary = $this->getPlanStatusPayload($userId);

        return $this->respond([
            'code'         => 200,
            'status'       => true,
            'message'      => 'Plans fetched successfully.',
            'data'         => [
                'current_plan' => $planSummary,
                'plans'        => $plans,
                'razorpay'     => [
                    'key_id'       => trim((string) $this->config->item('razorpay_key_id')),
                    'company_name' => trim((string) ($this->config->item('razorpay_company_name') ?: 'FilterBook')),
                    'logo_url'     => trim((string) $this->config->item('razorpay_logo_url')),
                    'theme_color'  => trim((string) ($this->config->item('razorpay_theme_color') ?: '#0B5CAD')),
                    'currency'     => trim((string) ($this->config->item('razorpay_currency') ?: 'INR')),
                ],
            ],
        ]);
    }

    public function buy_plan()
    {
        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $userId    = (int) $user->id;
        $keyId     = trim((string) $this->config->item('razorpay_key_id'));
        $keySecret = trim((string) $this->config->item('razorpay_key_secret'));
        $currency  = trim((string) ($this->config->item('razorpay_currency') ?: 'INR'));

        if ($keyId === '' || $keySecret === '') {
            $this->writePlanFlowLog('BUY_CONFIG_ERR', 'Razorpay keys missing', ['user_id' => $userId], 'error');
            return $this->respond([
                'code'    => 500,
                'status'  => false,
                'message' => 'Razorpay configuration is missing on the server.',
            ], 500);
        }

        if (!$this->Plan_model->can_activate_plan($userId)) {
            $blockMessage = $this->Plan_model->get_plan_change_block_message($userId);
            $this->writePlanFlowLog('BUY_BLOCKED', 'User already has active paid plan', [
                'user_id' => $userId,
                'message' => $blockMessage,
            ]);
            return $this->respond([
                'code'    => 422,
                'status'  => false,
                'message' => $blockMessage !== '' ? $blockMessage : 'You already have an active paid plan.',
            ], 422);
        }

        $input    = $this->getRequestPayload();
        $planCode = trim((string) ($input['plan_code'] ?? $input['code'] ?? ''));
        $plan     = $this->Plan_model->get_checkout_plan($planCode);

        if (!$plan) {
            $this->writePlanFlowLog('BUY_INVALID_PLAN', 'Invalid plan code requested', [
                'user_id' => $userId,
                'plan_code' => $planCode,
            ], 'error');
            return $this->respond([
                'code'    => 400,
                'status'  => false,
                'message' => 'Invalid plan selected.',
            ], 400);
        }

        $isTestMode    = (bool) $this->config->item('razorpay_test_mode');
        $testAmount    = max(1, round((float) ($this->config->item('razorpay_test_amount') ?: 1)));
        $displayAmount = $isTestMode ? $testAmount : round((float) ($plan['price'] ?? 0));

        if ($displayAmount <= 0) {
            return $this->respond([
                'code'    => 400,
                'status'  => false,
                'message' => 'Selected plan amount must be greater than zero.',
            ], 400);
        }

        $receipt      = 'plan_' . $userId . '_' . time();
        $orderPayload = [
            'amount'   => (int) round($displayAmount * 100),
            'currency' => $currency,
            'receipt'  => $receipt,
            'notes'    => [
                'user_id'   => (string) $userId,
                'plan_code' => (string) $plan['code'],
                'plan_name' => (string) $plan['name'],
            ],
        ];

        $this->writePlanFlowLog('BUY_RZP_REQ', 'Creating Razorpay order', [
            'user_id' => $userId,
            'plan_code' => (string) $plan['code'],
            'amount_inr' => $displayAmount,
            'receipt' => $receipt,
        ]);

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        if ($ch === false) {
            return $this->respond([
                'code'    => 500,
                'status'  => false,
                'message' => 'Failed to initialize payment gateway request.',
            ], 500);
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($orderPayload),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $response  = curl_exec($ch);
        $httpCode  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError !== '' || $response === false) {
            $this->writePlanFlowLog('BUY_RZP_CURL_ERR', 'Razorpay order cURL error', [
                'user_id' => $userId,
                'error' => $curlError,
            ], 'error');
            return $this->respond([
                'code'    => 502,
                'status'  => false,
                'message' => 'Unable to connect to Razorpay. Please try again.',
            ], 502);
        }

        $responseData = json_decode($response, true);
        if (($httpCode !== 200 && $httpCode !== 201) || !is_array($responseData) || empty($responseData['id'])) {
            $errMsg = is_array($responseData) && !empty($responseData['error']['description'])
                ? (string) $responseData['error']['description']
                : 'Razorpay order creation failed.';
            $this->writePlanFlowLog('BUY_RZP_HTTP_ERR', 'Razorpay order API failed', [
                'user_id' => $userId,
                'http_code' => $httpCode,
                'error' => $errMsg,
            ], 'error');
            return $this->respond([
                'code'    => 502,
                'status'  => false,
                'message' => $errMsg,
            ], 502);
        }

        $payablePlan          = $plan;
        $payablePlan['price'] = $displayAmount;
        $paymentOrder         = $this->Plan_model->create_payment_order($userId, $payablePlan, $responseData);

        if (!$paymentOrder) {
            $this->writePlanFlowLog('BUY_DB_ERR', 'Failed to persist payment order in DB', [
                'user_id' => $userId,
                'razorpay_order_id' => (string) $responseData['id'],
                'model_error' => $this->Plan_model->get_last_error(),
            ], 'error');
            return $this->respond([
                'code'    => 500,
                'status'  => false,
                'message' => 'Failed to save payment order.',
            ], 500);
        }

        $this->writePlanFlowLog('BUY_OK', 'Razorpay order created and saved', [
            'user_id' => $userId,
            'payment_order_db_id' => (int) $paymentOrder->id,
            'razorpay_order_id' => (string) $responseData['id'],
            'plan_code' => (string) $plan['code'],
            'amount' => $displayAmount,
        ]);

        return $this->respond([
            'code'    => 200,
            'status'  => true,
            'message' => 'Order created successfully.',
            'data'    => [
                'order'    => $responseData,
                'plan'     => [
                    'code'          => (string) $plan['code'],
                    'name'          => (string) $plan['name'],
                    'duration_days' => (int) ($plan['duration_days'] ?? 0),
                    'price'         => $displayAmount,
                    'price_label'   => '₹' . number_format($displayAmount, 0),
                ],
                'razorpay' => [
                    'key_id'       => $keyId,
                    'currency'     => $currency,
                    'company_name' => trim((string) ($this->config->item('razorpay_company_name') ?: 'FilterBook')),
                    'logo_url'     => trim((string) $this->config->item('razorpay_logo_url')),
                    'theme_color'  => trim((string) ($this->config->item('razorpay_theme_color') ?: '#0B5CAD')),
                ],
                'prefill'  => [
                    'name'    => trim((string) ($user->name ?? $user->store_name ?? '')),
                    'email'   => trim((string) ($user->email ?? '')),
                    'contact' => trim((string) ($user->mobile ?? '')),
                ],
            ],
        ]);
    }

    public function verify_payment()
    {
        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $userId    = (int) $user->id;
        $keySecret = trim((string) $this->config->item('razorpay_key_secret'));
        $input     = $this->getRequestPayload();

        $razorpayPaymentId = trim((string) ($input['razorpay_payment_id'] ?? ''));
        $razorpayOrderId   = trim((string) ($input['razorpay_order_id'] ?? ''));
        $razorpaySignature = trim((string) ($input['razorpay_signature'] ?? ''));

        $this->writePlanFlowLog('VERIFY_REQ', 'Received verify_payment request', [
            'user_id' => $userId,
            'razorpay_order_id' => $razorpayOrderId,
            'razorpay_payment_id' => $razorpayPaymentId,
            'has_signature' => $razorpaySignature !== '',
        ]);

        if ($keySecret === '' || $razorpayOrderId === '') {
            $this->writePlanFlowLog('VERIFY_MISSING_ERR', 'Missing secret or order_id', [
                'user_id' => $userId,
                'has_secret' => $keySecret !== '',
                'razorpay_order_id' => $razorpayOrderId,
            ], 'error');
            return $this->respond([
                'code'    => 400,
                'status'  => false,
                'message' => 'Missing required Razorpay payment details.',
            ], 400);
        }

        $paymentOrder = $this->Plan_model->get_payment_order($userId, $razorpayOrderId);
        if (!$paymentOrder) {
            $this->writePlanFlowLog('VERIFY_ORDER_404', 'Payment order not found in DB for user', [
                'user_id' => $userId,
                'razorpay_order_id' => $razorpayOrderId,
            ], 'error');
            return $this->respond([
                'code'    => 404,
                'status'  => false,
                'message' => 'Payment order not found.',
            ], 404);
        }

        $verifiedViaApi = false;
        $capturedPayment = null;

        if ($razorpayPaymentId !== '' && $razorpaySignature !== '') {
            $generatedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $keySecret);
            if (!hash_equals($generatedSignature, $razorpaySignature)) {
                $this->writePlanFlowLog('VERIFY_SIG_MISMATCH', 'HMAC signature mismatch; checking Razorpay API', [
                    'user_id' => $userId,
                    'razorpay_order_id' => $razorpayOrderId,
                    'razorpay_payment_id' => $razorpayPaymentId,
                ], 'error');

                $capturedPayment = $this->fetchRazorpayCapturedPaymentForOrder($razorpayOrderId, $razorpayPaymentId);
                if (!$capturedPayment || (string) ($capturedPayment['id'] ?? '') !== $razorpayPaymentId) {
                    if ($paymentOrder->status !== 'paid') {
                        $this->Plan_model->mark_payment_failed((int) $paymentOrder->id, [
                            'razorpay_payment_id' => $razorpayPaymentId,
                            'razorpay_order_id'   => $razorpayOrderId,
                            'razorpay_signature'  => $razorpaySignature,
                            'reason'              => 'signature_mismatch',
                        ]);
                    }
                    return $this->respond([
                        'code'    => 400,
                        'status'  => false,
                        'message' => 'Payment signature verification failed.',
                    ], 400);
                }
                $verifiedViaApi = true;
            }
        } else {
            $capturedPayment = $this->fetchRazorpayCapturedPaymentForOrder($razorpayOrderId, $razorpayPaymentId);
            if (!$capturedPayment || empty($capturedPayment['id'])) {
                $this->writePlanFlowLog('VERIFY_INCOMPLETE_ERR', 'Payment details incomplete and no captured payment on Razorpay', [
                    'user_id' => $userId,
                    'razorpay_order_id' => $razorpayOrderId,
                    'razorpay_payment_id' => $razorpayPaymentId,
                ], 'error');
                return $this->respond([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Missing required Razorpay payment details.',
                ], 400);
            }
            $razorpayPaymentId = (string) $capturedPayment['id'];
            $razorpaySignature = 'verified_via_razorpay_api';
            $verifiedViaApi = true;
        }

        if ($paymentOrder->status !== 'paid') {
            $saved = $this->Plan_model->complete_payment_and_activate_plan(
                $userId,
                (int) $paymentOrder->id,
                [
                    'razorpay_payment_id' => $razorpayPaymentId,
                    'razorpay_order_id'   => $razorpayOrderId,
                    'razorpay_signature'  => $razorpaySignature,
                    'verified_via_api'    => $verifiedViaApi,
                    'razorpay_snapshot'   => $capturedPayment,
                ]
            );

            if (!$saved) {
                $modelErr = $this->Plan_model->get_last_error();
                $this->writePlanFlowLog('VERIFY_ACTIVATE_ERR', 'Payment verified but DB activation failed', [
                    'user_id' => $userId,
                    'razorpay_order_id' => $razorpayOrderId,
                    'razorpay_payment_id' => $razorpayPaymentId,
                    'error' => $modelErr,
                ], 'error');
                return $this->respond([
                    'code'    => 500,
                    'status'  => false,
                    'message' => $modelErr !== '' ? ('Payment received, but plan activation failed: ' . $modelErr) : 'Payment received, but plan activation failed.',
                ], 500);
            }
        }

        $planSummary = $this->getPlanStatusPayload($userId);
        $this->writePlanFlowLog('VERIFY_OK', 'Payment verified and plan status returned', [
            'user_id' => $userId,
            'razorpay_order_id' => $razorpayOrderId,
            'razorpay_payment_id' => $razorpayPaymentId,
            'verified_via_api' => $verifiedViaApi,
        ]);

        return $this->respond([
            'code'         => 200,
            'status'       => true,
            'message'      => 'Payment successful & plan activated.',
            'plan_expired' => false,
            'plan_alert'   => ['show' => false],
            'data'         => [
                'plan_summary' => $planSummary,
                'plan_status'  => $planSummary,
            ],
        ]);
    }

    public function sync_payment()
    {
        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $userId = (int) $user->id;
        $input = $this->getRequestPayload();
        $razorpayOrderId = trim((string) ($input['razorpay_order_id'] ?? ''));
        $markFailedIfUnpaid = !empty($input['mark_failed_if_unpaid']);
        $reason = trim((string) ($input['reason'] ?? 'payment_cancelled'));
        $description = trim((string) ($input['description'] ?? ''));

        $this->writePlanFlowLog('SYNC_REQ', 'Syncing Razorpay payment status', [
            'user_id' => $userId,
            'razorpay_order_id' => $razorpayOrderId,
            'mark_failed_if_unpaid' => $markFailedIfUnpaid,
        ]);

        $reconcile = $this->reconcileUserPendingPlanPayments($userId, $razorpayOrderId);

        if (empty($reconcile['activated']) && empty($reconcile['already_paid']) && $markFailedIfUnpaid && $razorpayOrderId !== '') {
            $paymentOrder = $this->Plan_model->get_payment_order($userId, $razorpayOrderId);
            if ($paymentOrder && (string) ($paymentOrder->status ?? '') === 'created') {
                $this->Plan_model->mark_payment_failed((int) $paymentOrder->id, [
                    'razorpay_order_id' => $razorpayOrderId,
                    'reason'            => $reason,
                    'description'       => $description,
                ]);
                $this->writePlanFlowLog('SYNC_MARKED_FAILED', 'Order unpaid on Razorpay; marked failed', [
                    'user_id' => $userId,
                    'razorpay_order_id' => $razorpayOrderId,
                    'reason' => $reason,
                ]);
            }
        }

        $planSummary = $this->getPlanStatusPayload($userId);
        $activated = !empty($reconcile['activated']) || !empty($reconcile['already_paid']);

        return $this->respond([
            'code'           => 200,
            'status'         => true,
            'plan_activated' => $activated,
            'message'        => $activated
                ? 'Payment confirmed & plan activated.'
                : ($reconcile['error'] !== '' ? $reconcile['error'] : 'No captured payment found for this order yet.'),
            'data'           => [
                'plan_activated' => $activated,
                'order_id'       => $reconcile['order_id'] ?: $razorpayOrderId,
                'payment_id'     => $reconcile['payment_id'],
                'plan_summary'   => $planSummary,
                'plan_status'    => $planSummary,
            ],
        ]);
    }

    public function payment_failed()
    {
        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $userId          = (int) $user->id;
        $input           = $this->getRequestPayload();
        $razorpayOrderId = trim((string) ($input['razorpay_order_id'] ?? ''));

        $this->writePlanFlowLog('FAILED_REQ', 'Received payment_failed notification from app', [
            'user_id' => $userId,
            'razorpay_order_id' => $razorpayOrderId,
            'reason' => trim((string) ($input['reason'] ?? 'payment_cancelled')),
        ]);

        if ($razorpayOrderId !== '') {
            // Check Razorpay API first in case payment succeeded right before modal closed
            $reconcile = $this->reconcileUserPendingPlanPayments($userId, $razorpayOrderId);
            if (!empty($reconcile['activated']) || !empty($reconcile['already_paid'])) {
                $planSummary = $this->getPlanStatusPayload($userId);
                return $this->respond([
                    'code'           => 200,
                    'status'         => true,
                    'plan_activated' => true,
                    'message'        => 'Payment was already captured by Razorpay & plan activated.',
                    'data'           => [
                        'plan_activated' => true,
                        'plan_summary'   => $planSummary,
                        'plan_status'    => $planSummary,
                    ],
                ]);
            }

            $paymentOrder = $this->Plan_model->get_payment_order($userId, $razorpayOrderId);
            if ($paymentOrder && $paymentOrder->status === 'created') {
                $this->Plan_model->mark_payment_failed((int) $paymentOrder->id, [
                    'razorpay_order_id' => $razorpayOrderId,
                    'reason'            => trim((string) ($input['reason'] ?? 'payment_cancelled')),
                    'description'       => trim((string) ($input['description'] ?? '')),
                ]);
            }
        }

        return $this->respond([
            'code'           => 200,
            'status'         => true,
            'plan_activated' => false,
            'message'        => 'Payment failure recorded.',
        ]);
    }
    public function check_plan()
    {
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        try {
            $this->reconcileUserPendingPlanPayments((int) $user->id);
        } catch (\Throwable $e) {
            $this->writePlanFlowLog('CHECK_PLAN_RECONCILE_ERR', 'Pending plan reconcile failed safely', [
                'user_id' => (int) $user->id,
                'error'   => $e->getMessage(),
            ], 'error');
        }
        $planSummary = $this->getPlanStatusPayload((int) $user->id);
        $planExpired = !empty($planSummary['is_expired']);
        $showWarning = !empty($planSummary['show_expiry_warning']);

        return $this->respond([
            'code'         => 200,
            'status'       => true,
            'message'      => 'Plan status fetched successfully.',
            'plan_expired' => $planExpired,
            // ✅ Show alert data for app to handle
            'plan_alert'   => ($planExpired || $showWarning) ? [
                'show'     => true,
                'type'     => $planExpired ? 'expired' : 'warning',
                'title'    => $planExpired ? 'Plan Expired!' : 'Plan Expiring Soon!',
                'message'  => $planExpired
                    ? ($planSummary['message'] ?? 'Your plan has expired.')
                    : ($planSummary['warning_message'] ?? ''),
                'days_left' => (int) ($planSummary['days_left'] ?? 0),
                'action'   => 'buy_plan',
            ] : [
                'show' => false,
            ],
            'plan_status'  => $planSummary,
        ]);
    }
    public function save_device_token()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }
        $store_id = (int) $user->id;

        $input_data = $this->getRequestPayload();
        $fcm_token  = trim((string) ($input_data['fcm_token'] ?? $input_data['token'] ?? ''));
        $native_fcm_token = trim((string) ($input_data['native_fcm_token'] ?? ''));
        $device_id  = trim((string) ($input_data['device_id'] ?? ''));

        $this->writeNotificationLog('TOKEN_API_IN', 'save_device_token called', [
            'store_id'       => $store_id,
            'device_id'      => $device_id,
            'device_type'    => trim((string) ($input_data['device_type'] ?? '')),
            'device_name'    => trim((string) ($input_data['device_name'] ?? '')),
            'app_version'    => trim((string) ($input_data['app_version'] ?? '')),
            'token'          => $this->mask_expo_token($fcm_token),
            'has_native_fcm' => $native_fcm_token !== '',
        ]);

        if ($fcm_token === '' && $native_fcm_token === '') {
            $this->writeNotificationLog('TOKEN_API_ERR', 'save_device_token rejected: empty token', ['store_id' => $store_id], 'error');
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => false,
                    'code'    => 400,
                    'message' => 'FCM token required',
                    'data'    => null
                ]));
        }

        if ($fcm_token !== '' && !$this->is_valid_expo_token($fcm_token)) {
            if ($native_fcm_token !== '') {
                $this->load->library('fcm_push_service');
                $this->fcm_push_service->saveNativeToken($store_id, $device_id, $native_fcm_token);
                return $this->output
                    ->set_status_header(200)
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status'  => true,
                        'code'    => 200,
                        'message' => 'Native FCM device token saved successfully',
                        'data'    => ['native_saved' => true]
                    ]));
            }
            $this->writeNotificationLog('TOKEN_API_ERR', 'save_device_token rejected: invalid Expo token format', [
                'store_id' => $store_id,
                'token'    => $this->mask_expo_token($fcm_token),
            ], 'error');
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => false,
                    'code'    => 400,
                    'message' => 'Invalid Expo push token format. Expected ExponentPushToken[...] or ExpoPushToken[...].',
                    'data'    => null
                ]));
        }

        if ($fcm_token === '' && $native_fcm_token !== '') {
            $this->load->library('fcm_push_service');
            $this->fcm_push_service->saveNativeToken($store_id, $device_id, $native_fcm_token);
            $this->writeNotificationLog('TOKEN_API_OK', 'save_device_token saved native FCM token without Expo token', [
                'store_id'  => $store_id,
                'device_id' => $device_id,
            ]);
            return $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => true,
                    'code'    => 200,
                    'message' => 'Native FCM device token saved successfully',
                    'data'    => ['native_saved' => true]
                ]));
        }

        $result = $this->upsert_expo_device_token($store_id, $input_data, $fcm_token, false);
        if (empty($result['saved'])) {
            $this->writeNotificationLog('TOKEN_API_ERR', 'save_device_token DB save failed', [
                'store_id' => $store_id,
                'error'    => $result['error'] ?? 'unknown',
            ], 'error');
            return $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => false,
                    'code'    => 500,
                    'message' => 'Unable to save device token.',
                    'data'    => null
                ]));
        }

        $this->writeNotificationLog('TOKEN_API_OK', 'save_device_token saved successfully', [
            'store_id' => $store_id,
            'action'   => $result['action'] ?? 'unknown',
            'token'    => $this->mask_expo_token($fcm_token),
        ]);

        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => true,
                'code'    => 200,
                'message' => 'Device token saved successfully',
                'data'    => null
            ]));
    }

    public function test_notification()
    {
        header('Content-Type: application/json');

        // =========================
        // ✅ AUTH USER FROM TOKEN
        // =========================
        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        // =========================
        // ✅ USER ID FROM TOKEN
        // =========================
        $user_id = (int) $user->id;

        // =========================
        // ✅ TEST NOTIFICATION PAYLOAD
        // =========================
        $title   = 'Test Notification';
        $message = 'This is dummy push notification from Postman test';

        $data = [
            'type' => 'test',
            'time' => date('Y-m-d H:i:s')
        ];

        $this->writeNotificationLog('TEST_NOTIF_START', 'test_notification invoked', [
            'store_id' => $user_id,
            'title'    => $title,
        ]);

        // =========================
        // ✅ SEND PUSH
        // =========================
        $result = $this->send_expo_push(
            $user_id,
            $title,
            $message,
            $data
        );

        // =========================
        // ✅ REAL RESPONSE
        // =========================
        if ($result === false) {
            $this->writeNotificationLog('TEST_NOTIF_NO_TOKENS', 'test_notification failed: no valid Expo tokens', ['store_id' => $user_id], 'error');
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'code'     => 400,
                    'status'   => false,
                    'message'  => 'No valid Expo device tokens registered for this store.',
                    'response' => null,
                    'log_file' => 'application/logs/notification_flow-' . date('Y-m-d') . '.php',
                ]));
        }

        $sentCount   = (int) ($result['sent_count'] ?? 0);
        $failedCount = (int) ($result['failed_count'] ?? 0);

        $this->writeNotificationLog('TEST_NOTIF_END', 'test_notification completed', [
            'store_id'     => $user_id,
            'sent_count'   => $sentCount,
            'failed_count' => $failedCount,
            'tickets'      => $result['tickets'] ?? [],
        ]);

        if ($sentCount > 0 && $failedCount === 0) {
            return $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'code'     => 200,
                    'status'   => true,
                    'message'  => 'Notification sent successfully',
                    'response' => $result,
                    'log_file' => 'application/logs/notification_flow-' . date('Y-m-d') . '.php',
                ]));
        }

        if ($sentCount > 0) {
            return $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'code'     => 200,
                    'status'   => true,
                    'message'  => 'Notification partially sent; some devices failed.',
                    'response' => $result,
                    'log_file' => 'application/logs/notification_flow-' . date('Y-m-d') . '.php',
                ]));
        }

        $errDetail = '';
        if (!empty($result['errors']) && is_array($result['errors'])) {
            $firstErr = reset($result['errors']);
            if (is_string($firstErr)) {
                $errDetail = $firstErr;
            } elseif (is_array($firstErr)) {
                $errDetail = trim((string) (($firstErr['error'] ?? '') . ' ' . ($firstErr['message'] ?? '')));
            }
        }
        if ($errDetail === '' && !empty($result['direct_fcm']['errors'][0])) {
            $errDetail = (string) $result['direct_fcm']['errors'][0];
        }

        return $this->output
            ->set_status_header(502)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'code'     => 502,
                'status'   => false,
                'message'  => $errDetail !== '' ? ('Failed to deliver push notification: ' . $errDetail) : 'Failed to deliver push notification.',
                'response' => $result,
                'log_file' => 'application/logs/notification_flow-' . date('Y-m-d') . '.php',
            ]));
    }

    public function check_push_receipts()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('POST');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $storeId = (int) $user->id;
        $input = $this->getRequestPayload();
        $rawIds = $input['ids'] ?? $input['ticket_ids'] ?? [];
        if (is_string($rawIds)) {
            $rawIds = array_filter(array_map('trim', explode(',', $rawIds)));
        }
        $ticketIds = is_array($rawIds) ? array_values(array_unique(array_filter(array_map('strval', $rawIds)))) : [];

        if (empty($ticketIds)) {
            return $this->respond([
                'code'    => 400,
                'status'  => false,
                'message' => 'ticket_ids (or ids) array is required.',
            ], 400);
        }

        if (!function_exists('curl_init')) {
            return $this->respond([
                'code'    => 500,
                'status'  => false,
                'message' => 'PHP cURL extension is not enabled.',
            ], 500);
        }

        $ch = curl_init('https://exp.host/--/api/v2/push/getReceipts');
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
            CURLOPT_POSTFIELDS     => json_encode(['ids' => $ticketIds]),
        ]);

        $rawResponse = curl_exec($ch);
        $curlErrno   = curl_errno($ch);
        $curlError   = curl_error($ch);
        $httpCode    = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curlErrno !== 0 || $rawResponse === false) {
            $this->writeNotificationLog('RECEIPT_CURL_ERR', 'Expo getReceipts cURL failed', [
                'store_id'   => $storeId,
                'curl_errno' => $curlErrno,
                'curl_error' => $curlError,
            ], 'error');
            return $this->respond([
                'code'    => 502,
                'status'  => false,
                'message' => 'cURL error [' . $curlErrno . ']: ' . $curlError,
            ], 502);
        }

        $decoded = json_decode($rawResponse, true);
        $this->writeNotificationLog('RECEIPT_RESULT', 'Expo getReceipts response', [
            'store_id'  => $storeId,
            'http_code' => $httpCode,
            'ids'       => $ticketIds,
            'response'  => $decoded ?: $rawResponse,
        ], ($httpCode >= 200 && $httpCode < 300) ? 'info' : 'error');

        return $this->respond([
            'code'      => 200,
            'status'    => true,
            'http_code' => $httpCode,
            'data'      => $decoded,
        ], 200);
    }

    public function notification_diagnostics()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $storeId  = (int) $user->id;
        $today    = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));

        $devices = [];
        $deviceRows = $this->db->where('store_id', $storeId)->order_by('id', 'DESC')->get('user_devices')->result();
        foreach ($deviceRows as $row) {
            $tok = isset($row->fcm_token) ? trim((string) $row->fcm_token) : '';
            $nativeTok = isset($row->native_fcm_token) ? trim((string) $row->native_fcm_token) : '';
            $devices[] = [
                'id'                   => (int) ($row->id ?? 0),
                'device_id'            => (string) ($row->device_id ?? ''),
                'device_type'          => (string) ($row->device_type ?? ''),
                'device_name'          => $row->device_name ?? null,
                'app_version'          => $row->app_version ?? null,
                'token_masked'         => $this->mask_expo_token($tok),
                'token_valid'          => $this->is_valid_expo_token($tok),
                'has_native_fcm_token' => $nativeTok !== '',
                'native_token_tail'    => $nativeTok !== '' ? substr($nativeTok, -6) : null,
                'updated_at'           => $row->updated_at ?? null,
            ];
        }

        $recentNotifications = $this->db
            ->where('store_id', $storeId)
            ->order_by('id', 'DESC')
            ->limit(10)
            ->get('notifications')
            ->result();

        $schema = [
            'user_devices_columns'        => $this->db->table_exists('user_devices') ? $this->db->list_fields('user_devices') : [],
            'service_log_notify_today'    => $this->tableHasColumnCached('service_log', 'notify_today'),
            'service_log_notify_tomorrow' => $this->tableHasColumnCached('service_log', 'notify_tomorrow'),
            'emi_logs_notify_today'       => $this->tableHasColumnCached('emi_logs', 'notify_today'),
            'emi_logs_notify_tomorrow'    => $this->tableHasColumnCached('emi_logs', 'notify_tomorrow'),
            'amc_customer_notify_today'   => $this->tableHasColumnCached('amc_customer', 'notify_today'),
            'amc_customer_notify_tomorrow' => $this->tableHasColumnCached('amc_customer', 'notify_tomorrow'),
        ];

        $logFile = APPPATH . 'logs/notification_flow-' . $today . '.php';
        $recentLogs = [];
        if (file_exists($logFile)) {
            $lines = @file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if (is_array($lines)) {
                $recentLogs = array_slice($lines, -30);
            }
        }

        $fcmReceipts = null;
        $ticketCacheFile = APPPATH . 'logs/recent_push_tickets.json';
        if (file_exists($ticketCacheFile) && function_exists('curl_init')) {
            $cacheRaw = @file_get_contents($ticketCacheFile);
            $cacheMap = is_string($cacheRaw) ? json_decode($cacheRaw, true) : null;
            $storeTickets = (is_array($cacheMap) && !empty($cacheMap[(string) $storeId]) && is_array($cacheMap[(string) $storeId]))
                ? array_values(array_unique(array_filter(array_map('strval', $cacheMap[(string) $storeId]))))
                : [];
            if (!empty($storeTickets)) {
                $ch = curl_init('https://exp.host/--/api/v2/push/getReceipts');
                if ($ch !== false) {
                    curl_setopt_array($ch, [
                        CURLOPT_POST           => true,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_CONNECTTIMEOUT => 10,
                        CURLOPT_TIMEOUT        => 15,
                        CURLOPT_SSL_VERIFYPEER => true,
                        CURLOPT_SSL_VERIFYHOST => 2,
                        CURLOPT_HTTPHEADER     => [
                            'Accept: application/json',
                            'Content-Type: application/json',
                        ],
                        CURLOPT_POSTFIELDS     => json_encode(['ids' => $storeTickets]),
                    ]);
                    $rawReceiptRes = curl_exec($ch);
                    $rcHttp = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                    $decodedRc = is_string($rawReceiptRes) ? json_decode($rawReceiptRes, true) : null;
                    $fcmReceipts = [
                        'ticket_ids' => $storeTickets,
                        'http_code'  => $rcHttp,
                        'response'   => $decodedRc ?: $rawReceiptRes,
                    ];
                    $this->writeNotificationLog('RECEIPT_AUTO_CHECK', 'Auto-checked recent Expo push receipts in diagnostics', $fcmReceipts);
                }
            }
        }

        $this->load->library('fcm_push_service');
        $firebaseConfig = $this->fcm_push_service->findServiceAccountConfig();
        $nativeFcmTokens = $this->fcm_push_service->getNativeTokens($storeId);

        return $this->respond([
            'code'   => 200,
            'status' => true,
            'data'   => [
                'store_id'                            => $storeId,
                'server_date'                         => $today,
                'server_time'                         => date('Y-m-d H:i:s'),
                'server_timezone'                     => date_default_timezone_get(),
                'tomorrow_date'                       => $tomorrow,
                'curl_enabled'                        => function_exists('curl_init'),
                'environment'                         => defined('ENVIRONMENT') ? ENVIRONMENT : 'unknown',
                'firebase_service_account_configured' => $firebaseConfig !== null,
                'native_fcm_tokens_count'             => count($nativeFcmTokens),
                'native_fcm_tails'                    => array_map(function ($t) {
                    return substr((string) $t, -6);
                }, $nativeFcmTokens),
                'devices'                             => $devices,
                'recent_notifications'                => $recentNotifications,
                'fcm_receipts'                        => $fcmReceipts,
                'schema'                              => $schema,
                'log_file'                            => 'application/logs/notification_flow-' . $today . '.php',
                'recent_log_lines'                    => $recentLogs,
            ],
        ], 200);
    }
    private function jsonApiResponse($status, $message, $data = [])
    {
        return $this->output
            ->set_status_header($status ? 200 : 400)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'code' => $status ? 200 : 400,
                'status' => $status,
                'message' => $message,
                'data' => $data
            ]));
    }
    public function get_notification()
    {
        header('Content-Type: application/json');
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }
        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $store_id = (int) $user->id;
        $this->run_store_due_notifications_throttled($store_id);

        $page = max(1, (int) ($this->input->get('page') ?? 1));
        $perPage = (int) ($this->input->get('per_page') ?? 10);
        if ($perPage <= 0) {
            $perPage = 10;
        }
        $perPage = min($perPage, 50);
        $offset = ($page - 1) * $perPage;

        $statusFilter = strtolower(trim((string) ($this->input->get('status') ?? '')));

        $totalAll = (int) $this->db
            ->where('store_id', $store_id)
            ->count_all_results('notifications');

        $unreadCount = (int) $this->db
            ->where('store_id', $store_id)
            ->where('is_read', 0)
            ->count_all_results('notifications');

        $applyFilters = function () use ($store_id, $statusFilter) {
            $this->db->where('store_id', $store_id);
            if ($statusFilter === 'unread') {
                $this->db->where('is_read', 0);
            } elseif ($statusFilter === 'read') {
                $this->db->where('is_read', 1);
            }
        };

        $applyFilters();
        $total = (int) $this->db->count_all_results('notifications');

        // fetch data
        $applyFilters();
        $notifications = $this->db
            ->order_by('id', 'DESC')
            ->limit($perPage, $offset)
            ->get('notifications')
            ->result();

        $data = array_map(function ($n) {
            return [
                'id' => (int) $n->id,
                'type' => $n->type,
                'title' => $n->title,
                'message' => $n->message,
                'reference_id' => (int) $n->reference_id,
                'is_read' => (int) $n->is_read,
                'created_at' => $n->created_at
            ];
        }, $notifications);

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'status' => true,
                'code' => 200,
                'message' => 'Notifications fetched successfully',
                'total_count' => $totalAll,
                'unread_count' => $unreadCount,
                'data' => $data,
                'meta' => [
                    'total' => $total,
                    'per_page' => $perPage,
                    'current_page' => $page,
                    'total_pages' => max(1, (int) ceil($total / $perPage))
                ]
            ]));
    }
    public function read_all_notifications()
    {
        header('Content-Type: application/json');
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $store_id = (int) $user->id;
        $this->db->where('store_id', $store_id)
            ->where('is_read', 0)
            ->update('notifications', ['is_read' => 1]);

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'status' => true,
                'code' => 200,
                'message' => 'All notifications marked as read',
                'data' => null
            ]));
    }
    public function read_notification($notification_id = 0)
    {
        header('Content-Type: application/json');
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }
        // ✅ AUTH
        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $store_id = (int) $user->id;
        $notification_id = (int) $notification_id;

        if ($notification_id <= 0) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 400,
                    'message' => 'Invalid notification ID',
                    'data' => null
                ]));
        }

        // ✅ Check exists
        $exists = $this->db
            ->where('id', $notification_id)
            ->where('store_id', $store_id)
            ->get('notifications')
            ->row();

        if (!$exists) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 400,
                    'message' => 'Notification not found',
                    'data' => null
                ]));
        }

        // ✅ Update
        $this->db->where('id', $notification_id)
            ->where('store_id', $store_id)
            ->update('notifications', ['is_read' => 1]);

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'status' => true,
                'code' => 200,
                'message' => 'Notification marked as read',
                'data' => null
            ]));
    }
    public function delete_notification($notification_id = 0)
    {
        header('Content-Type: application/json');
        $methodError = $this->ensureMethod('DELETE');

        if ($methodError !== null) {
            return $methodError;
        }
        // ✅ AUTH
        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $store_id = (int) $user->id;
        $notification_id = (int) $notification_id;

        if ($notification_id <= 0) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 400,
                    'message' => 'Invalid notification ID',
                    'data' => null
                ]));
        }

        // ✅ Check exists
        $exists = $this->db
            ->where('id', $notification_id)
            ->where('store_id', $store_id)
            ->get('notifications')
            ->row();

        if (!$exists) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'status' => false,
                    'code' => 400,
                    'message' => 'Notification not found',
                    'data' => null
                ]));
        }

        // ✅ Delete
        $this->db->where('id', $notification_id)
            ->where('store_id', $store_id)
            ->delete('notifications');

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'status' => true,
                'code' => 200,
                'message' => 'Notification deleted successfully',
                'data' => null
            ]));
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
        if ($token === '') {
            return '[empty]';
        }

        if (preg_match('/^(ExponentPushToken|ExpoPushToken)\[([^\]]+)\]$/', $token, $matches)) {
            $tail = strlen($matches[2]) > 4 ? substr($matches[2], -4) : '****';
            return $matches[1] . '[***' . $tail . ']';
        }

        return strlen($token) > 4 ? '[invalid:***' . substr($token, -4) . ']' : '[invalid]';
    }

    private function save_login_device_token($store_id)
    {
        $storeId = (int) $store_id;
        if ($storeId <= 0) {
            return false;
        }

        try {
            $inputData = $this->getRequestPayload();
            $deviceId  = substr(trim((string) ($inputData['device_id'] ?? '')), 0, 255);
            $fcmToken  = trim((string) ($inputData['fcm_token'] ?? ''));

            $this->writeNotificationLog('LOGIN_TOKEN_IN', 'save_login_device_token called', [
                'store_id'  => $storeId,
                'device_id' => $deviceId,
                'has_token' => $fcmToken !== '',
                'token'     => $this->mask_expo_token($fcmToken),
            ]);

            // Always unbind this physical device_id from any previous admin/store on login/register
            if ($deviceId !== '') {
                $prevDbDebug = $this->db->db_debug;
                $this->db->db_debug = false;
                $this->db
                    ->where('device_id', $deviceId)
                    ->where('store_id !=', $storeId)
                    ->delete('user_devices');
                $unboundRows = (int) $this->db->affected_rows();
                $this->db->db_debug = $prevDbDebug;
                if ($unboundRows > 0) {
                    $this->writeNotificationLog('LOGIN_TOKEN_UNBIND', 'Unbound device_id from previous stores', [
                        'store_id'     => $storeId,
                        'device_id'    => $deviceId,
                        'unbound_rows' => $unboundRows,
                    ]);
                }
            }

            $nativeFcmToken = trim((string) ($inputData['native_fcm_token'] ?? ''));

            if ($fcmToken === '' && $nativeFcmToken === '') {
                $this->writeNotificationLog('LOGIN_TOKEN_SKIP', 'No fcm_token provided during login/register', [
                    'store_id'  => $storeId,
                    'device_id' => $deviceId,
                ]);
                return false;
            }

            if ($fcmToken === '' || !$this->is_valid_expo_token($fcmToken)) {
                if ($nativeFcmToken !== '') {
                    $this->load->library('fcm_push_service');
                    $this->fcm_push_service->saveNativeToken($storeId, $deviceId, $nativeFcmToken);
                    $this->writeNotificationLog('LOGIN_NATIVE_ONLY_OK', 'Saved native FCM token on login without valid Expo token', [
                        'store_id'  => $storeId,
                        'device_id' => $deviceId,
                    ]);
                    return true;
                }
                $this->writeNotificationLog('LOGIN_TOKEN_INVALID', 'Skipped invalid Expo push token on login/register', [
                    'store_id' => $storeId,
                    'token'    => $this->mask_expo_token($fcmToken),
                ], 'error');
                return false;
            }

            $result = $this->upsert_expo_device_token($storeId, $inputData, $fcmToken, true);
            $this->writeNotificationLog('LOGIN_TOKEN_OUT', 'save_login_device_token finished', [
                'store_id' => $storeId,
                'saved'    => !empty($result['saved']),
                'action'   => $result['action'] ?? null,
                'error'    => $result['error'] ?? null,
            ], empty($result['saved']) ? 'error' : 'info');
            return !empty($result['saved']);
        } catch (\Throwable $e) {
            $this->writeNotificationLog('LOGIN_TOKEN_ERR', 'save_login_device_token exception', [
                'store_id' => $storeId,
                'error'    => $e->getMessage(),
            ], 'error');
            return false;
        }
    }

    private function upsert_expo_device_token($store_id, $input_data, $fcm_token, $silent = true)
    {
        $storeId = (int) $store_id;
        if ($storeId <= 0 || !$this->is_valid_expo_token($fcm_token)) {
            return ['saved' => false, 'error' => 'Invalid store_id or Expo token'];
        }

        $deviceId   = substr(trim((string) ($input_data['device_id'] ?? '')), 0, 255);
        $deviceType = strtolower(trim((string) ($input_data['device_type'] ?? 'android')));
        if ($deviceType === '') {
            $deviceType = 'android';
        }
        $deviceType = substr($deviceType, 0, 20);

        $rawDeviceName = isset($input_data['device_name']) ? trim((string) $input_data['device_name']) : '';
        $deviceName    = $rawDeviceName !== '' ? substr($rawDeviceName, 0, 255) : null;

        $rawAppVersion = isset($input_data['app_version']) ? trim((string) $input_data['app_version']) : '';
        $appVersion    = $rawAppVersion !== '' ? substr($rawAppVersion, 0, 50) : null;

        $prevDbDebug = $this->db->db_debug;
        $this->db->db_debug = false;

        try {
            $device = null;
            if ($deviceId !== '') {
                $device = $this->db
                    ->where('store_id', $storeId)
                    ->where('device_id', $deviceId)
                    ->get('user_devices')
                    ->row();
            } else {
                $device = $this->db
                    ->where('store_id', $storeId)
                    ->where('fcm_token', $fcm_token)
                    ->get('user_devices')
                    ->row();
            }

            // Remove the same Expo token from any other device/store row to prevent duplicates or cross-account leakage.
            $this->db->where('fcm_token', $fcm_token);
            if ($device) {
                $this->db->where('id !=', (int) $device->id);
            }
            $this->db->delete('user_devices');
            $removedTokenDups = (int) $this->db->affected_rows();

            // Also ensure this physical device_id is unbound from any previous admin/store on this phone.
            $removedDeviceDups = 0;
            if ($deviceId !== '') {
                $this->db
                    ->where('device_id', $deviceId)
                    ->where('store_id !=', $storeId)
                    ->delete('user_devices');
                $removedDeviceDups = (int) $this->db->affected_rows();
            }

            $nativeFcmToken = trim((string) ($input_data['native_fcm_token'] ?? ''));

            $now = date('Y-m-d H:i:s');
            $action = $device ? 'update' : 'insert';
            if ($device) {
                $updatePayload = [
                    'device_id'   => $deviceId !== '' ? $deviceId : (string) $device->device_id,
                    'fcm_token'   => $fcm_token,
                    'device_type' => $deviceType,
                    'device_name' => $deviceName !== null ? $deviceName : ($device->device_name ?? null),
                    'app_version' => $appVersion !== null ? $appVersion : ($device->app_version ?? null),
                    'updated_at'  => $now,
                ];
                if ($nativeFcmToken !== '') {
                    $updatePayload['native_fcm_token'] = $nativeFcmToken;
                }
                $updateData = $this->filterUserDevicesPayload($updatePayload);
                $ok = $this->db
                    ->where('id', (int) $device->id)
                    ->update('user_devices', $updateData);
            } else {
                // Respect UNIQUE (device_id, store_id) when client omits device_id across multiple devices.
                $effectiveDeviceId = $deviceId !== '' ? $deviceId : ('expo_' . substr(hash('sha256', $fcm_token), 0, 24));
                $insertPayload = [
                    'store_id'    => $storeId,
                    'device_id'   => $effectiveDeviceId,
                    'fcm_token'   => $fcm_token,
                    'device_type' => $deviceType,
                    'device_name' => $deviceName,
                    'app_version' => $appVersion,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
                if ($nativeFcmToken !== '') {
                    $insertPayload['native_fcm_token'] = $nativeFcmToken;
                }
                $insertData = $this->filterUserDevicesPayload($insertPayload);
                $ok = $this->db->insert('user_devices', $insertData);
            }

            if (!$ok) {
                $dbError = $this->db->error();
                $errMsg = $dbError['message'] ?? 'unknown DB error';
                $this->writeNotificationLog('TOKEN_UPSERT_ERR', 'Device token DB save failed', [
                    'store_id' => $storeId,
                    'action'   => $action,
                    'token'    => $this->mask_expo_token($fcm_token),
                    'db_error' => $errMsg,
                    'db_code'  => $dbError['code'] ?? null,
                ], 'error');
                return ['saved' => false, 'action' => $action, 'error' => $errMsg];
            }

            $effectiveDeviceId = $deviceId !== '' ? $deviceId : ('expo_' . substr(hash('sha256', $fcm_token), 0, 24));
            if ($nativeFcmToken !== '') {
                $this->load->library('fcm_push_service');
                $this->fcm_push_service->saveNativeToken($storeId, $effectiveDeviceId, $nativeFcmToken);
            }

            $this->writeNotificationLog('TOKEN_UPSERT_OK', 'Device token saved in user_devices', [
                'store_id'            => $storeId,
                'action'              => $action,
                'device_id'           => $deviceId,
                'token'               => $this->mask_expo_token($fcm_token),
                'has_native_fcm'      => $nativeFcmToken !== '',
                'removed_token_dups'  => $removedTokenDups,
                'removed_device_dups' => $removedDeviceDups,
            ]);

            return ['saved' => true, 'action' => $action];
        } catch (\Throwable $e) {
            $this->writeNotificationLog('TOKEN_UPSERT_EX', 'upsert_expo_device_token exception', [
                'store_id' => $storeId,
                'token'    => $this->mask_expo_token($fcm_token),
                'error'    => $e->getMessage(),
                'silent'   => $silent,
            ], 'error');
            return ['saved' => false, 'error' => $e->getMessage()];
        } finally {
            $this->db->db_debug = $prevDbDebug;
        }
    }

    private function remove_logout_device_token($store_id)
    {
        $storeId = (int) $store_id;
        if ($storeId <= 0) {
            return 0;
        }

        $prevDbDebug = $this->db->db_debug;
        $this->db->db_debug = false;

        try {
            $inputData = $this->getRequestPayload();
            $deviceId  = trim((string) ($inputData['device_id'] ?? ''));
            $fcmToken  = trim((string) ($inputData['fcm_token'] ?? ''));

            if ($deviceId === '' && $fcmToken === '') {
                $this->writeNotificationLog('LOGOUT_TOKEN_SKIP', 'Logout called without device_id or fcm_token', ['store_id' => $storeId]);
                return 0;
            }

            $this->db->where('store_id', $storeId);
            if ($deviceId !== '' && $fcmToken !== '') {
                $this->db->group_start()
                    ->where('device_id', $deviceId)
                    ->or_where('fcm_token', $fcmToken)
                    ->group_end();
            } elseif ($deviceId !== '') {
                $this->db->where('device_id', $deviceId);
            } else {
                $this->db->where('fcm_token', $fcmToken);
            }

            $this->db->delete('user_devices');
            $deleted = (int) $this->db->affected_rows();
            $this->load->library('fcm_push_service');
            $this->fcm_push_service->removeNativeToken($storeId, $deviceId);
            $this->writeNotificationLog('LOGOUT_TOKEN_OK', 'Removed device token on logout', [
                'store_id'     => $storeId,
                'device_id'    => $deviceId,
                'token'        => $this->mask_expo_token($fcmToken),
                'deleted_rows' => $deleted,
            ]);
            return $deleted;
        } catch (\Throwable $e) {
            $this->writeNotificationLog('LOGOUT_TOKEN_ERR', 'remove_logout_device_token failed', [
                'store_id' => $storeId,
                'error'    => $e->getMessage(),
            ], 'error');
            return 0;
        } finally {
            $this->db->db_debug = $prevDbDebug;
        }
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
                ->select('id, fcm_token')
                ->where('store_id', $storeId)
                ->order_by('id', 'DESC')
                ->get('user_devices')
                ->result();
        } catch (\Throwable $e) {
            $this->writeNotificationLog('TOKEN_LOOKUP_ERR', 'get_valid_expo_tokens DB query failed', [
                'store_id' => $storeId,
                'error'    => $e->getMessage(),
            ], 'error');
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

        $this->writeNotificationLog('TOKEN_LOOKUP', 'Looked up registered Expo tokens', [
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

        $uniqueTokens = array_values(array_unique(array_filter(array_map(function ($t) {
            return trim((string) $t);
        }, $tokens))));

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
            $this->writeNotificationLog('TOKEN_DELETE_ERR', 'Failed to delete unregistered Expo tokens', [
                'store_id' => (int) $store_id,
                'error'    => $e->getMessage(),
            ], 'error');
            return 0;
        } finally {
            $this->db->db_debug = $prevDbDebug;
        }
    }

    private function send_expo_push($user_id, $title, $message, $data = [])
    {
        $storeId = (int) $user_id;
        if ($storeId <= 0) {
            $this->writeNotificationLog('PUSH_SKIP', 'Expo push skipped: invalid store_id', ['store_id' => $storeId], 'error');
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
                    'success'        => true,
                    'partial'        => false,
                    'total_tokens'   => 0,
                    'sent_count'     => (int) $directOnly['sent_count'],
                    'failed_count'   => (int) ($directOnly['failed_count'] ?? 0),
                    'removed_tokens' => 0,
                    'tickets'        => [],
                    'errors'         => [],
                    'direct_fcm'     => $directOnly,
                ];
            }
            $this->writeNotificationLog('PUSH_SKIP', 'Expo push skipped: no valid Expo or native FCM tokens registered for store', [
                'store_id' => $storeId,
                'title'    => (string) $title,
                'direct_fcm' => $directOnly,
            ], 'error');
            if (is_array($directOnly) && (!empty($directOnly['errors']) || (isset($directOnly['firebase_configured']) && $directOnly['firebase_configured'] === false))) {
                return [
                    'success'        => false,
                    'partial'        => false,
                    'total_tokens'   => 0,
                    'sent_count'     => 0,
                    'failed_count'   => max(1, (int) ($directOnly['failed_count'] ?? 1)),
                    'removed_tokens' => 0,
                    'tickets'        => [],
                    'errors'         => $directOnly['errors'] ?? [],
                    'direct_fcm'     => $directOnly,
                ];
            }
            return false;
        }

        if (!function_exists('curl_init')) {
            $this->writeNotificationLog('PUSH_ERR', 'Expo push failed: PHP cURL extension is not available', ['store_id' => $storeId], 'error');
            return [
                'success'        => false,
                'partial'        => false,
                'total_tokens'   => count($tokens),
                'sent_count'     => 0,
                'failed_count'   => count($tokens),
                'removed_tokens' => 0,
                'tickets'        => [],
                'errors'         => ['cURL extension is not enabled on the server.'],
            ];
        }

        $this->writeNotificationLog('PUSH_START', 'Dispatching Expo push notification', [
            'store_id'    => $storeId,
            'title'       => (string) $title,
            'token_count' => count($tokens),
            'data'        => $dataArray,
        ]);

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

        $sentCount       = (int) ($expoRes['sent_count'] ?? 0);
        $failedCount     = (int) ($expoRes['failed_count'] ?? 0);
        $ticketSummaries = $expoRes['tickets'] ?? [];
        $errors          = $expoRes['errors'] ?? [];
        $tokensToDelete  = $expoRes['tokens_to_delete'] ?? [];

        $removedTokens = 0;
        if (!empty($tokensToDelete)) {
            $removedTokens = $this->delete_expo_tokens($tokensToDelete, $storeId);
            $this->writeNotificationLog('PUSH_CLEANUP', 'Deleted DeviceNotRegistered token(s)', [
                'store_id'      => $storeId,
                'removed_count' => $removedTokens,
            ]);
        }

        $acceptedTicketIds = [];
        foreach ($ticketSummaries as $t) {
            if (($t['status'] ?? '') === 'ok' && !empty($t['id'])) {
                $acceptedTicketIds[] = (string) $t['id'];
            }
        }
        if (!empty($acceptedTicketIds)) {
            try {
                $ticketCacheFile = APPPATH . 'logs/recent_push_tickets.json';
                $cacheMap = [];
                if (file_exists($ticketCacheFile)) {
                    $existingRaw = @file_get_contents($ticketCacheFile);
                    $decodedCache = is_string($existingRaw) ? json_decode($existingRaw, true) : null;
                    if (is_array($decodedCache)) {
                        $cacheMap = $decodedCache;
                    }
                }
                $existingStoreTickets = isset($cacheMap[(string) $storeId]) && is_array($cacheMap[(string) $storeId])
                    ? $cacheMap[(string) $storeId]
                    : [];
                $merged = array_values(array_unique(array_merge($acceptedTicketIds, $existingStoreTickets)));
                $cacheMap[(string) $storeId] = array_slice($merged, 0, 10);
                @file_put_contents($ticketCacheFile, json_encode($cacheMap), LOCK_EX);
            } catch (\Throwable $e) {
                // Non-fatal ticket cache write
            }
        }

        $summary = [
            'success'           => $sentCount > 0 && $failedCount === 0,
            'partial'           => $sentCount > 0 && $failedCount > 0,
            'total_tokens'      => count($tokens),
            'sent_count'        => $sentCount,
            'failed_count'      => $failedCount,
            'expo_sent_count'   => $sentCount,
            'expo_failed_count' => $failedCount,
            'removed_tokens'    => $removedTokens,
            'tickets'           => $ticketSummaries,
            'errors'            => $errors,
        ];

        $this->writeNotificationLog('PUSH_SUMMARY', 'Expo push finished', [
            'store_id'       => $storeId,
            'total_tokens'   => count($tokens),
            'sent_count'     => $sentCount,
            'failed_count'   => $failedCount,
            'removed_tokens' => $removedTokens,
        ], $sentCount === 0 ? 'error' : 'info');

        // Optional direct FCM v1 delivery if Firebase service account JSON is placed on server
        $directFcmResult = $this->fcm_push_service->sendToStore(
            $storeId,
            $title,
            $message,
            $dataArray,
            function ($stage, $msg, $ctx, $lvl) {
                $this->writeNotificationLog($stage, $msg, $ctx, $lvl);
            }
        );
        if (is_array($directFcmResult)) {
            $summary['direct_fcm'] = $directFcmResult;
            if (!empty($directFcmResult['sent_count'])) {
                $summary['sent_count']   = max($summary['sent_count'], (int) $directFcmResult['sent_count']);
                $summary['failed_count'] = 0;
                $summary['partial']      = false;
                $summary['success']      = true;
            }
        }

        return $summary;
    }

    private function has_notification_on_date($storeId, $type, $referenceId, $title, $dateYmd)
    {
        $prevDbDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        try {
            $count = (int) $this->db
                ->where('store_id', (int) $storeId)
                ->where('type', (string) $type)
                ->where('reference_id', (int) $referenceId)
                ->where('title', (string) $title)
                ->where('DATE(created_at)', (string) $dateYmd)
                ->count_all_results('notifications');
            return $count > 0;
        } catch (\Throwable $e) {
            return false;
        } finally {
            $this->db->db_debug = $prevDbDebug;
        }
    }

    private function dispatch_scheduled_notification($storeId, $type, $referenceId, $title, $message, $extraPushData = [])
    {
        $storeId     = (int) $storeId;
        $referenceId = (int) $referenceId;
        if ($storeId <= 0 || $referenceId <= 0) {
            $this->writeNotificationLog('SCHED_SKIP', 'Invalid storeId or referenceId', [
                'store_id'     => $storeId,
                'type'         => $type,
                'reference_id' => $referenceId,
            ], 'error');
            return ['inserted' => false, 'notification_id' => 0, 'push' => false];
        }

        $notificationId = 0;
        $inserted       = false;
        $prevDbDebug    = $this->db->db_debug;
        $this->db->db_debug = false;

        try {
            $inserted = (bool) $this->db->insert('notifications', [
                'store_id'     => $storeId,
                'type'         => (string) $type,
                'title'        => (string) $title,
                'message'      => (string) $message,
                'reference_id' => $referenceId,
                'is_read'      => 0,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
            if ($inserted) {
                $notificationId = (int) $this->db->insert_id();
                $this->writeNotificationLog('SCHED_DB_OK', 'Scheduled notification inserted in DB', [
                    'store_id'        => $storeId,
                    'type'            => $type,
                    'reference_id'    => $referenceId,
                    'notification_id' => $notificationId,
                ]);
            } else {
                $dbErr = $this->db->error();
                $this->writeNotificationLog('SCHED_DB_ERR', 'Scheduled notification DB insert failed', [
                    'store_id'     => $storeId,
                    'type'         => $type,
                    'reference_id' => $referenceId,
                    'db_error'     => $dbErr['message'] ?? 'unknown',
                ], 'error');
            }
        } catch (\Throwable $e) {
            $this->writeNotificationLog('SCHED_DB_EX', 'Scheduled notification DB insert exception', [
                'store_id'     => $storeId,
                'type'         => $type,
                'reference_id' => $referenceId,
                'error'        => $e->getMessage(),
            ], 'error');
        } finally {
            $this->db->db_debug = $prevDbDebug;
        }

        $pushResult = false;
        try {
            $pushPayload = array_merge([
                'type'            => (string) $type,
                'notification_id' => $notificationId,
            ], is_array($extraPushData) ? $extraPushData : []);
            $pushResult = $this->send_expo_push($storeId, $title, $message, $pushPayload);
        } catch (\Throwable $e) {
            $this->writeNotificationLog('SCHED_PUSH_EX', 'Scheduled push exception', [
                'store_id'     => $storeId,
                'type'         => $type,
                'reference_id' => $referenceId,
                'error'        => $e->getMessage(),
            ], 'error');
        }

        return [
            'inserted'        => $inserted,
            'notification_id' => $notificationId,
            'push'            => $pushResult,
        ];
    }

    private $storeNotifPrefsCache = [];
    private $storePlanExpiredCache = [];

    private function isStorePlanExpired($storeId)
    {
        $storeId = (int) $storeId;
        if ($storeId <= 0) {
            return true;
        }
        if (array_key_exists($storeId, $this->storePlanExpiredCache)) {
            return $this->storePlanExpiredCache[$storeId];
        }
        $this->load->model('Plan_model');
        $summary = $this->Plan_model->get_plan_summary($storeId);
        $expired = !empty($summary['is_expired']);
        $this->storePlanExpiredCache[$storeId] = $expired;
        return $expired;
    }

    private function normalizeNotificationTime($raw)
    {
        $val = trim((string) $raw);
        if ($val === '') {
            return '09:00';
        }
        if (preg_match('/^([01]?\d|2[0-3]):([0-5]\d)(?::[0-5]\d)?$/', $val, $m)) {
            return sprintf('%02d:%02d', (int) $m[1], (int) $m[2]);
        }
        $ts = strtotime($val);
        if ($ts !== false) {
            return date('H:i', $ts);
        }
        return null;
    }

    private function getStoreNotificationSettings($storeId)
    {
        $storeId = (int) $storeId;
        if ($storeId > 0 && isset($this->storeNotifPrefsCache[$storeId])) {
            return $this->storeNotifPrefsCache[$storeId];
        }

        $baseTime = '09:00';
        $catTimes = [
            'service' => null,
            'emi'     => null,
            'amc'     => null,
            'plan'    => null,
        ];
        $enabled  = 1;
        $timezone = 'Asia/Kolkata';

        $hasTimeCol    = $this->tableHasColumnCached('users', 'notification_time');
        $hasEnabledCol = $this->tableHasColumnCached('users', 'notifications_enabled');
        $hasTzCol      = $this->tableHasColumnCached('users', 'timezone');
        $catColExists  = [
            'service' => $this->tableHasColumnCached('users', 'service_notification_time'),
            'emi'     => $this->tableHasColumnCached('users', 'emi_notification_time'),
            'amc'     => $this->tableHasColumnCached('users', 'amc_notification_time'),
            'plan'    => $this->tableHasColumnCached('users', 'plan_notification_time'),
        ];

        if ($storeId > 0 && ($hasTimeCol || $hasEnabledCol || $hasTzCol || in_array(true, $catColExists, true))) {
            $row = $this->db->where('id', $storeId)->get('users')->row();
            if ($row) {
                if ($hasTimeCol && !empty($row->notification_time)) {
                    $norm = $this->normalizeNotificationTime($row->notification_time);
                    if ($norm !== null) {
                        $baseTime = $norm;
                    }
                }
                foreach ($catTimes as $cat => $_) {
                    $colName = $cat . '_notification_time';
                    if ($catColExists[$cat] && !empty($row->{$colName})) {
                        $norm = $this->normalizeNotificationTime($row->{$colName});
                        if ($norm !== null) {
                            $catTimes[$cat] = $norm;
                        }
                    }
                }
                if ($hasEnabledCol && isset($row->notifications_enabled)) {
                    $enabled = ((int) $row->notifications_enabled) === 0 ? 0 : 1;
                }
                if ($hasTzCol && !empty($row->timezone)) {
                    $timezone = (string) $row->timezone;
                }
            }
        }

        $fallbackFile = APPPATH . 'logs/notification_settings.json';
        if ($storeId > 0 && file_exists($fallbackFile)) {
            $decoded = json_decode((string) @file_get_contents($fallbackFile), true);
            if (is_array($decoded) && !empty($decoded[(string) $storeId]) && is_array($decoded[(string) $storeId])) {
                $entry = $decoded[(string) $storeId];
                if (!$hasTimeCol && !empty($entry['notification_time'])) {
                    $norm = $this->normalizeNotificationTime($entry['notification_time']);
                    if ($norm !== null) {
                        $baseTime = $norm;
                    }
                }
                foreach ($catTimes as $cat => $_) {
                    $key = $cat . '_notification_time';
                    if (!$catColExists[$cat] && !empty($entry[$key])) {
                        $norm = $this->normalizeNotificationTime($entry[$key]);
                        if ($norm !== null) {
                            $catTimes[$cat] = $norm;
                        }
                    }
                }
                if (!$hasEnabledCol && isset($entry['notifications_enabled'])) {
                    $enabled = ((int) $entry['notifications_enabled']) === 0 ? 0 : 1;
                }
            }
        }

        foreach ($catTimes as $cat => $val) {
            if ($val === null) {
                $catTimes[$cat] = $baseTime;
            }
        }

        $format12 = function ($t24) {
            return date('h:i A', strtotime('2000-01-01 ' . $t24 . ':00'));
        };

        $settings = [
            'store_id'                      => $storeId,
            'notification_time'             => $catTimes['service'],
            'notification_time_12h'         => $format12($catTimes['service']),
            'service_notification_time'     => $catTimes['service'],
            'service_notification_time_12h' => $format12($catTimes['service']),
            'emi_notification_time'         => $catTimes['emi'],
            'emi_notification_time_12h'     => $format12($catTimes['emi']),
            'amc_notification_time'         => $catTimes['amc'],
            'amc_notification_time_12h'     => $format12($catTimes['amc']),
            'plan_notification_time'        => $catTimes['plan'],
            'plan_notification_time_12h'    => $format12($catTimes['plan']),
            'notifications_enabled'         => $enabled,
            'timezone'                      => $timezone,
            'server_time'                   => date('H:i'),
            'server_time_12h'               => date('h:i A'),
        ];

        if ($storeId > 0) {
            $this->storeNotifPrefsCache[$storeId] = $settings;
        }
        return $settings;
    }

    private function isStoreNotificationWindowDue($storeId, $force = false, $category = 'default')
    {
        if ($force) {
            return ['due' => true, 'reason' => 'forced'];
        }
        $settings = $this->getStoreNotificationSettings($storeId);
        if ((int) ($settings['notifications_enabled'] ?? 1) === 0) {
            return ['due' => false, 'reason' => 'disabled', 'settings' => $settings];
        }
        $keyMap = [
            'service' => 'service_notification_time',
            'emi'     => 'emi_notification_time',
            'amc'     => 'amc_notification_time',
            'plan'    => 'plan_notification_time',
        ];
        $field     = $keyMap[$category] ?? 'notification_time';
        $preferred = (string) ($settings[$field] ?? '09:00');
        $nowHm     = date('H:i');
        return [
            'due'            => ($nowHm >= $preferred),
            'reason'         => ($nowHm >= $preferred) ? 'due' : 'before_time',
            'category'       => $category,
            'preferred_time' => $preferred,
            'current_time'   => $nowHm,
        ];
    }

    private function run_store_due_notifications_throttled($storeId)
    {
        $storeId = (int) $storeId;
        if ($storeId <= 0) {
            return;
        }
        $settings  = $this->getStoreNotificationSettings($storeId);
        $isExpired = $this->isStorePlanExpired($storeId);
        $throttleKey = $storeId . '_' . ($isExpired ? 'exp' : 'act');

        $throttleFile = APPPATH . 'logs/cron_fallback_last.json';
        $map = [];
        if (file_exists($throttleFile)) {
            $decoded = json_decode((string) @file_get_contents($throttleFile), true);
            if (is_array($decoded)) {
                $map = $decoded;
            }
        }
        $lastRun = (int) ($map[$throttleKey] ?? 0);
        if ($lastRun > 0 && (time() - $lastRun) < 30) {
            return;
        }
        $map[$throttleKey] = time();
        @file_put_contents($throttleFile, json_encode($map), LOCK_EX);

        if ($isExpired) {
            $this->run_expired_plan_limited_notifications($storeId, false);
            return;
        }

        if ((int) ($settings['notifications_enabled'] ?? 1) !== 0) {
            $this->run_service_notification_cron($storeId, false);
            $this->run_emi_notification_cron($storeId, false);
            $this->run_amc_notification_cron($storeId, false);
        }
        $this->run_plan_expiry_notification_cron($storeId, false);
    }

    public function notification_settings()
    {
        header('Content-Type: application/json');
        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $storeId = (int) $user->id;
        $method  = strtoupper((string) $this->input->method(TRUE));

        if ($method === 'GET') {
            return $this->respond([
                'code'    => 200,
                'status'  => true,
                'message' => 'Notification settings fetched successfully.',
                'data'    => $this->getStoreNotificationSettings($storeId),
            ], 200);
        }

        if ($method !== 'POST' && $method !== 'PUT') {
            return $this->respond([
                'code'    => 405,
                'status'  => false,
                'message' => 'Method not allowed.',
            ], 405);
        }

        $input   = $this->getRequestPayload();
        $current = $this->getStoreNotificationSettings($storeId);

        $fallbackDefault = null;
        if (array_key_exists('notification_time', $input)) {
            $fallbackDefault = $this->normalizeNotificationTime($input['notification_time']);
            if ($fallbackDefault === null) {
                return $this->respond([
                    'code'    => 422,
                    'status'  => false,
                    'message' => 'Invalid notification time format. Use HH:MM (e.g. 12:00 or 09:30 AM).',
                ], 422);
            }
        }

        $resolvedCatTimes = [];
        foreach (['service', 'emi', 'amc', 'plan'] as $cat) {
            $field = $cat . '_notification_time';
            if (array_key_exists($field, $input)) {
                $norm = $this->normalizeNotificationTime($input[$field]);
                if ($norm === null) {
                    return $this->respond([
                        'code'    => 422,
                        'status'  => false,
                        'message' => 'Invalid time format for ' . strtoupper($cat) . ' notifications.',
                    ], 422);
                }
                $resolvedCatTimes[$field] = $norm;
            } elseif ($fallbackDefault !== null) {
                $resolvedCatTimes[$field] = $fallbackDefault;
            } else {
                $resolvedCatTimes[$field] = $current[$field] ?? $current['notification_time'] ?? '09:00';
            }
        }

        $primaryTime24 = $fallbackDefault !== null ? $fallbackDefault : $resolvedCatTimes['service_notification_time'];
        $enabled = array_key_exists('notifications_enabled', $input)
            ? (((int) $input['notifications_enabled']) === 0 || $input['notifications_enabled'] === false ? 0 : 1)
            : (int) $current['notifications_enabled'];
        $timezone = 'Asia/Kolkata';

        $updateData = [];
        if ($this->tableHasColumnCached('users', 'notification_time')) {
            $updateData['notification_time'] = $primaryTime24;
        }
        foreach ($resolvedCatTimes as $field => $val) {
            if ($this->tableHasColumnCached('users', $field)) {
                $updateData[$field] = $val;
            }
        }
        if ($this->tableHasColumnCached('users', 'notifications_enabled')) {
            $updateData['notifications_enabled'] = $enabled;
        }
        if ($this->tableHasColumnCached('users', 'timezone')) {
            $updateData['timezone'] = $timezone;
        }

        if (!empty($updateData)) {
            $this->db->where('id', $storeId)->update('users', $updateData);
        }

        $fallbackFile = APPPATH . 'logs/notification_settings.json';
        $map = [];
        if (file_exists($fallbackFile)) {
            $decoded = json_decode((string) @file_get_contents($fallbackFile), true);
            if (is_array($decoded)) {
                $map = $decoded;
            }
        }
        $map[(string) $storeId] = array_merge([
            'notification_time'     => $primaryTime24,
            'notifications_enabled' => $enabled,
            'timezone'              => $timezone,
            'updated_at'            => date('Y-m-d H:i:s'),
        ], $resolvedCatTimes);
        @file_put_contents($fallbackFile, json_encode($map), LOCK_EX);

        unset($this->storeNotifPrefsCache[$storeId]);
        $saved = $this->getStoreNotificationSettings($storeId);

        $this->writeNotificationLog('NOTIF_SETTINGS_SAVED', 'Updated per-type store notification times', $saved);

        if ($enabled === 1) {
            $nowHm = date('H:i');
            if ($this->isStorePlanExpired($storeId)) {
                $this->run_expired_plan_limited_notifications($storeId, false);
            } else {
                if ($nowHm >= $saved['service_notification_time']) {
                    $this->run_service_notification_cron($storeId, false);
                }
                if ($nowHm >= $saved['emi_notification_time']) {
                    $this->run_emi_notification_cron($storeId, false);
                }
                if ($nowHm >= $saved['amc_notification_time']) {
                    $this->run_amc_notification_cron($storeId, false);
                }
                $this->run_plan_expiry_notification_cron($storeId, false);
            }
        } else {
            // Backend-managed plan expiry notifications still run regardless of user schedule toggle
            if ($this->isStorePlanExpired($storeId)) {
                $this->run_expired_plan_limited_notifications($storeId, false);
            } else {
                $this->run_plan_expiry_notification_cron($storeId, false);
            }
        }

        return $this->respond([
            'code'                  => 200,
            'status'                => true,
            'message'               => 'Notification schedule saved successfully.',
            'data'                  => $saved,
            'notification_schedule' => $this->buildUpcomingNotificationSchedulePayload($storeId),
        ], 200);
    }

    public function notification_schedule()
    {
        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $storeId = (int) $user->id;
        return $this->respond([
            'code'    => 200,
            'status'  => true,
            'message' => 'Upcoming notification schedule fetched successfully.',
            'data'    => $this->buildUpcomingNotificationSchedulePayload($storeId),
        ], 200);
    }

    private function buildUpcomingNotificationSchedulePayload($storeId)
    {
        $storeId   = (int) $storeId;
        $nowTs     = time();
        $todayYmd  = date('Y-m-d', $nowTs);
        $horizon   = date('Y-m-d', $nowTs + (3 * 86400));
        $tomorrow  = date('Y-m-d', $nowTs + 86400);
        $items     = [];

        if ($storeId <= 0) {
            return [
                'store_id'    => $storeId,
                'server_ts'   => $nowTs,
                'plan_expired' => false,
                'items'       => [],
            ];
        }

        $this->load->model('Plan_model');
        $settings    = $this->getStoreNotificationSettings($storeId);
        $planSummary = $this->Plan_model->get_plan_summary($storeId);
        $isExpired   = !empty($planSummary['is_expired']);
        $enabled     = ((int) ($settings['notifications_enabled'] ?? 1)) !== 0;

        $addItem = function ($key, $fireYmd, $fireHm, $type, $title, $message, array $data = []) use (&$items, $storeId, $nowTs, $todayYmd) {
            $fireTs = strtotime($fireYmd . ' ' . $fireHm . ':00');
            if ($fireTs === false || $fireTs <= ($nowTs + 5)) {
                return;
            }
            if ($fireYmd === $todayYmd && $this->has_notification_on_date($storeId, $type, (int) ($data['reference_id'] ?? 0), $title, $todayYmd)) {
                return;
            }
            $items[] = [
                'key'        => (string) $key,
                'type'       => (string) $type,
                'title'      => (string) $title,
                'message'    => (string) $message,
                'fire_at'    => date('Y-m-d H:i:s', $fireTs),
                'fire_at_ms' => $fireTs * 1000,
                'data'       => array_merge(['store_id' => $storeId, 'type' => (string) $type], $data),
            ];
        };

        $slotTimes = ['09:00', '11:30', '14:00', '16:30', '19:00'];

        if ($isExpired) {
            $planName = trim((string) ($planSummary['plan_name'] ?? 'Subscription Plan')) ?: 'Subscription Plan';
            $svcCount = (int) $this->db->from('service_log')->join('orders', 'orders.id = service_log.order_id')
                ->where('orders.store_id', $storeId)->where('service_log.status', 0)
                ->where('service_log.service_date <=', $tomorrow)->count_all_results();
            $emiCount = (int) $this->db->from('emi_logs')->join('orders', 'orders.id = emi_logs.order_id')
                ->where('orders.store_id', $storeId)->where('emi_logs.status', 0)
                ->where('emi_logs.emi_date <=', $tomorrow)->count_all_results();
            $amcCount = (int) $this->db->from('amc_customer')
                ->where('store_id', $storeId)->where('status', 1)
                ->where('end_date <=', $tomorrow)->count_all_results();

            $expiredTemplates = [
                [
                    'title'   => 'Plan Expired — Renew to Unlock',
                    'message' => "Your FilterBook {$planName} has expired. Services, Orders, Customers, EMIs & AMCs are locked. Buy a plan to restore full access.",
                ],
                [
                    'title'   => 'Service Reminders Paused',
                    'message' => $svcCount > 0
                        ? "You have {$svcCount} pending/due Service " . ($svcCount === 1 ? 'job' : 'jobs') . ' waiting. Buy a FilterBook plan to view customer service schedules and alerts.'
                        : 'Daily Service job reminders are paused because your plan expired. Renew your plan to stay on top of customer services.',
                ],
                [
                    'title'   => 'EMI Payment Alerts Locked',
                    'message' => $emiCount > 0
                        ? "You have {$emiCount} pending/overdue EMI " . ($emiCount === 1 ? 'installment' : 'installments') . ' to track. Renew your plan to unlock EMI schedules and due alerts.'
                        : 'EMI due and overdue tracking is currently locked. Buy a FilterBook plan to resume EMI reminders and payment updates.',
                ],
                [
                    'title'   => 'AMC Contract Alerts Locked',
                    'message' => $amcCount > 0
                        ? "You have {$amcCount} AMC " . ($amcCount === 1 ? 'contract' : 'contracts') . ' nearing expiry or overdue. Renew your FilterBook plan to manage AMC renewals and retention.'
                        : 'AMC expiry tracking and renewal alerts are paused. Buy a plan to unlock your Annual Maintenance Contracts.',
                ],
                [
                    'title'   => 'All Store Data Safe — Renew Plan',
                    'message' => 'Your customers, orders, bills, and service history are safely saved. Renew your FilterBook plan to unlock your complete store.',
                ],
            ];

            for ($d = 0; $d <= 1; $d++) {
                $targetYmd = date('Y-m-d', $nowTs + ($d * 86400));
                foreach ($expiredTemplates as $idx => $tpl) {
                    $refId = $idx === 0 ? $storeId : ($storeId + (($idx + 1) * 1000000));
                    $addItem(
                        "plan_exp_{$targetYmd}_{$idx}",
                        $targetYmd,
                        $slotTimes[$idx] ?? '09:00',
                        'plan',
                        $tpl['title'],
                        $tpl['message'],
                        ['reference_id' => $refId, 'action' => 'buy_plan']
                    );
                }
            }

            return [
                'store_id'     => $storeId,
                'server_ts'    => $nowTs,
                'plan_expired' => true,
                'items'        => array_slice($items, 0, 20),
            ];
        }

        if ($enabled) {
            $svcTime = (string) ($settings['service_notification_time'] ?? '09:00');
            $services = $this->db
                ->select('service_log.id, service_log.service_number, service_log.service_date, customers.name as customer_name, orders.product_name')
                ->from('service_log')
                ->join('orders', 'orders.id = service_log.order_id')
                ->join('customers', 'customers.id = service_log.customer_id', 'left')
                ->where('orders.store_id', $storeId)
                ->where('service_log.status', 0)
                ->where('service_log.service_date <=', $horizon)
                ->where('service_log.service_date >=', date('Y-m-d', strtotime('-60 days')))
                ->order_by('service_log.service_date', 'ASC')
                ->limit(15)
                ->get()
                ->result();

            foreach ($services as $svc) {
                $svcId        = (int) ($svc->id ?? 0);
                $dueYmd       = (string) ($svc->service_date ?? $todayYmd);
                $customerName = trim((string) ($svc->customer_name ?? '')) ?: 'Customer';
                $productName  = trim((string) ($svc->product_name ?? ''));
                $prodPart     = $productName !== '' ? " ({$productName})" : '';
                $svcNum       = (int) ($svc->service_number ?? 0);
                $svcLabel     = $svcNum > 0 ? "Service #{$svcNum}" : 'Service';
                $duePretty    = date('d M Y', strtotime($dueYmd));
                $fireYmd      = $dueYmd < $todayYmd ? $todayYmd : $dueYmd;

                if ($dueYmd < $todayYmd) {
                    $daysOverdue = max(1, (int) round((strtotime($todayYmd) - strtotime($dueYmd)) / 86400));
                    $dayWord = $daysOverdue === 1 ? '1 Day' : "{$daysOverdue} Days";
                    $title   = "Service Overdue ({$dayWord})";
                    $message = "Overdue Alert: {$customerName}'s {$svcLabel}{$prodPart} was due on {$duePretty} ({$dayWord} overdue). Please complete it soon.";
                } else {
                    $title   = 'Service Due Today';
                    $message = "Reminder: {$customerName}'s {$svcLabel}{$prodPart} is due today ({$duePretty}).";
                }

                $addItem("svc_{$svcId}_{$fireYmd}", $fireYmd, $svcTime, 'service', $title, $message, [
                    'reference_id' => $svcId,
                    'service_id'   => $svcId,
                ]);
            }

            $emiTime = (string) ($settings['emi_notification_time'] ?? '09:00');
            $emis = $this->db
                ->select('emi_logs.id, emi_logs.emi_number, emi_logs.emi_date, customers.name as customer_name, orders.product_name, orders.emi_amount')
                ->from('emi_logs')
                ->join('orders', 'orders.id = emi_logs.order_id')
                ->join('customers', 'customers.id = emi_logs.customer_id', 'left')
                ->where('orders.store_id', $storeId)
                ->where('emi_logs.status', 0)
                ->where('emi_logs.emi_date <=', $horizon)
                ->where('emi_logs.emi_date >=', date('Y-m-d', strtotime('-60 days')))
                ->order_by('emi_logs.emi_date', 'ASC')
                ->limit(15)
                ->get()
                ->result();

            foreach ($emis as $emi) {
                $emiId        = (int) ($emi->id ?? 0);
                $dueYmd       = (string) ($emi->emi_date ?? $todayYmd);
                $customerName = trim((string) ($emi->customer_name ?? '')) ?: 'Customer';
                $productName  = trim((string) ($emi->product_name ?? ''));
                $amtVal       = (float) ($emi->emi_amount ?? 0);
                $amtPart      = $amtVal > 0 ? (' - Rs.' . number_format($amtVal, 0)) : '';
                $prodPart     = $productName !== '' ? " ({$productName}{$amtPart})" : ($amtPart !== '' ? " ({$amtPart})" : '');
                $emiNum       = (int) ($emi->emi_number ?? 0);
                $emiLabel     = $emiNum > 0 ? "EMI #{$emiNum}" : 'EMI';
                $duePretty    = date('d M Y', strtotime($dueYmd));
                $fireYmd      = $dueYmd < $todayYmd ? $todayYmd : $dueYmd;

                if ($dueYmd < $todayYmd) {
                    $daysOverdue = max(1, (int) round((strtotime($todayYmd) - strtotime($dueYmd)) / 86400));
                    $dayWord = $daysOverdue === 1 ? '1 Day' : "{$daysOverdue} Days";
                    $title   = "EMI Overdue ({$dayWord})";
                    $message = "Overdue Alert: {$customerName}'s {$emiLabel}{$prodPart} was due on {$duePretty} ({$dayWord} overdue).";
                } else {
                    $title   = 'EMI Due Today';
                    $message = "Reminder: {$customerName}'s {$emiLabel}{$prodPart} is due today ({$duePretty}).";
                }

                $addItem("emi_{$emiId}_{$fireYmd}", $fireYmd, $emiTime, 'emi', $title, $message, [
                    'reference_id' => $emiId,
                    'emi_id'       => $emiId,
                ]);
            }

            $amcTime = (string) ($settings['amc_notification_time'] ?? '09:00');
            $amcs = $this->db
                ->select('amc_customer.*, customers.name as customer_name, orders.product_name as order_product_name')
                ->from('amc_customer')
                ->join('customers', 'customers.id = amc_customer.customer_id', 'left')
                ->join('orders', 'orders.id = amc_customer.product_id', 'left')
                ->where('amc_customer.store_id', $storeId)
                ->where('amc_customer.status', 1)
                ->where('amc_customer.end_date <=', $horizon)
                ->where('amc_customer.end_date >=', date('Y-m-d', strtotime('-30 days')))
                ->order_by('amc_customer.end_date', 'ASC')
                ->limit(15)
                ->get()
                ->result();

            foreach ($amcs as $amc) {
                $amcId        = (int) ($amc->id ?? 0);
                $endYmd       = (string) ($amc->end_date ?? $todayYmd);
                $customerName = trim((string) ($amc->customer_name ?? '')) ?: 'Customer';
                $productName  = trim((string) ($amc->product_name ?: ($amc->order_product_name ?? '')));
                $prodPart     = $productName !== '' ? " ({$productName})" : '';
                $endPretty    = date('d M Y', strtotime($endYmd));
                $fireYmd      = $endYmd < $todayYmd ? $todayYmd : $endYmd;

                if ($endYmd < $todayYmd) {
                    $daysOverdue = max(1, (int) round((strtotime($todayYmd) - strtotime($endYmd)) / 86400));
                    $dayWord = $daysOverdue === 1 ? '1 Day' : "{$daysOverdue} Days";
                    $title   = "AMC Expired ({$dayWord} Ago)";
                    $message = "Overdue Alert: {$customerName}'s AMC #{$amcId}{$prodPart} expired on {$endPretty} ({$dayWord} ago). Please renew the contract.";
                } else {
                    $title   = 'AMC Expiring Today';
                    $message = "Reminder: {$customerName}'s AMC #{$amcId}{$prodPart} expires today ({$endPretty}).";
                }

                $addItem("amc_{$amcId}_{$fireYmd}", $fireYmd, $amcTime, 'amc', $title, $message, [
                    'reference_id' => $amcId,
                    'amc_id'       => $amcId,
                ]);
            }
        }

        // Active/trial plan expiry reminders (7-4d: 1/day, 3-0d: 5/day)
        $sub    = $planSummary['subscription'] ?? null;
        $endAt  = $planSummary['end_at'] ?? '';
        $endTs  = $endAt !== '' ? strtotime((string) $endAt) : false;
        if ($sub && $endTs !== false && $endTs > $nowTs) {
            $planName    = trim((string) ($planSummary['plan_name'] ?? 'Plan')) ?: 'Plan';
            $expiryLabel = date('d M Y, h:i A', $endTs);
            $endYmd      = date('Y-m-d', $endTs);
            $subId       = (int) ($sub->id ?? $storeId);
            for ($d = 0; $d <= 1; $d++) {
                $targetYmd = date('Y-m-d', $nowTs + ($d * 86400));
                $daysLeft  = (int) round((strtotime($endYmd) - strtotime($targetYmd)) / 86400);
                if ($daysLeft < 0 || $daysLeft > 7) {
                    continue;
                }
                if ($daysLeft <= 3) {
                    $dayTag = $daysLeft === 0 ? '(Today)' : ($daysLeft === 1 ? '(1 Day Left)' : "({$daysLeft} Days Left)");
                    $dayPhrase = $daysLeft === 0 ? "today ({$expiryLabel})" : ($daysLeft === 1 ? "tomorrow ({$expiryLabel})" : "in {$daysLeft} days ({$expiryLabel})");
                    $leadTitle = $daysLeft === 0 ? 'Plan Expires Today' : ($daysLeft === 1 ? 'Plan Expiring in 1 Day' : "Plan Expiring in {$daysLeft} Days");
                    $slots = [
                        [$leadTitle, "Urgent: Your FilterBook {$planName} expires {$dayPhrase}. Renew now so your customers, orders, and billing stay active."],
                        ["Keep Service Alerts Active {$dayTag}", "Your {$planName} ends {$dayPhrase}. Renew your FilterBook plan to keep daily customer Service due and overdue reminders running."],
                        ["Protect EMI & AMC Tracking {$dayTag}", "Don't let installment or AMC follow-ups pause! Your {$planName} expires {$dayPhrase}. Open Plans in FilterBook to renew."],
                        ["Avoid Account Lock {$dayTag}", "Reminder: Your FilterBook {$planName} expires {$dayPhrase}. After expiry, Services, Orders, Customers & Complaints will be locked."],
                        ["Final Renewal Reminder {$dayTag}", "Renew your {$planName} before it expires {$dayPhrase} for uninterrupted FilterBook store management."],
                    ];
                    foreach ($slots as $idx => [$t, $m]) {
                        $refId = $idx === 0 ? $subId : ($subId + (($idx + 1) * 1000000));
                        $addItem("plan_warn_{$targetYmd}_{$idx}", $targetYmd, $slotTimes[$idx] ?? '09:00', 'plan', $t, $m, [
                            'reference_id' => $refId,
                            'action'       => 'buy_plan',
                        ]);
                    }
                } else {
                    $addItem(
                        "plan_warn_{$targetYmd}_0",
                        $targetYmd,
                        '09:00',
                        'plan',
                        "Plan Expiring in {$daysLeft} Days",
                        "Your FilterBook {$planName} will expire in {$daysLeft} days ({$expiryLabel}). Renew ahead to keep Service, EMI, AMC & Customer reminders active.",
                        ['reference_id' => $subId, 'action' => 'buy_plan']
                    );
                }
            }
        }

        usort($items, function ($a, $b) {
            return $a['fire_at_ms'] <=> $b['fire_at_ms'];
        });

        return [
            'store_id'     => $storeId,
            'server_ts'    => $nowTs,
            'plan_expired' => false,
            'items'        => array_slice($items, 0, 40),
        ];
    }

    private function run_service_notification_cron($onlyStoreId = 0, $force = false)
    {
        $onlyStoreId = (int) $onlyStoreId;
        $today       = date('Y-m-d');
        $tomorrow    = date('Y-m-d', strtotime('+1 day'));
        $stats       = ['today' => 0, 'tomorrow' => 0, 'overdue' => 0, 'skipped_duplicate' => 0, 'skipped_before_time' => 0, 'skipped_expired_plan' => 0, 'push_sent' => 0, 'push_failed' => 0];

        $this->writeNotificationLog('CRON_SERVICE_START', 'Running service notification cron', [
            'today'       => $today,
            'tomorrow'    => $tomorrow,
            'store_id'    => $onlyStoreId,
            'force'       => (bool) $force,
            'server_time' => date('H:i:s'),
        ]);

        $schedules = [
            [
                'key'     => 'today',
                'op'      => '=',
                'date'    => $today,
                'col'     => 'notify_today',
            ],
            [
                'key'     => 'tomorrow',
                'op'      => '=',
                'date'    => $tomorrow,
                'col'     => 'notify_tomorrow',
            ],
            [
                'key'     => 'overdue',
                'op'      => '<',
                'date'    => $today,
                'col'     => null,
            ],
        ];

        foreach ($schedules as $cfg) {
            $hasCol = $cfg['col'] ? $this->tableHasColumnCached('service_log', $cfg['col']) : false;
            $this->db
                ->select('service_log.*, customers.name as customer_name, orders.product_name, orders.store_id')
                ->from('service_log')
                ->join('orders', 'orders.id = service_log.order_id')
                ->join('customers', 'customers.id = service_log.customer_id', 'left')
                ->where('service_log.service_date ' . $cfg['op'], $cfg['date'])
                ->where('service_log.status', 0)
                ->where('orders.store_id >', 0);

            if ($cfg['key'] === 'overdue') {
                $this->db->where('service_log.service_date >=', date('Y-m-d', strtotime('-60 days')));
            }

            if ($onlyStoreId > 0) {
                $this->db->where('orders.store_id', $onlyStoreId);
            }

            if ($hasCol) {
                $this->db->group_start()
                    ->where('service_log.' . $cfg['col'], 0)
                    ->or_where('service_log.' . $cfg['col'] . ' IS NULL', null, false)
                    ->group_end();
            }

            $services = $this->db->get()->result();

            $this->writeNotificationLog('CRON_SERVICE_QUERY', 'Queried service_log schedule', [
                'schedule'   => $cfg['key'],
                'date'       => $cfg['date'],
                'has_col'    => $hasCol,
                'found_rows' => count($services),
            ]);

            foreach ($services as $service) {
                $storeId   = (int) ($service->store_id ?? 0);
                $serviceId = (int) ($service->id ?? 0);

                if ($this->isStorePlanExpired($storeId)) {
                    $stats['skipped_expired_plan']++;
                    continue;
                }

                $window = $this->isStoreNotificationWindowDue($storeId, $force, 'service');
                if (empty($window['due'])) {
                    $stats['skipped_before_time']++;
                    continue;
                }

                $customerName = trim((string) ($service->customer_name ?? ''));
                if ($customerName === '') {
                    $customerName = 'Customer';
                }
                $productName  = trim((string) ($service->product_name ?? ''));
                $serviceNum   = (int) ($service->service_number ?? 0);
                $serviceLabel = $serviceNum > 0 ? "Service #{$serviceNum}" : 'Service';
                $prodPart     = $productName !== '' ? " ({$productName})" : '';
                $dueYmd       = (string) ($service->service_date ?? $today);
                $duePretty    = date('d M Y', strtotime($dueYmd));

                if ($cfg['key'] === 'overdue') {
                    $daysOverdue = max(1, (int) round((strtotime($today) - strtotime($dueYmd)) / 86400));
                    $dayWord = $daysOverdue === 1 ? '1 Day' : "{$daysOverdue} Days";
                    $title   = "Service Overdue ({$dayWord})";
                    $message = "Overdue Alert: {$customerName}'s {$serviceLabel}{$prodPart} was due on {$duePretty} ({$dayWord} overdue). Please complete it soon.";
                } elseif ($cfg['key'] === 'today') {
                    $title   = 'Service Due Today';
                    $message = "Reminder: {$customerName}'s {$serviceLabel}{$prodPart} is due today ({$duePretty}).";
                } else {
                    $title   = 'Upcoming Service Tomorrow';
                    $message = "Reminder: {$customerName}'s {$serviceLabel}{$prodPart} is scheduled for tomorrow ({$duePretty}).";
                }

                $alreadySentToday = $this->has_notification_on_date($storeId, 'service', $serviceId, $title, $today);
                if ($alreadySentToday) {
                    $stats['skipped_duplicate']++;
                    $this->writeNotificationLog('CRON_SERVICE_DUP', 'Skipped duplicate service notification for today', [
                        'store_id'   => $storeId,
                        'service_id' => $serviceId,
                        'schedule'   => $cfg['key'],
                    ]);
                    if ($hasCol) {
                        $this->db->where('id', $serviceId)->update('service_log', [$cfg['col'] => 1]);
                    }
                    continue;
                }

                $dispatch = $this->dispatch_scheduled_notification(
                    $storeId,
                    'service',
                    $serviceId,
                    $title,
                    $message,
                    [
                        'service_id'     => $serviceId,
                        'service_number' => $serviceNum,
                    ]
                );

                if (is_array($dispatch['push'])) {
                    $stats['push_sent'] += (int) ($dispatch['push']['sent_count'] ?? 0);
                    $stats['push_failed'] += (int) ($dispatch['push']['failed_count'] ?? 0);
                }

                if (!empty($dispatch['inserted'])) {
                    if ($hasCol) {
                        $this->db->where('id', $serviceId)->update('service_log', [$cfg['col'] => 1]);
                    }
                    $stats[$cfg['key']]++;
                }
            }
        }

        $this->writeNotificationLog('CRON_SERVICE_END', 'Finished service notification cron', $stats);
        return $stats;
    }

    private function run_emi_notification_cron($onlyStoreId = 0, $force = false)
    {
        $onlyStoreId = (int) $onlyStoreId;
        $today       = date('Y-m-d');
        $tomorrow    = date('Y-m-d', strtotime('+1 day'));
        $stats       = ['today' => 0, 'tomorrow' => 0, 'overdue' => 0, 'skipped_duplicate' => 0, 'skipped_before_time' => 0, 'skipped_expired_plan' => 0, 'push_sent' => 0, 'push_failed' => 0];

        $this->writeNotificationLog('CRON_EMI_START', 'Running EMI notification cron', [
            'today'       => $today,
            'tomorrow'    => $tomorrow,
            'store_id'    => $onlyStoreId,
            'force'       => (bool) $force,
            'server_time' => date('H:i:s'),
        ]);

        $schedules = [
            [
                'key'  => 'today',
                'op'   => '=',
                'date' => $today,
                'col'  => 'notify_today',
            ],
            [
                'key'  => 'tomorrow',
                'op'   => '=',
                'date' => $tomorrow,
                'col'  => 'notify_tomorrow',
            ],
            [
                'key'  => 'overdue',
                'op'   => '<',
                'date' => $today,
                'col'  => null,
            ],
        ];

        foreach ($schedules as $cfg) {
            $hasCol = $cfg['col'] ? $this->tableHasColumnCached('emi_logs', $cfg['col']) : false;
            $this->db
                ->select('emi_logs.*, customers.name as customer_name, orders.product_name, orders.store_id, orders.emi_amount')
                ->from('emi_logs')
                ->join('orders', 'orders.id = emi_logs.order_id')
                ->join('customers', 'customers.id = emi_logs.customer_id', 'left')
                ->where('emi_logs.emi_date ' . $cfg['op'], $cfg['date'])
                ->where('emi_logs.status', 0)
                ->where('orders.store_id >', 0);

            if ($cfg['key'] === 'overdue') {
                $this->db->where('emi_logs.emi_date >=', date('Y-m-d', strtotime('-60 days')));
            }

            if ($onlyStoreId > 0) {
                $this->db->where('orders.store_id', $onlyStoreId);
            }

            if ($hasCol) {
                $this->db->group_start()
                    ->where('emi_logs.' . $cfg['col'], 0)
                    ->or_where('emi_logs.' . $cfg['col'] . ' IS NULL', null, false)
                    ->group_end();
            }

            $emis = $this->db->get()->result();

            $this->writeNotificationLog('CRON_EMI_QUERY', 'Queried emi_logs schedule', [
                'schedule'   => $cfg['key'],
                'date'       => $cfg['date'],
                'has_col'    => $hasCol,
                'found_rows' => count($emis),
            ]);

            foreach ($emis as $emi) {
                $storeId = (int) ($emi->store_id ?? 0);
                $emiId   = (int) ($emi->id ?? 0);

                if ($this->isStorePlanExpired($storeId)) {
                    $stats['skipped_expired_plan']++;
                    continue;
                }

                $window = $this->isStoreNotificationWindowDue($storeId, $force, 'emi');
                if (empty($window['due'])) {
                    $stats['skipped_before_time']++;
                    continue;
                }

                $customerName = trim((string) ($emi->customer_name ?? ''));
                if ($customerName === '') {
                    $customerName = 'Customer';
                }
                $productName = trim((string) ($emi->product_name ?? ''));
                $emiNum      = (int) ($emi->emi_number ?? 0);
                $emiLabel    = $emiNum > 0 ? "EMI #{$emiNum}" : 'EMI';
                $amtVal      = (float) ($emi->emi_amount ?? 0);
                $amtPart     = $amtVal > 0 ? (' - Rs.' . number_format($amtVal, 0)) : '';
                $prodPart    = $productName !== '' ? " ({$productName}{$amtPart})" : ($amtPart !== '' ? " ({$amtPart})" : '');
                $dueYmd      = (string) ($emi->emi_date ?? $today);
                $duePretty   = date('d M Y', strtotime($dueYmd));

                if ($cfg['key'] === 'overdue') {
                    $daysOverdue = max(1, (int) round((strtotime($today) - strtotime($dueYmd)) / 86400));
                    $dayWord = $daysOverdue === 1 ? '1 Day' : "{$daysOverdue} Days";
                    $title   = "EMI Overdue ({$dayWord})";
                    $message = "Overdue Alert: {$customerName}'s {$emiLabel}{$prodPart} was due on {$duePretty} ({$dayWord} overdue).";
                } elseif ($cfg['key'] === 'today') {
                    $title   = 'EMI Due Today';
                    $message = "Reminder: {$customerName}'s {$emiLabel}{$prodPart} is due today ({$duePretty}).";
                } else {
                    $title   = 'Upcoming EMI Tomorrow';
                    $message = "Reminder: {$customerName}'s {$emiLabel}{$prodPart} is due tomorrow ({$duePretty}).";
                }

                $alreadySentToday = $this->has_notification_on_date($storeId, 'emi', $emiId, $title, $today);
                if ($alreadySentToday) {
                    $stats['skipped_duplicate']++;
                    $this->writeNotificationLog('CRON_EMI_DUP', 'Skipped duplicate EMI notification for today', [
                        'store_id' => $storeId,
                        'emi_id'   => $emiId,
                        'schedule' => $cfg['key'],
                    ]);
                    if ($hasCol) {
                        $this->db->where('id', $emiId)->update('emi_logs', [$cfg['col'] => 1]);
                    }
                    continue;
                }

                $dispatch = $this->dispatch_scheduled_notification(
                    $storeId,
                    'emi',
                    $emiId,
                    $title,
                    $message,
                    [
                        'emi_id'     => $emiId,
                        'emi_number' => $emiNum,
                    ]
                );

                if (is_array($dispatch['push'])) {
                    $stats['push_sent'] += (int) ($dispatch['push']['sent_count'] ?? 0);
                    $stats['push_failed'] += (int) ($dispatch['push']['failed_count'] ?? 0);
                }

                if (!empty($dispatch['inserted'])) {
                    if ($hasCol) {
                        $this->db->where('id', $emiId)->update('emi_logs', [$cfg['col'] => 1]);
                    }
                    $stats[$cfg['key']]++;
                }
            }
        }

        $this->writeNotificationLog('CRON_EMI_END', 'Finished EMI notification cron', $stats);
        return $stats;
    }

    private function run_amc_notification_cron($onlyStoreId = 0, $force = false)
    {
        $onlyStoreId = (int) $onlyStoreId;
        $today       = date('Y-m-d');
        $tomorrow    = date('Y-m-d', strtotime('+1 day'));
        $stats       = ['today' => 0, 'tomorrow' => 0, 'overdue' => 0, 'skipped_duplicate' => 0, 'skipped_before_time' => 0, 'skipped_expired_plan' => 0, 'push_sent' => 0, 'push_failed' => 0];

        $this->writeNotificationLog('CRON_AMC_START', 'Running AMC notification cron', [
            'today'       => $today,
            'tomorrow'    => $tomorrow,
            'store_id'    => $onlyStoreId,
            'force'       => (bool) $force,
            'server_time' => date('H:i:s'),
        ]);

        $hasNotifyToday    = $this->tableHasColumnCached('amc_customer', 'notify_today');
        $hasNotifyTomorrow = $this->tableHasColumnCached('amc_customer', 'notify_tomorrow');

        $schedules = [
            [
                'key'     => 'today',
                'op'      => '=',
                'date'    => $today,
                'col'     => 'notify_today',
                'has_col' => $hasNotifyToday,
            ],
            [
                'key'     => 'tomorrow',
                'op'      => '=',
                'date'    => $tomorrow,
                'col'     => 'notify_tomorrow',
                'has_col' => $hasNotifyTomorrow,
            ],
            [
                'key'     => 'overdue',
                'op'      => '<',
                'date'    => $today,
                'col'     => null,
                'has_col' => false,
            ],
        ];

        foreach ($schedules as $cfg) {
            $this->db
                ->select('amc_customer.*, customers.name as customer_name, orders.product_name as order_product_name')
                ->from('amc_customer')
                ->join('customers', 'customers.id = amc_customer.customer_id', 'left')
                ->join('orders', 'orders.id = amc_customer.product_id', 'left')
                ->where('amc_customer.status', 1)
                ->where('amc_customer.end_date ' . $cfg['op'], $cfg['date'])
                ->where('amc_customer.store_id >', 0);

            if ($cfg['key'] === 'overdue') {
                $this->db->where('amc_customer.end_date >=', date('Y-m-d', strtotime('-30 days')));
            }

            if ($onlyStoreId > 0) {
                $this->db->where('amc_customer.store_id', $onlyStoreId);
            }

            if ($cfg['has_col']) {
                $this->db->group_start()
                    ->where('amc_customer.' . $cfg['col'], 0)
                    ->or_where('amc_customer.' . $cfg['col'] . ' IS NULL', null, false)
                    ->group_end();
            }

            $amcs = $this->db->get()->result();

            $this->writeNotificationLog('CRON_AMC_QUERY', 'Queried amc_customer schedule', [
                'schedule'   => $cfg['key'],
                'date'       => $cfg['date'],
                'has_col'    => $cfg['has_col'],
                'found_rows' => count($amcs),
            ]);

            foreach ($amcs as $amc) {
                $storeId = (int) ($amc->store_id ?? 0);
                $amcId   = (int) ($amc->id ?? 0);

                if ($this->isStorePlanExpired($storeId)) {
                    $stats['skipped_expired_plan']++;
                    continue;
                }

                $window = $this->isStoreNotificationWindowDue($storeId, $force, 'amc');
                if (empty($window['due'])) {
                    $stats['skipped_before_time']++;
                    continue;
                }

                $customerName = trim((string) ($amc->customer_name ?? ''));
                if ($customerName === '') {
                    $customerName = 'Customer';
                }
                $productName = trim((string) ($amc->product_name ?: ($amc->order_product_name ?? '')));
                $prodPart    = $productName !== '' ? " ({$productName})" : '';
                $endYmd      = (string) ($amc->end_date ?? $today);
                $endPretty   = date('d M Y', strtotime($endYmd));

                if ($cfg['key'] === 'overdue') {
                    $daysOverdue = max(1, (int) round((strtotime($today) - strtotime($endYmd)) / 86400));
                    $dayWord = $daysOverdue === 1 ? '1 Day' : "{$daysOverdue} Days";
                    $title   = "AMC Expired ({$dayWord} Ago)";
                    $message = "Overdue Alert: {$customerName}'s AMC #{$amcId}{$prodPart} expired on {$endPretty} ({$dayWord} ago). Please renew the contract.";
                } elseif ($cfg['key'] === 'today') {
                    $title   = 'AMC Expiring Today';
                    $message = "Reminder: {$customerName}'s AMC #{$amcId}{$prodPart} expires today ({$endPretty}).";
                } else {
                    $title   = 'AMC Expiring Tomorrow';
                    $message = "Reminder: {$customerName}'s AMC #{$amcId}{$prodPart} expires tomorrow ({$endPretty}).";
                }

                $alreadySentToday = $this->has_notification_on_date($storeId, 'amc', $amcId, $title, $today);
                if ($alreadySentToday) {
                    $stats['skipped_duplicate']++;
                    $this->writeNotificationLog('CRON_AMC_DUP', 'Skipped duplicate AMC notification for today', [
                        'store_id' => $storeId,
                        'amc_id'   => $amcId,
                        'schedule' => $cfg['key'],
                    ]);
                    if ($cfg['has_col']) {
                        $this->db->where('id', $amcId)->update('amc_customer', [$cfg['col'] => 1]);
                    }
                    continue;
                }

                $dispatch = $this->dispatch_scheduled_notification(
                    $storeId,
                    'amc',
                    $amcId,
                    $title,
                    $message,
                    ['amc_id' => $amcId]
                );

                if (is_array($dispatch['push'])) {
                    $stats['push_sent'] += (int) ($dispatch['push']['sent_count'] ?? 0);
                    $stats['push_failed'] += (int) ($dispatch['push']['failed_count'] ?? 0);
                }

                if (!empty($dispatch['inserted'])) {
                    if ($cfg['has_col']) {
                        $this->db->where('id', $amcId)->update('amc_customer', [$cfg['col'] => 1]);
                    }
                    $stats[$cfg['key']]++;
                }
            }
        }

        $this->writeNotificationLog('CRON_AMC_END', 'Finished AMC notification cron', $stats);
        return $stats;
    }

    /**
     * Dispatches up to 5 backend-scheduled plan notifications per day for a store,
     * spaced cleanly across slots (09:00, 11:30, 14:00, 16:30, 19:00 IST with >= 90 min gap).
     */
    private function dispatchBackendPlanDailySlots($storeId, $referenceId, array $messages, $today, $force, array $extraPushData = [])
    {
        $storeId     = (int) $storeId;
        $referenceId = (int) $referenceId;
        $slotTimes   = ['09:00', '11:30', '14:00', '16:30', '19:00'];
        $nowHm       = date('H:i');
        $nowTs       = time();
        $minGapSec   = 5400; // 90 minutes between slots on normal cron
        $sendAll     = ((string) $this->input->get('all') === '1');

        $result = [
            'sent'                => 0,
            'skipped_duplicate'   => 0,
            'skipped_before_time' => 0,
            'push_sent'           => 0,
            'push_failed'         => 0,
        ];

        if (!$force && $nowHm < $slotTimes[0]) {
            $result['skipped_before_time']++;
            return $result;
        }

        // Gather titles already sent today for this exact message set
        $phaseTitles = [];
        foreach ($messages as $m) {
            $phaseTitles[(string) ($m['title'] ?? '')] = true;
        }

        $todayRows = $this->db
            ->select('title, created_at')
            ->from('notifications')
            ->where('store_id', $storeId)
            ->where('type', 'plan')
            ->where('DATE(created_at)', (string) $today)
            ->order_by('id', 'ASC')
            ->get()
            ->result();

        $sentTitlesToday  = [];
        $lastSentPhaseTs  = 0;
        foreach ($todayRows as $row) {
            $t = (string) ($row->title ?? '');
            if (isset($phaseTitles[$t])) {
                $sentTitlesToday[$t] = true;
                $ts = !empty($row->created_at) ? strtotime((string) $row->created_at) : false;
                if ($ts !== false && $ts > $lastSentPhaseTs) {
                    $lastSentPhaseTs = $ts;
                }
            }
        }

        $sentInPhaseCount = count($sentTitlesToday);
        if ($sentInPhaseCount >= count($messages)) {
            $result['skipped_duplicate']++;
            return $result;
        }

        foreach ($messages as $idx => $slotMsg) {
            $title   = (string) ($slotMsg['title'] ?? '');
            $message = (string) ($slotMsg['message'] ?? '');
            if ($title === '' || isset($sentTitlesToday[$title])) {
                continue;
            }

            if (!$force) {
                $targetHm = $slotTimes[$idx] ?? '09:00';
                // Slot 0 fires immediately once past 09:00; subsequent slots wait for slot time AND >= 90 min gap
                if ($sentInPhaseCount > 0) {
                    if ($nowHm < $targetHm || ($lastSentPhaseTs > 0 && ($nowTs - $lastSentPhaseTs) < $minGapSec)) {
                        $result['skipped_before_time']++;
                        break;
                    }
                }
            }

            $slotRefId = $idx === 0 ? $referenceId : ($referenceId + (($idx + 1) * 1000000));
            $dispatch  = $this->dispatch_scheduled_notification(
                $storeId,
                'plan',
                $slotRefId,
                $title,
                $message,
                array_merge($extraPushData, ['slot' => $idx + 1])
            );

            if (is_array($dispatch['push'])) {
                $result['push_sent']   += (int) ($dispatch['push']['sent_count'] ?? 0);
                $result['push_failed'] += (int) ($dispatch['push']['failed_count'] ?? 0);
            }

            if (!empty($dispatch['inserted'])) {
                $result['sent']++;
                $sentTitlesToday[$title] = true;
                $sentInPhaseCount++;
                $lastSentPhaseTs = time();
                if (!($force && $sendAll)) {
                    // Emit 1 slot per cron tick so messages arrive cleanly spaced across the day
                    break;
                }
            }
        }

        return $result;
    }

    /**
     * When a store's subscription is expired, normal Service / EMI / AMC alerts remain paused,
     * and backend sends 5 tailored FilterBook reminder notifications per day.
     */
    private function run_expired_plan_limited_notifications($onlyStoreId = 0, $force = false)
    {
        $onlyStoreId = (int) $onlyStoreId;
        $today       = date('Y-m-d');
        $tomorrow    = date('Y-m-d', strtotime('+1 day'));
        $stats       = [
            'checked'             => 0,
            'plan_expired_sent'   => 0,
            'locked_teaser_sent'  => 0,
            'sent'                => 0,
            'skipped_before_time' => 0,
            'push_sent'           => 0,
            'push_failed'         => 0,
        ];

        $this->db
            ->select('id')
            ->from('users')
            ->where('role', 2)
            ->group_start()
                ->where('isActive', 1)
                ->or_where('isActive IS NULL', null, false)
            ->group_end();

        if ($onlyStoreId > 0) {
            $this->db->where('id', $onlyStoreId);
        }

        $stores = $this->db->get()->result();
        $stats['checked'] = count($stores);

        $this->load->model('Plan_model');

        foreach ($stores as $store) {
            $storeId = (int) ($store->id ?? 0);
            if ($storeId <= 0 || !$this->isStorePlanExpired($storeId)) {
                continue;
            }

            $planSummary = $this->Plan_model->get_plan_summary($storeId);
            $planName    = trim((string) ($planSummary['plan_name'] ?? 'Subscription Plan'));
            if ($planName === '') {
                $planName = 'Subscription Plan';
            }

            $svcCount = (int) $this->db
                ->from('service_log')
                ->join('orders', 'orders.id = service_log.order_id')
                ->where('orders.store_id', $storeId)
                ->where('service_log.status', 0)
                ->where('service_log.service_date <=', $tomorrow)
                ->count_all_results();

            $emiCount = (int) $this->db
                ->from('emi_logs')
                ->join('orders', 'orders.id = emi_logs.order_id')
                ->where('orders.store_id', $storeId)
                ->where('emi_logs.status', 0)
                ->where('emi_logs.emi_date <=', $tomorrow)
                ->count_all_results();

            $amcCount = (int) $this->db
                ->from('amc_customer')
                ->where('store_id', $storeId)
                ->where('status', 1)
                ->where('end_date <=', $tomorrow)
                ->count_all_results();

            $openComplaintCount = (int) $this->db
                ->from('complaint')
                ->where('store_id', $storeId)
                ->where('status', 1)
                ->count_all_results();

            $expiredMessages = [
                [
                    'title'   => 'Plan Expired — Renew to Unlock',
                    'message' => "Your FilterBook {$planName} has expired. Services, Orders, Customers, EMIs & AMCs are locked. Buy a plan to restore full access.",
                ],
                [
                    'title'   => 'Service Reminders Paused',
                    'message' => $svcCount > 0
                        ? "You have {$svcCount} pending/due Service " . ($svcCount === 1 ? 'job' : 'jobs') . ' waiting. Buy a FilterBook plan to view customer service schedules and alerts.'
                        : 'Daily Service job reminders are paused because your plan expired. Renew your plan to stay on top of customer services.',
                ],
                [
                    'title'   => 'EMI Payment Alerts Locked',
                    'message' => $emiCount > 0
                        ? "You have {$emiCount} pending/overdue EMI " . ($emiCount === 1 ? 'installment' : 'installments') . ' to track. Renew your plan to unlock EMI schedules and due alerts.'
                        : 'EMI due and overdue tracking is currently locked. Buy a FilterBook plan to resume EMI reminders and payment updates.',
                ],
                [
                    'title'   => 'AMC Contract Alerts Locked',
                    'message' => $amcCount > 0
                        ? "You have {$amcCount} AMC " . ($amcCount === 1 ? 'contract' : 'contracts') . ' nearing expiry or overdue. Renew your FilterBook plan to manage AMC renewals and retention.'
                        : 'AMC expiry tracking and renewal alerts are paused. Buy a plan to unlock your Annual Maintenance Contracts.',
                ],
                [
                    'title'   => 'All Store Data Safe — Renew Plan',
                    'message' => $openComplaintCount > 0
                        ? "You have {$openComplaintCount} open customer " . ($openComplaintCount === 1 ? 'complaint' : 'complaints') . ' and all records safely backed up. Renew your FilterBook plan to resume work.'
                        : 'Your customers, orders, bills, and service history are safely saved. Renew your FilterBook plan to unlock your complete store.',
                ],
            ];

            $slotRes = $this->dispatchBackendPlanDailySlots(
                $storeId,
                $storeId,
                $expiredMessages,
                $today,
                $force,
                ['action' => 'buy_plan']
            );

            $stats['sent']                += (int) $slotRes['sent'];
            $stats['plan_expired_sent']   += (int) $slotRes['sent'];
            $stats['skipped_before_time'] += (int) $slotRes['skipped_before_time'];
            $stats['push_sent']           += (int) $slotRes['push_sent'];
            $stats['push_failed']         += (int) $slotRes['push_failed'];
        }

        $this->writeNotificationLog('CRON_EXPIRED_PLAN_END', 'Finished expired plan 5-daily notification cron', $stats);
        return $stats;
    }

    private function run_plan_expiry_notification_cron($onlyStoreId = 0, $force = false)
    {
        $onlyStoreId = (int) $onlyStoreId;
        $today       = date('Y-m-d');
        $nowHm       = date('H:i');
        $nowTs       = time();
        $stats       = [
            'checked'             => 0,
            'sent'                => 0,
            'skipped_duplicate'   => 0,
            'skipped_before_time' => 0,
            'push_sent'           => 0,
            'push_failed'         => 0,
            'by_day'              => [],
        ];

        if (!$this->db->table_exists('user_subscriptions')) {
            $this->writeNotificationLog('CRON_PLAN_SKIP', 'user_subscriptions table does not exist', [], 'error');
            return $stats;
        }

        $this->writeNotificationLog('CRON_PLAN_START', 'Running backend plan expiry cron (7-4d: 1/day, 3-0d: 5/day)', [
            'today'       => $today,
            'store_id'    => $onlyStoreId,
            'force'       => (bool) $force,
            'server_time' => date('H:i:s'),
        ]);

        // Evaluate only the latest subscription row per active store owner
        $this->db
            ->select('us.*')
            ->from('user_subscriptions us')
            ->join('(SELECT user_id, MAX(id) AS max_id FROM user_subscriptions GROUP BY user_id) latest', 'latest.max_id = us.id', 'inner')
            ->join('users u', 'u.id = us.user_id', 'inner')
            ->where('u.role', 2)
            ->group_start()
                ->where('u.isActive', 1)
                ->or_where('u.isActive IS NULL', null, false)
            ->group_end()
            ->where_in('us.status', ['active', 'trial']);

        if ($onlyStoreId > 0) {
            $this->db->where('us.user_id', $onlyStoreId);
        }

        $subscriptions = $this->db->get()->result();

        $stats['checked'] = count($subscriptions);
        $this->writeNotificationLog('CRON_PLAN_QUERY', 'Queried latest active/trial subscriptions', [
            'found_rows' => $stats['checked'],
        ]);

        foreach ($subscriptions as $sub) {
            $userId = (int) ($sub->user_id ?? 0);
            $subId  = (int) ($sub->id ?? 0);
            if ($userId <= 0 || $subId <= 0) {
                continue;
            }

            $endAt = '';
            if (!empty($sub->end_at) && $sub->end_at !== '0000-00-00 00:00:00') {
                $endAt = (string) $sub->end_at;
            } elseif (!empty($sub->end_date) && $sub->end_date !== '0000-00-00') {
                $endAt = date('Y-m-d', strtotime((string) $sub->end_date)) . ' 23:59:59';
            }

            $endTs = $endAt !== '' ? strtotime($endAt) : false;
            if ($endTs === false || $endTs <= $nowTs) {
                continue;
            }

            $endYmd   = date('Y-m-d', $endTs);
            $daysLeft = (int) round((strtotime($endYmd) - strtotime($today)) / 86400);
            if ($daysLeft < 0 || $daysLeft > 7) {
                continue;
            }

            $planName    = trim((string) ($sub->plan_name ?? 'Plan'));
            $expiryLabel = date('d M Y, h:i A', $endTs);
            $pushMeta    = [
                'subscription_id' => $subId,
                'plan_code'       => (string) ($sub->plan_code ?? ''),
                'days_left'       => $daysLeft,
                'action'          => 'buy_plan',
            ];

            // Days 3 down to 0 -> 5 tailored notifications per day
            if ($daysLeft <= 3) {
                if ($daysLeft === 0) {
                    $dayTag    = '(Today)';
                    $dayPhrase = "today ({$expiryLabel})";
                    $leadTitle = 'Plan Expires Today';
                } elseif ($daysLeft === 1) {
                    $dayTag    = '(1 Day Left)';
                    $dayPhrase = "tomorrow ({$expiryLabel})";
                    $leadTitle = 'Plan Expiring in 1 Day';
                } else {
                    $dayTag    = "({$daysLeft} Days Left)";
                    $dayPhrase = "in {$daysLeft} days ({$expiryLabel})";
                    $leadTitle = "Plan Expiring in {$daysLeft} Days";
                }

                $urgentMessages = [
                    [
                        'title'   => $leadTitle,
                        'message' => "Urgent: Your FilterBook {$planName} expires {$dayPhrase}. Renew now so your customers, orders, and billing stay active.",
                    ],
                    [
                        'title'   => "Keep Service Alerts Active {$dayTag}",
                        'message' => "Your {$planName} ends {$dayPhrase}. Renew your FilterBook plan to keep daily customer Service due and overdue reminders running.",
                    ],
                    [
                        'title'   => "Protect EMI & AMC Tracking {$dayTag}",
                        'message' => "Don't let installment or AMC follow-ups pause! Your {$planName} expires {$dayPhrase}. Open Plans in FilterBook to renew.",
                    ],
                    [
                        'title'   => "Avoid Account Lock {$dayTag}",
                        'message' => "Reminder: Your FilterBook {$planName} expires {$dayPhrase}. After expiry, Services, Orders, Customers & Complaints will be locked.",
                    ],
                    [
                        'title'   => "Final Renewal Reminder {$dayTag}",
                        'message' => "Renew your {$planName} before it expires {$dayPhrase} for uninterrupted FilterBook store management.",
                    ],
                ];

                $slotRes = $this->dispatchBackendPlanDailySlots(
                    $userId,
                    $subId,
                    $urgentMessages,
                    $today,
                    $force,
                    $pushMeta
                );

                $stats['sent']                += (int) $slotRes['sent'];
                $stats['skipped_duplicate']   += (int) $slotRes['skipped_duplicate'];
                $stats['skipped_before_time'] += (int) $slotRes['skipped_before_time'];
                $stats['push_sent']           += (int) $slotRes['push_sent'];
                $stats['push_failed']         += (int) $slotRes['push_failed'];
                if ($slotRes['sent'] > 0) {
                    $dayKey = (string) $daysLeft;
                    $stats['by_day'][$dayKey] = ($stats['by_day'][$dayKey] ?? 0) + (int) $slotRes['sent'];
                }
                continue;
            }

            // Days 7 down to 4 -> 1 notification per day (backend time window >= 09:00 IST)
            if (!$force && $nowHm < '09:00') {
                $stats['skipped_before_time']++;
                continue;
            }

            $title   = "Plan Expiring in {$daysLeft} Days";
            $message = "Your FilterBook {$planName} will expire in {$daysLeft} days ({$expiryLabel}). Renew ahead to keep Service, EMI, AMC & Customer reminders active.";

            $alreadySent = $this->has_notification_on_date($userId, 'plan', $subId, $title, $today);
            if ($alreadySent) {
                $stats['skipped_duplicate']++;
                continue;
            }

            $dispatch = $this->dispatch_scheduled_notification(
                $userId,
                'plan',
                $subId,
                $title,
                $message,
                $pushMeta
            );

            if (is_array($dispatch['push'])) {
                $stats['push_sent']   += (int) ($dispatch['push']['sent_count'] ?? 0);
                $stats['push_failed'] += (int) ($dispatch['push']['failed_count'] ?? 0);
            }

            if (!empty($dispatch['inserted'])) {
                $stats['sent']++;
                $dayKey = (string) $daysLeft;
                $stats['by_day'][$dayKey] = ($stats['by_day'][$dayKey] ?? 0) + 1;
            }
        }

        $this->writeNotificationLog('CRON_PLAN_END', 'Finished backend plan expiry notification cron', $stats);
        return $stats;
    }

    public function get_profile()
    {
        header('Content-Type: application/json');

        /* -------------------------
       ONLY ALLOW GET
    ------------------------- */
        $methodError = $this->ensureMethod('GET');

        if ($methodError !== null) {
            return $methodError;
        }

        /* -------------------------
       JWT AUTHENTICATION
    ------------------------- */
        list($authUser, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $user_id = (int) $authUser->id;

        /* -------------------------
       GET USER
    ------------------------- */
        $user = $this->db
            ->where('id', $user_id)
            ->get('users')
            ->row();

        if (!$user) {

            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'User not found',
                    'data'    => null
                ]));
        }

        /* -------------------------
       BUILD USER PAYLOAD
    ------------------------- */

        $userPayload = $this->attachPlanSummaryToUserPayload($this->buildUserPayload($user), (int) $user->id);
        $userPayload['profile_image_raw'] = isset($user->profile_image) ? (string) $user->profile_image : '';
        $userPayload['profile_image_url'] = !empty($user->profile_image)
            ? base_url($user->profile_image)
            : base_url('assets/images/icons/user.png');
        $userPayload['is_active'] = isset($user->isActive) ? (int) $user->isActive : 0;

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'Profile fetched successfully',
                'data'    => $userPayload
            ]));
    }
    public function update_profile()
    {
        header('Content-Type: application/json');

        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        list($authUser, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();

        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $user_id = (int) $authUser->id;

        $user = $this->db
            ->get_where('users', ['id' => $user_id])
            ->row_array();

        if (!$user) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'User not found',
                    'data'    => null
                ]));
        }

        $requestData = $this->getRequestPayload();

        $name       = trim((string) ($requestData['name'] ?? ''));
        $store_name = trim((string) ($requestData['store_name'] ?? ''));
        $email      = trim((string) ($requestData['email'] ?? ''));
        $mobile     = $this->normalizeMobile($requestData['mobile'] ?? '');
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }
        $address   = array_key_exists('address', $requestData) ? trim((string) $requestData['address']) : (string) ($user['address'] ?? '');
        $instagram = array_key_exists('instagram', $requestData) ? trim((string) $requestData['instagram']) : (string) ($user['instagram'] ?? '');
        $facebook  = array_key_exists('facebook', $requestData) ? trim((string) $requestData['facebook']) : (string) ($user['facebook'] ?? '');
        $website   = array_key_exists('website', $requestData) ? trim((string) $requestData['website']) : (string) ($user['website'] ?? '');

        if ($name === '') {
            $name = $user['name'];
        }

        if ($store_name === '') {
            $store_name = $user['store_name'];
        }

        if ($email === '') {
            $email = $user['email'];
        }

        if ($mobile === '') {
            $mobile = $user['mobile'];
        }

        if (empty($name)) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Name is required',
                    'data'    => null
                ]));
        }

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Invalid email address',
                    'data'    => null
                ]));
        }

        if (!empty($mobile)) {
            $existing_mobile = $this->db
                ->where('mobile', $mobile)
                ->where('id !=', $user_id)
                ->get('users')
                ->row_array();

            if ($existing_mobile) {
                return $this->output
                    ->set_status_header(400)
                    ->set_output(json_encode([
                        'code'    => 400,
                        'status'  => false,
                        'message' => 'Mobile number already registered with another user',
                        'data'    => null
                    ]));
            }
        }

        if (!empty($email)) {
            $existing_email = $this->db
                ->where('email', $email)
                ->where('id !=', $user_id)
                ->get('users')
                ->row_array();

            if ($existing_email) {
                return $this->output
                    ->set_status_header(400)
                    ->set_output(json_encode([
                        'code'    => 400,
                        'status'  => false,
                        'message' => 'Email already registered with another user',
                        'data'    => null
                    ]));
            }
        }

        $profile_image = $user['profile_image'];

        if (!empty($_FILES['profile_image']['name'])) {
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];

            $file_name_original = $_FILES['profile_image']['name'];
            $file_size          = $_FILES['profile_image']['size'];
            $file_tmp           = $_FILES['profile_image']['tmp_name'];

            $extension = strtolower(pathinfo($file_name_original, PATHINFO_EXTENSION));

            if (!in_array($extension, $allowed_extensions, true)) {
                return $this->output
                    ->set_status_header(400)
                    ->set_output(json_encode([
                        'code'    => 400,
                        'status'  => false,
                        'message' => 'Only JPG, PNG, and WEBP images are allowed',
                        'data'    => null
                    ]));
            }

            if ($file_size > 2097152) {
                return $this->output
                    ->set_status_header(400)
                    ->set_output(json_encode([
                        'code'    => 400,
                        'status'  => false,
                        'message' => 'Image size must be less than 2 MB',
                        'data'    => null
                    ]));
            }

            $upload_path = FCPATH . 'uploads/profile_img/';

            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            $new_file_name = 'profile_' . time() . '_' . rand(1000, 9999) . '.' . $extension;
            $full_path = $upload_path . $new_file_name;

            if (!move_uploaded_file($file_tmp, $full_path)) {
                return $this->output
                    ->set_status_header(400)
                    ->set_output(json_encode([
                        'code'    => 400,
                        'status'  => false,
                        'message' => 'Failed to upload image',
                        'data'    => null
                    ]));
            }

            if (
                !empty($user['profile_image']) &&
                file_exists(FCPATH . $user['profile_image'])
            ) {
                @unlink(FCPATH . $user['profile_image']);
            }

            $profile_image = 'uploads/profile_img/' . $new_file_name;
        }

        $update_data = [
            'name'          => $name,
            'store_name'    => $store_name,
            'email'         => $email,
            'mobile'        => $mobile,
            'profile_image' => $profile_image,
            'address'       => $address,
            'instagram'     => $instagram,
            'facebook'      => $facebook,
            'website'       => $website,
        ];

        $this->db->where('id', $user_id);
        $this->db->update('users', $update_data);

        $updated_user = $this->db
            ->get_where('users', ['id' => $user_id])
            ->row_array();

        $profileImgUrl = !empty($updated_user['profile_image'])
            ? base_url($updated_user['profile_image'])
            : '';

        $response = [
            'id'                => (int) $updated_user['id'],
            'name'              => $updated_user['name'],
            'store_name'        => $updated_user['store_name'],
            'mobile'            => $updated_user['mobile'],
            'email'             => $updated_user['email'],
            'address'           => (string) ($updated_user['address'] ?? ''),
            'instagram'         => (string) ($updated_user['instagram'] ?? ''),
            'facebook'          => (string) ($updated_user['facebook'] ?? ''),
            'website'           => (string) ($updated_user['website'] ?? ''),
            'role'              => (int) $updated_user['role'],
            'isActive'          => (int) $updated_user['isActive'],
            'profile_image'     => $profileImgUrl,
            'profile_image_url' => $profileImgUrl,
        ];

        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'Profile updated successfully',
                'data'    => $response
            ]));
    }

    public function expire_plan_tokens()
    {
        header('Content-Type: application/json');

        /* -------------------------
       SECURITY KEY
    ------------------------- */

        $cron_key = $this->input->get('key');

        if ($cron_key !== 'filterbook_cron_2026_secure_key_987654') {

            return $this->output
                ->set_output(json_encode([
                    'code'   => 400,
                    'status' => false,
                    'message' => 'Unauthorized'
                ]));
        }

        /* -------------------------
       LOG FILE PATH
    ------------------------- */

        $log_path = APPPATH . 'logs/plan_expire_log.txt';

        /* -------------------------
       START LOG
    ------------------------- */

        $log_message = "\n\n==============================";
        $log_message .= "\nCRON RUN: " . date('Y-m-d H:i:s');

        /* -------------------------
       GET EXPIRED USERS
    ------------------------- */

        $expiredUsers = $this->db
            ->select('user_id')
            ->from('user_subscriptions')
            ->where('end_date <', date('Y-m-d'))
            ->group_start()
            ->where('status', 'active')
            ->or_where('status', 'trial')
            ->group_end()
            ->get()
            ->result();

        $updated = 0;

        $log_message .= "\nExpired Users Found: " . count($expiredUsers);

        foreach ($expiredUsers as $item) {

            $user_id = (int)$item->user_id;

            /* -------------------------
           UPDATE TOKEN VERSION
        ------------------------- */

            $this->db
                ->set('token_version', 'token_version + 1', false)
                ->where('id', $user_id)
                ->update('users');

            /* -------------------------
           UPDATE PLAN STATUS
        ------------------------- */

            $this->db
                ->where('user_id', $user_id)
                ->where('end_date <', date('Y-m-d'))
                ->update('user_subscriptions', [
                    'status' => 'expired'
                ]);

            $updated++;

            $log_message .= "\nUser Logged Out ID: " . $user_id;
        }

        $log_message .= "\nTotal Logged Out: " . $updated;
        $log_message .= "\nCRON END";
        $log_message .= "\n==============================";

        /* -------------------------
       SAVE LOG
    ------------------------- */

        file_put_contents($log_path, $log_message, FILE_APPEND);

        /* -------------------------
       RESPONSE
    ------------------------- */

        return $this->output
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'Expired plan tokens processed successfully',
                'data'    => [
                    'total_users_logged_out' => $updated,
                    'time' => date('Y-m-d H:i:s')
                ]
            ]));
    }
    public function forgot_password()
    {
        header('Content-Type: application/json');

        /* -------------------------
       ONLY ALLOW POST
    ------------------------- */
        $methodError = $this->ensureMethod('POST');

        if ($methodError !== null) {
            return $methodError;
        }

        /* -------------------------
       GET EMAIL
    ------------------------- */
        $input = $this->getRequestPayload();
        $email = trim((string) ($input['email'] ?? ''));

        /* -------------------------
       VALIDATION
    ------------------------- */
        if (empty($email)) {
            return $this->output
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Email is required',
                    'data'    => null
                ]));
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->output
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Invalid email address',
                    'data'    => null
                ]));
        }

        /* -------------------------
       CHECK USER
    ------------------------- */
        $user = $this->db
            ->get_where('users', ['email' => $email, 'role' => 2])
            ->row_array();

        if (!$user) {
            return $this->output
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'User not found',
                    'data'    => null
                ]));
        }

        /* -------------------------
       GENERATE TOKEN
    ------------------------- */
        $expire_time = time() + (2 * 60 * 60); // 2 hours

        $token_data = [
            'user_id' => $user['id'],
            'expire'  => $expire_time
        ];

        $token = base64_encode(json_encode($token_data));

        /* -------------------------
       RESET LINK
    ------------------------- */
        // In forgot_password() change this line:
        $reset_link = base_url('reset_password_page?token=' . urlencode($token));
        /* -------------------------
       EMAIL CONTENT
    ------------------------- */
        $subject = 'Reset Your Password - FilterBook';

        $message = '
    <div style="font-family:Arial,sans-serif;font-size:14px;color:#333;">

        <h2>Password Reset Request</h2>

        <p>Hello ' . $user['name'] . ',</p>

        <p>We received a request to reset your password.</p>

        <p>Click the button below to update your password:</p>

        <p style="margin:25px 0;">
            <a href="' . $reset_link . '"
               style="
                    background:#2563eb;
                    color:#fff;
                    padding:12px 20px;
                    text-decoration:none;
                    border-radius:6px;
                    display:inline-block;
               ">
                Update Password
            </a>
        </p>

        <p>This link will expire in <strong>2 hours</strong>.</p>

        <p>If you did not request this, please ignore this email.</p>

        <br>

        <p>
            Regards,<br>
            FilterBook Team
        </p>

    </div>';

        /* -------------------------
       SMTP CONFIG (ZOHO)
    ------------------------- */
        $this->load->library('email');

        $config = [
            'protocol'    => 'smtp',
            'smtp_host'   => 'smtp.zoho.in',
            'smtp_port'   => 587,
            'smtp_crypto' => 'tls',
            'smtp_user'   => 'contact@visiontechnolabs.com', // your zoho email
            'smtp_pass'   => 'VV7DRFxqJL9T',       // app password from zoho
            'mailtype'    => 'html',
            'charset'     => 'utf-8',
            'newline'     => "\r\n",
        ];

        $this->email->initialize($config);

        /* -------------------------
       SEND EMAIL
    ------------------------- */
        $this->email->from('contact@visiontechnolabs.com', 'FilterBook');
        $this->email->to($email);
        $this->email->subject($subject);
        $this->email->message($message);

        if (!$this->email->send()) {
            return $this->output
                ->set_output(json_encode([
                    'code'    => 500,
                    'status'  => false,
                    'message' => 'Failed to send reset email',
                    'data'    => null
                ]));
        }

        /* -------------------------
       SUCCESS RESPONSE
    ------------------------- */
        return $this->output
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'Forget password link sent to your email please check and update password',
                'data'    => [
                    'email' => $email
                ]
            ]));
    }
    public function delete_account()
    {
        header('Content-Type: application/json');

        /* -------------------------
       JWT AUTHENTICATION
    ------------------------- */
        header('Content-Type: application/json');
        $methodError = $this->ensureMethod('DELETE');

        if ($methodError !== null) {
            return $methodError;
        }
        // ✅ AUTH
        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $user_id = (int) $user->id;

        /* -------------------------
       CHECK USER EXISTS
    ------------------------- */
        $user = $this->db->get_where('users', ['id' => $user_id])->row();

        if (!$user) {
            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'User not found',
                    'data'    => null
                ]));
        }


        /* -------------------------
       DELETE USER (HARD DELETE)
    ------------------------- */
        $this->db->trans_begin();

        $orderRows = $this->db->select('id')->where('store_id', $user_id)->get('orders')->result();
        if (!empty($orderRows)) {
            $orderIds = array_map(function ($row) {
                return (int) $row->id;
            }, $orderRows);
            $this->db->where_in('order_id', $orderIds)->delete('emi_logs');
            $this->db->where_in('order_id', $orderIds)->delete('service_log');
        }

        $this->db->where('store_id', $user_id)->delete('orders');
        $this->db->where('store_id', $user_id)->delete('customers');
        $this->db->where('store_id', $user_id)->delete('amc_logs');
        $this->db->where('store_id', $user_id)->delete('amc_customer');
        $this->db->where('store_id', $user_id)->delete('complaint');
        $this->db->where('store_id', $user_id)->delete('notifications');
        $this->db->where('store_id', $user_id)->delete('user_devices');
        $this->db->where('user_id', $user_id)->delete('products');
        $this->db->where('user_id', $user_id)->delete('categories');
        $this->db->where('admin_id', $user_id)->delete('catalog');
        $this->db->where('user_id', $user_id)->delete('user_subscriptions'); 
        $this->db->where('id', $user_id)->delete('users');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            return $this->output
                ->set_status_header(400)
                ->set_output(json_encode([
                    'code'    => 400,
                    'status'  => false,
                    'message' => 'Failed to delete account',
                    'data'    => null
                ]));
        }

        $this->db->trans_commit();

        /* -------------------------
       RESPONSE
    ------------------------- */
        return $this->output
            ->set_status_header(200)
            ->set_output(json_encode([
                'code'    => 200,
                'status'  => true,
                'message' => 'Account deleted successfully',
                'data'    => null
            ]));
    }
    public function terms_condition()
    {
        // CORS + JSON headers
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json");

        $data = [
            "app_name" => "FilterBook",
            "last_updated" => "07 March 2026",

            "content" => '
        <div class="legal-card">
            <div class="legal-meta">
                <i class="bi bi-calendar3"></i> Last updated: 07 March 2026
            </div>

            <section class="legal-section">
                <h2>1. Acceptance of Terms</h2>
                <p>By accessing or using FilterBook, you agree to these terms and conditions. If you do not agree, please do not use the website or software.</p>
            </section>

            <section class="legal-section">
                <h2>2. Service Usage</h2>
                <p>FilterBook is intended for lawful business use. You agree not to misuse the platform, interfere with operations, attempt unauthorized access, or upload harmful content.</p>
            </section>

            <section class="legal-section">
                <h2>3. Account Responsibility</h2>
                <p>You are responsible for maintaining the confidentiality of your login credentials and for all activity performed through your account.</p>
            </section>

            <section class="legal-section">
                <h2>4. Subscription and Billing</h2>
                <p>Paid features may require an active subscription. Pricing, duration, and plan availability may be updated by the company. Access to premium features may end when a subscription expires or is cancelled.</p>
            </section>

            <section class="legal-section">
                <h2>5. Intellectual Property</h2>
                <p>All software, branding, design, and content related to FilterBook remain the property of the company unless otherwise stated. Users may not copy, resell, or redistribute the platform without permission.</p>
            </section>

            <section class="legal-section">
                <h2>6. Limitation of Liability</h2>
                <p>FilterBook is provided on an as-available basis. To the maximum extent allowed by law, we are not liable for indirect, incidental, or consequential losses arising from the use of the platform.</p>
            </section>

            <section class="legal-section">
                <h2>7. Changes to Terms</h2>
                <p>We may revise these terms from time to time. Continued use of the platform after updates means you accept the revised terms.</p>
            </section>
        </div>
        ',

            "contact" => [
                "email" => "visiontechnolabs@gmail.com",
                "phone" => "+91 8160348894",
                "website" => "https://visiontechnolabs.com"
            ]
        ];

        echo json_encode([
            "code" => 200,
            "status" => true,
            "data" => $data
        ]);
    }


    public function privacy_policy()
    {
        // CORS + JSON headers
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json");

        $data = [
            "app_name" => "FilterBook",
            "last_updated" => "07 March 2026",

            "content" => '
        <div class="legal-card">
            <div class="legal-meta">
                <i class="bi bi-calendar3"></i> Last updated: 07 March 2026
            </div>

            <section class="legal-section">
                <h2>1. Information We Collect</h2>
                <p>We may collect contact details such as your name, mobile number, email address, business name, billing information, and the data you enter into the FilterBook platform, including customers, products, services, complaints, AMC contracts, and payment records.</p>
            </section>

            <section class="legal-section">
                <h2>2. How We Use Your Information</h2>
                <p>We use the information to provide our CRM services, improve product experience, support user accounts, process subscriptions, send service updates, and maintain platform security.</p>
            </section>

            <section class="legal-section">
                <h2>3. Data Sharing</h2>
                <p>We do not sell your personal information. Data may be shared only with trusted service providers who support hosting, messaging, payment processing, or technical operations, and only where required to operate the service.</p>
            </section>

            <section class="legal-section">
                <h2>4. Data Security</h2>
                <p>We take reasonable administrative and technical measures to protect your information from unauthorized access, misuse, or disclosure. However, no online system can guarantee absolute security.</p>
            </section>

            <section class="legal-section">
                <h2>5. Your Rights</h2>
                <p>You may request access, correction, or deletion of your account information, subject to operational and legal requirements. For account-related requests, contact us through the details provided on the website.</p>
            </section>

            <section class="legal-section">
                <h2>6. Policy Updates</h2>
                <p>We may update this Privacy Policy from time to time. Updated versions will be posted on this page with the revised effective date.</p>
            </section>
        </div>
        ',

            "contact" => [
                "email" => "visiontechnolabs@gmail.com",
                "phone" => "+91 9876543210",
                "website" => "https://visiontechnolabs.com"
            ]
        ];

        echo json_encode([
            "code" => 200,
            "status" => true,
            "data" => $data
        ]);
    }

    public function refund_policy()
    {
        // CORS + JSON headers
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json");

        $data = [
            "app_name" => "FilterBook",
            "last_updated" => "07 March 2026",

            "content" => '
        <div class="legal-card">
            <div class="legal-meta">
                <i class="bi bi-calendar3"></i> Last updated: 07 March 2026
            </div>

            <section class="legal-section">
                <h2>1. Subscription Payments</h2>
                <p>Subscription payments made for FilterBook plans are generally non-refundable once the plan has been activated, unless a refund is required by applicable law or approved by the company in a special case.</p>
            </section>

            <section class="legal-section">
                <h2>2. Trial Access</h2>
                <p>Where a free trial is offered, users are encouraged to evaluate the service during the trial period before purchasing a paid plan.</p>
            </section>

            <section class="legal-section">
                <h2>3. Duplicate or Incorrect Charges</h2>
                <p>If you believe you were charged incorrectly or more than once for the same plan, you should contact support with payment details so the issue can be reviewed promptly.</p>
            </section>

            <section class="legal-section">
                <h2>4. Cancellation</h2>
                <p>Cancelling a plan will normally stop future renewals or future purchases, but it does not automatically create a refund for the current billing period.</p>
            </section>

            <section class="legal-section">
                <h2>5. Refund Processing</h2>
                <p>If a refund is approved, it will be processed through the original payment method within a reasonable business period, subject to banking or payment gateway timelines.</p>
            </section>

            <section class="legal-section">
                <h2>6. Contact for Refund Requests</h2>
                <p>To request a billing review, please contact the FilterBook support or sales team with your business name, registered mobile number, payment reference, and the reason for the request.</p>
            </section>
        </div>
        ',

            "contact" => [
                "email" => "visiontechnolabs@gmail.com",
                "phone" => "+91 9876543210",
                "website" => "https://visiontechnolabs.com"
            ]
        ];

        echo json_encode([
            "code" => 200,
            "status" => true,
            "data" => $data
        ]);
    }

    private function mapDashboardUpcomingServices($items)
    {
        return array_map(function ($item) {
            return [
                'id' => (int) $item->id,
                'customer_id' => isset($item->customer_id) ? (int) $item->customer_id : 0,
                'order_id' => isset($item->order_id) ? (int) $item->order_id : 0,
                'customer_name' => (string) ($item->customer_name ?? ''),
                'customer_mobile' => (string) ($item->customer_mobile ?? ''),
                'product_name' => (string) ($item->product_name ?? ''),
                'price' => isset($item->price) ? (float) $item->price : 0,
                'service_date' => (string) ($item->service_date ?? ''),
                'status' => isset($item->status) ? (int) $item->status : 0,
            ];
        }, $items);
    }

    private function mapDashboardUpcomingAmc($items)
    {
        return array_map(function ($item) {
            return [
                'id' => (int) $item->id,
                'customer_id' => isset($item->customer_id) ? (int) $item->customer_id : 0,
                'product_id' => isset($item->product_id) ? (int) $item->product_id : 0,
                'customer_name' => (string) ($item->customer_name ?? ''),
                'customer_mobile' => (string) ($item->customer_mobile ?? ''),
                'product_name' => (string) ($item->product_name ?? ''),
                'start_date' => (string) ($item->start_date ?? ''),
                'end_date' => (string) ($item->end_date ?? ''),
                'amount' => isset($item->amc_amount) ? (float) $item->amc_amount : (isset($item->amount) ? (float) $item->amount : 0),
            ];
        }, $items);
    }

    private function mapDashboardComplaints($items)
    {
        return array_map(function ($item) {
            return [
                'id' => (int) $item->id,
                'name' => (string) ($item->name ?? ''),
                'mobile' => (string) ($item->mobile ?? ''),
                'product_name' => (string) ($item->product_name ?? ''),
                'serial_number' => (string) ($item->serial_number ?? ''),
                'issue' => (string) ($item->issue ?? ''),
                'complain_details' => (string) ($item->complain_details ?? ''),
                'status' => isset($item->status) ? (int) $item->status : 0,
                'status_label' => $this->getComplaintStatusLabel($item->status ?? 0),
                'created_at' => (string) ($item->created_at ?? ''),
            ];
        }, $items);
    }

    public function dashboard()
    {
        $methodError = $this->ensureMethod('GET');
        if ($methodError !== null) {
            return $methodError;
        }

        list($user, $payload, $errorResponse) = $this->getAuthenticatedUserFromToken();
        if ($errorResponse !== null) {
            return $errorResponse;
        }

        $this->load->model('Dashboard_model', 'dashboard_model');
        $this->load->model('general_model');

        $storeId = (int) $user->id;
        $startDate = date('Y-m-01');
        $endDate   = date('Y-m-t');
        $todayDate = date('Y-m-d');

        $upcomingServices  = $this->dashboard_model->get_upcoming_services($storeId);
        $upcomingAmcExpiry = $this->dashboard_model->get_upcoming_amc_expiry($storeId);
        $latestComplaints  = $this->dashboard_model->get_latest_complaints($storeId, 3);

        $customers = (int) $this->general_model->getCount('customers', ['store_id' => $storeId]);
        $thisMonthCustomers = (int) $this->general_model->getCount(
            'customers',
            ['store_id' => $storeId],
            null,
            'created_at',
            ['start' => $startDate, 'end' => $endDate]
        );

        $totalAmc = (int) $this->general_model->getCount('amc_customer', ['store_id' => $storeId]);
        $thisMonthAmc = (int) $this->general_model->getCount(
            'amc_customer',
            ['store_id' => $storeId],
            null,
            'created_at',
            ['start' => $startDate, 'end' => $endDate]
        );

        $orders = (int) $this->general_model->getCount('orders', ['store_id' => $storeId]);
        $thisMonthOrders = (int) $this->general_model->getCount(
            'orders',
            ['store_id' => $storeId],
            null,
            'created_at',
            ['start' => $startDate, 'end' => $endDate]
        );

        $complaints = (int) $this->general_model->getCount('complaint', ['store_id' => $storeId, 'status' => 1]);
        $thisMonthComplaints = (int) $this->general_model->getCount(
            'complaint',
            ['store_id' => $storeId, 'status' => 1],
            null,
            'created_at',
            ['start' => $startDate, 'end' => $endDate]
        );

        $serviceCounts = $this->general_model->getServiceStatusCountsThisMonth($storeId);

        $todayQuery = $this->db->query("
            SELECT 
                COUNT(sl.id) AS total_jobs,
                SUM(CASE WHEN sl.status != 0 THEN 1 ELSE 0 END) AS done_jobs
            FROM orders o 
            JOIN service_log sl ON o.id = sl.order_id 
            WHERE o.store_id = ? AND sl.service_date = ?
        ", [$storeId, $todayDate]);
        $todayRow = $todayQuery ? $todayQuery->row() : null;
        $todayServices = (int) ($todayRow->total_jobs ?? 0);
        $todayDoneServices = (int) ($todayRow->done_jobs ?? 0);

        $this->run_store_due_notifications_throttled($storeId);

        $unreadNotifications = (int) $this->db
            ->where('store_id', $storeId)
            ->where('is_read', 0)
            ->count_all_results('notifications');

        $complaintStats = $this->db
            ->select('
                COUNT(*) AS total_complaints,
                SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS open_complaints,
                SUM(CASE WHEN status IN (0, 2) THEN 1 ELSE 0 END) AS resolved_complaints,
                SUM(CASE WHEN status = 3 THEN 1 ELSE 0 END) AS rejected_complaints
            ', false)
            ->from('complaint')
            ->where('store_id', $storeId)
            ->get()
            ->row();

        $amcStats = $this->db
            ->select("
                COUNT(*) AS total_amc,
                SUM(CASE WHEN status = 1 AND end_date >= '$todayDate' THEN 1 ELSE 0 END) AS active_amc,
                SUM(CASE WHEN status = 0 OR end_date < '$todayDate' THEN 1 ELSE 0 END) AS expired_amc
            ", false)
            ->from('amc_customer')
            ->where('store_id', $storeId)
            ->get()
            ->row();

        $totalAmcCount = (int) ($amcStats->total_amc ?? 0);
        $activeAmcCount = (int) ($amcStats->active_amc ?? 0);
        $expiredAmcCount = (int) ($amcStats->expired_amc ?? 0);
        $amcActiveRate = $totalAmcCount > 0 ? (int) round(($activeAmcCount / $totalAmcCount) * 100) : 0;

        $currentYear = date('Y');
        $salesSummary = $this->dashboard_model->get_sales_summary($storeId);
        $monthlySalesSummary = $this->dashboard_model->get_sales_summary($storeId, $startDate, $endDate);
        $inventorySummary = $this->dashboard_model->get_inventory_summary($storeId);
        $monthlyMetrics = $this->dashboard_model->get_monthly_sales_metrics($storeId, $currentYear);

        $monthlyChart = [];
        for ($month = 1; $month <= 12; $month++) {
            $yearMonth = $currentYear . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);
            $monthlyChart[] = [
                'month' => date('M', strtotime($yearMonth . '-01')),
                'year_month' => $yearMonth,
                'orders' => (int) ($monthlyMetrics[$yearMonth]['orders'] ?? 0),
                'revenue' => (float) ($monthlyMetrics[$yearMonth]['sales'] ?? 0),
                'profit' => (float) ($monthlyMetrics[$yearMonth]['profit'] ?? 0),
            ];
        }

        $planSummary = $this->getPlanStatusPayload($storeId);

        return $this->respond([
            'code' => 200,
            'status' => true,
            'message' => 'Dashboard data fetched successfully.',
            'plan_expired' => !empty($planSummary['is_expired']),
            'plan_status' => $planSummary,
            'data' => [
                'user' => [
                    'id' => (int) $user->id,
                    'name' => (string) $user->name,
                    'store_name' => (string) ($user->store_name ?? ''),
                    'email' => (string) ($user->email ?? ''),
                    'mobile' => (string) ($user->mobile ?? ''),
                ],
                'period' => [
                    'month_name' => date('F Y'),
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
                'summary' => [
                    'orders' => $orders,
                    'customers' => $customers,
                    'complaints' => $complaints,
                    'total_complaints' => (int) ($complaintStats->total_complaints ?? 0),
                    'resolved_complaints' => (int) ($complaintStats->resolved_complaints ?? 0),
                    'rejected_complaints' => (int) ($complaintStats->rejected_complaints ?? 0),
                    'amc' => $totalAmc,
                    'active_amc' => $activeAmcCount,
                    'expired_amc' => $expiredAmcCount,
                    'amc_renewals_due' => count($upcomingAmcExpiry),
                    'amc_active_rate' => $amcActiveRate,
                    'this_month_orders' => $thisMonthOrders,
                    'this_month_customers' => $thisMonthCustomers,
                    'this_month_complaints' => $thisMonthComplaints,
                    'this_month_amc' => $thisMonthAmc,
                    'today_services' => $todayServices,
                    'today_done_services' => $todayDoneServices,
                    'this_month_services' => (int) $this->general_model->getServiceCountThisMonth($storeId),
                    'this_month_pending_services' => (int) $serviceCounts['pending_services'],
                    'this_month_fulfilled_services' => (int) $serviceCounts['fulfilled_services'],
                    'unread_notifications' => $unreadNotifications,
                    'total_sales' => (float) ($salesSummary['total_sales'] ?? 0),
                    'this_month_sales' => (float) ($monthlySalesSummary['total_sales'] ?? 0),
                    'total_profit' => (float) ($salesSummary['total_profit'] ?? 0),
                    'this_month_profit' => (float) ($monthlySalesSummary['total_profit'] ?? 0),
                    'active_products' => (int) ($inventorySummary['total_products'] ?? 0),
                    'low_stock_items' => (int) ($inventorySummary['low_stock_items'] ?? 0),
                ],
                'monthly_chart' => $monthlyChart,
                'upcoming' => [
                    'services' => $this->mapDashboardUpcomingServices($upcomingServices),
                    'amc_expiry' => $this->mapDashboardUpcomingAmc($upcomingAmcExpiry),
                ],
                'latest_complaints' => $this->mapDashboardComplaints($latestComplaints),
            ],
        ]);
    }
}
