<div class="page-wrapper">
    <div class="page-content">
        <style>
            /* Customer View / Detail - Selvar Reference Design (Unified FilterBook Theme) */
            .cv-wrap {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: var(--font, 'Poppins', sans-serif);
                color: var(--ink);
            }

            /* Header */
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
                width: 48px;
                height: 48px;
                border-radius: 50%;
                display: grid;
                place-items: center;
                color: #fff;
                font-weight: 700;
                font-size: 16px;
                flex-shrink: 0;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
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
            }
            .cv-btn-action:hover {
                background: var(--soft);
                color: var(--brand) !important;
                border-color: var(--brand);
            }
            .cv-btn-action.wa {
                color: #25d366 !important;
            }
            .cv-btn-action.wa:hover {
                background: rgba(37, 211, 102, 0.1);
                border-color: #25d366;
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

            /* Info Cards Grid */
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
                padding: 16px 20px;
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

            /* Orders Panel */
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

            /* Column Headers */
            .cv-cols {
                display: grid;
                gap: 16px;
                align-items: center;
                padding: 0 20px;
                height: 42px;
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 0.08em;
                color: var(--mut);
                text-transform: uppercase;
                background: var(--soft);
                border-bottom: 1px solid var(--line);
            }
            .cv-grid {
                grid-template-columns: 1.1fr 2fr 1.4fr 1.3fr 1.1fr 1fr 80px 100px;
            }

            /* Rows */
            .cv-row {
                display: grid;
                gap: 16px;
                align-items: center;
                padding: 10px 20px;
                min-height: 56px;
                border-bottom: 1px solid var(--line);
                transition: background 0.15s ease;
            }
            .cv-row:hover {
                background: var(--soft);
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
                background: rgba(99, 102, 241, 0.12);
                color: #6366f1;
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
                gap: 4px;
                background: var(--soft);
                border: 1px solid var(--line);
                font-size: 11.5px;
                font-weight: 600;
                padding: 3px 8px;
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
                transition: transform 0.2s;
            }
            .cv-qr-thumb:hover {
                transform: scale(1.15);
            }

            /* Action Buttons */
            .cv-acts {
                display: flex;
                gap: 6px;
                justify-content: flex-end;
                align-items: center;
            }
            .cv-act-btn {
                width: 34px;
                height: 34px;
                border-radius: 10px;
                display: grid;
                place-items: center;
                color: var(--mut);
                background: var(--card);
                border: 1px solid var(--line);
                font-size: 13.5px;
                text-decoration: none !important;
                transition: all 0.15s ease;
                cursor: pointer;
            }
            .cv-act-btn:hover {
                background: var(--tint);
                color: var(--brand);
                border-color: var(--brand);
            }
            .cv-act-btn.del:hover {
                background: rgba(239, 68, 68, 0.12);
                color: #ef4444;
                border-color: #ef4444;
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

            /* Mobile (< 960px) */
            @media (max-width: 960px) {
                .cv-cols {
                    display: none;
                }
                .cv-head {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 14px;
                }
                .cv-head-actions {
                    width: 100%;
                    justify-content: space-between;
                }
                .cv-row {
                    display: grid;
                    border-bottom: 1px solid var(--line);
                    padding: 16px;
                    gap: 10px;
                    grid-template-columns: 1fr auto;
                    grid-template-areas:
                        "oid qr"
                        "prod prod"
                        "date price"
                        "pay svc"
                        "acts acts";
                }
                .cv-oid {
                    grid-area: oid;
                }
                .cv-qr-cell {
                    grid-area: qr;
                    justify-self: end;
                }
                .cv-prod {
                    grid-area: prod;
                    padding-top: 6px;
                    border-top: 1px dashed var(--line);
                }
                .cv-date {
                    grid-area: date;
                }
                .cv-price {
                    grid-area: price;
                    justify-self: end;
                    font-size: 16px;
                }
                .cv-pay-cell {
                    grid-area: pay;
                }
                .cv-svc-cell {
                    grid-area: svc;
                    justify-self: end;
                }
                .cv-acts {
                    grid-area: acts;
                    padding-top: 8px;
                    border-top: 1px dashed var(--line);
                    justify-content: flex-end;
                }
                .cv-mob-label {
                    display: block;
                    font-size: 10px;
                    font-weight: 600;
                    letter-spacing: 0.08em;
                    text-transform: uppercase;
                    color: var(--mut);
                    margin-bottom: 2px;
                }
            }

            /* Printable invoice CSS */
            @media print {
                body, .page-wrapper, .page-content {
                    background: #fff !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }
                .cv-wrap, .app-sidebar, .sidebar, header, nav, .skip, .ov, .app-header {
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
        $pastelColors = ['#6366f1', '#14b8a6', '#f43f5e', '#f59e0b', '#3b82f6', '#10b981', '#8b5cf6', '#ec4899'];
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

        <div class="cv-wrap">

            <!-- Page Header -->
            <div class="cv-head">
                <div class="cv-head-left">
                    <div class="cv-head-avatar" style="background: <?= $avatarBg ?>;">
                        <?= htmlspecialchars($customerInitials) ?>
                    </div>
                    <div class="cv-head-title">
                        <h1><?= htmlspecialchars($customer->name) ?></h1>
                        <p><?= $formattedCustId ?> &nbsp;•&nbsp; Customer directory record</p>
                    </div>
                </div>
                <div class="cv-head-actions">
                    <?php if (!empty($cleanCustMobile)): ?>
                        <a href="https://wa.me/91<?= $cleanCustMobile ?>" target="_blank" class="cv-btn-action wa" title="Chat on WhatsApp">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </a>
                    <?php endif; ?>
                    <button onclick="window.print()" class="cv-btn-action" title="Print Invoice">
                        <i class="bi bi-printer"></i> Print Invoice
                    </button>
                    <a href="<?= site_url('admin/orders') ?>" class="cv-btn-action primary">
                        <i class="bi bi-arrow-left"></i> Back to Customers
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
                            <span class="cv-info-label"><i class="bi bi-geo-alt"></i> Address</span>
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
                            <span class="cv-info-label"><i class="bi bi-wallet2"></i> Cash Orders</span>
                            <span class="cv-info-val">
                                <span class="cv-pay-pill">
                                    <span class="cv-pay-dot"></span> <?= $cashOrdersCount ?> Orders
                                </span>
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
                    <div style="text-align: right;">Actions</div>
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
                            <div class="cv-row cv-grid">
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
                                    <a href="<?= $orderQrText ?>" target="_blank" title="Scan QR to View Details">
                                        <img src="<?= $orderQrCodeUrl ?>" alt="QR" class="cv-qr-thumb" />
                                    </a>
                                </div>

                                <!-- Actions -->
                                <div class="cv-acts">
                                    <a href="<?= site_url('admin/orders/view/' . (int) $order->id) ?>" class="cv-act-btn" title="View Order">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= site_url('admin/orders/edit/' . (int) $order->id) ?>" class="cv-act-btn" title="Edit Order">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= site_url('admin/orders/delete/' . (int) $order->id) ?>" class="cv-act-btn del" title="Delete Order" onclick="return confirm('Are you sure you want to delete order <?= $formattedCode ?>?')">
                                        <i class="bi bi-trash3"></i>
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

    </div>
</div>
