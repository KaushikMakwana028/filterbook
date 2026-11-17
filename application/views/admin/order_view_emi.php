<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$total_emis = !empty($emis) ? count($emis) : 0;
$paid_emis = 0;
if (!empty($emis)) {
    foreach ($emis as $e) {
        if ($e->status == 1) {
            $paid_emis++;
        }
    }
}
$pending_emis = $total_emis - $paid_emis;
$progress = $total_emis > 0 ? round(($paid_emis / $total_emis) * 100) : 0;
$emi_amount = $total_emis > 0 ? (float) ($order->price ?? 0) / $total_emis : 0;

$total_services = !empty($services) ? count($services) : 0;
$completed_services = 0;
if (!empty($services)) {
    foreach ($services as $s) {
        if ($s->status == 1) {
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
    .sv-btn-edit {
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
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sv-btn-edit:hover {
        background: var(--brand);
        color: #ffffff !important;
    }
    .sv-btn-del {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444 !important;
        border: 1px solid rgba(239, 68, 68, 0.25);
        border-radius: 12px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sv-btn-del:hover {
        background: #ef4444;
        color: #ffffff !important;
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
    .sv-stat-icon.purple {
        background: rgba(139, 92, 246, 0.12);
        color: #8b5cf6;
    }

    /* ── 3-Column Info Grid ── */
    .sv-grid-3 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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
        padding: 14px 20px;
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
        font-size: 14.5px;
        font-weight: 700;
        color: var(--ink);
        margin: 0;
    }
    .sv-card-body {
        padding: 18px 20px;
    }

    /* ── Detail Row ── */
    .sv-row-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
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
        font-size: 12.5px;
        color: var(--mut);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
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
    .sv-pill.is-blue {
        background: var(--tint);
        color: var(--brand);
    }
    .sv-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* ── Schedule Cards & Tables ── */
    .sv-schedule-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 18px;
        box-shadow: var(--sh);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .sv-schedule-header {
        background: var(--soft);
        border-bottom: 1px solid var(--line);
        padding: 16px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .sv-schedule-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--ink);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Progress bar */
    .sv-progress-wrap {
        padding: 16px 22px 6px 22px;
    }
    .sv-progress-meta {
        display: flex;
        justify-content: space-between;
        font-size: 12.5px;
        color: var(--mut);
        margin-bottom: 8px;
        font-weight: 600;
    }
    .sv-progress-bar-bg {
        height: 8px;
        background: var(--soft);
        border-radius: 999px;
        overflow: hidden;
        border: 1px solid var(--line);
    }
    .sv-progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--brand) 0%, #10b981 100%);
        border-radius: 999px;
        transition: width 0.4s ease;
    }

    /* Table */
    .sv-tbl-wrap {
        overflow-x: auto;
    }
    .sv-table {
        width: 100%;
        border-collapse: collapse;
    }
    .sv-table th {
        background: var(--soft);
        color: var(--mut);
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 22px;
        border-bottom: 1px solid var(--line);
        text-align: left;
    }
    .sv-table td {
        padding: 14px 22px;
        border-bottom: 1px solid var(--line);
        font-size: 13.5px;
        color: var(--ink);
        vertical-align: middle;
    }
    .sv-table tr:last-child td {
        border-bottom: none;
    }
    .sv-table tr:hover td {
        background: var(--soft);
    }
    .sv-btn-done {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--btn);
        color: #ffffff !important;
        border: 0;
        border-radius: 10px;
        padding: 6px 14px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none !important;
        box-shadow: 0 4px 10px rgba(10, 155, 245, 0.25);
        transition: all 0.15s ease;
    }
    .sv-btn-done:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(10, 155, 245, 0.35);
    }
    .sv-done-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #10b981;
        font-size: 12.5px;
        font-weight: 600;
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
        .sv-btn-del {
            grid-column: 1 / -1;
        }
    }
</style>

<div class="sv-view-wrap">
    <!-- ═══ Page Header ═══ -->
    <div class="sv-head">
        <div class="sv-head-left">
            <div class="sv-head-avatar"><?= $initials ?></div>
            <div>
                <h1><?= htmlspecialchars($orderCode) ?></h1>
                <p>EMI Order for <?= htmlspecialchars($order->product_name ?? '-') ?> &bull; <?= htmlspecialchars($order->customer_name ?? '-') ?></p>
            </div>
        </div>
        <div class="sv-head-actions">
            <a href="<?= site_url('admin/orders/edit/' . (int) $order->id) ?>" class="sv-btn-edit" title="Edit Order">
                <i class="bi bi-pencil"></i> Edit Order
            </a>
            <?php if (!empty($cleanMobile)): ?>
                <a href="https://wa.me/91<?= $cleanMobile ?>" target="_blank" class="sv-btn-wa" title="WhatsApp Customer">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
            <?php endif; ?>
            <a href="<?= site_url('admin/orders/delete/' . (int) $order->id) ?>" class="sv-btn-del" title="Delete Order" onclick="return confirm('Are you sure you want to delete order <?= htmlspecialchars($orderCode) ?>?')">
                <i class="bi bi-trash3"></i> Delete Order
            </a>
            <a href="<?= base_url('admin/orders/order_list'); ?>" class="sv-btn-back">
                <i class="bi bi-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>

    <!-- ═══ Stats Cards ═══ -->
    <div class="sv-stats-row">
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Total Price</div>
                <div class="sv-stat-val">₹<?= number_format((float) ($order->price ?? 0), 2) ?></div>
            </div>
            <div class="sv-stat-icon blue">
                <i class="bi bi-wallet2"></i>
            </div>
        </div>
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Monthly EMI</div>
                <div class="sv-stat-val">₹<?= number_format($emi_amount, 2) ?></div>
            </div>
            <div class="sv-stat-icon purple">
                <i class="bi bi-calendar2-range"></i>
            </div>
        </div>
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Paid EMIs</div>
                <div class="sv-stat-val"><?= $paid_emis ?> / <?= $total_emis ?></div>
            </div>
            <div class="sv-stat-icon green">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Services Done</div>
                <div class="sv-stat-val"><?= $completed_services ?> / <?= $total_services ?></div>
            </div>
            <div class="sv-stat-icon amber">
                <i class="bi bi-wrench-adjustable"></i>
            </div>
        </div>
    </div>

    <!-- ═══ 3-Column Info Cards ═══ -->
    <div class="sv-grid-3">
        <!-- Customer Info -->
        <div class="sv-card">
            <div class="sv-card-header">
                <div class="sv-card-header-icon"><i class="bi bi-person"></i></div>
                <h5>Customer Information</h5>
            </div>
            <div class="sv-card-body">
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-person"></i> Customer Name</div>
                    <div class="sv-row-val"><?= htmlspecialchars($order->customer_name ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-telephone"></i> Mobile Number</div>
                    <div class="sv-row-val">
                        <?php if (!empty($cleanMobile)): ?>
                            <a href="tel:<?= $cleanMobile ?>" style="color: var(--brand); text-decoration: none;">
                                <?= htmlspecialchars($order->customer_mobile) ?>
                            </a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-geo-alt"></i> Address</div>
                    <div class="sv-row-val"><?= htmlspecialchars($order->customer_address ?? '-') ?></div>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="sv-card">
            <div class="sv-card-header">
                <div class="sv-card-header-icon"><i class="bi bi-box-seam"></i></div>
                <h5>Product Information</h5>
            </div>
            <div class="sv-card-body">
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-box-seam"></i> Product Name</div>
                    <div class="sv-row-val"><?= htmlspecialchars($order->product_name ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-tag"></i> Model</div>
                    <div class="sv-row-val"><?= htmlspecialchars($order->product_modal ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-currency-rupee"></i> Total Price</div>
                    <div class="sv-row-val" style="color: var(--brand); font-weight: 700;">
                        ₹<?= number_format((float) ($order->price ?? 0), 2) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="sv-card">
            <div class="sv-card-header">
                <div class="sv-card-header-icon"><i class="bi bi-credit-card"></i></div>
                <h5>Payment Information</h5>
            </div>
            <div class="sv-card-body">
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-calendar-event"></i> Purchase Date</div>
                    <div class="sv-row-val">
                        <?= !empty($order->date_of_purchase) ? date('d M Y', strtotime($order->date_of_purchase)) : '-' ?>
                    </div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-wallet2"></i> Payment Type</div>
                    <div class="sv-row-val">
                        <span class="sv-pill is-warning"><span class="sv-dot"></span> Installment (EMI)</span>
                    </div>
                </div>
                <?php if (!empty($order->down_payment)): ?>
                    <div class="sv-row-item">
                        <div class="sv-row-label"><i class="bi bi-arrow-down-circle"></i> Down Payment</div>
                        <div class="sv-row-val">₹<?= number_format((float) $order->down_payment, 2) ?></div>
                    </div>
                <?php endif; ?>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-shield-check"></i> Status</div>
                    <div class="sv-row-val">
                        <?php if ($pending_emis === 0 && $total_emis > 0): ?>
                            <span class="sv-pill is-success"><span class="sv-dot"></span> Fully Paid</span>
                        <?php else: ?>
                            <span class="sv-pill is-blue"><span class="sv-dot"></span> Active EMI</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ EMI Schedule Card ═══ -->
    <div class="sv-schedule-card">
        <div class="sv-schedule-header">
            <h5><i class="bi bi-calendar-check" style="color: var(--brand);"></i> EMI Installment Schedule</h5>
            <span class="sv-pill is-blue"><?= $total_emis ?> Installments</span>
        </div>

        <?php if ($total_emis > 0): ?>
            <div class="sv-progress-wrap">
                <div class="sv-progress-meta">
                    <span>Payment Progress</span>
                    <span><?= $paid_emis ?> of <?= $total_emis ?> paid (<?= $progress ?>%)</span>
                </div>
                <div class="sv-progress-bar-bg">
                    <div class="sv-progress-bar-fill" style="width: <?= $progress ?>%;"></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="sv-tbl-wrap">
            <table class="sv-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">EMI #</th>
                        <th>Due Date</th>
                        <th>Installment Amount</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($emis)): ?>
                        <?php foreach ($emis as $e): ?>
                            <tr>
                                <td>
                                    <span style="font-weight: 700; color: var(--ink);">EMI <?= htmlspecialchars($e->emi_number) ?></span>
                                </td>
                                <td>
                                    <span style="display: inline-flex; align-items: center; gap: 6px; color: var(--mut);">
                                        <i class="bi bi-calendar3"></i>
                                        <?= date('d M Y', strtotime($e->emi_date)) ?>
                                    </span>
                                </td>
                                <td>
                                    <span style="font-weight: 600; color: var(--ink);">₹<?= number_format($emi_amount, 2) ?></span>
                                </td>
                                <td>
                                    <?php if ($e->status == 1): ?>
                                        <span class="sv-pill is-success"><span class="sv-dot"></span> Paid</span>
                                    <?php else: ?>
                                        <span class="sv-pill is-warning"><span class="sv-dot"></span> Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right;">
                                    <?php if ($e->status == 0): ?>
                                        <a href="<?= base_url('admin/orders/update_emi/' . $e->id) ?>"
                                           class="sv-btn-done"
                                           onclick="return confirm('Mark EMI #<?= $e->emi_number ?> as paid?')">
                                            <i class="bi bi-check-lg"></i> Mark Paid
                                        </a>
                                    <?php else: ?>
                                        <span class="sv-done-badge">
                                            <i class="bi bi-check-circle-fill"></i> Paid
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 36px 20px; color: var(--mut);">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                                No EMI installments found for this order.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ═══ Service Schedule Card ═══ -->
    <div class="sv-schedule-card">
        <div class="sv-schedule-header">
            <h5><i class="bi bi-wrench-adjustable" style="color: var(--brand);"></i> Service Schedule</h5>
            <span class="sv-pill is-blue"><?= $total_services ?> Scheduled Services</span>
        </div>

        <?php if ($total_services > 0): ?>
            <div class="sv-progress-wrap">
                <div class="sv-progress-meta">
                    <span>Service Completion</span>
                    <span><?= $completed_services ?> of <?= $total_services ?> (<?= $service_progress ?>%)</span>
                </div>
                <div class="sv-progress-bar-bg">
                    <div class="sv-progress-bar-fill" style="width: <?= $service_progress ?>%;"></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="sv-tbl-wrap">
            <table class="sv-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Service #</th>
                        <th>Scheduled Date</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($services)): ?>
                        <?php foreach ($services as $s): ?>
                            <tr>
                                <td>
                                    <span style="font-weight: 700; color: var(--ink);">Service #<?= htmlspecialchars($s->service_number) ?></span>
                                </td>
                                <td>
                                    <span style="display: inline-flex; align-items: center; gap: 6px; color: var(--mut);">
                                        <i class="bi bi-calendar3"></i>
                                        <?= date('d M Y', strtotime($s->service_date)) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($s->status == 1): ?>
                                        <span class="sv-pill is-success"><span class="sv-dot"></span> Completed</span>
                                    <?php else: ?>
                                        <span class="sv-pill is-warning"><span class="sv-dot"></span> Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right;">
                                    <?php if ($s->status == 0): ?>
                                        <a href="<?= base_url('admin/orders/update_service/' . $s->id) ?>"
                                           class="sv-btn-done"
                                           onclick="return confirm('Mark Service #<?= $s->service_number ?> as completed?')">
                                            <i class="bi bi-check-lg"></i> Mark Done
                                        </a>
                                    <?php else: ?>
                                        <span class="sv-done-badge">
                                            <i class="bi bi-check-circle-fill"></i> Done
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 36px 20px; color: var(--mut);">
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
