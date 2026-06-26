<div class="page-wrapper">
    <div class="page-content">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

            /* ──────────────────────────────────────
               TOKENS
               ────────────────────────────────────── */
            .cl-page {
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

            [data-theme="dark"] .cl-page {
                --text: var(--text-primary);
                --text-secondary: #94a3b8;
                --text-muted: #64748b;
                --border: var(--border-color);
                --border-light: rgba(255, 255, 255, 0.06);
                --bg: var(--bg-tertiary);
                --white: var(--bg-secondary);
            }

            /* Scoped reset — contained entirely to this page, no global bleed */
            .cl-page,
            .cl-page *,
            .cl-page *::before,
            .cl-page *::after {
                box-sizing: border-box;
            }

            .cl-page {
                font-family: 'Inter', -apple-system, sans-serif;
                color: var(--text);
                line-height: 1.5;
            }

            .cl-page-content {
                background: var(--bg);
                border-radius: 16px;
                padding: 1.25rem 1.25rem 1.5rem;
            }

            /* ──────────────────────────────────────
               PAGE HEADER
               ────────────────────────────────────── */
            .cl-page-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1.25rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .cl-page-header-left h1 {
                font-size: 1.625rem;
                font-weight: 700;
                color: var(--text);
                letter-spacing: -0.02em;
                margin: 0;
            }

            .cl-page-header-left p {
                color: var(--text-secondary);
                font-size: 0.875rem;
                margin: 0.25rem 0 0;
            }

            .cl-page-header-right {
                display: flex;
                gap: 0.75rem;
            }

            /* ──────────────────────────────────────
               BUTTONS
               ────────────────────────────────────── */
            .cl-btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.625rem 1.25rem;
                border-radius: var(--radius);
                font-size: 0.875rem;
                font-weight: 500;
                font-family: inherit;
                cursor: pointer;
                transition: var(--transition);
                border: none;
                white-space: nowrap;
                text-decoration: none;
            }

            .cl-btn-primary {
                background: var(--primary);
                color: var(--white);
                box-shadow: 0 1px 2px rgba(99, 102, 241, 0.3);
            }

            .cl-btn-primary:hover {
                background: var(--primary-hover);
                color: var(--white);
                text-decoration: none;
            }

            .cl-btn-secondary {
                background: var(--white);
                color: var(--text);
                border: 1px solid var(--border);
            }

            .cl-btn-secondary:hover {
                background: var(--bg);
                border-color: #D1D5DB;
                text-decoration: none;
                color: var(--text);
            }

            .cl-btn-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.8125rem;
            }

            .cl-records-pill {
                border-radius: 999px;
                cursor: default;
                font-weight: 600;
                color: var(--text-secondary);
            }

            .cl-records-pill i {
                color: var(--primary);
            }

            /* ──────────────────────────────────────
               TOOLBAR
               ────────────────────────────────────── */
            .cl-toolbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1rem;
                flex-wrap: wrap;
            }

            .cl-toolbar-left {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                flex: 1;
            }

            .cl-toolbar-right {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .cl-search-box {
                position: relative;
                max-width: 320px;
                flex: 1;
            }

            .cl-search-box input {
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

            .cl-search-box input:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
            }

            .cl-search-box input::placeholder {
                color: var(--text-muted);
            }

            .cl-search-box i {
                position: absolute;
                left: 0.875rem;
                top: 50%;
                transform: translateY(-50%);
                color: var(--text-muted);
                font-size: 0.8125rem;
            }

            .cl-per-page {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 0.8125rem;
                color: var(--text-secondary);
                font-weight: 500;
            }

            .cl-per-page select {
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

            [data-theme="dark"] .cl-per-page select {
                background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 12px center !important;
            }

            .cl-per-page select:focus {
                border-color: var(--primary) !important;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12) !important;
            }

            /* ──────────────────────────────────────
               TABLE CARD
               ────────────────────────────────────── */
            .cl-table-card {
                background: var(--white);
                border: 1px solid var(--border);
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow);
                overflow: hidden;
            }

            .cl-table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .cl-table {
                width: 100%;
                border-collapse: collapse;
            }

            .cl-table thead {
                background: var(--bg);
                border-bottom: 1px solid var(--border);
            }

            .cl-table thead th {
                padding: 0.75rem 1.25rem;
                text-align: left;
                font-size: 0.72rem;
                font-weight: 600;
                color: var(--text-secondary);
                text-transform: uppercase;
                letter-spacing: 0.06em;
                white-space: nowrap;
                cursor: pointer;
                user-select: none;
                transition: var(--transition);
            }

            .cl-table thead th:hover {
                color: var(--text);
            }

            .cl-table thead th .sort-icon {
                margin-left: 0.25rem;
                font-size: 0.6rem;
                opacity: 0.4;
            }

            .cl-table thead th:hover .sort-icon {
                opacity: 1;
            }

            .cl-table thead th.sorted {
                color: var(--primary);
            }

            .cl-table thead th.sorted .sort-icon {
                opacity: 1;
                color: var(--primary);
            }

            .cl-table tbody tr {
                border-bottom: 1px solid var(--border-light);
                transition: var(--transition);
            }

            .cl-table tbody tr:last-child {
                border-bottom: none;
            }

            .cl-table tbody tr:hover {
                background: var(--bg);
            }

            .cl-table tbody td {
                padding: 1rem 1.25rem;
                font-size: 0.875rem;
                vertical-align: middle;
            }

            /* ── Customer cell ── */
            .cl-customer-cell {
                display: flex;
                align-items: center;
                gap: 0.875rem;
            }

            .cl-avatar {
                width: 2.625rem;
                height: 2.625rem;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.8125rem;
                font-weight: 700;
                flex-shrink: 0;
                color: var(--white);
                text-transform: uppercase;
                letter-spacing: 0.03em;
            }

            .cl-avatar.purple {
                background: linear-gradient(135deg, #818cf8, #6366f1);
            }

            .cl-avatar.teal {
                background: linear-gradient(135deg, #2dd4bf, #0d9488);
            }

            .cl-avatar.rose {
                background: linear-gradient(135deg, #fb7185, #e11d48);
            }

            .cl-avatar.amber {
                background: linear-gradient(135deg, #fbbf24, #d97706);
            }

            .cl-avatar.blue {
                background: linear-gradient(135deg, #60a5fa, #2563eb);
            }

            .cl-avatar.emerald {
                background: linear-gradient(135deg, #34d399, #059669);
            }

            .cl-avatar.violet {
                background: linear-gradient(135deg, #a78bfa, #7c3aed);
            }

            .cl-avatar.cyan {
                background: linear-gradient(135deg, #22d3ee, #0891b2);
            }

            .cl-customer-info {
                min-width: 0;
            }

            .cl-customer-name {
                font-weight: 600;
                color: var(--text);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 220px;
                display: block;
                font-size: 0.9375rem;
            }

            .cl-customer-id {
                font-size: 0.75rem;
                color: var(--text-muted);
                margin-top: 0.125rem;
            }

            /* ── Mobile number cell ── */
            .cl-mobile {
                display: flex;
                align-items: center;
                gap: 0.4rem;
                color: var(--text-secondary);
                font-weight: 500;
            }

            .cl-mobile i {
                color: var(--text-muted);
                font-size: 0.8rem;
            }

            /* ── Address cell ── */
            .cl-address-text {
                color: var(--text-secondary);
                max-width: 260px;
                overflow: hidden;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                line-height: 1.5;
                font-size: 0.8125rem;
            }

            /* ── Orders badge ── */
            .cl-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
                padding: 0.3rem 0.7rem;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 600;
                white-space: nowrap;
            }

            .cl-badge-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
            }

            .cl-badge-info {
                background: var(--primary-light);
                color: var(--primary);
            }

            .cl-badge-info .cl-badge-dot {
                background: var(--primary);
            }

            .cl-badge-success {
                background: var(--success-bg);
                color: var(--success);
            }

            .cl-badge-success .cl-badge-dot {
                background: var(--success);
            }

            .cl-badge-warning {
                background: var(--warning-bg);
                color: var(--warning);
            }

            .cl-badge-warning .cl-badge-dot {
                background: var(--warning);
            }

            [data-theme="dark"] .cl-badge-info {
                background: rgba(99, 102, 241, 0.16);
                color: #a5b4fc;
            }

            [data-theme="dark"] .cl-badge-success {
                background: rgba(5, 150, 105, 0.16);
                color: #34d399;
            }

            [data-theme="dark"] .cl-badge-warning {
                background: rgba(217, 119, 6, 0.18);
                color: #fbbf24;
            }

            /* ── Actions ── */
            .cl-actions-cell {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .cl-action-btn {
                width: 2rem;
                height: 2rem;
                border: none;
                background: none;
                border-radius: var(--radius);
                color: var(--text-muted);
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: var(--transition);
                font-size: 0.85rem;
                text-decoration: none;
            }

            .cl-action-btn:hover {
                background: var(--bg);
                color: var(--text);
            }

            .cl-action-btn.view:hover {
                background: var(--info-bg);
                color: var(--info);
            }

            .cl-action-btn.edit:hover {
                background: var(--primary-light);
                color: var(--primary);
            }

            .cl-action-btn.delete:hover {
                background: var(--danger-bg);
                color: var(--danger);
            }

            [data-theme="dark"] .cl-action-btn.view:hover {
                background: rgba(37, 99, 235, 0.16);
            }

            [data-theme="dark"] .cl-action-btn.edit:hover {
                background: rgba(99, 102, 241, 0.16);
            }

            [data-theme="dark"] .cl-action-btn.delete:hover {
                background: rgba(220, 38, 38, 0.16);
            }

            /* ──────────────────────────────────────
               FOOTER / PAGINATION
               ────────────────────────────────────── */
            .cl-table-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.875rem 1.25rem;
                border-top: 1px solid var(--border);
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .cl-table-info {
                font-size: 0.8125rem;
                color: var(--text-secondary);
            }

            .cl-table-info strong {
                color: var(--text);
                font-weight: 600;
            }

            .cl-pagination {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .cl-page-btn {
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

            .cl-page-btn:hover:not(.active):not(.disabled) {
                background: var(--bg);
                border-color: #D1D5DB;
                color: var(--text);
            }

            .cl-page-btn.active {
                background: var(--primary);
                border-color: var(--primary);
                color: var(--white);
            }

            .cl-page-btn.disabled {
                opacity: 0.4;
                cursor: not-allowed;
                pointer-events: none;
            }

            /* ──────────────────────────────────────
               EMPTY / NO RESULTS
               ────────────────────────────────────── */
            .cl-empty-state {
                text-align: center;
                padding: 4rem 2rem;
            }

            .cl-empty-icon {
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

            .cl-empty-title {
                font-size: 1rem;
                font-weight: 600;
                color: var(--text);
                margin-bottom: 0.25rem;
            }

            .cl-empty-text {
                color: var(--text-secondary);
                font-size: 0.875rem;
                margin-bottom: 1.25rem;
            }

            .cl-no-results {
                display: none;
                text-align: center;
                padding: 3rem 2rem;
                color: var(--text-muted);
                font-size: 0.875rem;
                font-weight: 500;
            }

            .cl-no-results i {
                font-size: 1.75rem;
                display: block;
                margin-bottom: 0.5rem;
                color: var(--border);
            }

            /* ══════════════════════════════════════════
               MOBILE — TABLE BECOMES CARDS
               ══════════════════════════════════════════ */
            @media (max-width: 768px) {

                .cl-page-content {
                    padding: 0.875rem 0.75rem 1.25rem;
                }

                .cl-page-header {
                    flex-direction: column;
                    gap: 0.75rem;
                    margin-bottom: 1rem;
                }

                .cl-page-header-left h1 {
                    font-size: 1.3rem;
                }

                .cl-page-header-right {
                    width: 100%;
                }

                .cl-page-header-right .cl-btn {
                    width: 100%;
                    justify-content: center;
                }

                .cl-toolbar {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 0.625rem;
                    margin-bottom: 0.875rem;
                }

                .cl-toolbar-left {
                    flex-direction: column;
                    align-items: stretch;
                }

                .cl-search-box {
                    max-width: 100%;
                }

                .cl-per-page {
                    justify-content: space-between;
                }

                .cl-toolbar-right {
                    justify-content: flex-end;
                }

                .cl-table-card {
                    background: transparent;
                    border: none;
                    box-shadow: none;
                    border-radius: 0;
                }

                .cl-table-wrapper {
                    overflow: visible;
                }

                .cl-table thead {
                    display: none;
                }

                .cl-table,
                .cl-table tbody {
                    display: block;
                    width: 100%;
                }

                /* Each data row becomes a card */
                .cl-table tbody tr.cl-data-row {
                    display: block;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                    padding: 0.875rem 1rem;
                    margin-bottom: 0.625rem;
                    position: relative;
                }

                .cl-table tbody tr.cl-data-row td {
                    display: none;
                    padding: 0;
                    border: none;
                    font-size: 0.875rem;
                }

                /* Columns: 1 Customer · 2 Mobile · 3 Address · 4 Orders · 5 Actions */

                .cl-table tbody tr.cl-data-row td:nth-child(1) {
                    display: block;
                    padding-bottom: 0.75rem;
                    border-bottom: 1px solid var(--border-light);
                    margin-bottom: 0.625rem;
                }

                .cl-table tbody tr.cl-data-row td:nth-child(1) .cl-customer-name {
                    max-width: 100%;
                }

                .cl-table tbody tr.cl-data-row td:nth-child(2),
                .cl-table tbody tr.cl-data-row td:nth-child(3),
                .cl-table tbody tr.cl-data-row td:nth-child(4) {
                    display: flex;
                    align-items: flex-start;
                    gap: 0.5rem;
                    padding: 0.2rem 0;
                }

                .cl-table tbody tr.cl-data-row td:nth-child(2)::before,
                .cl-table tbody tr.cl-data-row td:nth-child(3)::before,
                .cl-table tbody tr.cl-data-row td:nth-child(4)::before {
                    font-size: 0.7rem;
                    font-weight: 600;
                    color: var(--text-muted);
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                    white-space: nowrap;
                    min-width: 60px;
                    margin-top: 2px;
                }

                .cl-table tbody tr.cl-data-row td:nth-child(2)::before {
                    content: "Mobile:";
                }

                .cl-table tbody tr.cl-data-row td:nth-child(3)::before {
                    content: "Address:";
                }

                .cl-table tbody tr.cl-data-row td:nth-child(4)::before {
                    content: "Orders:";
                }

                .cl-address-text {
                    max-width: 100%;
                    -webkit-line-clamp: 2;
                    font-size: 0.8125rem;
                }

                .cl-table tbody tr.cl-data-row td:nth-child(5) {
                    display: flex;
                    justify-content: flex-end;
                    padding-top: 0.625rem;
                    margin-top: 0.5rem;
                    border-top: 1px solid var(--border-light);
                }

                /* Empty-state row stays a single card too */
                .cl-table tbody tr:not(.cl-data-row) {
                    display: block;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                }

                .cl-table tbody tr:not(.cl-data-row) td {
                    display: block;
                    border: none;
                    padding: 0;
                }

                .cl-table-footer {
                    flex-direction: column;
                    align-items: center;
                    gap: 0.625rem;
                    padding: 0.75rem 0;
                    border-top: none;
                    background: transparent;
                }

                .cl-table-info {
                    font-size: 0.75rem;
                    text-align: center;
                }
            }

            @media (max-width: 480px) {
                .cl-page-content {
                    padding: 0.75rem 0.5rem 1rem;
                }

                .cl-page-btn {
                    min-width: 1.75rem;
                    height: 1.75rem;
                    font-size: 0.75rem;
                }
            }
        </style>

        <?php
        $avatarColors = ['purple', 'teal', 'rose', 'amber', 'blue', 'emerald', 'violet', 'cyan'];
        $totalCustomers = !empty($customers) ? count($customers) : 0;
        ?>

        <div class="cl-page">
            <div class="cl-page-content">

                <!-- Page Header -->
                <div class="cl-page-header">
                    <div class="cl-page-header-left">
                        <h1>Customers</h1>
                        <p>Manage and view all your customer records</p>
                    </div>
                    <!-- <div class="cl-page-header-right">
                        <a href="<?= site_url('admin/orders/export_customers') ?>" class="cl-btn cl-btn-secondary">
                            <i class="fas fa-file-export"></i> Export
                        </a>
                    </div> -->
                </div>

                <!-- Toolbar -->
                <div class="cl-toolbar">
                    <div class="cl-toolbar-left">
                        <div class="cl-search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search customers..." id="clSearchInput"
                                onkeyup="clSearchCustomers()">
                        </div>
                        <div class="cl-per-page">
                            <span>Show</span>
                            <select id="clPerPage" onchange="clResetPagination()">
                                <option value="10" selected>10</option>
                                <option value="15">15</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>
                    <div class="cl-toolbar-right">
                        <span class="cl-btn cl-btn-secondary cl-btn-sm cl-records-pill">
                            <i class="fas fa-users"></i>
                            <span id="clToolbarCount"><?= $totalCustomers ?></span> records
                        </span>
                    </div>
                </div>

                <!-- Table -->
                <div class="cl-table-card">
                    <div class="cl-table-wrapper">
                        <table class="cl-table">
                            <thead>
                                <tr>
                                    <th class="sorted">Customer <i class="fas fa-arrow-up sort-icon"></i></th>
                                    <th>Mobile <i class="fas fa-sort sort-icon"></i></th>
                                    <th>Address <i class="fas fa-sort sort-icon"></i></th>
                                    <th>Orders <i class="fas fa-sort sort-icon"></i></th>
                                    <th style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="clTableBody">
                                <?php if (!empty($customers)): ?>
                                    <?php foreach ($customers as $index => $customer):
                                        $initials = strtoupper(substr(trim($customer->name), 0, 2));
                                        $colorClass = $avatarColors[$index % count($avatarColors)];
                                        $orders = (int) $customer->total_orders;

                                        if ($orders >= 5) {
                                            $badgeClass = 'cl-badge-success';
                                        } elseif ($orders >= 1) {
                                            $badgeClass = 'cl-badge-info';
                                        } else {
                                            $badgeClass = 'cl-badge-warning';
                                        }
                                    ?>
                                        <tr class="cl-data-row">
                                            <td>
                                                <div class="cl-customer-cell">
                                                    <div class="cl-avatar <?= $colorClass ?>"><?= htmlspecialchars($initials) ?></div>
                                                    <div class="cl-customer-info">
                                                        <span class="cl-customer-name"><?= htmlspecialchars($customer->name) ?></span>
                                                        <div class="cl-customer-id">CUS-<?= str_pad($customer->id, 5, '0', STR_PAD_LEFT) ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="cl-mobile">
                                                    <i class="fas fa-phone"></i>
                                                    <?= htmlspecialchars($customer->mobile) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="cl-address-text">
                                                    <?= $customer->address ? htmlspecialchars($customer->address) : '<span style="color:var(--text-muted);">No address</span>' ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="cl-badge <?= $badgeClass ?>">
                                                    <span class="cl-badge-dot"></span>
                                                    <?= $orders ?> order<?= $orders !== 1 ? 's' : '' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="cl-actions-cell">
                                                    <a href="<?= site_url('admin/orders/customer/' . $customer->id) ?>"
                                                        class="cl-action-btn view" title="View Orders">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="<?= site_url('admin/orders/edit_customer/' . $customer->id) ?>"
                                                        class="cl-action-btn edit" title="Edit">
                                                        <i class="fas fa-pen"></i>
                                                    </a>
                                                    <a href="<?= site_url('admin/orders/delete_customer/' . $customer->id) ?>"
                                                        class="cl-action-btn delete" title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this customer and all related orders?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5">
                                            <div class="cl-empty-state">
                                                <div class="cl-empty-icon">
                                                    <i class="fas fa-user-plus"></i>
                                                </div>
                                                <div class="cl-empty-title">No customers yet</div>
                                                <div class="cl-empty-text">Start by creating a new order — the customer will be added automatically.</div>
                                                <a href="<?= site_url('admin/orders/new_order') ?>" class="cl-btn cl-btn-primary">
                                                    <i class="fas fa-plus"></i> Create First Order
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- No Results (search yields nothing) -->
                    <div class="cl-no-results" id="clNoResults">
                        <i class="fas fa-search"></i>
                        No customers match your search.
                    </div>

                    <!-- Footer / Pagination -->
                    <?php if (!empty($customers)): ?>
                        <div class="cl-table-footer" id="clPaginationWrap">
                            <div class="cl-table-info" id="clPaginationInfo">
                                Showing <strong>1</strong> to <strong>10</strong> of <strong><?= $totalCustomers ?></strong> customers
                            </div>
                            <div class="cl-pagination" id="clPagination"></div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        <script>
            let clCurrentPage = 1;

            function clGetPerPage() {
                const el = document.getElementById('clPerPage');
                return el ? parseInt(el.value, 10) : 10;
            }

            function clGetVisibleRows() {
                const searchEl = document.getElementById('clSearchInput');
                const query = searchEl ? searchEl.value.toLowerCase().trim() : '';
                const allRows = Array.from(document.querySelectorAll('.cl-data-row'));
                const visible = allRows.filter(row => !query || row.textContent.toLowerCase().includes(query));
                return {
                    allRows,
                    visible,
                    query
                };
            }

            function clSearchCustomers() {
                clCurrentPage = 1;
                clPaginate();
            }

            function clResetPagination() {
                clCurrentPage = 1;
                clPaginate();
            }

            function clPaginate() {
                const perPage = clGetPerPage();
                const {
                    allRows,
                    visible,
                    query
                } = clGetVisibleRows();
                const total = visible.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));

                if (clCurrentPage > totalPages) clCurrentPage = totalPages;

                allRows.forEach(row => row.style.display = 'none');

                const start = (clCurrentPage - 1) * perPage;
                const end = start + perPage;
                visible.forEach((row, i) => {
                    row.style.display = (i >= start && i < end) ? '' : 'none';
                });

                const noResults = document.getElementById('clNoResults');
                if (noResults) noResults.style.display = (total === 0 && query) ? 'block' : 'none';

                const toolbarCount = document.getElementById('clToolbarCount');
                if (toolbarCount) toolbarCount.textContent = total;

                const info = document.getElementById('clPaginationInfo');
                if (info) {
                    const showStart = total > 0 ? start + 1 : 0;
                    const showEnd = Math.min(end, total);
                    info.innerHTML = `Showing <strong>${showStart}</strong> to <strong>${showEnd}</strong> of <strong>${total}</strong> customers`;
                }

                const pagDiv = document.getElementById('clPagination');
                if (!pagDiv) return;
                pagDiv.innerHTML = '';
                if (totalPages <= 1) return;

                const makeBtn = (label, page, disabled, active) => {
                    const btn = document.createElement('button');
                    btn.className = 'cl-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
                    btn.innerHTML = label;
                    if (!disabled) {
                        btn.onclick = () => {
                            clCurrentPage = page;
                            clPaginate();
                        };
                    }
                    return btn;
                };

                pagDiv.appendChild(makeBtn('<i class="fas fa-chevron-left" style="font-size:10px;"></i>', clCurrentPage - 1, clCurrentPage === 1, false));

                for (let i = 1; i <= totalPages; i++) {
                    if (totalPages > 7 && i > 2 && i < totalPages - 1 && Math.abs(i - clCurrentPage) > 1) {
                        if (i === 3 || i === totalPages - 2) {
                            const ell = document.createElement('span');
                            ell.className = 'cl-page-btn disabled';
                            ell.textContent = '…';
                            ell.style.cursor = 'default';
                            pagDiv.appendChild(ell);
                        }
                        continue;
                    }
                    pagDiv.appendChild(makeBtn(i, i, false, i === clCurrentPage));
                }

                pagDiv.appendChild(makeBtn('<i class="fas fa-chevron-right" style="font-size:10px;"></i>', clCurrentPage + 1, clCurrentPage === totalPages, false));
            }

            document.addEventListener('DOMContentLoaded', clPaginate);
        </script>
    </div>
</div>