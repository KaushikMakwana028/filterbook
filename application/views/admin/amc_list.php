<div class="page-wrapper">
    <div class="page-content">
        <style>
            /* AMC Contracts List - Selvar Reference Design (Unified FilterBook Theme) */
            .amc-wrap {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: var(--font, 'Poppins', sans-serif);
                color: var(--ink);
            }

            /* Header */
            .amc-head {
                display: flex;
                flex-wrap: wrap;
                gap: 16px;
                align-items: flex-end;
                justify-content: space-between;
                margin-bottom: 22px;
            }
            .amc-head-left h1 {
                font-size: clamp(24px, 4vw, 30px);
                font-weight: 700;
                letter-spacing: -0.5px;
                color: var(--ink);
                margin: 0 0 4px 0;
            }
            .amc-head-left p {
                color: var(--mut);
                font-size: 13.5px;
                margin: 0;
            }
            .amc-head-actions {
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }

            /* Sort Pill Group */
            .amc-sort-group {
                display: inline-flex;
                gap: 4px;
                background: var(--soft);
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 4px;
            }
            .amc-sort-btn {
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
            .amc-sort-btn:hover {
                color: var(--ink);
            }
            .amc-sort-btn.active {
                background: var(--card);
                color: var(--ink);
                font-weight: 600;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            }

            /* Action Button */
            .amc-btn-new {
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
            .amc-btn-new:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 20px rgba(10, 155, 245, 0.38);
                color: #fff !important;
            }

            /* Alerts */
            .amc-alert {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 18px;
                border-radius: 12px;
                margin-bottom: 18px;
                font-size: 13px;
                font-weight: 500;
            }
            .amc-alert.success {
                background: rgba(16, 185, 129, 0.12);
                border: 1px solid rgba(16, 185, 129, 0.25);
                color: #10b981;
            }
            .amc-alert.error {
                background: rgba(239, 68, 68, 0.12);
                border: 1px solid rgba(239, 68, 68, 0.25);
                color: #ef4444;
            }
            .amc-alert .close-alert {
                margin-left: auto;
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                font-size: 16px;
            }

            /* Main Card Panel */
            .amc-panel {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 20px;
                box-shadow: var(--sh);
                overflow: hidden;
            }

            /* Toolbar (Search + Limit) */
            .amc-toolbar {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
                align-items: center;
                padding: 14px 20px;
                border-bottom: 1px solid var(--line);
            }
            .amc-search {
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
            .amc-search:focus-within {
                border-color: var(--brand);
                background: var(--card);
                box-shadow: 0 0 0 3px var(--tint);
            }
            .amc-search i {
                color: var(--mut);
                font-size: 15px;
            }
            .amc-search input {
                border: 0;
                outline: 0;
                flex: 1;
                font-size: 13.5px;
                font-family: inherit;
                background: transparent;
                color: var(--ink);
                min-width: 0;
            }
            .amc-search .search-clear {
                background: none;
                border: none;
                color: var(--mut);
                cursor: pointer;
                display: none;
                font-size: 14px;
                padding: 0;
            }
            .amc-search .search-clear.show {
                display: block;
            }

            /* Show per-page select */
            .amc-show-wrap {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--mut);
                margin-left: auto;
            }
            .amc-select {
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
            .amc-select:focus {
                border-color: var(--brand);
            }

            /* Column Headers */
            .amc-cols {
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
            .amc-grid {
                grid-template-columns: 2.2fr 1.5fr 1.8fr 1.8fr 1.2fr 1.1fr;
            }

            /* AMC Rows */
            .amc-row {
                display: grid;
                gap: 16px;
                align-items: center;
                padding: 10px 20px;
                min-height: 56px;
                border-bottom: 1px solid var(--line);
                transition: all 0.15s ease;
                cursor: pointer;
            }
            .amc-row:hover {
                background: var(--soft);
                transform: translateY(-1px);
            }
            .amc-row:last-child {
                border-bottom: 0;
            }

            /* Customer Cell */
            .amc-who {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }
            .amc-avatar {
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
            .amc-who-text {
                min-width: 0;
            }
            .amc-who-name {
                display: block;
                font-weight: 600;
                font-size: 14px;
                color: var(--ink);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* Mobile Cell */
            .amc-mob {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 13px;
                font-weight: 500;
                color: var(--ink);
            }
            .amc-mob i {
                color: var(--brand);
                font-size: 13px;
            }
            .amc-mob a {
                color: var(--ink);
                text-decoration: none;
            }
            .amc-mob a:hover {
                color: var(--brand);
                text-decoration: underline;
            }

            /* Product Cell */
            .amc-prod {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 13px;
                font-weight: 500;
                color: var(--ink);
                min-width: 0;
            }
            .amc-prod i {
                color: var(--mut);
                font-size: 13.5px;
                flex-shrink: 0;
            }
            .amc-prod span {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            /* Duration Cell */
            .amc-dates {
                display: flex;
                flex-direction: column;
                font-size: 12.5px;
                color: var(--ink);
                gap: 2px;
            }
            .amc-dates span {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                color: var(--mut);
                font-size: 12px;
            }
            .amc-dates b {
                color: var(--ink);
                font-weight: 600;
            }

            /* Value Cell */
            .amc-val {
                font-weight: 700;
                font-size: 14px;
                color: var(--ink);
                white-space: nowrap;
            }

            /* Status Pill */
            .amc-badge {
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
            .amc-badge.active {
                background: rgba(16, 185, 129, 0.12);
                color: #10b981;
            }
            .amc-badge.expired {
                background: rgba(239, 68, 68, 0.12);
                color: #ef4444;
            }
            .amc-badge-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
            }

            /* Action Buttons */
            .amc-acts {
                display: flex;
                gap: 6px;
                justify-content: flex-end;
                align-items: center;
            }
            .amc-act-btn {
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
            .amc-act-btn:hover {
                background: var(--tint);
                color: var(--brand);
                border-color: var(--brand);
            }
            .amc-act-btn.wa:hover {
                background: rgba(37, 211, 102, 0.12);
                color: #25d366;
                border-color: #25d366;
            }
            .amc-act-btn.del:hover {
                background: rgba(239, 68, 68, 0.12);
                color: #ef4444;
                border-color: #ef4444;
            }

            /* Empty State */
            .amc-empty {
                padding: 60px 20px;
                text-align: center;
                display: none;
            }
            .amc-empty-icon {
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
            .amc-empty h4 {
                font-size: 18px;
                font-weight: 700;
                color: var(--ink);
                margin: 0 0 6px 0;
            }
            .amc-empty p {
                font-size: 13px;
                color: var(--mut);
                margin: 0 0 16px 0;
            }

            /* Footer / Pagination */
            .amc-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 14px 20px;
                border-top: 1px solid var(--line);
                background: var(--card);
                gap: 12px;
                flex-wrap: wrap;
            }
            .amc-foot-info {
                font-size: 13px;
                color: var(--mut);
            }
            .amc-foot-info b {
                color: var(--ink);
            }
            .amc-pagination {
                display: flex;
                align-items: center;
                gap: 5px;
            }
            .amc-page-btn {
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
            .amc-page-btn:hover:not(.disabled) {
                background: var(--tint);
                border-color: var(--brand);
                color: var(--brand);
            }
            .amc-page-btn.active {
                background: var(--btn) !important;
                color: #fff !important;
                border-color: transparent !important;
            }
            .amc-page-btn.disabled {
                opacity: 0.35;
                cursor: not-allowed;
            }

            .amc-mob-label {
                display: none;
            }

            /* Mobile (< 960px) */
            @media (max-width: 960px) {
                .amc-cols {
                    display: none;
                }
                .amc-toolbar {
                    padding: 12px 14px;
                    gap: 10px;
                }
                .amc-search {
                    width: 100%;
                    flex: 1 1 100%;
                }
                .amc-show-wrap {
                    margin-left: 0;
                    width: 100%;
                    justify-content: space-between;
                }
                .amc-head {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 10px;
                }
                .amc-head-left h1 {
                    font-size: 20px !important;
                    line-height: 1.25 !important;
                    margin: 0 0 2px 0 !important;
                    word-break: normal !important;
                    white-space: normal !important;
                }
                .amc-head-left p {
                    font-size: 12.5px !important;
                    line-height: 1.35 !important;
                    color: var(--mut) !important;
                    white-space: normal !important;
                }
                .amc-head-actions {
                    width: 100%;
                    justify-content: space-between;
                }
                .amc-sort-group {
                    flex: 1;
                }
                .amc-sort-btn {
                    flex: 1;
                    text-align: center;
                    padding: 6px 6px;
                    font-size: 12px;
                }
                .amc-btn-new {
                    padding: 8px 14px;
                    font-size: 12.5px;
                }
                .amc-list-container {
                    padding: 12px;
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                    background: var(--soft);
                }
                .amc-row {
                    border: 1px solid var(--line);
                    border-radius: 16px;
                    background: var(--card);
                    padding: 14px 16px;
                    min-height: 0;
                    gap: 10px;
                    display: grid;
                    grid-template-columns: 1fr auto;
                    grid-template-areas:
                        "who status"
                        "mob prod"
                        "date date"
                        "val val";
                    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02);
                    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                }
                .amc-row:hover,
                .amc-row:active {
                    background: var(--card);
                    border-color: rgba(2, 132, 199, 0.45);
                    box-shadow: 0 4px 18px rgba(2, 132, 199, 0.1);
                    transform: translateY(-1px);
                }
                .amc-who {
                    grid-area: who;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    padding: 0;
                    border: none;
                }
                .amc-avatar {
                    width: 38px;
                    height: 38px;
                    min-width: 38px;
                    font-size: 13px;
                }
                .amc-who-name {
                    font-size: 14.5px;
                    font-weight: 600;
                    color: var(--ink);
                }
                .amc-grid-status {
                    grid-area: status;
                    justify-self: end;
                    align-self: center;
                    border: none;
                    padding: 0;
                }
                .amc-grid-status .amc-mob-label {
                    display: none !important;
                }
                .amc-mob {
                    grid-area: mob;
                    padding: 0;
                    border: none;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12.5px;
                    color: var(--ink);
                }
                .amc-mob i {
                    color: var(--brand);
                    font-size: 13px;
                }
                .amc-mob a {
                    color: var(--ink);
                    text-decoration: none;
                    font-weight: 500;
                }
                .amc-prod {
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
                .amc-prod i {
                    color: var(--brand);
                    font-size: 13px;
                    flex-shrink: 0;
                }
                .amc-prod > span:not(.amc-mob-label) {
                    max-width: 100%;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                    font-weight: 500;
                }
                .amc-dates {
                    grid-area: date;
                    padding: 0;
                    border: none;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12px;
                    color: var(--mut);
                }
                .amc-dates i {
                    color: var(--mut);
                    font-size: 13px;
                }
                .amc-dates > span:not(.amc-mob-label) {
                    font-size: 12px;
                    white-space: nowrap;
                }
                .amc-val {
                    grid-area: val;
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
                .amc-val::after {
                    content: "›";
                    font-size: 18px;
                    font-weight: 400;
                    color: var(--mut);
                }
                .amc-mob-label {
                    display: none !important;
                }
            }
        </style>

        <?php
        $today = strtotime(date('Y-m-d'));
        $totalAmcs = !empty($amcs) ? count($amcs) : 0;
        $pastelColors = ['#6366f1', '#14b8a6', '#f43f5e', '#f59e0b', '#3b82f6', '#10b981', '#8b5cf6', '#ec4899'];
        ?>

        <div class="amc-wrap">

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="amc-alert success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="amc-alert error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="amc-head">
                <div class="amc-head-left">
                    <h1><span id="amcTotalCount"><?= $totalAmcs ?></span> contracts</h1>
                    <p>Manage and track all customer AMC contracts</p>
                </div>
                <div class="amc-head-actions">
                    <!-- Sort Pills -->
                    <div class="amc-sort-group" id="amcSortGroup">
                        <button type="button" class="amc-sort-btn active" data-sort="recent">Recent</button>
                        <button type="button" class="amc-sort-btn" data-sort="customer">Customer</button>
                    </div>

                    <!-- Create Contract Button -->
                    <a href="<?= site_url('admin/amc/add') ?>" class="amc-btn-new">
                        <i class="bi bi-plus-lg"></i> Create Contract
                    </a>
                </div>
            </div>

            <!-- Main Panel -->
            <div class="amc-panel">

                <!-- Toolbar: Search + Limit -->
                <div class="amc-toolbar">
                    <div class="amc-search">
                        <i class="bi bi-search"></i>
                        <input type="text" id="amcSearchInput" placeholder="Search customer, mobile, product..." autocomplete="off">
                        <button type="button" class="search-clear" id="amcSearchClear"><i class="bi bi-x-lg"></i></button>
                    </div>

                    <!-- Show Limit -->
                    <div class="amc-show-wrap">
                        <span>Show</span>
                        <select id="amcLimit" class="amc-select">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <!-- Column Headers (Desktop) -->
                <div class="amc-cols amc-grid">
                    <div>Customer</div>
                    <div>Mobile</div>
                    <div>Product</div>
                    <div>Validity Period</div>
                    <div>Value</div>
                    <div>Status</div>
                </div>

                <!-- List Container -->
                <div class="amc-list-container" id="amcListContainer">
                    <?php if (!empty($amcs)): ?>
                        <?php foreach ($amcs as $index => $a):
                            $start_ts = !empty($a->start_date) ? strtotime($a->start_date) : 0;
                            $end_ts = !empty($a->end_date) ? strtotime($a->end_date) : 0;
                            $isActive = ((int) $a->status === 1) && ($end_ts >= $today);
                            $trimmedName = trim($a->customer_name ?? '');
                            $initials = strtoupper(substr($trimmedName, 0, 2)) ?: 'AM';
                            $color = $pastelColors[$a->id % count($pastelColors)];
                            $cleanMobile = preg_replace('/[^0-9]/', '', (string)$a->customer_mobile);
                            $amount = (float) ($a->amc_amount ?? 0);
                            $amcViewUrl = site_url('admin/amc/view/' . (int) $a->id);
                        ?>
                            <div class="amc-row amc-grid amc-item"
                                 data-id="<?= $a->id ?>"
                                 data-href="<?= $amcViewUrl ?>"
                                 data-name="<?= htmlspecialchars(strtolower($trimmedName)) ?>"
                                 data-mobile="<?= htmlspecialchars($cleanMobile) ?>"
                                 data-product="<?= htmlspecialchars(strtolower((string)$a->product_name)) ?>"
                                 data-status="<?= $isActive ? 'active' : 'expired' ?>"
                                 onclick="window.location='<?= $amcViewUrl ?>'">

                                <!-- Customer Cell -->
                                <div class="amc-who">
                                    <div class="amc-avatar" style="background: <?= $color ?>;">
                                        <?= htmlspecialchars($initials) ?>
                                    </div>
                                    <div class="amc-who-text">
                                        <b class="amc-who-name"><?= htmlspecialchars($trimmedName ?: 'Unnamed Customer') ?></b>
                                    </div>
                                </div>

                                <!-- Mobile Cell -->
                                <div class="amc-mob">
                                    <span class="amc-mob-label">Mobile</span>
                                    <i class="bi bi-telephone"></i>
                                    <?php if (!empty($a->customer_mobile)): ?>
                                        <a href="tel:<?= htmlspecialchars($a->customer_mobile) ?>" title="Call Customer" onclick="event.stopPropagation()">
                                            <?= htmlspecialchars($a->customer_mobile) ?>
                                        </a>
                                    <?php else: ?>
                                        <span style="color: var(--mut);">—</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Product Cell -->
                                <div class="amc-prod">
                                    <span class="amc-mob-label">Product</span>
                                    <i class="bi bi-box-seam"></i>
                                    <span><?= htmlspecialchars($a->product_name ?? '—') ?></span>
                                </div>

                                <!-- Validity Period -->
                                <div class="amc-dates">
                                    <span class="amc-mob-label">Validity</span>
                                    <span><?= $start_ts > 0 ? date('d M Y', $start_ts) : '—' ?> &nbsp;→&nbsp; <b><?= $end_ts > 0 ? date('d M Y', $end_ts) : '—' ?></b></span>
                                </div>

                                <!-- Value Cell -->
                                <div class="amc-val">
                                    <span class="amc-mob-label">Amount</span>
                                    ₹<?= number_format($amount, 2) ?>
                                </div>

                                <!-- Status Badge -->
                                <div class="amc-grid-status">
                                    <span class="amc-mob-label">Status</span>
                                    <span class="amc-badge <?= $isActive ? 'active' : 'expired' ?>">
                                        <span class="amc-badge-dot"></span>
                                        <?= $isActive ? 'Active' : 'Expired' ?>
                                    </span>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Empty State -->
                <div class="amc-empty" id="amcEmptyState">
                    <div class="amc-empty-icon"><i class="bi bi-shield-x"></i></div>
                    <h4>No Contracts Found</h4>
                    <p>No contracts match your search criteria.</p>
                    <a href="<?= site_url('admin/amc/add') ?>" class="amc-btn-new" style="display: inline-flex;">
                        <i class="bi bi-plus-lg"></i> Create First Contract
                    </a>
                </div>

                <!-- Foot / Pagination -->
                <div class="amc-foot" id="amcFoot">
                    <div class="amc-foot-info" id="amcFootInfo">
                        Showing <b>1</b> to <b>10</b> of <b><?= $totalAmcs ?></b> contracts
                    </div>
                    <div class="amc-pagination" id="amcPagination"></div>
                </div>

            </div>

        </div>

        <!-- Client-Side Instant Search, Sort & Pagination -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('amcSearchInput');
                const searchClear = document.getElementById('amcSearchClear');
                const limitSelect = document.getElementById('amcLimit');
                const listContainer = document.getElementById('amcListContainer');
                const emptyState = document.getElementById('amcEmptyState');
                const footInfo = document.getElementById('amcFootInfo');
                const paginationDiv = document.getElementById('amcPagination');
                const totalCountSpan = document.getElementById('amcTotalCount');
                const sortBtns = document.querySelectorAll('.amc-sort-btn');

                let allItems = Array.from(document.querySelectorAll('.amc-item'));
                let currentSort = 'recent';
                let currentQuery = '';
                let currentPage = 1;

                function getLimit() {
                    return limitSelect ? parseInt(limitSelect.value, 10) || 10 : 10;
                }

                function applyFilterAndSort() {
                    let filtered = allItems.filter(item => {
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

                    if (currentSort === 'customer') {
                        filtered.sort((a, b) => (a.dataset.name || '').localeCompare(b.dataset.name || ''));
                    } else { // 'recent'
                        filtered.sort((a, b) => (parseInt(b.dataset.id, 10) || 0) - (parseInt(a.dataset.id, 10) || 0));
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
                        footInfo.innerHTML = `Showing <b>${showStart}</b> to <b>${showEnd}</b> of <b>${total}</b> contracts`;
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
                        btn.className = 'amc-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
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
                                ell.className = 'amc-page-btn disabled';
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
                        currentSort = this.dataset.sort || 'recent';
                        currentPage = 1;
                        applyFilterAndSort();
                    });
                });

                applyFilterAndSort();
            });
        </script>
    </div>
</div>
