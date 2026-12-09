<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$amount = isset($emi->emi_amount) && $emi->emi_amount !== null && $emi->emi_amount !== ''
    ? (float) $emi->emi_amount
    : ((isset($emi->amount) && $emi->amount !== null && $emi->amount !== '') ? (float) $emi->amount : 0);
$isPaid = ((string) ($emi->status ?? 0) === '1' || strtolower((string) ($emi->status ?? '')) === 'paid');
$dueDate = !empty($emi->emi_date) ? $emi->emi_date : (!empty($emi->due_date) ? $emi->due_date : '');
$initials = strtoupper(substr((string) ($emi->customer_name ?? 'CU'), 0, 2));
$cleanMobile = preg_replace('/\D+/', '', (string) ($emi->customer_mobile ?? ''));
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
    .emi-manage-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        padding: 24px;
        margin-top: 8px;
    }
    .emi-manage-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
    }
    .emi-manage-header-icon {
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
    [data-theme="dark"] .emi-manage-header-icon {
        background: rgba(10, 155, 245, 0.15);
        color: #38bdf8;
    }
    .emi-manage-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.25;
        margin: 0;
    }
    .emi-manage-sub {
        font-size: 12.5px;
        color: var(--mut);
        margin-top: 3px;
    }
    .emi-manage-body {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .emi-btn-pay {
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
    .emi-btn-pay:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(10, 155, 245, 0.38);
        color: #ffffff !important;
    }
    .emi-paid-banner {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.25);
        color: #10b981;
    }
    .emi-paid-banner i {
        font-size: 22px;
        flex-shrink: 0;
    }
    .emi-paid-banner-title {
        font-weight: 700;
        font-size: 13.5px;
        color: #059669;
        margin: 0 0 2px 0;
    }
    [data-theme="dark"] .emi-paid-banner-title {
        color: #34d399;
    }
    .emi-paid-banner-desc {
        font-size: 12px;
        color: var(--mut);
        margin: 0;
    }
    .emi-actions-row {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
    }
    .emi-action-btn {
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
    .emi-action-btn.wa {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }
    .emi-action-btn.wa:hover {
        background: #10b981;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.28);
    }
    .emi-action-btn.call {
        background: rgba(10, 155, 245, 0.1);
        color: var(--brand, #0a9bf5) !important;
        border: 1px solid rgba(10, 155, 245, 0.25);
    }
    .emi-action-btn.call:hover {
        background: var(--brand, #0a9bf5);
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.28);
    }
    .emi-btn-order {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
        padding: 0 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        background: var(--soft);
        color: var(--ink) !important;
        border: 1px solid var(--line);
        text-decoration: none !important;
        transition: all 0.18s ease;
        width: 100%;
        box-sizing: border-box;
    }
    .emi-btn-order:hover {
        background: var(--card);
        color: var(--brand) !important;
        border-color: var(--brand);
        transform: translateY(-1px);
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
        font-size: 20px;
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
        .emi-manage-card {
            padding: 18px 16px;
        }
        .emi-actions-row {
            display: flex;
            gap: 8px;
            width: 100%;
        }
        .emi-action-btn.wa,
        .emi-action-btn.call {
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
                <h1>EMI Installment #<?= isset($emi->emi_number) ? (int) $emi->emi_number : (int) ($emi->id ?? 0) ?></h1>
                <p><?= htmlspecialchars($emi->customer_name ?? 'Customer') ?> &bull; <?= htmlspecialchars($emi->product_name ?? '-') ?></p>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <?php $this->load->view('admin/partials/send_notification_button', ['notif_entity_type' => 'emi', 'notif_entity_id' => (int) ($emi->id ?? 0)]); ?>
        </div>
    </div>

    <!-- ═══ Stats Cards ═══ -->
    <div class="sv-stats-row">
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Installment Amount</div>
                <div class="sv-stat-val">₹<?= (floor($amount) == $amount ? number_format($amount, 0) : number_format($amount, 2)) ?></div>
            </div>
            <div class="sv-stat-icon blue">
                <i class="bi bi-wallet2"></i>
            </div>
        </div>
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Payment Status</div>
                <div class="sv-stat-val">
                    <?php if ($isPaid): ?>
                        <span class="sv-pill is-success"><span class="sv-dot"></span> Paid</span>
                    <?php else: ?>
                        <span class="sv-pill is-warning"><span class="sv-dot"></span> Pending</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="sv-stat-icon <?= $isPaid ? 'green' : 'amber' ?>">
                <i class="bi <?= $isPaid ? 'bi-check-circle-fill' : 'bi-clock-history' ?>"></i>
            </div>
        </div>
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Due Date</div>
                <div class="sv-stat-val" style="font-size: 15px;">
                    <?= !empty($dueDate) ? date('d M Y', strtotime($dueDate)) : '-' ?>
                </div>
            </div>
            <div class="sv-stat-icon blue">
                <i class="bi bi-calendar-event"></i>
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
                    <div class="sv-row-val"><?= htmlspecialchars($emi->customer_name ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-telephone"></i> Mobile Number</div>
                    <div class="sv-row-val">
                        <?php if (!empty($cleanMobile)): ?>
                            <a href="tel:<?= $cleanMobile ?>" style="color: var(--brand); text-decoration: none;">
                                <?= htmlspecialchars($emi->customer_mobile) ?>
                            </a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-geo-alt"></i> Address</div>
                    <div class="sv-row-val"><?= htmlspecialchars($emi->customer_address ?? '-') ?></div>
                </div>
            </div>
        </div>

        <!-- EMI Details -->
        <div class="sv-card">
            <div class="sv-card-header">
                <div class="sv-card-header-icon"><i class="bi bi-credit-card"></i></div>
                <h5>Installment Details</h5>
            </div>
            <div class="sv-card-body">
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-box-seam"></i> Product</div>
                    <div class="sv-row-val"><?= htmlspecialchars($emi->product_name ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-hash"></i> EMI Number</div>
                    <div class="sv-row-val">Installment #<?= isset($emi->emi_number) ? (int) $emi->emi_number : '-' ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-currency-rupee"></i> Amount Due</div>
                    <div class="sv-row-val" style="color: var(--brand); font-weight: 700;">₹<?= (floor($amount) == $amount ? number_format($amount, 0) : number_format($amount, 2)) ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-calendar3"></i> Due Date</div>
                    <div class="sv-row-val">
                        <?= !empty($dueDate) ? date('d M Y', strtotime($dueDate)) : '-' ?>
                    </div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-shield-check"></i> Status</div>
                    <div class="sv-row-val">
                        <?php if ($isPaid): ?>
                            <span class="sv-pill is-success"><span class="sv-dot"></span> Paid</span>
                        <?php else: ?>
                            <span class="sv-pill is-warning"><span class="sv-dot"></span> Pending</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ Bottom Installment Actions Card ═══ -->
    <div class="emi-manage-card">
        <div class="emi-manage-header">
            <div class="emi-manage-header-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <div>
                <div class="emi-manage-title">Installment Actions</div>
                <div class="emi-manage-sub">Manage payment status and customer communication</div>
            </div>
        </div>

        <div class="emi-manage-body">
            <?php if (!$isPaid): ?>
                <a href="<?= site_url('admin/emi/mark_paid/' . $emi->id) ?>" class="emi-btn-pay" data-confirm="Are you sure you want to mark this EMI installment as paid?">
                    <i class="bi bi-check2-circle"></i> <span>Mark Paid</span>
                </a>
            <?php else: ?>
                <div class="emi-paid-banner">
                    <i class="bi bi-patch-check-fill"></i>
                    <div>
                        <div class="emi-paid-banner-title">Installment Paid</div>
                        <div class="emi-paid-banner-desc">This payment has been marked as collected and verified.</div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($cleanMobile)): ?>
                <div class="emi-actions-row">
                    <a href="https://wa.me/91<?= $cleanMobile ?>" target="_blank" class="emi-action-btn wa" title="WhatsApp Customer">
                        <i class="bi bi-whatsapp"></i> <span>WhatsApp</span>
                    </a>
                    <a href="tel:<?= $cleanMobile ?>" class="emi-action-btn call" title="Call Customer">
                        <i class="bi bi-telephone-fill"></i> <span>Call</span>
                    </a>
                </div>
            <?php endif; ?>

            <?php if (!empty($emi->order_id)): ?>
                <a href="<?= site_url('admin/orders/view/' . (int) $emi->order_id) ?>" class="emi-btn-order" title="View Associated Order">
                    <i class="bi bi-bag-check"></i> <span>View Order</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
