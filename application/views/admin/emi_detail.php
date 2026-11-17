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
    .sv-head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .sv-btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--card);
        color: var(--ink) !important;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sv-btn-back:hover {
        background: var(--soft);
        color: var(--brand) !important;
        border-color: var(--brand);
    }
    .sv-btn-wa {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(16, 185, 129, 0.12);
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.25);
        border-radius: 12px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .sv-btn-wa:hover {
        background: #10b981;
        color: #ffffff !important;
    }
    .sv-btn-call {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--tint);
        color: var(--brand) !important;
        border: 1px solid rgba(10, 155, 245, 0.25);
        border-radius: 12px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .sv-btn-call:hover {
        background: var(--brand);
        color: #ffffff !important;
    }
    .sv-btn-done-lg {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--btn);
        color: #ffffff !important;
        border: 0;
        border-radius: 12px;
        padding: 10px 20px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        box-shadow: 0 4px 12px rgba(10, 155, 245, 0.28);
        transition: all 0.15s ease;
    }
    .sv-btn-done-lg:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(10, 155, 245, 0.38);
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
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
            margin-bottom: 20px;
        }
        .sv-head-left {
            width: 100%;
            gap: 12px;
        }
        .sv-head-avatar {
            width: 44px;
            height: 44px;
            font-size: 15px;
        }
        .sv-head-left h1 {
            font-size: 21px;
            margin: 0;
            line-height: 1.25;
        }
        .sv-head-left p {
            font-size: 12px;
            margin: 2px 0 0 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sv-head-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            width: 100%;
        }
        .sv-head-actions > * {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 10px;
            font-size: 12.5px;
            border-radius: 12px;
            text-align: center;
            white-space: nowrap;
        }
        .sv-btn-back {
            grid-column: 1 / -1;
            order: -1;
        }
    }
</style>

<div class="sv-view-wrap">
    <!-- ═══ Page Header ═══ -->
    <div class="sv-head">
        <div class="sv-head-left">
            <div class="sv-head-avatar"><?= $initials ?></div>
            <div>
                <h1>EMI Installment #<?= isset($emi->emi_number) ? (int) $emi->emi_number : (int) ($emi->id ?? 0) ?></h1>
                <p><?= htmlspecialchars($emi->customer_name ?? 'Customer') ?> &bull; <?= htmlspecialchars($emi->product_name ?? '-') ?></p>
            </div>
        </div>
        <div class="sv-head-actions">
            <?php if (!$isPaid): ?>
                <a href="<?= site_url('admin/emi/mark_paid/' . $emi->id) ?>" class="sv-btn-done-lg" onclick="return confirm('Mark this EMI as paid?')">
                    <i class="bi bi-check2-circle"></i> Mark Paid
                </a>
            <?php endif; ?>
            <?php if (!empty($cleanMobile)): ?>
                <a href="https://wa.me/91<?= $cleanMobile ?>" target="_blank" class="sv-btn-wa" title="WhatsApp Customer">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
                <a href="tel:<?= $cleanMobile ?>" class="sv-btn-call" title="Call Customer">
                    <i class="bi bi-telephone-fill"></i> Call
                </a>
            <?php endif; ?>
            <a href="<?= site_url('admin/orders/order_list') ?>" class="sv-btn-back">
                <i class="bi bi-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>

    <!-- ═══ Stats Cards ═══ -->
    <div class="sv-stats-row">
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Installment Amount</div>
                <div class="sv-stat-val">₹<?= number_format($amount, 2) ?></div>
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
                    <div class="sv-row-val" style="color: var(--brand); font-weight: 700;">₹<?= number_format($amount, 2) ?></div>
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
</div>
