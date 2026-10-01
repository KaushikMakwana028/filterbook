<div class="page-wrapper">
    <div class="page-content">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

            /* ──────────────────────────────────────
               TOKENS
               ────────────────────────────────────── */
            .em-page {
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

            [data-theme="dark"] .em-page {
                --text: var(--text-primary);
                --text-secondary: #94a3b8;
                --text-muted: #64748b;
                --border: var(--border-color);
                --border-light: rgba(255, 255, 255, 0.06);
                --bg: var(--bg-tertiary);
                --white: var(--bg-secondary);
            }

            .em-page,
            .em-page *,
            .em-page *::before,
            .em-page *::after {
                box-sizing: border-box;
            }

            .em-page {
                font-family: 'Inter', -apple-system, sans-serif;
                color: var(--text);
                line-height: 1.5;
            }

            .em-page-content {
                background: var(--bg);
                border-radius: 16px;
                padding: 1.25rem 1.25rem 1.5rem;
            }

            /* ──────────────────────────────────────
               PAGE HEADER
               ────────────────────────────────────── */
            .em-page-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1.25rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .em-page-header-left h1 {
                font-size: 1.625rem;
                font-weight: 700;
                color: var(--text);
                letter-spacing: -0.02em;
                margin: 0;
            }

            .em-page-header-left p {
                color: var(--text-secondary);
                font-size: 0.875rem;
                margin: 0.25rem 0 0;
            }

            .em-page-header-right {
                display: flex;
                gap: 0.75rem;
            }

            /* ──────────────────────────────────────
               BUTTONS
               ────────────────────────────────────── */
            .em-btn {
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

            .em-btn-primary {
                background: var(--primary);
                color: var(--white);
                box-shadow: 0 1px 2px rgba(99, 102, 241, 0.3);
            }

            .em-btn-primary:hover {
                background: var(--primary-hover);
                color: var(--white);
                text-decoration: none;
            }

            .em-btn-secondary {
                background: var(--white);
                color: var(--text);
                border: 1px solid var(--border);
            }

            .em-btn-secondary:hover {
                background: var(--bg);
                border-color: #D1D5DB;
                text-decoration: none;
                color: var(--text);
            }

            .em-btn-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.8125rem;
            }

            .em-records-pill {
                border-radius: 999px;
                cursor: default;
                font-weight: 600;
                color: var(--text-secondary);
                background: var(--white);
                border: 1px solid var(--border);
            }

            .em-records-pill i {
                color: var(--primary);
            }

            /* ──────────────────────────────────────
               TOOLBAR
               ────────────────────────────────────── */
            .em-toolbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1rem;
                flex-wrap: wrap;
            }

            .em-toolbar-left {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                flex: 1;
                flex-wrap: wrap;
            }

            .em-toolbar-right {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .em-search {
                position: relative;
                max-width: 280px;
                flex: 1;
                min-width: 180px;
            }

            .em-search input {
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

            .em-search input:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
            }

            .em-search input::placeholder {
                color: var(--text-muted);
            }

            .em-search .search-icon {
                position: absolute;
                left: 0.875rem;
                top: 50%;
                transform: translateY(-50%);
                color: var(--text-muted);
                font-size: 0.8125rem;
            }

            .em-per-page select,
            #emMonthFilter {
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

            [data-theme="dark"] .em-per-page select,
            [data-theme="dark"] #emMonthFilter {
                background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 12px center !important;
            }

            .em-per-page select:focus,
            #emMonthFilter:focus {
                border-color: var(--primary) !important;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12) !important;
            }

            .em-per-page {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 0.8125rem;
                color: var(--text-secondary);
                font-weight: 500;
            }

            /* Filter Tabs */
            .em-filter-tabs {
                display: flex;
                background: var(--white);
                padding: 3px;
                border-radius: var(--radius);
                gap: 2px;
                border: 1px solid var(--border);
            }

            .em-filter-tab {
                padding: 0.4rem 0.8rem;
                border: none;
                background: none;
                border-radius: 6px;
                font-size: 0.75rem;
                font-weight: 600;
                color: var(--text-secondary);
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 4px;
                transition: var(--transition);
                font-family: inherit;
            }

            .em-filter-tab.active {
                background: var(--bg);
                color: var(--primary);
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            }

            /* ──────────────────────────────────────
               TABLE CARD
               ────────────────────────────────────── */
            .em-table-card {
                background: var(--white);
                border: 1px solid var(--border);
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow);
                overflow: hidden;
            }

            .em-table-wrap {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .em-table {
                width: 100%;
                border-collapse: collapse;
            }

            .em-table thead {
                background: var(--bg);
                border-bottom: 1px solid var(--border);
            }

            .em-table thead th {
                padding: 0.75rem 1.25rem;
                text-align: left;
                font-size: 0.72rem;
                font-weight: 600;
                color: var(--text-secondary);
                text-transform: uppercase;
                letter-spacing: 0.06em;
                white-space: nowrap;
                transition: var(--transition);
                border: none;
            }

            .em-table tbody tr {
                border-bottom: 1px solid var(--border-light);
                transition: var(--transition);
                background: var(--white);
            }

            .em-table tbody tr:last-child {
                border-bottom: none;
            }

            .em-table tbody tr:hover {
                background: var(--bg);
            }

            .em-table tbody td {
                padding: 1rem 1.25rem;
                font-size: 0.875rem;
                vertical-align: middle;
                color: var(--text);
                border: none;
            }

            /* Customer Cell */
            .em-customer-cell {
                display: flex;
                align-items: center;
                gap: 0.875rem;
            }

            .em-avatar {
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

            .em-customer-name {
                font-weight: 600;
                color: var(--text);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 200px;
                display: block;
                font-size: 0.9375rem;
            }

            .em-customer-mobile {
                font-size: 0.75rem;
                color: var(--text-secondary);
                margin-top: 0.125rem;
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .em-customer-mobile i {
                color: var(--text-muted);
            }

            /* Product Cell */
            .em-product-cell {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .em-product-ico {
                font-size: 1.15rem;
                color: var(--text-muted);
            }

            .em-product-name {
                font-weight: 500;
                color: var(--text);
            }

            /* EMI Number & Amount */
            .em-emi-num {
                font-weight: 600;
                color: var(--text-secondary);
                display: inline-flex;
                align-items: center;
                gap: 0.2rem;
            }

            .em-amount {
                font-weight: 700;
                color: var(--text);
            }

            .em-currency {
                font-size: 0.85rem;
                color: var(--text-secondary);
                margin-right: 0.1rem;
            }

            /* Due Date */
            .em-date {
                font-size: 0.875rem;
                color: var(--text-secondary);
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
            }

            .em-date i {
                color: var(--text-muted);
            }

            /* Status Badges */
            .em-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
                padding: 0.3rem 0.7rem;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 600;
                white-space: nowrap;
            }

            .em-badge.paid {
                background: var(--success-bg);
                color: var(--success);
            }

            .em-badge.pending {
                background: var(--warning-bg);
                color: var(--warning);
            }

            [data-theme="dark"] .em-badge.paid {
                background: rgba(5, 150, 105, 0.16);
                color: #34d399;
            }

            [data-theme="dark"] .em-badge.pending {
                background: rgba(217, 119, 6, 0.16);
                color: #fbbf24;
            }

            /* Action Buttons */
            .em-act-btn {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                padding: 0.4rem 0.8rem;
                border-radius: var(--radius);
                font-size: 0.8125rem;
                font-weight: 500;
                border: 1px solid var(--border);
                background: var(--white);
                color: var(--text-secondary);
                transition: var(--transition);
                cursor: pointer;
                text-decoration: none;
            }

            .em-act-btn:hover {
                border-color: var(--primary);
                color: var(--primary);
                background: var(--primary-light);
            }

            /* ──────────────────────────────────────
               FOOTER / PAGINATION
               ────────────────────────────────────── */
            .em-pagination-wrap {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.875rem 1.25rem;
                border-top: 1px solid var(--border);
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .em-pagination-info {
                font-size: 0.8125rem;
                color: var(--text-secondary);
            }

            .em-pagination-info strong {
                color: var(--text);
                font-weight: 600;
            }

            .em-pagination {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .em-page-btn {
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
                text-decoration: none;
            }

            .em-page-btn:hover:not(.active):not(.disabled) {
                background: var(--bg);
                border-color: #D1D5DB;
                color: var(--text);
            }

            .em-page-btn.active {
                background: var(--primary);
                border-color: var(--primary);
                color: var(--white);
            }

            .em-page-btn.disabled {
                opacity: 0.4;
                cursor: not-allowed;
                pointer-events: none;
            }

            .em-page-ellipsis {
                color: var(--text-muted);
                font-size: 0.75rem;
                padding: 0 0.25rem;
            }

            /* Empty / No Results */
            .em-empty {
                text-align: center;
                padding: 4rem 2rem;
            }

            .em-empty i {
                font-size: 2.5rem;
                color: var(--text-muted);
                display: block;
                margin-bottom: 1rem;
            }

            .em-empty h4 {
                font-size: 1rem;
                font-weight: 600;
                color: var(--text);
                margin: 0 0 0.25rem 0;
            }

            .em-empty p {
                color: var(--text-secondary);
                font-size: 0.875rem;
                margin: 0;
            }

            .em-no-results {
                text-align: center;
                padding: 3rem 2rem;
                color: var(--text-muted);
                font-size: 0.875rem;
                font-weight: 500;
            }

            .em-no-results i {
                font-size: 1.75rem;
                display: block;
                margin-bottom: 0.5rem;
                color: var(--border);
            }

            /* ══════════════════════════════════════════
               MOBILE — TABLE BECOMES CARDS
               ══════════════════════════════════════════ */
            @media (max-width: 768px) {
                .em-page-content {
                    padding: 0.875rem 0.75rem 1.25rem;
                }

                .em-page-header {
                    flex-direction: column;
                    gap: 0.75rem;
                    margin-bottom: 1rem;
                }

                .em-page-header-left h1 {
                    font-size: 1.3rem;
                }

                .em-page-header-right {
                    width: 100%;
                }

                .em-page-header-right .em-btn {
                    width: 100%;
                    justify-content: center;
                }

                .em-toolbar {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 0.75rem;
                    margin-bottom: 0.875rem;
                }

                .em-toolbar-left {
                    flex-direction: column;
                    align-items: stretch;
                }

                .em-search {
                    max-width: 100%;
                }

                .em-per-page {
                    width: 100%;
                    justify-content: space-between;
                }

                .em-toolbar-right {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 0.75rem;
                }

                .em-filter-tabs {
                    width: 100%;
                    display: flex;
                }

                .em-filter-tab {
                    flex: 1;
                    justify-content: center;
                    text-align: center;
                    font-size: 0.72rem;
                    padding: 0.4rem 0.5rem;
                }

                .em-table-card {
                    background: transparent;
                    border: none;
                    box-shadow: none;
                    border-radius: 0;
                }

                .em-table-wrap {
                    overflow: visible;
                }

                .em-table thead {
                    display: none;
                }

                .em-table,
                .em-table tbody {
                    display: block;
                    width: 100%;
                }

                .em-table tbody tr.em-data-row {
                    display: block;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                    padding: 0.875rem 1rem;
                    margin-bottom: 0.625rem;
                    position: relative;
                }

                .em-table tbody tr.em-data-row td {
                    display: none;
                    padding: 0;
                    border: none;
                    font-size: 0.875rem;
                }

                /* Show customer name at top of mobile card */
                .em-table tbody tr.em-data-row td:nth-child(1) {
                    display: none;
                    /* Hide # */
                }

                .em-table tbody tr.em-data-row td:nth-child(2) {
                    display: block;
                    padding-bottom: 0.75rem;
                    border-bottom: 1px solid var(--border-light);
                    margin-bottom: 0.625rem;
                }

                .em-table tbody tr.em-data-row td:nth-child(2) .em-customer-name {
                    max-width: 100%;
                }

                /* Show product, emi no, amount, due date, status as flex rows */
                .em-table tbody tr.em-data-row td:nth-child(3),
                .em-table tbody tr.em-data-row td:nth-child(4),
                .em-table tbody tr.em-data-row td:nth-child(5),
                .em-table tbody tr.em-data-row td:nth-child(6),
                .em-table tbody tr.em-data-row td:nth-child(7) {
                    display: flex;
                    align-items: flex-start;
                    gap: 0.5rem;
                    padding: 0.25rem 0;
                }

                .em-table tbody tr.em-data-row td:nth-child(3)::before,
                .em-table tbody tr.em-data-row td:nth-child(4)::before,
                .em-table tbody tr.em-data-row td:nth-child(5)::before,
                .em-table tbody tr.em-data-row td:nth-child(6)::before,
                .em-table tbody tr.em-data-row td:nth-child(7)::before {
                    font-size: 0.7rem;
                    font-weight: 600;
                    color: var(--text-muted);
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                    white-space: nowrap;
                    min-width: 80px;
                    margin-top: 2px;
                }

                .em-table tbody tr.em-data-row td:nth-child(3)::before {
                    content: "Product:";
                }

                .em-table tbody tr.em-data-row td:nth-child(4)::before {
                    content: "EMI No.:";
                }

                .em-table tbody tr.em-data-row td:nth-child(5)::before {
                    content: "Amount:";
                }

                .em-table tbody tr.em-data-row td:nth-child(6)::before {
                    content: "Due Date:";
                }

                .em-table tbody tr.em-data-row td:nth-child(7)::before {
                    content: "Status:";
                }

                /* Actions footer */
                .em-table tbody tr.em-data-row td:nth-child(8) {
                    display: flex;
                    justify-content: flex-end;
                    padding-top: 0.625rem;
                    margin-top: 0.5rem;
                    border-top: 1px solid var(--border-light);
                }

                .em-table tbody tr:not(.em-data-row) {
                    display: block;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                }

                .em-table tbody tr:not(.em-data-row) td {
                    display: block;
                    border: none;
                    padding: 0;
                }

                .em-pagination-wrap {
                    flex-direction: column;
                    align-items: center;
                    gap: 0.625rem;
                    padding: 0.75rem 0;
                    border-top: none;
                    background: transparent;
                }

                .em-pagination-info {
                    font-size: 0.75rem;
                    text-align: center;
                }
            }

            @media (max-width: 480px) {
                .em-page-content {
                    padding: 0.75rem 0.5rem 1rem;
                }

                .em-page-btn {
                    min-width: 1.75rem;
                    height: 1.75rem;
                    font-size: 0.75rem;
                }
            }
        </style>

        <?php
        $totalRows = !empty($emis) ? count($emis) : 0;
        $totalPaid = 0;
        $totalPending = 0;
        $currentMonth = (int) date('n');
        $monthOptions = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];
        if (!empty($emis)) {
            foreach ($emis as $emi) {
                $s = (string) ($emi->status ?? 0);
                if ($s === '1' || strtolower($s) === 'paid') {
                    $totalPaid++;
                } else {
                    $totalPending++;
                }
            }
        }
        $avatarColors = ['#6366f1', '#0d9488', '#e11d48', '#d97706', '#2563eb', '#059669', '#0284c7', '#db2777'];
        ?>

        <div class="em-page">
            <div class="em-page-content">

                <!-- Page Header -->
                <div class="em-page-header">
                    <div class="em-page-header-left">
                        <h1>EMI Records</h1>
                        <p>Track and manage customer EMI schedules and payment collections</p>
                    </div>
                </div>

                <!-- Toolbar -->
                <div class="em-toolbar">
                    <div class="em-toolbar-left">
                        <div class="em-search">
                            <input type="text" id="emSearchInput" placeholder="Search name, product, amount...">
                            <i class="bx bx-search search-icon"></i>
                        </div>
                        <div class="em-per-page">
                            <span>Month</span>
                            <select id="emMonthFilter">
                                <?php foreach ($monthOptions as $monthNumber => $monthLabel): ?>
                                    <option value="<?= $monthNumber ?>" <?= $monthNumber === $currentMonth ? 'selected' : '' ?>>
                                        <?= $monthLabel ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="em-per-page">
                            <span>Show</span>
                            <select id="emPerPage">
                                <option value="10" selected>10</option>
                                <option value="15">15</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="all">All</option>
                            </select>
                        </div>
                    </div>
                    <div class="em-toolbar-right">
                        <div class="em-filter-tabs" id="emFilterTabs">
                            <button class="em-filter-tab active" data-filter="all">All (<?= $totalRows ?>)</button>
                            <button class="em-filter-tab" data-filter="pending">Pending (<?= $totalPending ?>)</button>
                            <button class="em-filter-tab" data-filter="paid">Paid (<?= $totalPaid ?>)</button>
                        </div>
                        <span class="em-btn em-btn-secondary em-btn-sm em-records-pill">
                            <i class="bx bx-list-ul"></i>
                            <span id="emToolbarCount"><?= $totalRows ?></span> records
                        </span>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="em-table-card">
                    <div class="em-table-wrap" id="emTableView">
                        <table class="em-table" id="emTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>EMI No.</th>
                                    <th>Amount</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th style="text-align:center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="emTableBody">
                                <?php if (!empty($emis)): ?>
                                    <?php foreach ($emis as $index => $e):
                                        $amount = isset($e->emi_amount) && $e->emi_amount !== null && $e->emi_amount !== ''
                                            ? (float) $e->emi_amount
                                            : ((isset($e->amount) && $e->amount !== null && $e->amount !== '') ? (float) $e->amount : 0);
                                        $status = ((string) ($e->status ?? 0) === '1' || strtolower((string) ($e->status ?? '')) === 'paid') ? 'paid' : 'pending';
                                        $statusLabel = $status === 'paid' ? 'Paid' : 'Pending';
                                        $dateValue = !empty($e->emi_date) ? $e->emi_date : (!empty($e->due_date) ? $e->due_date : '');
                                        $monthValue = !empty($dateValue) ? (int) date('n', strtotime($dateValue)) : 0;
                                        $customerName = $e->customer_name ?? ('Customer #' . ($e->customer_id ?? ''));
                                        $initials = strtoupper(substr(trim($customerName), 0, 2));
                                        $bgColor = $avatarColors[$index % count($avatarColors)];
                                    ?>
                                        <tr class="em-data-row" data-status="<?= $status ?>" data-month="<?= $monthValue ?>">
                                            <td><span class="em-row-num"></span></td>
                                            <td>
                                                <div class="em-customer-cell">
                                                    <div class="em-avatar" style="background:<?= $bgColor ?>">
                                                        <?= htmlspecialchars($initials) ?>
                                                    </div>
                                                    <div>
                                                        <span class="em-customer-name">
                                                            <?= htmlspecialchars($customerName) ?>
                                                        </span>
                                                        <span class="em-customer-mobile">
                                                            <i class="bx bx-phone"></i>
                                                            <?= htmlspecialchars($e->customer_mobile ?? '-') ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="em-product-cell">
                                                    <div class="em-product-ico"><i class="bx bx-package"></i></div>
                                                    <span class="em-product-name">
                                                        <?= htmlspecialchars($e->product_name ?? '-') ?>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="em-emi-num">
                                                    <i class="bx bx-hash"></i>
                                                    <?= isset($e->emi_number) ? (int) $e->emi_number : '-' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="em-amount">
                                                    <span class="em-currency">₹</span>
                                                    <?= number_format($amount, 2) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="em-date">
                                                    <i class="bx bx-calendar"></i>
                                                    <?= !empty($dateValue) ? date('d M Y', strtotime($dateValue)) : '—' ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="em-badge <?= $status ?>">
                                                    <i
                                                        class="bx <?= $status === 'paid' ? 'bx-check-circle' : 'bx-time-five' ?>"></i>
                                                    <?= $statusLabel ?>
                                                </span>
                                            </td>
                                            <td style="text-align:center">
                                                <a href="<?= site_url('admin/emi/view/' . $e->id) ?>" class="em-act-btn">
                                                    <i class="bx bx-show"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8">
                                            <div class="em-empty">
                                                <i class="bx bx-credit-card"></i>
                                                <h4>No EMI Records Found</h4>
                                                <p>There are no installment records to display at the moment.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="em-no-results" id="emNoResults">
                        <i class="bx bx-search-alt"></i>
                        No records match your search or filter.
                    </div>

                    <div class="em-pagination-wrap" id="emPaginationWrap" style="display:none;">
                        <div class="em-pagination-info" id="emPaginationInfo"></div>
                        <div class="em-pagination" id="emPagination"></div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function() {
                let currentPage = 1;
                let currentFilter = 'all';
                let searchQuery = '';

                const allRows = Array.from(document.querySelectorAll('.em-data-row'));
                const perPageSelect = document.getElementById('emPerPage');
                const monthFilterSelect = document.getElementById('emMonthFilter');
                const searchInput = document.getElementById('emSearchInput');
                const filterTabs = document.getElementById('emFilterTabs');
                const noResults = document.getElementById('emNoResults');
                const toolbarCount = document.getElementById('emToolbarCount');
                const paginationWrap = document.getElementById('emPaginationWrap');
                const paginationInfo = document.getElementById('emPaginationInfo');
                const paginationDiv = document.getElementById('emPagination');
                const tableView = document.getElementById('emTableView');

                if (allRows.length === 0) return;

                function getPerPage() {
                    const val = perPageSelect.value;
                    return val === 'all' ? 99999 : parseInt(val);
                }

                function getFilteredRows() {
                    return allRows.filter(row => {
                        const status = row.getAttribute('data-status');
                        const rowMonth = row.getAttribute('data-month');
                        const text = row.textContent.toLowerCase();
                        const matchFilter = currentFilter === 'all' || status === currentFilter;
                        const matchMonth = !monthFilterSelect.value || rowMonth === monthFilterSelect.value;
                        const matchSearch = !searchQuery || text.includes(searchQuery);
                        return matchFilter && matchMonth && matchSearch;
                    });
                }

                function render() {
                    const filtered = getFilteredRows();
                    const perPage = getPerPage();
                    const total = filtered.length;
                    const totalPages = Math.max(1, Math.ceil(total / perPage));

                    if (currentPage > totalPages) currentPage = totalPages;
                    if (currentPage < 1) currentPage = 1;

                    const start = (currentPage - 1) * perPage;
                    const end = Math.min(start + perPage, total);
                    const pageRows = filtered.slice(start, end);

                    allRows.forEach(r => r.style.display = 'none');

                    pageRows.forEach((row, i) => {
                        row.style.display = '';
                        row.querySelector('.em-row-num').textContent = start + i + 1;
                    });

                    toolbarCount.textContent = total + ' records';
                    noResults.style.display = total === 0 ? 'block' : 'none';
                    tableView.style.display = total === 0 ? 'none' : '';

                    if (total > 0) {
                        paginationWrap.style.display = '';
                    } else {
                        paginationWrap.style.display = 'none';
                    }

                    const showStart = total > 0 ? start + 1 : 0;
                    paginationInfo.innerHTML = 'Showing <strong>' + showStart + '</strong> to <strong>' + end + '</strong> of <strong>' + total + '</strong> EMIs';

                    paginationDiv.innerHTML = '';
                    if (totalPages <= 1) return;

                    addBtn('<i class="bx bx-chevron-left"></i>', currentPage > 1 ? currentPage - 1 : null, 'nav-btn');

                    let pages = [];
                    if (totalPages <= 7) {
                        for (let i = 1; i <= totalPages; i++) pages.push(i);
                    } else if (currentPage <= 3) {
                        pages = [1, 2, 3, 4, '...', totalPages];
                    } else if (currentPage >= totalPages - 2) {
                        pages = [1, '...', totalPages - 3, totalPages - 2, totalPages - 1, totalPages];
                    } else {
                        pages = [1, '...', currentPage - 1, currentPage, currentPage + 1, '...', totalPages];
                    }

                    pages.forEach(p => {
                        if (p === '...') {
                            const dots = document.createElement('span');
                            dots.className = 'em-page-btn disabled';
                            dots.textContent = '...';
                            paginationDiv.appendChild(dots);
                        } else {
                            addBtn(p, p, p === currentPage ? 'active' : '');
                        }
                    });

                    addBtn('<i class="bx bx-chevron-right"></i>', currentPage < totalPages ? currentPage + 1 : null, 'nav-btn');
                }

                function addBtn(label, page, extraClass) {
                    const btn = document.createElement('button');
                    btn.className = 'em-page-btn' + (extraClass ? ' ' + extraClass : '') + (!page ? ' disabled' : '');
                    btn.innerHTML = label;
                    if (page && extraClass !== 'active') {
                        btn.onclick = function() {
                            currentPage = page;
                            render();
                            document.querySelector('.em-table-card').scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        };
                    }
                    paginationDiv.appendChild(btn);
                }

                // Search
                searchInput.addEventListener('input', function() {
                    searchQuery = this.value.toLowerCase().trim();
                    currentPage = 1;
                    render();
                });

                // Per page
                perPageSelect.addEventListener('change', function() {
                    currentPage = 1;
                    render();
                });

                monthFilterSelect.addEventListener('change', function() {
                    currentPage = 1;
                    render();
                });

                // Filters
                filterTabs.addEventListener('click', function(e) {
                    const tab = e.target.closest('.em-filter-tab');
                    if (!tab) return;
                    filterTabs.querySelectorAll('.em-filter-tab').forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    currentFilter = tab.getAttribute('data-filter');
                    currentPage = 1;
                    render();
                });

                // Keyboard nav
                document.addEventListener('keydown', function(e) {
                    if (document.activeElement === searchInput) return;
                    const filtered = getFilteredRows();
                    const perPage = getPerPage();
                    const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
                    if (e.key === 'ArrowLeft' && currentPage > 1) {
                        currentPage--;
                        render();
                    } else if (e.key === 'ArrowRight' && currentPage < totalPages) {
                        currentPage++;
                        render();
                    }
                });

                render();
            })();
        </script>
    </div>
</div>