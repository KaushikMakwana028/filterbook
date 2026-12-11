<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();
$currentController = strtolower((string) $CI->router->fetch_class());
$currentMethod     = strtolower((string) $CI->router->fetch_method());

$isDashboardNav = $currentController === 'dashboard';
$isPlanNav      = $currentController === 'plan';
$isCustomerNav  = $currentController === 'orders' && in_array($currentMethod, ['index', 'customer', 'edit_customer'], true);
$isOrderNav     = $currentController === 'orders' && in_array($currentMethod, ['order_list', 'new_order', 'add_order', 'save_order', 'edit', 'view', 'update_order', 'update_order_emi'], true);
$isAmcNav       = $currentController === 'amc';

// Notification/Alert indicator for 'More' & live plan status
$moreHasBadge = false;
$isFooterPlanExpired = false;
$adminSession = $CI->session->userdata('admin');
$adminId = 0;
if (is_array($adminSession) && !empty($adminSession['id'])) {
    $adminId = (int) $adminSession['id'];
} elseif (is_object($adminSession) && !empty($adminSession->id)) {
    $adminId = (int) $adminSession->id;
}

if ($adminId > 0) {
    try {
        $CI->load->model('Plan_model');
        $footerPlanSummary = $CI->Plan_model->get_plan_summary($adminId);
        $isFooterPlanExpired = !empty($footerPlanSummary['is_expired']);
        $openComplaints = (int) $CI->db->where('store_id', $adminId)->where('status', 1)->count_all_results('complaint');
        if ($openComplaints > 0 && !$isFooterPlanExpired) {
            $moreHasBadge = true;
        }
    } catch (Throwable $e) {}
}
$footerLockAttr = $isFooterPlanExpired ? ' data-plan-locked="1"' : '';
?>
            </div><!-- /.adm-page-content -->
        </main><!-- /#main -->
    </div><!-- /.app -->

    <!-- ============================================================
         MOBILE BOTTOM NAVIGATION BAR (Flush Native Dock with Glassmorphism)
         Phones & Tablets < 992px, perfectly flush, active soft pill, More opens sidebar
         ============================================================ -->
    <nav class="fb-bottom-bar" id="fbBottomBar" aria-label="Mobile Bottom Navigation">
        <div class="fb-bot-nav-inner">
            <a href="<?= site_url('admin/dashboard') ?>" class="fb-bot-nav-item <?= $isDashboardNav ? 'active' : '' ?>">
                <span class="fb-bot-nav-pill">
                    <svg class="fb-bot-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                    </svg>
                    <span class="fb-bot-nav-label">Dashboard</span>
                </span>
            </a>
            <a href="<?= site_url('admin/orders') ?>" class="fb-bot-nav-item <?= $isCustomerNav ? 'active' : '' ?>"<?= $footerLockAttr ?>>
                <span class="fb-bot-nav-pill">
                    <svg class="fb-bot-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span class="fb-bot-nav-label">Customers</span>
                </span>
            </a>
            <a href="<?= site_url('admin/orders/order_list') ?>" class="fb-bot-nav-item <?= $isOrderNav ? 'active' : '' ?>"<?= $footerLockAttr ?>>
                <span class="fb-bot-nav-pill">
                    <svg class="fb-bot-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                        <path d="M3 6h18"></path>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span class="fb-bot-nav-label">Orders</span>
                </span>
            </a>
            <?php if ($isFooterPlanExpired): ?>
                <a href="<?= site_url('admin/plan') ?>" class="fb-bot-nav-item <?= $isPlanNav ? 'active' : '' ?>">
                    <span class="fb-bot-nav-pill">
                        <svg class="fb-bot-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 3h12l4 6-10 13L2 9Z"></path>
                            <path d="M11 3 8 9l4 13 4-13-3-6"></path>
                            <path d="M2 9h20"></path>
                        </svg>
                        <span class="fb-bot-nav-label">Plans</span>
                    </span>
                </a>
            <?php else: ?>
                <a href="<?= site_url('admin/amc') ?>" class="fb-bot-nav-item <?= $isAmcNav ? 'active' : '' ?>">
                    <span class="fb-bot-nav-pill">
                        <svg class="fb-bot-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                        <span class="fb-bot-nav-label">AMC</span>
                    </span>
                </a>
            <?php endif; ?>
            <button type="button" class="fb-bot-nav-item" id="fbBotNavMoreBtn" aria-label="More navigation options">
                <span class="fb-bot-nav-pill">
                    <span class="fb-bot-nav-icon-wrap">
                        <svg class="fb-bot-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                            <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                        </svg>
                        <span class="fb-bot-nav-dot"></span>
                    </span>
                    <span class="fb-bot-nav-label">More</span>
                </span>
            </button>
        </div>
    </nav>

    <!-- ============================================================
         SCRIPTS
         ============================================================ -->
    <!-- Bootstrap Bundle JS -->
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

    <!-- jQuery -->
    <script src="<?= base_url('assets/front_end/js/jquery-3.3.1.min.js') ?>"></script>

    <!-- Select2 & SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Filter Book Unified Theme JS -->
    <script src="<?= base_url('assets/js/filterbook-theme.js') ?>?v=<?= time() ?>"></script>

    <!-- App / Legacy compatibility scripts -->
    <?php if (file_exists(FCPATH . 'assets/js/app.js')): ?>
        <script src="<?= base_url('assets/js/app.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/app.js') ?>"></script>
    <?php endif; ?>

    <?php if ($isFooterPlanExpired): ?>
        <script>
            document.addEventListener('click', function (e) {
                var target = e.target.closest('a, button');
                if (!target) return;
                var href = target.getAttribute('href') || '';
                var isLocked = target.getAttribute('data-plan-locked') === '1';
                if (!isLocked && href) {
                    var blockedRoutes = [
                        '/admin/orders', '/admin/amc', '/admin/emi', '/admin/service',
                        '/admin/complaint', '/admin/product', '/admin/profile',
                        '/admin/catalog', '/admin/category', '/admin/stock', '/publiccatalog'
                    ];
                    isLocked = blockedRoutes.some(function (seg) {
                        return href.indexOf(seg) !== -1;
                    });
                }
                if (!isLocked) return;
                e.preventDefault();
                e.stopPropagation();
                var planUrl = <?= json_encode(site_url('admin/plan')) ?>;
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Plan Expired',
                        text: 'Only Home and Subscription Plans are accessible right now. Purchase a plan to unlock Customers, Orders, Services, EMIs, AMCs & Complaints.',
                        showCancelButton: true,
                        confirmButtonText: 'Buy Plan to Unlock',
                        cancelButtonText: 'Later',
                        confirmButtonColor: '#0B5CAD'
                    }).then(function (res) {
                        if (res.isConfirmed) {
                            window.location.href = planUrl;
                        }
                    });
                } else {
                    window.location.href = planUrl;
                }
            }, true);
        </script>
    <?php endif; ?>

</body>

</html>
