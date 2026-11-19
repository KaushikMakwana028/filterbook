<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="page-wrapper">
    <div class="page-content">
        <style>
            /* ══════════════════════════════════════════════════════════════
               EMI Schedule List - Selvar Reference Design (Unified FilterBook Theme)
               Clean, Action-column free, Clickable Rows, Unified Typography & Badges
               ══════════════════════════════════════════════════════════════ */
            .em-wrap {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: var(--font, 'Poppins', sans-serif);
                color: var(--ink, #0f172a);
            }

            /* Header */
            .em-head {
                display: flex;
                flex-wrap: wrap;
                gap: 16px;
                align-items: flex-end;
                justify-content: space-between;
                margin-bottom: 22px;
            }
            .em-head-left h1 {
                font-size: clamp(24px, 4vw, 30px);
                font-weight: 700;
                letter-spacing: -0.5px;
                color: var(--ink, #0f172a);
                margin: 0 0 4px 0;
            }
            .em-head-left p {
                color: var(--mut, #64748b);
                font-size: 13.5px;
                margin: 0;
            }
            .em-head-actions {
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }

            /* Add Button */
            .em-btn-new {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: var(--btn, #0284c7);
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
            .em-btn-new:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 20px rgba(10, 155, 245, 0.38);
                color: #fff !important;
            }

            /* Alerts */
            .em-alert {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 18px;
                border-radius: 12px;
                margin-bottom: 18px;
                font-size: 13px;
                font-weight: 500;
            }
            .em-alert.success {
                background: rgba(16, 185, 129, 0.12);
                border: 1px solid rgba(16, 185, 129, 0.25);
                color: #10b981;
            }
            .em-alert.error {
                background: rgba(239, 68, 68, 0.12);
                border: 1px solid rgba(239, 68, 68, 0.25);
                color: #ef4444;
            }
            .em-alert .close-alert {
                margin-left: auto;
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                font-size: 16px;
            }

            /* Main Card Panel */
            .em-panel {
                background: var(--card, #ffffff);
                border: 1px solid var(--line, #e2e8f0);
                border-radius: 20px;
                box-shadow: var(--sh, 0 1px 3px rgba(0, 0, 0, 0.05));
                overflow: hidden;
            }

            /* Toolbar (Search + Month filter + Show limit) */
            .em-toolbar {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
                align-items: center;
                padding: 14px 20px;
                border-bottom: 1px solid var(--line, #e2e8f0);
            }
            .em-search {
                flex: 1 1 280px;
                display: flex;
                align-items: center;
                gap: 10px;
                border: 1px solid var(--line, #e2e8f0);
                border-radius: 12px;
                padding: 0 14px;
                height: 42px;
                background: var(--soft, #f8fafc);
                transition: border-color 0.2s, background 0.2s;
            }
            .em-search:focus-within {
                border-color: var(--brand, #0284c7);
                background: var(--card, #ffffff);
                box-shadow: 0 0 0 3px var(--tint, #e0f2fe);
            }
            .em-search i {
                color: var(--mut, #64748b);
                font-size: 14px;
            }
            .em-search input {
                border: 0;
                outline: 0;
                background: transparent;
                width: 100%;
                font-size: 13.5px;
                font-family: inherit;
                color: var(--ink, #0f172a);
            }
            .search-clear {
                background: transparent;
                border: 0;
                color: var(--mut, #64748b);
                cursor: pointer;
                padding: 0;
                display: none;
                font-size: 12px;
            }
            .search-clear.show {
                display: block;
            }

            .em-month-wrap {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--mut, #64748b);
            }
            .em-select {
                height: 42px;
                border: 1px solid var(--line, #e2e8f0);
                border-radius: 10px;
                padding: 0 12px;
                font-size: 13px;
                font-family: inherit;
                background: var(--card, #ffffff);
                color: var(--ink, #0f172a);
                outline: none;
                cursor: pointer;
            }
            .em-select:focus {
                border-color: var(--brand, #0284c7);
            }

            .em-show-wrap {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--mut, #64748b);
                margin-left: auto;
            }

            /* Column Headers (Desktop) */
            .em-cols {
                display: grid;
                gap: 16px;
                align-items: center;
                padding: 0 20px;
                height: 42px;
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 0.08em;
                color: var(--mut, #64748b);
                text-transform: uppercase;
                background: var(--soft, #f8fafc);
                border-bottom: 1px solid var(--line, #e2e8f0);
            }
            .em-grid {
                grid-template-columns: 2fr 1.3fr 1.5fr 110px 1.2fr 1.3fr 1.1fr;
            }

            /* Table Rows (Clickable) */
            .em-row {
                display: grid;
                gap: 16px;
                align-items: center;
                padding: 10px 20px;
                min-height: 56px;
                border-bottom: 1px solid var(--line, #e2e8f0);
                transition: all 0.15s ease;
                cursor: pointer;
            }
            .em-row:hover {
                background: var(--soft, #f8fafc);
                transform: translateY(-1px);
            }
            .em-row:last-child {
                border-bottom: 0;
            }

            /* Customer Cell */
            .em-who {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }
            .em-avatar {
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
            .em-who-text {
                min-width: 0;
            }
            .em-who-name {
                display: block;
                font-weight: 600;
                font-size: 14px;
                color: var(--ink, #0f172a);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* Mobile Cell */
            .em-mob {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 13px;
                font-weight: 500;
                color: var(--ink, #0f172a);
            }
            .em-mob i {
                color: var(--brand, #0284c7);
                font-size: 13px;
            }
            .em-mob a {
                color: var(--ink, #0f172a);
                text-decoration: none;
            }
            .em-mob a:hover {
                color: var(--brand, #0284c7);
                text-decoration: underline;
            }

            /* Product Cell */
            .em-prod {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 13px;
                font-weight: 500;
                color: var(--ink, #0f172a);
                min-width: 0;
            }
            .em-prod i {
                color: var(--mut, #64748b);
                font-size: 13.5px;
                flex-shrink: 0;
            }
            .em-prod span {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            /* EMI Number Badge */
            .em-num-pill {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                background: var(--soft, #f8fafc);
                border: 1px solid var(--line, #e2e8f0);
                color: var(--ink, #0f172a);
                font-size: 12px;
                font-weight: 600;
                padding: 3px 8px;
                border-radius: 8px;
                width: fit-content;
            }

            /* Amount */
            .em-amt {
                font-size: 13.5px;
                font-weight: 700;
                color: var(--ink, #0f172a);
                letter-spacing: -0.2px;
            }

            /* Due Date */
            .em-date {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                color: var(--ink, #0f172a);
                white-space: nowrap;
            }
            .em-date i {
                color: var(--mut, #64748b);
                font-size: 13px;
            }

            /* Status Pill */
            .em-badge {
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
            .em-badge.paid {
                background: rgba(16, 185, 129, 0.12);
                color: #10b981;
            }
            .em-badge.pending {
                background: rgba(245, 158, 11, 0.12);
                color: #f59e0b;
            }
            .em-badge-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
            }

            /* Empty state */
            .em-empty {
                padding: 60px 20px;
                text-align: center;
                display: none;
            }
            .em-empty-icon {
                width: 72px;
                height: 72px;
                border-radius: 50%;
                background: var(--tint, #e0f2fe);
                color: var(--brand, #0284c7);
                display: grid;
                place-content: center;
                font-size: 30px;
                margin: 0 auto 16px;
            }
            .em-empty h4 {
                font-size: 18px;
                font-weight: 700;
                color: var(--ink, #0f172a);
                margin: 0 0 6px 0;
            }
            .em-empty p {
                font-size: 13px;
                color: var(--mut, #64748b);
                margin: 0 0 16px 0;
            }

            /* Footer / Pagination */
            .em-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 14px 20px;
                border-top: 1px solid var(--line, #e2e8f0);
                font-size: 13px;
                color: var(--mut, #64748b);
                flex-wrap: wrap;
                gap: 12px;
            }
            .em-pagination {
                display: flex;
                gap: 6px;
                align-items: center;
            }
            .em-page-btn {
                min-width: 32px;
                height: 32px;
                padding: 0 8px;
                border-radius: 8px;
                border: 1px solid var(--line, #e2e8f0);
                background: var(--card, #ffffff);
                color: var(--ink, #0f172a);
                font-size: 12.5px;
                font-weight: 500;
                cursor: pointer;
                display: grid;
                place-items: center;
                transition: all 0.15s ease;
            }
            .em-page-btn:hover:not(.disabled) {
                border-color: var(--brand, #0284c7);
                color: var(--brand, #0284c7);
            }
            .em-page-btn.active {
                background: var(--brand, #0284c7);
                color: #fff;
                border-color: var(--brand, #0284c7);
            }
            .em-page-btn.disabled {
                opacity: 0.4;
                cursor: not-allowed;
            }

            /* Hide mobile labels on Desktop view */
            .em-mob-label {
                display: none !important;
            }

            /* Responsive / Mobile Cards (< 992px) */
            @media (max-width: 991.98px) {
                .em-cols {
                    display: none;
                }
                .em-toolbar {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 12px;
                    padding: 14px;
                }
                .em-search {
                    width: 100%;
                    flex: 1 1 100%;
                }
                .em-month-wrap, .em-show-wrap {
                    margin-left: 0;
                    width: 100%;
                    justify-content: space-between;
                }
                .em-head {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 12px;
                }
                .em-head-actions {
                    width: 100%;
                    justify-content: space-between;
                }
                .em-list-container {
                    padding: 12px;
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                    background: var(--soft, #f8fafc);
                }
                .em-row {
                    border: 1px solid var(--line, #e2e8f0);
                    border-radius: 16px;
                    background: var(--card, #ffffff);
                    padding: 14px 16px;
                    min-height: 0;
                    gap: 8px;
                    display: grid;
                    grid-template-columns: 1fr auto;
                    grid-template-areas:
                        "who status"
                        "mob prod"
                        "date svc"
                        "amt amt";
                    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02);
                    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                }
                .em-row:hover,
                .em-row:active {
                    background: var(--card, #ffffff);
                    border-color: rgba(2, 132, 199, 0.45);
                    box-shadow: 0 4px 18px rgba(2, 132, 199, 0.1);
                    transform: translateY(-1px);
                }
                .em-who {
                    grid-area: who;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    border: none;
                    padding: 0;
                }
                .em-avatar {
                    width: 38px;
                    height: 38px;
                    min-width: 38px;
                    font-size: 13px;
                }
                .em-who-name {
                    font-size: 14.5px;
                    font-weight: 600;
                    color: var(--ink, #0f172a);
                }
                .em-grid-status {
                    grid-area: status;
                    justify-self: end;
                    align-self: center;
                    border: none;
                    padding: 0;
                }
                .em-mob {
                    grid-area: mob;
                    padding: 0;
                    border: none;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12.5px;
                    color: var(--ink, #0f172a);
                }
                .em-prod {
                    grid-area: prod;
                    padding: 0;
                    border: none;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12.5px;
                    color: var(--ink, #0f172a);
                    min-width: 0;
                }
                .em-date {
                    grid-area: date;
                    border: none;
                    padding-top: 8px;
                    margin-top: 2px;
                    border-top: 1px solid var(--line, #e2e8f0);
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12px;
                    color: var(--mut, #64748b);
                }
                .em-grid-svc {
                    grid-area: svc;
                    justify-self: end;
                    align-self: center;
                    border: none;
                    padding-top: 8px;
                    margin-top: 2px;
                    border-top: 1px solid var(--line, #e2e8f0);
                }
                .em-amt {
                    grid-area: amt;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    padding-top: 8px;
                    margin-top: 2px;
                    border-top: 1px dashed var(--line, #e2e8f0);
                    font-size: 14px;
                }
                .em-amt .em-mob-label {
                    display: inline-block !important;
                    font-size: 12px;
                    font-weight: 500;
                    color: var(--mut, #64748b);
                }
                .em-mob-label {
                    display: none !important;
                }
            }
        </style>

        <?php
        $totalRows    = !empty($emis) ? count($emis) : 0;
        $currentMonth = (int) date('n');
        $currentMonthEmiCount = 0;
        if (!empty($emis)) {
            foreach ($emis as $e) {
                $dueDate = !empty($e->emi_date) ? $e->emi_date : (!empty($e->due_date) ? $e->due_date : '');
                $m = !empty($dueDate) ? (int) date('n', strtotime($dueDate)) : 0;
                if ($m === $currentMonth) {
                    $currentMonthEmiCount++;
                }
            }
        }
        $monthOptions = [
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

        <div class="em-wrap">

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="em-alert success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="em-alert error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="em-head">
                <div class="em-head-left">
                    <h1><span id="emTotalCount"><?= $currentMonthEmiCount ?></span> installments</h1>
                    <p>Track customer installment schedules, due dates and collections</p>
                </div>
                <div class="em-head-actions">
                    <a href="<?= site_url('admin/orders/new_order') ?>" class="em-btn-new">
                        <i class="bi bi-plus-lg"></i> New Order
                    </a>
                </div>
            </div>

            <!-- Main Panel -->
            <div class="em-panel">

                <!-- Toolbar: Search + Month Filter (Auto-selected to current month) + Limit -->
                <div class="em-toolbar">
                    <div class="em-search">
                        <i class="bi bi-search"></i>
                        <input type="text" id="emSearchInput" placeholder="Search customer, mobile, product..." autocomplete="off">
                        <button type="button" class="search-clear" id="emSearchClear"><i class="bi bi-x-lg"></i></button>
                    </div>

                    <!-- Month Filter: Auto selects current month -->
                    <div class="em-month-wrap">
                        <span>Month</span>
                        <select id="emMonthFilter" class="em-select">
                            <?php foreach ($monthOptions as $mNum => $mLabel): ?>
                                <option value="<?= $mNum ?>" <?= $mNum === $currentMonth ? 'selected' : '' ?>>
                                    <?= $mLabel ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Show Limit -->
                    <div class="em-show-wrap">
                        <span>Show</span>
                        <select id="emLimit" class="em-select">
                            <option value="10">10</option>
                            <option value="15" selected>15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <!-- Column Headers (Desktop) - No Action column -->
                <div class="em-cols em-grid">
                    <div>Customer</div>
                    <div>Mobile</div>
                    <div>Product</div>
                    <div>EMI #</div>
                    <div>Amount</div>
                    <div>Due Date</div>
                    <div>Status</div>
                </div>

                <!-- List Container (Rows clickable) -->
                <div class="em-list-container" id="emListContainer">
                    <?php if (!empty($emis)): ?>
                        <?php foreach ($emis as $index => $e):
                            $amt = isset($e->emi_amount) && $e->emi_amount !== null && $e->emi_amount !== ''
                                ? (float) $e->emi_amount
                                : ((isset($e->amount) && $e->amount !== null && $e->amount !== '') ? (float) $e->amount : 0);
                            $isPaid = ((string) ($e->status ?? 0) === '1' || strtolower((string) ($e->status ?? '')) === 'paid');
                            $statusKey = $isPaid ? 'paid' : 'pending';
                            $statusLabel = $isPaid ? 'Paid' : 'Pending';
                            $dueDate = !empty($e->emi_date) ? $e->emi_date : (!empty($e->due_date) ? $e->due_date : '');
                            $dueDateTs = !empty($dueDate) ? strtotime($dueDate) : 0;
                            $monthVal = $dueDateTs > 0 ? (int) date('n', $dueDateTs) : 0;
                            $custName = !empty($e->customer_name) ? trim($e->customer_name) : ('Customer #' . ($e->customer_id ?? ''));
                            $initials = strtoupper(substr($custName, 0, 2)) ?: 'CU';
                            $color = $pastelColors[($e->customer_id ?? $e->id) % count($pastelColors)];
                            $cleanMobile = preg_replace('/[^0-9]/', '', (string)($e->customer_mobile ?? ''));
                            if (strlen($cleanMobile) > 10) $cleanMobile = substr($cleanMobile, -10);
                            $emiNumber = isset($e->emi_number) ? (int) $e->emi_number : 1;
                            $orderCode = !empty($e->order_id) ? ('ORD-' . str_pad((string) $e->order_id, 5, '0', STR_PAD_LEFT)) : '';
                            $emiViewUrl = site_url('admin/emi/view/' . (int) $e->id);
                            $isCurrentMonth = ($monthVal === $currentMonth);
                        ?>
                            <div class="em-row em-grid em-item"
                                 data-id="<?= $e->id ?>"
                                 data-href="<?= $emiViewUrl ?>"
                                 data-name="<?= htmlspecialchars(strtolower($custName)) ?>"
                                 data-mobile="<?= htmlspecialchars($cleanMobile) ?>"
                                 data-product="<?= htmlspecialchars(strtolower((string)($e->product_name ?? ''))) ?>"
                                 data-date="<?= $dueDateTs ?>"
                                 data-month="<?= $monthVal ?>"
                                 data-status="<?= $statusKey ?>"
                                 style="<?= $isCurrentMonth ? '' : 'display: none;' ?>"
                                 onclick="window.location='<?= $emiViewUrl ?>'">

                                <!-- Customer Cell -->
                                <div class="em-who">
                                    <div class="em-avatar" style="background: <?= $color ?>;">
                                        <?= htmlspecialchars($initials) ?>
                                    </div>
                                    <div class="em-who-text">
                                        <b class="em-who-name"><?= htmlspecialchars($custName) ?></b>
                                    </div>
                                </div>

                                <!-- Mobile Cell -->
                                <div class="em-mob">
                                    <span class="em-mob-label">Mobile</span>
                                    <i class="bi bi-telephone"></i>
                                    <?php if (!empty($cleanMobile)): ?>
                                        <a href="tel:<?= htmlspecialchars($cleanMobile) ?>" title="Call Customer" onclick="event.stopPropagation()">
                                            <?= htmlspecialchars($cleanMobile) ?>
                                        </a>
                                    <?php else: ?>
                                        <span style="color: var(--mut);">—</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Product Cell -->
                                <div class="em-prod">
                                    <span class="em-mob-label">Product</span>
                                    <i class="bi bi-box-seam"></i>
                                    <span><?= htmlspecialchars($e->product_name ?? '—') ?></span>
                                </div>

                                <!-- EMI Number -->
                                <div class="em-grid-svc">
                                    <span class="em-mob-label">EMI</span>
                                    <span class="em-num-pill">
                                        <i class="bi bi-hash"></i> EMI <?= $emiNumber ?>
                                    </span>
                                </div>

                                <!-- Amount -->
                                <div class="em-amt">
                                    <span class="em-mob-label">Amount:</span>
                                    <span class="em-amt-val">₹<?= (floor($amt) == $amt ? number_format($amt, 0) : number_format($amt, 2)) ?></span>
                                </div>

                                <!-- Due Date -->
                                <div class="em-date">
                                    <span class="em-mob-label">Due Date</span>
                                    <i class="bi bi-calendar3"></i>
                                    <span><?= $dueDateTs > 0 ? date('d M Y', $dueDateTs) : '—' ?></span>
                                </div>

                                <!-- Status Badge -->
                                <div class="em-grid-status">
                                    <span class="em-mob-label">Status</span>
                                    <span class="em-badge <?= $statusKey ?>">
                                        <span class="em-badge-dot"></span>
                                        <?= $statusLabel ?>
                                    </span>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Empty State -->
                <div class="em-empty" id="emEmptyState" style="<?= $currentMonthEmiCount === 0 ? 'display: block;' : 'display: none;' ?>">
                    <div class="em-empty-icon"><i class="bi bi-credit-card"></i></div>
                    <h4>No EMI Installments Found</h4>
                    <p>No installments match your search or selected month.</p>
                    <a href="<?= site_url('admin/orders/new_order') ?>" class="em-btn-new" style="display: inline-flex;">
                        <i class="bi bi-plus-lg"></i> New Order
                    </a>
                </div>

                <!-- Foot / Pagination -->
                <div class="em-foot" id="emFoot">
                    <div class="em-foot-info" id="emFootInfo">
                        Showing <b><?= $currentMonthEmiCount > 0 ? 1 : 0 ?></b> to <b><?= min(15, $currentMonthEmiCount) ?></b> of <b><?= $currentMonthEmiCount ?></b> installments
                    </div>
                    <div class="em-pagination" id="emPagination"></div>
                </div>

            </div>

        </div>

        <!-- Client-Side Instant Search, Month Filter (Defaults to Current Month), and Pagination -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('emSearchInput');
                const searchClear = document.getElementById('emSearchClear');
                const monthSelect = document.getElementById('emMonthFilter');
                const limitSelect = document.getElementById('emLimit');
                const listContainer = document.getElementById('emListContainer');
                const emptyState = document.getElementById('emEmptyState');
                const footInfo = document.getElementById('emFootInfo');
                const paginationDiv = document.getElementById('emPagination');
                const totalCountSpan = document.getElementById('emTotalCount');

                let allItems = Array.from(document.querySelectorAll('.em-item'));
                let currentQuery = '';
                // Auto-select current month by default
                let currentMonth = monthSelect ? parseInt(monthSelect.value, 10) : <?= $currentMonth ?>;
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

                    // Sort by Due Date ascending
                    filtered.sort((a, b) => (parseInt(a.dataset.date, 10) || 0) - (parseInt(b.dataset.date, 10) || 0));

                    const total = filtered.length;
                    const limit = getLimit();
                    const totalPages = Math.max(1, Math.ceil(total / limit));

                    if (currentPage > totalPages) currentPage = totalPages;
                    if (currentPage < 1) currentPage = 1;

                    const start = (currentPage - 1) * limit;
                    const end = start + limit;

                    allItems.forEach(item => item.style.display = 'none');

                    filtered.slice(start, end).forEach(item => {
                        // Desktop uses grid, mobile will inherit from CSS media queries
                        item.style.display = (window.innerWidth <= 991) ? 'grid' : 'grid';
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
                        footInfo.innerHTML = `Showing <b>${showStart}</b> to <b>${showEnd}</b> of <b>${total}</b> installments`;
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
                        btn.className = 'em-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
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
                                ell.className = 'em-page-btn disabled';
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

                // Initial run on page load
                applyFilterAndSort();
            });
        </script>
    </div>
</div>
