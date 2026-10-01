<div class="page-wrapper">
    <div class="page-content">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

            .ct-wrap {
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

            [data-theme="dark"] .ct-wrap {
                --text: var(--text-primary);
                --text-secondary: #94a3b8;
                --text-muted: #64748b;
                --border: var(--border-color);
                --border-light: rgba(255, 255, 255, 0.06);
                --bg: var(--bg-tertiary);
                --white: var(--bg-secondary);
            }

            .ct-wrap,
            .ct-wrap *,
            .ct-wrap *::before,
            .ct-wrap *::after {
                box-sizing: border-box;
            }

            .ct-wrap {
                font-family: 'Inter', -apple-system, sans-serif;
                color: var(--text);
                line-height: 1.5;
            }

            .ct-card {
                background: var(--bg);
                border-radius: 16px;
                padding: 1.25rem 1.25rem 1.5rem;
                border: none;
                margin-bottom: 20px;
            }

            /* ── Page Header ── */
            .ct-header-section {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1.25rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .ct-header-left h1 {
                font-size: 1.625rem;
                font-weight: 700;
                color: var(--text);
                letter-spacing: -0.02em;
                margin: 0;
            }

            .ct-header-left p {
                color: var(--text-secondary);
                font-size: 0.875rem;
                margin: 0.25rem 0 0;
            }

            /* ── Toolbar ── */
            .ct-toolbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1rem;
                flex-wrap: wrap;
            }

            .ct-toolbar-left {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                flex: 1;
            }

            .ct-toolbar-right {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .ct-search {
                position: relative;
                max-width: 320px;
                flex: 1;
            }

            .ct-search input {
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

            .ct-search input:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
            }

            .ct-search input::placeholder {
                color: var(--text-muted);
            }

            .ct-search .search-icon {
                position: absolute;
                left: 0.875rem;
                top: 50%;
                transform: translateY(-50%);
                color: var(--text-muted);
                font-size: 0.8125rem;
            }

            .ct-per-page {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 0.8125rem;
                color: var(--text-secondary);
                font-weight: 500;
            }

            .ct-per-page select {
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

            [data-theme="dark"] .ct-per-page select {
                background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 12px center !important;
            }

            .ct-per-page select:focus {
                border-color: var(--primary) !important;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12) !important;
            }

            /* Buttons */
            .ct-add-btn {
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
                background: var(--primary);
                color: var(--white);
                box-shadow: 0 1px 2px rgba(99, 102, 241, 0.3);
            }

            .ct-add-btn:hover {
                background: var(--primary-hover);
                color: var(--white);
                text-decoration: none;
            }

            .ct-toolbar-count {
                border-radius: 999px;
                cursor: default;
                font-weight: 600;
                color: var(--text-secondary);
                background: var(--white);
                border: 1px solid var(--border);
                padding: 0.4rem 0.8rem;
                font-size: 0.8125rem;
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
            }

            /* Table Card */
            .ct-table-card {
                background: var(--white);
                border: 1px solid var(--border);
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow);
                overflow: hidden;
            }

            .ct-table-wrap {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .ct-table {
                width: 100%;
                border-collapse: collapse;
            }

            .ct-table thead {
                background: var(--bg);
                border-bottom: 1px solid var(--border);
            }

            .ct-table thead th {
                padding: 0.75rem 1.25rem;
                text-align: left;
                font-size: 0.72rem;
                font-weight: 600;
                color: var(--text-secondary);
                text-transform: uppercase;
                letter-spacing: 0.06em;
                white-space: nowrap;
            }

            .ct-table tbody tr {
                border-bottom: 1px solid var(--border-light);
                transition: var(--transition);
            }

            .ct-table tbody tr:last-child {
                border-bottom: none;
            }

            .ct-table tbody tr:hover {
                background: var(--bg);
            }

            .ct-table tbody td {
                padding: 1rem 1.25rem;
                font-size: 0.875rem;
                vertical-align: middle;
            }

            /* Row Number */
            .ct-row-num {
                font-weight: 600;
                color: var(--text-secondary);
            }

            /* Category Cell */
            .ct-cat-cell {
                display: flex;
                align-items: center;
                gap: 0.875rem;
            }

            .ct-cat-avatar {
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

            .ct-cat-name {
                font-weight: 600;
                color: var(--text);
                display: block;
                font-size: 0.9375rem;
            }

            .ct-cat-slug {
                font-size: 0.75rem;
                color: var(--text-muted);
                margin-top: 0.125rem;
                display: flex;
                align-items: center;
                gap: 3px;
            }

            /* Product Count */
            .ct-prod-count {
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
                padding: 0.3rem 0.7rem;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 600;
                white-space: nowrap;
                background: var(--info-bg);
                color: var(--info);
            }

            [data-theme="dark"] .ct-prod-count {
                background: rgba(37, 99, 235, 0.16);
                color: #93c5fd;
            }

            /* User Badge */
            .ct-user-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
                padding: 0.3rem 0.7rem;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 600;
                white-space: nowrap;
                background: var(--border-light);
                color: var(--text-secondary);
            }

            /* Date */
            .ct-date {
                display: flex;
                align-items: center;
                gap: 0.4rem;
                color: var(--text-secondary);
                font-weight: 500;
            }

            .ct-date i {
                color: var(--text-muted);
                font-size: 0.8rem;
            }

            /* Actions */
            .ct-actions {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .ct-act-btn {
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

            .ct-act-btn:hover {
                background: var(--bg);
                color: var(--text);
            }

            .ct-act-btn.edit:hover {
                background: var(--primary-light);
                color: var(--primary);
            }

            .ct-act-btn.delete:hover {
                background: var(--danger-bg);
                color: var(--danger);
            }

            [data-theme="dark"] .ct-act-btn.edit:hover {
                background: rgba(99, 102, 241, 0.16);
            }

            [data-theme="dark"] .ct-act-btn.delete:hover {
                background: rgba(220, 38, 38, 0.16);
            }

            /* Alert Messages */
            .ct-alert {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 14px 18px;
                border-radius: 10px;
                margin-bottom: 16px;
                font-size: 13px;
                font-weight: 500;
            }

            .ct-alert i {
                font-size: 20px;
                flex-shrink: 0;
            }

            .ct-alert.success {
                background: var(--success-bg);
                border: 1px solid rgba(5, 150, 105, 0.2);
                color: var(--success);
            }

            .ct-alert.error {
                background: var(--danger-bg);
                border: 1px solid rgba(220, 38, 38, 0.2);
                color: var(--danger);
            }

            .ct-alert .close-alert {
                margin-left: auto;
                background: none;
                border: none;
                cursor: pointer;
                font-size: 18px;
                opacity: 0.5;
                color: inherit;
                padding: 0;
            }

            .ct-alert .close-alert:hover {
                opacity: 1;
            }

            /* Pagination */
            .ct-pagination-wrap {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.875rem 1.25rem;
                border-top: 1px solid var(--border);
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .ct-pagination-info {
                font-size: 0.8125rem;
                color: var(--text-secondary);
            }

            .ct-pagination-info strong {
                color: var(--text);
                font-weight: 600;
            }

            .ct-pagination {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .ct-page-btn {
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

            .ct-page-btn:hover:not(.active):not(.disabled) {
                background: var(--bg);
                border-color: #D1D5DB;
                color: var(--text);
            }

            .ct-page-btn.active {
                background: var(--primary);
                border-color: var(--primary);
                color: var(--white);
            }

            .ct-page-btn.disabled {
                opacity: 0.4;
                cursor: not-allowed;
                pointer-events: none;
            }

            /* Empty state */
            .ct-empty {
                text-align: center;
                padding: 4rem 2rem;
            }

            .ct-empty i {
                font-size: 3rem;
                color: var(--text-muted);
                margin-bottom: 1rem;
                display: block;
            }

            .ct-empty h4 {
                font-size: 1.125rem;
                font-weight: 600;
                color: var(--text);
                margin-bottom: 0.25rem;
            }

            .ct-empty p {
                color: var(--text-secondary);
                font-size: 0.875rem;
                margin-bottom: 1.25rem;
            }

            .ct-empty-btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.625rem 1.25rem;
                border-radius: var(--radius);
                font-size: 0.875rem;
                font-weight: 500;
                cursor: pointer;
                transition: var(--transition);
                text-decoration: none;
                background: var(--primary);
                color: var(--white);
            }

            .ct-empty-btn:hover {
                background: var(--primary-hover);
                color: var(--white);
                text-decoration: none;
            }

            .ct-no-results {
                display: none;
                text-align: center;
                padding: 3rem 2rem;
                color: var(--text-muted);
                font-size: 0.875rem;
                font-weight: 500;
            }

            .ct-no-results i {
                font-size: 1.75rem;
                display: block;
                margin-bottom: 0.5rem;
                color: var(--border);
            }

            /* Delete Modal styling */
            .ct-modal-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.4);
                z-index: 9999;
                align-items: center;
                justify-content: center;
                backdrop-filter: blur(4px);
                padding: 16px;
            }

            .ct-modal-overlay.show {
                display: flex;
            }

            .ct-modal {
                background: var(--white);
                border: 1px solid var(--border);
                border-radius: 16px;
                padding: 32px 28px;
                max-width: 380px;
                width: 90%;
                text-align: center;
                box-shadow: var(--shadow-md);
            }

            .ct-modal-icon {
                width: 64px;
                height: 64px;
                border-radius: 16px;
                background: var(--danger-bg);
                color: var(--danger);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 28px;
                margin: 0 auto 16px;
            }

            .ct-modal h4 {
                font-size: 17px;
                font-weight: 700;
                color: var(--text);
                margin: 0 0 6px;
            }

            .ct-modal p {
                font-size: 13px;
                color: var(--text-secondary);
                margin: 0 0 6px;
            }

            .ct-modal .ct-del-name {
                display: inline-block;
                padding: 4px 14px;
                background: var(--danger-bg);
                border: 1px solid rgba(220, 38, 38, 0.2);
                border-radius: 6px;
                color: var(--danger);
                font-weight: 700;
                font-size: 14px;
                margin-bottom: 16px;
                word-break: break-word;
            }

            .ct-modal-actions {
                display: flex;
                gap: 10px;
                justify-content: center;
            }

            .ct-modal-btn {
                padding: 9px 22px;
                border-radius: 8px;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.15s ease;
                border: none;
                font-family: inherit;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }

            .ct-modal-btn.cancel {
                background: var(--border-light);
                color: var(--text-secondary);
            }

            .ct-modal-btn.confirm {
                background: var(--danger);
                color: var(--white);
            }

            /* ══════════════════════════════════════════
               MOBILE RESPONSIVENESS — TABLE TO CARDS
               ══════════════════════════════════════════ */
            @media (max-width: 768px) {
                .ct-card {
                    padding: 0.875rem 0.75rem 1.25rem;
                }

                .ct-toolbar {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 0.625rem;
                    margin-bottom: 0.875rem;
                }

                .ct-toolbar-left {
                    flex-direction: column;
                    align-items: stretch;
                }

                .ct-search {
                    max-width: 100%;
                }

                .ct-per-page {
                    justify-content: space-between;
                }

                .ct-toolbar-right {
                    justify-content: flex-end;
                }

                .ct-table-card {
                    background: transparent;
                    border: none;
                    box-shadow: none;
                    border-radius: 0;
                }

                .ct-table-wrapper {
                    overflow: visible;
                }

                .ct-table thead {
                    display: none;
                }

                .ct-table,
                .ct-table tbody {
                    display: block;
                    width: 100%;
                }

                /* Each category row becomes a card */
                .ct-table tbody tr.ct-data-row {
                    display: block;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                    padding: 0.875rem 1rem;
                    margin-bottom: 0.625rem;
                    position: relative;
                }

                .ct-table tbody tr.ct-data-row td {
                    display: none;
                    padding: 0;
                    border: none;
                    font-size: 0.875rem;
                }

                /* Columns: 1 # · 2 Category (Name/Slug/Avatar) · 3 Products · 4 Created By · 5 Created Date · 6 Actions */
                .ct-table tbody tr.ct-data-row td:nth-child(2) {
                    display: block;
                    padding-bottom: 0.75rem;
                    border-bottom: 1px solid var(--border-light);
                    margin-bottom: 0.625rem;
                }

                .ct-table tbody tr.ct-data-row td:nth-child(3),
                .ct-table tbody tr.ct-data-row td:nth-child(4),
                .ct-table tbody tr.ct-data-row td:nth-child(5) {
                    display: flex;
                    align-items: flex-start;
                    gap: 0.5rem;
                    padding: 0.2rem 0;
                }

                .ct-table tbody tr.ct-data-row td:nth-child(3)::before,
                .ct-table tbody tr.ct-data-row td:nth-child(4)::before,
                .ct-table tbody tr.ct-data-row td:nth-child(5)::before {
                    font-size: 0.7rem;
                    font-weight: 600;
                    color: var(--text-muted);
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                    white-space: nowrap;
                    min-width: 80px;
                    margin-top: 2px;
                }

                .ct-table tbody tr.ct-data-row td:nth-child(3)::before {
                    content: "Products:";
                }

                .ct-table tbody tr.ct-data-row td:nth-child(4)::before {
                    content: "Created By:";
                }

                .ct-table tbody tr.ct-data-row td:nth-child(5)::before {
                    content: "Date:";
                }

                .ct-table tbody tr.ct-data-row td:nth-child(6) {
                    display: flex;
                    justify-content: flex-end;
                    padding-top: 0.625rem;
                    margin-top: 0.5rem;
                    border-top: 1px solid var(--border-light);
                }

                .ct-table tbody tr:not(.ct-data-row) {
                    display: block;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                }

                .ct-table tbody tr:not(.ct-data-row) td {
                    display: block;
                    border: none;
                    padding: 0;
                }

                .ct-pagination-wrap {
                    flex-direction: column;
                    align-items: center;
                    gap: 0.625rem;
                    padding: 0.75rem 0;
                    border-top: none;
                    background: transparent;
                }

                .ct-pagination-info {
                    font-size: 0.75rem;
                    text-align: center;
                }
            }

            @media (max-width: 480px) {
                .ct-card {
                    padding: 0.75rem 0.5rem 1rem;
                }

                .ct-page-btn {
                    min-width: 1.75rem;
                    height: 1.75rem;
                    font-size: 0.75rem;
                }
            }
        </style>

        <?php
        $totalCategories = !empty($categories) ? count($categories) : 0;
        $avatarColors = [
            '#6366f1',
            '#0d9488',
            '#e11d48',
            '#d97706',
            '#2563eb',
            '#059669',
            '#7c3aed',
            '#db2777'
        ];
        ?>

        <div class="ct-wrap">

            <!-- Page Header -->
            <div class="ct-header-section">
                <div class="ct-header-left">
                    <h1>Categories</h1>
                    <p>Manage and organize product categories</p>
                </div>
            </div>

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="ct-alert success">
                    <i class="bx bx-check-circle"></i>
                    <span><?= $this->session->flashdata('success') ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bx bx-x"></i></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="ct-alert error">
                    <i class="bx bx-error-circle"></i>
                    <span><?= $this->session->flashdata('error') ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bx bx-x"></i></button>
                </div>
            <?php endif; ?>

            <div class="ct-card">
                <div class="ct-toolbar">
                    <div class="ct-toolbar-left">
                        <span class="ct-toolbar-count" id="ctToolbarCount"><i class="bx bx-category"></i> <?= $totalCategories ?> records</span>
                    </div>
                    <div class="ct-toolbar-right">
                        <div class="ct-per-page">
                            <span>Show</span>
                            <select id="ctPerPage">
                                <option value="15" selected>15</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="all">All</option>
                            </select>
                        </div>
                        <div class="ct-search">
                            <input type="text" id="ctSearchInput" placeholder="Search categories...">
                            <i class="bx bx-search search-icon"></i>
                        </div>
                        <a href="<?= base_url('index.php/admin/category/add') ?>" class="ct-add-btn">
                            <i class="bx bx-plus"></i> Add Category
                        </a>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="ct-table-card">
                    <div class="ct-table-wrap" id="ctTableView">
                        <table class="ct-table" id="ctTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Category</th>
                                    <th>Products</th>
                                    <th>Added By</th>
                                    <th>Created</th>
                                    <th style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ctTableBody">
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $index => $row):
                                        $bgColor = $avatarColors[$index % count($avatarColors)];
                                        $initials = strtoupper(substr(trim($row->name), 0, 2));
                                        $slug = url_title($row->name, '-', TRUE);
                                    ?>
                                        <tr class="ct-data-row">
                                            <td><span class="ct-row-num"></span></td>
                                            <td>
                                                <div class="ct-cat-cell">
                                                    <div class="ct-cat-avatar" style="background:<?= $bgColor ?>">
                                                        <?= htmlspecialchars($initials) ?>
                                                    </div>
                                                    <div>
                                                        <span class="ct-cat-name"><?= htmlspecialchars($row->name) ?></span>
                                                        <span class="ct-cat-slug"><i class="bx bx-link-alt"></i> <?= $slug ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="ct-prod-count">
                                                    <i class="bx bx-package"></i> <?= $row->product_count ?> items
                                                </span>
                                            </td>
                                            <td>
                                                <span class="ct-user-badge">
                                                    <i class="bx bx-user"></i> <?= htmlspecialchars($row->user_name ?? 'Unknown') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="ct-date">
                                                    <i class="bx bx-calendar"></i> <?= date('d M Y') ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="ct-actions">
                                                    <a href="<?= base_url('index.php/admin/category/edit/' . $row->id) ?>"
                                                        class="ct-act-btn edit" title="Edit">
                                                        <i class="bx bx-edit-alt"></i>
                                                    </a>
                                                    <button class="ct-act-btn delete ct-delete-trigger" data-id="<?= $row->id ?>"
                                                        data-name="<?= htmlspecialchars($row->name) ?>" title="Delete">
                                                        <i class="bx bx-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6">
                                            <div class="ct-empty">
                                                <i class="bx bx-folder-open"></i>
                                                <h4>No Categories Found</h4>
                                                <p>Get started by creating your first category.</p>
                                                <a href="<?= base_url('index.php/admin/category/add') ?>" class="ct-empty-btn">
                                                    <i class="bx bx-plus"></i> Create Category
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="ct-no-results" id="ctNoResults">
                        <i class="bx bx-search-alt"></i>
                        No categories match your search.
                    </div>

                    <div class="ct-pagination-wrap" id="ctPaginationWrap" style="display:none;">
                        <div class="ct-pagination-info" id="ctPaginationInfo"></div>
                        <div class="ct-pagination" id="ctPagination"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div class="ct-modal-overlay" id="ctDeleteModal">
            <div class="ct-modal">
                <div class="ct-modal-icon"><i class="bx bx-trash"></i></div>
                <h4>Delete Category?</h4>
                <p>You are about to delete</p>
                <div class="ct-del-name" id="ctDeleteName">"Category"</div>
                <p style="font-size:12px;color:#94a3b8;">This action cannot be undone.</p>
                <div class="ct-modal-actions">
                    <button class="ct-modal-btn cancel" onclick="ctCloseDeleteModal()">
                        <i class="bx bx-x"></i> Cancel
                    </button>
                    <a href="#" class="ct-modal-btn confirm" id="ctDeleteConfirm">
                        <i class="bx bx-trash"></i> Delete
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    (function() {
        let currentPage = 1;
        let searchQuery = '';

        const allRows = Array.from(document.querySelectorAll('.ct-data-row'));
        const perPageSelect = document.getElementById('ctPerPage');
        const searchInput = document.getElementById('ctSearchInput');
        const noResults = document.getElementById('ctNoResults');
        const toolbarCount = document.getElementById('ctToolbarCount');
        const paginationWrap = document.getElementById('ctPaginationWrap');
        const paginationInfo = document.getElementById('ctPaginationInfo');
        const paginationDiv = document.getElementById('ctPagination');
        const tableView = document.getElementById('ctTableView');

        if (allRows.length === 0) return;

        function getPerPage() {
            const val = perPageSelect.value;
            return val === 'all' ? 99999 : parseInt(val);
        }

        function getFiltered() {
            return allRows.filter(row => {
                const text = row.textContent.toLowerCase();
                return !searchQuery || text.includes(searchQuery);
            });
        }

        function render() {
            const filtered = getFiltered();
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
                row.querySelector('.ct-row-num').textContent = start + i + 1;
            });

            toolbarCount.textContent = total + ' records';
            noResults.style.display = total === 0 ? 'block' : 'none';
            tableView.style.display = total === 0 ? 'none' : '';
            paginationWrap.style.display = total > 0 ? '' : 'none';

            const showStart = total > 0 ? start + 1 : 0;
            paginationInfo.innerHTML = 'Showing <strong>' + showStart + '</strong> to <strong>' + end + '</strong> of <strong>' + total + '</strong> categories';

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
                    const d = document.createElement('span');
                    d.className = 'ct-page-btn disabled';
                    d.textContent = '...';
                    paginationDiv.appendChild(d);
                } else {
                    addBtn(p, p, p === currentPage ? 'active' : '');
                }
            });

            addBtn('<i class="bx bx-chevron-right"></i>', currentPage < totalPages ? currentPage + 1 : null, 'nav-btn');
        }

        function addBtn(label, page, extraClass) {
            const btn = document.createElement('button');
            btn.className = 'ct-page-btn' + (extraClass ? ' ' + extraClass : '') + (!page ? ' disabled' : '');
            btn.innerHTML = label;
            if (page && extraClass !== 'active') {
                btn.onclick = function() {
                    currentPage = page;
                    render();
                    document.querySelector('.ct-card').scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                };
            }
            paginationDiv.appendChild(btn);
        }

        searchInput.addEventListener('input', function() {
            searchQuery = this.value.toLowerCase().trim();
            currentPage = 1;
            render();
        });

        perPageSelect.addEventListener('change', function() {
            currentPage = 1;
            render();
        });

        // Delete modal
        document.querySelectorAll('.ct-delete-trigger').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                document.getElementById('ctDeleteName').textContent = '"' + name + '"';
                document.getElementById('ctDeleteConfirm').href = '<?= base_url("index.php/admin/category/delete/") ?>' + id;
                document.getElementById('ctDeleteModal').classList.add('show');
            });
        });

        window.ctCloseDeleteModal = function() {
            document.getElementById('ctDeleteModal').classList.remove('show');
        };

        document.getElementById('ctDeleteModal').addEventListener('click', function(e) {
            if (e.target === this) ctCloseDeleteModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') ctCloseDeleteModal();
        });

        render();
    })();
</script>