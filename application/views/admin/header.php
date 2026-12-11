<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();
$adminSession = $CI->session->userdata('admin');

$adminId = 0;
if (is_array($adminSession) && !empty($adminSession['id'])) {
    $adminId = (int) $adminSession['id'];
} elseif (is_object($adminSession) && !empty($adminSession->id)) {
    $adminId = (int) $adminSession->id;
}

if (!isset($user_data) || !is_object($user_data)) {
    $user_data = null;
    if ($adminId > 0) {
        $user_data = $CI->db->get_where('users', ['id' => $adminId])->row();
    }
}

if (!isset($profile) || !is_object($profile)) {
    $profile = $user_data;
}

$defaultAvatar = base_url('assets/images/avatars/default-avatar.svg');
$headerProfileImage = $defaultAvatar;
if (!empty($user_data->profile_image) && strpos($user_data->profile_image, 'user.png') === false) {
    $headerProfilePath = FCPATH . ltrim($user_data->profile_image, '/\\');
    if (file_exists($headerProfilePath)) {
        $headerProfileImage = base_url($user_data->profile_image) . '?v=' . filemtime($headerProfilePath);
    } else {
        $headerProfileImage = base_url($user_data->profile_image);
    }
}

$currentController = strtolower((string) $CI->router->fetch_class());
$currentMethod     = strtolower((string) $CI->router->fetch_method());

$isDashboardMenu = $currentController === 'dashboard';
$isCustomerMenu  = $currentController === 'orders' && in_array($currentMethod, ['index', 'customer', 'edit_customer'], true);
$isOrderMenu     = $currentController === 'orders' && in_array($currentMethod, ['order_list', 'new_order', 'add_order', 'save_order', 'edit', 'view', 'update_order', 'update_order_emi'], true);
$isEmiMenu       = $currentController === 'emi';
$isServiceMenu   = $currentController === 'service';
$isAmcMenu       = $currentController === 'amc';
$isComplaintMenu = $currentController === 'complaint';
$isProductMenu   = $currentController === 'product';
$isCategoryMenu  = $currentController === 'category';
$isStockMenu     = $currentController === 'stock';
$isCatalogMenu   = $currentController === 'catalog';
$isProfileMenu   = $currentController === 'profile' || $currentMethod === 'change_password';
$isPlanMenu      = $currentController === 'plan';

$headerPlanSummary   = null;
$isHeaderPlanExpired = false;
$isHeaderTrial       = false;
$headerDaysLeft      = 0;
if ($adminId > 0) {
    try {
        $CI->load->model('Plan_model');
        $headerPlanSummary   = $CI->Plan_model->get_plan_summary($adminId);
        $isHeaderPlanExpired = !empty($headerPlanSummary['is_expired']);
        $isHeaderTrial       = !empty($headerPlanSummary['is_trial']) && !$isHeaderPlanExpired;
        $headerDaysLeft      = (int) ($headerPlanSummary['days_left'] ?? 0);
    } catch (Throwable $e) {
    }
}
$lockAttr = $isHeaderPlanExpired ? ' data-plan-locked="1" title="Plan expired — buy a plan to unlock"' : '';

// Breadcrumb title
$crumbTitle = 'Dashboard';
if ($isPlanMenu) $crumbTitle = 'Subscription Plans';
elseif ($isCustomerMenu) $crumbTitle = 'Customers';
elseif ($isOrderMenu) $crumbTitle = 'Orders';
elseif ($isEmiMenu) $crumbTitle = 'EMI Schedule';
elseif ($isServiceMenu) $crumbTitle = 'Service Schedule';
elseif ($isAmcMenu) $crumbTitle = 'AMC Contracts';
elseif ($isComplaintMenu) $crumbTitle = 'Complaints';
elseif ($isProductMenu) $crumbTitle = 'Products';
elseif ($isCategoryMenu) $crumbTitle = 'Categories';
elseif ($isStockMenu) $crumbTitle = 'Inventory';
elseif ($isCatalogMenu) $crumbTitle = 'Digital Catalog';
elseif ($isProfileMenu) $crumbTitle = 'Profile & Settings';

// Dynamic badge counts
$openComplaintsCount = 0;
$activeAmcCount = 0;
$pendingServicesCount = 0;
$pendingEmiMonthCount = 0;
$todayJobsAll = 0;
$todayJobsDone = 0;
$jobsPercent = 100;

if ($adminId > 0) {
    try {
        $openComplaintsCount = (int) $CI->db->where('store_id', $adminId)->where('status', 1)->count_all_results('complaint');
        $activeAmcCount = (int) $CI->db->where('store_id', $adminId)->count_all_results('amc_customer');

        $currentMonthNum = (int) date('n');

        // Safe query for pending services of CURRENT MONTH (matching active table view)
        $pendingQuery = $CI->db->query("
            SELECT COUNT(sl.id) AS cnt 
            FROM orders o 
            JOIN service_log sl ON o.id = sl.order_id 
            WHERE o.store_id = ? AND sl.status = 0 AND MONTH(sl.service_date) = ?
        ", [$adminId, $currentMonthNum]);
        if ($pendingQuery && $row = $pendingQuery->row()) {
            $pendingServicesCount = (int) ($row->cnt ?? 0);
        }

        // Safe query for pending EMIs of CURRENT MONTH
        $pendingEmiQuery = $CI->db->query("
            SELECT COUNT(el.id) AS cnt 
            FROM orders o 
            JOIN emi_logs el ON o.id = el.order_id 
            WHERE o.store_id = ? AND el.status = 0 AND MONTH(el.emi_date) = ?
        ", [$adminId, $currentMonthNum]);
        if ($pendingEmiQuery && $eRow = $pendingEmiQuery->row()) {
            $pendingEmiMonthCount = (int) ($eRow->cnt ?? 0);
        }

        // Safe query for today's jobs
        $todayDate = date('Y-m-d');
        $todayQuery = $CI->db->query("
            SELECT 
                COUNT(sl.id) AS total_jobs,
                SUM(CASE WHEN sl.status != 0 THEN 1 ELSE 0 END) AS done_jobs
            FROM orders o 
            JOIN service_log sl ON o.id = sl.order_id 
            WHERE o.store_id = ? AND sl.service_date = ?
        ", [$adminId, $todayDate]);
        if ($todayQuery && $tRow = $todayQuery->row()) {
            $todayJobsAll = (int) ($tRow->total_jobs ?? 0);
            $todayJobsDone = (int) ($tRow->done_jobs ?? 0);
            $jobsPercent = $todayJobsAll > 0 ? (int) round(($todayJobsDone / $todayJobsAll) * 100) : 100;
        }
    } catch (Throwable $e) {
    }
}

$userName = !empty($user_data->name) ? $user_data->name : 'Admin';
$storeName = !empty($user_data->store_name) ? $user_data->store_name : 'Filter Book';
$userInitials = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $userName) ?: 'AD', 0, 2));
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($storeName) ?> · <?= htmlspecialchars($crumbTitle) ?></title>

    <script>
        document.documentElement.classList.add('js');
        try {
            var t = localStorage.getItem('fb-theme') || localStorage.getItem('adm_theme');
            if (t) {
                document.documentElement.dataset.theme = t;
                document.documentElement.setAttribute('data-theme', t);
            }
        } catch (e) {}
    </script>

    <link rel="icon" href="<?= base_url('assets/images/app icon.png') ?>" type="image/png">

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">

    <!-- Bootstrap Icons 1.11.3 (Local file + CDN fallback) -->
    <link href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Font Awesome & BoxIcons (for all view icon compatibility) -->
    <link href="<?= base_url('assets/css/icons.css') ?>" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous">

    <!-- Select2 & Simplebar -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <!-- Filter Book Unified Theme CSS -->
    <link href="<?= base_url('assets/css/filterbook-theme.css') ?>?v=<?= time() ?>" rel="stylesheet">
    <style>
        .menu a[data-plan-locked="1"],
        .user-dropdown-pane a[data-plan-locked="1"],
        .fb-bot-nav-item[data-plan-locked="1"] {
            opacity: 0.62;
        }
        .fb-lock-ico {
            font-size: 11px;
            opacity: 0.85;
            flex-shrink: 0;
        }
        .fb-plan-pill {
            margin-left: auto;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.2px;
            line-height: 1.4;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .fb-plan-pill.expired { background: #fef3c7; color: #92400e; }
        .fb-plan-pill.trial   { background: #e0f2fe; color: #0369a1; }
        .fb-plan-pill.active  { background: #dcfce7; color: #166534; }
        [aria-current="page"] .fb-plan-pill {
            background: rgba(255, 255, 255, .24);
            color: #fff;
        }
    </style>
</head>

<body>
    <a class="skip" href="#main">Skip to content</a>
    <div class="app">
        <!-- Backdrop overlay for mobile drawer -->
        <div class="ov" id="ov"></div>

        <!-- ========== Sidebar ========== -->
        <aside class="side" id="side" aria-label="Primary">
            <a href="<?= site_url('admin/dashboard') ?>" class="brand">
                <svg viewBox="0 0 64 76" aria-hidden="true">
                    <defs>
                        <linearGradient id="fbDropLg" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#00b4f9" />
                            <stop offset="1" stop-color="#1a7fe0" />
                        </linearGradient>
                    </defs>
                    <path d="M32 2C26 14 4 30 4 48a28 28 0 0 0 56 0C60 30 38 14 32 2Z" fill="url(#fbDropLg)" />
                    <g fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M32 40c-5-4-13-4-20-2v18c7-2 15-2 20 2 5-4 13-4 20-2V38c-7-2-15-2-20 2Z" />
                        <path d="M32 40v18" />
                        <path d="M14 62c6 0 12 1 18 5 6-4 12-5 18-5" />
                    </g>
                </svg>
                <span class="wm">Filter Book</span>
                <button class="sx" id="close" type="button" aria-label="Close menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </a>

            <nav class="menu" aria-label="Main navigation">
                <div class="lbl">MAIN</div>
                <a href="<?= site_url('admin/dashboard') ?>" <?= $isDashboardMenu ? 'aria-current="page"' : '' ?>>
                    <i class="bi bi-grid-1x2"></i>Dashboard
                </a>
                <a href="<?= site_url('admin/orders') ?>" <?= $isCustomerMenu ? 'aria-current="page"' : '' ?><?= $lockAttr ?>>
                    <i class="bi bi-people"></i>Customers
                    <?php if ($isHeaderPlanExpired): ?><i class="bi bi-lock-fill ms-auto fb-lock-ico"></i><?php endif; ?>
                </a>
                <a href="<?= site_url('admin/orders/order_list') ?>" <?= $isOrderMenu ? 'aria-current="page"' : '' ?><?= $lockAttr ?>>
                    <i class="bi bi-bag-check"></i>Orders
                    <?php if ($isHeaderPlanExpired): ?><i class="bi bi-lock-fill ms-auto fb-lock-ico"></i><?php endif; ?>
                </a>
                <a href="<?= site_url('admin/complaint') ?>" <?= $isComplaintMenu ? 'aria-current="page"' : '' ?><?= $lockAttr ?>>
                    <i class="bi bi-headset"></i>Complaints
                    <?php if ($isHeaderPlanExpired): ?>
                        <i class="bi bi-lock-fill ms-auto fb-lock-ico"></i>
                    <?php elseif ($openComplaintsCount > 0): ?>
                        <span class="bd r"><?= $openComplaintsCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= site_url('admin/amc') ?>" <?= $isAmcMenu ? 'aria-current="page"' : '' ?><?= $lockAttr ?>>
                    <i class="bi bi-shield-check"></i>AMC Contracts
                    <?php if ($isHeaderPlanExpired): ?>
                        <i class="bi bi-lock-fill ms-auto fb-lock-ico"></i>
                    <?php elseif ($activeAmcCount > 0): ?>
                        <span class="bd"><?= $activeAmcCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= site_url('admin/emi') ?>" <?= $isEmiMenu ? 'aria-current="page"' : '' ?><?= $lockAttr ?>>
                    <i class="bi bi-credit-card"></i>EMI Schedule
                    <?php if ($isHeaderPlanExpired): ?>
                        <i class="bi bi-lock-fill ms-auto fb-lock-ico"></i>
                    <?php elseif ($pendingEmiMonthCount > 0): ?>
                        <span class="bd"><?= $pendingEmiMonthCount ?></span>
                    <?php endif; ?>
                </a>

                <div class="lbl">OPERATIONS</div>
                <a href="<?= site_url('admin/service') ?>" <?= $isServiceMenu ? 'aria-current="page"' : '' ?><?= $lockAttr ?>>
                    <i class="bi bi-calendar-check"></i>Service Schedule
                    <?php if ($isHeaderPlanExpired): ?>
                        <i class="bi bi-lock-fill ms-auto fb-lock-ico"></i>
                    <?php elseif ($pendingServicesCount > 0): ?>
                        <span class="bd"><?= $pendingServicesCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= site_url('admin/product') ?>" <?= $isProductMenu ? 'aria-current="page"' : '' ?><?= $lockAttr ?>>
                    <i class="bi bi-box-seam"></i>Products
                    <?php if ($isHeaderPlanExpired): ?><i class="bi bi-lock-fill ms-auto fb-lock-ico"></i><?php endif; ?>
                </a>
                <a href="<?= site_url('admin/profile') ?>" <?= $isProfileMenu ? 'aria-current="page"' : '' ?><?= $lockAttr ?>>
                    <i class="bi bi-gear"></i>Settings
                    <?php if ($isHeaderPlanExpired): ?><i class="bi bi-lock-fill ms-auto fb-lock-ico"></i><?php endif; ?>
                </a>
                <a href="<?= site_url('admin/plan') ?>" <?= $isPlanMenu ? 'aria-current="page"' : '' ?> style="white-space:nowrap;">
                    <i class="bi bi-gem"></i>Plans
                    <?php if ($isHeaderPlanExpired): ?>
                        <span class="fb-plan-pill expired">Expired</span>
                    <?php elseif ($isHeaderTrial): ?>
                        <span class="fb-plan-pill trial"><?= $headerDaysLeft ?>d Trial</span>
                    <?php else: ?>
                        <span class="fb-plan-pill active">Active</span>
                    <?php endif; ?>
                </a>
            </nav>

            <div class="sb">
                <!-- <div class="jb">
                    <div class="d-flex justify-content-between">
                        <span>Today's jobs</span>
                        <b><?= $todayJobsDone ?> / <?= $todayJobsAll ?></b>
                    </div>
                    <div class="jbar">
                        <i style="width:<?= $jobsPercent ?>%"></i>
                    </div>
                    <small>
                        <?= $todayJobsAll > 0
                            ? ($todayJobsDone >= $todayJobsAll ? 'All jobs completed today' : 'Technicians are on schedule')
                            : 'No jobs scheduled today' ?>
                    </small>
                </div> -->
                <div class="me" id="userProfileTrigger" title="Account options">
                    <img src="<?= $headerProfileImage ?>" alt="Avatar" class="av" style="object-fit:cover;">
                    <div>
                        <b><?= htmlspecialchars($userName) ?></b>
                        <small><?= htmlspecialchars($storeName) ?></small>
                    </div>
                    <i class="bi bi-three-dots ms-auto"></i>

                    <!-- Profile Popup -->
                    <div class="user-dropdown-pane" id="userDropdownPane">
                        <a href="<?= site_url('admin/plan') ?>" class="d-flex align-items-center <?= $isPlanMenu ? 'active' : '' ?>">
                            <i class="bi bi-gem"></i> Plan &amp; Billing
                            <?php if ($isHeaderPlanExpired): ?>
                                <span class="fb-plan-pill expired">Expired</span>
                            <?php elseif ($isHeaderTrial): ?>
                                <span class="fb-plan-pill trial">Trial</span>
                            <?php else: ?>
                                <span class="fb-plan-pill active">Active</span>
                            <?php endif; ?>
                        </a>
                        <a href="<?= site_url('admin/profile') ?>"<?= $lockAttr ?>>
                            <i class="bi bi-person"></i> Profile
                            <?php if ($isHeaderPlanExpired): ?><i class="bi bi-lock-fill ms-auto fb-lock-ico"></i><?php endif; ?>
                        </a>
                        <!-- <a href="<?= base_url('change_password') ?>"><i class="bi bi-lock"></i> Change Password</a> -->
                        <a href="<?= site_url('publiccatalog/view/' . $adminId) ?>" target="_blank"<?= $lockAttr ?>>
                            <i class="bi bi-qr-code"></i> Public Catalog
                            <?php if ($isHeaderPlanExpired): ?><i class="bi bi-lock-fill ms-auto fb-lock-ico"></i><?php endif; ?>
                        </a>
                        <hr>
                        <a href="<?= site_url('admin/login/logout') ?>" class="danger-link"><i class="bi bi-box-arrow-right"></i> Log out</a>
                    </div>
                </div>
            </div>
        </aside>

        <!-- ========== Main ========== -->
        <main class="main" id="main">
            <div class="top">
                <button class="ibtn d-lg-none" id="menu" type="button" aria-label="Open menu" aria-controls="side" aria-expanded="false">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <span class="crumb">Filter Book <i class="bi bi-chevron-right xs mx-1"></i><b><?= htmlspecialchars($crumbTitle) ?></b></span>
                <button class="chip d-none d-sm-inline-flex" type="button" aria-label="Date range">
                    <i class="bi bi-calendar3"></i>
                    <span id="today"><?= date('j M Y') ?></span>
                </button>
                <button class="ibtn" type="button" aria-label="Notifications" onclick="<?= $isHeaderPlanExpired ? '' : "location.href='" . site_url('admin/complaint') . "'" ?>"<?= $lockAttr ?>>
                    <i class="bi bi-bell"></i>
                    <?php if (!$isHeaderPlanExpired && $openComplaintsCount > 0): ?>
                        <span class="dot"><?= $openComplaintsCount ?></span>
                    <?php endif; ?>
                </button>
                <button class="ibtn" id="theme" type="button" aria-label="Toggle dark mode">
                    <i class="bi bi-moon"></i>
                </button>
                <a href="<?= site_url('admin/orders/new_order') ?>" class="btn-p"<?= $lockAttr ?>>
                    <i class="bi <?= $isHeaderPlanExpired ? 'bi-lock-fill' : 'bi-plus-lg' ?>"></i>
                    <span class="d-none d-sm-inline">New order</span>
                </a>
            </div>

            <!-- Global Alert Container -->
            <?php if ($CI->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= $CI->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($CI->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= $CI->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="adm-page-content">