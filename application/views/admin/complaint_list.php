<div class="page-wrapper">
    <div class="page-content">

        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

            /* ──────────────────────────────────────
               TOKENS
               ────────────────────────────────────── */
            .cp-page {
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

            [data-theme="dark"] .cp-page {
                --text: var(--text-primary);
                --text-secondary: #94a3b8;
                --text-muted: #64748b;
                --border: var(--border-color);
                --border-light: rgba(255, 255, 255, 0.06);
                --bg: var(--bg-tertiary);
                --white: var(--bg-secondary);
            }

            .cp-page,
            .cp-page *,
            .cp-page *::before,
            .cp-page *::after {
                box-sizing: border-box;
            }

            .cp-page {
                font-family: 'Inter', -apple-system, sans-serif;
                color: var(--text);
                line-height: 1.5;
            }

            .cp-page-content {
                background: var(--bg);
                border-radius: 16px;
                padding: 1.25rem 1.25rem 1.5rem;
            }

            /* Apply main background */
            .page-content {
                background-color: var(--bg) !important;
            }

            /* ──────────────────────────────────────
               PAGE HEADER
               ────────────────────────────────────── */
            .cp-page-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 1.25rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .cp-page-header-left h1 {
                font-size: 1.625rem;
                font-weight: 700;
                color: var(--text);
                letter-spacing: -0.02em;
                margin: 0;
            }

            .cp-page-header-left p {
                color: var(--text-secondary);
                font-size: 0.875rem;
                margin: 0.25rem 0 0;
            }

            .cp-page-header-right {
                display: flex;
                gap: 0.75rem;
            }

            /* ──────────────────────────────────────
               BUTTONS
               ────────────────────────────────────── */
            .cp-btn {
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

            .cp-btn-primary {
                background: var(--primary);
                color: var(--white);
                box-shadow: 0 1px 2px rgba(99, 102, 241, 0.3);
            }

            .cp-btn-primary:hover {
                background: var(--primary-hover);
                color: var(--white);
                text-decoration: none;
            }

            .cp-btn-secondary {
                background: var(--white);
                color: var(--text);
                border: 1px solid var(--border);
            }

            .cp-btn-secondary:hover {
                background: var(--bg);
                border-color: #D1D5DB;
                text-decoration: none;
                color: var(--text);
            }

            .cp-btn-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.8125rem;
            }

            .cp-records-pill {
                border-radius: 999px;
                cursor: default;
                font-weight: 600;
                color: var(--text-secondary);
                background: var(--white);
                border: 1px solid var(--border);
            }

            .cp-records-pill i {
                color: var(--primary);
            }

            /* ──────────────────────────────────────
               FLASH ALERTS
               ────────────────────────────────────── */
            .cp-alert {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.875rem 1.25rem;
                border-radius: var(--radius);
                margin-bottom: 1.25rem;
                font-size: 0.875rem;
                font-weight: 500;
            }

            .cp-alert-success {
                background: var(--success-bg);
                color: var(--success);
                border: 1px solid rgba(5, 150, 105, 0.2);
            }

            .cp-alert-danger {
                background: var(--danger-bg);
                color: var(--danger);
                border: 1px solid rgba(220, 38, 38, 0.2);
            }

            /* ──────────────────────────────────────
               TOOLBAR
               ────────────────────────────────────── */
            .cp-toolbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1rem;
                flex-wrap: wrap;
            }

            .cp-toolbar-left {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                flex: 1;
                flex-wrap: wrap;
            }

            .cp-toolbar-right {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .cp-search {
                position: relative;
                max-width: 320px;
                flex: 1;
                min-width: 200px;
            }

            .cp-search input {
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

            .cp-search input:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
            }

            .cp-search input::placeholder {
                color: var(--text-muted);
            }

            .cp-search .search-icon {
                position: absolute;
                left: 0.875rem;
                top: 50%;
                transform: translateY(-50%);
                color: var(--text-muted);
                font-size: 0.8125rem;
            }

            .cp-filter-select,
            .cp-per-page select {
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

            [data-theme="dark"] .cp-filter-select,
            [data-theme="dark"] .cp-per-page select {
                background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 12px center !important;
            }

            .cp-filter-select:focus,
            .cp-per-page select:focus {
                border-color: var(--primary) !important;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12) !important;
            }

            .cp-per-page {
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
            .cp-table-card {
                background: var(--white);
                border: 1px solid var(--border);
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow);
                overflow: hidden;
            }

            .cp-table-wrap {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .cp-table {
                width: 100%;
                border-collapse: collapse;
            }

            .cp-table thead {
                background: var(--bg);
                border-bottom: 1px solid var(--border);
            }

            .cp-table thead th {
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

            .cp-table tbody tr {
                border-bottom: 1px solid var(--border-light);
                transition: var(--transition);
                background: var(--white);
            }

            .cp-table tbody tr:last-child {
                border-bottom: none;
            }

            .cp-table tbody tr:hover {
                background: var(--bg);
            }

            .cp-table tbody td {
                padding: 1rem 1.25rem;
                font-size: 0.875rem;
                vertical-align: middle;
                color: var(--text);
                border: none;
            }

            /* Customer cell */
            .cp-customer-cell {
                display: flex;
                align-items: center;
                gap: 0.875rem;
            }

            .cp-avatar {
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

            .cp-avatar.purple {
                background: linear-gradient(135deg, #818cf8, #6366f1);
            }

            .cp-avatar.teal {
                background: linear-gradient(135deg, #2dd4bf, #0d9488);
            }

            .cp-avatar.rose {
                background: linear-gradient(135deg, #fb7185, #e11d48);
            }

            .cp-avatar.amber {
                background: linear-gradient(135deg, #fbbf24, #d97706);
            }

            .cp-avatar.blue {
                background: linear-gradient(135deg, #60a5fa, #2563eb);
            }

            .cp-avatar.emerald {
                background: linear-gradient(135deg, #34d399, #059669);
            }

            .cp-avatar.violet {
                background: linear-gradient(135deg, #a78bfa, #7c3aed);
            }

            .cp-avatar.cyan {
                background: linear-gradient(135deg, #22d3ee, #0891b2);
            }

            .cp-customer-name {
                font-weight: 600;
                color: var(--text);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 200px;
                display: block;
                font-size: 0.9375rem;
            }

            .cp-customer-meta {
                font-size: 0.75rem;
                color: var(--text-secondary);
                margin-top: 0.125rem;
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .cp-customer-meta i {
                color: var(--text-muted);
            }

            /* Product info */
            .cp-product-name {
                font-weight: 600;
                color: var(--text);
            }

            .cp-product-model {
                font-size: 0.75rem;
                color: var(--text-secondary);
                margin-top: 0.125rem;
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .cp-product-model i {
                color: var(--text-muted);
            }

            /* Issue Badge */
            .cp-issue-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
                padding: 0.3rem 0.7rem;
                border-radius: var(--radius);
                font-size: 0.75rem;
                font-weight: 600;
                background: var(--danger-bg);
                color: var(--danger);
                border: 1px solid rgba(220, 38, 38, 0.1);
            }

            /* Details Box */
            .cp-details-box {
                font-size: 0.8125rem;
                color: var(--text-secondary);
                max-width: 260px;
                overflow: hidden;
                text-overflow: ellipsis;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                line-height: 1.5;
            }

            .cp-details-empty {
                color: var(--text-muted);
                font-style: italic;
                font-size: 0.8125rem;
            }

            /* Status Select dropdown inside table */
            .cp-status-select {
                min-width: 110px;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 700;
                padding: 0.35rem 1.75rem 0.35rem 0.75rem !important;
                border: 1px solid transparent !important;
                cursor: pointer;
                font-family: inherit;
                appearance: none !important;
                -webkit-appearance: none !important;
                -moz-appearance: none !important;
                background-repeat: no-repeat !important;
                background-position: right 8px center !important;
                outline: none !important;
            }

            .cp-status-pending {
                background-color: var(--warning-bg) !important;
                color: var(--warning) !important;
                border-color: rgba(217, 119, 6, 0.3) !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23D97706' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
            }

            .cp-status-approved {
                background-color: var(--success-bg) !important;
                color: var(--success) !important;
                border-color: rgba(5, 150, 105, 0.3) !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23059669' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
            }

            .cp-status-reject {
                background-color: var(--danger-bg) !important;
                color: var(--danger) !important;
                border-color: rgba(220, 38, 38, 0.3) !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23DC2626' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
            }

            [data-theme="dark"] select.cp-status-pending {
                background-color: rgba(217, 119, 6, 0.16) !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23D97706' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
            }

            [data-theme="dark"] select.cp-status-approved {
                background-color: rgba(5, 150, 105, 0.16) !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23059669' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
            }

            [data-theme="dark"] select.cp-status-reject {
                background-color: rgba(220, 38, 38, 0.16) !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23DC2626' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
            }

            /* Action Buttons */
            .cp-actions {
                display: flex;
                align-items: center;
                gap: 0.25rem;
                justify-content: flex-end;
            }

            .cp-act-btn {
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

            .cp-act-btn:hover {
                background: var(--bg);
                color: var(--text);
            }

            .cp-act-btn.view:hover {
                background: var(--info-bg);
                color: var(--info);
            }

            .cp-act-btn.delete:hover {
                background: var(--danger-bg);
                color: var(--danger);
            }

            [data-theme="dark"] .cp-act-btn.view:hover {
                background: rgba(37, 99, 235, 0.16);
            }

            [data-theme="dark"] .cp-act-btn.delete:hover {
                background: rgba(220, 38, 38, 0.16);
            }

            /* ──────────────────────────────────────
               FOOTER / PAGINATION
               ────────────────────────────────────── */
            .cp-pagination-wrap {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.875rem 1.25rem;
                border-top: 1px solid var(--border);
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .cp-pagination-info {
                font-size: 0.8125rem;
                color: var(--text-secondary);
            }

            .cp-pagination-info strong {
                color: var(--text);
                font-weight: 600;
            }

            .cp-pagination {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .cp-page-btn {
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

            .cp-page-btn:hover:not(.active):not(.disabled) {
                background: var(--bg);
                border-color: #D1D5DB;
                color: var(--text);
            }

            .cp-page-btn.active {
                background: var(--primary);
                border-color: var(--primary);
                color: var(--white);
            }

            .cp-page-btn.disabled {
                opacity: 0.4;
                cursor: not-allowed;
                pointer-events: none;
            }

            .cp-page-ellipsis {
                color: var(--text-muted);
                font-size: 0.75rem;
                padding: 0 0.25rem;
            }

            /* Empty / No Results */
            .cp-empty {
                text-align: center;
                padding: 4rem 2rem;
            }

            .cp-empty-icon {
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

            .cp-empty h4 {
                font-size: 1rem;
                font-weight: 600;
                color: var(--text);
                margin: 0 0 0.25rem 0;
            }

            .cp-empty p {
                color: var(--text-secondary);
                font-size: 0.875rem;
                margin: 0;
            }

            .cp-no-results {
                text-align: center;
                padding: 3rem 2rem;
                color: var(--text-muted);
                font-size: 0.875rem;
                font-weight: 500;
            }

            .cp-no-results i {
                font-size: 1.75rem;
                display: block;
                margin-bottom: 0.5rem;
                color: var(--border);
            }

            /* ══════════════════════════════════════════
               MOBILE — TABLE BECOMES CARDS
               ══════════════════════════════════════════ */
            @media (max-width: 768px) {
                .cp-page-content {
                    padding: 0.875rem 0.75rem 1.25rem;
                }

                .cp-page-header {
                    flex-direction: column;
                    gap: 0.75rem;
                    margin-bottom: 1rem;
                }

                .cp-page-header-left h1 {
                    font-size: 1.3rem;
                }

                .cp-page-header-right {
                    width: 100%;
                }

                .cp-page-header-right .cp-btn {
                    width: 100%;
                    justify-content: center;
                }

                .cp-toolbar {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 0.625rem;
                    margin-bottom: 0.875rem;
                }

                .cp-toolbar-left {
                    flex-direction: column;
                    align-items: stretch;
                }

                .cp-search {
                    max-width: 100%;
                }

                .cp-per-page {
                    justify-content: space-between;
                }

                .cp-toolbar-right {
                    justify-content: flex-end;
                }

                .cp-table-card {
                    background: transparent;
                    border: none;
                    box-shadow: none;
                    border-radius: 0;
                }

                .cp-table-wrap {
                    overflow: visible;
                }

                .cp-table thead {
                    display: none;
                }

                .cp-table,
                .cp-table tbody {
                    display: block;
                    width: 100%;
                }

                .cp-table tbody tr.cp-data-row {
                    display: block;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                    padding: 0.875rem 1rem;
                    margin-bottom: 0.625rem;
                    position: relative;
                }

                .cp-table tbody tr.cp-data-row td {
                    display: none;
                    padding: 0;
                    border: none;
                    font-size: 0.875rem;
                }

                /* Show Customer details cell at top of mobile card */
                .cp-table tbody tr.cp-data-row td:nth-child(1) {
                    display: none;
                    /* Hide # column */
                }

                .cp-table tbody tr.cp-data-row td:nth-child(2) {
                    display: block;
                    padding-bottom: 0.75rem;
                    border-bottom: 1px solid var(--border-light);
                    margin-bottom: 0.625rem;
                }

                .cp-table tbody tr.cp-data-row td:nth-child(2) .cp-customer-name {
                    max-width: 100%;
                }

                /* Show product, issue, details, status, actions as flex rows */
                .cp-table tbody tr.cp-data-row td:nth-child(3),
                .cp-table tbody tr.cp-data-row td:nth-child(4),
                .cp-table tbody tr.cp-data-row td:nth-child(5),
                .cp-table tbody tr.cp-data-row td:nth-child(6) {
                    display: flex;
                    align-items: flex-start;
                    gap: 0.5rem;
                    padding: 0.25rem 0;
                }

                .cp-table tbody tr.cp-data-row td:nth-child(3)::before,
                .cp-table tbody tr.cp-data-row td:nth-child(4)::before,
                .cp-table tbody tr.cp-data-row td:nth-child(5)::before,
                .cp-table tbody tr.cp-data-row td:nth-child(6)::before {
                    font-size: 0.7rem;
                    font-weight: 600;
                    color: var(--text-muted);
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                    white-space: nowrap;
                    min-width: 70px;
                    margin-top: 2px;
                }

                .cp-table tbody tr.cp-data-row td:nth-child(3)::before {
                    content: "Product:";
                }

                .cp-table tbody tr.cp-data-row td:nth-child(4)::before {
                    content: "Issue:";
                }

                .cp-table tbody tr.cp-data-row td:nth-child(5)::before {
                    content: "Details:";
                }

                .cp-table tbody tr.cp-data-row td:nth-child(6)::before {
                    content: "Status:";
                }

                .cp-details-box {
                    max-width: 100%;
                    -webkit-line-clamp: 3;
                }

                /* Actions footer */
                .cp-table tbody tr.cp-data-row td:nth-child(7) {
                    display: flex;
                    justify-content: flex-end;
                    padding-top: 0.625rem;
                    margin-top: 0.5rem;
                    border-top: 1px solid var(--border-light);
                }

                /* Empty state row block */
                .cp-table tbody tr.cp-empty-row {
                    display: block;
                    background: var(--white);
                    border: 1px solid var(--border);
                    border-radius: 12px;
                }

                .cp-table tbody tr.cp-empty-row td {
                    display: block;
                    border: none;
                    padding: 0;
                }

                .cp-pagination-wrap {
                    flex-direction: column;
                    align-items: center;
                    gap: 0.625rem;
                    padding: 0.75rem 0;
                    border-top: none;
                    background: transparent;
                }

                .cp-pagination-info {
                    font-size: 0.75rem;
                    text-align: center;
                }
            }

            @media (max-width: 480px) {
                .cp-page-content {
                    padding: 0.75rem 0.5rem 1rem;
                }

                .cp-page-btn {
                    min-width: 1.75rem;
                    height: 1.75rem;
                    font-size: 0.75rem;
                }
            }
        </style>

        <?php
        $avatarColors = ['purple', 'teal', 'rose', 'amber', 'blue', 'emerald', 'violet', 'cyan'];
        $totalComplaints = !empty($complaints) ? count($complaints) : 0;
        ?>

        <div class="cp-page">
            <div class="cp-page-content">

                <!-- Page Header -->
                <div class="cp-page-header">
                    <div class="cp-page-header-left">
                        <h1>Complaints</h1>
                        <p>Track and manage customer complaints and resolutions</p>
                    </div>
                </div>

                <!-- Flash Messages -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="cp-alert cp-alert-success">
                        <i class="bx bx-check-circle" style="font-size: 1.25rem;"></i>
                        <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="cp-alert cp-alert-danger">
                        <i class="bx bx-error-circle" style="font-size: 1.25rem;"></i>
                        <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Toolbar -->
                <div class="cp-toolbar">
                    <div class="cp-toolbar-left">
                        <div class="cp-search">
                            <input type="text" id="cpSearchInput" placeholder="Search name, mobile, product, issue..." oninput="cpApplyFilters()">
                            <i class="bx bx-search search-icon"></i>
                        </div>
                        <select id="cpStatusFilter" class="cp-filter-select" onchange="cpApplyFilters()">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="reject">Reject</option>
                        </select>
                        <div class="cp-per-page">
                            <span>Show</span>
                            <select id="cpPerPage" onchange="cpResetPage()">
                                <option value="10">10</option>
                                <option value="15" selected>15</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>
                    <div class="cp-toolbar-right">
                        <span class="cp-btn cp-btn-secondary cp-btn-sm cp-records-pill">
                            <i class="bx bx-list-ul"></i>
                            <span id="cpToolbarCount"><?= $totalComplaints ?></span> records
                        </span>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="cp-table-card">
                    <div class="cp-table-wrap">
                        <table class="cp-table" id="cpTable">
                            <thead>
                                <tr>
                                    <th style="width: 50px">#</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Issue</th>
                                    <th>Details</th>
                                    <th>Status</th>
                                    <th style="text-align: right">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="cpTableBody">
                                <?php if (!empty($complaints)): ?>
                                    <?php foreach ($complaints as $index => $complaint):
                                        $rawStatus = (int) $complaint->status;
                                        $statusKey = 'approved';
                                        if ($rawStatus === 1) {
                                            $statusKey = 'pending';
                                        } elseif ($rawStatus === 3) {
                                            $statusKey = 'reject';
                                        }
                                        $initials = strtoupper(substr(trim($complaint->name), 0, 2));
                                        $colorClass = $avatarColors[$index % count($avatarColors)];
                                        $searchData = strtolower($complaint->name . ' ' . $complaint->mobile . ' ' . $complaint->area . ' ' . $complaint->product_name . ' ' . $complaint->serial_number . ' ' . $complaint->issue . ' ' . $complaint->complain_details);
                                    ?>
                                        <tr class="cp-data-row" data-search="<?= htmlspecialchars($searchData) ?>" data-status="<?= $statusKey ?>">
                                            <td data-label="#"><span class="cp-row-num"><?= $index + 1 ?></span></td>
                                            <td data-label="Customer">
                                                <div class="cp-customer-cell">
                                                    <div class="cp-avatar <?= $colorClass ?>"><?= htmlspecialchars($initials) ?></div>
                                                    <div>
                                                        <span class="cp-customer-name"><?= htmlspecialchars($complaint->name) ?></span>
                                                        <div class="cp-customer-meta"><i class="bx bx-phone"></i> <?= htmlspecialchars($complaint->mobile) ?></div>
                                                        <div class="cp-customer-meta"><i class="bx bx-map"></i> <?= htmlspecialchars($complaint->area) ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-label="Product">
                                                <div class="cp-product-name"><?= htmlspecialchars($complaint->product_name) ?></div>
                                                <div class="cp-product-model"><i class="bx bx-chip"></i> <?= htmlspecialchars($complaint->serial_number) ?></div>
                                            </td>
                                            <td data-label="Issue">
                                                <span class="cp-issue-badge">
                                                    <i class="bx bx-error-circle"></i>
                                                    <?= htmlspecialchars($complaint->issue) ?>
                                                </span>
                                            </td>
                                            <td data-label="Details">
                                                <?php $details = trim((string) $complaint->complain_details); ?>
                                                <?php if (!empty($details)): ?>
                                                    <div class="cp-details-box"><?= nl2br(htmlspecialchars($details)) ?></div>
                                                <?php else: ?>
                                                    <span class="cp-details-empty">No details provided</span>
                                                <?php endif; ?>
                                            </td>
                                            <td data-label="Status">
                                                <form method="post" action="<?= site_url('admin/complaint/update_status/' . (int) $complaint->id) ?>">
                                                    <input type="hidden" name="redirect" value="list">
                                                    <select name="status" class="cp-status-select cp-status-<?= $statusKey ?>" onchange="this.form.submit()">
                                                        <option value="1" <?= $statusKey === 'pending' ? 'selected' : '' ?>>Pending</option>
                                                        <option value="2" <?= $statusKey === 'approved' ? 'selected' : '' ?>>Approved</option>
                                                        <option value="3" <?= $statusKey === 'reject' ? 'selected' : '' ?>>Reject</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td data-label="Actions">
                                                <div class="cp-actions">
                                                    <a href="<?= site_url('admin/complaint/view/' . (int) $complaint->id) ?>" class="cp-act-btn view" title="View Details">
                                                        <i class="bx bx-show"></i>
                                                    </a>
                                                    <a href="<?= site_url('admin/complaint/delete/' . (int) $complaint->id) ?>" class="cp-act-btn delete" onclick="return confirm('Are you sure you want to delete this complaint?')" title="Delete">
                                                        <i class="bx bx-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr class="cp-empty-row">
                                        <td colspan="7">
                                            <div class="cp-empty">
                                                <div class="cp-empty-icon"><i class="bx bx-message-square-x"></i></div>
                                                <h4>No Complaints Found</h4>
                                                <p>When customers submit complaints, they will appear here for you to manage and resolve.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- No Results -->
                    <div class="cp-no-results" id="cpNoResults" style="display: none;">
                        <i class="bx bx-search-alt"></i>
                        No complaints match your search or filter criteria.
                    </div>

                    <!-- Pagination -->
                    <?php if (!empty($complaints)): ?>
                        <div class="cp-pagination-wrap" id="cpPaginationWrap">
                            <div class="cp-pagination-info" id="cpPaginationInfo"></div>
                            <div class="cp-pagination" id="cpPagination"></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <script>
            (function() {
                var currentPage = 1;
                var allRows = [];
                var filteredRows = [];

                function init() {
                    allRows = Array.from(document.querySelectorAll('#cpTable .cp-data-row'));
                    filteredRows = allRows.slice();
                    renderPage();
                }

                function getPerPage() {
                    var sel = document.getElementById('cpPerPage');
                    return sel ? parseInt(sel.value, 10) : 15;
                }

                function getTotalPages() {
                    return Math.max(1, Math.ceil(filteredRows.length / getPerPage()));
                }

                function renderPage() {
                    var perPage = getPerPage();
                    var totalPages = getTotalPages();
                    if (currentPage > totalPages) currentPage = totalPages;
                    if (currentPage < 1) currentPage = 1;

                    var start = (currentPage - 1) * perPage;
                    var end = start + perPage;

                    allRows.forEach(function(r) {
                        r.style.display = 'none';
                    });
                    filteredRows.forEach(function(r, i) {
                        if (i >= start && i < end) {
                            r.style.display = '';
                            var num = r.querySelector('.cp-row-num');
                            if (num) num.textContent = i + 1;
                        }
                    });

                    var infoEl = document.getElementById('cpPaginationInfo');
                    if (infoEl) {
                        var s = filteredRows.length > 0 ? start + 1 : 0;
                        var e = Math.min(end, filteredRows.length);
                        infoEl.innerHTML = 'Showing <strong>' + s + '</strong> to <strong>' + e + '</strong> of <strong>' + filteredRows.length + '</strong> complaints';
                    }

                    var countEl = document.getElementById('cpToolbarCount');
                    if (countEl) countEl.textContent = filteredRows.length + ' records';

                    buildPagination(totalPages);
                }

                function buildPagination(totalPages) {
                    var c = document.getElementById('cpPagination');
                    if (!c) return;
                    c.innerHTML = '';

                    var prev = document.createElement('button');
                    prev.className = 'cp-page-btn nav-btn' + (currentPage <= 1 ? ' disabled' : '');
                    prev.innerHTML = '<i class="bx bx-chevron-left"></i>';
                    prev.onclick = function() {
                        if (currentPage > 1) {
                            currentPage--;
                            renderPage();
                            scrollToTable();
                        }
                    };
                    c.appendChild(prev);

                    var pages = smartPages(currentPage, totalPages);
                    pages.forEach(function(p) {
                        if (p === '...') {
                            var ell = document.createElement('span');
                            ell.className = 'cp-page-ellipsis';
                            ell.textContent = '•••';
                            c.appendChild(ell);
                        } else {
                            var btn = document.createElement('button');
                            btn.className = 'cp-page-btn' + (p === currentPage ? ' active' : '');
                            btn.textContent = p;
                            btn.onclick = (function(pg) {
                                return function() {
                                    currentPage = pg;
                                    renderPage();
                                    scrollToTable();
                                };
                            })(p);
                            c.appendChild(btn);
                        }
                    });

                    var next = document.createElement('button');
                    next.className = 'cp-page-btn nav-btn' + (currentPage >= totalPages ? ' disabled' : '');
                    next.innerHTML = '<i class="bx bx-chevron-right"></i>';
                    next.onclick = function() {
                        if (currentPage < totalPages) {
                            currentPage++;
                            renderPage();
                            scrollToTable();
                        }
                    };
                    c.appendChild(next);
                }

                function smartPages(cur, total) {
                    if (total <= 7) {
                        var a = [];
                        for (var i = 1; i <= total; i++) a.push(i);
                        return a;
                    }
                    var p = [1];
                    if (cur > 3) p.push('...');
                    for (var j = Math.max(2, cur - 1); j <= Math.min(total - 1, cur + 1); j++) p.push(j);
                    if (cur < total - 2) p.push('...');
                    p.push(total);
                    return p;
                }

                function scrollToTable() {
                    var el = document.querySelector('.cp-table-card');
                    if (el) el.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }

                window.cpApplyFilters = function() {
                    var q = (document.getElementById('cpSearchInput').value || '').toLowerCase().trim();
                    var status = document.getElementById('cpStatusFilter').value;
                    currentPage = 1;

                    filteredRows = allRows.filter(function(row) {
                        var sd = (row.getAttribute('data-search') || '');
                        var rs = (row.getAttribute('data-status') || '');
                        return (q === '' || sd.indexOf(q) > -1) && (status === '' || rs === status);
                    });

                    var nr = document.getElementById('cpNoResults');
                    var pw = document.getElementById('cpPaginationWrap');

                    if (filteredRows.length === 0 && (q || status)) {
                        allRows.forEach(function(r) {
                            r.style.display = 'none';
                        });
                        if (nr) nr.style.display = 'block';
                        if (pw) pw.style.display = 'none';
                        var ce = document.getElementById('cpToolbarCount');
                        if (ce) ce.textContent = '0 records';
                    } else {
                        if (nr) nr.style.display = 'none';
                        if (pw) pw.style.display = '';
                        renderPage();
                    }
                };

                window.cpResetPage = function() {
                    currentPage = 1;
                    renderPage();
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', init);
                } else {
                    init();
                }
            })();
        </script>
    </div>
</div>