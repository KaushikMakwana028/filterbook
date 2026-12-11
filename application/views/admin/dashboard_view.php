<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();
$adminSession = $CI->session->userdata('admin')['id'] ?? 0;
$adminUser = $CI->db->get_where('users', ['id' => $adminSession])->row();
$adminFirstName = !empty($adminUser->name) ? explode(' ', trim($adminUser->name))[0] : 'Admin';

// Core metrics
$customers = isset($customers) ? (int) $customers : 0;
$tm_customers = isset($thismonth_customers) ? (int) $thismonth_customers : 0;

$complaints = isset($complaints) ? (int) $complaints : 0;
$tm_complaints = isset($thismonth_complaints) ? (int) $thismonth_complaints : 0;

$order = isset($order) ? (int) $order : 0;
$tm_orders = isset($thismonth_orders) ? (int) $thismonth_orders : 0;

$total_amc = isset($total_amc) ? (int) $total_amc : 0;
$tm_amc = isset($thismonth_amc) ? (int) $thismonth_amc : 0;

$total_sales = isset($total_sales) ? (float) $total_sales : 0;
$tm_sales = isset($thismonth_sales) ? (float) $thismonth_sales : 0;
$total_profit = isset($total_profit) ? (float) $total_profit : 0;
$tm_profit = isset($thismonth_profit) ? (float) $thismonth_profit : 0;

$active_products = isset($active_products) ? (int) $active_products : 0;
$low_stock_items = isset($low_stock_items) ? (int) $low_stock_items : 0;

$upcoming_services = !empty($upcoming_services) ? $upcoming_services : [];
$upcoming_amc_expiry = !empty($upcoming_amc_expiry) ? $upcoming_amc_expiry : [];
$latest_complaints = !empty($latest_complaints) ? $latest_complaints : [];

// Schedule jobs count
$todayDate = date('Y-m-d');
$todayJobsAll = 0;
$todayJobsDone = 0;
$pendingServicesCount = 0;

if ($adminSession > 0) {
    try {
        $todayQuery = $CI->db->query("
            SELECT 
                COUNT(sl.id) AS total_jobs,
                SUM(CASE WHEN sl.status != 0 THEN 1 ELSE 0 END) AS done_jobs
            FROM orders o 
            JOIN service_log sl ON o.id = sl.order_id 
            WHERE o.store_id = ? AND sl.service_date = ?
        ", [$adminSession, $todayDate]);
        if ($todayQuery && $tRow = $todayQuery->row()) {
            $todayJobsAll = (int) ($tRow->total_jobs ?? 0);
            $todayJobsDone = (int) ($tRow->done_jobs ?? 0);
        }

        $pendingQuery = $CI->db->query("
            SELECT COUNT(sl.id) AS cnt 
            FROM orders o 
            JOIN service_log sl ON o.id = sl.order_id 
            WHERE o.store_id = ? AND sl.status = 0
        ", [$adminSession]);
        if ($pendingQuery && $pRow = $pendingQuery->row()) {
            $pendingServicesCount = (int) ($pRow->cnt ?? 0);
        }
    } catch (Throwable $e) {}
}

// Complaints status breakdown
$openCmp = (int) $CI->db->where('store_id', $adminSession)->where('status', 1)->count_all_results('complaint');
$progCmp = (int) $CI->db->where('store_id', $adminSession)->where('status', 2)->count_all_results('complaint');
$doneCmp = (int) $CI->db->where('store_id', $adminSession)->where('status', 0)->count_all_results('complaint');
$totalCmp = $openCmp + $progCmp + $doneCmp;
if ($totalCmp === 0) {
    $totalCmp = max(1, $complaints);
    $openCmp = $complaints;
}

// Donut math
$R = 52;
$C = 2 * M_PI * $R;
$openLen = ($openCmp / max(1, $totalCmp)) * $C;
$progLen = ($progCmp / max(1, $totalCmp)) * $C;
$doneLen = ($doneCmp / max(1, $totalCmp)) * $C;

// Top complaint causes
$issueRows = [];
if ($adminSession > 0) {
    try {
        $issueRes = $CI->db->query("
            SELECT issue, COUNT(*) AS cnt 
            FROM complaint 
            WHERE store_id = ? 
            GROUP BY issue 
            ORDER BY cnt DESC 
            LIMIT 5
        ", [$adminSession]);
        if ($issueRes) {
            $issueRows = $issueRes->result();
        }
    } catch (Throwable $e) {
        $issueRows = [];
    }
}

$topCauses = [];
if (!empty($issueRows)) {
    $maxCnt = 0;
    foreach ($issueRows as $r) {
        if ($r->cnt > $maxCnt) $maxCnt = $r->cnt;
    }
    foreach ($issueRows as $r) {
        $issueName = trim($r->issue) ?: 'General RO issue';
        $pct = $maxCnt > 0 ? round(($r->cnt / $maxCnt) * 100) : 0;
        $topCauses[] = [$issueName, $pct];
    }
}
if (empty($topCauses)) {
    $topCauses = [
        ['Water leakage', 38],
        ['Not filtering', 28],
        ['Low pressure', 18],
        ['TDS high', 12],
        ['Pump noise', 8]
    ];
}

// Chart data
$chartMonths = [];
$chartRevenue = [];
$chartOrders = [];
$maxRev = 1000;
$maxOrd = 10;

if (!empty($monthly_revenue) && is_array($monthly_revenue)) {
    // Take the last 6 months
    $recentMonthlyRev = array_slice($monthly_revenue, -6, 6, true);
    foreach ($recentMonthlyRev as $ym => $val) {
        $val = (float) $val;
        $ordVal = (int) ($monthly_orders[$ym] ?? 0);
        $chartMonths[] = date('M', strtotime($ym . '-01'));
        $chartRevenue[] = $val;
        $chartOrders[] = $ordVal;
        if ($val > $maxRev) $maxRev = $val;
        if ($ordVal > $maxOrd) $maxOrd = $ordVal;
    }
}

if (empty($chartMonths)) {
    for ($i = 5; $i >= 0; $i--) {
        $chartMonths[] = date('M', strtotime("-$i months"));
        $chartRevenue[] = 0;
        $chartOrders[] = 0;
    }
}

// Public catalog and QR
$publicCatalogUrl = site_url('publiccatalog/view/' . $adminSession);
$qrImageUrl = 'https://quickchart.io/qr?size=240&text=' . rawurlencode($publicCatalogUrl);

// AMC breakdown
$amcExpiring30 = count($upcoming_amc_expiry);
$amcActive = max(0, $total_amc - $amcExpiring30);
$amcTotal = max(1, $total_amc);

$dashPlanSummary   = !empty($plan_summary) && is_array($plan_summary) ? $plan_summary : [];
if (empty($dashPlanSummary) && $adminSession > 0) {
    try {
        $CI->load->model('Plan_model');
        $dashPlanSummary = $CI->Plan_model->get_plan_summary($adminSession) ?: [];
    } catch (Throwable $e) {
    }
}
$isDashPlanExpired = !empty($dashPlanSummary['is_expired']);
$dashLockAttr      = $isDashPlanExpired ? ' data-plan-locked="1"' : '';
?>

<!-- ========== Greeting Section ========== -->
<div class="hello">
    <div>
        <div class="sm mut">
            <i class="bi bi-calendar-event me-1"></i>
            <span id="dateLong"><?= date('l, j F Y') ?></span>
        </div>
        <h1 id="hi">
            <?= (date('H') < 12 ? 'Good morning' : (date('H') < 17 ? 'Good afternoon' : 'Good evening')) ?>, <?= htmlspecialchars($adminFirstName) ?>
        </h1>
        <p id="sum">
            <b><?= $todayJobsAll ?> service jobs</b> scheduled today, 
            <b><?= $pendingServicesCount ?> pending</b> services, and 
            <b><?= $openCmp ?> open complaints</b> requiring attention.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= site_url('publiccatalog/view/' . $adminSession) ?>" target="_blank" class="chip" title="View Public Catalog"<?= $dashLockAttr ?>>
            <i class="bi <?= $isDashPlanExpired ? 'bi-lock-fill' : 'bi-qr-code-scan' ?>"></i>
            <span>Catalog QR</span>
        </a>
        <a href="<?= site_url('admin/orders/new_order') ?>" class="btn-p"<?= $dashLockAttr ?>>
            <i class="bi <?= $isDashPlanExpired ? 'bi-lock-fill' : 'bi-plus-lg' ?>"></i>
            <span>New order</span>
        </a>
    </div>
</div>

<style>
.fb-dash-plan-banner {
    height: auto !important;
    min-height: 0 !important;
    border-radius: 18px;
    padding: 14px 18px;
    margin-bottom: 18px;
    box-shadow: var(--sh);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}
.fb-dash-plan-banner.expired {
    border: 1px solid rgba(245, 158, 11, 0.55);
    background: linear-gradient(135deg, rgba(254, 243, 199, 0.9), rgba(255, 251, 235, 0.96));
}
.fb-dash-plan-banner.expiring {
    border: 1px solid rgba(251, 191, 36, 0.5);
    background: linear-gradient(135deg, rgba(255, 251, 235, 0.85), rgba(254, 249, 195, 0.55));
}
[data-theme="dark"] .fb-dash-plan-banner.expired {
    border-color: rgba(245, 158, 11, 0.35);
    background: linear-gradient(135deg, rgba(120, 53, 15, 0.32), rgba(69, 26, 3, 0.25));
}
[data-theme="dark"] .fb-dash-plan-banner.expiring {
    border-color: rgba(251, 191, 36, 0.3);
    background: linear-gradient(135deg, rgba(120, 53, 15, 0.22), rgba(69, 26, 3, 0.16));
}
.fb-dash-plan-left {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1 1 320px;
    min-width: 0;
}
.fb-dash-plan-ico {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: #fef3c7;
    color: #b45309;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    border: 1px solid #fde68a;
}
[data-theme="dark"] .fb-dash-plan-ico {
    background: rgba(245, 158, 11, 0.2);
    border-color: rgba(245, 158, 11, 0.35);
    color: #fbbf24;
}
.fb-dash-plan-title {
    color: #92400e;
    font-size: 14.5px;
    font-weight: 600;
    line-height: 1.3;
    margin: 0;
}
.fb-dash-plan-sub {
    color: #b45309;
    font-size: 12.5px;
    line-height: 1.45;
    margin: 2px 0 0;
}
[data-theme="dark"] .fb-dash-plan-title {
    color: #fde68a;
}
[data-theme="dark"] .fb-dash-plan-sub {
    color: #fcd34d;
    opacity: 0.9;
}
@media (max-width: 640px) {
    .fb-dash-plan-banner {
        padding: 13px 14px;
    }
    .fb-dash-plan-banner .btn-p,
    .fb-dash-plan-banner .btn-s {
        width: 100%;
        justify-content: center;
    }
}
</style>

<?php if ($isDashPlanExpired): ?>
    <div class="fb-dash-plan-banner expired rise" role="alert">
        <div class="fb-dash-plan-left">
            <span class="fb-dash-plan-ico">
                <i class="bi bi-lock-fill"></i>
            </span>
            <div>
                <h6 class="fb-dash-plan-title">
                    <?= !empty($dashPlanSummary['is_trial']) ? 'Free Trial Expired' : 'Subscription Plan Expired' ?>
                </h6>
                <p class="fb-dash-plan-sub">
                    Only Home and Subscription Plans are available. Buy a plan to unlock Customers, Orders, Services, EMIs, AMCs &amp; Complaints.
                </p>
            </div>
        </div>
        <a href="<?= site_url('admin/plan') ?>" class="btn-p" style="white-space:nowrap;">
            <i class="bi bi-gem"></i>
            <span>Buy Plan to Unlock</span>
        </a>
    </div>
<?php elseif (!empty($dashPlanSummary['show_expiry_warning'])): ?>
    <div class="fb-dash-plan-banner expiring rise" role="status">
        <div class="fb-dash-plan-left">
            <span class="fb-dash-plan-ico">
                <i class="bi bi-clock-history"></i>
            </span>
            <div>
                <h6 class="fb-dash-plan-title">Plan Expiring Soon</h6>
                <p class="fb-dash-plan-sub"><?= htmlspecialchars((string) ($dashPlanSummary['warning_message'] ?? '')) ?></p>
            </div>
        </div>
        <a href="<?= site_url('admin/plan') ?>" class="btn-s" style="white-space:nowrap;">
            <i class="bi bi-gem me-1"></i> View Plan
        </a>
    </div>
<?php endif; ?>

<!-- ========== KPI Cards (4 metrics matching theme) ========== -->
<div class="row g-3 mb-3" id="kpis">
    <!-- 1. Total Customers -->
    <div class="col-6 col-xl-3 rise" style="animation-delay: 0.1s;">
        <div class="kpi k1 on">
            <div class="d-flex align-items-center">
                <span class="ic"><i class="bi bi-people"></i></span>
                <span class="sm mut">Total customers</span>
            </div>
            <div class="v">
                <span data-to="<?= $customers ?>" data-fmt="in"><?= number_format($customers) ?></span>
            </div>
            <div class="xs">
                <span class="good"><i class="bi bi-graph-up-arrow"></i> +<?= $tm_customers ?></span>
                <span class="mut ms-1">added this month</span>
            </div>
            <svg viewBox="0 0 200 44" preserveAspectRatio="none" aria-hidden="true">
                <path class="spk" vector-effect="non-scaling-stroke" d="M0,32 L22,28 L44,30 L66,24 L88,26 L110,18 L133,20 L155,14 L177,12 L200,8" />
            </svg>
        </div>
    </div>

    <!-- 2. Total Complaints -->
    <div class="col-6 col-xl-3 rise" style="animation-delay: 0.17s;">
        <div class="kpi k2">
            <div class="d-flex align-items-center">
                <span class="ic"><i class="bi bi-headset"></i></span>
                <span class="sm mut">Total complaints</span>
            </div>
            <div class="v">
                <span data-to="<?= $complaints ?>" data-fmt="in"><?= number_format($complaints) ?></span>
            </div>
            <div class="xs">
                <span class="<?= $openCmp > 0 ? 'bad' : 'good' ?>"><i class="bi bi-info-circle"></i> <?= $openCmp ?> open</span>
                <span class="mut ms-1">· <?= $doneCmp ?> resolved</span>
            </div>
            <svg viewBox="0 0 200 44" preserveAspectRatio="none" aria-hidden="true">
                <path class="spk" vector-effect="non-scaling-stroke" d="M0,10 L22,14 L44,12 L66,18 L88,16 L110,22 L133,24 L155,28 L177,32 L200,34" />
            </svg>
        </div>
    </div>

    <!-- 3. Total Orders -->
    <div class="col-6 col-xl-3 rise" style="animation-delay: 0.24s;">
        <div class="kpi k3">
            <div class="d-flex align-items-center">
                <span class="ic"><i class="bi bi-bag-check"></i></span>
                <span class="sm mut">Total orders</span>
            </div>
            <div class="v">
                <span data-to="<?= $order ?>" data-fmt="in"><?= number_format($order) ?></span>
            </div>
            <div class="xs">
                <span class="good"><i class="bi bi-graph-up-arrow"></i> +<?= $tm_orders ?></span>
                <span class="mut ms-1">placed this month</span>
            </div>
            <svg viewBox="0 0 200 44" preserveAspectRatio="none" aria-hidden="true">
                <path class="spk" vector-effect="non-scaling-stroke" d="M0,34 L22,30 L44,32 L66,22 L88,24 L110,16 L133,18 L155,10 L177,8 L200,4" />
            </svg>
        </div>
    </div>

    <!-- 4. AMC Contracts -->
    <div class="col-6 col-xl-3 rise" style="animation-delay: 0.31s;">
        <div class="kpi k4">
            <div class="d-flex align-items-center">
                <span class="ic"><i class="bi bi-shield-check"></i></span>
                <span class="sm mut">AMC contracts</span>
            </div>
            <div class="v">
                <span data-to="<?= $total_amc ?>" data-fmt="in"><?= number_format($total_amc) ?></span>
            </div>
            <div class="xs">
                <span class="good"><i class="bi bi-graph-up-arrow"></i> <?= $amcActive ?> active</span>
                <span class="mut ms-1">· <?= $amcExpiring30 ?> renewals due</span>
            </div>
            <svg viewBox="0 0 200 44" preserveAspectRatio="none" aria-hidden="true">
                <path class="spk" vector-effect="non-scaling-stroke" d="M0,28 L22,26 L44,22 L66,25 L88,18 L110,19 L133,14 L155,12 L177,10 L200,6" />
            </svg>
        </div>
    </div>
</div>

<!-- ========== Row 2: Orders & Revenue Chart + Complaints Donut ========== -->
<div class="row g-3 mb-3">
    <!-- Orders & Revenue Chart -->
    <div class="col-xl-8">
        <div class="card2 rise">
            <div class="h">
                <div>
                    <b>Orders &amp; revenue</b>
                    <small>Monthly sales and service performance</small>
                </div>
                <div class="seg" id="seg">
                    <button class="on" type="button" data-k="monthly">Last 6 Months</button>
                    <a href="<?= site_url('admin/orders/order_list') ?>" class="text-decoration-none">
                        <button type="button" data-k="orders">All Orders</button>
                    </a>
                </div>
            </div>
            <div class="dl">
                <span><i style="background:var(--brand)"></i>Revenue (₹)</span>
                <span><i style="background:var(--cyan)"></i>Orders</span>
                <span class="mut ms-auto">Avg Order: <b class="fw-medium text-body">₹<?= $order > 0 ? number_format($total_sales / $order, 0) : '0' ?></b></span>
            </div>
            <div class="plot" id="plot">
                <?php
                $ticks = [0, round($maxRev * 0.33), round($maxRev * 0.66), round($maxRev)];
                foreach ($ticks as $i => $t):
                    $bottomPct = ($i / (count($ticks) - 1)) * 100;
                ?>
                    <div class="gl" style="bottom: <?= $bottomPct ?>%;">
                        <span>₹<?= $t >= 100000 ? round($t / 100000, 1) . 'L' : ($t >= 1000 ? round($t / 1000) . 'k' : $t) ?></span>
                    </div>
                <?php endforeach; ?>

                <div class="bars">
                    <?php foreach ($chartMonths as $idx => $mName):
                        $rVal = $chartRevenue[$idx] ?? 0;
                        $oVal = $chartOrders[$idx] ?? 0;
                        $sPct = $maxRev > 0 ? min(95, max(8, round(($rVal / $maxRev) * 100))) : 12;
                        $bPct = $maxOrd > 0 ? min(30, max(5, round(($oVal / $maxOrd) * 30))) : 8;
                    ?>
                        <div class="cl" tabindex="0" 
                             aria-label="<?= $mName ?>: Revenue ₹<?= number_format($rVal, 0) ?>, Orders <?= $oVal ?>"
                             data-s="<?= $sPct ?>" data-b="<?= $bPct ?>"
                             style="--col-idx: <?= $idx ?>;">
                            <span class="tip">₹<?= number_format($rVal, 0) ?> (<?= $oVal ?>)</span>
                            <div class="b" style="height: <?= $bPct ?>%;"></div>
                            <div class="s" style="height: <?= $sPct ?>%;"></div>
                            <em><?= $mName ?></em>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div style="height:30px"></div>
        </div>
    </div>

    <!-- Complaints Status & Causes -->
    <div class="col-xl-4">
        <div class="card2 rise">
            <div class="h">
                <div>
                    <b>Complaints</b>
                    <small>Status and breakdown</small>
                </div>
                <a href="<?= site_url('admin/complaint') ?>" class="go" aria-label="Open complaints">
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
            <div class="dn">
                <div class="ring">
                    <svg viewBox="0 0 132 132" aria-hidden="true" data-c="<?= round($C, 2) ?>">
                        <circle class="tk" cx="66" cy="66" r="<?= $R ?>" />
                        <!-- Open (Red) -->
                        <circle cx="66" cy="66" r="<?= $R ?>" style="stroke:var(--red);" 
                                data-len="<?= round($openLen, 1) ?>" 
                                stroke-dasharray="<?= round($openLen, 1) ?> <?= round($C, 1) ?>" 
                                stroke-dashoffset="0" />
                        <!-- In Progress (Amber) -->
                        <circle cx="66" cy="66" r="<?= $R ?>" style="stroke:var(--amber);" 
                                data-len="<?= round($progLen, 1) ?>" 
                                stroke-dasharray="<?= round($progLen, 1) ?> <?= round($C, 1) ?>" 
                                stroke-dashoffset="-<?= round($openLen, 1) ?>" />
                        <!-- Resolved (Green) -->
                        <circle cx="66" cy="66" r="<?= $R ?>" style="stroke:var(--green);" 
                                data-len="<?= round($doneLen, 1) ?>" 
                                stroke-dasharray="<?= round($doneLen, 1) ?> <?= round($C, 1) ?>" 
                                stroke-dashoffset="-<?= round($openLen + $progLen, 1) ?>" />
                    </svg>
                    <div class="ctr">
                        <b><?= $totalCmp ?></b>
                        <small>total</small>
                    </div>
                </div>
                <div class="lg2 flex-grow-1">
                    <div>
                        <i style="background:var(--red)"></i>Open
                        <b><?= $openCmp ?></b>
                    </div>
                    <div>
                        <i style="background:var(--amber)"></i>In progress
                        <b><?= $progCmp ?></b>
                    </div>
                    <div>
                        <i style="background:var(--green)"></i>Resolved
                        <b><?= $doneCmp ?></b>
                    </div>
                </div>
            </div>

            <div class="sm mut mb-2">Top issues reported</div>
            <?php foreach ($topCauses as $cause): ?>
                <div class="cat">
                    <span class="text-truncate" title="<?= htmlspecialchars($cause[0]) ?>"><?= htmlspecialchars($cause[0]) ?></span>
                    <div class="trk">
                        <i data-w="<?= $cause[1] ?>" style="background:var(--brand); width:<?= $cause[1] ?>%;"></i>
                    </div>
                    <span><?= $cause[1] ?>%</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ========== Row 3: Upcoming Schedule + Quick Actions ========== -->
<div class="row g-3 mb-3">
    <!-- Schedule (Services & AMC tabs) -->
    <div class="col-xl-8">
        <div class="card2 rise">
            <div class="h">
                <div>
                    <b>Upcoming schedule</b>
                    <small>Scheduled services &amp; AMC renewals</small>
                </div>
                <div class="seg" id="tabs" role="tablist">
                    <button class="on" type="button" role="tab" data-k="services" aria-selected="true">
                        Services <span class="n"><?= count($upcoming_services) ?></span>
                    </button>
                    <button type="button" role="tab" data-k="amc" aria-selected="false">
                        AMC <span class="n"><?= count($upcoming_amc_expiry) ?></span>
                    </button>
                </div>
            </div>

            <div id="sched" role="tabpanel">
                <!-- Services Tab Panel -->
                <div data-tab-content="services">
                    <?php if (!empty($upcoming_services)): ?>
                        <?php foreach (array_slice($upcoming_services, 0, 5) as $sv):
                            $sDate = strtotime($sv->service_date);
                            $isToday = date('Y-m-d', $sDate) === date('Y-m-d');
                            $isDone = ((int) $sv->status !== 0);
                        ?>
                            <div class="sc">
                                <div class="db <?= $isToday ? 'today' : '' ?>">
                                    <b><?= date('j', $sDate) ?></b>
                                    <small><?= date('M', $sDate) ?></small>
                                </div>
                                <div class="w">
                                    <b><?= htmlspecialchars($sv->customer_name) ?></b>
                                    <span class="mut xs d-block">
                                        <?= htmlspecialchars($sv->product_name) ?> · Service #<?= (int) $sv->service_number ?> · ₹<?= number_format((float) $sv->price, 0) ?>
                                    </span>
                                    <span class="mut xs">
                                        <i class="bi bi-phone me-1"></i><?= htmlspecialchars($sv->customer_mobile) ?>
                                    </span>
                                </div>
                                <div class="r">
                                    <span class="tg <?= $isDone ? 'g' : ($isToday ? 'a' : 'b') ?>">
                                        <?= $isDone ? 'Completed' : ($isToday ? 'Today' : 'Scheduled') ?>
                                    </span>
                                    <a href="<?= site_url('admin/service') ?>" class="btn-s">Details</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-calendar-check fs-2 d-block mb-2 text-primary"></i>
                            <div class="fw-medium">No services scheduled</div>
                            <small class="text-muted">No pending services found for the next 7 days.</small>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- AMC Tab Panel -->
                <div data-tab-content="amc" style="display: none;">
                    <?php if (!empty($upcoming_amc_expiry)): ?>
                        <?php foreach (array_slice($upcoming_amc_expiry, 0, 5) as $amc):
                            $eDate = strtotime($amc->end_date);
                            $daysLeft = max(0, (int) ceil(($eDate - time()) / 86400));
                        ?>
                            <div class="sc">
                                <div class="db <?= $daysLeft <= 7 ? 'late' : '' ?>">
                                    <b><?= date('j', $eDate) ?></b>
                                    <small><?= date('M', $eDate) ?></small>
                                </div>
                                <div class="w">
                                    <b><?= htmlspecialchars($amc->customer_name) ?></b>
                                    <span class="mut xs d-block">
                                        <?= htmlspecialchars($amc->product_name) ?> · Amount: ₹<?= number_format((float) $amc->amc_amount, 0) ?>
                                    </span>
                                    <span class="mut xs">
                                        <i class="bi bi-phone me-1"></i><?= htmlspecialchars($amc->customer_mobile) ?>
                                    </span>
                                </div>
                                <div class="r">
                                    <span class="tg <?= $daysLeft <= 7 ? 'r' : 'a' ?>">
                                        Expires in <?= $daysLeft ?>d
                                    </span>
                                    <a href="<?= site_url('admin/amc') ?>" class="btn-s">Renew</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-shield-check fs-2 d-block mb-2 text-success"></i>
                            <div class="fw-medium">All AMC contracts up to date</div>
                            <small class="text-muted">No renewals due within the next 30 days.</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-xl-4">
        <div class="card2 rise">
            <div class="h">
                <div>
                    <b>Quick actions</b>
                    <small>Fast shortcuts for operations</small>
                </div>
            </div>
            <div class="qa" id="qa">
                <a href="<?= site_url('admin/orders/new_order') ?>" class="qb">
                    <span class="qb-ico"><i class="bi bi-person-plus"></i></span>
                    <span>Add customer</span>
                </a>
                <a href="<?= site_url('admin/orders/new_order') ?>" class="qb">
                    <span class="qb-ico"><i class="bi bi-bag-plus"></i></span>
                    <span>New order</span>
                </a>
                <a href="<?= site_url('admin/complaint') ?>" class="qb">
                    <span class="qb-ico"><i class="bi bi-headset"></i></span>
                    <span>Log complaint</span>
                </a>
                <a href="<?= site_url('admin/service') ?>" class="qb">
                    <span class="qb-ico"><i class="bi bi-calendar-plus"></i></span>
                    <span>Schedule service</span>
                </a>
                <a href="<?= site_url('admin/product/add') ?>" class="qb">
                    <span class="qb-ico"><i class="bi bi-box-seam"></i></span>
                    <span>Add product</span>
                </a>
                <a href="<?= site_url('admin/amc/add') ?>" class="qb">
                    <span class="qb-ico"><i class="bi bi-shield-plus"></i></span>
                    <span>New AMC</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ========== Row 4: Recent Complaints + Catalog QR Code ========== -->
<div class="row g-3 mb-3">
    <!-- Recent Complaints Table -->
    <div class="col-xl-8">
        <div class="card2 rise">
            <div class="h">
                <div>
                    <b>Recent complaints</b>
                    <small>Newest complaints registered</small>
                </div>
                <a href="<?= site_url('admin/complaint') ?>" class="btn-s">View all</a>
            </div>
            <div class="tw">
                <table class="tbl" id="recent">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Issue</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($latest_complaints)): ?>
                            <?php foreach ($latest_complaints as $c):
                                $st = (int) $c->status;
                                $tagClass = 'tg g';
                                $tagLabel = 'Resolved';
                                $priClass = 'pr l';
                                if ($st === 1) {
                                    $tagClass = 'tg r';
                                    $tagLabel = 'Open';
                                    $priClass = 'pr h';
                                } elseif ($st === 2) {
                                    $tagClass = 'tg a';
                                    $tagLabel = 'In Progress';
                                    $priClass = 'pr m';
                                } elseif ($st === 3) {
                                    $tagClass = 'tg r';
                                    $tagLabel = 'Rejected';
                                }
                            ?>
                                <tr>
                                    <td class="id">#<?= (int) $c->id ?></td>
                                    <td>
                                        <b class="fw-medium text-body"><?= htmlspecialchars($c->name) ?></b>
                                        <span class="mut xs d-block"><?= htmlspecialchars($c->mobile) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($c->product_name) ?></td>
                                    <td>
                                        <span class="<?= $priClass ?>"><?= htmlspecialchars($c->issue) ?></span>
                                        <?php if (!empty($c->complain_details)): ?>
                                            <small class="mut d-block text-truncate" style="max-width:200px;">
                                                <?= htmlspecialchars($c->complain_details) ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="<?= $tagClass ?>"><?= $tagLabel ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-3 text-muted">
                                    No complaints recorded yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Catalog QR Card -->
    <div class="col-xl-4">
        <div class="card2 rise">
            <div class="h">
                <div>
                    <b>Catalog &amp; QR Code</b>
                    <small>Instant customer product portal</small>
                </div>
                <a href="<?= $publicCatalogUrl ?>" target="_blank" class="go" title="Open Public Catalog">
                    <i class="bi bi-box-arrow-up-right"></i>
                </a>
            </div>
            
            <div class="qr-card-theme mb-3">
                <img src="<?= $qrImageUrl ?>" alt="Catalog QR">
                <div>
                    <b class="d-block mb-1 fs-6">Customer QR</b>
                    <small class="mut d-block mb-2">Scan to browse products, specs, and prices instantly.</small>
                    <a href="<?= $publicCatalogUrl ?>" target="_blank" class="btn-s">
                        <i class="bi bi-eye me-1"></i> Preview
                    </a>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="<?= site_url('admin/catalog') ?>" class="btn-s flex-grow-1 text-center justify-content-center">
                    <i class="bi bi-gear me-1"></i> Manage Catalog
                </a>
                <button type="button" class="btn-s" onclick="navigator.clipboard.writeText('<?= $publicCatalogUrl ?>'); Swal.fire({toast:true,position:'top-end',icon:'success',title:'Catalog link copied!',showConfirmButton:false,timer:2000});">
                    <i class="bi bi-copy"></i> Copy Link
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ========== Row 5: AMC Health & Sales Performance Cards ========== -->
<div class="row g-3">
    <!-- AMC Health Card -->
    <div class="col-xl-6 col-md-6">
        <div class="card2 rise" id="amcCard">
            <div class="h">
                <div>
                    <b>AMC health</b>
                    <small><?= number_format($total_amc) ?> contracts</small>
                </div>
                <a href="<?= site_url('admin/amc') ?>" class="go" aria-label="Open AMC">
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
            
            <?php $renewalPct = $total_amc > 0 ? round(($amcActive / $total_amc) * 100) : 100; ?>
            <div class="d-flex align-items-baseline gap-2">
                <span class="big"><?= $renewalPct ?>%</span>
                <span class="mut sm">active contract rate</span>
            </div>

            <div class="seg3" aria-hidden="true">
                <i data-w="<?= ($amcActive / $amcTotal) * 100 ?>" style="background:var(--green); width:<?= ($amcActive / $amcTotal) * 100 ?>%;"></i>
                <i data-w="<?= ($amcExpiring30 / $amcTotal) * 100 ?>" style="background:var(--amber); width:<?= ($amcExpiring30 / $amcTotal) * 100 ?>%;"></i>
            </div>

            <div class="lg2">
                <div>
                    <i style="background:var(--green)"></i>Active contracts
                    <b><?= $amcActive ?></b>
                </div>
                <div>
                    <i style="background:var(--amber)"></i>Expiring in 30 days
                    <b><?= $amcExpiring30 ?></b>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales & Inventory Summary Card -->
    <div class="col-xl-6 col-md-6">
        <div class="card2 rise">
            <div class="h">
                <div>
                    <b>Sales &amp; inventory summary</b>
                    <small>Overall business performance</small>
                </div>
                <a href="<?= site_url('admin/orders/order_list') ?>" class="go" aria-label="Open Orders">
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="d-flex align-items-baseline gap-2 mb-2">
                <span class="big">₹<?= number_format($total_sales, 0) ?></span>
                <span class="mut sm">total revenue · ₹<?= number_format($tm_sales, 0) ?> this month</span>
            </div>

            <div class="mini">
                <div>
                    <small>Total Profit</small>
                    <b class="text-success">₹<?= number_format($total_profit, 0) ?></b>
                    <small>₹<?= number_format($tm_profit, 0) ?> this mo</small>
                </div>
                <div>
                    <small>Active Products</small>
                    <b><?= $active_products ?></b>
                    <small>in store catalog</small>
                </div>
                <div>
                    <small>Low Stock</small>
                    <b class="<?= $low_stock_items > 0 ? 'text-danger' : 'text-success' ?>"><?= $low_stock_items ?></b>
                    <small>items alert</small>
                </div>
            </div>
        </div>
    </div>
</div>
