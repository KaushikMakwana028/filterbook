<div class="page-wrapper">
    <div class="page-content">
        <style>
            /* Order List - Selvar Reference Design (Unified FilterBook Theme) */
            .ol-wrap {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: var(--font, 'Poppins', sans-serif);
                color: var(--ink);
            }

            /* Header */
            .ol-head {
                display: flex;
                flex-wrap: wrap;
                gap: 16px;
                align-items: flex-end;
                justify-content: space-between;
                margin-bottom: 22px;
            }
            .ol-head-left h1 {
                font-size: clamp(24px, 4vw, 30px);
                font-weight: 700;
                letter-spacing: -0.5px;
                color: var(--ink);
                margin: 0 0 4px 0;
            }
            .ol-head-left p {
                color: var(--mut);
                font-size: 13.5px;
                margin: 0;
            }
            .ol-head-actions {
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }

            /* Sort Pill Group */
            .ol-sort-group {
                display: inline-flex;
                gap: 4px;
                background: var(--soft);
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 4px;
            }
            .ol-sort-btn {
                border: 0;
                background: transparent;
                padding: 7px 14px;
                border-radius: 9px;
                font-size: 13px;
                font-weight: 500;
                font-family: inherit;
                color: var(--mut);
                cursor: pointer;
                transition: all 0.15s ease;
            }
            .ol-sort-btn:hover {
                color: var(--ink);
            }
            .ol-sort-btn.active {
                background: var(--card);
                color: var(--ink);
                font-weight: 600;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            }

            /* New Order Button */
            .ol-btn-new {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: var(--btn);
                color: #fff !important;
                border: 0;
                border-radius: 12px;
                padding: 9px 18px;
                font-size: 13.5px;
                font-weight: 600;
                font-family: inherit;
                text-decoration: none !important;
                cursor: pointer;
                box-shadow: 0 6px 16px rgba(10, 155, 245, 0.28);
                transition: transform 0.2s, box-shadow 0.2s;
            }
            .ol-btn-new:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 20px rgba(10, 155, 245, 0.38);
                color: #fff !important;
            }

            /* Alerts */
            .ol-alert {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 18px;
                border-radius: 12px;
                margin-bottom: 18px;
                font-size: 13px;
                font-weight: 500;
            }
            .ol-alert.success {
                background: rgba(16, 185, 129, 0.12);
                border: 1px solid rgba(16, 185, 129, 0.25);
                color: #10b981;
            }
            .ol-alert.error {
                background: rgba(239, 68, 68, 0.12);
                border: 1px solid rgba(239, 68, 68, 0.25);
                color: #ef4444;
            }
            .ol-alert .close-alert {
                margin-left: auto;
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                font-size: 16px;
            }

            /* Main Card Panel */
            .ol-panel {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 20px;
                box-shadow: var(--sh);
                overflow: hidden;
            }

            /* Toolbar (Search + Show limit) */
            .ol-toolbar {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
                align-items: center;
                padding: 14px 20px;
                border-bottom: 1px solid var(--line);
            }
            .ol-search {
                flex: 1 1 320px;
                display: flex;
                align-items: center;
                gap: 10px;
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 0 14px;
                height: 42px;
                background: var(--soft);
                transition: border-color 0.2s, background 0.2s;
            }
            .ol-search:focus-within {
                border-color: var(--brand);
                background: var(--card);
                box-shadow: 0 0 0 3px var(--tint);
            }
            .ol-search i {
                color: var(--mut);
                font-size: 15px;
            }
            .ol-search input {
                border: 0;
                outline: 0;
                flex: 1;
                font-size: 13.5px;
                font-family: inherit;
                background: transparent;
                color: var(--ink);
                min-width: 0;
            }
            .ol-search .search-clear {
                background: none;
                border: none;
                color: var(--mut);
                cursor: pointer;
                display: none;
                font-size: 14px;
                padding: 0;
            }
            .ol-search .search-clear.show {
                display: block;
            }

            /* Show limit */
            .ol-show-wrap {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--mut);
                margin-left: auto;
            }
            .ol-select {
                height: 40px;
                border: 1px solid var(--line);
                border-radius: 10px;
                padding: 0 12px;
                font-size: 13px;
                font-family: inherit;
                background: var(--card);
                color: var(--ink);
                outline: none;
                cursor: pointer;
            }
            .ol-select:focus {
                border-color: var(--brand);
            }

            /* Columns Header */
            .ol-cols {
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
            .ol-grid {
                grid-template-columns: 1.2fr 2fr 1.5fr 1.8fr 1.4fr 1.3fr 1.2fr;
            }

            /* Order Rows */
            .ol-row {
                display: grid;
                gap: 16px;
                align-items: center;
                padding: 10px 20px;
                min-height: 56px;
                border-bottom: 1px solid var(--line);
                transition: all 0.15s ease;
                cursor: pointer;
            }
            .ol-row:hover {
                background: var(--soft);
                transform: translateY(-1px);
            }
            .ol-row:last-child {
                border-bottom: 0;
            }

            /* Order ID Cell */
            .ol-oid {
                font-weight: 700;
                color: var(--brand);
                font-size: 13.5px;
            }

            /* Customer Cell */
            .ol-cust-cell {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }
            .ol-avatar {
                width: 38px;
                height: 38px;
                border-radius: 50%;
                display: grid;
                place-items: center;
                color: #fff;
                font-weight: 700;
                font-size: 13px;
                flex-shrink: 0;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            }
            .ol-cust-info {
                min-width: 0;
            }
            .ol-cust-name {
                display: block;
                font-weight: 600;
                font-size: 14px;
                color: var(--ink);
                text-decoration: none !important;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                transition: color 0.15s;
            }
            .ol-cust-name:hover {
                color: var(--brand);
            }

            /* Mobile Cell */
            .ol-mob {
                display: flex;
                align-items: center;
                gap: 7px;
                font-weight: 500;
                font-size: 13px;
                color: var(--ink);
            }
            .ol-mob i {
                color: var(--brand);
                font-size: 13px;
            }
            .ol-mob a {
                color: var(--ink);
                text-decoration: none;
            }
            .ol-mob a:hover {
                color: var(--brand);
                text-decoration: underline;
            }

            /* Product Cell */
            .ol-prod {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 13.5px;
                font-weight: 500;
                color: var(--ink);
                min-width: 0;
            }
            .ol-prod i {
                color: var(--mut);
                font-size: 14px;
                flex-shrink: 0;
            }
            .ol-prod span {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            /* Date Cell */
            .ol-date {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                color: var(--mut);
                white-space: nowrap;
            }
            .ol-date i {
                font-size: 13px;
            }

            /* Price Cell */
            .ol-price {
                font-weight: 700;
                font-size: 14.5px;
                color: var(--ink);
                white-space: nowrap;
            }

            /* Payment Pill */
            .ol-pay-pill {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: rgba(16, 185, 129, 0.12);
                color: #10b981;
                font-size: 12px;
                font-weight: 600;
                padding: 5px 12px;
                border-radius: 999px;
                white-space: nowrap;
            }
            .ol-pay-pill.emi {
                background: rgba(245, 158, 11, 0.12);
                color: #f59e0b;
            }
            .ol-pay-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
            }

            /* Actions Cell */
            .ol-acts {
                display: flex;
                gap: 6px;
                justify-content: flex-end;
                align-items: center;
            }
            .ol-act-btn {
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
            .ol-act-btn:hover {
                background: var(--tint);
                color: var(--brand);
                border-color: var(--brand);
            }
            .ol-act-btn.wa:hover {
                background: rgba(37, 211, 102, 0.12);
                color: #25d366;
                border-color: #25d366;
            }
            .ol-act-btn.del:hover {
                background: rgba(239, 68, 68, 0.12);
                color: #ef4444;
                border-color: #ef4444;
            }

            /* Empty state */
            .ol-empty {
                padding: 60px 20px;
                text-align: center;
                display: none;
            }
            .ol-empty-icon {
                width: 72px;
                height: 72px;
                border-radius: 50%;
                background: var(--tint);
                color: var(--brand);
                display: grid;
                place-content: center;
                font-size: 30px;
                margin: 0 auto 16px;
            }
            .ol-empty h4 {
                font-size: 18px;
                font-weight: 700;
                color: var(--ink);
                margin: 0 0 6px 0;
            }
            .ol-empty p {
                font-size: 13px;
                color: var(--mut);
                margin: 0 0 18px 0;
            }

            /* Footer / Pagination */
            .ol-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 16px 20px;
                border-top: 1px solid var(--line);
                background: var(--card);
                gap: 12px;
                flex-wrap: wrap;
            }
            .ol-foot-info {
                font-size: 13px;
                color: var(--mut);
            }
            .ol-foot-info b, .ol-foot-info strong {
                color: var(--ink);
            }
            .ol-pagination {
                display: flex;
                align-items: center;
                gap: 5px;
            }
            .ol-page-btn {
                min-width: 34px;
                height: 34px;
                padding: 0 8px;
                border-radius: 10px;
                border: 1px solid var(--line);
                background: var(--card);
                color: var(--ink);
                font-size: 13px;
                font-weight: 500;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.15s ease;
                font-family: inherit;
            }
            .ol-page-btn:hover:not(.disabled) {
                background: var(--tint);
                border-color: var(--brand);
                color: var(--brand);
            }
            .ol-page-btn.active {
                background: var(--btn) !important;
                color: #fff !important;
                border-color: transparent !important;
            }
            .ol-page-btn.disabled {
                opacity: 0.35;
                cursor: not-allowed;
            }

            .ol-mob-label {
                display: none;
            }

            /* ================= MOBILE RESPONSIVE (< 960px) ================= */
            @media (max-width: 960px) {
                .ol-cols {
                    display: none;
                }
                .ol-toolbar {
                    padding: 12px 14px;
                    gap: 10px;
                }
                .ol-search {
                    width: 100%;
                    flex: 1 1 100%;
                }
                .ol-show-wrap {
                    margin-left: 0;
                    width: 100%;
                    justify-content: space-between;
                }
                .ol-head {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 10px;
                }
                .ol-head-left h1 {
                    font-size: 20px !important;
                    line-height: 1.25 !important;
                    margin: 0 0 2px 0 !important;
                    word-break: normal !important;
                    white-space: normal !important;
                }
                .ol-head-left p {
                    font-size: 12.5px !important;
                    line-height: 1.35 !important;
                    color: var(--mut) !important;
                    white-space: normal !important;
                }
                .ol-head-actions {
                    width: 100%;
                    justify-content: space-between;
                }
                .ol-sort-group {
                    flex: 1;
                }
                .ol-sort-btn {
                    flex: 1;
                    text-align: center;
                    padding: 6px 6px;
                    font-size: 12px;
                }
                .ol-btn-new {
                    padding: 8px 14px;
                    font-size: 12.5px;
                }
                .ol-list-container {
                    padding: 12px;
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                    background: var(--soft);
                }
                .ol-row {
                    border: 1px solid var(--line);
                    border-radius: 16px;
                    background: var(--card);
                    padding: 14px 16px;
                    min-height: 0;
                    gap: 10px;
                    display: grid;
                    grid-template-columns: 1fr auto;
                    grid-template-areas:
                        "id pay"
                        "cust cust"
                        "mob prod"
                        "date date"
                        "price price";
                    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02);
                    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                }
                .ol-row:hover,
                .ol-row:active {
                    background: var(--card);
                    border-color: rgba(2, 132, 199, 0.45);
                    box-shadow: 0 4px 18px rgba(2, 132, 199, 0.1);
                    transform: translateY(-1px);
                }
                .ol-grid-id {
                    grid-area: id;
                    display: flex;
                    align-items: center;
                }
                .ol-oid {
                    display: inline-flex;
                    align-items: center;
                    font-size: 12.5px;
                    font-weight: 700;
                    color: var(--brand);
                    background: rgba(2, 132, 199, 0.08);
                    padding: 3px 8px;
                    border-radius: 6px;
                }
                .ol-grid-pay {
                    grid-area: pay;
                    justify-self: end;
                    align-self: center;
                    display: flex;
                    align-items: center;
                }
                .ol-grid-pay .ol-mob-label {
                    display: none !important;
                }
                .ol-cust-cell {
                    grid-area: cust;
                    padding: 0;
                    border: none;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }
                .ol-avatar {
                    width: 38px;
                    height: 38px;
                    min-width: 38px;
                    font-size: 13px;
                }
                .ol-cust-name {
                    font-size: 14.5px;
                    font-weight: 600;
                    color: var(--ink);
                }
                .ol-mob {
                    grid-area: mob;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12.5px;
                    color: var(--ink);
                    padding: 0;
                    border: none;
                }
                .ol-mob i {
                    color: var(--brand);
                    font-size: 13px;
                }
                .ol-mob a {
                    color: var(--ink);
                    text-decoration: none;
                    font-weight: 500;
                }
                .ol-prod {
                    grid-area: prod;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12.5px;
                    color: var(--ink);
                    min-width: 0;
                    padding: 0;
                    border: none;
                }
                .ol-prod i {
                    color: var(--brand);
                    font-size: 13px;
                    flex-shrink: 0;
                }
                .ol-prod span {
                    max-width: 100%;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                    font-weight: 500;
                }
                .ol-date {
                    grid-area: date;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12px;
                    color: var(--mut);
                    padding: 0;
                    border: none;
                }
                .ol-date i {
                    color: var(--mut);
                    font-size: 13px;
                }
                .ol-price {
                    grid-area: price;
                    font-size: 16px;
                    font-weight: 700;
                    color: var(--ink);
                    padding-top: 10px;
                    margin-top: 2px;
                    border-top: 1px solid var(--line);
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                }
                .ol-price::after {
                    content: "›";
                    font-size: 18px;
                    font-weight: 400;
                    color: var(--mut);
                }
                .ol-mob-label {
                    display: none !important;
                }
            }
        </style>

        <?php
        $totalOrders = !empty($orders) ? count($orders) : 0;
        $totalRevenue = 0;
        if (!empty($orders)) {
            foreach ($orders as $o) {
                $totalRevenue += (float) ($o->price ?? 0);
            }
        }
        $pastelColors = ['#6366f1', '#14b8a6', '#f43f5e', '#f59e0b', '#3b82f6', '#10b981', '#8b5cf6', '#ec4899'];
        ?>

        <div class="ol-wrap">

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="ol-alert success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="ol-alert error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <!-- Page Header (Selvar Reference Style) -->
            <div class="ol-head">
                <div class="ol-head-left">
                    <h1><span id="olTotalCount"><?= $totalOrders ?></span> orders</h1>
                    <p>Manage and view all customer orders</p>
                </div>
                <div class="ol-head-actions">
                    <!-- Sort Pills -->
                    <!-- <div class="ol-sort-group" id="olSortGroup">
                        <button type="button" class="ol-sort-btn active" data-sort="recent">Recent</button>
                        <button type="button" class="ol-sort-btn" data-sort="price">Price</button>
                        <button type="button" class="ol-sort-btn" data-sort="customer">Customer</button>
                    </div> -->

                    <!-- New Order Button -->
                    <a href="<?= site_url('admin/orders/new_order') ?>" class="ol-btn-new">
                        <i class="bi bi-plus-lg"></i> New Order
                    </a>
                </div>
            </div>

            <!-- Main Panel -->
            <div class="ol-panel">

                <!-- Toolbar: Search + Limit -->
                <div class="ol-toolbar">
                    <div class="ol-search">
                        <i class="bi bi-search"></i>
                        <input type="text" id="olSearchInput" placeholder="Search order ID, customer, product, mobile..." autocomplete="off">
                        <button type="button" class="search-clear" id="olSearchClear"><i class="bi bi-x-lg"></i></button>
                    </div>

                    <!-- Show Limit -->
                    <div class="ol-show-wrap">
                        <span>Show</span>
                        <select id="olLimit" class="ol-select">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <!-- Column Headers (Desktop) -->
                <div class="ol-cols ol-grid">
                    <div>Order ID</div>
                    <div>Customer</div>
                    <div>Mobile</div>
                    <div>Product</div>
                    <div>Purchase Date</div>
                    <div>Price</div>
                    <div>Payment</div>
                </div>

                <!-- Orders List Container -->
                <div class="ol-list-container" id="olListContainer">
                    <?php if (!empty($orders)): ?>
                        <?php foreach ($orders as $index => $o):
                            $trimmedName = trim($o->name ?? '');
                            $initials = strtoupper(substr($trimmedName, 0, 2)) ?: 'CU';
                            $color = $pastelColors[($o->customer_id ?? $o->id) % count($pastelColors)];
                            $cleanMobile = preg_replace('/[^0-9]/', '', (string)$o->mobile);
                            $formattedCode = 'ORD-' . str_pad($o->id, 5, '0', STR_PAD_LEFT);
                            $orderPrice = (float) ($o->price ?? 0);
                            $orderViewUrl = site_url('admin/orders/view/' . $o->id);
                            $isEmi = (int) ($o->payment_type ?? 0) === 1;
                        ?>
                            <div class="ol-row ol-grid ol-item"
                                 data-id="<?= $o->id ?>"
                                 data-href="<?= $orderViewUrl ?>"
                                 data-oid="<?= strtolower($formattedCode) ?>"
                                 data-name="<?= htmlspecialchars(strtolower($trimmedName)) ?>"
                                 data-mobile="<?= htmlspecialchars($cleanMobile) ?>"
                                 data-product="<?= htmlspecialchars(strtolower((string)$o->product_name)) ?>"
                                 data-price="<?= $orderPrice ?>"
                                 data-payment="<?= $isEmi ? 'emi' : 'cash' ?>"
                                 onclick="window.location='<?= $orderViewUrl ?>'">

                                <!-- Order ID Cell -->
                                <div class="ol-grid-id">
                                    <span class="ol-oid"><?= $formattedCode ?></span>
                                </div>

                                <!-- Customer Cell -->
                                <div class="ol-cust-cell">
                                    <div class="ol-avatar" style="background: <?= $color ?>;">
                                        <?= htmlspecialchars($initials) ?>
                                    </div>
                                    <div class="ol-cust-info">
                                        <a href="<?= site_url('admin/orders/customer/' . $o->customer_id) ?>" class="ol-cust-name" title="View customer details" onclick="event.stopPropagation()">
                                            <?= htmlspecialchars($trimmedName ?: 'Unnamed Customer') ?>
                                        </a>
                                    </div>
                                </div>

                                <!-- Mobile Cell -->
                                <div class="ol-mob">
                                    <span class="ol-mob-label">Mobile</span>
                                    <i class="bi bi-telephone"></i>
                                    <?php if (!empty($o->mobile)): ?>
                                        <a href="tel:<?= htmlspecialchars($o->mobile) ?>" title="Call Customer" onclick="event.stopPropagation()">
                                            <?= htmlspecialchars($o->mobile) ?>
                                        </a>
                                    <?php else: ?>
                                        <span style="color: var(--mut);">—</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Product Cell -->
                                <div class="ol-prod">
                                    <span class="ol-mob-label">Product</span>
                                    <i class="bi bi-box-seam"></i>
                                    <span><?= htmlspecialchars($o->product_name ?? '—') ?></span>
                                </div>

                                <!-- Purchase Date Cell -->
                                <div class="ol-date">
                                    <span class="ol-mob-label">Date</span>
                                    <i class="bi bi-calendar3"></i>
                                    <span><?= !empty($o->date_of_purchase) ? date('d M Y', strtotime($o->date_of_purchase)) : '—' ?></span>
                                </div>

                                <!-- Price Cell -->
                                <div class="ol-price">
                                    <span class="ol-mob-label">Price</span>
                                    ₹<?= number_format($orderPrice, 2) ?>
                                </div>

                                <!-- Payment Cell -->
                                <div class="ol-grid-pay">
                                    <span class="ol-mob-label">Payment</span>
                                    <span class="ol-pay-pill <?= $isEmi ? 'emi' : '' ?>">
                                        <span class="ol-pay-dot"></span> <?= $isEmi ? 'EMI' : 'Cash' ?>
                                    </span>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Empty State -->
                <div class="ol-empty" id="olEmptyState">
                    <div class="ol-empty-icon"><i class="bi bi-bag-x"></i></div>
                    <h4>No Orders Found</h4>
                    <p>No orders match your search or filter criteria.</p>
                    <a href="<?= site_url('admin/orders/new_order') ?>" class="ol-btn-new" style="display: inline-flex;">
                        <i class="bi bi-plus-lg"></i> Create First Order
                    </a>
                </div>

                <!-- Foot / Pagination -->
                <div class="ol-foot" id="olFoot">
                    <div class="ol-foot-info" id="olFootInfo">
                        Showing <b>1</b> to <b>10</b> of <b><?= $totalOrders ?></b> orders
                    </div>
                    <div class="ol-pagination" id="olPagination"></div>
                </div>

            </div>

        </div>

        <!-- Client-Side Instant Search, Filter, Sort & Pagination -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('olSearchInput');
                const searchClear = document.getElementById('olSearchClear');
                const limitSelect = document.getElementById('olLimit');
                const listContainer = document.getElementById('olListContainer');
                const emptyState = document.getElementById('olEmptyState');
                const footInfo = document.getElementById('olFootInfo');
                const paginationDiv = document.getElementById('olPagination');
                const totalCountSpan = document.getElementById('olTotalCount');
                const sortBtns = document.querySelectorAll('.ol-sort-btn');

                let allItems = Array.from(document.querySelectorAll('.ol-item'));
                let currentSort = 'recent';
                let currentQuery = '';
                let currentPage = 1;

                function getLimit() {
                    return limitSelect ? parseInt(limitSelect.value, 10) || 10 : 10;
                }

                function applyFilterAndSort() {
                    // Filter
                    let filtered = allItems.filter(item => {
                        // Text search
                        if (currentQuery) {
                            const oid = item.dataset.oid || '';
                            const name = item.dataset.name || '';
                            const mobile = item.dataset.mobile || '';
                            const prod = item.dataset.product || '';
                            if (!oid.includes(currentQuery) &&
                                !name.includes(currentQuery) &&
                                !mobile.includes(currentQuery) &&
                                !prod.includes(currentQuery)) {
                                return false;
                            }
                        }

                        return true;
                    });

                    // Sort
                    if (currentSort === 'price') {
                        filtered.sort((a, b) => (parseFloat(b.dataset.price) || 0) - (parseFloat(a.dataset.price) || 0));
                    } else if (currentSort === 'customer') {
                        filtered.sort((a, b) => (a.dataset.name || '').localeCompare(b.dataset.name || ''));
                    } else { // 'recent'
                        filtered.sort((a, b) => (parseInt(b.dataset.id, 10) || 0) - (parseInt(a.dataset.id, 10) || 0));
                    }

                    // Render Pagination
                    const total = filtered.length;
                    const limit = getLimit();
                    const totalPages = Math.max(1, Math.ceil(total / limit));

                    if (currentPage > totalPages) currentPage = totalPages;
                    if (currentPage < 1) currentPage = 1;

                    const start = (currentPage - 1) * limit;
                    const end = start + limit;

                    // Hide all first
                    allItems.forEach(item => item.style.display = 'none');

                    // Show current page items & re-attach to container in sorted order
                    filtered.slice(start, end).forEach(item => {
                        item.style.display = 'grid';
                        listContainer.appendChild(item);
                    });

                    // Empty state
                    if (emptyState) {
                        emptyState.style.display = (total === 0) ? 'block' : 'none';
                    }

                    // Total Count
                    if (totalCountSpan) {
                        totalCountSpan.textContent = total;
                    }

                    // Foot info
                    if (footInfo) {
                        const showStart = total > 0 ? start + 1 : 0;
                        const showEnd = Math.min(end, total);
                        footInfo.innerHTML = `Showing <b>${showStart}</b> to <b>${showEnd}</b> of <b>${total}</b> orders`;
                    }

                    // Render pagination buttons
                    renderPagination(totalPages);
                }

                function renderPagination(totalPages) {
                    if (!paginationDiv) return;
                    paginationDiv.innerHTML = '';
                    if (totalPages <= 1) return;

                    const makeBtn = (html, page, disabled, active) => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'ol-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
                        btn.innerHTML = html;
                        if (!disabled && !active) {
                            btn.addEventListener('click', () => {
                                currentPage = page;
                                applyFilterAndSort();
                                listContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                            });
                        }
                        return btn;
                    };

                    // Previous button
                    paginationDiv.appendChild(makeBtn('<i class="bi bi-chevron-left"></i>', currentPage - 1, currentPage === 1, false));

                    // Page numbers
                    for (let p = 1; p <= totalPages; p++) {
                        if (totalPages > 7 && p > 2 && p < totalPages - 1 && Math.abs(p - currentPage) > 1) {
                            if (p === 3 || p === totalPages - 2) {
                                const ell = document.createElement('span');
                                ell.className = 'ol-page-btn disabled';
                                ell.textContent = '…';
                                paginationDiv.appendChild(ell);
                            }
                            continue;
                        }
                        paginationDiv.appendChild(makeBtn(String(p), p, false, p === currentPage));
                    }

                    // Next button
                    paginationDiv.appendChild(makeBtn('<i class="bi bi-chevron-right"></i>', currentPage + 1, currentPage === totalPages, false));
                }

                // Search handler
                if (searchInput) {
                    searchInput.addEventListener('input', function () {
                        currentQuery = this.value.trim().toLowerCase();
                        if (searchClear) searchClear.classList.toggle('show', !!currentQuery);
                        currentPage = 1;
                        applyFilterAndSort();
                    });
                }

                if (searchClear) {
                    searchClear.addEventListener('click', function () {
                        if (searchInput) {
                            searchInput.value = '';
                            searchInput.focus();
                        }
                        currentQuery = '';
                        this.classList.remove('show');
                        currentPage = 1;
                        applyFilterAndSort();
                    });
                }

                // Limit change
                if (limitSelect) {
                    limitSelect.addEventListener('change', function () {
                        currentPage = 1;
                        applyFilterAndSort();
                    });
                }

                // Sort buttons
                sortBtns.forEach(btn => {
                    btn.addEventListener('click', function () {
                        sortBtns.forEach(b => b.classList.remove('active'));
                        this.classList.add('active');
                        currentSort = this.dataset.sort || 'recent';
                        currentPage = 1;
                        applyFilterAndSort();
                    });
                });

                // Initial run
                applyFilterAndSort();
            });
        </script>
    </div>
</div>
