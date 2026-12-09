<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$isDone = ((string) ($service->status ?? 0) === '1' || strtolower((string) ($service->status ?? '')) === 'done');
$initials = strtoupper(substr((string) ($service->customer_name ?? 'CU'), 0, 2));
$cleanMobile = preg_replace('/\D+/', '', (string) ($service->customer_mobile ?? ''));
if (strlen($cleanMobile) > 10) {
    $cleanMobile = substr($cleanMobile, -10);
}
?>

<style>
    .sv-view-wrap {
        padding: 4px 0 32px 0;
    }

    /* ── Page Header ── */
    .sv-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .sv-head-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .sv-head-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
        color: #0369a1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(10, 155, 245, 0.15);
    }
    [data-theme="dark"] .sv-head-avatar {
        background: linear-gradient(135deg, #0c4a6e 0%, #075985 100%);
        color: #38bdf8;
    }
    .sv-head-left h1 {
        font-size: clamp(22px, 3.5vw, 26px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink);
        margin: 0 0 4px 0;
    }
    .sv-head-left p {
        color: var(--mut);
        font-size: 13.5px;
        margin: 0;
    }
    /* ── Bottom Management Card ── */
    .sv-manage-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        padding: 24px;
        margin-top: 8px;
    }
    .sv-manage-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
    }
    .sv-manage-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: var(--tint);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    [data-theme="dark"] .sv-manage-header-icon {
        background: rgba(10, 155, 245, 0.15);
        color: #38bdf8;
    }
    .sv-manage-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.25;
        margin: 0;
    }
    .sv-manage-sub {
        font-size: 12.5px;
        color: var(--mut);
        margin-top: 3px;
    }
    .sv-manage-body {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .sv-btn-done {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        height: 46px;
        padding: 0 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        background: linear-gradient(135deg, var(--brand, #0a9bf5) 0%, #1a7fe0 100%);
        color: #ffffff !important;
        border: none;
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.28);
        cursor: pointer;
        text-decoration: none !important;
        transition: all 0.18s ease;
        width: 100%;
        box-sizing: border-box;
    }
    .sv-btn-done:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(10, 155, 245, 0.38);
        color: #ffffff !important;
    }
    .sv-completed-banner {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.25);
        color: #10b981;
    }
    .sv-completed-banner i {
        font-size: 22px;
        flex-shrink: 0;
    }
    .sv-completed-banner-title {
        font-weight: 700;
        font-size: 13.5px;
        color: #059669;
        margin: 0 0 2px 0;
    }
    [data-theme="dark"] .sv-completed-banner-title {
        color: #34d399;
    }
    .sv-completed-banner-desc {
        font-size: 12px;
        color: var(--mut);
        margin: 0;
    }
    .sv-actions-row {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
    }
    .sv-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 44px;
        padding: 0 18px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.18s ease;
        cursor: pointer;
        box-sizing: border-box;
        flex: 1;
    }
    .sv-action-btn.wa {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }
    .sv-action-btn.wa:hover {
        background: #10b981;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.28);
    }
    .sv-action-btn.call {
        background: rgba(10, 155, 245, 0.1);
        color: var(--brand, #0a9bf5) !important;
        border: 1px solid rgba(10, 155, 245, 0.25);
    }
    .sv-action-btn.call:hover {
        background: var(--brand, #0a9bf5);
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.28);
    }

    /* ── Stat Cards ── */
    .sv-stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .sv-stat-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: var(--sh);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        transition: transform 0.15s ease;
    }
    .sv-stat-card:hover {
        transform: translateY(-2px);
    }
    .sv-stat-label {
        font-size: 12.5px;
        color: var(--mut);
        margin-bottom: 4px;
        font-weight: 500;
    }
    .sv-stat-val {
        font-size: 18px;
        font-weight: 700;
        color: var(--ink);
        letter-spacing: -0.3px;
    }
    .sv-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .sv-stat-icon.blue {
        background: var(--tint);
        color: var(--brand);
    }
    .sv-stat-icon.green {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }
    .sv-stat-icon.amber {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
    }

    /* ── 2-Column Info Grid ── */
    .sv-grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .sv-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 18px;
        box-shadow: var(--sh);
        overflow: hidden;
    }
    .sv-card-header {
        background: var(--soft);
        border-bottom: 1px solid var(--line);
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .sv-card-header-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        background: var(--tint);
        color: var(--brand);
    }
    .sv-card-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--ink);
        margin: 0;
    }
    .sv-card-body {
        padding: 20px;
    }

    /* ── Detail Row ── */
    .sv-row-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--line);
    }
    .sv-row-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .sv-row-item:first-child {
        padding-top: 0;
    }
    .sv-row-label {
        font-size: 13px;
        color: var(--mut);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sv-row-val {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink);
        text-align: right;
        word-break: break-word;
    }

    /* ── Pill Badges ── */
    .sv-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
    }
    .sv-pill.is-success {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }
    .sv-pill.is-warning {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
    }
    .sv-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    @media (max-width: 768px) {
        .sv-head {
            margin-bottom: 16px;
        }
        .sv-head-left {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 14px !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        .sv-head-avatar {
            width: 44px !important;
            height: 44px !important;
            font-size: 15px !important;
            flex-shrink: 0 !important;
        }
        .sv-head-left > div:not(.sv-head-avatar) {
            min-width: 0 !important;
            flex: 1 1 auto !important;
            overflow: hidden !important;
        }
        .sv-head-left h1 {
            font-size: 21px !important;
            margin: 0 !important;
            line-height: 1.25 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .sv-head-left p {
            font-size: 12px !important;
            margin: 2px 0 0 0 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .sv-manage-card {
            padding: 18px 16px;
        }
        .sv-actions-row {
            display: flex;
            gap: 8px;
            width: 100%;
        }
        .sv-action-btn.wa,
        .sv-action-btn.call {
            flex: 1 1 calc(50% - 4px);
            width: calc(50% - 4px);
        }
    }
</style>

<div class="sv-view-wrap">
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success d-flex align-items-center gap-2 mb-3 rounded-3" style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.25); color: #10b981;">
            <i class="bi bi-check-circle-fill"></i>
            <div><?= htmlspecialchars($this->session->flashdata('success')) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-3 rounded-3" style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.25); color: #ef4444;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?= htmlspecialchars($this->session->flashdata('error')) ?></div>
        </div>
    <?php endif; ?>

    <!-- ═══ Page Header ═══ -->
    <div class="sv-head">
        <div class="sv-head-left">
            <div class="sv-head-avatar"><?= $initials ?></div>
            <div>
                <h1>Service #<?= isset($service->service_number) ? (int) $service->service_number : (int) ($service->id ?? 0) ?></h1>
                <p><?= htmlspecialchars($service->customer_name ?? 'Customer') ?> &bull; <?= htmlspecialchars($service->product_name ?? '-') ?></p>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <?php $this->load->view('admin/partials/send_notification_button', ['notif_entity_type' => 'service', 'notif_entity_id' => (int) ($service->id ?? 0)]); ?>
        </div>
    </div>

    <!-- ═══ Stats Cards ═══ -->
    <div class="sv-stats-row">
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Service Status</div>
                <div class="sv-stat-val">
                    <?php if ($isDone): ?>
                        <span class="sv-pill is-success"><span class="sv-dot"></span> Completed</span>
                    <?php else: ?>
                        <span class="sv-pill is-warning"><span class="sv-dot"></span> Pending</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="sv-stat-icon <?= $isDone ? 'green' : 'amber' ?>">
                <i class="bi <?= $isDone ? 'bi-check-circle-fill' : 'bi-clock-history' ?>"></i>
            </div>
        </div>
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Scheduled Date</div>
                <div class="sv-stat-val" style="font-size: 15px;">
                    <?= !empty($service->service_date) ? date('d M Y', strtotime($service->service_date)) : '-' ?>
                </div>
            </div>
            <div class="sv-stat-icon blue">
                <i class="bi bi-calendar-event"></i>
            </div>
        </div>
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Customer Mobile</div>
                <div class="sv-stat-val" style="font-size: 15px;">
                    <?php if (!empty($cleanMobile)): ?>
                        <a href="tel:<?= $cleanMobile ?>" style="color: var(--brand); text-decoration: none;">
                            <?= htmlspecialchars($cleanMobile) ?>
                        </a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </div>
            </div>
            <div class="sv-stat-icon green">
                <i class="bi bi-telephone"></i>
            </div>
        </div>
    </div>

    <!-- ═══ 2-Column Info Grid ═══ -->
    <div class="sv-grid-2">
        <!-- Customer Details -->
        <div class="sv-card">
            <div class="sv-card-header">
                <div class="sv-card-header-icon"><i class="bi bi-person"></i></div>
                <h5>Customer Details</h5>
            </div>
            <div class="sv-card-body">
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-person"></i> Customer Name</div>
                    <div class="sv-row-val"><?= htmlspecialchars($service->customer_name ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-telephone"></i> Mobile Number</div>
                    <div class="sv-row-val">
                        <?php if (!empty($cleanMobile)): ?>
                            <a href="tel:<?= $cleanMobile ?>" style="color: var(--brand); text-decoration: none;">
                                <?= htmlspecialchars($service->customer_mobile) ?>
                            </a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-geo-alt"></i> Address</div>
                    <div class="sv-row-val"><?= htmlspecialchars($service->customer_address ?? '-') ?></div>
                </div>
            </div>
        </div>

        <!-- Service Details -->
        <div class="sv-card">
            <div class="sv-card-header">
                <div class="sv-card-header-icon"><i class="bi bi-wrench-adjustable"></i></div>
                <h5>Service Details</h5>
            </div>
            <div class="sv-card-body">
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-box-seam"></i> Product</div>
                    <div class="sv-row-val"><?= htmlspecialchars($service->product_name ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-hash"></i> Service Number</div>
                    <div class="sv-row-val">Service #<?= isset($service->service_number) ? (int) $service->service_number : '-' ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-calendar3"></i> Scheduled Date</div>
                    <div class="sv-row-val">
                        <?= !empty($service->service_date) ? date('d M Y, h:i A', strtotime($service->service_date)) : '-' ?>
                    </div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-shield-check"></i> Status</div>
                    <div class="sv-row-val">
                        <?php if ($isDone): ?>
                            <span class="sv-pill is-success"><span class="sv-dot"></span> Done</span>
                        <?php else: ?>
                            <span class="sv-pill is-warning"><span class="sv-dot"></span> Pending</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ Bottom Service Actions Card ═══ -->
    <div class="sv-manage-card">
        <div class="sv-manage-header">
            <div class="sv-manage-header-icon">
                <i class="bi bi-wrench-adjustable"></i>
            </div>
            <div>
                <div class="sv-manage-title">Service Actions</div>
                <div class="sv-manage-sub">Manage service status and reach out to customer</div>
            </div>
        </div>

        <div class="sv-manage-body">
            <?php if (!$isDone): ?>
                <a href="<?= site_url('admin/service/mark_done/' . $service->id) ?>" class="sv-btn-done" data-confirm="Are you sure you want to mark this service as completed?">
                    <i class="bi bi-check2-circle"></i> <span>Mark Completed</span>
                </a>
            <?php else: ?>
                <div class="sv-completed-banner">
                    <i class="bi bi-patch-check-fill"></i>
                    <div>
                        <div class="sv-completed-banner-title">Service Completed</div>
                        <div class="sv-completed-banner-desc">This scheduled maintenance service has already been marked as done.</div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($cleanMobile)): ?>
                <div class="sv-actions-row">
                    <a href="https://wa.me/91<?= $cleanMobile ?>" target="_blank" class="sv-action-btn wa" title="WhatsApp Customer">
                        <i class="bi bi-whatsapp"></i> <span>WhatsApp</span>
                    </a>
                    <a href="tel:<?= $cleanMobile ?>" class="sv-action-btn call" title="Call Customer">
                        <i class="bi bi-telephone-fill"></i> <span>Call</span>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
