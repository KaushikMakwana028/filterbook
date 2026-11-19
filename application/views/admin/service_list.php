<div class="page-wrapper">
    <div class="page-content">
        <style>
            /* Service Schedule List - Selvar Reference Design (Unified FilterBook Theme) */
            .sv-wrap {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: var(--font, 'Poppins', sans-serif);
                color: var(--ink);
            }

            /* Header */
            .sv-head {
                display: flex;
                flex-wrap: wrap;
                gap: 16px;
                align-items: flex-end;
                justify-content: space-between;
                margin-bottom: 22px;
            }
            .sv-head-left h1 {
                font-size: clamp(24px, 4vw, 30px);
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
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }

            /* Sort Pill Group */
            .sv-sort-group {
                display: inline-flex;
                gap: 4px;
                background: var(--soft);
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 4px;
            }
            .sv-sort-btn {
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
            .sv-sort-btn:hover {
                color: var(--ink);
            }
            .sv-sort-btn.active {
                background: var(--card);
                color: var(--ink);
                font-weight: 600;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            }

            /* Add Button */
            .sv-btn-new {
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
            .sv-btn-new:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 20px rgba(10, 155, 245, 0.38);
                color: #fff !important;
            }

            /* Alerts */
            .sv-alert {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 18px;
                border-radius: 12px;
                margin-bottom: 18px;
                font-size: 13px;
                font-weight: 500;
            }
            .sv-alert.success {
                background: rgba(16, 185, 129, 0.12);
                border: 1px solid rgba(16, 185, 129, 0.25);
                color: #10b981;
            }
            .sv-alert.error {
                background: rgba(239, 68, 68, 0.12);
                border: 1px solid rgba(239, 68, 68, 0.25);
                color: #ef4444;
            }
            .sv-alert .close-alert {
                margin-left: auto;
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                font-size: 16px;
            }

            /* Main Card Panel */
            .sv-panel {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 20px;
                box-shadow: var(--sh);
                overflow: hidden;
            }

            /* Toolbar */
            .sv-toolbar {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
                align-items: center;
                padding: 14px 20px;
                border-bottom: 1px solid var(--line);
            }
            .sv-search {
                flex: 1 1 280px;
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
            .sv-search:focus-within {
                border-color: var(--brand);
                background: var(--card);
                box-shadow: 0 0 0 3px var(--tint);
            }
            .sv-search i {
                color: var(--mut);
                font-size: 15px;
            }
            .sv-search input {
                border: 0;
                outline: 0;
                flex: 1;
                font-size: 13.5px;
                font-family: inherit;
                background: transparent;
                color: var(--ink);
                min-width: 0;
            }
            .sv-search .search-clear {
                background: none;
                border: none;
                color: var(--mut);
                cursor: pointer;
                display: none;
                font-size: 14px;
                padding: 0;
            }
            .sv-search .search-clear.show {
                display: block;
            }

            .sv-month-wrap {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--mut);
            }

            /* Select elements */
            .sv-select {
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
            .sv-select:focus {
                border-color: var(--brand);
            }

            .sv-show-wrap {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--mut);
                margin-left: auto;
            }

            /* Column Headers */
            .sv-cols {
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
            .sv-grid {
                grid-template-columns: 2.2fr 1.5fr 1.8fr 110px 1.5fr 1.2fr;
            }

            /* Service Rows */
            .sv-row {
                display: grid;
                gap: 16px;
                align-items: center;
                padding: 10px 20px;
                min-height: 56px;
                border-bottom: 1px solid var(--line);
                transition: all 0.15s ease;
                cursor: pointer;
            }
            .sv-row:hover {
                background: var(--soft);
                transform: translateY(-1px);
            }
            .sv-row:last-child {
                border-bottom: 0;
            }

            /* Customer Cell */
            .sv-who {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }
            .sv-avatar {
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
            .sv-who-text {
                min-width: 0;
            }
            .sv-who-name {
                display: block;
                font-weight: 600;
                font-size: 14px;
                color: var(--ink);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* Mobile */
            .sv-mob {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 13px;
                font-weight: 500;
                color: var(--ink);
            }
            .sv-mob i {
                color: var(--brand);
                font-size: 13px;
            }
            .sv-mob a {
                color: var(--ink);
                text-decoration: none;
            }
            .sv-mob a:hover {
                color: var(--brand);
                text-decoration: underline;
            }

            /* Product */
            .sv-prod {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 13px;
                font-weight: 500;
                color: var(--ink);
                min-width: 0;
            }
            .sv-prod i {
                color: var(--mut);
                font-size: 13.5px;
                flex-shrink: 0;
            }
            .sv-prod span {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            /* Service No. Badge */
            .sv-num-pill {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                background: var(--soft);
                border: 1px solid var(--line);
                color: var(--ink);
                font-size: 12px;
                font-weight: 600;
                padding: 3px 8px;
                border-radius: 8px;
                width: fit-content;
            }

            /* Service Date */
            .sv-date {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                color: var(--ink);
                white-space: nowrap;
            }
            .sv-date i {
                color: var(--mut);
                font-size: 13px;
            }

            /* Status Pill */
            .sv-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 12px;
                font-weight: 600;
                padding: 4px 10px;
                border-radius: 999px;
                white-space: nowrap;
                width: fit-content;
            }
            .sv-badge.done {
                background: rgba(16, 185, 129, 0.12);
                color: #10b981;
            }
            .sv-badge.pending {
                background: rgba(245, 158, 11, 0.12);
                color: #f59e0b;
            }
            .sv-badge-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
            }

            /* Actions */
            .sv-acts {
                display: flex;
                gap: 6px;
                justify-content: flex-end;
                align-items: center;
            }
            .sv-act-btn {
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
            .sv-act-btn:hover {
                background: var(--tint);
                color: var(--brand);
                border-color: var(--brand);
            }
            .sv-act-btn.wa:hover {
                background: rgba(37, 211, 102, 0.12);
                color: #25d366;
                border-color: #25d366;
            }

            /* Empty state */
            .sv-empty {
                padding: 60px 20px;
                text-align: center;
                display: none;
            }
            .sv-empty-icon {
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
            .sv-empty h4 {
                font-size: 18px;
                font-weight: 700;
                color: var(--ink);
                margin: 0 0 6px 0;
            }
            .sv-empty p {
                font-size: 13px;
                color: var(--mut);
                margin: 0 0 16px 0;
            }

            /* Footer / Pagination */
            .sv-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 14px 20px;
                border-top: 1px solid var(--line);
                background: var(--card);
                gap: 12px;
                flex-wrap: wrap;
            }
            .sv-foot-info {
                font-size: 13px;
                color: var(--mut);
            }
            .sv-foot-info b {
                color: var(--ink);
            }
            .sv-pagination {
                display: flex;
                align-items: center;
                gap: 5px;
            }
            .sv-page-btn {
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
            .sv-page-btn:hover:not(.disabled) {
                background: var(--tint);
                border-color: var(--brand);
                color: var(--brand);
            }
            .sv-page-btn.active {
                background: var(--btn) !important;
                color: #fff !important;
                border-color: transparent !important;
            }
            .sv-page-btn.disabled {
                opacity: 0.35;
                cursor: not-allowed;
            }

            .sv-mob-label {
                display: none;
            }

            /* Mobile (< 960px) */
            @media (max-width: 960px) {
                .sv-cols {
                    display: none;
                }
                .sv-toolbar {
                    padding: 12px 14px;
                    gap: 10px;
                }
                .sv-search {
                    width: 100%;
                    flex: 1 1 100%;
                }
                .sv-month-wrap, .sv-show-wrap {
                    margin-left: 0;
                    width: 100%;
                    justify-content: space-between;
                }
                .sv-head {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 12px;
                }
                .sv-head-actions {
                    width: 100%;
                    justify-content: space-between;
                }
                .sv-sort-group {
                    flex: 1;
                }
                .sv-sort-btn {
                    flex: 1;
                    text-align: center;
                    padding: 7px 6px;
                }
                .sv-list-container {
                    padding: 12px;
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                    background: var(--soft);
                }
                .sv-row {
                    border: 1px solid var(--line);
                    border-radius: 16px;
                    background: var(--card);
                    padding: 14px 16px;
                    min-height: 0;
                    gap: 8px;
                    display: grid;
                    grid-template-columns: 1fr auto;
                    grid-template-areas:
                        "who status"
                        "mob prod"
                        "date svc";
                    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02);
                    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                }
                .sv-row:hover,
                .sv-row:active {
                    background: var(--card);
                    border-color: rgba(2, 132, 199, 0.45);
                    box-shadow: 0 4px 18px rgba(2, 132, 199, 0.1);
                    transform: translateY(-1px);
                }
                .sv-who {
                    grid-area: who;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    border: none;
                    padding: 0;
                }
                .sv-avatar {
                    width: 38px;
                    height: 38px;
                    min-width: 38px;
                    font-size: 13px;
                }
                .sv-who-name {
                    font-size: 14.5px;
                    font-weight: 600;
                    color: var(--ink);
                }
                .sv-grid-status {
                    grid-area: status;
                    justify-self: end;
                    align-self: center;
                    border: none;
                    padding: 0;
                }
                .sv-grid-status .sv-mob-label {
                    display: none !important;
                }
                .sv-mob {
                    grid-area: mob;
                    padding: 0;
                    border: none;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12.5px;
                    color: var(--ink);
                }
                .sv-mob i {
                    color: var(--brand);
                    font-size: 13px;
                }
                .sv-mob a {
                    color: var(--ink);
                    text-decoration: none;
                    font-weight: 500;
                }
                .sv-prod {
                    grid-area: prod;
                    padding: 0;
                    border: none;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12.5px;
                    color: var(--ink);
                    min-width: 0;
                }
                .sv-prod i {
                    color: var(--brand);
                    font-size: 13px;
                    flex-shrink: 0;
                }
                .sv-prod span {
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                    font-weight: 500;
                }
                .sv-date {
                    grid-area: date;
                    border: none;
                    padding-top: 8px;
                    margin-top: 2px;
                    border-top: 1px solid var(--line);
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12px;
                    color: var(--mut);
                }
                .sv-date i {
                    color: var(--mut);
                    font-size: 13px;
                }
                .sv-grid-svc {
                    grid-area: svc;
                    justify-self: end;
                    align-self: center;
                    border: none;
                    padding-top: 8px;
                    margin-top: 2px;
                    border-top: 1px solid var(--line);
                }
                .sv-grid-svc .sv-mob-label {
                    display: none !important;
                }
                .sv-mob-label {
                    display: none !important;
                }
            }
        </style>

        <?php
        $totalServices = !empty($services) ? count($services) : 0;
        $currentMonth  = (int) date('n');
        $currentMonthServicesCount = 0;
        if (!empty($services)) {
            foreach ($services as $s) {
                $m = !empty($s->service_date) ? (int) date('n', strtotime($s->service_date)) : 0;
                if ($m === $currentMonth) {
                    $currentMonthServicesCount++;
                }
            }
        }
        $monthOptions  = [
            0  => 'All Months',
            1  => 'January',
            2  => 'February',
            3  => 'March',
            4  => 'April',
            5  => 'May',
            6  => 'June',
            7  => 'July',
            8  => 'August',
            9  => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];
        $pastelColors = ['#6366f1', '#14b8a6', '#f43f5e', '#f59e0b', '#3b82f6', '#10b981', '#8b5cf6', '#ec4899'];
        ?>

        <div class="sv-wrap">

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="sv-alert success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="sv-alert error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="sv-head">
                <div class="sv-head-left">
                    <h1><span id="svTotalCount"><?= $currentMonthServicesCount ?></span> services</h1>
                    <p>Track and manage customer service schedules and history</p>
                </div>
                <div class="sv-head-actions">
                    <!-- Sort Pills -->
                    <!-- <div class="sv-sort-group" id="svSortGroup">
                        <button type="button" class="sv-sort-btn active" data-sort="date">Service Date</button>
                        <button type="button" class="sv-sort-btn" data-sort="customer">Customer</button>
                    </div> -->

                    <!-- Add Service Button -->
                    <a href="<?= site_url('admin/service/add') ?>" class="sv-btn-new">
                        <i class="bi bi-plus-lg"></i> Add Service
                    </a>
                </div>
            </div>

            <!-- Main Panel -->
            <div class="sv-panel">

                <!-- Toolbar: Search + Month Filter + Limit -->
                <div class="sv-toolbar">
                    <div class="sv-search">
                        <i class="bi bi-search"></i>
                        <input type="text" id="svSearchInput" placeholder="Search customer, mobile, product..." autocomplete="off">
                        <button type="button" class="search-clear" id="svSearchClear"><i class="bi bi-x-lg"></i></button>
                    </div>

                    <!-- Month Filter -->
                    <div class="sv-month-wrap">
                        <span>Month</span>
                        <select id="svMonthFilter" class="sv-select">
                            <?php foreach ($monthOptions as $mNum => $mLabel): ?>
                                <option value="<?= $mNum ?>" <?= $mNum === $currentMonth ? 'selected' : '' ?>>
                                    <?= $mLabel ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Show Limit -->
                    <div class="sv-show-wrap">
                        <span>Show</span>
                        <select id="svLimit" class="sv-select">
                            <option value="10">10</option>
                            <option value="15" selected>15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <!-- Column Headers (Desktop) -->
                <div class="sv-cols sv-grid">
                    <div>Customer</div>
                    <div>Mobile</div>
                    <div>Product</div>
                    <div>Service #</div>
                    <div>Service Date</div>
                    <div>Status</div>
                </div>

                <!-- List Container -->
                <div class="sv-list-container" id="svListContainer">
                    <?php if (!empty($services)): ?>
                        <?php foreach ($services as $index => $s):
                            $isDone = ((string)($s->status ?? 0) === '1' || strtolower((string)($s->status ?? '')) === 'done');
                            $statusKey = $isDone ? 'done' : 'pending';
                            $statusLabel = $isDone ? 'Done' : 'Pending';
                            $serviceDateTs = !empty($s->service_date) ? strtotime($s->service_date) : 0;
                            $monthVal = $serviceDateTs > 0 ? (int) date('n', $serviceDateTs) : 0;
                            $trimmedName = trim($s->customer_name ?? '');
                            $initials = strtoupper(substr($trimmedName, 0, 2)) ?: 'SV';
                            $color = $pastelColors[($s->customer_id ?? $s->id) % count($pastelColors)];
                            $cleanMobile = preg_replace('/[^0-9]/', '', (string)$s->customer_mobile);
                            $svcNumber = isset($s->service_number) ? (int) $s->service_number : 1;
                            $serviceViewUrl = site_url('admin/service/view/' . (int) $s->id);
                            $isCurrentMonth = ($monthVal === $currentMonth);
                        ?>
                            <div class="sv-row sv-grid sv-item"
                                 data-id="<?= $s->id ?>"
                                 data-href="<?= $serviceViewUrl ?>"
                                 data-name="<?= htmlspecialchars(strtolower($trimmedName)) ?>"
                                 data-mobile="<?= htmlspecialchars($cleanMobile) ?>"
                                 data-product="<?= htmlspecialchars(strtolower((string)$s->product_name)) ?>"
                                 data-date="<?= $serviceDateTs ?>"
                                 data-month="<?= $monthVal ?>"
                                 data-status="<?= $statusKey ?>"
                                 style="<?= $isCurrentMonth ? '' : 'display: none;' ?>"
                                 onclick="window.location='<?= $serviceViewUrl ?>'">

                                <!-- Customer Cell -->
                                <div class="sv-who">
                                    <div class="sv-avatar" style="background: <?= $color ?>;">
                                        <?= htmlspecialchars($initials) ?>
                                    </div>
                                    <div class="sv-who-text">
                                        <b class="sv-who-name"><?= htmlspecialchars($trimmedName ?: 'Unnamed Customer') ?></b>
                                    </div>
                                </div>

                                <!-- Mobile Cell -->
                                <div class="sv-mob">
                                    <span class="sv-mob-label">Mobile</span>
                                    <i class="bi bi-telephone"></i>
                                    <?php if (!empty($s->customer_mobile)): ?>
                                        <a href="tel:<?= htmlspecialchars($s->customer_mobile) ?>" title="Call Customer" onclick="event.stopPropagation()">
                                            <?= htmlspecialchars($s->customer_mobile) ?>
                                        </a>
                                    <?php else: ?>
                                        <span style="color: var(--mut);">—</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Product Cell -->
                                <div class="sv-prod">
                                    <span class="sv-mob-label">Product</span>
                                    <i class="bi bi-box-seam"></i>
                                    <span><?= htmlspecialchars($s->product_name ?? '—') ?></span>
                                </div>

                                <!-- Service Number -->
                                <div class="sv-grid-svc">
                                    <span class="sv-mob-label">Service</span>
                                    <span class="sv-num-pill">
                                        <i class="bi bi-hash"></i> Service <?= $svcNumber ?>
                                    </span>
                                </div>

                                <!-- Service Date -->
                                <div class="sv-date">
                                    <span class="sv-mob-label">Date</span>
                                    <i class="bi bi-calendar3"></i>
                                    <span><?= $serviceDateTs > 0 ? date('d M Y', $serviceDateTs) : '—' ?></span>
                                </div>

                                <!-- Status Badge -->
                                <div class="sv-grid-status">
                                    <span class="sv-mob-label">Status</span>
                                    <span class="sv-badge <?= $statusKey ?>">
                                        <span class="sv-badge-dot"></span>
                                        <?= $statusLabel ?>
                                    </span>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Empty State -->
                <div class="sv-empty" id="svEmptyState" style="<?= $currentMonthServicesCount === 0 ? 'display: block;' : 'display: none;' ?>">
                    <div class="sv-empty-icon"><i class="bi bi-wrench-adjustable-circle"></i></div>
                    <h4>No Services Scheduled</h4>
                    <p>No services match your search or selected month.</p>
                    <a href="<?= site_url('admin/service/add') ?>" class="sv-btn-new" style="display: inline-flex;">
                        <i class="bi bi-plus-lg"></i> Add Service
                    </a>
                </div>

                <!-- Foot / Pagination -->
                <div class="sv-foot" id="svFoot">
                    <div class="sv-foot-info" id="svFootInfo">
                        Showing <b><?= $currentMonthServicesCount > 0 ? 1 : 0 ?></b> to <b><?= min(15, $currentMonthServicesCount) ?></b> of <b><?= $currentMonthServicesCount ?></b> services
                    </div>
                    <div class="sv-pagination" id="svPagination"></div>
                </div>

            </div>

        </div>

        <!-- Client-Side Instant Search, Month Filter, Sort & Pagination -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('svSearchInput');
                const searchClear = document.getElementById('svSearchClear');
                const monthSelect = document.getElementById('svMonthFilter');
                const limitSelect = document.getElementById('svLimit');
                const listContainer = document.getElementById('svListContainer');
                const emptyState = document.getElementById('svEmptyState');
                const footInfo = document.getElementById('svFootInfo');
                const paginationDiv = document.getElementById('svPagination');
                const totalCountSpan = document.getElementById('svTotalCount');
                const sortBtns = document.querySelectorAll('.sv-sort-btn');

                let allItems = Array.from(document.querySelectorAll('.sv-item'));
                let currentSort = 'date';
                let currentQuery = '';
                let currentMonth = monthSelect ? parseInt(monthSelect.value, 10) : 0;
                let currentPage = 1;

                function getLimit() {
                    return limitSelect ? parseInt(limitSelect.value, 10) || 15 : 15;
                }

                function applyFilterAndSort() {
                    let filtered = allItems.filter(item => {
                        // Month filter
                        if (currentMonth > 0) {
                            const itemMonth = parseInt(item.dataset.month, 10) || 0;
                            if (itemMonth !== currentMonth) return false;
                        }

                        // Search filter
                        if (currentQuery) {
                            const name = item.dataset.name || '';
                            const mobile = item.dataset.mobile || '';
                            const prod = item.dataset.product || '';
                            if (!name.includes(currentQuery) &&
                                !mobile.includes(currentQuery) &&
                                !prod.includes(currentQuery)) {
                                return false;
                            }
                        }

                        return true;
                    });

                    // Sorting
                    if (currentSort === 'customer') {
                        filtered.sort((a, b) => (a.dataset.name || '').localeCompare(b.dataset.name || ''));
                    } else { // 'date'
                        filtered.sort((a, b) => (parseInt(a.dataset.date, 10) || 0) - (parseInt(b.dataset.date, 10) || 0));
                    }

                    const total = filtered.length;
                    const limit = getLimit();
                    const totalPages = Math.max(1, Math.ceil(total / limit));

                    if (currentPage > totalPages) currentPage = totalPages;
                    if (currentPage < 1) currentPage = 1;

                    const start = (currentPage - 1) * limit;
                    const end = start + limit;

                    allItems.forEach(item => item.style.display = 'none');

                    filtered.slice(start, end).forEach(item => {
                        item.style.display = 'grid';
                        listContainer.appendChild(item);
                    });

                    if (emptyState) {
                        emptyState.style.display = (total === 0) ? 'block' : 'none';
                    }

                    if (totalCountSpan) {
                        totalCountSpan.textContent = total;
                    }

                    if (footInfo) {
                        const showStart = total > 0 ? start + 1 : 0;
                        const showEnd = Math.min(end, total);
                        footInfo.innerHTML = `Showing <b>${showStart}</b> to <b>${showEnd}</b> of <b>${total}</b> services`;
                    }

                    renderPagination(totalPages);
                }

                function renderPagination(totalPages) {
                    if (!paginationDiv) return;
                    paginationDiv.innerHTML = '';
                    if (totalPages <= 1) return;

                    const makeBtn = (html, page, disabled, active) => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'sv-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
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

                    paginationDiv.appendChild(makeBtn('<i class="bi bi-chevron-left"></i>', currentPage - 1, currentPage === 1, false));

                    for (let p = 1; p <= totalPages; p++) {
                        if (totalPages > 7 && p > 2 && p < totalPages - 1 && Math.abs(p - currentPage) > 1) {
                            if (p === 3 || p === totalPages - 2) {
                                const ell = document.createElement('span');
                                ell.className = 'sv-page-btn disabled';
                                ell.textContent = '…';
                                paginationDiv.appendChild(ell);
                            }
                            continue;
                        }
                        paginationDiv.appendChild(makeBtn(String(p), p, false, p === currentPage));
                    }

                    paginationDiv.appendChild(makeBtn('<i class="bi bi-chevron-right"></i>', currentPage + 1, currentPage === totalPages, false));
                }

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

                if (monthSelect) {
                    monthSelect.addEventListener('change', function () {
                        currentMonth = parseInt(this.value, 10) || 0;
                        currentPage = 1;
                        applyFilterAndSort();
                    });
                }

                if (limitSelect) {
                    limitSelect.addEventListener('change', function () {
                        currentPage = 1;
                        applyFilterAndSort();
                    });
                }

                sortBtns.forEach(btn => {
                    btn.addEventListener('click', function () {
                        sortBtns.forEach(b => b.classList.remove('active'));
                        this.classList.add('active');
                        currentSort = this.dataset.sort || 'date';
                        currentPage = 1;
                        applyFilterAndSort();
                    });
                });

                applyFilterAndSort();
            });
        </script>
    </div>
</div>
