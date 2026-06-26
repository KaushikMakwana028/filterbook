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
                flex-wrap: wrap;
            }

            .cl-toolbar-right {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .cl-search-box {
                position: relative;
                max-width: 300px;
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

            /* ── Status dropdown ── */
            .cl-status-select {
                padding: 0.575rem 2.25rem 0.575rem 0.875rem !important;
                border: 1px solid var(--border) !important;
                border-radius: var(--radius) !important;
                font-size: 0.875rem !important;
                font-weight: 500 !important;
                font-family: inherit !important;
                color: var(--text) !important;
                background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 12px center !important;
                background-size: 12px 12px !important;
                appearance: none !important;
                -webkit-appearance: none !important;
                cursor: pointer !important;
                outline: none !important;
                transition: var(--transition) !important;
            }

            .cl-status-select:focus {
                border-color: var(--primary) !important;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12) !important;
            }

            /* ── Per page ── */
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
                padding: 0.75rem 1rem;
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
                padding: 0.875rem 1rem;
                font-size: 0.875rem;
                vertical-align: middle;
            }

            /* ─────────────────────────────
   Index Column
──────────────────────────── */

            .cl-index-cell {
                width: 60px;
                text-align: center;
                font-size: 0.9rem;
                font-weight: 700;
                color: var(--text-secondary);
            }

            /* ── Customer Name cell ── */
            .cl-name-cell {
                font-weight: 600;
                color: var(--text);
                font-size: 0.9rem;
                white-space: nowrap;
            }

            /* ── Mobile cell ── */
            .cl-mobile-cell {
                display: flex;
                align-items: center;
                gap: 0.4rem;
                color: var(--text-secondary);
                font-weight: 500;
                white-space: nowrap;
            }

            .cl-mobile-cell i {
                color: var(--text-muted);
                font-size: 0.8rem;
            }

            /* ── Product cell ── */
            .cl-product-cell {
                display: flex;
                align-items: center;
                gap: 0.7rem;
            }

            .cl-product-icon {
                width: 2.125rem;
                height: 2.125rem;
                border-radius: var(--radius);
                background: var(--primary-light);
                color: var(--primary);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.875rem;
                flex-shrink: 0;
            }

            .cl-product-name {
                font-weight: 600;
                color: var(--text);
                font-size: 0.875rem;
            }

            .cl-product-model {
                font-size: 0.75rem;
                color: var(--text-muted);
                margin-top: 0.1rem;
            }

            /* ── Date cell (start/end) ── */
            .cl-date-cell {
                font-size: 0.85rem;
                font-weight: 500;
                color: var(--text);
                white-space: nowrap;
            }

            .cl-date-sub {
                font-size: 0.72rem;
                color: var(--text-muted);
                margin-top: 0.1rem;
            }

            /* ── Days left cell ── */
            .cl-days-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.3rem;
                font-size: 0.775rem;
                font-weight: 600;
                padding: 0.25rem 0.65rem;
                border-radius: 999px;
                white-space: nowrap;
            }

            .cl-days-badge.safe {
                background: var(--success-bg);
                color: var(--success);
            }

            .cl-days-badge.warn {
                background: var(--warning-bg);
                color: var(--warning);
            }

            .cl-days-badge.critical {
                background: var(--danger-bg);
                color: var(--danger);
            }

            /* ── Value cell ── */
            .cl-value-amount {
                font-weight: 700;
                color: var(--text);
                font-size: 0.95rem;
                white-space: nowrap;
            }

            .cl-value-sub {
                font-size: 0.72rem;
                color: var(--text-muted);
                margin-top: 0.1rem;
            }

            /* ── Status badge ── */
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

            .cl-badge-success {
                background: var(--success-bg);
                color: var(--success);
            }

            .cl-badge-success .cl-badge-dot {
                background: var(--success);
            }

            .cl-badge-danger {
                background: var(--danger-bg);
                color: var(--danger);
            }

            .cl-badge-danger .cl-badge-dot {
                background: var(--danger);
            }

            [data-theme="dark"] .cl-badge-success {
                background: rgba(5, 150, 105, 0.16);
                color: #34d399;
            }

            [data-theme="dark"] .cl-badge-danger {
                background: rgba(220, 38, 38, 0.18);
                color: #f87171;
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

            .cl-action-btn.renew:hover {
                background: var(--success-bg);
                color: var(--success);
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

            [data-theme="dark"] .cl-action-btn.renew:hover {
                background: rgba(5, 150, 105, 0.16);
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

                .cl-toolbar-right {
                    justify-content: space-between;
                    flex-wrap: wrap;
                }

                /* On mobile: status dropdown + per page side by side */
                .cl-mobile-toolbar-row {
                    display: flex;
                    gap: 0.625rem;
                    align-items: center;
                    width: 100%;
                }

                .cl-status-select {
                    flex: 1;
                }

                .cl-per-page {
                    justify-content: space-between;
                    flex: 1;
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

                /* Mobile card layout — columns:
                   1=Name · 2=Mobile · 3=Product · 4=Start · 5=End · 6=Days · 7=Value · 8=Status · 9=Actions */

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

                /* Hide index on mobile */
                .cl-table tbody tr.cl-data-row td:nth-child(1) {
                    display: none;
                }


                /* Customer name — top of card, full width */
                .cl-table tbody tr.cl-data-row td:nth-child(2) {
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                    padding-bottom: 0.5rem;
                    border-bottom: 1px solid var(--border-light);
                    margin-bottom: 0.5rem;
                }

                /* Mobile — shown right after name on same row */
                .cl-table tbody tr.cl-data-row td:nth-child(3) {
                    display: flex;
                    align-items: center;
                    padding-bottom: 0.625rem;
                    border-bottom: 1px solid var(--border-light);
                    margin-bottom: 0.5rem;
                }

                /* Product, Start, End, Days, Value — label rows */
                .cl-table tbody tr.cl-data-row td:nth-child(4),
                .cl-table tbody tr.cl-data-row td:nth-child(5),
                .cl-table tbody tr.cl-data-row td:nth-child(6),
                .cl-table tbody tr.cl-data-row td:nth-child(7),
                .cl-table tbody tr.cl-data-row td:nth-child(8) {
                    display: flex;
                    align-items: flex-start;
                    gap: 0.5rem;
                    padding: 0.25rem 0;
                }

                .cl-table tbody tr.cl-data-row td:nth-child(4)::before,
                .cl-table tbody tr.cl-data-row td:nth-child(5)::before,
                .cl-table tbody tr.cl-data-row td:nth-child(6)::before,
                .cl-table tbody tr.cl-data-row td:nth-child(7)::before,
                .cl-table tbody tr.cl-data-row td:nth-child(8)::before {
                    font-size: 0.7rem;
                    font-weight: 600;
                    color: var(--text-muted);
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                    white-space: nowrap;
                    min-width: 72px;
                    margin-top: 2px;
                }

                .cl-table tbody tr.cl-data-row td:nth-child(4)::before {
                    content: "Product:";
                }

                .cl-table tbody tr.cl-data-row td:nth-child(5)::before {
                    content: "Start:";
                }

                .cl-table tbody tr.cl-data-row td:nth-child(6)::before {
                    content: "End:";
                }

                .cl-table tbody tr.cl-data-row td:nth-child(7)::before {
                    content: "Days Left:";
                }

                .cl-table tbody tr.cl-data-row td:nth-child(8)::before {
                    content: "Value:";
                }

                /* Status */
                .cl-table tbody tr.cl-data-row td:nth-child(9) {
                    display: flex;
                    padding: 0.5rem 0 0.3rem;
                }

                /* Actions */
                .cl-table tbody tr.cl-data-row td:nth-child(10) {
                    display: flex;
                    justify-content: flex-end;
                    padding-top: 0.625rem;
                    margin-top: 0.5rem;
                    border-top: 1px solid var(--border-light);
                }

                /* Empty state row */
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

                /* Hide desktop-only mobile-toolbar-row wrapper */
                .cl-desktop-toolbar-row {
                    display: none !important;
                }

                .cl-mobile-toolbar-row {
                    display: flex !important;
                }
            }

            @media (min-width: 769px) {
                .cl-mobile-toolbar-row {
                    display: none !important;
                }

                .cl-desktop-toolbar-row {
                    display: flex !important;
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
        $today = strtotime(date('Y-m-d'));
        $totalAmcs = !empty($amcs) ? count($amcs) : 0;
        ?>

        <div class="cl-page">
            <div class="cl-page-content">

                <!-- Flash messages -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="cl-badge cl-badge-success" style="margin-bottom:1rem; padding:0.6rem 1rem; border-radius:8px; display:flex;">
                        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($this->session->flashdata('success')) ?>
                    </div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="cl-badge cl-badge-danger" style="margin-bottom:1rem; padding:0.6rem 1rem; border-radius:8px; display:flex;">
                        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($this->session->flashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <!-- Page Header -->
                <div class="cl-page-header">
                    <div class="cl-page-header-left">
                        <h1>AMC Management</h1>
                        <p>Manage and view all your annual maintenance contracts</p>
                    </div>
                    <div class="cl-page-header-right">
                        <a href="<?= site_url('admin/amc/add') ?>" class="cl-btn cl-btn-primary">
                            <i class="fas fa-plus"></i> Create Contract
                        </a>
                    </div>
                </div>

                <!-- Toolbar -->
                <div class="cl-toolbar">
                    <div class="cl-toolbar-left">
                        <!-- Search -->
                        <div class="cl-search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search client, mobile, product..." id="amcSearchInput" onkeyup="amcSearch()">
                        </div>

                        <!-- Desktop: Status dropdown + Per page inline -->
                        <div class="cl-desktop-toolbar-row" style="display:flex; align-items:center; gap:0.75rem;">
                            <select class="cl-status-select" id="amcStatusSelect" onchange="amcSetStatusFromDropdown()">
                                <option value="">All Contracts</option>
                                <option value="active">Active</option>
                                <option value="expired">Expired</option>
                            </select>
                            <div class="cl-per-page">
                                <span>Show</span>
                                <select id="amcPerPage" onchange="amcResetPagination()">
                                    <option value="10" selected>10</option>
                                    <option value="15">15</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                        </div>

                        <!-- Mobile: Status + Per page on same row -->
                        <div class="cl-mobile-toolbar-row" style="display:none;">
                            <select class="cl-status-select" id="amcStatusSelectMobile" onchange="amcSetStatusFromDropdownMobile()">
                                <option value="">All Contracts</option>
                                <option value="active">Active</option>
                                <option value="expired">Expired</option>
                            </select>
                            <div class="cl-per-page">
                                <span>Show</span>
                                <select id="amcPerPageMobile" onchange="amcResetPagination()">
                                    <option value="10" selected>10</option>
                                    <option value="15">15</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="cl-toolbar-right">
                        <span class="cl-btn cl-btn-secondary cl-btn-sm cl-records-pill">
                            <i class="fas fa-file-contract"></i>
                            <span id="amcToolbarCount"><?= $totalAmcs ?></span> records
                        </span>
                    </div>
                </div>

                <!-- Table -->
                <div class="cl-table-card">
                    <div class="cl-table-wrapper">
                        <table class="cl-table">
                            <thead>
                                <tr>
                                    <th style="width:60px; text-align:center;">#</th>

                                    <th class="sorted">Customer <i class="fas fa-arrow-up sort-icon"></i></th>
                                    <th>Mobile <i class="fas fa-sort sort-icon"></i></th>
                                    <th>Product <i class="fas fa-sort sort-icon"></i></th>
                                    <th>Start Date <i class="fas fa-sort sort-icon"></i></th>
                                    <th>End Date <i class="fas fa-sort sort-icon"></i></th>
                                    <th>Days Left <i class="fas fa-sort sort-icon"></i></th>
                                    <th>Value <i class="fas fa-sort sort-icon"></i></th>
                                    <th>Status <i class="fas fa-sort sort-icon"></i></th>
                                    <th style="width:120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="amcTableBody">
                                <?php if (!empty($amcs)): ?>
                                    <?php foreach ($amcs as $index => $amc):
                                        $start_ts  = strtotime($amc->start_date);
                                        $end_ts    = strtotime($amc->end_date);
                                        $is_active = (int)$amc->status === 1 && $end_ts >= $today;
                                        $days_left = floor(($end_ts - $today) / 86400);

                                        $days_class = 'safe';
                                        if (!$is_active)           $days_class = 'critical';
                                        elseif ($days_left <= 30)  $days_class = 'critical';
                                        elseif ($days_left <= 90)  $days_class = 'warn';
                                    ?>
                                        <tr class="cl-data-row" data-status="<?= $is_active ? 'active' : 'expired' ?>">
                                            <!-- Index -->
                                            <td class="cl-index-cell">
                                                <?= $index + 1 ?>
                                            </td>

                                            <!-- 1. Customer Name -->
                                            <td>
                                                <div class="cl-name-cell">
                                                    <?= htmlspecialchars($amc->customer_name) ?>
                                                </div>
                                            </td>

                                            <!-- 2. Mobile -->
                                            <td>
                                                <div class="cl-mobile-cell">
                                                    <i class="fas fa-phone"></i>
                                                    <?= htmlspecialchars($amc->customer_mobile) ?>
                                                </div>
                                            </td>

                                            <!-- 3. Product -->
                                            <td>
                                                <div class="cl-product-cell">
                                                    <div class="cl-product-icon"><i class="fas fa-box"></i></div>
                                                    <div>
                                                        <div class="cl-product-name"><?= htmlspecialchars($amc->product_name) ?></div>
                                                        <!-- <div class="cl-product-model"><?= $amc->product_modal ?: 'N/A' ?></div> -->
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- 4. Start Date -->
                                            <td>
                                                <div class="cl-date-cell">
                                                    <?= date('d M, Y', $start_ts) ?>
                                                </div>
                                            </td>

                                            <!-- 5. End Date -->
                                            <td>
                                                <div class="cl-date-cell">
                                                    <?= date('d M, Y', $end_ts) ?>
                                                </div>
                                            </td>

                                            <!-- 6. Days Left -->
                                            <td>
                                                <?php if ($is_active): ?>
                                                    <span class="cl-days-badge <?= $days_class ?>">
                                                        <i class="fas fa-clock"></i> <?= $days_left ?> days
                                                    </span>
                                                <?php else: ?>
                                                    <span class="cl-days-badge critical">
                                                        <i class="fas fa-times-circle"></i> <?= abs($days_left) ?>d ago
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- 7. Value -->
                                            <td>
                                                <div class="cl-value-amount">₹<?= number_format($amc->amc_amount, 0) ?></div>
                                                <div class="cl-value-sub">per year</div>
                                            </td>

                                            <!-- 8. Status -->
                                            <td>
                                                <span class="cl-badge <?= $is_active ? 'cl-badge-success' : 'cl-badge-danger' ?>">
                                                    <span class="cl-badge-dot"></span>
                                                    <?= $is_active ? 'Active' : 'Expired' ?>
                                                </span>
                                            </td>

                                            <!-- 9. Actions -->
                                            <td>
                                                <div class="cl-actions-cell">
                                                    <a href="<?= site_url('admin/amc/view/' . $amc->id) ?>" class="cl-action-btn view" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="<?= site_url('admin/amc/edit/' . $amc->id) ?>" class="cl-action-btn edit" title="Edit">
                                                        <i class="fas fa-pen"></i>
                                                    </a>
                                                    <?php if (!$is_active): ?>
                                                        <a href="<?= site_url('admin/amc/renew/' . $amc->id) ?>" class="cl-action-btn renew" title="Renew">
                                                            <i class="fas fa-rotate-right"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <a href="<?= site_url('admin/amc/delete/' . $amc->id) ?>" class="cl-action-btn delete" title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this contract?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>

                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10">
                                            <div class="cl-empty-state">
                                                <div class="cl-empty-icon"><i class="fas fa-file-contract"></i></div>
                                                <div class="cl-empty-title">No AMC contracts yet</div>
                                                <div class="cl-empty-text">Start by creating a new annual maintenance contract.</div>
                                                <a href="<?= site_url('admin/amc/add') ?>" class="cl-btn cl-btn-primary">
                                                    <i class="fas fa-plus"></i> Create First Contract
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- No Results -->
                    <div class="cl-no-results" id="amcNoResults">
                        <i class="fas fa-search"></i>
                        No contracts match your search.
                    </div>

                    <!-- Footer / Pagination -->
                    <?php if (!empty($amcs)): ?>
                        <div class="cl-table-footer" id="amcPaginationWrap">
                            <div class="cl-table-info" id="amcPaginationInfo">
                                Showing <strong>1</strong> to <strong>10</strong> of <strong><?= $totalAmcs ?></strong> contracts
                            </div>
                            <div class="cl-pagination" id="amcPagination"></div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        <script>
            let amcCurrentPage = 1;
            let amcStatusFilter = '';

            function amcGetPerPage() {
                // Use whichever per-page select is visible
                const desktop = document.getElementById('amcPerPage');
                const mobile = document.getElementById('amcPerPageMobile');
                const el = (desktop && desktop.offsetParent !== null) ? desktop : mobile;
                return el ? parseInt(el.value, 10) : 10;
            }

            function amcSetStatusFromDropdown() {
                const sel = document.getElementById('amcStatusSelect');
                amcStatusFilter = sel ? sel.value : '';
                // Sync mobile
                const mob = document.getElementById('amcStatusSelectMobile');
                if (mob) mob.value = amcStatusFilter;
                amcCurrentPage = 1;
                amcPaginate();
            }

            function amcSetStatusFromDropdownMobile() {
                const sel = document.getElementById('amcStatusSelectMobile');
                amcStatusFilter = sel ? sel.value : '';
                // Sync desktop
                const desk = document.getElementById('amcStatusSelect');
                if (desk) desk.value = amcStatusFilter;
                amcCurrentPage = 1;
                amcPaginate();
            }

            function amcGetVisibleRows() {
                const searchEl = document.getElementById('amcSearchInput');
                const query = searchEl ? searchEl.value.toLowerCase().trim() : '';
                const allRows = Array.from(document.querySelectorAll('.cl-data-row'));
                const visible = allRows.filter(row => {
                    const textOk = !query || row.textContent.toLowerCase().includes(query);
                    const statusOk = !amcStatusFilter || row.getAttribute('data-status') === amcStatusFilter;
                    return textOk && statusOk;
                });
                return {
                    allRows,
                    visible,
                    query
                };
            }

            function amcSearch() {
                amcCurrentPage = 1;
                amcPaginate();
            }

            function amcResetPagination() {
                amcCurrentPage = 1;
                amcPaginate();
            }

            function amcPaginate() {
                const perPage = amcGetPerPage();
                const {
                    allRows,
                    visible,
                    query
                } = amcGetVisibleRows();
                const total = visible.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));

                if (amcCurrentPage > totalPages) amcCurrentPage = totalPages;

                allRows.forEach(row => row.style.display = 'none');

                const start = (amcCurrentPage - 1) * perPage;
                const end = start + perPage;
                visible.forEach((row, i) => {
                    row.style.display = (i >= start && i < end) ? '' : 'none';
                });

                const noResults = document.getElementById('amcNoResults');
                if (noResults) noResults.style.display = (total === 0 && (query || amcStatusFilter)) ? 'block' : 'none';

                const toolbarCount = document.getElementById('amcToolbarCount');
                if (toolbarCount) toolbarCount.textContent = total;

                const info = document.getElementById('amcPaginationInfo');
                if (info) {
                    const showStart = total > 0 ? start + 1 : 0;
                    const showEnd = Math.min(end, total);
                    info.innerHTML = `Showing <strong>${showStart}</strong> to <strong>${showEnd}</strong> of <strong>${total}</strong> contracts`;
                }

                const pagDiv = document.getElementById('amcPagination');
                if (!pagDiv) return;
                pagDiv.innerHTML = '';
                if (totalPages <= 1) return;

                const makeBtn = (label, page, disabled, active) => {
                    const btn = document.createElement('button');
                    btn.className = 'cl-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
                    btn.innerHTML = label;
                    if (!disabled) {
                        btn.onclick = () => {
                            amcCurrentPage = page;
                            amcPaginate();
                        };
                    }
                    return btn;
                };

                pagDiv.appendChild(makeBtn('<i class="fas fa-chevron-left" style="font-size:10px;"></i>', amcCurrentPage - 1, amcCurrentPage === 1, false));

                for (let i = 1; i <= totalPages; i++) {
                    if (totalPages > 7 && i > 2 && i < totalPages - 1 && Math.abs(i - amcCurrentPage) > 1) {
                        if (i === 3 || i === totalPages - 2) {
                            const ell = document.createElement('span');
                            ell.className = 'cl-page-btn disabled';
                            ell.textContent = '…';
                            ell.style.cursor = 'default';
                            pagDiv.appendChild(ell);
                        }
                        continue;
                    }
                    pagDiv.appendChild(makeBtn(i, i, false, i === amcCurrentPage));
                }

                pagDiv.appendChild(makeBtn('<i class="fas fa-chevron-right" style="font-size:10px;"></i>', amcCurrentPage + 1, amcCurrentPage === totalPages, false));
            }

            document.addEventListener('DOMContentLoaded', amcPaginate);
        </script>