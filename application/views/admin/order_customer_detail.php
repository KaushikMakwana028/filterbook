<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
    /* Customer View / Detail - Unified FilterBook Theme */
    .cv-view-wrap {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 4px 0 32px 0 !important;
        font-family: var(--font, 'Poppins', sans-serif);
        color: var(--ink);
    }

    /* ── Header ── */
    .cv-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }
    .cv-head-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }
    .cv-head-avatar {
        flex: 0 0 52px !important;
        width: 52px !important;
        height: 52px !important;
        min-width: 52px !important;
        max-width: 52px !important;
        border-radius: 50% !important;
        aspect-ratio: 1 / 1 !important;
        display: grid;
        place-items: center;
        color: #fff;
        font-weight: 700;
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(10, 155, 245, 0.2);
    }
    .cv-head-title h1 {
        font-size: clamp(20px, 3.5vw, 26px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink);
        margin: 0 0 2px 0;
    }
    .cv-head-title p {
        color: var(--mut);
        font-size: 13px;
        margin: 0;
    }
    .cv-head-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .cv-btn-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--card);
        color: var(--ink) !important;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: inherit;
        white-space: nowrap;
    }
    .cv-btn-action:hover {
        background: var(--soft);
        color: var(--brand) !important;
        border-color: var(--brand);
    }
    .cv-btn-action.wa {
        color: #10b981 !important;
    }
    .cv-btn-action.wa:hover {
        background: rgba(16, 185, 129, 0.1);
        border-color: #10b981;
    }
    .cv-btn-action.edit:hover {
        background: var(--tint);
        color: var(--brand) !important;
        border-color: var(--brand);
    }
    .cv-btn-action.call {
        color: var(--brand) !important;
    }
    .cv-btn-action.call:hover {
        background: var(--tint);
        border-color: var(--brand);
    }
    .cv-btn-action.del {
        color: #ef4444 !important;
        border-color: rgba(239, 68, 68, 0.25);
    }
    .cv-btn-action.del:hover {
        background: rgba(239, 68, 68, 0.1);
        border-color: #ef4444;
        color: #ef4444 !important;
    }
    .cv-btn-action.primary {
        background: var(--btn);
        color: #fff !important;
        border-color: transparent;
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.28);
    }
    .cv-btn-action.primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(10, 155, 245, 0.38);
    }

    /* ── Info Cards Grid ── */
    .cv-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .cv-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        overflow: hidden;
    }
    .cv-card-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
        background: var(--soft);
    }
    .cv-card-header-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: var(--tint);
        color: var(--brand);
        display: grid;
        place-content: center;
        font-size: 15px;
    }
    .cv-card-header h3 {
        margin: 0;
        font-size: 14.5px;
        font-weight: 700;
        color: var(--ink);
    }
    .cv-card-body {
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .cv-info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 10px;
        border-bottom: 1px dashed var(--line);
        font-size: 13px;
    }
    .cv-info-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }
    .cv-info-label {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--mut);
        font-weight: 500;
    }
    .cv-info-label i {
        color: var(--mut);
        font-size: 14px;
    }
    .cv-info-val {
        font-weight: 600;
        color: var(--ink);
        text-align: right;
    }
    .cv-info-val a {
        color: var(--brand);
        text-decoration: none;
    }
    .cv-info-val a:hover {
        text-decoration: underline;
    }

    /* ── Orders Panel ── */
    .cv-panel {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        overflow: hidden;
    }
    .cv-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
    }
    .cv-panel-header h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
    }
    .cv-panel-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        background: var(--tint);
        color: var(--brand);
        border-radius: 999px;
    }

    /* ── Column Headers ── */
    .cv-cols {
        display: grid;
        gap: 16px;
        align-items: center;
        padding: 0 20px;
        height: 44px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        color: var(--mut);
        text-transform: uppercase;
        background: var(--soft);
        border-bottom: 1px solid var(--line);
    }
    .cv-grid {
        grid-template-columns: 1.3fr 2.2fr 1.5fr 1.3fr 1.1fr 1.1fr 90px;
    }

    /* ── Rows ── */
    .cv-row {
        display: grid;
        gap: 16px;
        align-items: center;
        padding: 12px 20px;
        min-height: 58px;
        border-bottom: 1px solid var(--line);
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .cv-row:hover {
        background: var(--soft);
        transform: translateY(-1px);
    }
    .cv-row:last-child {
        border-bottom: 0;
    }

    /* Order ID */
    .cv-oid {
        font-weight: 700;
        color: var(--brand);
        font-size: 13px;
    }

    /* Product */
    .cv-prod {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 500;
        color: var(--ink);
        min-width: 0;
    }
    .cv-prod i {
        color: var(--mut);
        font-size: 14px;
        flex-shrink: 0;
    }
    .cv-prod span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Date */
    .cv-date {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--mut);
        white-space: nowrap;
    }

    /* Price */
    .cv-price {
        font-weight: 700;
        font-size: 14px;
        color: var(--ink);
        white-space: nowrap;
    }

    /* Payment Pill */
    .cv-pay-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        width: fit-content;
    }
    .cv-pay-pill.emi {
        background: var(--tint);
        color: var(--brand);
    }
    .cv-pay-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* Service badge */
    .cv-svc-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: var(--soft);
        border: 1px solid var(--line);
        font-size: 11.5px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 8px;
        color: var(--ink);
        width: fit-content;
    }

    /* QR Thumbnail */
    .cv-qr-thumb {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        border: 1px solid var(--line);
        padding: 2px;
        background: #fff;
        display: block;
        margin: 0 auto;
        transition: transform 0.2s;
    }
    .cv-qr-thumb:hover {
        transform: scale(1.15);
    }

    /* Empty state */
    .cv-empty {
        padding: 48px 20px;
        text-align: center;
    }
    .cv-empty-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: var(--tint);
        color: var(--brand);
        display: grid;
        place-content: center;
        font-size: 26px;
        margin: 0 auto 14px;
    }
    .cv-empty h4 {
        font-size: 17px;
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 6px 0;
    }
    .cv-empty p {
        font-size: 13px;
        color: var(--mut);
        margin: 0;
    }

    .cv-mob-label {
        display: none;
    }

    /* ── Mobile Responsive (< 960px) ── */
    @media (max-width: 960px) {
        .cv-cols {
            display: none;
        }
        .cv-head {
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
            margin-bottom: 20px;
        }
        .cv-head-left {
            width: 100%;
            gap: 12px;
        }
        .cv-head-avatar {
            flex: 0 0 46px !important;
            width: 46px !important;
            height: 46px !important;
            min-width: 46px !important;
            max-width: 46px !important;
            border-radius: 50% !important;
            aspect-ratio: 1 / 1 !important;
            font-size: 16px !important;
        }
        .cv-head-title {
            min-width: 0;
            flex: 1;
        }
        .cv-head-title h1 {
            font-size: 21px;
            margin: 0;
            line-height: 1.25;
        }
        .cv-head-title p {
            font-size: 12px;
            margin: 2px 0 0 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cv-head-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            width: 100%;
        }
        .cv-btn-action {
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
        .cv-btn-action.primary {
            grid-column: 1 / -1;
            order: -1;
        }
        .cv-btn-action.del {
            grid-column: 1 / -1;
        }
        .cv-row {
            display: grid;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--card);
            padding: 14px 16px;
            margin-bottom: 10px;
            gap: 8px;
            grid-template-columns: 1fr auto;
            grid-template-areas:
                "oid qr"
                "prod prod"
                "date pay"
                "price svc";
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .cv-row:hover,
        .cv-row:active {
            background: var(--card);
            border-color: rgba(2, 132, 199, 0.45);
            box-shadow: 0 4px 18px rgba(2, 132, 199, 0.1);
            transform: translateY(-1px);
        }
        .cv-oid {
            grid-area: oid;
            display: flex;
            align-items: center;
        }
        .cv-qr-cell {
            grid-area: qr;
            justify-self: end;
        }
        .cv-prod {
            grid-area: prod;
            padding: 0;
            border: none;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink);
        }
        .cv-date {
            grid-area: date;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--mut);
        }
        .cv-pay-cell {
            grid-area: pay;
            justify-self: end;
            align-self: center;
        }
        .cv-price {
            grid-area: price;
            font-size: 16px;
            font-weight: 700;
            color: var(--ink);
            padding-top: 10px;
            margin-top: 2px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
        }
        .cv-svc-cell {
            grid-area: svc;
            justify-self: end;
            align-self: center;
            padding-top: 10px;
            margin-top: 2px;
            border-top: 1px solid var(--line);
        }
        .cv-mob-label {
            display: none !important;
        }
    }

    /* ── Printable Invoice ── */
    @media print {
        body, .page-wrapper, .page-content, .adm-page-content {
            background: #fff !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .cv-view-wrap, .app-sidebar, .sidebar, header, nav, .skip, .ov, .app-header, .top {
            display: none !important;
            visibility: hidden !important;
        }
        .printable-invoice {
            display: block !important;
            visibility: visible !important;
            width: 100% !important;
            background: #fff !important;
            color: #000 !important;
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            padding: 20px !important;
        }
    }
</style>

<?php
$CI = &get_instance();
$store = null;
$adminSession = $CI->session->userdata('admin');
if ($adminSession) {
    $store = $CI->db->get_where('users', ['id' => (int) $adminSession['id']])->row();
}

$totalOrdersCount = (int) ($total_orders ?? count($orders ?? []));
$totalCustomerSpend = 0;
$cashOrdersCount = 0;
if (!empty($orders)) {
    foreach ($orders as $o) {
        $totalCustomerSpend += (float) ($o->price ?? 0);
        if ((int) ($o->payment_type ?? 0) === 0) {
            $cashOrdersCount++;
        }
    }
}
$customerInitials = strtoupper(substr(trim($customer->name ?? 'CU'), 0, 2)) ?: 'CU';
$pastelColors = ['#0a9bf5', '#10b981', '#f59e0b', '#3b82f6', '#06b6d4', '#8b5cf6', '#ec4899', '#14b8a6'];
$avatarBg = $pastelColors[((int)$customer->id) % count($pastelColors)];
$cleanCustMobile = preg_replace('/[^0-9]/', '', (string)$customer->mobile);
$formattedCustId = 'CUS-' . str_pad($customer->id, 5, '0', STR_PAD_LEFT);
?>

<!-- Printable Invoice (Only visible when printing) -->
<div class="printable-invoice" style="display: none;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <img src="<?= base_url('assets/images/filtter-logo.png') ?>" alt="Logo" style="height: 45px; object-fit: contain;" />
        </div>
        <div style="text-align: right;">
            <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin-bottom: 4px;"><?= htmlspecialchars($store->store_name ?? $store->name ?? 'Filter Book') ?></h2>
            <p style="font-size: 12px; color: #475569; margin: 2px 0;"><?= htmlspecialchars($store->address ?? '') ?></p>
            <p style="font-size: 12px; color: #475569; margin: 2px 0;">Phone: <?= htmlspecialchars($store->mobile ?? '') ?> &nbsp;|&nbsp; Email: <?= htmlspecialchars($store->email ?? '') ?></p>
        </div>
    </div>

    <div style="border-bottom: 2px solid #e2e8f0; margin: 15px 0;"></div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
        <div>
            <h4 style="font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 8px;">Bill To:</h4>
            <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 4px;"><?= htmlspecialchars($customer->name) ?></h3>
            <p style="font-size: 13px; color: #475569; margin: 2px 0;">Phone: <?= htmlspecialchars($customer->mobile) ?></p>
            <p style="font-size: 13px; color: #475569; margin: 2px 0;">Address: <?= htmlspecialchars($customer->address) ?></p>
        </div>
        <div style="text-align: right;">
            <h4 style="font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 8px;">Invoice Info:</h4>
            <p style="font-size: 13px; color: #475569; margin: 2px 0;"><strong>Customer ID:</strong> <?= $formattedCustId ?></p>
            <p style="font-size: 13px; color: #475569; margin: 2px 0;"><strong>Date:</strong> <?= date('d M Y') ?></p>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 25px;">
        <thead>
            <tr style="background-color: #f8fafc; border-bottom: 1px solid #cbd5e1;">
                <th style="padding: 10px; text-align: left; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase;">Product</th>
                <th style="padding: 10px; text-align: center; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase;">Model</th>
                <th style="padding: 10px; text-align: center; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase;">Purchase Date</th>
                <th style="padding: 10px; text-align: center; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase;">Payment</th>
                <th style="padding: 10px; text-align: right; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase;">Price</th>
                <th style="padding: 10px; text-align: center; font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; width: 100px;">Scan QR</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $order):
                    $orderQrText = site_url('order/view/' . $order->id);
                    $orderQrCodeUrl = 'https://quickchart.io/qr?size=100&text=' . rawurlencode($orderQrText);
                ?>
                    <tr style="border-bottom: 1px dotted #e2e8f0;">
                        <td style="padding: 12px 10px; font-size: 14px; font-weight: 600; color: #0f172a;"><?= htmlspecialchars($order->product_name) ?></td>
                        <td style="padding: 12px 10px; text-align: center; font-size: 13px; color: #475569;"><?= !empty($order->product_modal) ? htmlspecialchars($order->product_modal) : '—' ?></td>
                        <td style="padding: 12px 10px; text-align: center; font-size: 13px; color: #475569;"><?= !empty($order->date_of_purchase) ? date('d M Y', strtotime($order->date_of_purchase)) : '—' ?></td>
                        <td style="padding: 12px 10px; text-align: center; font-size: 13px; color: #475569;"><?= (int)$order->payment_type === 1 ? 'EMI' : 'Cash' ?></td>
                        <td style="padding: 12px 10px; text-align: right; font-size: 14px; font-weight: 700; color: #0f172a;">₹<?= number_format((float)$order->price, 2) ?></td>
                        <td style="padding: 5px; text-align: center;">
                            <img src="<?= $orderQrCodeUrl ?>" alt="QR" style="width: 70px; height: 70px;" />
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div style="max-width: 350px;">
            <p style="font-size: 12px; color: #64748b; font-style: italic;">Scan the QR code next to your product to view full details, including Service schedule and EMI log.</p>
        </div>
        <div style="width: 200px; text-align: right;">
            <p style="font-size: 14px; color: #475569; margin: 4px 0;"><strong>Subtotal:</strong> ₹<?= number_format((float)$totalCustomerSpend, 2) ?></p>
            <p style="font-size: 16px; color: #0f172a; margin: 4px 0; border-top: 1px solid #e2e8f0; padding-top: 6px;"><strong>Grand Total:</strong> ₹<?= number_format((float)$totalCustomerSpend, 2) ?></p>
        </div>
    </div>
</div>

<div class="cv-view-wrap">

    <!-- Page Header -->
    <div class="cv-head">
        <div class="cv-head-left">
            <div class="cv-head-avatar" style="background: <?= $avatarBg ?>;">
                <?= htmlspecialchars($customerInitials) ?>
            </div>
            <div class="cv-head-title">
                <h1><?= htmlspecialchars($customer->name) ?></h1>
                <p><?= $formattedCustId ?> &bull; Customer Directory</p>
            </div>
        </div>
        <div class="cv-head-actions">
            <?php $this->load->view('admin/partials/send_notification_button', ['notif_entity_type' => 'customer', 'notif_entity_id' => (int) ($customer->id ?? 0)]); ?>
            <!-- <a href="<?= site_url('admin/orders') ?>" class="cv-btn-action primary">
                <i class="bi bi-arrow-left"></i> Back to Customers
            </a> -->
            <a href="<?= site_url('admin/orders/edit_customer/' . $customer->id) ?>" class="cv-btn-action edit" title="Edit Customer">
                <i class="bi bi-pencil"></i> Edit Customer
            </a>
            <?php if (!empty($cleanCustMobile)): ?>
                <a href="https://wa.me/91<?= $cleanCustMobile ?>" target="_blank" class="cv-btn-action wa" title="Chat on WhatsApp">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
                <a href="tel:<?= htmlspecialchars($cleanCustMobile) ?>" class="cv-btn-action call" title="Call Customer">
                    <i class="bi bi-telephone"></i> Call
                </a>
            <?php endif; ?>
            <button type="button" onclick="window.print()" class="cv-btn-action" title="Print Invoice">
                <i class="bi bi-printer"></i> Print Invoice
            </button>
            <a href="<?= site_url('admin/orders/delete_customer/' . $customer->id) ?>" class="cv-btn-action del" title="Delete Customer" data-confirm="Are you sure you want to delete <?= htmlspecialchars(addslashes($customer->name)) ?> and all associated records?">
                <i class="bi bi-trash3"></i> Delete
            </a>
        </div>
    </div>

    <!-- Two-Column Cards: Customer Info & Order Summary -->
    <div class="cv-cards-grid">
        <!-- Customer Details Card -->
        <div class="cv-card">
            <div class="cv-card-header">
                <div class="cv-card-header-icon">
                    <i class="bi bi-person"></i>
                </div>
                <h3>Customer Details</h3>
            </div>
            <div class="cv-card-body">
                <div class="cv-info-row">
                    <span class="cv-info-label"><i class="bi bi-person-badge"></i> Full Name</span>
                    <span class="cv-info-val"><?= htmlspecialchars($customer->name) ?></span>
                </div>
                <div class="cv-info-row">
                    <span class="cv-info-label"><i class="bi bi-telephone"></i> Mobile Number</span>
                    <span class="cv-info-val">
                        <?php if (!empty($customer->mobile)): ?>
                            <a href="tel:<?= htmlspecialchars($customer->mobile) ?>"><?= htmlspecialchars($customer->mobile) ?></a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </span>
                </div>
                <div class="cv-info-row">
                    <span class="cv-info-label"><i class="bi bi-geo-alt"></i> Complete Address</span>
                    <span class="cv-info-val"><?= !empty($customer->address) ? htmlspecialchars($customer->address) : 'No address provided' ?></span>
                </div>
            </div>
        </div>

        <!-- Order Summary Card -->
        <div class="cv-card">
            <div class="cv-card-header">
                <div class="cv-card-header-icon">
                    <i class="bi bi-bar-chart-line"></i>
                </div>
                <h3>Order Summary</h3>
            </div>
            <div class="cv-card-body">
                <div class="cv-info-row">
                    <span class="cv-info-label"><i class="bi bi-bag-check"></i> Total Orders</span>
                    <span class="cv-info-val"><?= $totalOrdersCount ?></span>
                </div>
                <div class="cv-info-row">
                    <span class="cv-info-label"><i class="bi bi-currency-rupee"></i> Total Spend</span>
                    <span class="cv-info-val">₹<?= number_format($totalCustomerSpend, 2) ?></span>
                </div>
                <div class="cv-info-row">
                    <span class="cv-info-label"><i class="bi bi-wallet2"></i> Cash vs EMI</span>
                    <span class="cv-info-val">
                        <span class="cv-pay-pill">
                            <span class="cv-pay-dot"></span> <?= $cashOrdersCount ?> Cash
                        </span>
                        <?php if (($totalOrdersCount - $cashOrdersCount) > 0): ?>
                            <span class="cv-pay-pill emi" style="margin-left: 6px;">
                                <span class="cv-pay-dot"></span> <?= ($totalOrdersCount - $cashOrdersCount) ?> EMI
                            </span>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders List Panel -->
    <div class="cv-panel">
        <div class="cv-panel-header">
            <h2>Orders by this Customer</h2>
            <span class="cv-panel-count"><?= $totalOrdersCount ?> records</span>
        </div>

        <!-- Desktop Column Headers -->
        <div class="cv-cols cv-grid">
            <div>Order ID</div>
            <div>Product</div>
            <div>Purchase Date</div>
            <div>Price</div>
            <div>Payment</div>
            <div>Services</div>
            <div style="text-align: center;">QR Code</div>
        </div>

        <!-- List Content -->
        <div class="cv-list-content">
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $index => $order):
                    $formattedCode = 'ORD-' . str_pad($order->id, 5, '0', STR_PAD_LEFT);
                    $price = (float) ($order->price ?? 0);
                    $orderQrText = site_url('order/view/' . $order->id);
                    $orderQrCodeUrl = 'https://quickchart.io/qr?size=100&text=' . rawurlencode($orderQrText);
                    $isEmi = (int) ($order->payment_type ?? 0) === 1;
                ?>
                    <div class="cv-row cv-grid" onclick="window.location='<?= site_url('admin/orders/view/' . (int) $order->id) ?>'">
                        <!-- Order ID -->
                        <div>
                            <span class="cv-oid"><?= $formattedCode ?></span>
                        </div>

                        <!-- Product -->
                        <div class="cv-prod">
                            <span class="cv-mob-label">Product</span>
                            <i class="bi bi-box-seam"></i>
                            <span><?= htmlspecialchars($order->product_name ?? '—') ?></span>
                        </div>

                        <!-- Purchase Date -->
                        <div class="cv-date">
                            <span class="cv-mob-label">Date</span>
                            <i class="bi bi-calendar3"></i>
                            <span><?= !empty($order->date_of_purchase) ? date('d M Y', strtotime($order->date_of_purchase)) : '—' ?></span>
                        </div>

                        <!-- Price -->
                        <div class="cv-price">
                            <span class="cv-mob-label">Price</span>
                            ₹<?= number_format($price, 2) ?>
                        </div>

                        <!-- Payment -->
                        <div class="cv-pay-cell">
                            <span class="cv-mob-label">Payment</span>
                            <span class="cv-pay-pill <?= $isEmi ? 'emi' : '' ?>">
                                <span class="cv-pay-dot"></span> <?= $isEmi ? 'EMI' : 'Cash' ?>
                            </span>
                        </div>

                        <!-- Services -->
                        <div class="cv-svc-cell">
                            <span class="cv-mob-label">Services</span>
                            <span class="cv-svc-badge">
                                <i class="bi bi-wrench"></i> <?= (int) ($order->total_services ?? 0) ?> services
                            </span>
                        </div>

                        <!-- QR Code -->
                        <div class="cv-qr-cell" style="text-align: center;">
                            <a href="<?= $orderQrText ?>" target="_blank" title="Scan QR to View Details" onclick="event.stopPropagation()">
                                <img src="<?= $orderQrCodeUrl ?>" alt="QR" class="cv-qr-thumb" />
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="cv-empty">
                    <div class="cv-empty-icon"><i class="bi bi-bag-x"></i></div>
                    <h4>No Orders Found</h4>
                    <p>This customer hasn't placed any orders yet.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

</div>
