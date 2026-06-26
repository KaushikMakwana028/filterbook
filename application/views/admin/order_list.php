<div class="page-wrapper">
    <div class="page-content">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

            /* ──────────────────────────────────────
               TOKENS — same system as the Customers page
               ────────────────────────────────────── */
            .ol-page {
                --primary: #6366F1;
                --primary-hover: #4F46E5;
                --primary-light: #EEF2FF;
                --text: #1F2937;
                --text-secondary: #6B7280;
                --text-muted: #9CA3AF;
                --border: #E5E7EB;
                --border-light: #F3F4F6;
                --bg: #F9FAFB;
                --white: #FFFFFF;
                --success: #059669;
                --success-bg: #ECFDF5;
                --warning: #D97706;
                --warning-bg: #FFFBEB;
                --danger: #DC2626;
                --danger-bg: #FEF2F2;
                --info: #2563EB;
                --info-bg: #EFF6FF;
                --radius: 8px;
                --radius-lg: 12px;
                --shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
                --shadow-md: 0 4px 14px rgba(0, 0, 0, 0.08);
                --transition: all 0.18s ease;
            }

            [data-theme="dark"] .ol-page {
                --text: var(--text-primary);
                --text-secondary: #94a3b8;
                --text-muted: #64748b;
                --border: var(--border-color);
                --border-light: rgba(255, 255, 255, 0.06);
                --bg: var(--bg-tertiary);
                --white: var(--bg-secondary);
            }

            .ol-page,
            .ol-page *,
            .ol-page *::before,
            .ol-page *::after {
                box-sizing: border-box;
            }

            .ol-page {
                font-family: 'Inter', -apple-system, sans-serif;
                color: var(--text);
                line-height: 1.5;
            }

            .ol-page-content {
                background: var(--bg);
                border-radius: 16px;
                padding: 1.25rem 1.25rem 1.5rem;
            }

            /* ──────────────────────────────────────
               PAGE HEADER
               ────────────────────────────────────── */
            .ol-page-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1.25rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .ol-page-header-left h1 {
                font-size: 1.625rem;
                font-weight: 700;
                color: var(--text);
                letter-spacing: -0.02em;
                margin: 0;
            }

            .ol-page-header-left p {
                font-size: 0.875rem;
                color: var(--text-secondary);
                margin: 0.25rem 0 0;
            }

            .ol-page-header-right {
                display: flex;
                gap: 0.75rem;
            }

            /* ──────────────────────────────────────
               BUTTONS
               ────────────────────────────────────── */
            .ol-btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.625rem 1.25rem;
                border-radius: var(--radius);
                font-weight: 500;
                font-size: 0.875rem;
                font-family: inherit;
                cursor: pointer;
                transition: var(--transition);
                border: none;
                white-space: nowrap;
                text-decoration: none !important;
            }

            .ol-btn-primary {
                background: var(--primary);
                color: var(--white) !important;
                box-shadow: 0 1px 2px rgba(99, 102, 241, 0.3);
            }

            .ol-btn-primary:hover {
                background: var(--primary-hover);
            }

            .ol-btn-secondary {
                background: var(--white);
                color: var(--text) !important;
                border: 1px solid var(--border);
            }

            .ol-btn-secondary:hover {
                background: var(--bg);
                border-color: #D1D5DB;
            }

            .ol-btn-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.8125rem;
            }

            .ol-records-pill {
                border-radius: 999px;
                cursor: default;
                font-weight: 600;
                color: var(--text-secondary);
            }

            .ol-records-pill i {
                color: var(--primary);
            }

            /* ──────────────────────────────────────
               TOOLBAR
               ────────────────────────────────────── */
            .ol-toolbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1rem;
                flex-wrap: wrap;
            }

            .ol-toolbar-left {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                flex: 1;
                flex-wrap: wrap;
            }

            .ol-toolbar-right {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .ol-search-box {
                position: relative;
                max-width: 280px;
                flex: 1;
                min-width: 180px;
            }

            .ol-search-box input {
                width: 100%;
                padding: 0.625rem 1rem 0.625rem 2.5rem;
                border: 1px solid var(--border);
                border-radius: var(--radius);
                font-size: 0.875rem;
                font-family: inherit;
                background: var(--white);
                color: var(--text);
                transition: var(--transition);
            }

            .ol-search-box input:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
            }

            .ol-search-box input::placeholder {
                color: var(--text-muted);
            }

            .ol-search-box i {
                position: absolute;
                left: 0.875rem;
                top: 50%;
                transform: translateY(-50%);
                color: var(--text-muted);
                font-size: 0.8125rem;
            }

            .ol-filter-select,
            .ol-per-page select {
                padding: 0.5rem 2.25rem 0.5rem 0.875rem !important;
                border: 1px solid var(--border) !important;
                border-radius: 999px !important;
                font-size: 0.8125rem !important;
                font-weight: 600 !important;
                font-family: inherit !important;
                color: var(--text) !important;
                cursor: pointer !important;
                outline: none !important;
                transition: var(--transition) !important;
                appearance: none !important;
                -webkit-appearance: none !important;
                -moz-appearance: none !important;
                background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 12px center !important;
                background-size: 12px 12px !important;
            }

            [data-theme="dark"] .ol-filter-select,
            [data-theme="dark"] .ol-per-page select {
                background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 12px center !important;
            }

            .ol-filter-select:focus,
            .ol-per-page select:focus {
                border-color: var(--primary) !important;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12) !important;
            }

            .ol-per-page {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 0.8125rem;
                color: var(--text-secondary);
                font-weight: 500;
            }

            /* ──────────────────────────────────────
               ALERTS
               ────────────────────────────────────── */
            .ol-alert {
                display: flex;
                align-items: center;
                gap: 0.6rem;
                padding: 0.75rem 1rem;
                margin-bottom: 1rem;
                border-radius: var(--radius);
                font-size: 0.875rem;
                font-weight: 500;
            }

            .ol-alert-success {
                background: var(--success-bg);
                border: 1px solid #A7F3D0;
                color: var(--success);
            }

            .ol-alert-danger {
                background: var(--danger-bg);
                border: 1px solid #FECACA;
                color: var(--danger);
            }

            /* ──────────────────────────────────────
               TABLE CARD
               ────────────────────────────────────── */
            .ol-table-card {
                background: var(--white);
                border: 1px solid var(--border);
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow);
                overflow: hidden;
            }

            .ol-table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .ol-table {
                width: 100%;
                border-collapse: collapse;
                text-align: left;
            }

            .ol-table thead {
                background: var(--bg);
                border-bottom: 1px solid var(--border);
            }

            .ol-table thead th {
                padding: 0.75rem 1.25rem;
                font-size: 0.72rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                color: var(--text-secondary);
                white-space: nowrap;
            }

            .ol-table tbody tr {
                border-bottom: 1px solid var(--border-light);
                transition: var(--transition);
            }

            .ol-table tbody tr:last-child {
                border-bottom: none;
            }

            .ol-table tbody tr:hover {
                background: var(--bg);
            }

            .ol-table tbody td {
                padding: 1rem 1.25rem;
                font-size: 0.875rem;
                color: var(--text);
                vertical-align: middle;
            }

            .ol-order-id {
                font-weight: 700;
                color: var(--primary);
                white-space: nowrap;
            }

            .ol-customer-name {
                font-weight: 600;
                color: var(--text);
                text-decoration: none !important;
            }

            .ol-customer-name:hover {
                color: var(--primary);
                text-decoration: underline !important;
            }

            .ol-mobile {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                color: var(--text-secondary);
                font-weight: 500;
                white-space: nowrap;
            }

            .ol-mobile i {
                color: var(--text-muted);
                font-size: 0.8rem;
            }

            .ol-price {
                font-weight: 600;
                white-space: nowrap;
            }

            /* ── Badge ── */
            .ol-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
                font-weight: 600;
                padding: 0.3rem 0.7rem;
                border-radius: 999px;
                font-size: 0.75rem;
                white-space: nowrap;
            }

            .ol-badge-cash {
                background: var(--success-bg);
                color: var(--success);
            }

            .ol-badge-emi {
                background: var(--info-bg);
                color: var(--info);
            }

            [data-theme="dark"] .ol-badge-cash {
                background: rgba(5, 150, 105, 0.16);
                color: #34d399;
            }

            [data-theme="dark"] .ol-badge-emi {
                background: rgba(37, 99, 235, 0.18);
                color: #60a5fa;
            }

            /* ── Actions ── */
            .ol-actions {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .ol-action-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2rem;
                height: 2rem;
                border-radius: var(--radius);
                background: transparent;
                border: none;
                color: var(--text-muted);
                transition: var(--transition);
                text-decoration: none !important;
                font-size: 0.85rem;
            }

            .ol-action-btn:hover {
                background: var(--bg);
                color: var(--text);
            }

            .ol-action-btn.view:hover {
                background: var(--info-bg);
                color: var(--info);
            }

            .ol-action-btn.edit:hover {
                background: var(--primary-light);
                color: var(--primary);
            }

            .ol-action-btn.delete:hover {
                background: var(--danger-bg);
                color: var(--danger);
            }

            [data-theme="dark"] .ol-action-btn.view:hover {
                background: rgba(37, 99, 235, 0.16);
            }

            [data-theme="dark"] .ol-action-btn.edit:hover {
                background: rgba(99, 102, 241, 0.16);
            }

            [data-theme="dark"] .ol-action-btn.delete:hover {
                background: rgba(220, 38, 38, 0.16);
            }

            /* ──────────────────────────────────────
               FOOTER / PAGINATION
               ────────────────────────────────────── */
            .ol-table-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.875rem 1.25rem;
                border-top: 1px solid var(--border);
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .ol-table-info {
                font-size: 0.8125rem;
                color: var(--text-secondary);
            }

            .ol-table-info strong {
                color: var(--text);
                font-weight: 600;
            }

            .ol-pagination {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .ol-page-btn {
                min-width: 2rem;
                height: 2rem;
                padding: 0 0.4rem;
                border: 1px solid var(--border);
                background: var(--white);
                border-radius: var(--radius);
                color: var(--text-secondary);
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.8125rem;
                font-weight: 500;
                transition: var(--transition);
                font-family: inherit;
            }

            .ol-page-btn:hover:not(.active):not(.disabled) {
                background: var(--bg);
                border-color: #D1D5DB;
                color: var(--text);
            }

            .ol-page-btn.active {
                background: var(--primary);
                border-color: var(--primary);
                color: var(--white);
            }

            .ol-page-btn.disabled {
                opacity: 0.4;
                cursor: not-allowed;
                pointer-events: none;
            }

            /* ──────────────────────────────────────
               EMPTY / NO RESULTS
               ────────────────────────────────────── */
            .ol-empty {
                padding: 4rem 2rem;
                text-align: center;
            }

            .ol-empty-icon {
                width: 4rem;
                height: 4rem;
                border-radius: 50%;
                background: var(--bg);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1rem;
                font-size: 1.5rem;
                color: var(--text-muted);
            }

            .ol-empty h3 {
                font-size: 1rem;
                font-weight: 600;
                color: var(--text);
                margin: 0 0 0.25rem;
            }

            .ol-empty p {
                font-size: 0.875rem;
                color: var(--text-secondary);
                margin: 0 0 1.25rem;
            }

            .ol-no-results {
                display: none;
                text-align: center;
                padding: 3rem 2rem;
                color: var(--text-muted);
                font-size: 0.875rem;
                font-weight: 500;
            }

            .ol-no-results i {
                font-size: 1.75rem;
                display: block;
                margin-bottom: 0.5rem;
                color: var(--border);
            }

            /* ══════════════════════════════════════════
               MOBILE — TABLE BECOMES CARDS
               ══════════════════════════════════════════ */
            @media (max-width: 768px) {

                .ol-page-content {
                    padding: 0.875rem 0.75rem 1.25rem;
                }

                .ol-page-header {
                    flex-direction: column;
                    gap: 0.75rem;
                    margin-bottom: 1rem;
                }

                .ol-page-header-left h1 {
                    font-size: 1.3rem;
                }

                .ol-page-header-right {
                    width: 100%;
                }

                .ol-page-header-right .ol-btn {
                    width: 100%;
                    justify-content: center;
                }

                .ol-toolbar {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 0.625rem;
                    margin-bottom: 0.875rem;
                }

                .ol-toolbar-left {
                    flex-direction: column;
                    align-items: stretch;
                }

                .ol-search-box {
                    max-width: 100%;
                }

                .ol-filter-select {
                    width: 100%;
                }

                .ol-per-page {
                    justify-content: space-between;
                }

                .ol-toolbar-right {
                    justify-content: flex-end;
                }

                .ol-table-card {
                    background: transparent;
                    border: none;
                    box-shadow: none;
                    border-radius: 0;
                }

                .ol-table-wrapper {
                    overflow: visible;
                }

                .ol-table thead {
                    display: none;
                }

                .ol-table tbody {
                    display: block;
                    width: 100%;
                }

                /* Each order becomes a card. Columns:
                   1 Order ID · 2 Customer · 3 Mobile · 4 Product
                   5 Date · 6 Price · 7 Payment Type · 8 Actions */

                .ol-table tbody tr.ol-data-row {
                    display: flex;
                    flex-wrap: wrap;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                    padding: 0.875rem 1rem;
                    margin-bottom: 0.625rem;
                }

                .ol-table tbody tr.ol-data-row td {
                    padding: 0;
                    border: none;
                    font-size: 0.875rem;
                }

                /* Row 1: Order ID + Payment badge side by side */
                .ol-table tbody tr.ol-data-row td:nth-child(1) {
                    order: 1;
                    width: 60%;
                    font-size: 0.95rem;
                }

                .ol-table tbody tr.ol-data-row td:nth-child(7) {
                    order: 2;
                    width: 40%;
                    display: flex;
                    justify-content: flex-end;
                }

                /* Row 2: Customer name, full width */
                .ol-table tbody tr.ol-data-row td:nth-child(2) {
                    order: 3;
                    width: 100%;
                    padding-top: 0.5rem;
                    padding-bottom: 0.75rem;
                    border-bottom: 1px solid var(--border-light);
                    margin-bottom: 0.625rem;
                }

                .ol-table tbody tr.ol-data-row td:nth-child(2) .ol-customer-name {
                    font-size: 0.9375rem;
                }

                /* Label rows: Mobile, Product, Date, Price */
                .ol-table tbody tr.ol-data-row td:nth-child(3),
                .ol-table tbody tr.ol-data-row td:nth-child(4),
                .ol-table tbody tr.ol-data-row td:nth-child(5),
                .ol-table tbody tr.ol-data-row td:nth-child(6) {
                    order: 4;
                    width: 100%;
                    display: flex;
                    align-items: flex-start;
                    gap: 0.5rem;
                    padding: 0.2rem 0;
                }

                .ol-table tbody tr.ol-data-row td:nth-child(3)::before,
                .ol-table tbody tr.ol-data-row td:nth-child(4)::before,
                .ol-table tbody tr.ol-data-row td:nth-child(5)::before,
                .ol-table tbody tr.ol-data-row td:nth-child(6)::before {
                    font-size: 0.7rem;
                    font-weight: 600;
                    color: var(--text-muted);
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                    white-space: nowrap;
                    min-width: 70px;
                    margin-top: 2px;
                }

                .ol-table tbody tr.ol-data-row td:nth-child(3)::before {
                    content: "Mobile:";
                }

                .ol-table tbody tr.ol-data-row td:nth-child(4)::before {
                    content: "Product:";
                }

                .ol-table tbody tr.ol-data-row td:nth-child(5)::before {
                    content: "Date:";
                }

                .ol-table tbody tr.ol-data-row td:nth-child(6)::before {
                    content: "Price:";
                }

                /* Actions, bottom, full width */
                .ol-table tbody tr.ol-data-row td:nth-child(8) {
                    order: 5;
                    width: 100%;
                    display: flex;
                    justify-content: flex-end;
                    padding-top: 0.625rem;
                    margin-top: 0.5rem;
                    border-top: 1px solid var(--border-light);
                }

                .ol-table-footer {
                    flex-direction: column;
                    align-items: center;
                    gap: 0.625rem;
                    padding: 0.75rem 0;
                    border-top: none;
                    background: transparent;
                }

                .ol-table-info {
                    font-size: 0.75rem;
                    text-align: center;
                }
            }

            @media (max-width: 480px) {
                .ol-page-content {
                    padding: 0.75rem 0.5rem 1rem;
                }

                .ol-page-btn {
                    min-width: 1.75rem;
                    height: 1.75rem;
                    font-size: 0.75rem;
                }
            }
        </style>

        <?php $totalOrders = !empty($orders) ? count($orders) : 0; ?>

        <div class="ol-page">
            <div class="ol-page-content">

                <!-- Page Header -->
                <div class="ol-page-header">
                    <div class="ol-page-header-left">
                        <h1>Orders</h1>
                        <p>Manage and view all customer orders</p>
                    </div>
                    <div class="ol-page-header-right">
                        <a href="<?= site_url('admin/orders/new_order') ?>" class="ol-btn ol-btn-primary">
                            <i class="fas fa-plus"></i> New Order
                        </a>
                    </div>
                </div>

                <!-- Flash Messages -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="ol-alert ol-alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?= $this->session->flashdata('success') ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="ol-alert ol-alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= $this->session->flashdata('error') ?>
                    </div>
                <?php endif; ?>

                <!-- Toolbar -->
                <div class="ol-toolbar">
                    <div class="ol-toolbar-left">
                        <div class="ol-search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search orders..." id="olSearchInput"
                                onkeyup="olSearchOrders()">
                        </div>
                        <select class="ol-filter-select" id="olPaymentFilter" onchange="olResetPagination()">
                            <option value="all" selected>All Payment Types</option>
                            <option value="cash">Cash</option>
                            <option value="emi">EMI</option>
                        </select>
                        <div class="ol-per-page">
                            <span>Show</span>
                            <select id="olPerPage" onchange="olResetPagination()">
                                <option value="10" selected>10</option>
                                <option value="15">15</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>
                    <div class="ol-toolbar-right">
                        <span class="ol-btn ol-btn-secondary ol-btn-sm ol-records-pill">
                            <i class="fas fa-shopping-bag"></i>
                            <span id="olToolbarCount"><?= $totalOrders ?></span> records
                        </span>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="ol-table-card">
                    <div class="ol-table-wrapper">
                        <?php if ($totalOrders > 0): ?>
                            <table class="ol-table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Mobile</th>
                                        <th>Product Name</th>
                                        <th>Purchase Date</th>
                                        <th>Price</th>
                                        <th>Payment Type</th>
                                        <th style="width: 120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="olTableBody">
                                    <?php foreach ($orders as $o):
                                        $isEmi = (int) $o->payment_type === 1;
                                    ?>
                                        <tr class="ol-data-row" data-payment="<?= $isEmi ? 'emi' : 'cash' ?>">
                                            <td>
                                                <span class="ol-order-id">ORD-<?= str_pad($o->id, 5, '0', STR_PAD_LEFT) ?></span>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('admin/orders/customer/' . $o->customer_id) ?>" class="ol-customer-name">
                                                    <?= htmlspecialchars($o->name) ?>
                                                </a>
                                            </td>
                                            <td>
                                                <span class="ol-mobile">
                                                    <i class="fas fa-phone-alt"></i>
                                                    <?= htmlspecialchars($o->mobile) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span><?= htmlspecialchars($o->product_name) ?></span>
                                            </td>
                                            <td>
                                                <span><?= date('d M Y', strtotime($o->date_of_purchase)) ?></span>
                                            </td>
                                            <td>
                                                <span class="ol-price">₹<?= number_format((float) $o->price, 2) ?></span>
                                            </td>
                                            <td>
                                                <?php if ($isEmi): ?>
                                                    <span class="ol-badge ol-badge-emi">
                                                        <i class="fas fa-clock"></i> EMI
                                                    </span>
                                                <?php else: ?>
                                                    <span class="ol-badge ol-badge-cash">
                                                        <i class="fas fa-wallet"></i> Cash
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="ol-actions">
                                                    <a href="<?= site_url('admin/orders/view/' . $o->id) ?>" class="ol-action-btn view" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="<?= site_url('admin/orders/edit/' . $o->id) ?>" class="ol-action-btn edit" title="Edit Order">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="<?= site_url('admin/orders/delete/' . $o->id) ?>" class="ol-action-btn delete" title="Delete Order"
                                                        onclick="return confirm('Are you sure you want to delete this order? This will also delete any related services and EMI logs.')">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <!-- No Results (search/filter yields nothing) -->
                            <div class="ol-no-results" id="olNoResults">
                                <i class="fas fa-search"></i>
                                No orders match your search.
                            </div>
                        <?php else: ?>
                            <div class="ol-empty">
                                <div class="ol-empty-icon">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <h3>No orders found</h3>
                                <p>Get started by creating a new order using the button above.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Footer / Pagination -->
                    <?php if ($totalOrders > 0): ?>
                        <div class="ol-table-footer" id="olPaginationWrap">
                            <div class="ol-table-info" id="olPaginationInfo">
                                Showing <strong>1</strong> to <strong>10</strong> of <strong><?= $totalOrders ?></strong> orders
                            </div>
                            <div class="ol-pagination" id="olPagination"></div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        <script>
            let olCurrentPage = 1;

            function olGetPerPage() {
                const el = document.getElementById('olPerPage');
                return el ? parseInt(el.value, 10) : 10;
            }

            function olGetVisibleRows() {
                const searchEl = document.getElementById('olSearchInput');
                const filterEl = document.getElementById('olPaymentFilter');
                const query = searchEl ? searchEl.value.toLowerCase().trim() : '';
                const payment = filterEl ? filterEl.value : 'all';

                const allRows = Array.from(document.querySelectorAll('.ol-data-row'));
                const visible = allRows.filter(row => {
                    const matchesQuery = !query || row.textContent.toLowerCase().includes(query);
                    const matchesPayment = payment === 'all' || row.dataset.payment === payment;
                    return matchesQuery && matchesPayment;
                });
                return {
                    allRows,
                    visible,
                    query
                };
            }

            function olSearchOrders() {
                olCurrentPage = 1;
                olPaginate();
            }

            function olResetPagination() {
                olCurrentPage = 1;
                olPaginate();
            }

            function olPaginate() {
                const perPage = olGetPerPage();
                const {
                    allRows,
                    visible,
                    query
                } = olGetVisibleRows();
                const total = visible.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));

                if (olCurrentPage > totalPages) olCurrentPage = totalPages;

                allRows.forEach(row => row.style.display = 'none');

                const start = (olCurrentPage - 1) * perPage;
                const end = start + perPage;
                visible.forEach((row, i) => {
                    row.style.display = (i >= start && i < end) ? '' : 'none';
                });

                const noResults = document.getElementById('olNoResults');
                if (noResults) noResults.style.display = (total === 0) ? 'block' : 'none';

                const toolbarCount = document.getElementById('olToolbarCount');
                if (toolbarCount) toolbarCount.textContent = total;

                const info = document.getElementById('olPaginationInfo');
                if (info) {
                    const showStart = total > 0 ? start + 1 : 0;
                    const showEnd = Math.min(end, total);
                    info.innerHTML = `Showing <strong>${showStart}</strong> to <strong>${showEnd}</strong> of <strong>${total}</strong> orders`;
                }

                const pagDiv = document.getElementById('olPagination');
                if (!pagDiv) return;
                pagDiv.innerHTML = '';
                if (totalPages <= 1) return;

                const makeBtn = (label, page, disabled, active) => {
                    const btn = document.createElement('button');
                    btn.className = 'ol-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
                    btn.innerHTML = label;
                    if (!disabled) {
                        btn.onclick = () => {
                            olCurrentPage = page;
                            olPaginate();
                        };
                    }
                    return btn;
                };

                pagDiv.appendChild(makeBtn('<i class="fas fa-chevron-left" style="font-size:10px;"></i>', olCurrentPage - 1, olCurrentPage === 1, false));

                for (let i = 1; i <= totalPages; i++) {
                    if (totalPages > 7 && i > 2 && i < totalPages - 1 && Math.abs(i - olCurrentPage) > 1) {
                        if (i === 3 || i === totalPages - 2) {
                            const ell = document.createElement('span');
                            ell.className = 'ol-page-btn disabled';
                            ell.textContent = '…';
                            ell.style.cursor = 'default';
                            pagDiv.appendChild(ell);
                        }
                        continue;
                    }
                    pagDiv.appendChild(makeBtn(i, i, false, i === olCurrentPage));
                }

                pagDiv.appendChild(makeBtn('<i class="fas fa-chevron-right" style="font-size:10px;"></i>', olCurrentPage + 1, olCurrentPage === totalPages, false));
            }

            document.addEventListener('DOMContentLoaded', olPaginate);
        </script>
    </div>
</div>