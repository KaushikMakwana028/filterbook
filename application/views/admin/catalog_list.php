<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
    /* ══════════════════════════════════════════════════════════════════
       Digital Product Catalog - Unified FilterBook Theme
       ══════════════════════════════════════════════════════════════════ */
    .ctl-view-wrap {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 4px 0 32px 0 !important;
        font-family: var(--font, 'Poppins', sans-serif);
        color: var(--ink);
    }

    /* ── Header ── */
    .ctl-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }
    .ctl-head-left h1 {
        font-size: clamp(22px, 3.5vw, 28px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink);
        margin: 0 0 3px 0;
    }
    .ctl-head-left p {
        color: var(--mut);
        font-size: 13.5px;
        margin: 0;
    }
    .ctl-head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ctl-btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--btn);
        color: #fff !important;
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.28);
        transition: all 0.15s ease;
        font-family: inherit;
    }
    .ctl-btn-add:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(10, 155, 245, 0.38);
        color: #fff !important;
    }

    /* ── Public Catalog QR Card ── */
    .ctl-qr-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        padding: 20px 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
        transition: all 0.2s ease;
    }
    .ctl-qr-thumb-wrap {
        flex: 0 0 auto;
        background: #fff;
        padding: 6px;
        border-radius: 14px;
        border: 1px solid var(--line);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        display: grid;
        place-items: center;
    }
    .ctl-qr-thumb {
        width: 96px;
        height: 96px;
        display: block;
        border-radius: 8px;
    }
    .ctl-qr-details {
        flex: 1 1 300px;
        min-width: 0;
    }
    .ctl-qr-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        background: var(--tint);
        color: var(--brand);
        padding: 3px 9px;
        border-radius: 999px;
        margin-bottom: 6px;
    }
    .ctl-qr-title {
        font-size: 17px;
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 4px 0;
    }
    .ctl-qr-desc {
        font-size: 13px;
        color: var(--mut);
        margin: 0 0 10px 0;
        line-height: 1.45;
    }
    .ctl-qr-link-box {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--soft);
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 6px 12px;
        max-width: 520px;
        font-size: 12.5px;
        color: var(--ink);
    }
    .ctl-qr-link-box i {
        color: var(--brand);
        font-size: 14px;
        flex-shrink: 0;
    }
    .ctl-qr-link-text {
        flex: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-family: monospace;
        font-size: 12px;
        color: var(--mut);
    }
    .ctl-qr-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ctl-btn-sec {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: var(--card);
        color: var(--ink) !important;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: inherit;
        white-space: nowrap;
    }
    .ctl-btn-sec:hover {
        background: var(--soft);
        color: var(--brand) !important;
        border-color: var(--brand);
    }

    /* ── Main Catalog Panel ── */
    .ctl-panel {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        overflow: hidden;
    }

    /* ── Toolbar ── */
    .ctl-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
        flex-wrap: wrap;
    }
    .ctl-search-wrap {
        flex: 1 1 340px;
        max-width: 460px;
        position: relative;
        display: flex;
        align-items: center;
    }
    .ctl-search-icon {
        position: absolute;
        left: 14px;
        color: var(--mut);
        font-size: 14px;
        pointer-events: none;
    }
    .ctl-search-input {
        width: 100%;
        background: var(--soft);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 9px 36px 9px 38px;
        font-size: 13.5px;
        color: var(--ink);
        outline: none;
        transition: all 0.15s ease;
        font-family: inherit;
    }
    .ctl-search-input:focus {
        background: var(--card);
        border-color: var(--brand);
        box-shadow: 0 0 0 3px var(--tint);
    }
    .ctl-search-input::placeholder {
        color: var(--mut);
    }
    .ctl-search-clear {
        position: absolute;
        right: 12px;
        background: none;
        border: none;
        color: var(--mut);
        font-size: 14px;
        cursor: pointer;
        padding: 0;
        display: none;
    }
    .ctl-search-clear.show {
        display: block;
    }
    .ctl-count-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        padding: 5px 12px;
        background: var(--tint);
        color: var(--brand);
        border-radius: 999px;
    }

    /* ── Column Headers ── */
    .ctl-cols {
        display: grid;
        gap: 16px;
        align-items: center;
        padding: 0 20px;
        height: 44px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        color: var(--mut);
        text-transform: uppercase;
        background: var(--soft);
        border-bottom: 1px solid var(--line);
    }
    .ctl-grid {
        grid-template-columns: 2.2fr 1.2fr 2.5fr 120px;
    }

    /* ── Product Rows ── */
    .ctl-row {
        display: grid;
        gap: 16px;
        align-items: center;
        padding: 12px 20px;
        min-height: 64px;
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

    /* Product Cell */
    .ctl-prod {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }
    .ctl-prod-img {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--line);
        background: var(--soft);
        flex-shrink: 0;
    }
    .ctl-prod-placeholder {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid var(--line);
        background: var(--soft);
        color: var(--mut);
        display: grid;
        place-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .ctl-prod-meta {
        min-width: 0;
    }
    .ctl-prod-name {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        margin-bottom: 2px;
    }
    .ctl-prod-sku {
        font-size: 11.5px;
        color: var(--mut);
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-weight: 500;
    }

    /* Price Cell */
    .ctl-price {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink);
        white-space: nowrap;
    }

    /* Description Cell */
    .ctl-desc {
        font-size: 13px;
        color: var(--mut);
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-height: 1.45;
    }

    /* Status Pill */
    .ctl-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
        width: fit-content;
    }
    .ctl-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #10b981;
    }

    /* Empty state */
    .ctl-empty {
        padding: 56px 20px;
        text-align: center;
    }
    .ctl-empty-icon {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        background: var(--tint);
        color: var(--brand);
        display: grid;
        place-content: center;
        font-size: 28px;
        margin: 0 auto 16px;
    }
    .ctl-empty h4 {
        font-size: 17px;
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 6px 0;
    }
    .ctl-empty p {
        font-size: 13px;
        color: var(--mut);
        margin: 0 0 18px 0;
    }

    /* Table Footer & Pagination */
    .ctl-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-top: 1px solid var(--line);
        background: var(--soft);
        flex-wrap: wrap;
        gap: 12px;
    }
    .ctl-foot-info {
        font-size: 12.5px;
        color: var(--mut);
    }
    .ctl-foot-info strong {
        color: var(--ink);
    }
    .ctl-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ctl-page-btn {
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border-radius: 10px;
        border: 1px solid var(--line);
        background: var(--card);
        color: var(--ink);
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: inherit;
    }
    .ctl-page-btn:hover:not(:disabled) {
        background: var(--soft);
        border-color: var(--brand);
        color: var(--brand);
    }
    .ctl-page-btn.active {
        background: var(--btn) !important;
        border-color: transparent !important;
        color: #fff !important;
        box-shadow: 0 3px 10px rgba(10, 155, 245, 0.25);
    }
    .ctl-page-btn:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .ctl-mob-label {
        display: none;
    }

    /* ── Mobile Responsive (< 960px) ── */
    @media (max-width: 960px) {
        .ctl-cols {
            display: none;
        }
        .ctl-qr-card {
            flex-direction: column;
            align-items: stretch;
            padding: 18px;
            gap: 16px;
        }
        .ctl-qr-thumb-wrap {
            align-self: center;
        }
        .ctl-qr-link-box {
            max-width: 100%;
        }
        .ctl-qr-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
        }
        .ctl-btn-sec {
            justify-content: center;
            width: 100%;
        }
        .ctl-btn-sec:first-child {
            grid-column: 1 / -1;
        }
        .ctl-row {
            display: grid;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: var(--card);
            padding: 14px 16px;
            margin-bottom: 10px;
            gap: 8px;
            grid-template-columns: 1fr auto;
            grid-template-areas:
                "prod status"
                "desc desc"
                "price price";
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
        .ctl-prod {
            grid-area: prod;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ctl-status-cell {
            grid-area: status;
            justify-self: end;
            align-self: center;
        }
        .ctl-status-cell .ctl-mob-label {
            display: none !important;
        }
        .ctl-desc {
            grid-area: desc;
            padding: 0;
            border: none;
            font-size: 12.5px;
            color: var(--mut);
        }
        .ctl-price {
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
        .ctl-price::after {
            content: "›";
            font-size: 18px;
            font-weight: 400;
            color: var(--mut);
        }
        .ctl-mob-label {
            display: none !important;
        }
        .ctl-footer {
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
    }
</style>

<?php
$adminId = (int) ($this->session->userdata('admin')['id'] ?? 0);
$publicCatalogUrl = site_url('publiccatalog/view/' . $adminId);
$qrImageUrl = 'https://quickchart.io/qr?size=240&text=' . rawurlencode($publicCatalogUrl);
?>

<div class="ctl-view-wrap">

    <!-- Page Header -->
    <div class="ctl-head">
        <div class="ctl-head-left">
            <h1>Product Catalog</h1>
            <p>Manage and showcase your digital store product catalog</p>
        </div>
        <div class="ctl-head-actions">
            <a href="<?= site_url('admin/catalog/add') ?>" class="ctl-btn-add">
                <i class="bi bi-plus-lg"></i> Add Catalog
            </a>
        </div>
    </div>

    <!-- Public Catalog QR Section -->
    <div class="ctl-qr-card">
        <div class="ctl-qr-thumb-wrap">
            <img src="<?= $qrImageUrl ?>" alt="Store Catalog QR" class="ctl-qr-thumb" />
        </div>
        <div class="ctl-qr-details">
            <span class="ctl-qr-badge"><i class="bi bi-qr-code"></i> Live Digital Store</span>
            <h3 class="ctl-qr-title">Public Catalog QR & Link</h3>
            <p class="ctl-qr-desc">Share this direct link or display the QR code in your store so customers can browse your complete product catalog anytime.</p>
            <div class="ctl-qr-link-box">
                <i class="bi bi-link-45deg"></i>
                <span class="ctl-qr-link-text"><?= htmlspecialchars($publicCatalogUrl) ?></span>
            </div>
        </div>
        <div class="ctl-qr-actions">
            <a href="<?= $publicCatalogUrl ?>" target="_blank" class="ctl-btn-sec" title="Preview Public Store">
                <i class="bi bi-box-arrow-up-right"></i> Open Catalog
            </a>
            <button type="button" class="ctl-btn-sec" onclick="copyStoreCatalogLink('<?= $publicCatalogUrl ?>')" title="Copy URL">
                <i class="bi bi-clipboard"></i> Copy Link
            </button>
            <a href="<?= $qrImageUrl ?>" download="catalog-qr.png" target="_blank" class="ctl-btn-sec" title="Download QR Image">
                <i class="bi bi-download"></i> Download QR
            </a>
        </div>
    </div>

    <!-- Catalog Table Panel -->
    <div class="ctl-panel">

        <!-- Toolbar -->
        <div class="ctl-toolbar">
            <div class="ctl-search-wrap">
                <i class="bi bi-search ctl-search-icon"></i>
                <input type="text" id="searchInput" class="ctl-search-input" placeholder="Search catalog products..." autocomplete="off">
                <button type="button" class="ctl-search-clear" id="searchClear" title="Clear search">
                    <i class="bi bi-x-circle-fill"></i>
                </button>
            </div>
            <div class="ctl-count-pill" id="productCountPill">
                <i class="bi bi-box-seam"></i> Loading products...
            </div>
        </div>

        <!-- Desktop Column Headers -->
        <div class="ctl-cols ctl-grid">
            <div>Product</div>
            <div>Price</div>
            <div>Description</div>
            <div style="text-align: right;">Status</div>
        </div>

        <!-- Table Body / List Content -->
        <div id="productTableBody">
            <div style="text-align: center; padding: 48px 20px;">
                <div class="spinner-border text-primary" role="status" style="width: 2rem; height: 2rem; border-width: 2.5px;"></div>
                <div style="margin-top: 12px; color: var(--mut); font-size: 13.5px;">Loading catalog products...</div>
            </div>
        </div>

        <!-- Table Footer -->
        <div class="ctl-footer" id="tableFooter" style="display: none;">
            <div class="ctl-foot-info" id="tableInfo">
                Showing <strong>0</strong> to <strong>0</strong> of <strong>0</strong> products
            </div>
            <div class="ctl-pagination" id="paginationContainer"></div>
        </div>

    </div>

</div>

<script>
    let currentPage = 1;
    let searchQuery = '';
    let searchTimeout = null;

    document.addEventListener('DOMContentLoaded', function() {
        loadProducts(1);

        const searchInput = document.getElementById('searchInput');
        const searchClear = document.getElementById('searchClear');

        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                searchQuery = e.target.value.trim();
                if (searchClear) {
                    searchClear.classList.toggle('show', searchQuery.length > 0);
                }

                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    currentPage = 1;
                    loadProducts(1);
                }, 400);
            });

            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    searchInput.value = '';
                    searchQuery = '';
                    if (searchClear) searchClear.classList.remove('show');
                    currentPage = 1;
                    loadProducts(1);
                }
            });
        }

        if (searchClear) {
            searchClear.addEventListener('click', function() {
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.focus();
                }
                searchQuery = '';
                searchClear.classList.remove('show');
                currentPage = 1;
                loadProducts(1);
            });
        }
    });

    function loadProducts(page) {
        currentPage = page;
        const tbody = document.getElementById('productTableBody');

        tbody.innerHTML = `
            <div style="text-align: center; padding: 48px 20px;">
                <div class="spinner-border text-primary" role="status" style="width: 2rem; height: 2rem; border-width: 2.5px;"></div>
                <div style="margin-top: 12px; color: var(--mut); font-size: 13.5px;">Loading catalog products...</div>
            </div>
        `;

        fetch('<?= site_url("admin/catalog/index") ?>?search=' + encodeURIComponent(searchQuery) + '&page=' + page, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            renderProducts(data.products || []);
            renderPagination(data);
            updateTableInfo(data);
        })
        .catch(error => {
            console.error('Error loading products:', error);
            tbody.innerHTML = `
                <div style="text-align: center; padding: 48px 20px; color: #ef4444;">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 32px;"></i>
                    <div style="margin-top: 10px; font-weight: 600; font-size: 15px;">Error loading products</div>
                    <p style="font-size: 13px; color: var(--mut); margin: 4px 0 16px 0;">Please check your connection and try again.</p>
                    <button type="button" class="ctl-btn-sec" onclick="loadProducts(${currentPage})">
                        <i class="bi bi-arrow-clockwise"></i> Retry
                    </button>
                </div>
            `;
        });
    }

    function renderProducts(products) {
        const tbody = document.getElementById('productTableBody');

        if (!products || products.length === 0) {
            tbody.innerHTML = `
                <div class="ctl-empty">
                    <div class="ctl-empty-icon"><i class="bi bi-box-seam"></i></div>
                    <h4>No Products Found</h4>
                    <p>${searchQuery ? 'No products match your search query "' + escapeHtml(searchQuery) + '".' : 'Get started by adding your first product to your digital catalog.'}</p>
                    <a href="<?= site_url('admin/catalog/add') ?>" class="ctl-btn-add" style="display: inline-flex;">
                        <i class="bi bi-plus-lg"></i> Add Product
                    </a>
                </div>
            `;
            return;
        }

        let html = '';
        products.forEach(function(p) {
            const priceNum = parseFloat(p.price || 0);
            const formattedPrice = '₹' + priceNum.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            const sku = 'SKU-' + String(p.id).padStart(5, '0');
            const editUrl = '<?= site_url("admin/catalog/edit/") ?>' + p.id;
            const desc = p.description ? escapeHtml(p.description) : '<span style="color:var(--mut); font-style:italic;">No description provided</span>';

            const imgHtml = p.image
                ? `<img src="<?= base_url('uploads/catalog/') ?>${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" class="ctl-prod-img" onerror="this.outerHTML='<div class=\\'ctl-prod-placeholder\\'><i class=\\'bi bi-image\\'></i></div>'">`
                : `<div class="ctl-prod-placeholder"><i class="bi bi-image"></i></div>`;

            html += `
                <div class="ctl-row ctl-grid" onclick="window.location='${editUrl}'" title="Click to view and edit product">
                    <div class="ctl-prod">
                        ${imgHtml}
                        <div class="ctl-prod-meta">
                            <div class="ctl-prod-name">${escapeHtml(p.name)}</div>
                            <span class="ctl-prod-sku"><i class="bi bi-tag"></i> ${sku}</span>
                        </div>
                    </div>
                    <div>
                        <span class="ctl-mob-label">Price</span>
                        <span class="ctl-price">${formattedPrice}</span>
                    </div>
                    <div>
                        <span class="ctl-mob-label">Description</span>
                        <div class="ctl-desc">${desc}</div>
                    </div>
                    <div class="ctl-status-cell" style="text-align: right;">
                        <span class="ctl-mob-label">Status</span>
                        <span class="ctl-status-pill">
                            <span class="ctl-status-dot"></span> Active
                        </span>
                    </div>
                </div>
            `;
        });

        tbody.innerHTML = html;
    }

    function renderPagination(data) {
        const footer = document.getElementById('tableFooter');
        const container = document.getElementById('paginationContainer');

        if (!data || data.total === 0 || data.total_pages <= 1) {
            footer.style.display = 'none';
            return;
        }

        footer.style.display = 'flex';

        let html = '';
        const curr = data.current_page;
        const total = data.total_pages;

        // Previous
        html += `<button type="button" class="ctl-page-btn" ${curr === 1 ? 'disabled' : ''} onclick="loadProducts(${curr - 1})" aria-label="Previous">
            <i class="bi bi-chevron-left"></i>
        </button>`;

        let start = Math.max(1, curr - 2);
        let end = Math.min(total, curr + 2);

        if (start > 1) {
            html += `<button type="button" class="ctl-page-btn" onclick="loadProducts(1)">1</button>`;
            if (start > 2) {
                html += `<button type="button" class="ctl-page-btn" disabled>...</button>`;
            }
        }

        for (let i = start; i <= end; i++) {
            html += `<button type="button" class="ctl-page-btn ${i === curr ? 'active' : ''}" onclick="loadProducts(${i})">${i}</button>`;
        }

        if (end < total) {
            if (end < total - 1) {
                html += `<button type="button" class="ctl-page-btn" disabled>...</button>`;
            }
            html += `<button type="button" class="ctl-page-btn" onclick="loadProducts(${total})">${total}</button>`;
        }

        // Next
        html += `<button type="button" class="ctl-page-btn" ${curr === total ? 'disabled' : ''} onclick="loadProducts(${curr + 1})" aria-label="Next">
            <i class="bi bi-chevron-right"></i>
        </button>`;

        container.innerHTML = html;
    }

    function updateTableInfo(data) {
        const info = document.getElementById('tableInfo');
        const pill = document.getElementById('productCountPill');

        const total = data ? (data.total || 0) : 0;
        const perPage = data ? (data.per_page || 10) : 10;
        const page = data ? (data.current_page || 1) : 1;

        if (pill) {
            pill.innerHTML = `<i class="bi bi-box-seam"></i> ${total} ${total === 1 ? 'product' : 'products'}`;
        }

        if (info) {
            if (total === 0) {
                info.innerHTML = `Showing <strong>0</strong> products`;
            } else {
                const start = ((page - 1) * perPage) + 1;
                const end = Math.min(page * perPage, total);
                info.innerHTML = `Showing <strong>${start}</strong> to <strong>${end}</strong> of <strong>${total}</strong> products`;
            }
        }
    }

    function copyStoreCatalogLink(url) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(showCopiedToast).catch(() => fallbackCopy(url));
        } else {
            fallbackCopy(url);
        }
    }

    function fallbackCopy(url) {
        const temp = document.createElement('input');
        temp.value = url;
        document.body.appendChild(temp);
        temp.select();
        try {
            document.execCommand('copy');
            showCopiedToast();
        } catch (e) {
            prompt('Copy your store link:', url);
        }
        document.body.removeChild(temp);
    }

    function showCopiedToast() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Catalog Link Copied!',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        } else {
            alert('Public Catalog Link copied to clipboard!');
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
</script>
