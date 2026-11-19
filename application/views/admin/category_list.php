<div class="page-wrapper">
    <div class="page-content">
        <style>
            /* Category List - Selvar Reference Design (Unified FilterBook Theme) */
            .ctl-wrap {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: var(--font, 'Poppins', sans-serif);
                color: var(--ink);
            }

            /* Header */
            .ctl-head {
                display: flex;
                flex-wrap: wrap;
                gap: 16px;
                align-items: flex-end;
                justify-content: space-between;
                margin-bottom: 22px;
            }
            .ctl-head-left h1 {
                font-size: clamp(24px, 4vw, 30px);
                font-weight: 700;
                letter-spacing: -0.5px;
                color: var(--ink);
                margin: 0 0 4px 0;
            }
            .ctl-head-left p {
                color: var(--mut);
                font-size: 13.5px;
                margin: 0;
            }
            .ctl-head-actions {
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }

            /* Sort Pill Group */
            .ctl-sort-group {
                display: inline-flex;
                gap: 4px;
                background: var(--soft);
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 4px;
            }
            .ctl-sort-btn {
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
            .ctl-sort-btn:hover {
                color: var(--ink);
            }
            .ctl-sort-btn.active {
                background: var(--card);
                color: var(--ink);
                font-weight: 600;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            }

            /* Add Button */
            .ctl-btn-new {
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
            .ctl-btn-new:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 20px rgba(10, 155, 245, 0.38);
                color: #fff !important;
            }

            /* Alerts */
            .ctl-alert {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 18px;
                border-radius: 12px;
                margin-bottom: 18px;
                font-size: 13px;
                font-weight: 500;
            }
            .ctl-alert.success {
                background: rgba(16, 185, 129, 0.12);
                border: 1px solid rgba(16, 185, 129, 0.25);
                color: #10b981;
            }
            .ctl-alert.error {
                background: rgba(239, 68, 68, 0.12);
                border: 1px solid rgba(239, 68, 68, 0.25);
                color: #ef4444;
            }
            .ctl-alert .close-alert {
                margin-left: auto;
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                font-size: 16px;
            }

            /* Main Card Panel */
            .ctl-panel {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 20px;
                box-shadow: var(--sh);
                overflow: hidden;
            }

            /* Toolbar */
            .ctl-toolbar {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
                align-items: center;
                padding: 14px 20px;
                border-bottom: 1px solid var(--line);
            }
            .ctl-search {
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
            .ctl-search:focus-within {
                border-color: var(--brand);
                background: var(--card);
                box-shadow: 0 0 0 3px var(--tint);
            }
            .ctl-search i {
                color: var(--mut);
                font-size: 15px;
            }
            .ctl-search input {
                border: 0;
                outline: 0;
                flex: 1;
                font-size: 13.5px;
                font-family: inherit;
                background: transparent;
                color: var(--ink);
                min-width: 0;
            }
            .ctl-search .search-clear {
                background: none;
                border: none;
                color: var(--mut);
                cursor: pointer;
                display: none;
                font-size: 14px;
                padding: 0;
            }
            .ctl-search .search-clear.show {
                display: block;
            }

            .ctl-show-wrap {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--mut);
                margin-left: auto;
            }
            .ctl-select {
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
            .ctl-select:focus {
                border-color: var(--brand);
            }

            /* Column Headers */
            .ctl-cols {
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
            .ctl-grid {
                grid-template-columns: 2.5fr 1.8fr 2fr 1.8fr;
            }

            /* Rows */
            .ctl-row {
                display: grid;
                gap: 16px;
                align-items: center;
                padding: 10px 20px;
                min-height: 56px;
                border-bottom: 1px solid var(--line);
                transition: all 0.15s ease;
                cursor: pointer;
            }
            .ctl-row:hover {
                background: var(--soft);
                transform: translateY(-1px);
            }
            .ctl-row:last-child {
                border-bottom: 0;
            }

            /* Category Cell */
            .ctl-who {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }
            .ctl-avatar {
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
            .ctl-who-text {
                min-width: 0;
            }
            .ctl-who-name {
                display: block;
                font-weight: 600;
                font-size: 14px;
                color: var(--ink);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* Products Pill */
            .ctl-prod-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 12.5px;
                font-weight: 600;
                background: var(--tint);
                color: var(--brand);
                padding: 4px 10px;
                border-radius: 999px;
                width: fit-content;
            }

            /* User Badge */
            .ctl-user {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                color: var(--ink);
            }
            .ctl-user i {
                color: var(--mut);
                font-size: 13.5px;
            }

            /* Date */
            .ctl-date {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 12.5px;
                color: var(--mut);
            }

            /* Actions */
            .ctl-acts {
                display: flex;
                gap: 6px;
                justify-content: flex-end;
                align-items: center;
            }
            .ctl-act-btn {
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
            .ctl-act-btn:hover {
                background: var(--tint);
                color: var(--brand);
                border-color: var(--brand);
            }
            .ctl-act-btn.del:hover {
                background: rgba(239, 68, 68, 0.12);
                color: #ef4444;
                border-color: #ef4444;
            }

            /* Empty state */
            .ctl-empty {
                padding: 60px 20px;
                text-align: center;
                display: none;
            }
            .ctl-empty-icon {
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
            .ctl-empty h4 {
                font-size: 18px;
                font-weight: 700;
                color: var(--ink);
                margin: 0 0 6px 0;
            }
            .ctl-empty p {
                font-size: 13px;
                color: var(--mut);
                margin: 0 0 16px 0;
            }

            /* Footer / Pagination */
            .ctl-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 14px 20px;
                border-top: 1px solid var(--line);
                background: var(--card);
                gap: 12px;
                flex-wrap: wrap;
            }
            .ctl-foot-info {
                font-size: 13px;
                color: var(--mut);
            }
            .ctl-foot-info b {
                color: var(--ink);
            }
            .ctl-pagination {
                display: flex;
                align-items: center;
                gap: 5px;
            }
            .ctl-page-btn {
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
            .ctl-page-btn:hover:not(.disabled) {
                background: var(--tint);
                border-color: var(--brand);
                color: var(--brand);
            }
            .ctl-page-btn.active {
                background: var(--btn) !important;
                color: #fff !important;
                border-color: transparent !important;
            }
            .ctl-page-btn.disabled {
                opacity: 0.35;
                cursor: not-allowed;
            }

            .ctl-mob-label {
                display: none;
            }

            /* Mobile (< 960px) */
            @media (max-width: 960px) {
                .ctl-cols {
                    display: none;
                }
                .ctl-toolbar {
                    padding: 12px 14px;
                    gap: 10px;
                }
                .ctl-search {
                    width: 100%;
                    flex: 1 1 100%;
                }
                .ctl-show-wrap {
                    margin-left: 0;
                    width: 100%;
                    justify-content: space-between;
                }
                .ctl-head {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 12px;
                }
                .ctl-head-actions {
                    width: 100%;
                    justify-content: space-between;
                }
                .ctl-sort-group {
                    flex: 1;
                }
                .ctl-sort-btn {
                    flex: 1;
                    text-align: center;
                    padding: 7px 6px;
                }
                .ctl-list-container {
                    padding: 12px;
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                    background: var(--soft);
                }
                .ctl-row {
                    border: 1px solid var(--line);
                    border-radius: 16px;
                    background: var(--card);
                    padding: 14px 16px;
                    min-height: 0;
                    gap: 8px;
                    display: grid;
                    grid-template-columns: 1fr auto;
                    grid-template-areas:
                        "who prod"
                        "user user";
                    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02);
                    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                }
                .ctl-row:hover,
                .ctl-row:active {
                    background: var(--card);
                    border-color: rgba(2, 132, 199, 0.45);
                    box-shadow: 0 4px 18px rgba(2, 132, 199, 0.1);
                    transform: translateY(-1px);
                }
                .ctl-who {
                    grid-area: who;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    border: none;
                    padding: 0;
                }
                .ctl-avatar {
                    width: 38px;
                    height: 38px;
                    min-width: 38px;
                    font-size: 13px;
                }
                .ctl-who-name {
                    font-size: 14.5px;
                    font-weight: 600;
                    color: var(--ink);
                }
                .ctl-prod-badge {
                    grid-area: prod;
                    justify-self: end;
                    align-self: center;
                    border: none;
                    padding: 4px 10px;
                }
                .ctl-user {
                    grid-area: user;
                    border: none;
                    padding-top: 8px;
                    margin-top: 2px;
                    border-top: 1px solid var(--line);
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    font-size: 12px;
                    color: var(--mut);
                }
                .ctl-user::after {
                    content: "›";
                    font-size: 18px;
                    font-weight: 400;
                    color: var(--mut);
                }
                .ctl-mob-label {
                    display: none !important;
                }
            }
        </style>

        <?php
        $totalCategories = !empty($categories) ? count($categories) : 0;
        $pastelColors = ['#6366f1', '#14b8a6', '#f43f5e', '#f59e0b', '#3b82f6', '#10b981', '#8b5cf6', '#ec4899'];
        ?>

        <div class="ctl-wrap">

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="ctl-alert success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="ctl-alert error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="ctl-head">
                <div class="ctl-head-left">
                    <h1><span id="catTotalCount"><?= $totalCategories ?></span> categories</h1>
                    <p>Manage and organize product categories</p>
                </div>
                <div class="ctl-head-actions">
                    <!-- Sort Pills -->
                    <!-- <div class="ctl-sort-group" id="ctlSortGroup">
                        <button type="button" class="ctl-sort-btn active" data-sort="recent">Recent</button>
                        <button type="button" class="ctl-sort-btn" data-sort="az">A–Z</button>
                        <button type="button" class="ctl-sort-btn" data-sort="products">Products</button>
                    </div> -->

                    <!-- Add Category Button -->
                    <a href="<?= site_url('admin/category/add') ?>" class="ctl-btn-new">
                        <i class="bi bi-plus-lg"></i> Add Category
                    </a>
                </div>
            </div>

            <!-- Main Panel -->
            <div class="ctl-panel">

                <!-- Toolbar: Search + Limit -->
                <div class="ctl-toolbar">
                    <div class="ctl-search">
                        <i class="bi bi-search"></i>
                        <input type="text" id="ctlSearchInput" placeholder="Search categories..." autocomplete="off">
                        <button type="button" class="search-clear" id="ctlSearchClear"><i class="bi bi-x-lg"></i></button>
                    </div>

                    <!-- Show Limit -->
                    <div class="ctl-show-wrap">
                        <span>Show</span>
                        <select id="ctlLimit" class="ctl-select">
                            <option value="10">10</option>
                            <option value="15" selected>15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <!-- Column Headers (Desktop) -->
                <div class="ctl-cols ctl-grid">
                    <div>Category</div>
                    <div>Products</div>
                    <div>Added By</div>
                    <div>Date Created</div>
                </div>

                <!-- List Container -->
                <div class="ctl-list-container" id="ctlListContainer">
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $index => $row):
                            $trimmedName = trim($row->name ?? '');
                            $initials = strtoupper(substr($trimmedName, 0, 2)) ?: 'CT';
                            $color = $pastelColors[$row->id % count($pastelColors)];
                            $prodCount = (int) ($row->product_count ?? 0);
                            $categoryEditUrl = site_url('admin/category/edit/' . (int) $row->id);
                        ?>
                            <div class="ctl-row ctl-grid ctl-item"
                                 data-id="<?= $row->id ?>"
                                 data-href="<?= $categoryEditUrl ?>"
                                 data-name="<?= htmlspecialchars(strtolower($trimmedName)) ?>"
                                 data-products="<?= $prodCount ?>"
                                 onclick="window.location='<?= $categoryEditUrl ?>'">

                                <!-- Category Cell -->
                                <div class="ctl-who">
                                    <div class="ctl-avatar" style="background: <?= $color ?>;">
                                        <?= htmlspecialchars($initials) ?>
                                    </div>
                                    <div class="ctl-who-text">
                                        <b class="ctl-who-name"><?= htmlspecialchars($trimmedName ?: 'Unnamed Category') ?></b>
                                    </div>
                                </div>

                                <!-- Products -->
                                <div>
                                    <span class="ctl-mob-label">Products</span>
                                    <span class="ctl-prod-badge">
                                        <i class="bi bi-box-seam"></i> <?= $prodCount ?> items
                                    </span>
                                </div>

                                <!-- Added By -->
                                <div class="ctl-user">
                                    <span class="ctl-mob-label">Added By</span>
                                    <i class="bi bi-person"></i>
                                    <span><?= htmlspecialchars($row->user_name ?? 'Admin') ?></span>
                                </div>

                                <!-- Date -->
                                <div class="ctl-date">
                                    <span class="ctl-mob-label">Date</span>
                                    <i class="bi bi-calendar3"></i>
                                    <span><?= !empty($row->created_at) ? date('d M Y', strtotime($row->created_at)) : date('d M Y') ?></span>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Empty State -->
                <div class="ctl-empty" id="ctlEmptyState">
                    <div class="ctl-empty-icon"><i class="bi bi-folder-x"></i></div>
                    <h4>No Categories Found</h4>
                    <p>No categories match your search criteria.</p>
                    <a href="<?= site_url('admin/category/add') ?>" class="ctl-btn-new" style="display: inline-flex;">
                        <i class="bi bi-plus-lg"></i> Add First Category
                    </a>
                </div>

                <!-- Foot / Pagination -->
                <div class="ctl-foot" id="ctlFoot">
                    <div class="ctl-foot-info" id="ctlFootInfo">
                        Showing <b>1</b> to <b>10</b> of <b><?= $totalCategories ?></b> categories
                    </div>
                    <div class="ctl-pagination" id="ctlPagination"></div>
                </div>

            </div>

        </div>

        <!-- Client-Side Instant Search, Sort & Pagination -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('ctlSearchInput');
                const searchClear = document.getElementById('ctlSearchClear');
                const limitSelect = document.getElementById('ctlLimit');
                const listContainer = document.getElementById('ctlListContainer');
                const emptyState = document.getElementById('ctlEmptyState');
                const footInfo = document.getElementById('ctlFootInfo');
                const paginationDiv = document.getElementById('ctlPagination');
                const totalCountSpan = document.getElementById('catTotalCount');
                const sortBtns = document.querySelectorAll('.ctl-sort-btn');

                let allItems = Array.from(document.querySelectorAll('.ctl-item'));
                let currentSort = 'recent';
                let currentQuery = '';
                let currentPage = 1;

                function getLimit() {
                    return limitSelect ? parseInt(limitSelect.value, 10) || 15 : 15;
                }

                function applyFilterAndSort() {
                    let filtered = allItems.filter(item => {
                        if (currentQuery) {
                            const name = item.dataset.name || '';
                            if (!name.includes(currentQuery)) {
                                return false;
                            }
                        }
                        return true;
                    });

                    if (currentSort === 'az') {
                        filtered.sort((a, b) => (a.dataset.name || '').localeCompare(b.dataset.name || ''));
                    } else if (currentSort === 'products') {
                        filtered.sort((a, b) => (parseInt(b.dataset.products, 10) || 0) - (parseInt(a.dataset.products, 10) || 0));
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
                        footInfo.innerHTML = `Showing <b>${showStart}</b> to <b>${showEnd}</b> of <b>${total}</b> categories`;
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
                        btn.className = 'ctl-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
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
                                ell.className = 'ctl-page-btn disabled';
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
