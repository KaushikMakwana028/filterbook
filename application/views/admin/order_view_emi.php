<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$price = (float) ($order->price ?? 0);
$downPayment = (float) ($order->down_payment ?? 0);
$total_emis = !empty($emis) ? count($emis) : max(1, (int) ($order->emi_duration ?? 0));

$paid_emis = 0;
if (!empty($emis)) {
    foreach ($emis as $e) {
        if ((string) $e->status === '1' || strtolower((string) $e->status) === 'paid') {
            $paid_emis++;
        }
    }
}
$pending_emis = max(0, $total_emis - $paid_emis);

$emi_amount = !empty($order->emi_amount) && (float) $order->emi_amount > 0
    ? (float) $order->emi_amount
    : ($total_emis > 0 ? round(($price - $downPayment) / $total_emis, 0) : 0);

$total_collected = $downPayment + ($paid_emis * $emi_amount);
$remaining_balance = max(0, $price - $total_collected);
$collection_progress = $price > 0 ? min(100, round(($total_collected / $price) * 100)) : 0;

$total_services = !empty($services) ? count($services) : 0;
$completed_services = 0;
if (!empty($services)) {
    foreach ($services as $s) {
        if ((int) $s->status === 1) {
            $completed_services++;
        }
    }
}
$pending_services = $total_services - $completed_services;
$service_progress = $total_services > 0 ? round(($completed_services / $total_services) * 100) : 0;

$initials = strtoupper(substr((string) ($order->customer_name ?? 'CU'), 0, 2));
$cleanMobile = preg_replace('/\D+/', '', (string) ($order->customer_mobile ?? ''));
if (strlen($cleanMobile) > 10) {
    $cleanMobile = substr($cleanMobile, -10);
}
$orderCode = !empty($order->order_id) ? $order->order_id : ('ORD-' . str_pad((string) ($order->id ?? 0), 5, '0', STR_PAD_LEFT));
?>

<style>
    /* ══════ Order Detail (EMI Flow) · FilterBook Design System ══════ */
    .ov-view-wrap {
        padding: 4px 0 32px 0;
        font-family: var(--font, 'Poppins', sans-serif);
        color: var(--ink, #0f172a);
    }

    /* ── Page Header ── */
    .ov-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .ov-head-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .ov-head-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
        color: #0284c7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.18);
    }
    [data-theme="dark"] .ov-head-avatar {
        background: linear-gradient(135deg, #0c4a6e 0%, #075985 100%);
        color: #38bdf8;
    }
    .ov-head-left h1 {
        font-size: clamp(22px, 3.5vw, 26px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink, #0f172a);
        margin: 0 0 4px 0;
    }
    .ov-head-left p {
        color: var(--mut, #64748b);
        font-size: 13.5px;
        margin: 0;
    }
    .ov-head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ov-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .ov-btn-back {
        background: var(--card, #ffffff);
        color: var(--ink, #0f172a) !important;
        border: 1px solid var(--line, #e2e8f0);
    }
    .ov-btn-back:hover {
        background: var(--soft, #f8fafc);
        color: var(--brand, #0284c7) !important;
        border-color: var(--brand, #0284c7);
    }
    .ov-btn-edit {
        background: var(--soft, #f8fafc);
        color: var(--brand, #0284c7) !important;
        border: 1px solid rgba(2, 132, 199, 0.25);
    }
    .ov-btn-edit:hover {
        background: var(--brand, #0284c7);
        color: #ffffff !important;
    }
    .ov-btn-wa {
        background: #10b981;
        color: #ffffff !important;
        border: none;
        box-shadow: 0 3px 10px rgba(16, 185, 129, 0.25);
    }
    .ov-btn-wa:hover {
        background: #059669;
        transform: translateY(-1px);
    }
    .ov-btn-del {
        background: #fef2f2;
        color: #ef4444 !important;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }
    .ov-btn-del:hover {
        background: #ef4444;
        color: #ffffff !important;
    }

    /* ── KPI Stat Cards ── */
    .ov-kpi-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .ov-kpi-card {
        background: var(--card, #ffffff);
        border: 1px solid var(--line, #e2e8f0);
        border-radius: 18px;
        padding: 18px 20px;
        box-shadow: var(--sh, 0 1px 3px rgba(0, 0, 0, 0.05));
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        transition: transform 0.15s ease;
    }
    .ov-kpi-card:hover {
        transform: translateY(-2px);
    }
    .ov-kpi-label {
        font-size: 12px;
        color: var(--mut, #64748b);
        margin-bottom: 4px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .ov-kpi-val {
        font-size: 21px;
        font-weight: 700;
        color: var(--ink, #0f172a);
        letter-spacing: -0.3px;
        line-height: 1.2;
    }
    .ov-kpi-sub {
        font-size: 11.5px;
        color: var(--mut, #64748b);
        margin-top: 3px;
    }
    .ov-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }
    .ov-kpi-icon.blue {
        background: var(--tint, #e0f2fe);
        color: var(--brand, #0284c7);
    }
    .ov-kpi-icon.green {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }
    .ov-kpi-icon.amber {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
    }
    .ov-kpi-icon.purple {
        background: rgba(139, 92, 246, 0.12);
        color: #8b5cf6;
    }

    /* ── Info Cards Grid ── */
    .ov-grid-3 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .ov-info-card {
        background: var(--card, #ffffff);
        border: 1px solid var(--line, #e2e8f0);
        border-radius: 18px;
        box-shadow: var(--sh, 0 1px 3px rgba(0, 0, 0, 0.05));
        overflow: hidden;
    }
    .ov-card-head {
        background: var(--soft, #f8fafc);
        border-bottom: 1px solid var(--line, #e2e8f0);
        padding: 14px 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ov-card-head-ico {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        background: var(--tint, #e0f2fe);
        color: var(--brand, #0284c7);
    }
    .ov-card-head h5 {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink, #0f172a);
        margin: 0;
    }
    .ov-card-body {
        padding: 18px 20px;
    }
    .ov-row-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--line, #e2e8f0);
    }
    .ov-row-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .ov-row-item:first-child {
        padding-top: 0;
    }
    .ov-row-lbl {
        font-size: 12.5px;
        color: var(--mut, #64748b);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .ov-row-val {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink, #0f172a);
        text-align: right;
        word-break: break-word;
    }

    /* ── Schedule Card Container ── */
    .ov-sched-card {
        background: var(--card, #ffffff);
        border: 1px solid var(--line, #e2e8f0);
        border-radius: 20px;
        box-shadow: var(--sh, 0 1px 3px rgba(0, 0, 0, 0.05));
        overflow: hidden;
        margin-bottom: 24px;
    }
    .ov-sched-header {
        background: var(--soft, #f8fafc);
        border-bottom: 1px solid var(--line, #e2e8f0);
        padding: 16px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .ov-sched-title {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ov-sched-title h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--ink, #0f172a);
        margin: 0;
    }

    /* Progress bar */
    .ov-progress-box {
        padding: 16px 22px 8px 22px;
        background: var(--card, #ffffff);
        border-bottom: 1px solid var(--line, #e2e8f0);
    }
    .ov-prog-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12.5px;
        color: var(--mut, #64748b);
        margin-bottom: 8px;
        font-weight: 600;
    }
    .ov-prog-bg {
        height: 8px;
        background: var(--soft, #f8fafc);
        border-radius: 999px;
        overflow: hidden;
        border: 1px solid var(--line, #e2e8f0);
    }
    .ov-prog-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--brand, #0284c7) 0%, #10b981 100%);
        border-radius: 999px;
        transition: width 0.4s ease;
    }

    /* Table */
    .ov-tbl-wrap {
        overflow-x: auto;
    }
    .ov-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .ov-table th {
        background: var(--soft, #f8fafc);
        color: var(--mut, #64748b);
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 22px;
        border-bottom: 1px solid var(--line, #e2e8f0);
        text-align: left;
    }
    .ov-table td {
        padding: 14px 22px;
        border-bottom: 1px solid var(--line, #e2e8f0);
        color: var(--ink, #0f172a);
        vertical-align: middle;
    }
    .ov-table tbody tr:last-child td {
        border-bottom: none;
    }
    .ov-table tbody tr:hover td {
        background: rgba(2, 132, 199, 0.02);
    }

    /* Badges & Action Buttons */
    .ov-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
    }
    .ov-pill.success {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }
    .ov-pill.warning {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
    }
    .ov-pill.blue {
        background: var(--tint, #e0f2fe);
        color: var(--brand, #0284c7);
    }
    .ov-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .ov-btn-done {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #10b981;
        color: #ffffff !important;
        border: 0;
        border-radius: 10px;
        padding: 6px 14px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none !important;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);
        transition: all 0.15s ease;
    }
    .ov-btn-done:hover {
        background: #059669;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
    }
    .ov-done-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #10b981;
        font-size: 13px;
        font-weight: 600;
    }

    /* Responsive Mobile Layout (< 768px) */
    @media (max-width: 768px) {
        .ov-head {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        .ov-head-left {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 14px !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        .ov-head-avatar {
            width: 44px !important;
            height: 44px !important;
            font-size: 15px !important;
            flex-shrink: 0 !important;
        }
        .ov-head-left > div:not(.ov-head-avatar) {
            min-width: 0 !important;
            flex: 1 1 auto !important;
            overflow: hidden !important;
        }
        .ov-head-left h1 {
            font-size: 21px !important;
            margin: 0 !important;
            line-height: 1.25 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .ov-head-left p {
            font-size: 12px !important;
            margin: 2px 0 0 0 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .ov-head-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            width: 100%;
        }
        .ov-head-actions > * {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 10px;
            font-size: 13px;
            border-radius: 12px;
            text-align: center;
            white-space: nowrap;
            height: 42px;
            box-sizing: border-box;
        }
        .ov-btn-back {
            display: none !important;
        }
        .ov-btn-edit {
            width: 100% !important;
            flex: 1 1 100% !important;
            order: 1;
        }
        .ov-btn-wa {
            flex: 1 1 calc(50% - 4px) !important;
            width: calc(50% - 4px) !important;
            order: 2;
        }
        .ov-btn-del {
            flex: 1 1 calc(50% - 4px) !important;
            width: calc(50% - 4px) !important;
            order: 3;
        }

        /* Mobile Schedule Cards */
        .ov-table thead {
            display: none;
        }
        .ov-table,
        .ov-table tbody {
            display: block;
            width: 100%;
        }
        .ov-table tbody tr {
            display: block;
            padding: 14px 16px;
            border-bottom: 1px solid var(--line, #e2e8f0);
        }
        .ov-table tbody tr:last-child {
            border-bottom: none;
        }
        .ov-table td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 0;
            border: none;
        }
        .ov-table td::before {
            content: attr(data-label);
            font-size: 11.5px;
            color: var(--mut, #64748b);
            font-weight: 600;
            text-transform: uppercase;
        }
        .ov-table td:last-child {
            border-top: 1px dashed var(--line, #e2e8f0);
            padding-top: 8px;
            margin-top: 6px;
        }
    }
</style>

<div class="ov-view-wrap">
    <!-- ═══ Page Header ═══ -->
    <div class="ov-head">
        <div class="ov-head-left">
            <div class="ov-head-avatar"><?= $initials ?></div>
            <div>
                <h1><?= htmlspecialchars($orderCode) ?></h1>
                <p>EMI Order for <?= htmlspecialchars($order->product_name ?? '-') ?> &bull; <?= htmlspecialchars($order->customer_name ?? '-') ?></p>
            </div>
        </div>
        <div class="ov-head-actions">
            <?php $this->load->view('admin/partials/send_notification_button', ['notif_entity_type' => 'order', 'notif_entity_id' => (int) ($order->id ?? 0)]); ?>
            <a href="<?= site_url('admin/orders/edit/' . (int) $order->id) ?>" class="ov-btn ov-btn-edit">
                <i class="bi bi-pencil"></i> Edit Order
            </a>
            <?php if (!empty($cleanMobile)): ?>
                <a href="https://wa.me/91<?= $cleanMobile ?>" target="_blank" class="ov-btn ov-btn-wa">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
            <?php endif; ?>
            <a href="<?= site_url('admin/orders/delete/' . (int) $order->id) ?>" class="ov-btn ov-btn-del"
               data-confirm="Are you sure you want to delete order <?= htmlspecialchars($orderCode) ?>?">
                <i class="bi bi-trash3"></i> Delete
            </a>
            <!-- <a href="<?= base_url('admin/orders/order_list'); ?>" class="ov-btn ov-btn-back">
                <i class="bi bi-arrow-left"></i> Back to Orders
            </a> -->
        </div>
    </div>

    <!-- ═══ Top KPI Stat Cards ═══ -->
    <div class="ov-kpi-row">
        <div class="ov-kpi-card">
            <div>
                <div class="ov-kpi-label">Total Order Price</div>
                <div class="ov-kpi-val">₹<?= number_format($price, 2) ?></div>
                <div class="ov-kpi-sub">Down Payment: ₹<?= number_format($downPayment, 2) ?></div>
            </div>
            <div class="ov-kpi-icon blue">
                <i class="bi bi-currency-rupee"></i>
            </div>
        </div>

        <div class="ov-kpi-card">
            <div>
                <div class="ov-kpi-label">Monthly EMI</div>
                <div class="ov-kpi-val">₹<?= (floor($emi_amount) == $emi_amount ? number_format($emi_amount, 0) : number_format($emi_amount, 2)) ?></div>
                <div class="ov-kpi-sub"><?= $total_emis ?> monthly installments</div>
            </div>
            <div class="ov-kpi-icon purple">
                <i class="bi bi-calendar-event"></i>
            </div>
        </div>

        <div class="ov-kpi-card">
            <div>
                <div class="ov-kpi-label">Collected Amount</div>
                <div class="ov-kpi-val" style="color: #10b981;">₹<?= number_format($total_collected, 2) ?></div>
                <div class="ov-kpi-sub"><?= $paid_emis ?> of <?= $total_emis ?> installments paid (<?= $collection_progress ?>%)</div>
            </div>
            <div class="ov-kpi-icon green">
                <i class="bi bi-check2-circle"></i>
            </div>
        </div>

        <div class="ov-kpi-card">
            <div>
                <div class="ov-kpi-label">Remaining Balance</div>
                <div class="ov-kpi-val" style="color: #f59e0b;">₹<?= number_format($remaining_balance, 2) ?></div>
                <div class="ov-kpi-sub"><?= $pending_emis ?> installments remaining</div>
            </div>
            <div class="ov-kpi-icon amber">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
    </div>

    <!-- ═══ 3 Info Cards ═══ -->
    <div class="ov-grid-3">
        <!-- Customer Details -->
        <div class="ov-info-card">
            <div class="ov-card-head">
                <div class="ov-card-head-ico"><i class="bi bi-person"></i></div>
                <h5>Customer Information</h5>
            </div>
            <div class="ov-card-body">
                <div class="ov-row-item">
                    <div class="ov-row-lbl"><i class="bi bi-person"></i> Full Name</div>
                    <div class="ov-row-val"><?= htmlspecialchars($order->customer_name ?? '-') ?></div>
                </div>
                <div class="ov-row-item">
                    <div class="ov-row-lbl"><i class="bi bi-telephone"></i> Mobile</div>
                    <div class="ov-row-val">
                        <?php if (!empty($cleanMobile)): ?>
                            <a href="tel:<?= $cleanMobile ?>" style="color: var(--brand); text-decoration: none;">
                                <?= htmlspecialchars($order->customer_mobile) ?>
                            </a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                </div>
                <div class="ov-row-item">
                    <div class="ov-row-lbl"><i class="bi bi-geo-alt"></i> Address</div>
                    <div class="ov-row-val"><?= htmlspecialchars($order->customer_address ?? '-') ?></div>
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div class="ov-info-card">
            <div class="ov-card-head">
                <div class="ov-card-head-ico"><i class="bi bi-box-seam"></i></div>
                <h5>Product Information</h5>
            </div>
            <div class="ov-card-body">
                <div class="ov-row-item">
                    <div class="ov-row-lbl"><i class="bi bi-box-seam"></i> Product Name</div>
                    <div class="ov-row-val"><?= htmlspecialchars($order->product_name ?? '-') ?></div>
                </div>
                <div class="ov-row-item">
                    <div class="ov-row-lbl"><i class="bi bi-tag"></i> Model</div>
                    <div class="ov-row-val"><?= htmlspecialchars($order->product_modal ?? '-') ?></div>
                </div>
                <div class="ov-row-item">
                    <div class="ov-row-lbl"><i class="bi bi-calendar-event"></i> Purchased On</div>
                    <div class="ov-row-val">
                        <?= !empty($order->date_of_purchase) ? date('d M Y', strtotime($order->date_of_purchase)) : '-' ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Details -->
        <div class="ov-info-card">
            <div class="ov-card-head">
                <div class="ov-card-head-ico"><i class="bi bi-credit-card"></i></div>
                <h5>Payment &amp; EMI Overview</h5>
            </div>
            <div class="ov-card-body">
                <div class="ov-row-item">
                    <div class="ov-row-lbl"><i class="bi bi-wallet2"></i> Payment Mode</div>
                    <div class="ov-row-val">
                        <span class="ov-pill warning"><span class="ov-dot"></span> Installment / EMI</span>
                    </div>
                </div>
                <div class="ov-row-item">
                    <div class="ov-row-lbl"><i class="bi bi-arrow-down-circle"></i> Down Payment</div>
                    <div class="ov-row-val">₹<?= number_format($downPayment, 2) ?></div>
                </div>
                <div class="ov-row-item">
                    <div class="ov-row-lbl"><i class="bi bi-shield-check"></i> Overall Status</div>
                    <div class="ov-row-val">
                        <?php if ($remaining_balance <= 0): ?>
                            <span class="ov-pill success"><span class="ov-dot"></span> Fully Settled</span>
                        <?php else: ?>
                            <span class="ov-pill blue"><span class="ov-dot"></span> Active Collection</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ EMI Installment Schedule Card ═══ -->
    <div class="ov-sched-card">
        <div class="ov-sched-header">
            <div class="ov-sched-title">
                <i class="bi bi-calendar2-check" style="font-size: 18px; color: var(--brand);"></i>
                <h5>EMI Installment Schedule</h5>
            </div>
            <span class="ov-pill blue"><?= $paid_emis ?> of <?= $total_emis ?> Installments Paid</span>
        </div>

        <?php if ($total_emis > 0): ?>
            <div class="ov-progress-box">
                <div class="ov-prog-meta">
                    <span>Payment Progress</span>
                    <span>Collected: ₹<?= number_format($total_collected, 2) ?> of ₹<?= number_format($price, 2) ?> (<?= $collection_progress ?>%)</span>
                </div>
                <div class="ov-prog-bg">
                    <div class="ov-prog-fill" style="width: <?= $collection_progress ?>%;"></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="ov-tbl-wrap">
            <table class="ov-table">
                <thead>
                    <tr>
                        <th style="width: 100px;">Installment</th>
                        <th>Scheduled Due Date</th>
                        <th>Installment Amount</th>
                        <th>Payment Status</th>
                        <th style="text-align: right; width: 140px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($emis)): ?>
                        <?php foreach ($emis as $e):
                            $isPaid = ((string) $e->status === '1' || strtolower((string) $e->status) === 'paid');
                        ?>
                            <tr>
                                <td data-label="Installment">
                                    <span style="font-weight: 700; color: var(--ink);">EMI #<?= htmlspecialchars($e->emi_number) ?></span>
                                </td>
                                <td data-label="Due Date">
                                    <span style="display: inline-flex; align-items: center; gap: 6px; color: var(--mut);">
                                        <i class="bi bi-calendar3"></i>
                                        <?= date('d M Y', strtotime($e->emi_date)) ?>
                                    </span>
                                </td>
                                <td data-label="Amount">
                                    <span style="font-weight: 700; color: var(--ink);">₹<?= (floor($emi_amount) == $emi_amount ? number_format($emi_amount, 0) : number_format($emi_amount, 2)) ?></span>
                                </td>
                                <td data-label="Status">
                                    <?php if ($isPaid): ?>
                                        <span class="ov-pill success"><span class="ov-dot"></span> Paid</span>
                                    <?php else: ?>
                                        <span class="ov-pill warning"><span class="ov-dot"></span> Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Action" style="text-align: right;">
                                    <?php if (!$isPaid): ?>
                                        <a href="<?= site_url('admin/orders/update_emi/' . (int) $e->id) ?>"
                                           class="ov-btn-done"
                                           data-confirm="Mark EMI #<?= $e->emi_number ?> as paid?">
                                            <i class="bi bi-check-lg"></i> Mark Paid
                                        </a>
                                    <?php else: ?>
                                        <span class="ov-done-badge">
                                            <i class="bi bi-check-circle-fill"></i> Completed
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px 20px; color: var(--mut);">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                                No EMI installment records found for this order.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ═══ Service Schedule Card ═══ -->
    <div class="ov-sched-card">
        <div class="ov-sched-header">
            <div class="ov-sched-title">
                <i class="bi bi-wrench-adjustable" style="font-size: 18px; color: var(--brand);"></i>
                <h5>Service Schedule</h5>
            </div>
            <span class="ov-pill blue"><?= $completed_services ?> of <?= $total_services ?> Services Completed</span>
        </div>

        <?php if ($total_services > 0): ?>
            <div class="ov-progress-box">
                <div class="ov-prog-meta">
                    <span>Service Fulfillment</span>
                    <span>Completed: <?= $completed_services ?> of <?= $total_services ?> (<?= $service_progress ?>%)</span>
                </div>
                <div class="ov-prog-bg">
                    <div class="ov-prog-fill" style="width: <?= $service_progress ?>%;"></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="ov-tbl-wrap">
            <table class="ov-table">
                <thead>
                    <tr>
                        <th style="width: 100px;">Service #</th>
                        <th>Scheduled Date</th>
                        <th>Service Status</th>
                        <th style="text-align: right; width: 140px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($services)): ?>
                        <?php foreach ($services as $s):
                            $isDone = ((int) $s->status === 1);
                        ?>
                            <tr>
                                <td data-label="Service #">
                                    <span style="font-weight: 700; color: var(--ink);">Service #<?= htmlspecialchars($s->service_number) ?></span>
                                </td>
                                <td data-label="Date">
                                    <span style="display: inline-flex; align-items: center; gap: 6px; color: var(--mut);">
                                        <i class="bi bi-calendar3"></i>
                                        <?= date('d M Y', strtotime($s->service_date)) ?>
                                    </span>
                                </td>
                                <td data-label="Status">
                                    <?php if ($isDone): ?>
                                        <span class="ov-pill success"><span class="ov-dot"></span> Completed</span>
                                    <?php else: ?>
                                        <span class="ov-pill warning"><span class="ov-dot"></span> Scheduled</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Action" style="text-align: right;">
                                    <?php if (!$isDone): ?>
                                        <a href="<?= site_url('admin/orders/update_service/' . (int) $s->id) ?>"
                                           class="ov-btn-done"
                                           data-confirm="Mark Service #<?= $s->service_number ?> as completed?">
                                            <i class="bi bi-check-lg"></i> Mark Done
                                        </a>
                                    <?php else: ?>
                                        <span class="ov-done-badge">
                                            <i class="bi bi-check-circle-fill"></i> Completed
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 40px 20px; color: var(--mut);">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                                No services scheduled yet for this order.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
