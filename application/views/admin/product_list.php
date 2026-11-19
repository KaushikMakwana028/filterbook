<div class="page-wrapper">
    <div class="page-content">
        <style>
            /* Product List - Selvar Reference Design (Unified FilterBook Theme) */
            .pl-wrap {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: var(--font, 'Poppins', sans-serif);
                color: var(--ink);
            }

            /* Header */
            .pl-head {
                display: flex;
                flex-wrap: wrap;
                gap: 16px;
                align-items: flex-end;
                justify-content: space-between;
                margin-bottom: 22px;
            }
            .pl-head-left h1 {
                font-size: clamp(24px, 4vw, 30px);
                font-weight: 700;
                letter-spacing: -0.5px;
                color: var(--ink);
                margin: 0 0 4px 0;
            }
            .pl-head-left p {
                color: var(--mut);
                font-size: 13.5px;
                margin: 0;
            }
            .pl-head-actions {
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
            }

            /* Sort Pill Group */
            .pl-sort-group {
                display: inline-flex;
                gap: 4px;
                background: var(--soft);
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 4px;
            }
            .pl-sort-btn {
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
            .pl-sort-btn:hover {
                color: var(--ink);
            }
            .pl-sort-btn.active {
                background: var(--card);
                color: var(--ink);
                font-weight: 600;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            }

            /* Add Button */
            .pl-btn-new {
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
            .pl-btn-new:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 20px rgba(10, 155, 245, 0.38);
                color: #fff !important;
            }

            /* Alerts */
            .pl-alert {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 18px;
                border-radius: 12px;
                margin-bottom: 18px;
                font-size: 13px;
                font-weight: 500;
            }
            .pl-alert.success {
                background: rgba(16, 185, 129, 0.12);
                border: 1px solid rgba(16, 185, 129, 0.25);
                color: #10b981;
            }
            .pl-alert.error {
                background: rgba(239, 68, 68, 0.12);
                border: 1px solid rgba(239, 68, 68, 0.25);
                color: #ef4444;
            }
            .pl-alert .close-alert {
                margin-left: auto;
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                font-size: 16px;
            }

            /* Main Card Panel */
            .pl-panel {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 20px;
                box-shadow: var(--sh);
                overflow: hidden;
            }

            /* Toolbar */
            .pl-toolbar {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
                align-items: center;
                padding: 14px 20px;
                border-bottom: 1px solid var(--line);
            }
            .pl-search {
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
            .pl-search:focus-within {
                border-color: var(--brand);
                background: var(--card);
                box-shadow: 0 0 0 3px var(--tint);
            }
            .pl-search i {
                color: var(--mut);
                font-size: 15px;
            }
            .pl-search input {
                border: 0;
                outline: 0;
                flex: 1;
                font-size: 13.5px;
                font-family: inherit;
                background: transparent;
                color: var(--ink);
                min-width: 0;
            }
            .pl-search .search-clear {
                background: none;
                border: none;
                color: var(--mut);
                cursor: pointer;
                display: none;
                font-size: 14px;
                padding: 0;
            }
            .pl-search .search-clear.show {
                display: block;
            }

            .pl-show-wrap {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--mut);
                margin-left: auto;
            }
            .pl-select {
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
            .pl-select:focus {
                border-color: var(--brand);
            }

            /* Column Headers */
            .pl-cols {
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
            .pl-grid {
                grid-template-columns: 2.3fr 1.6fr 1.5fr 1.1fr 1fr 1.4fr;
            }

            /* Rows */
            .pl-row {
                display: grid;
                gap: 16px;
                align-items: center;
                padding: 10px 20px;
                min-height: 56px;
                border-bottom: 1px solid var(--line);
                transition: all 0.15s ease;
                cursor: pointer;
            }
            .pl-row:hover {
                background: var(--soft);
                transform: translateY(-1px);
            }
            .pl-row:last-child {
                border-bottom: 0;
            }

            /* Product Cell */
            .pl-who {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }
            .pl-avatar {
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
            .pl-who-text {
                min-width: 0;
            }
            .pl-who-name {
                display: block;
                font-weight: 600;
                font-size: 14px;
                color: var(--ink);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            /* Category */
            .pl-cat {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                color: var(--mut);
                white-space: nowrap;
            }
            .pl-cat i {
                color: var(--brand);
                font-size: 13.5px;
            }

            /* Brand */
            .pl-brand {
                font-size: 13px;
                font-weight: 500;
                color: var(--ink);
                white-space: nowrap;
            }

            /* Unit Badge */
            .pl-unit {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                background: var(--soft);
                border: 1px solid var(--line);
                font-size: 11.5px;
                font-weight: 600;
                padding: 3px 8px;
                border-radius: 8px;
                color: var(--ink);
                text-transform: uppercase;
                width: fit-content;
            }

            /* Qty */
            .pl-qty {
                font-weight: 600;
                font-size: 13.5px;
                color: var(--ink);
            }

            /* Price */
            .pl-price {
                font-weight: 700;
                font-size: 14px;
                color: var(--ink);
                white-space: nowrap;
            }

            /* Actions */
            .pl-acts {
                display: flex;
                gap: 6px;
                justify-content: flex-end;
                align-items: center;
            }
            .pl-act-btn {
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
            .pl-act-btn:hover {
                background: var(--tint);
                color: var(--brand);
                border-color: var(--brand);
            }
            .pl-act-btn.del:hover {
                background: rgba(239, 68, 68, 0.12);
                color: #ef4444;
                border-color: #ef4444;
            }

            /* Empty state */
            .pl-empty {
                padding: 60px 20px;
                text-align: center;
                display: none;
            }
            .pl-empty-icon {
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
            .pl-empty h4 {
                font-size: 18px;
                font-weight: 700;
                color: var(--ink);
                margin: 0 0 6px 0;
            }
            .pl-empty p {
                font-size: 13px;
                color: var(--mut);
                margin: 0 0 16px 0;
            }

            /* Footer / Pagination */
            .pl-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 14px 20px;
                border-top: 1px solid var(--line);
                background: var(--card);
                gap: 12px;
                flex-wrap: wrap;
            }
            .pl-foot-info {
                font-size: 13px;
                color: var(--mut);
            }
            .pl-foot-info b {
                color: var(--ink);
            }
            .pl-pagination {
                display: flex;
                align-items: center;
                gap: 5px;
            }
            .pl-page-btn {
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
            .pl-page-btn:hover:not(.disabled) {
                background: var(--tint);
                border-color: var(--brand);
                color: var(--brand);
            }
            .pl-page-btn.active {
                background: var(--btn) !important;
                color: #fff !important;
                border-color: transparent !important;
            }
            .pl-page-btn.disabled {
                opacity: 0.35;
                cursor: not-allowed;
            }

            .pl-mob-label {
                display: none;
            }

            /* Mobile (< 960px) */
            @media (max-width: 960px) {
                .pl-cols {
                    display: none;
                }
                .pl-toolbar {
                    padding: 12px 14px;
                    gap: 10px;
                }
                .pl-search {
                    width: 100%;
                    flex: 1 1 100%;
                }
                .pl-show-wrap {
                    margin-left: 0;
                    width: 100%;
                    justify-content: space-between;
                }
                .pl-head {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 12px;
                }
                .pl-head-actions {
                    width: 100%;
                    justify-content: space-between;
                }
                .pl-sort-group {
                    flex: 1;
                }
                .pl-sort-btn {
                    flex: 1;
                    text-align: center;
                    padding: 7px 6px;
                }
                .pl-list-container {
                    padding: 12px;
                    display: flex;
                    flex-direction: column;
                    gap: 12px;
                    background: var(--soft);
                }
                .pl-row {
                    border: 1px solid var(--line);
                    border-radius: 16px;
                    background: var(--card);
                    padding: 14px 16px;
                    min-height: 0;
                    gap: 8px;
                    display: grid;
                    grid-template-columns: 1fr auto;
                    grid-template-areas:
                        "who who"
                        "cat brand"
                        "unit qty"
                        "price price";
                    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02);
                    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                }
                .pl-row:hover,
                .pl-row:active {
                    background: var(--card);
                    border-color: rgba(2, 132, 199, 0.45);
                    box-shadow: 0 4px 18px rgba(2, 132, 199, 0.1);
                    transform: translateY(-1px);
                }
                .pl-who {
                    grid-area: who;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    border: none;
                    padding: 0;
                }
                .pl-avatar {
                    width: 38px;
                    height: 38px;
                    min-width: 38px;
                    font-size: 13px;
                }
                .pl-who-name {
                    font-size: 14.5px;
                    font-weight: 600;
                    color: var(--ink);
                }
                .pl-cat {
                    grid-area: cat;
                    padding: 0;
                    border: none;
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    font-size: 12.5px;
                    color: var(--ink);
                }
                .pl-cat i {
                    color: var(--brand);
                    font-size: 13px;
                }
                .pl-brand {
                    grid-area: brand;
                    justify-self: end;
                    padding: 0;
                    border: none;
                    font-size: 12.5px;
                    color: var(--mut);
                }
                .pl-unit {
                    grid-area: unit;
                    padding: 0;
                    border: none;
                    font-size: 12px;
                    color: var(--mut);
                }
                .pl-qty {
                    grid-area: qty;
                    justify-self: end;
                    padding: 0;
                    border: none;
                    font-size: 12.5px;
                    font-weight: 600;
                }
                .pl-price {
                    grid-area: price;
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
                .pl-price::after {
                    content: "›";
                    font-size: 18px;
                    font-weight: 400;
                    color: var(--mut);
                }
                .pl-mob-label {
                    display: none !important;
                }
            }
        </style>

        <?php
        $totalProducts = !empty($products) ? count($products) : 0;
        $pastelColors = ['#6366f1', '#14b8a6', '#f43f5e', '#f59e0b', '#3b82f6', '#10b981', '#8b5cf6', '#ec4899'];
        ?>

        <div class="pl-wrap">

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="pl-alert success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="pl-alert error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="pl-head">
                <div class="pl-head-left">
                    <h1><span id="plTotalCount"><?= $totalProducts ?></span> products</h1>
                    <p>Manage your inventory and catalog products</p>
                </div>
                <div class="pl-head-actions">
                    <!-- Sort Pills -->
                    <!-- <div class="pl-sort-group" id="plSortGroup">
                        <button type="button" class="pl-sort-btn active" data-sort="recent">Recent</button>
                        <button type="button" class="pl-sort-btn" data-sort="az">A–Z</button>
                        <button type="button" class="pl-sort-btn" data-sort="price">Price</button>
                    </div> -->

                    <!-- Add Product Button -->
                    <a href="<?= site_url('admin/product/add') ?>" class="pl-btn-new">
                        <i class="bi bi-plus-lg"></i> Add Product
                    </a>
                </div>
            </div>

            <!-- Main Panel -->
            <div class="pl-panel">

                <!-- Toolbar: Search + Limit -->
                <div class="pl-toolbar">
                    <div class="pl-search">
                        <i class="bi bi-search"></i>
                        <input type="text" id="plSearchInput" placeholder="Search product name, category, brand..." autocomplete="off">
                        <button type="button" class="search-clear" id="plSearchClear"><i class="bi bi-x-lg"></i></button>
                    </div>

                    <!-- Show Limit -->
                    <div class="pl-show-wrap">
                        <span>Show</span>
                        <select id="plLimit" class="pl-select">
                            <option value="10">10</option>
                            <option value="25" selected>25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <!-- Column Headers (Desktop) -->
                <div class="pl-cols pl-grid">
                    <div>Product</div>
                    <div>Category</div>
                    <div>Brand</div>
                    <div>Unit</div>
                    <div>Qty</div>
                    <div>Price</div>
                </div>

                <!-- List Container -->
                <div class="pl-list-container" id="plListContainer">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $index => $row):
                            $trimmedName = trim($row->name ?? '');
                            $initials = strtoupper(substr($trimmedName, 0, 2)) ?: 'PR';
                            $color = $pastelColors[$row->id % count($pastelColors)];
                            $displayPrice = ($row->sell_price !== null && $row->sell_price > 0) ? (float) $row->sell_price : (float) ($row->purchase_price ?? 0);
                            $productViewUrl = site_url('admin/product/view/' . (int) $row->id);
                        ?>
                            <div class="pl-row pl-grid pl-item"
                                 data-id="<?= $row->id ?>"
                                 data-href="<?= $productViewUrl ?>"
                                 data-name="<?= htmlspecialchars(strtolower($trimmedName)) ?>"
                                 data-category="<?= htmlspecialchars(strtolower((string)$row->category_name)) ?>"
                                 data-brand="<?= htmlspecialchars(strtolower((string)$row->brand)) ?>"
                                 data-price="<?= $displayPrice ?>"
                                 onclick="window.location='<?= $productViewUrl ?>'">

                                <!-- Product Cell -->
                                <div class="pl-who">
                                    <div class="pl-avatar" style="background: <?= $color ?>;">
                                        <?= htmlspecialchars($initials) ?>
                                    </div>
                                    <div class="pl-who-text">
                                        <b class="pl-who-name"><?= htmlspecialchars($trimmedName ?: 'Unnamed Product') ?></b>
                                    </div>
                                </div>

                                <!-- Category -->
                                <div class="pl-cat">
                                    <span class="pl-mob-label">Category</span>
                                    <i class="bi bi-folder2"></i>
                                    <span><?= htmlspecialchars($row->category_name ?? 'General') ?></span>
                                </div>

                                <!-- Brand -->
                                <div class="pl-brand">
                                    <span class="pl-mob-label">Brand</span>
                                    <?= !empty($row->brand) ? htmlspecialchars($row->brand) : '<span style="color:var(--mut);">—</span>' ?>
                                </div>

                                <!-- Unit -->
                                <div>
                                    <span class="pl-mob-label">Unit</span>
                                    <span class="pl-unit">
                                        <?= htmlspecialchars(strtoupper($row->unit ?? 'PCS')) ?>
                                    </span>
                                </div>

                                <!-- Qty -->
                                <div class="pl-qty">
                                    <span class="pl-mob-label">Quantity</span>
                                    <?= (int) ($row->quantity ?? 0) ?>
                                </div>

                                <!-- Price -->
                                <div class="pl-price">
                                    <span class="pl-mob-label">Price</span>
                                    ₹<?= number_format($displayPrice, 2) ?>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Empty State -->
                <div class="pl-empty" id="plEmptyState">
                    <div class="pl-empty-icon"><i class="bi bi-box-seam"></i></div>
                    <h4>No Products Found</h4>
                    <p>No products match your search criteria.</p>
                    <a href="<?= site_url('admin/product/add') ?>" class="pl-btn-new" style="display: inline-flex;">
                        <i class="bi bi-plus-lg"></i> Add First Product
                    </a>
                </div>

                <!-- Foot / Pagination -->
                <div class="pl-foot" id="plFoot">
                    <div class="pl-foot-info" id="plFootInfo">
                        Showing <b>1</b> to <b>10</b> of <b><?= $totalProducts ?></b> products
                    </div>
                    <div class="pl-pagination" id="plPagination"></div>
                </div>

            </div>

        </div>

        <!-- Client-Side Instant Search, Sort & Pagination -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('plSearchInput');
                const searchClear = document.getElementById('plSearchClear');
                const limitSelect = document.getElementById('plLimit');
                const listContainer = document.getElementById('plListContainer');
                const emptyState = document.getElementById('plEmptyState');
                const footInfo = document.getElementById('plFootInfo');
                const paginationDiv = document.getElementById('plPagination');
                const totalCountSpan = document.getElementById('plTotalCount');
                const sortBtns = document.querySelectorAll('.pl-sort-btn');

                let allItems = Array.from(document.querySelectorAll('.pl-item'));
                let currentSort = 'recent';
                let currentQuery = '';
                let currentPage = 1;

                function getLimit() {
                    return limitSelect ? parseInt(limitSelect.value, 10) || 25 : 25;
                }

                function applyFilterAndSort() {
                    let filtered = allItems.filter(item => {
                        if (currentQuery) {
                            const name = item.dataset.name || '';
                            const cat = item.dataset.category || '';
                            const brand = item.dataset.brand || '';
                            if (!name.includes(currentQuery) &&
                                !cat.includes(currentQuery) &&
                                !brand.includes(currentQuery)) {
                                return false;
                            }
                        }
                        return true;
                    });

                    if (currentSort === 'az') {
                        filtered.sort((a, b) => (a.dataset.name || '').localeCompare(b.dataset.name || ''));
                    } else if (currentSort === 'price') {
                        filtered.sort((a, b) => (parseFloat(b.dataset.price) || 0) - (parseFloat(a.dataset.price) || 0));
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
                        footInfo.innerHTML = `Showing <b>${showStart}</b> to <b>${showEnd}</b> of <b>${total}</b> products`;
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
                        btn.className = 'pl-page-btn' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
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
                                ell.className = 'pl-page-btn disabled';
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
