<div class="page-wrapper">
    <div class="page-content">
        <style>
            /* Complaint List - Selvar Reference Design (Unified FilterBook Theme) */
            .cml-wrap {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: var(--font, 'Poppins', sans-serif);
                color: var(--ink);
            }

            /* Header */
            .cml-head {
                display: flex;
                flex-wrap: wrap;
                gap: 16px;
                align-items: flex-end;
                justify-content: space-between;
                margin-bottom: 22px;
            }
            .cml-head-left h1 {
                font-size: clamp(24px, 4vw, 30px);
                font-weight: 700;
                letter-spacing: -0.5px;
                color: var(--ink);
                margin: 0 0 4px 0;
            }
            .cml-head-left p {
                color: var(--mut);
                font-size: 13.5px;
                margin: 0;
            }
            .cml-head-actions {
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }

            /* Sort Pill Group */
            .cml-sort-group {
                display: inline-flex;
                gap: 4px;
                background: var(--soft);
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 4px;
            }
            .cml-sort-btn {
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
            .cml-sort-btn:hover {
                color: var(--ink);
            }
            .cml-sort-btn.active {
                background: var(--card);
                color: var(--ink);
                font-weight: 600;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            }

            /* Alerts */
            .cml-alert {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 18px;
                border-radius: 12px;
                margin-bottom: 18px;
                font-size: 13px;
                font-weight: 500;
            }
            .cml-alert.success {
                background: rgba(16, 185, 129, 0.12);
                border: 1px solid rgba(16, 185, 129, 0.25);
                color: #10b981;
            }
            .cml-alert.error {
                background: rgba(239, 68, 68, 0.12);
                border: 1px solid rgba(239, 68, 68, 0.25);
                color: #ef4444;
            }
            .cml-alert .close-alert {
                margin-left: auto;
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                font-size: 16px;
            }

            /* Main Card Panel */
            .cml-panel {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 20px;
                box-shadow: var(--sh);
                overflow: hidden;
            }

            /* Toolbar (Search + Limit) */
            .cml-toolbar {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
                align-items: center;
                padding: 14px 20px;
                border-bottom: 1px solid var(--line);
            }
            .cml-search {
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
            .cml-search:focus-within {
                border-color: var(--brand);
                background: var(--card);
                box-shadow: 0 0 0 3px var(--tint);
            }
            .cml-search i {
                color: var(--mut);
                font-size: 15px;
            }
            .cml-search input {
                border: 0;
                outline: 0;
                flex: 1;
                font-size: 13.5px;
                font-family: inherit;
                background: transparent;
                color: var(--ink);
                min-width: 0;
            }
            .cml-search .search-clear {
                background: none;
                border: none;
                color: var(--mut);
                cursor: pointer;
                display: none;
                font-size: 14px;
                padding: 0;
            }
            .cml-search .search-clear.show {
                display: block;
            }

            /* Show per-page select */
            .cml-show-wrap {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--mut);
                margin-left: auto;
            }
            .cml-select {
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
            .cml-select:focus {
                border-color: var(--brand);
            }

            /* Column Headers */
            .cml-cols {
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
            .cml-grid {
                grid-template-columns: 2.2fr 1.8fr 1.8fr 2fr 1.4fr;
            }

            /* Complaint Rows */
            .cml-row {
                display: grid;
                gap: 16px;
                align-items: center;
                padding: 10px 20px;
                min-height: 56px;
                border-bottom: 1px solid var(--line);
                transition: all 0.15s ease;
                cursor: pointer;
            }
            .cml-row:hover {
                background: var(--soft);
                transform: translateY(-1px);
            }
            .cml-row:last-child {
                border-bottom: 0;
            }

            /* Customer Cell */
            .cml-who {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }
            .cml-avatar {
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
            .cml-who-text {
                min-width: 0;
            }
            .cml-who-name {
                display: block;
                font-weight: 600;
                font-size: 14px;
                color: var(--ink);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* Mobile & Area */
            .cml-mob {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 13px;
                font-weight: 500;
                color: var(--ink);
            }
            .cml-mob i {
                color: var(--brand);
                font-size: 13px;
            }
            .cml-mob a {
                color: var(--ink);
                text-decoration: none;
            }
            .cml-mob a:hover {
                color: var(--brand);
                text-decoration: underline;
            }

            /* Product Cell */
            .cml-prod {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 13px;
                font-weight: 500;
                color: var(--ink);
                min-width: 0;
            }
            .cml-prod i {
                color: var(--mut);
                font-size: 13.5px;
                flex-shrink: 0;
            }
            .cml-prod span {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            /* Issue Badge */
            .cml-issue {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: rgba(239, 68, 68, 0.1);
                color: #ef4444;
                font-size: 12px;
                font-weight: 600;
                padding: 4px 10px;
                border-radius: 999px;
                max-width: 100%;
            }
            .cml-issue span {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            /* Status Badge Pill */
            .cml-status-pill {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 6px 14px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 600;
                line-height: 1;
                font-family: inherit;
                width: fit-content;
            }
            .cml-status-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
            }
            .cml-status-pill.pending {
                background: rgba(245, 158, 11, 0.12);
                color: #f59e0b;
            }
            .cml-status-pill.approved {
                background: rgba(16, 185, 129, 0.12);
                color: #10b981;
            }
            .cml-status-pill.reject {
                background: rgba(239, 68, 68, 0.12);
                color: #ef4444;
            }

            /* Action Buttons */
            .cml-acts {
                display: flex;
                gap: 6px;
                justify-content: flex-end;
                align-items: center;
            }
            .cml-act-btn {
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
            .cml-act-btn:hover {
                background: var(--tint);
                color: var(--brand);
                border-color: var(--brand);
            }
            .cml-act-btn.wa:hover {
                background: rgba(37, 211, 102, 0.12);
                color: #25d366;
                border-color: #25d366;
            }
            .cml-act-btn.del:hover {
                background: rgba(239, 68, 68, 0.12);
                color: #ef4444;
                border-color: #ef4444;
            }

            /* Empty State */
            .cml-empty {
                padding: 60px 20px;
                text-align: center;
                display: none;
            }
            .cml-empty-icon {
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
            .cml-empty h4 {
                font-size: 18px;
                font-weight: 700;
                color: var(--ink);
                margin: 0 0 6px 0;
            }
            .cml-empty p {
                font-size: 13px;
                color: var(--mut);
                margin: 0;
            }

            /* Footer / Pagination */
            .cml-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 14px 20px;
                border-top: 1px solid var(--line);
                background: var(--card);
                gap: 12px;
                flex-wrap: wrap;
            }
            .cml-foot-info {
                font-size: 13px;
                color: var(--mut);
            }
            .cml-foot-info b {
                color: var(--ink);
            }
            .cml-pagination {
                display: flex;
                align-items: center;
                gap: 5px;
            }
            .cml-page-btn {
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
            .cml-page-btn:hover:not(.disabled) {
                background: var(--tint);
                border-color: var(--brand);
                color: var(--brand);
            }
            .cml-page-btn.active {
                background: var(--btn) !important;
                color: #fff !important;
                border-color: transparent !important;
            }
            .cml-page-btn.disabled {
                opacity: 0.35;
                cursor: not-allowed;
            }

            .cml-mob-label {
                display: none;
            }

            /* Mobile (< 960px) */
            @media (max-width: 960px) {
                .cml-cols {
                    display: none;
                }
                .cml-toolbar {
                    padding: 12px 14px;
                    gap: 10px;
                }
                .cml-search {
                    width: 100%;
                    flex: 1 1 100%;
                }
                .cml-show-wrap {
                    margin-left: 0;
                    width: 100%;
                    justify-content: space-between;
                }
                .cml-head {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 12px;
                }
                .cml-head-actions {
                    width: 100%;
                    justify-content: space-between;
                }
                .cml-sort-group {
                    flex: 1;
                }
                .cml-sort-btn {
                    flex: 1;
                    text-align: center;
                    padding: 7px 6px;
                }
                .cml-list-container {
                    padding: 12px;
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                    background: var(--soft);
                }
                .cml-row {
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
                        "mob mob"
                        "prod prod"
                        "issue issue";
                    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02);
                    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                }
                .cml-row:hover,
                .cml-row:active {
                    background: var(--card);
                    border-color: rgba(2, 132, 199, 0.45);
                    box-shadow: 0 4px 18px rgba(2, 132, 199, 0.1);
                    transform: translateY(-1px);
                }
                .cml-who {
                    grid-area: who;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    border: none;
                    padding: 0;
                }
                .cml-avatar {
                    width: 38px;
                    height: 38px;
                    min-width: 38px;
                    font-size: 13px;
                }
                .cml-who-name {
                    font-size: 14.5px;
                    font-weight: 600;
                    color: var(--ink);
                }
                .cml-grid-status {
                    grid-area: status;
                    justify-self: end;
                    align-self: center;
                    border: none;
                    padding: 0;
                }
                .cml-grid-status .cml-mob-label {
                    display: none !important;
                }
                .cml-mob {
                    grid-area: mob;
                    padding: 0;
                    border: none;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12.5px;
                    color: var(--ink);
                }
                .cml-mob i {
                    color: var(--brand);
                    font-size: 13px;
                }
                .cml-mob a {
                    color: var(--ink);
                    text-decoration: none;
                    font-weight: 500;
                }
                .cml-prod {
                    grid-area: prod;
                    padding: 0;
                    border: none;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12.5px;
                    color: var(--ink);
                }
                .cml-prod i {
                    color: var(--brand);
                    font-size: 13px;
                    flex-shrink: 0;
                }
                .cml-issue {
                    grid-area: issue;
                    border: none;
                    padding-top: 8px;
                    margin-top: 2px;
                    border-top: 1px solid var(--line);
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    font-size: 13px;
                    color: var(--ink);
                    width: 100%;
                }
                .cml-issue::after {
                    content: "›";
                    font-size: 18px;
                    font-weight: 400;
                    color: var(--mut);
                }
                .cml-mob-label {
                    display: none !important;
                }
            }
        </style>

        <?php
        $totalComplaints = !empty($complaints) ? count($complaints) : 0;
        $pastelColors = ['#6366f1', '#14b8a6', '#f43f5e', '#f59e0b', '#3b82f6', '#10b981', '#8b5cf6', '#ec4899'];
        ?>

        <div class="cml-wrap">

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="cml-alert success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="cml-alert error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="cml-head">
                <div class="cml-head-left">
                    <h1><span id="cmlTotalCount"><?= $totalComplaints ?></span> complaints</h1>
                    <p>Track and manage customer complaints and resolutions</p>
                </div>
                <div class="cml-head-actions">
                    <!-- Sort Pills -->
                    <!-- <div class="cml-sort-group" id="cmlSortGroup">
                        <button type="button" class="cml-sort-btn active" data-sort="recent">Recent</button>
                        <button type="button" class="cml-sort-btn" data-sort="customer">Customer</button>
                    </div> -->
                </div>
            </div>

            <!-- Main Panel -->
            <div class="cml-panel">

                <!-- Toolbar: Search + Limit -->
                <div class="cml-toolbar">
                    <div class="cml-search">
                        <i class="bi bi-search"></i>
                        <input type="text" id="cmlSearchInput" placeholder="Find a complaint by customer, mobile, product, issue..." autocomplete="off">
                        <button type="button" class="search-clear" id="cmlSearchClear"><i class="bi bi-x-lg"></i></button>
                    </div>

                    <!-- Show Limit -->
                    <div class="cml-show-wrap">
                        <span>Show</span>
                        <select id="cmlLimit" class="cml-select">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <!-- Column Headers (Desktop) -->
                <div class="cml-cols cml-grid">
                    <div>Customer</div>
                    <div>Mobile / Area</div>
                    <div>Product</div>
                    <div>Issue</div>
                    <div>Status</div>
                </div>

                <!-- List Container -->
                <div class="cml-list-container" id="cmlListContainer">
                    <?php if (!empty($complaints)): ?>
                        <?php foreach ($complaints as $index => $c):
                            $rawStatus = (int) $c->status;
                            $statusKey = 'approved';
                            $statusLabel = 'Approved';
                            if ($rawStatus === 1) {
                                $statusKey = 'pending';
                                $statusLabel = 'Pending';
                            } elseif ($rawStatus === 3) {
                                $statusKey = 'reject';
                                $statusLabel = 'Rejected';
                            }
                            $trimmedName = trim($c->name ?? '');
                            $initials = strtoupper(substr($trimmedName, 0, 2)) ?: 'CP';
                            $color = $pastelColors[$c->id % count($pastelColors)];
                            $cleanMobile = preg_replace('/[^0-9]/', '', (string)$c->mobile);
                            $complaintViewUrl = site_url('admin/complaint/view/' . (int) $c->id);
                        ?>
                            <div class="cml-row cml-grid cml-item"
                                 data-id="<?= $c->id ?>"
                                 data-href="<?= $complaintViewUrl ?>"
                                 data-name="<?= htmlspecialchars(strtolower($trimmedName)) ?>"
                                 data-mobile="<?= htmlspecialchars($cleanMobile) ?>"
                                 data-product="<?= htmlspecialchars(strtolower((string)$c->product_name)) ?>"
                                 data-issue="<?= htmlspecialchars(strtolower((string)$c->issue)) ?>"
                                 data-area="<?= htmlspecialchars(strtolower((string)$c->area)) ?>"
                                 onclick="window.location='<?= $complaintViewUrl ?>'">

                                <!-- Customer Cell -->
                                <div class="cml-who">
                                    <div class="cml-avatar" style="background: <?= $color ?>;">
                                        <?= htmlspecialchars($initials) ?>
                                    </div>
                                    <div class="cml-who-text">
                                        <b class="cml-who-name"><?= htmlspecialchars($trimmedName ?: 'Unnamed Customer') ?></b>
                                    </div>
                                </div>

                                <!-- Mobile / Area -->
                                <div class="cml-mob">
                                    <span class="cml-mob-label">Contact</span>
                                    <i class="bi bi-telephone"></i>
                                    <?php if (!empty($c->mobile)): ?>
                                        <a href="tel:<?= htmlspecialchars($c->mobile) ?>" title="Call Customer" onclick="event.stopPropagation()">
                                            <?= htmlspecialchars($c->mobile) ?>
                                        </a>
                                    <?php else: ?>
                                        <span style="color: var(--mut);">—</span>
                                    <?php endif; ?>
                                    <?php if (!empty($c->area)): ?>
                                        <span style="color: var(--mut); margin: 0 4px;">•</span>
                                        <span style="color: var(--mut);"><?= htmlspecialchars($c->area) ?></span>
                                    <?php endif; ?>
                                </div>

                                <!-- Product -->
                                <div class="cml-prod">
                                    <span class="cml-mob-label">Product</span>
                                    <i class="bi bi-box-seam"></i>
                                    <span><?= htmlspecialchars($c->product_name ?? '—') ?></span>
                                </div>

                                <!-- Issue -->
                                <div>
                                    <span class="cml-mob-label">Issue</span>
                                    <span class="cml-issue">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span><?= htmlspecialchars($c->issue ?? 'General Issue') ?></span>
                                    </span>
                                </div>

                                <!-- Status Badge Pill -->
                                <div class="cml-grid-status">
                                    <span class="cml-mob-label">Status</span>
                                    <span class="cml-status-pill <?= $statusKey ?>">
                                        <span class="cml-status-dot"></span>
                                        <?= htmlspecialchars($statusLabel) ?>
                                    </span>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Empty State -->
                <div class="cml-empty" id="cmlEmptyState">
                    <div class="cml-empty-icon"><i class="bi bi-chat-square-text"></i></div>
                    <h4>No Complaints Found</h4>
                    <p>No complaints match your search criteria.</p>
                </div>

                <!-- Foot / Pagination -->
                <div class="cml-foot" id="cmlFoot">
                    <div class="cml-foot-info" id="cmlFootInfo">
                        Showing <b>1</b> to <b>10</b> of <b><?= $totalComplaints ?></b> complaints
                    </div>
                    <div class="cml-pagination" id="cmlPagination"></div>
                </div>

            </div>

        </div>

        <!-- Client-Side Instant Search, Sort & Pagination -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('cmlSearchInput');
                const searchClear = document.getElementById('cmlSearchClear');
                const limitSelect = document.getElementById('cmlLimit');
                const listContainer = document.getElementById('cmlListContainer');
                const emptyState = document.getElementById('cmlEmptyState');
                const footInfo = document.getElementById('cmlFootInfo');
                const paginationDiv = document.getElementById('cmlPagination');
                const totalCountSpan = document.getElementById('cmlTotalCount');
                const sortBtns = document.querySelectorAll('.cml-sort-btn');

                let allItems = Array.from(document.querySelectorAll('.cml-item'));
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
                            const issue = item.dataset.issue || '';
                            const area = item.dataset.area || '';
                            if (!name.includes(currentQuery) &&
                                !mobile.includes(currentQuery) &&
                                !prod.includes(currentQuery) &&
                                !issue.includes(currentQuery) &&
                                !area.includes(currentQuery)) {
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
                        footInfo.innerHTML = `Showing <b>${showStart}</b> to <b>${showEnd}</b> of <b>${total}</b> complaints`;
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
                        btn.className = 'cml-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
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
                                ell.className = 'cml-page-btn disabled';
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
