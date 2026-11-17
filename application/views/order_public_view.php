<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?= str_pad($order->id, 6, '0', STR_PAD_LEFT) ?> — <?= htmlspecialchars($order->vendor_name) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <style>
        :root {
            --brand: #0a9bf5;
            --brand-dark: #0284c7;
            --brand-glow: rgba(10, 155, 245, 0.22);
            --brand-gradient: linear-gradient(135deg, #0a9bf5 0%, #1a7fe0 100%);
            --hero-gradient: linear-gradient(135deg, #0284c7 0%, #0a9bf5 50%, #38bdf8 100%);
            --tint: #f0f8ff;
            --success: #10b981;
            --success-light: rgba(16, 185, 129, 0.12);
            --warning: #f59e0b;
            --warning-light: rgba(245, 158, 11, 0.12);
            --danger: #ef4444;
            --danger-light: rgba(239, 68, 68, 0.12);
            
            --bg-main: #f4f7fb;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-secondary: #475569;
            --text-muted: #8392a5;
            --border: #e2e8f0;
            --line: #edf2f7;
            
            --shadow-sm: 0 2px 6px rgba(0, 0, 0, 0.03);
            --shadow-md: 0 10px 30px -8px rgba(10, 155, 245, 0.08), 0 4px 12px -2px rgba(0, 0, 0, 0.04);
            --radius-sm: 10px;
            --radius-md: 14px;
            --radius-lg: 20px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            line-height: 1.5;
            padding: 32px 20px 64px;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        /* ── Store Navigation Header ── */
        .store-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 16px 24px;
            box-shadow: var(--shadow-sm);
            flex-wrap: wrap;
            gap: 16px;
        }

        .store-brand-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .store-logo-ico {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--brand-gradient);
            color: #ffffff;
            display: grid;
            place-content: center;
            font-size: 20px;
            box-shadow: 0 4px 14px var(--brand-glow);
            flex-shrink: 0;
        }

        .store-brand-text h1 {
            font-size: 19px;
            font-weight: 800;
            color: var(--text-main);
            margin: 0 0 2px 0;
            letter-spacing: -0.3px;
        }

        .store-verified-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            color: var(--brand);
            background: var(--tint);
            padding: 2px 9px;
            border-radius: 999px;
            border: 1px solid rgba(10, 155, 245, 0.25);
        }

        .store-contacts-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .store-contact-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
            background: var(--bg-main);
            border: 1px solid var(--border);
            padding: 7px 14px;
            border-radius: 999px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .store-contact-pill:hover {
            color: var(--brand);
            border-color: var(--brand);
            background: var(--tint);
            transform: translateY(-1px);
        }

        .store-contact-pill.wa:hover {
            color: #10b981;
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.08);
        }

        /* ── Hero Order Status Card ── */
        .order-hero-banner {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            padding: 24px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }

        .order-hero-banner::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 6px;
            background: var(--brand-gradient);
        }

        .order-hero-left {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .order-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--success);
            background: var(--success-light);
            padding: 3px 10px;
            border-radius: 999px;
            width: fit-content;
            margin-bottom: 2px;
        }

        .order-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--success);
        }

        .order-hero-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.3px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .order-hero-num {
            color: var(--brand);
            font-family: monospace;
        }

        .order-hero-sub {
            font-size: 13px;
            color: var(--text-muted);
        }

        .order-hero-right {
            text-align: right;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }

        .order-hero-label {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .order-hero-price {
            font-size: 26px;
            font-weight: 800;
            color: var(--brand);
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .order-hero-type {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 9px;
            border-radius: 999px;
            text-transform: uppercase;
        }

        .order-hero-type.cash {
            background: var(--success-light);
            color: var(--success);
        }

        .order-hero-type.emi {
            background: var(--tint);
            color: var(--brand);
        }

        /* ── Balanced 2-Column Row ── */
        .balanced-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        /* ── Cards ── */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--line);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15.5px;
            font-weight: 700;
            color: var(--text-main);
        }

        .title-ico {
            width: 34px;
            height: 34px;
            border-radius: var(--radius-sm);
            background: var(--tint);
            color: var(--brand);
            display: grid;
            place-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .badge-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 700;
            background: var(--tint);
            color: var(--brand);
            padding: 3px 10px;
            border-radius: 999px;
        }

        /* ── Info Rows ── */
        .info-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13.5px;
            padding: 9px 0;
            border-bottom: 1px solid var(--line);
        }

        .info-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-label {
            color: var(--text-muted);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-label i {
            font-size: 13px;
            color: var(--brand);
            width: 16px;
            text-align: center;
        }

        .info-value {
            color: var(--text-main);
            font-weight: 600;
            text-align: right;
            max-width: 65%;
            word-break: break-word;
        }

        /* ── Service Progress Bar ── */
        .service-progress-wrap {
            margin-bottom: 16px;
            padding: 12px 16px;
            background: var(--bg-main);
            border-radius: var(--radius-md);
            border: 1px solid var(--line);
        }

        .service-progress-labels {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .service-progress-bar {
            height: 7px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .service-progress-fill {
            height: 100%;
            background: var(--brand-gradient);
            border-radius: 999px;
            transition: width 0.4s ease;
        }

        /* ── Tables ── */
        .log-table-wrap {
            overflow-x: auto;
            border-radius: var(--radius-md);
            border: 1px solid var(--line);
        }

        .log-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .log-table th {
            padding: 12px 16px;
            background-color: #f8fafc;
            color: var(--text-muted);
            font-weight: 700;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border);
        }

        .log-table td {
            padding: 13px 16px;
            border-bottom: 1px solid var(--line);
            color: var(--text-main);
            font-weight: 500;
        }

        .log-table tr:last-child td {
            border-bottom: none;
        }

        .log-table tr:hover td {
            background-color: #fafcff;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .badge-status.success {
            background-color: var(--success-light);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        .badge-status.warning {
            background-color: var(--warning-light);
            color: var(--warning);
            border: 1px solid rgba(245, 158, 11, 0.25);
        }

        /* ── Full Width Complaint Banner ── */
        .complaint-banner {
            background: linear-gradient(135deg, #ffffff 0%, #fffbfb 100%);
            border: 1px solid rgba(239, 68, 68, 0.22);
            border-radius: var(--radius-lg);
            padding: 22px 28px;
            box-shadow: 0 8px 24px rgba(239, 68, 68, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .complaint-banner-left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 380px;
        }

        .complaint-ico-wrap {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            display: grid;
            place-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .complaint-banner-left h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 3px 0;
        }

        .complaint-banner-left p {
            font-size: 13px;
            color: var(--text-secondary);
            margin: 0;
            line-height: 1.45;
        }

        .complaint-banner-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-complaint {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff !important;
            padding: 11px 22px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.28);
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-complaint:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.38);
        }

        .btn-wa-support {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-card);
            color: #10b981 !important;
            border: 1px solid rgba(16, 185, 129, 0.3);
            padding: 11px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-wa-support:hover {
            background: rgba(16, 185, 129, 0.08);
            border-color: #10b981;
            transform: translateY(-1px);
        }

        /* ── Public Footer ── */
        .public-footer {
            text-align: center;
            margin-top: 16px;
            font-size: 12.5px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .public-footer a {
            color: var(--brand);
            text-decoration: none;
            font-weight: 600;
        }

        /* ── Responsive ── */
        @media (max-width: 860px) {
            .balanced-grid {
                grid-template-columns: 1fr;
            }

            .order-hero-banner {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-hero-right {
                text-align: left;
                align-items: flex-start;
                margin-top: 10px;
                padding-top: 12px;
                border-top: 1px dashed var(--line);
                width: 100%;
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 16px 12px 48px;
            }

            .container {
                gap: 16px;
            }

            .store-header-bar,
            .order-hero-banner,
            .card,
            .complaint-banner {
                padding: 18px 16px;
                border-radius: var(--radius-md);
            }

            .store-header-bar {
                flex-direction: column;
                align-items: flex-start;
            }

            .store-contacts-right {
                width: 100%;
            }

            .store-contact-pill {
                flex: 1 1 calc(50% - 8px);
                justify-content: center;
            }

            .complaint-banner {
                flex-direction: column;
                align-items: stretch;
            }

            .complaint-banner-actions {
                flex-direction: column;
                width: 100%;
            }

            .btn-complaint,
            .btn-wa-support {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<?php
$cleanVendorMobile = preg_replace('/[^0-9]/', '', (string)$order->vendor_mobile);
$cleanCustMobile = preg_replace('/[^0-9]/', '', (string)$order->customer_mobile);

$totalServices = !empty($services) ? count($services) : 0;
$completedServices = 0;
if (!empty($services)) {
    foreach ($services as $s) {
        if ((int)$s->status === 1) {
            $completedServices++;
        }
    }
}
$serviceProgress = $totalServices > 0 ? round(($completedServices / $totalServices) * 100) : 0;
$isEmi = (int)$order->payment_type === 1;
?>

<div class="container">

    <!-- Store Brand Header Bar -->
    <header class="store-header-bar">
        <div class="store-brand-left">
            <div class="store-logo-ico">
                <i class="fa-solid fa-droplet"></i>
            </div>
            <div class="store-brand-text">
                <h1><?= htmlspecialchars($order->vendor_name) ?></h1>
                <span class="store-verified-tag">
                    <i class="fa-solid fa-circle-check"></i> Verified Store
                </span>
            </div>
        </div>

        <div class="store-contacts-right">
            <?php if (!empty($cleanVendorMobile)): ?>
                <a href="tel:<?= htmlspecialchars($cleanVendorMobile) ?>" class="store-contact-pill" title="Call Store">
                    <i class="fa-solid fa-phone" style="color: var(--brand);"></i> <?= htmlspecialchars($order->vendor_mobile) ?>
                </a>
                <a href="https://wa.me/91<?= $cleanVendorMobile ?>" target="_blank" class="store-contact-pill wa" title="Chat on WhatsApp">
                    <i class="fa-brands fa-whatsapp" style="color: #10b981;"></i> WhatsApp
                </a>
            <?php endif; ?>
            <?php if (!empty($order->vendor_email)): ?>
                <a href="mailto:<?= htmlspecialchars($order->vendor_email) ?>" class="store-contact-pill" title="Send Email">
                    <i class="fa-solid fa-envelope" style="color: var(--brand);"></i> Email
                </a>
            <?php endif; ?>
        </div>
    </header>

    <!-- Full-Width Order Hero Banner -->
    <section class="order-hero-banner">
        <div class="order-hero-left">
            <span class="order-status-pill">
                <span class="order-status-dot"></span> Active Order &amp; Purifier Warranty
            </span>
            <div class="order-hero-title">
                Order <span class="order-hero-num">#<?= str_pad($order->id, 6, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="order-hero-sub">
                Purchased on <?= date('d M Y', strtotime($order->date_of_purchase)) ?> &bull; Managed with Filter Book
            </div>
        </div>

        <div class="order-hero-right">
            <span class="order-hero-label">Total Order Price</span>
            <div class="order-hero-price">₹<?= number_format($order->price, 2) ?></div>
            <?php if ($isEmi): ?>
                <span class="order-hero-type emi"><i class="fa-solid fa-clock-rotate-left"></i> EMI Plan (₹<?= number_format((float)($order->emi_amount ?? 0), 2) ?>/mo)</span>
            <?php else: ?>
                <span class="order-hero-type cash"><i class="fa-solid fa-money-bill-wave"></i> Cash Payment</span>
            <?php endif; ?>
        </div>
    </section>

    <!-- Row 1: Balanced 2-Column Overview (Equal Height Cards) -->
    <div class="balanced-grid">

        <!-- Product & Order Details Card -->
        <div class="card">
            <div class="card-head">
                <div class="card-title">
                    <span class="title-ico"><i class="fa-solid fa-file-invoice"></i></span>
                    Product &amp; Purchase
                </div>
                <span class="badge-count">
                    <i class="fa-solid fa-tag"></i> Order #<?= str_pad($order->id, 6, '0', STR_PAD_LEFT) ?>
                </span>
            </div>

            <div class="info-list">
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-box"></i> Product Name</span>
                    <span class="info-value"><?= htmlspecialchars($order->product_name) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-microchip"></i> Model</span>
                    <span class="info-value"><?= !empty($order->product_modal) ? htmlspecialchars($order->product_modal) : 'Standard Model' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-calendar-check"></i> Purchase Date</span>
                    <span class="info-value"><?= date('d M Y', strtotime($order->date_of_purchase)) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-indian-rupee-sign"></i> Total Amount</span>
                    <span class="info-value" style="color: var(--brand); font-size: 16px; font-weight: 700;">₹<?= number_format($order->price, 2) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-wallet"></i> Payment Method</span>
                    <span class="info-value">
                        <?php if ($isEmi): ?>
                            <span class="order-hero-type emi"><i class="fa-solid fa-clock-rotate-left"></i> EMI Plan</span>
                        <?php else: ?>
                            <span class="order-hero-type cash"><i class="fa-solid fa-money-bill-wave"></i> Cash</span>
                        <?php endif; ?>
                    </span>
                </div>
                <?php if ($isEmi): ?>
                    <div class="info-row">
                        <span class="info-label"><i class="fa-solid fa-hand-holding-dollar"></i> Down Payment</span>
                        <span class="info-value">₹<?= number_format((float)($order->down_payment ?? 0), 2) ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fa-solid fa-calendar-days"></i> Monthly EMI</span>
                        <span class="info-value">₹<?= number_format((float)($order->emi_amount ?? 0), 2) ?>/mo</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fa-solid fa-timeline"></i> Duration</span>
                        <span class="info-value"><?= (int)($order->emi_duration ?? 0) ?> Months</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Customer & Installation Card -->
        <div class="card">
            <div class="card-head">
                <div class="card-title">
                    <span class="title-ico"><i class="fa-solid fa-user-shield"></i></span>
                    Customer &amp; Installation
                </div>
                <span class="badge-count">
                    <i class="fa-solid fa-circle-check"></i> Verified
                </span>
            </div>

            <div class="info-list">
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-user"></i> Customer Name</span>
                    <span class="info-value"><?= htmlspecialchars($order->customer_name) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-phone"></i> Mobile Number</span>
                    <span class="info-value">
                        <?php if (!empty($cleanCustMobile)): ?>
                            <a href="tel:<?= htmlspecialchars($cleanCustMobile) ?>" style="color: var(--brand); text-decoration: none;">
                                <?= htmlspecialchars($order->customer_mobile) ?>
                            </a>
                        <?php else: ?>
                            <?= htmlspecialchars($order->customer_mobile) ?>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-location-dot"></i> Installation Address</span>
                    <span class="info-value"><?= !empty($order->customer_address) ? htmlspecialchars($order->customer_address) : 'No address specified' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-shield-halved"></i> Maintenance Status</span>
                    <span class="info-value" style="color: var(--success);">
                        <i class="fa-solid fa-check"></i> Warranty Active
                    </span>
                </div>
            </div>
        </div>

    </div>

    <!-- Row 2: Service Maintenance Schedule (Full Width) -->
    <?php if (!empty($services)): ?>
        <div class="card" style="height: auto;">
            <div class="card-head">
                <div class="card-title">
                    <span class="title-ico"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                    Service Maintenance Schedule
                </div>
                <span class="badge-count">
                    <?= $completedServices ?> of <?= $totalServices ?> Completed (<?= $serviceProgress ?>%)
                </span>
            </div>

            <!-- Visual Progress Bar -->
            <div class="service-progress-wrap">
                <div class="service-progress-labels">
                    <span>Purifier Maintenance Lifecycle</span>
                    <span><strong><?= $completedServices ?></strong> completed &bull; <strong><?= $totalServices - $completedServices ?></strong> remaining</span>
                </div>
                <div class="service-progress-bar">
                    <div class="service-progress-fill" style="width: <?= $serviceProgress ?>%;"></div>
                </div>
            </div>

            <!-- Full Width Table -->
            <div class="log-table-wrap">
                <table class="log-table">
                    <thead>
                        <tr>
                            <th>Service #</th>
                            <th>Scheduled Date</th>
                            <th>Service Description</th>
                            <th style="text-align: right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $svc): 
                            $isDone = (int)$svc->status === 1;
                        ?>
                            <tr>
                                <td>
                                    <strong>Service <?= (int) $svc->service_number ?></strong>
                                </td>
                                <td>
                                    <i class="fa-regular fa-calendar me-1" style="color: var(--text-muted);"></i>
                                    <?= date('d M Y', strtotime($svc->service_date)) ?>
                                </td>
                                <td>
                                    <span style="color: var(--text-secondary); font-size: 13px;">
                                        <?= $isDone ? 'Routine maintenance & filter inspection completed' : 'Scheduled periodic service & filter check' ?>
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <?php if ($isDone): ?>
                                        <span class="badge-status success">
                                            <i class="fa-solid fa-circle-check"></i> Completed
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-status warning">
                                            <i class="fa-solid fa-clock"></i> Scheduled
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Row 3: EMI Repayment Schedule (If EMI Order, Full Width) -->
    <?php if ($isEmi && !empty($emis)): ?>
        <div class="card" style="height: auto;">
            <div class="card-head">
                <div class="card-title">
                    <span class="title-ico"><i class="fa-solid fa-credit-card"></i></span>
                    EMI Repayment Schedule
                </div>
                <span class="badge-count">
                    <?= count($emis) ?> Total Installments
                </span>
            </div>

            <div class="log-table-wrap">
                <table class="log-table">
                    <thead>
                        <tr>
                            <th>Installment #</th>
                            <th>Due Date</th>
                            <th>Installment Amount</th>
                            <th style="text-align: right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($emis as $emi): 
                            $isPaid = (int)$emi->status === 1;
                        ?>
                            <tr>
                                <td><strong>EMI #<?= (int) $emi->emi_number ?></strong></td>
                                <td><?= date('d M Y', strtotime($emi->emi_date)) ?></td>
                                <td><strong>₹<?= number_format((float)($order->emi_amount ?? 0), 2) ?></strong></td>
                                <td style="text-align: right;">
                                    <?php if ($isPaid): ?>
                                        <span class="badge-status success"><i class="fa-solid fa-circle-check"></i> Paid</span>
                                    <?php else: ?>
                                        <span class="badge-status warning"><i class="fa-solid fa-clock"></i> Due</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Row 4: Support & Raise Complaint Banner (Full Width) -->
    <div class="complaint-banner">
        <div class="complaint-banner-left">
            <div class="complaint-ico-wrap">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <h3>Experiencing an issue with your purifier?</h3>
                <p>Request maintenance, filter replacement, or report breakdown directly to <?= htmlspecialchars($order->vendor_name) ?>.</p>
            </div>
        </div>
        <div class="complaint-banner-actions">
            <a href="<?= site_url('complaint/' . $order->customer_id . '?order_id=' . $order->id) ?>" class="btn-complaint">
                <i class="fa-solid fa-triangle-exclamation"></i> Raise Complaint
            </a>
            <?php if (!empty($cleanVendorMobile)): ?>
                <a href="https://wa.me/91<?= $cleanVendorMobile ?>" target="_blank" class="btn-wa-support">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp Support
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Public Footer -->
    <footer class="public-footer">
        <span>Powered by <a href="<?= base_url() ?>">Filter Book</a> &bull; Water Purifier Management System</span>
    </footer>

</div>

</body>
</html>
