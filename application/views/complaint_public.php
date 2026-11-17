<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$selectedOrderId = (int) ($this->input->post('order_id') ?: $this->input->get('order_id'));
$selectedModel = '';
foreach ($orders as $order) {
    if ((int) $order->id === $selectedOrderId) {
        $selectedModel = (string) $order->product_modal;
        break;
    }
}
$customerInitials = '';
$nameParts = explode(' ', trim($customer->name));
$customerInitials .= !empty($nameParts[0]) ? strtoupper($nameParts[0][0]) : '';
$customerInitials .= !empty($nameParts[1]) ? strtoupper($nameParts[1][0]) : '';
if (empty($customerInitials)) {
    $customerInitials = 'CU';
}

$cleanCustMobile = preg_replace('/[^0-9]/', '', (string)$customer->mobile);
$cleanVendorMobile = preg_replace('/[^0-9]/', '', (string)$vendor->mobile);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($vendor->store_name ?? 'Filter Book') ?> — Register Complaint</title>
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
            --success-border: #a7f3d0;
            --danger: #ef4444;
            --danger-light: rgba(239, 68, 68, 0.12);
            --danger-border: #fecaca;
            --warning: #f59e0b;
            --warning-light: rgba(245, 158, 11, 0.12);

            --bg-main: #f4f7fb;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-secondary: #475569;
            --text-muted: #8392a5;
            --border: #e2e8f0;
            --line: #edf2f7;

            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 18px;
            --radius-xl: 22px;
            --shadow-sm: 0 2px 6px rgba(0, 0, 0, 0.03);
            --shadow-md: 0 10px 30px -8px rgba(10, 155, 245, 0.08), 0 4px 12px -2px rgba(0, 0, 0, 0.04);
            --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            min-height: 100vh;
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

        /* ── Store Header Bar ── */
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

        /* ── Hero Banner ── */
        .hero-banner {
            background: var(--hero-gradient);
            border-radius: var(--radius-lg);
            padding: 30px 32px;
            color: #ffffff;
            box-shadow: 0 10px 30px -4px rgba(10, 155, 245, 0.25);
            position: relative;
            overflow: hidden;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 380px;
            height: 380px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.18) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 10px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ffffff;
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 7px rgba(255, 255, 255, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }

        .hero-title {
            font-size: clamp(22px, 3.5vw, 26px);
            font-weight: 800;
            letter-spacing: -0.4px;
            line-height: 1.25;
            margin-bottom: 6px;
        }

        .hero-subtitle {
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.92);
            max-width: 760px;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .hero-chips {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .hero-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 12.5px;
            font-weight: 600;
            color: #ffffff;
        }

        /* ── Balanced 2-Column Overview Row ── */
        .balanced-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .side-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .side-card-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--line);
        }

        .side-card-head-icon {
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

        .side-card-head h3 {
            font-size: 15.5px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0;
        }

        .cust-profile {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }

        .cust-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--brand-gradient);
            color: #ffffff;
            display: grid;
            place-content: center;
            font-size: 17px;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 4px 12px var(--brand-glow);
        }

        .cust-meta {
            min-width: 0;
        }

        .cust-name {
            font-size: 15.5px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 2px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cust-phone {
            font-size: 13px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cust-phone a {
            color: var(--brand);
            text-decoration: none;
            font-weight: 600;
        }

        .info-rows {
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
        }

        .info-item {
            display: flex;
            gap: 10px;
            font-size: 13px;
        }

        .info-item i {
            color: var(--brand);
            font-size: 14px;
            margin-top: 3px;
            flex-shrink: 0;
        }

        .info-item-text {
            flex: 1;
        }

        .info-item-label {
            font-size: 11.5px;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 2px;
        }

        .info-item-val {
            color: var(--text-main);
            font-weight: 600;
            line-height: 1.4;
        }

        .badge-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--tint);
            color: var(--brand);
            font-size: 11.5px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            margin-top: 4px;
        }

        /* ── Full Width Complaint Form ── */
        .form-section {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }

        .form-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 28px;
            border-bottom: 1px solid var(--line);
            background: #fafcff;
            flex-wrap: wrap;
            gap: 14px;
        }

        .form-head-left h2 {
            font-size: 17.5px;
            font-weight: 800;
            color: var(--text-main);
            margin: 0 0 2px 0;
        }

        .form-head-left p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .step-dots {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .step-dot {
            width: 24px;
            height: 6px;
            border-radius: 999px;
            background: var(--border);
            transition: var(--transition);
        }

        .step-dot.active {
            background: var(--brand);
            width: 32px;
        }

        .step-dot.completed {
            background: var(--brand);
        }

        .form-body {
            padding: 28px;
        }

        .form-alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .alert-success {
            background: var(--success-light);
            border: 1px solid var(--success-border);
            color: var(--success);
        }

        .alert-danger {
            background: var(--danger-light);
            border: 1px solid var(--danger-border);
            color: var(--danger);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .label-left {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .label-left i {
            color: var(--brand);
            font-size: 13px;
        }

        .label-left .req {
            color: var(--danger);
            margin-left: 2px;
        }

        .label-tag {
            font-size: 10.5px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 6px;
            background: var(--line);
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 10px 14px;
            font-size: 13.5px;
            color: var(--text-main);
            outline: none;
            transition: var(--transition);
            font-family: inherit;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px var(--brand-glow);
        }

        .form-input[readonly] {
            background: var(--bg-main);
            color: var(--text-secondary);
            cursor: default;
        }

        .form-textarea {
            resize: vertical;
            min-height: 110px;
            line-height: 1.5;
        }

        .input-hint {
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 2px;
        }

        .input-hint i {
            color: var(--brand);
            font-size: 12px;
        }

        /* Product Preview */
        .product-preview {
            grid-column: 1 / -1;
            display: none;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
            border: 1px solid var(--success-border);
            border-radius: var(--radius-md);
            animation: fadeIn 0.3s ease;
        }

        .product-preview.visible {
            display: flex;
        }

        .product-preview-icon {
            width: 38px;
            height: 38px;
            background: #ffffff;
            border-radius: var(--radius-sm);
            display: grid;
            place-content: center;
            color: var(--success);
            font-size: 16px;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.15);
        }

        .product-preview-text .pp-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--success);
            margin-bottom: 2px;
        }

        .product-preview-text .pp-value {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
        }

        .product-preview-text .pp-model {
            font-size: 12px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .char-counter {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .char-counter.warning {
            color: var(--warning);
        }

        .char-counter.danger {
            color: var(--danger);
        }

        /* Form Footer */
        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 28px;
            background: #fafcff;
            border-top: 1px solid var(--line);
            flex-wrap: wrap;
            gap: 16px;
        }

        .form-footer-hint {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--text-muted);
            max-width: 440px;
        }

        .form-footer-hint i {
            color: var(--brand);
            font-size: 14px;
            flex-shrink: 0;
        }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--brand-gradient);
            color: #ffffff !important;
            border: none;
            border-radius: var(--radius-md);
            padding: 12px 28px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 14px var(--brand-glow);
            transition: var(--transition);
            font-family: inherit;
        }

        .btn-submit:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(10, 155, 245, 0.38);
        }

        .btn-submit:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none !important;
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
        }

        @media (max-width: 640px) {
            body {
                padding: 16px 12px 48px;
            }

            .container {
                gap: 16px;
            }

            .store-header-bar,
            .hero-banner,
            .side-card,
            .form-section {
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

            .form-head,
            .form-body,
            .form-footer {
                padding-left: 16px;
                padding-right: 16px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-footer {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .form-footer-hint {
                justify-content: center;
                text-align: center;
            }

            .btn-submit {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Store Navigation Header Bar -->
    <header class="store-header-bar">
        <div class="store-brand-left">
            <div class="store-logo-ico">
                <i class="fa-solid fa-droplet"></i>
            </div>
            <div class="store-brand-text">
                <h1><?= htmlspecialchars($vendor->store_name ?? 'Filter Book') ?></h1>
                <span class="store-verified-tag">
                    <i class="fa-solid fa-circle-check"></i> Verified Store
                </span>
            </div>
        </div>

        <div class="store-contacts-right">
            <?php if (!empty($cleanVendorMobile)): ?>
                <a href="tel:<?= htmlspecialchars($cleanVendorMobile) ?>" class="store-contact-pill" title="Call Store">
                    <i class="fa-solid fa-phone" style="color: var(--brand);"></i> <?= htmlspecialchars($vendor->mobile) ?>
                </a>
                <a href="https://wa.me/91<?= $cleanVendorMobile ?>" target="_blank" class="store-contact-pill wa" title="Chat on WhatsApp">
                    <i class="fa-brands fa-whatsapp" style="color: #10b981;"></i> WhatsApp
                </a>
            <?php endif; ?>
            <?php if (!empty($vendor->email)): ?>
                <a href="mailto:<?= htmlspecialchars($vendor->email) ?>" class="store-contact-pill" title="Send Email">
                    <i class="fa-solid fa-envelope" style="color: var(--brand);"></i> Email
                </a>
            <?php endif; ?>
        </div>
    </header>

    <!-- Support & Complaint Hero Banner -->
    <section class="hero-banner">
        <div class="hero-badge">
            <span class="pulse-dot"></span>
            Support &amp; Complaint Portal
        </div>
        <h1 class="hero-title">Register Service Request / Complaint</h1>
        <p class="hero-subtitle">
            Submit an issue regarding your water purifier or request maintenance directly from <strong><?= htmlspecialchars($vendor->store_name ?? 'Filter Book') ?></strong>.
        </p>
        <div class="hero-chips">
            <div class="hero-chip">
                <i class="fa-solid fa-store"></i>
                <?= htmlspecialchars($vendor->store_name ?? 'Store') ?>
            </div>
            <div class="hero-chip">
                <i class="fa-solid fa-user-check"></i>
                <?= htmlspecialchars($customer->name) ?>
            </div>
            <?php if (!empty($customer->mobile)): ?>
                <div class="hero-chip">
                    <i class="fa-solid fa-phone"></i>
                    <?= htmlspecialchars($customer->mobile) ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Row 1: Balanced 2-Column Overview (Customer Profile & Store Support) -->
    <div class="balanced-grid">

        <!-- Customer Profile Card -->
        <div class="side-card">
            <div class="side-card-head">
                <div class="side-card-head-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h3>Customer Profile</h3>
            </div>

            <div class="cust-profile">
                <div class="cust-avatar"><?= htmlspecialchars($customerInitials) ?></div>
                <div class="cust-meta">
                    <div class="cust-name"><?= htmlspecialchars($customer->name) ?></div>
                    <div class="cust-phone">
                        <i class="fa-solid fa-phone"></i>
                        <a href="tel:<?= htmlspecialchars($customer->mobile) ?>"><?= htmlspecialchars($customer->mobile) ?></a>
                    </div>
                </div>
            </div>

            <div class="info-rows">
                <div class="info-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <div class="info-item-text">
                        <div class="info-item-label">Installation Address</div>
                        <div class="info-item-val"><?= !empty($customer->address) ? htmlspecialchars($customer->address) : 'No address provided' ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fa-solid fa-box-open"></i>
                    <div class="info-item-text">
                        <div class="info-item-label">Registered Products</div>
                        <span class="badge-count">
                            <i class="fa-solid fa-check-circle"></i>
                            <?= count($orders) ?> <?= count($orders) === 1 ? 'Product Owned' : 'Products Owned' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Store Support Card -->
        <div class="side-card">
            <div class="side-card-head">
                <div class="side-card-head-icon">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <h3>Store Support</h3>
            </div>

            <div class="info-rows">
                <div class="info-item">
                    <i class="fa-solid fa-building"></i>
                    <div class="info-item-text">
                        <div class="info-item-label">Service Provider</div>
                        <div class="info-item-val"><?= htmlspecialchars($vendor->store_name ?? 'Filter Book') ?></div>
                    </div>
                </div>
                <?php if (!empty($cleanVendorMobile)): ?>
                    <div class="info-item">
                        <i class="fa-solid fa-phone"></i>
                        <div class="info-item-text">
                            <div class="info-item-label">Helpline Number</div>
                            <div class="info-item-val">
                                <a href="tel:<?= htmlspecialchars($cleanVendorMobile) ?>" style="color: var(--brand); text-decoration: none;">
                                    <?= htmlspecialchars($vendor->mobile) ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($vendor->email)): ?>
                    <div class="info-item">
                        <i class="fa-solid fa-envelope"></i>
                        <div class="info-item-text">
                            <div class="info-item-label">Email Support</div>
                            <div class="info-item-val">
                                <a href="mailto:<?= htmlspecialchars($vendor->email) ?>" style="color: var(--brand); text-decoration: none;">
                                    <?= htmlspecialchars($vendor->email) ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="info-item" style="border-top: 1px dashed var(--line); padding-top: 8px;">
                    <i class="fa-solid fa-shield-halved" style="color: var(--success);"></i>
                    <div class="info-item-text">
                        <p style="font-size: 12px; color: var(--text-secondary); margin: 0; line-height: 1.45;">
                            Your complaint will be recorded with store ID and assigned to a technician for prompt resolution.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Row 2: Full-Width Complaint Form Card -->
    <section class="form-section">
        <div class="form-head">
            <div class="form-head-left">
                <h2>Complaint Details</h2>
                <p>Select your product and describe the issue you are experiencing.</p>
            </div>
            <div class="step-dots" title="Form Completion Progress">
                <div class="step-dot completed"></div>
                <div class="step-dot completed"></div>
                <div class="step-dot active"></div>
                <div class="step-dot"></div>
            </div>
        </div>

        <div class="form-body">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="form-alert alert-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="form-alert alert-danger">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <form id="complaintForm" method="post" action="<?= site_url('complaint/save/' . (int) $customer_id) ?>">
                <div class="form-grid">

                    <!-- Product Selection -->
                    <div class="form-group">
                        <label class="form-label" for="order_id">
                            <span class="label-left">
                                <i class="fa-solid fa-box"></i> Product Name <span class="req">*</span>
                            </span>
                        </label>
                        <select id="order_id" name="order_id" class="form-select" required>
                            <option value="">— Select your product —</option>
                            <?php foreach ($orders as $order): ?>
                                <option value="<?= (int) $order->id ?>"
                                    data-model="<?= htmlspecialchars((string) $order->product_modal) ?>"
                                    data-name="<?= htmlspecialchars($order->product_name) ?>"
                                    <?= $selectedOrderId === (int) $order->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($order->product_name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="input-hint">
                            <i class="fa-solid fa-circle-info"></i>
                            Only your purchased products are listed
                        </span>
                    </div>

                    <!-- Product Model (Auto-Detected) -->
                    <div class="form-group">
                        <label class="form-label" for="product_model">
                            <span class="label-left">
                                <i class="fa-solid fa-microchip"></i> Product Model
                            </span>
                            <span class="label-tag">Auto-detected</span>
                        </label>
                        <input type="text" id="product_model" class="form-input"
                            value="<?= htmlspecialchars($selectedModel) ?>" readonly
                            placeholder="Select a product first">
                    </div>

                    <!-- Product Preview Card -->
                    <div class="product-preview" id="productPreview">
                        <div class="product-preview-icon">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div class="product-preview-text">
                            <div class="pp-label">Selected Product</div>
                            <div class="pp-value" id="ppName">—</div>
                            <div class="pp-model" id="ppModel">—</div>
                        </div>
                    </div>

                    <!-- Issue Category -->
                    <div class="form-group full-width">
                        <label class="form-label" for="issue">
                            <span class="label-left">
                                <i class="fa-solid fa-triangle-exclamation"></i> Issue Category <span class="req">*</span>
                            </span>
                        </label>
                        <select id="issue" name="issue" class="form-select" required>
                            <option value="">— Select issue category —</option>
                            <?php foreach ($issue_options as $issueOption): ?>
                                <option value="<?= htmlspecialchars($issueOption) ?>"
                                    <?= $this->input->post('issue') === $issueOption ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($issueOption) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Complaint Description -->
                    <div class="form-group full-width">
                        <label class="form-label" for="complain_details">
                            <span class="label-left">
                                <i class="fa-solid fa-comment-dots"></i> Complaint Details <span class="req">*</span>
                            </span>
                        </label>
                        <textarea id="complain_details" name="complain_details" class="form-textarea"
                            placeholder="Describe the issue clearly — what happened, when it started, and what symptoms you're experiencing..."
                            required
                            maxlength="1500"><?= htmlspecialchars((string) $this->input->post('complain_details')) ?></textarea>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 4px;">
                            <span class="input-hint">
                                <i class="fa-solid fa-shield-check"></i>
                                Be as detailed as possible for faster resolution
                            </span>
                            <span class="char-counter" id="charCounter">0 / 1,500</span>
                        </div>
                    </div>

                </div>

                <!-- Hidden customer parameters -->
                <input type="hidden" name="customer_name" value="<?= htmlspecialchars($customer->name) ?>">
                <input type="hidden" name="customer_mobile" value="<?= htmlspecialchars($customer->mobile) ?>">
                <input type="hidden" name="customer_address" value="<?= htmlspecialchars($customer->address) ?>">

                <div class="form-footer" style="margin-top: 24px; margin-left: -28px; margin-right: -28px; margin-bottom: -28px;">
                    <div class="form-footer-hint">
                        <i class="fa-solid fa-circle-check"></i>
                        Your complaint will be recorded with store ID and assigned to a technician.
                    </div>
                    <button type="submit" class="btn-submit" id="submitComplaintBtn">
                        <span>Submit Complaint</span>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Public Footer -->
    <footer class="public-footer">
        <span>Powered by <a href="<?= base_url() ?>">Filter Book</a> &bull; Water Purifier Management System</span>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function() {
        const complaintForm = document.getElementById('complaintForm');
        const orderSelect = document.getElementById('order_id');
        const modelInput = document.getElementById('product_model');
        const preview = document.getElementById('productPreview');
        const ppName = document.getElementById('ppName');
        const ppModel = document.getElementById('ppModel');
        const textarea = document.getElementById('complain_details');
        const charCounter = document.getElementById('charCounter');
        const submitButton = document.getElementById('submitComplaintBtn');
        const maxChars = 1500;
        const lockDurationMs = 30 * 60 * 1000;
        const storageKey = 'complaint_submit_lock_<?= (int) $customer_id ?>';
        const defaultButtonHtml = submitButton.innerHTML;
        let lockTimer = null;

        function formatRemainingTime(milliseconds) {
            const totalSeconds = Math.max(0, Math.ceil(milliseconds / 1000));
            const minutes = Math.floor(totalSeconds / 60);
            const seconds = totalSeconds % 60;
            return minutes + ':' + String(seconds).padStart(2, '0');
        }

        function clearSubmitLock() {
            localStorage.removeItem(storageKey);
            submitButton.disabled = false;
            submitButton.innerHTML = defaultButtonHtml;

            if (lockTimer) {
                clearInterval(lockTimer);
                lockTimer = null;
            }
        }

        function applySubmitLock(expiresAt) {
            const remainingMs = expiresAt - Date.now();

            if (remainingMs <= 0) {
                clearSubmitLock();
                return;
            }

            submitButton.disabled = true;
            submitButton.textContent = 'Submit again in ' + formatRemainingTime(remainingMs);

            if (lockTimer) {
                clearInterval(lockTimer);
            }

            lockTimer = setInterval(function() {
                const timeLeft = expiresAt - Date.now();

                if (timeLeft <= 0) {
                    clearSubmitLock();
                    return;
                }

                submitButton.textContent = 'Submit again in ' + formatRemainingTime(timeLeft);
            }, 1000);
        }

        function initializeSubmitLock() {
            const savedExpiry = parseInt(localStorage.getItem(storageKey), 10);
            if (!savedExpiry) return;
            applySubmitLock(savedExpiry);
        }

        // ── Sync product model on select change ──
        function syncModel() {
            const selected = orderSelect.options[orderSelect.selectedIndex];
            const model = selected ? (selected.getAttribute('data-model') || '') : '';
            const name = selected ? (selected.getAttribute('data-name') || '') : '';

            modelInput.value = model;

            if (selected && selected.value) {
                preview.classList.add('visible');
                ppName.textContent = name || selected.textContent.trim();
                ppModel.textContent = model ? 'Model: ' + model : 'Standard Model';
            } else {
                preview.classList.remove('visible');
            }
        }

        orderSelect.addEventListener('change', syncModel);
        syncModel();

        // ── Character counter ──
        function updateCounter() {
            const len = textarea.value.length;
            charCounter.textContent = len.toLocaleString() + ' / ' + maxChars.toLocaleString();

            charCounter.classList.remove('warning', 'danger');
            if (len > maxChars * 0.9) {
                charCounter.classList.add('danger');
            } else if (len > maxChars * 0.7) {
                charCounter.classList.add('warning');
            }
        }

        textarea.addEventListener('input', updateCounter);
        updateCounter();

        // ── Auto-dismiss alerts ──
        document.querySelectorAll('.form-alert').forEach(function(alert) {
            setTimeout(function() {
                alert.style.transition = 'opacity .4s ease, transform .4s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-8px)';
                setTimeout(function() {
                    alert.remove();
                }, 400);
            }, 6000);
        });

        // ── Update step indicator based on form completion ──
        function updateSteps() {
            const dots = document.querySelectorAll('.step-dot');
            const hasProduct = orderSelect.value !== '';
            const hasIssue = document.getElementById('issue').value !== '';
            const hasDetails = textarea.value.trim().length > 10;

            dots[0].className = 'step-dot completed';
            dots[1].className = 'step-dot completed';

            if (hasProduct && hasIssue) {
                dots[2].className = 'step-dot completed';
                dots[3].className = hasDetails ? 'step-dot completed' : 'step-dot active';
            } else if (hasProduct || hasIssue) {
                dots[2].className = 'step-dot active';
                dots[3].className = 'step-dot';
            } else {
                dots[2].className = 'step-dot active';
                dots[3].className = 'step-dot';
            }
        }

        orderSelect.addEventListener('change', updateSteps);
        document.getElementById('issue').addEventListener('change', updateSteps);
        textarea.addEventListener('input', updateSteps);
        updateSteps();

        complaintForm.addEventListener('submit', function() {
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
        });

        initializeSubmitLock();

        <?php if ($this->session->flashdata('success')): ?>
            const successLockExpiresAt = Date.now() + lockDurationMs;
            localStorage.setItem(storageKey, String(successLockExpiresAt));
            applySubmitLock(successLockExpiresAt);

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Complaint Submitted!',
                    text: 'Your complaint has been submitted successfully. A technician will contact you shortly.',
                    confirmButtonColor: '#0a9bf5'
                });
            }
        <?php endif; ?>
    })();
</script>
</body>
</html>
