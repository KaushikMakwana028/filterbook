<div class="page-wrapper">
    <div class="page-content">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

            /* ──────────────────────────────────────
               TOKENS & SCHEME
               ────────────────────────────────────── */
            .sv-page {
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

            [data-theme="dark"] .sv-page {
                --text: var(--text-primary);
                --text-secondary: #94a3b8;
                --text-muted: #64748b;
                --border: var(--border-color);
                --border-light: rgba(255, 255, 255, 0.06);
                --bg: var(--bg-tertiary);
                --white: var(--bg-secondary);
            }

            .sv-page,
            .sv-page *,
            .sv-page *::before,
            .sv-page *::after {
                box-sizing: border-box;
            }

            .sv-page {
                font-family: 'Inter', -apple-system, sans-serif;
                color: var(--text);
                line-height: 1.5;
            }

            .sv-page-content {
                background: var(--bg);
                border-radius: 16px;
                padding: 1.25rem 1.25rem 1.5rem;
            }

            /* ──────────────────────────────────────
               PAGE HEADER
               ────────────────────────────────────── */
            .sv-page-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1.25rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .sv-page-header-left h1 {
                font-size: 1.625rem;
                font-weight: 700;
                color: var(--text);
                letter-spacing: -0.02em;
                margin: 0;
            }

            .sv-page-header-left p {
                color: var(--text-secondary);
                font-size: 0.875rem;
                margin: 0.25rem 0 0;
            }

            .sv-page-header-right {
                display: flex;
                gap: 0.75rem;
            }

            /* ──────────────────────────────────────
               BUTTONS
               ────────────────────────────────────── */
            .sv-btn {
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

            .sv-btn-primary {
                background: var(--primary);
                color: var(--white);
                box-shadow: 0 1px 2px rgba(99, 102, 241, 0.3);
            }

            .sv-btn-primary:hover {
                background: var(--primary-hover);
                color: var(--white);
                text-decoration: none;
            }

            .sv-btn-secondary {
                background: var(--white);
                color: var(--text);
                border: 1px solid var(--border);
            }

            .sv-btn-secondary:hover {
                background: var(--bg);
                border-color: #D1D5DB;
                text-decoration: none;
                color: var(--text);
            }

            .sv-btn-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.8125rem;
            }

            .sv-records-pill {
                border-radius: 999px;
                cursor: default;
                font-weight: 600;
                color: var(--text-secondary);
                background: var(--white);
                border: 1px solid var(--border);
            }

            .sv-records-pill i {
                color: var(--primary);
            }

            /* ──────────────────────────────────────
               TOOLBAR
               ────────────────────────────────────── */
            .sv-toolbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1rem;
                flex-wrap: wrap;
            }

            .sv-toolbar-left {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                flex: 1;
                flex-wrap: wrap;
            }

            .sv-toolbar-right {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .sv-search {
                position: relative;
                max-width: 280px;
                flex: 1;
                min-width: 180px;
            }

            .sv-search input {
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

            .sv-search input:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
            }

            .sv-search input::placeholder {
                color: var(--text-muted);
            }

            .sv-search .search-icon {
                position: absolute;
                left: 0.875rem;
                top: 50%;
                transform: translateY(-50%);
                color: var(--text-muted);
                font-size: 0.8125rem;
            }

            /* ── All shared select styles ── */
            .sv-select {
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

            [data-theme="dark"] .sv-select {
                background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 12px center !important;
            }

            .sv-select:focus {
                border-color: var(--primary) !important;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12) !important;
            }

            .sv-per-page {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 0.8125rem;
                color: var(--text-secondary);
                font-weight: 500;
            }

            /* ──────────────────────────────────────
               TABLE CARD
               ────────────────────────────────────── */
            .sv-table-card {
                background: var(--white);
                border: 1px solid var(--border);
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow);
                overflow: hidden;
            }

            .sv-table-wrap {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .sv-table {
                width: 100%;
                border-collapse: collapse;
            }

            .sv-table thead {
                background: var(--bg);
                border-bottom: 1px solid var(--border);
            }

            .sv-table thead th {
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

            .sv-table tbody tr {
                border-bottom: 1px solid var(--border-light);
                transition: var(--transition);
                background: var(--white);
            }

            .sv-table tbody tr:last-child {
                border-bottom: none;
            }

            .sv-table tbody tr:hover {
                background: var(--bg);
            }

            .sv-table tbody td {
                padding: 1rem 1.25rem;
                font-size: 0.875rem;
                vertical-align: middle;
                color: var(--text);
                border: none;
            }

            /* Row Number */
            .sv-row-num {
                width: 28px;
                height: 28px;
                border-radius: 6px;
                background: var(--border-light);
                color: var(--text-secondary);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                font-weight: 700;
            }

            [data-theme="dark"] .sv-row-num {
                background: rgba(255, 255, 255, 0.08);
                color: var(--text-secondary);
            }

            /* Customer Cell */
            .sv-customer-cell {
                display: flex;
                align-items: center;
                gap: 0.875rem;
            }

            .sv-avatar {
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
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .sv-avatar.violet {
                background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            }

            .sv-avatar.teal {
                background: linear-gradient(135deg, #14b8a6, #0d9488);
            }

            .sv-avatar.rose {
                background: linear-gradient(135deg, #f43f5e, #e11d48);
            }

            .sv-avatar.amber {
                background: linear-gradient(135deg, #f59e0b, #d97706);
            }

            .sv-avatar.blue {
                background: linear-gradient(135deg, #3b82f6, #2563eb);
            }

            .sv-avatar.emerald {
                background: linear-gradient(135deg, #10b981, #059669);
            }

            .sv-avatar.sky {
                background: linear-gradient(135deg, #0ea5e9, #0284c7);
            }

            .sv-avatar.pink {
                background: linear-gradient(135deg, #ec4899, #db2777);
            }

            .sv-customer-name {
                font-weight: 600;
                color: var(--text);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 200px;
                display: block;
                font-size: 0.9375rem;
            }

            .sv-customer-mobile {
                font-size: 0.75rem;
                color: var(--text-secondary);
                margin-top: 0.125rem;
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .sv-customer-mobile i {
                color: var(--text-muted);
            }

            /* Product Cell */
            .sv-product-cell {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .sv-product-ico {
                width: 32px;
                height: 32px;
                border-radius: 8px;
                background: var(--primary-light);
                color: var(--primary);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
                flex-shrink: 0;
            }

            [data-theme="dark"] .sv-product-ico {
                background: rgba(99, 102, 241, 0.15);
            }

            .sv-product-name {
                font-weight: 500;
                color: var(--text);
            }

            /* Service number */
            .sv-svc-num {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 4px 10px;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 700;
                background: var(--border-light);
                color: var(--text-secondary);
                border: 1px solid var(--border);
            }

            /* Date */
            .sv-date {
                display: flex;
                align-items: center;
                gap: 5px;
                font-size: 13px;
                color: var(--text-secondary);
                white-space: nowrap;
            }

            .sv-date i {
                color: var(--text-muted);
            }

            /* Badge */
            .sv-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
                padding: 0.3rem 0.7rem;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 600;
                white-space: nowrap;
            }

            .sv-badge.done {
                background: var(--success-bg);
                color: var(--success);
            }

            .sv-badge.pending {
                background: var(--warning-bg);
                color: var(--warning);
            }

            [data-theme="dark"] .sv-badge.done {
                background: rgba(5, 150, 105, 0.16);
                color: #34d399;
            }

            [data-theme="dark"] .sv-badge.pending {
                background: rgba(217, 119, 6, 0.16);
                color: #fbbf24;
            }

            /* Action Buttons */
            .sv-actions {
                display: flex;
                align-items: center;
                gap: 0.25rem;
                justify-content: center;
            }

            .sv-act-btn {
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

            .sv-act-btn:hover {
                border-color: var(--primary);
                color: var(--primary);
                background: var(--primary-light);
                text-decoration: none;
            }

            /* Empty / No Results */
            .sv-empty {
                text-align: center;
                padding: 4rem 2rem;
            }

            .sv-empty i {
                font-size: 2.5rem;
                color: var(--text-muted);
                display: block;
                margin-bottom: 1rem;
            }

            .sv-empty h4 {
                font-size: 1rem;
                font-weight: 600;
                color: var(--text);
                margin: 0 0 0.25rem 0;
            }

            .sv-empty p {
                color: var(--text-secondary);
                font-size: 0.875rem;
                margin: 0;
            }

            .sv-no-results {
                text-align: center;
                padding: 3rem 2rem;
                color: var(--text-muted);
                font-size: 0.875rem;
                font-weight: 500;
            }

            .sv-no-results i {
                font-size: 1.75rem;
                display: block;
                margin-bottom: 0.5rem;
                color: var(--border);
            }

            /* ──────────────────────────────────────
               FOOTER / PAGINATION
               ────────────────────────────────────── */
            .sv-pagination-wrap {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.875rem 1.25rem;
                border-top: 1px solid var(--border);
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .sv-pagination-info {
                font-size: 0.8125rem;
                color: var(--text-secondary);
            }

            .sv-pagination-info strong {
                color: var(--text);
                font-weight: 600;
            }

            .sv-pagination {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .sv-page-btn {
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

            .sv-page-btn:hover:not(.active):not(.disabled) {
                background: var(--bg);
                border-color: #D1D5DB;
                color: var(--text);
            }

            .sv-page-btn.active {
                background: var(--primary);
                border-color: var(--primary);
                color: var(--white);
            }

            .sv-page-btn.disabled {
                opacity: 0.4;
                cursor: not-allowed;
                pointer-events: none;
            }

            /* ══════════════════════════════════════════
               MOBILE — TABLE BECOMES CARDS
               ══════════════════════════════════════════ */
            @media (max-width: 768px) {
                .sv-page-content {
                    padding: 0.875rem 0.75rem 1.25rem;
                }

                .sv-page-header {
                    flex-direction: column;
                    gap: 0.75rem;
                    margin-bottom: 1rem;
                }

                .sv-page-header-left h1 {
                    font-size: 1.3rem;
                }

                .sv-page-header-right {
                    width: 100%;
                }

                .sv-page-header-right .sv-btn {
                    width: 100%;
                    justify-content: center;
                }

                .sv-toolbar {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 0.625rem;
                    margin-bottom: 0.875rem;
                }

                .sv-toolbar-left {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 0.625rem;
                }

                .sv-search {
                    max-width: 100%;
                }

                /* Mobile: month + status dropdowns side by side */
                .sv-mobile-row {
                    display: flex;
                    gap: 0.625rem;
                    align-items: center;
                }

                .sv-mobile-row .sv-per-page {
                    flex: 1;
                }

                .sv-mobile-row .sv-per-page select,
                .sv-mobile-row .sv-select {
                    width: 100%;
                }

                .sv-toolbar-right {
                    justify-content: space-between;
                }

                .sv-table-card {
                    background: transparent;
                    border: none;
                    box-shadow: none;
                    border-radius: 0;
                }

                .sv-table-wrap {
                    overflow: visible;
                }

                .sv-table thead {
                    display: none;
                }

                .sv-table,
                .sv-table tbody {
                    display: block;
                    width: 100%;
                }

                .sv-table tbody tr.sv-data-row {
                    display: block;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                    padding: 0.875rem 1rem;
                    margin-bottom: 0.625rem;
                }

                .sv-table tbody tr.sv-data-row td {
                    display: none;
                    padding: 0;
                    border: none;
                    font-size: 0.875rem;
                }

                /* Hide row # on mobile */
                .sv-table tbody tr.sv-data-row td:nth-child(1) {
                    display: none;
                }

                /* Customer — top of card */
                .sv-table tbody tr.sv-data-row td:nth-child(2) {
                    display: block;
                    padding-bottom: 0.75rem;
                    border-bottom: 1px solid var(--border-light);
                    margin-bottom: 0.625rem;
                }

                .sv-table tbody tr.sv-data-row td:nth-child(2) .sv-customer-name {
                    max-width: 100%;
                }

                /* Labelled rows */
                .sv-table tbody tr.sv-data-row td:nth-child(3),
                .sv-table tbody tr.sv-data-row td:nth-child(4),
                .sv-table tbody tr.sv-data-row td:nth-child(5),
                .sv-table tbody tr.sv-data-row td:nth-child(6) {
                    display: flex;
                    align-items: flex-start;
                    gap: 0.5rem;
                    padding: 0.25rem 0;
                }

                .sv-table tbody tr.sv-data-row td:nth-child(3)::before,
                .sv-table tbody tr.sv-data-row td:nth-child(4)::before,
                .sv-table tbody tr.sv-data-row td:nth-child(5)::before,
                .sv-table tbody tr.sv-data-row td:nth-child(6)::before {
                    font-size: 0.7rem;
                    font-weight: 600;
                    color: var(--text-muted);
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                    white-space: nowrap;
                    min-width: 84px;
                    margin-top: 2px;
                }

                .sv-table tbody tr.sv-data-row td:nth-child(3)::before {
                    content: "Product:";
                }

                .sv-table tbody tr.sv-data-row td:nth-child(4)::before {
                    content: "Service No:";
                }

                .sv-table tbody tr.sv-data-row td:nth-child(5)::before {
                    content: "Date:";
                }

                .sv-table tbody tr.sv-data-row td:nth-child(6)::before {
                    content: "Status:";
                }

                /* Actions footer */
                .sv-table tbody tr.sv-data-row td:nth-child(7) {
                    display: flex;
                    justify-content: flex-end;
                    padding-top: 0.625rem;
                    margin-top: 0.5rem;
                    border-top: 1px solid var(--border-light);
                }

                .sv-table tbody tr:not(.sv-data-row) {
                    display: block;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                }

                .sv-table tbody tr:not(.sv-data-row) td {
                    display: block;
                    border: none;
                    padding: 0;
                }

                .sv-pagination-wrap {
                    flex-direction: column;
                    align-items: center;
                    gap: 0.625rem;
                    padding: 0.75rem 0;
                    border-top: none;
                    background: transparent;
                }

                .sv-pagination-info {
                    font-size: 0.75rem;
                    text-align: center;
                }
            }

            @media (max-width: 480px) {
                .sv-page-content {
                    padding: 0.75rem 0.5rem 1rem;
                }

                .sv-page-btn {
                    min-width: 1.75rem;
                    height: 1.75rem;
                    font-size: 0.75rem;
                }
            }
        </style>

        <?php
        $totalRows    = !empty($services) ? count($services) : 0;
        $doneCount    = 0;
        $pendingCount = 0;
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
        if (!empty($services)) {
            foreach ($services as $s) {
                $isDone = ((string)($s->status ?? 0) === '1' || strtolower((string)($s->status ?? '')) === 'done');
                $isDone ? $doneCount++ : $pendingCount++;
            }
        }
        $avatarColors = ['violet', 'teal', 'rose', 'amber', 'blue', 'emerald', 'sky', 'pink'];
        ?>

        <div class="sv-page">
            <div class="sv-page-content">

                <!-- Page Header -->
                <div class="sv-page-header">
                    <div class="sv-page-header-left">
                        <h1>Services</h1>
                        <p>Track and manage customer service schedules and history</p>
                    </div>
                    <div class="sv-page-header-right">
                        <a href="<?= site_url('admin/service/add') ?>" class="sv-btn sv-btn-primary">
                            <i class="bx bx-plus"></i> Add Service
                        </a>
                    </div>
                </div>

                <!-- Toolbar -->
                <div class="sv-toolbar">
                    <div class="sv-toolbar-left">

                        <!-- Search -->
                        <div class="sv-search">
                            <input type="text" id="svSearchInput" placeholder="Search name, mobile, product...">
                            <i class="bx bx-search search-icon"></i>
                        </div>

                        <!-- Desktop: Month · Status · Show inline -->
                        <div class="sv-desktop-row" style="display:flex; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                            <div class="sv-per-page">
                                <span>Month</span>
                                <select id="svMonthFilter" class="sv-select">
                                    <?php foreach ($monthOptions as $num => $label): ?>
                                        <option value="<?= $num ?>" <?= $num === $currentMonth ? 'selected' : '' ?>>
                                            <?= $label ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- STATUS DROPDOWN (replaces the old All/Pending/Done tabs) -->
                            <div class="sv-per-page">
                                <span>Status</span>
                                <select id="svStatusFilter" class="sv-select">
                                    <option value="all">All (<?= $totalRows ?>)</option>
                                    <option value="pending">Pending (<?= $pendingCount ?>)</option>
                                    <option value="done">Done (<?= $doneCount ?>)</option>
                                </select>
                            </div>

                            <div class="sv-per-page">
                                <span>Show</span>
                                <select id="svPerPage" class="sv-select">
                                    <option value="15" selected>15</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="all">All</option>
                                </select>
                            </div>
                        </div>

                        <!-- Mobile: Month + Status on one row, Show on next -->
                        <div class="sv-mobile-row" style="display:none;">
                            <div class="sv-per-page" style="flex:1;">
                                <span>Month</span>
                                <select id="svMonthFilterMob" class="sv-select">
                                    <?php foreach ($monthOptions as $num => $label): ?>
                                        <option value="<?= $num ?>" <?= $num === $currentMonth ? 'selected' : '' ?>>
                                            <?= $label ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="sv-per-page" style="flex:1;">
                                <span>Status</span>
                                <select id="svStatusFilterMob" class="sv-select">
                                    <option value="all">All (<?= $totalRows ?>)</option>
                                    <option value="pending">Pending (<?= $pendingCount ?>)</option>
                                    <option value="done">Done (<?= $doneCount ?>)</option>
                                </select>
                            </div>
                        </div>
                        <div class="sv-mobile-show" style="display:none;">
                            <div class="sv-per-page">
                                <span>Show</span>
                                <select id="svPerPageMob" class="sv-select">
                                    <option value="15" selected>15</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="all">All</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="sv-toolbar-right">
                        <span class="sv-btn sv-btn-secondary sv-btn-sm sv-records-pill">
                            <i class="bx bx-list-ul"></i>
                            <span id="svToolbarCount"><?= $totalRows ?></span> records
                        </span>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="sv-table-card">
                    <div class="sv-table-wrap" id="svTableView">
                        <table class="sv-table" id="svTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Service No.</th>
                                    <th>Service Date</th>
                                    <th>Status</th>
                                    <th style="text-align:center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="svTableBody">
                                <?php if (!empty($services)): ?>
                                    <?php foreach ($services as $index => $s):
                                        $isDone      = ((string)($s->status ?? 0) === '1' || strtolower((string)($s->status ?? '')) === 'done');
                                        $statusClass = $isDone ? 'done' : 'pending';
                                        $statusLabel = $isDone ? 'Done' : 'Pending';
                                        $monthValue  = !empty($s->service_date) ? (int) date('n', strtotime($s->service_date)) : 0;
                                        $initials    = strtoupper(substr(trim($s->customer_name ?? 'CU'), 0, 2));
                                        $colorClass  = $avatarColors[$index % count($avatarColors)];
                                    ?>
                                        <tr class="sv-data-row"
                                            data-status="<?= $statusClass ?>"
                                            data-month="<?= $monthValue ?>">

                                            <td><span class="sv-row-num"></span></td>

                                            <td>
                                                <div class="sv-customer-cell">
                                                    <div class="sv-avatar <?= $colorClass ?>"><?= htmlspecialchars($initials) ?></div>
                                                    <div>
                                                        <span class="sv-customer-name"><?= htmlspecialchars($s->customer_name ?? ('Customer #' . ($s->customer_id ?? ''))) ?></span>
                                                        <span class="sv-customer-mobile">
                                                            <i class="bx bx-phone"></i>
                                                            <?= htmlspecialchars($s->customer_mobile ?? '-') ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="sv-product-cell">
                                                    <div class="sv-product-ico"><i class="bx bx-devices"></i></div>
                                                    <span class="sv-product-name"><?= htmlspecialchars($s->product_name ?? '-') ?></span>
                                                </div>
                                            </td>

                                            <td>
                                                <span class="sv-svc-num">
                                                    <i class="bx bx-hash"></i>
                                                    <?= isset($s->service_number) ? (int) $s->service_number : '-' ?>
                                                </span>
                                            </td>

                                            <td>
                                                <div class="sv-date">
                                                    <i class="bx bx-calendar"></i>
                                                    <?= !empty($s->service_date) ? date('d M Y', strtotime($s->service_date)) : '—' ?>
                                                </div>
                                            </td>

                                            <td>
                                                <span class="sv-badge <?= $statusClass ?>">
                                                    <i class="bx <?= $isDone ? 'bx-check-circle' : 'bx-time-five' ?>"></i>
                                                    <?= $statusLabel ?>
                                                </span>
                                            </td>

                                            <td>
                                                <div class="sv-actions">
                                                    <a href="<?= site_url('admin/service/view/' . $s->id) ?>" class="sv-act-btn" title="View">
                                                        <i class="bx bx-show"></i> View
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr class="sv-empty-row">
                                        <td colspan="7">
                                            <div class="sv-empty">
                                                <i class="bx bx-wrench"></i>
                                                <h4>No Services Found</h4>
                                                <p>Service records will appear here once services are scheduled.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="sv-no-results" id="svNoResults" style="display:none;">
                        <i class="bx bx-search-alt"></i>
                        No services match your search or filter.
                    </div>

                    <div class="sv-pagination-wrap" id="svPaginationWrap" style="display:none;">
                        <div class="sv-pagination-info" id="svPaginationInfo"></div>
                        <div class="sv-pagination" id="svPagination"></div>
                    </div>
                </div>

            </div>
        </div>

        <script>
            (function() {
                /* ── State ── */
                let currentPage = 1;
                let currentFilter = 'all';
                let currentMonth = '<?= $currentMonth ?>';
                let searchQuery = '';

                /* ── Element references ── */
                const allRows = Array.from(document.querySelectorAll('.sv-data-row'));

                // Desktop controls
                const perPageSel = document.getElementById('svPerPage');
                const monthSel = document.getElementById('svMonthFilter');
                const statusSel = document.getElementById('svStatusFilter');

                // Mobile controls
                const perPageMobSel = document.getElementById('svPerPageMob');
                const monthMobSel = document.getElementById('svMonthFilterMob');
                const statusMobSel = document.getElementById('svStatusFilterMob');

                const searchInput = document.getElementById('svSearchInput');
                const noResults = document.getElementById('svNoResults');
                const toolbarCount = document.getElementById('svToolbarCount');
                const paginationWrap = document.getElementById('svPaginationWrap');
                const paginationInfo = document.getElementById('svPaginationInfo');
                const paginationDiv = document.getElementById('svPagination');
                const tableView = document.getElementById('svTableView');

                /* ── Responsive show/hide ── */
                function applyLayout() {
                    const isMobile = window.innerWidth <= 768;
                    document.querySelector('.sv-desktop-row').style.display = isMobile ? 'none' : 'flex';
                    document.querySelector('.sv-mobile-row').style.display = isMobile ? 'flex' : 'none';
                    document.querySelector('.sv-mobile-show').style.display = isMobile ? 'block' : 'none';
                }
                applyLayout();
                window.addEventListener('resize', applyLayout);

                /* ── Helpers ── */
                function getPerPage() {
                    const isMobile = window.innerWidth <= 768;
                    const val = isMobile ? (perPageMobSel ? perPageMobSel.value : '15') : (perPageSel ? perPageSel.value : '15');
                    return val === 'all' ? 99999 : parseInt(val);
                }

                function syncDesktopToMobile() {
                    if (monthMobSel) monthMobSel.value = monthSel.value;
                    if (statusMobSel) statusMobSel.value = statusSel.value;
                }

                function syncMobileToDesktop() {
                    if (monthSel) monthSel.value = monthMobSel.value;
                    if (statusSel) statusSel.value = statusMobSel.value;
                }

                function getFilteredRows() {
                    return allRows.filter(row => {
                        const status = row.getAttribute('data-status');
                        const rowMonth = row.getAttribute('data-month');
                        const text = row.textContent.toLowerCase();
                        const matchFilter = currentFilter === 'all' || status === currentFilter;
                        const matchMonth = !currentMonth || rowMonth === currentMonth;
                        const matchSearch = !searchQuery || text.includes(searchQuery);
                        return matchFilter && matchMonth && matchSearch;
                    });
                }

                /* ── Render ── */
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

                    // Hide all, show page slice + number them
                    allRows.forEach(r => r.style.display = 'none');
                    pageRows.forEach((row, i) => {
                        row.style.display = '';
                        const numEl = row.querySelector('.sv-row-num');
                        if (numEl) numEl.textContent = start + i + 1;
                    });

                    toolbarCount.textContent = total;
                    noResults.style.display = total === 0 ? 'block' : 'none';
                    tableView.style.display = total === 0 ? 'none' : '';

                    paginationWrap.style.display = total > 0 ? '' : 'none';

                    const showStart = total > 0 ? start + 1 : 0;
                    paginationInfo.innerHTML =
                        'Showing <strong>' + showStart + '</strong> to <strong>' + end + '</strong> of <strong>' + total + '</strong> services';

                    buildPagination(totalPages);
                }

                function buildPagination(totalPages) {
                    paginationDiv.innerHTML = '';
                    if (totalPages <= 1) return;

                    addPageBtn('<i class="bx bx-chevron-left"></i>', currentPage > 1 ? currentPage - 1 : null);

                    let pages = [];
                    if (totalPages <= 7) {
                        for (let i = 1; i <= totalPages; i++) pages.push(i);
                    } else {
                        pages.push(1);
                        if (currentPage > 3) pages.push('...');
                        let rs = Math.max(2, currentPage - 1);
                        let re = Math.min(totalPages - 1, currentPage + 1);
                        if (currentPage <= 3) re = Math.min(4, totalPages - 1);
                        if (currentPage >= totalPages - 2) rs = Math.max(totalPages - 3, 2);
                        for (let i = rs; i <= re; i++) pages.push(i);
                        if (currentPage < totalPages - 2) pages.push('...');
                        pages.push(totalPages);
                    }

                    pages.forEach(p => {
                        if (p === '...') {
                            const dots = document.createElement('span');
                            dots.className = 'sv-page-btn disabled';
                            dots.textContent = '…';
                            paginationDiv.appendChild(dots);
                        } else {
                            addPageBtn(p, p, p === currentPage);
                        }
                    });

                    addPageBtn('<i class="bx bx-chevron-right"></i>', currentPage < totalPages ? currentPage + 1 : null);
                }

                function addPageBtn(label, page, isActive) {
                    const btn = document.createElement('button');
                    btn.className = 'sv-page-btn' + (isActive ? ' active' : '') + (!page ? ' disabled' : '');
                    btn.innerHTML = label;
                    if (page && !isActive) {
                        btn.onclick = function() {
                            currentPage = page;
                            render();
                            document.querySelector('.sv-table-card').scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        };
                    }
                    paginationDiv.appendChild(btn);
                }

                /* ── Event Listeners ── */

                // Search
                searchInput.addEventListener('input', function() {
                    searchQuery = this.value.toLowerCase().trim();
                    currentPage = 1;
                    render();
                });

                // Desktop: Per page
                if (perPageSel) perPageSel.addEventListener('change', function() {
                    currentPage = 1;
                    render();
                });

                // Desktop: Month
                if (monthSel) monthSel.addEventListener('change', function() {
                    currentMonth = this.value;
                    syncDesktopToMobile();
                    currentPage = 1;
                    render();
                });

                // Desktop: Status
                if (statusSel) statusSel.addEventListener('change', function() {
                    currentFilter = this.value;
                    syncDesktopToMobile();
                    currentPage = 1;
                    render();
                });

                // Mobile: Per page
                if (perPageMobSel) perPageMobSel.addEventListener('change', function() {
                    currentPage = 1;
                    render();
                });

                // Mobile: Month
                if (monthMobSel) monthMobSel.addEventListener('change', function() {
                    currentMonth = this.value;
                    syncMobileToDesktop();
                    currentPage = 1;
                    render();
                });

                // Mobile: Status
                if (statusMobSel) statusMobSel.addEventListener('change', function() {
                    currentFilter = this.value;
                    syncMobileToDesktop();
                    currentPage = 1;
                    render();
                });

                // Keyboard navigation
                document.addEventListener('keydown', function(e) {
                    if (document.activeElement === searchInput) return;
                    const total = getFilteredRows().length;
                    const totalPages = Math.max(1, Math.ceil(total / getPerPage()));
                    if (e.key === 'ArrowLeft' && currentPage > 1) {
                        currentPage--;
                        render();
                    }
                    if (e.key === 'ArrowRight' && currentPage < totalPages) {
                        currentPage++;
                        render();
                    }
                });

                /* ── Init ── */
                render();
            })();
        </script>
    </div>
</div>