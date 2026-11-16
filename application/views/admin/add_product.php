<div class="page-wrapper">
    <div class="page-content">
        <style>
            /* Add Product - FilterBook Unified Theme Native */
            .ap-wrap {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: var(--font, 'Poppins', sans-serif);
                color: var(--ink);
            }

            .ap-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-bottom: 20px;
                flex-wrap: wrap;
            }

            .ap-topbar-title {
                display: flex;
                align-items: center;
                gap: 10px;
                font-size: 20px;
                font-weight: 700;
                color: var(--ink);
            }

            .ap-topbar-title i {
                font-size: 22px;
                color: var(--brand);
            }

            .ap-top-btn {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 9px 18px;
                border-radius: 12px;
                font-size: 13px;
                font-weight: 600;
                text-decoration: none !important;
                border: 1px solid var(--line);
                background: var(--card);
                color: var(--ink);
                cursor: pointer;
                transition: all 0.2s ease;
            }

            .ap-top-btn:hover {
                background: var(--tint);
                border-color: var(--brand);
                color: var(--brand);
            }

            .ap-alert {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 14px 18px;
                border-radius: 12px;
                margin-bottom: 16px;
                font-size: 13px;
                font-weight: 500;
            }

            .ap-alert.success {
                background: rgba(16, 185, 129, 0.12);
                border: 1px solid rgba(16, 185, 129, 0.25);
                color: #10b981;
            }

            .ap-alert.error {
                background: rgba(239, 68, 68, 0.12);
                border: 1px solid rgba(239, 68, 68, 0.25);
                color: #ef4444;
            }

            .ap-alert .close-alert {
                margin-left: auto;
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                font-size: 16px;
            }

            .ap-card {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 20px;
                box-shadow: var(--sh);
                margin-bottom: 22px;
                overflow: hidden;
            }

            .ap-card-head {
                display: flex;
                align-items: center;
                gap: 14px;
                padding: 18px 24px;
                border-bottom: 1px solid var(--line);
            }

            .ap-card-head .h-icon {
                width: 40px;
                height: 40px;
                border-radius: 12px;
                display: grid;
                place-content: center;
                font-size: 18px;
                background: var(--tint);
                color: var(--brand);
                flex-shrink: 0;
            }

            .ap-card-head h3 {
                font-size: 16px;
                font-weight: 700;
                color: var(--ink);
                margin: 0 0 2px;
            }

            .ap-card-head p {
                font-size: 12px;
                color: var(--mut);
                margin: 0;
            }

            .head-right {
                margin-left: auto;
            }

            .ap-section-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 11px;
                font-weight: 600;
                padding: 4px 10px;
                border-radius: 20px;
                background: var(--soft);
                color: var(--mut);
                border: 1px solid var(--line);
            }

            .ap-section-badge.filled {
                background: rgba(16, 185, 129, 0.15);
                color: #10b981;
                border-color: rgba(16, 185, 129, 0.3);
            }

            .ap-card-body {
                padding: 24px;
            }

            .ap-field {
                margin-bottom: 18px;
            }

            .ap-field label {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 600;
                color: var(--ink);
                margin-bottom: 8px;
            }

            .ap-field label i.li {
                color: var(--brand);
                font-size: 15px;
            }

            .ap-field label .req::after {
                content: " *";
                color: #ef4444;
            }

            .ap-field label .opt {
                font-size: 11px;
                font-weight: 500;
                color: var(--mut);
                margin-left: 6px;
            }

            .iw {
                position: relative;
                display: flex;
                align-items: center;
            }

            .iw .fi {
                position: absolute;
                left: 14px;
                color: var(--mut);
                font-size: 16px;
                pointer-events: none;
            }

            .iw input.fc, .iw select.fs {
                width: 100%;
                padding: 10px 14px 10px 42px;
                border-radius: 12px;
                border: 1px solid var(--line);
                background: var(--card);
                color: var(--ink);
                font-size: 13.5px;
                outline: none;
                transition: border-color 0.2s, box-shadow 0.2s;
            }

            .iw input.fc:focus, .iw select.fs:focus {
                border-color: var(--brand);
                box-shadow: 0 0 0 3px var(--tint);
            }

            .iw .status-icon {
                position: absolute;
                right: 12px;
                font-size: 16px;
                display: none;
            }

            .ap-field.is-valid .iw .valid-ico {
                display: block;
                color: #10b981;
            }

            .ap-field.is-invalid .iw .invalid-ico {
                display: block;
                color: #ef4444;
            }

            .ap-field.is-invalid .fc, .ap-field.is-invalid .fs, .ap-field.is-invalid .ap-price-input {
                border-color: #ef4444 !important;
            }

            .inv-msg {
                display: none;
                font-size: 11px;
                color: #ef4444;
                margin-top: 5px;
            }

            .ap-field.is-invalid .inv-msg {
                display: flex;
                align-items: center;
                gap: 4px;
            }

            .ap-field-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-top: 5px;
                font-size: 11px;
                color: var(--mut);
            }

            .hint {
                font-size: 11px;
                color: var(--mut);
                margin-top: 4px;
                display: flex;
                align-items: center;
                gap: 4px;
            }

            /* Unit Cards */
            .ap-units {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 12px;
            }
            @media (max-width: 600px) {
                .ap-units {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            .ap-unit {
                position: relative;
                cursor: pointer;
                margin: 0;
            }

            .ap-unit input[type="radio"] {
                position: absolute;
                opacity: 0;
                width: 0;
                height: 0;
            }

            .ap-unit-inner {
                display: flex;
                flex-direction: column;
                align-items: center;
                padding: 14px 10px;
                border: 1.5px solid var(--line);
                border-radius: 14px;
                background: var(--card);
                color: var(--ink);
                transition: all 0.2s ease;
                text-align: center;
                gap: 4px;
            }

            .ap-unit-inner .u-ico {
                font-size: 24px;
                line-height: 1;
                margin-bottom: 4px;
            }

            .ap-unit-inner .u-name {
                font-weight: 700;
                font-size: 13px;
                color: var(--ink);
            }

            .ap-unit-inner small {
                font-size: 11px;
                color: var(--mut);
            }

            .ap-unit .u-check {
                position: absolute;
                top: 8px;
                right: 8px;
                width: 18px;
                height: 18px;
                border-radius: 50%;
                background: var(--brand);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 11px;
                opacity: 0;
                transform: scale(0.5);
                transition: all 0.15s ease;
            }

            .ap-unit.active .ap-unit-inner {
                border-color: var(--brand);
                background: var(--tint);
            }

            .ap-unit.active .ap-unit-inner .u-name {
                color: var(--brand);
            }

            .ap-unit.active .u-check {
                opacity: 1;
                transform: scale(1);
            }

            /* Price Inputs */
            .ap-price-wrap {
                display: flex;
                align-items: center;
            }

            .ap-price-symbol {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 42px;
                height: 42px;
                background: var(--soft);
                border: 1px solid var(--line);
                border-right: none;
                border-radius: 12px 0 0 12px;
                color: var(--ink);
                font-weight: 700;
                font-size: 15px;
            }

            .ap-price-input {
                flex: 1;
                height: 42px;
                padding: 10px 14px;
                border-radius: 0 12px 12px 0;
                border: 1px solid var(--line);
                background: var(--card);
                color: var(--ink);
                font-size: 14px;
                font-weight: 600;
                outline: none;
                transition: border-color 0.2s, box-shadow 0.2s;
            }

            .ap-price-input:focus {
                border-color: var(--brand);
                box-shadow: 0 0 0 3px var(--tint);
            }

            /* Quick Stats */
            .ap-quick-stats {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 14px;
                margin-top: 18px;
            }
            @media (max-width: 600px) {
                .ap-quick-stats {
                    grid-template-columns: 1fr;
                }
            }

            .ap-quick-stat {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 16px;
                padding: 16px;
                text-align: center;
                box-shadow: var(--sh);
            }

            .ap-quick-stat .qs-icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                display: grid;
                place-content: center;
                font-size: 16px;
                margin: 0 auto 8px;
                background: var(--tint);
                color: var(--brand);
            }

            .ap-quick-stat .qs-val {
                font-size: 18px;
                font-weight: 700;
                color: var(--ink);
                margin-bottom: 2px;
            }

            .ap-quick-stat .qs-label {
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
                color: var(--mut);
                letter-spacing: .04em;
            }

            /* Review Section */
            .ap-review {
                background: var(--soft);
                border: 1px solid var(--line);
                border-radius: 16px;
                padding: 20px;
            }

            .ap-review-head {
                display: flex;
                align-items: center;
                gap: 14px;
                margin-bottom: 18px;
            }

            .ap-review-ico {
                width: 48px;
                height: 48px;
                border-radius: 14px;
                background: var(--tint);
                color: var(--brand);
                font-size: 22px;
                display: grid;
                place-content: center;
                flex-shrink: 0;
            }

            .ap-review-name {
                font-size: 16px;
                font-weight: 700;
                color: var(--ink);
                margin-bottom: 4px;
            }

            .ap-review-tags {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }

            .ap-review-tag {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 3px 10px;
                border-radius: 8px;
                font-size: 11px;
                font-weight: 600;
                background: var(--card);
                color: var(--mut);
                border: 1px solid var(--line);
            }

            .ap-review-details {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 12px;
            }
            @media (max-width: 768px) {
                .ap-review-details {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            .ap-review-item {
                display: flex;
                align-items: center;
                gap: 10px;
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 12px;
            }

            .ap-review-item .ri-icon {
                width: 32px;
                height: 32px;
                border-radius: 8px;
                background: var(--tint);
                color: var(--brand);
                display: grid;
                place-content: center;
                font-size: 14px;
                flex-shrink: 0;
            }

            .ap-review-item small {
                font-size: 11px;
                color: var(--mut);
                display: block;
            }

            .ap-review-item .ri-val {
                font-size: 13px;
                font-weight: 700;
                color: var(--ink);
            }

            /* Footer Bar */
            .ap-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 18px 24px;
                border-top: 1px solid var(--line);
                background: var(--card);
                gap: 14px;
                flex-wrap: wrap;
            }

            .ap-footer-left {
                font-size: 12px;
                color: var(--mut);
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .ap-footer-right {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .ap-btn-reset {
                padding: 10px 18px;
                border-radius: 12px;
                font-size: 13px;
                font-weight: 600;
                background: var(--card);
                border: 1px solid var(--line);
                color: var(--mut);
                cursor: pointer;
                transition: all 0.2s;
            }
            .ap-btn-reset:hover {
                background: var(--soft);
                color: var(--ink);
            }

            .ap-btn-save {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 10px 22px;
                border-radius: 12px;
                font-size: 13px;
                font-weight: 600;
                background: var(--btn);
                color: #fff !important;
                border: none;
                cursor: pointer;
                box-shadow: 0 4px 14px rgba(10, 155, 245, .3);
                transition: transform 0.2s, box-shadow 0.2s;
            }
            .ap-btn-save:hover {
                transform: translateY(-1px);
                box-shadow: 0 6px 18px rgba(10, 155, 245, .4);
            }
            .ap-btn-save.loading .spinner {
                display: inline-block;
                width: 14px;
                height: 14px;
                border: 2px solid #fff;
                border-right-color: transparent;
                border-radius: 50%;
                animation: spin 0.6s linear infinite;
            }
            .ap-btn-save.loading .btn-text {
                display: none;
            }
            .ap-btn-save.loading .load-text {
                display: inline-block;
            }
            .ap-btn-save .load-text {
                display: none;
            }
            @keyframes spin {
                to { transform: rotate(360deg); }
            }
        </style>

        <div class="ap-wrap">

            <!-- Top Bar -->
            <div class="ap-topbar">
                <div class="ap-topbar-title">
                    <i class="bi bi-box-seam bx bx-package"></i> Add New Product
                </div>
                <a href="<?= site_url('admin/product') ?>" class="ap-top-btn">
                    <i class="bi bi-arrow-left bx bx-arrow-back"></i> Back to Products
                </a>
            </div>

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="ap-alert success">
                    <i class="bi bi-check-circle-fill bx bx-check-circle"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg bx bx-x"></i></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="ap-alert error">
                    <i class="bi bi-exclamation-triangle-fill bx bx-error-circle"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                    <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg bx bx-x"></i></button>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="post" action="<?= site_url('admin/product/save') ?>" id="productForm" novalidate>

                <!-- Basic Info Card -->
                <div class="ap-card">
                    <div class="ap-card-head">
                        <div class="h-icon"><i class="bi bi-box-seam bx bx-package"></i></div>
                        <div>
                            <h3>Basic Information</h3>
                            <p>Product name, category and brand</p>
                        </div>
                        <div class="head-right">
                            <span class="ap-section-badge" id="badgeBasic"><i class="bi bi-circle bx bx-circle"></i> Pending</span>
                        </div>
                    </div>
                    <div class="ap-card-body">

                        <div class="ap-field" data-track="basic">
                            <label>
                                <i class="bi bi-tag bx bx-purchase-tag-alt li"></i> Product Name <span class="req"></span>
                            </label>
                            <div class="iw">
                                <i class="bi bi-type bx bx-text fi"></i>
                                <input type="text" name="name" id="productName" class="fc has-right"
                                    placeholder="e.g. Samsung Galaxy S24 Ultra" required maxlength="150"
                                    autocomplete="off">
                                <i class="bi bi-check-circle bx bx-check-circle status-icon valid-ico"></i>
                                <i class="bi bi-exclamation-circle bx bx-error-circle status-icon invalid-ico"></i>
                            </div>
                            <div class="inv-msg"><i class="bi bi-exclamation-triangle bx bx-error-circle"></i> Please enter product name.</div>
                            <div class="ap-field-footer">
                                <span class="hint"><i class="bi bi-info-circle bx bx-info-circle"></i> Enter a unique, descriptive name</span>
                                <span class="char-count"><span id="nameCharCount">0</span>/150</span>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="ap-field" data-track="basic">
                                    <label>
                                        <i class="bi bi-folder bx bx-category li"></i> Category <span class="req"></span>
                                    </label>
                                    <div class="iw">
                                        <i class="bi bi-folder2-open bx bx-folder fi"></i>
                                        <select name="category_id" id="categorySelect" class="fs" required>
                                            <option value="">-- Select Category --</option>
                                            <?php foreach ($categories as $cat) { ?>
                                                <option value="<?= $cat->id ?>"><?= htmlspecialchars($cat->name) ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="inv-msg"><i class="bi bi-exclamation-triangle bx bx-error-circle"></i> Please select a category.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ap-field" data-track="basic">
                                    <label>
                                        <i class="bi bi-shop bx bx-store li"></i> Brand <span class="opt">Optional</span>
                                    </label>
                                    <div class="iw">
                                        <i class="bi bi-award bx bx-diamond fi"></i>
                                        <input type="text" name="brand" id="productBrand" class="fc"
                                            placeholder="e.g. Samsung, Apple" maxlength="100">
                                    </div>
                                    <div class="hint"><i class="bi bi-info-circle bx bx-info-circle"></i> Manufacturer or brand name</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Pricing & Stock Card -->
                <div class="ap-card">
                    <div class="ap-card-head">
                        <div class="h-icon"><i class="bi bi-currency-rupee bx bx-dollar-circle"></i></div>
                        <div>
                            <h3>Pricing & Stock</h3>
                            <p>Unit type, quantity and purchase price</p>
                        </div>
                        <div class="head-right">
                            <span class="ap-section-badge" id="badgePricing"><i class="bi bi-circle bx bx-circle"></i> Pending</span>
                        </div>
                    </div>
                    <div class="ap-card-body">

                        <div class="ap-field" data-track="pricing">
                            <label><i class="bi bi-box bx bx-cube li"></i> Unit Type</label>
                            <div class="ap-units">
                                <label class="ap-unit active">
                                    <input type="radio" name="unit" value="pcs" checked>
                                    <div class="ap-unit-inner">
                                        <div class="u-ico">📦</div>
                                        <span class="u-name">PCS</span>
                                        <small>Pieces</small>
                                    </div>
                                    <div class="u-check"><i class="bi bi-check bx bx-check"></i></div>
                                </label>
                                <label class="ap-unit">
                                    <input type="radio" name="unit" value="box">
                                    <div class="ap-unit-inner">
                                        <div class="u-ico">📋</div>
                                        <span class="u-name">BOX</span>
                                        <small>Boxes</small>
                                    </div>
                                    <div class="u-check"><i class="bi bi-check bx bx-check"></i></div>
                                </label>
                                <label class="ap-unit">
                                    <input type="radio" name="unit" value="liter">
                                    <div class="ap-unit-inner">
                                        <div class="u-ico">🧴</div>
                                        <span class="u-name">LITER</span>
                                        <small>Liters</small>
                                    </div>
                                    <div class="u-check"><i class="bi bi-check bx bx-check"></i></div>
                                </label>
                                <label class="ap-unit">
                                    <input type="radio" name="unit" value="kg">
                                    <div class="ap-unit-inner">
                                        <div class="u-ico">⚖️</div>
                                        <span class="u-name">KG</span>
                                        <small>Kilograms</small>
                                    </div>
                                    <div class="u-check"><i class="bi bi-check bx bx-check"></i></div>
                                </label>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="ap-field" data-track="pricing">
                                    <label><i class="bi bi-hash bx bx-hash li"></i> Quantity <span class="req"></span></label>
                                    <div class="iw">
                                        <i class="bi bi-layers bx bx-layer fi"></i>
                                        <input type="number" name="quantity" id="productQty" class="fc"
                                            placeholder="Enter quantity" min="0" required>
                                    </div>
                                    <div class="inv-msg"><i class="bi bi-exclamation-triangle bx bx-error-circle"></i> Please enter quantity.</div>
                                    <div class="hint"><i class="bi bi-info-circle bx bx-info-circle"></i> Number of units in stock</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ap-field" data-track="pricing">
                                    <label><i class="bi bi-currency-rupee bx bx-dollar-circle li"></i> Purchase Price <span class="req"></span></label>
                                    <div class="ap-price-wrap">
                                        <div class="ap-price-symbol"><span>₹</span></div>
                                        <input type="number" name="purchase_price" id="purchasePrice"
                                            class="ap-price-input" placeholder="0.00" min="0" step="0.01" required>
                                    </div>
                                    <div class="inv-msg"><i class="bi bi-exclamation-triangle bx bx-error-circle"></i> Please enter purchase price.</div>
                                    <div class="hint"><i class="bi bi-info-circle bx bx-info-circle"></i> Cost price from supplier</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ap-field" data-track="pricing">
                                    <label><i class="bi bi-tag bx bx-wallet li"></i> Sell Price <span class="opt">Optional</span></label>
                                    <div class="ap-price-wrap">
                                        <div class="ap-price-symbol"><span>₹</span></div>
                                        <input type="number" name="sell_price" id="sellPrice" class="ap-price-input"
                                            placeholder="0.00" min="0" step="0.01">
                                    </div>
                                    <div class="hint"><i class="bi bi-info-circle bx bx-info-circle"></i> Selling price shown in orders and product list</div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="ap-quick-stats">
                            <div class="ap-quick-stat">
                                <div class="qs-icon"><i class="bi bi-box bx bx-cube"></i></div>
                                <div class="qs-val" id="qsUnit">PCS</div>
                                <div class="qs-label">Unit</div>
                            </div>
                            <div class="ap-quick-stat">
                                <div class="qs-icon"><i class="bi bi-layers bx bx-layer"></i></div>
                                <div class="qs-val" id="qsQty">0</div>
                                <div class="qs-label">Quantity</div>
                            </div>
                            <div class="ap-quick-stat">
                                <div class="qs-icon"><i class="bi bi-currency-rupee bx bx-rupee"></i></div>
                                <div class="qs-val" id="qsTotal">₹0</div>
                                <div class="qs-label">Total Value</div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Review & Save Card -->
                <div class="ap-card">
                    <div class="ap-card-head">
                        <div class="h-icon"><i class="bi bi-shield-check bx bx-check-shield"></i></div>
                        <div>
                            <h3>Review & Save</h3>
                            <p>Verify details before saving</p>
                        </div>
                    </div>
                    <div class="ap-card-body">

                        <div class="ap-review">
                            <div class="ap-review-head">
                                <div class="ap-review-ico"><i class="bi bi-box-seam bx bx-package"></i></div>
                                <div>
                                    <div class="ap-review-name" id="reviewName">Product Name</div>
                                    <div class="ap-review-tags">
                                        <span class="ap-review-tag" id="reviewCategory"><i class="bi bi-folder bx bx-category"></i> Category</span>
                                        <span class="ap-review-tag" id="reviewBrand"><i class="bi bi-shop bx bx-store"></i> Brand</span>
                                    </div>
                                </div>
                            </div>

                            <div class="ap-review-details">
                                <div class="ap-review-item">
                                    <div class="ri-icon"><i class="bi bi-box bx bx-cube"></i></div>
                                    <div>
                                        <small>Unit Type</small>
                                        <div class="ri-val" id="reviewUnit">PCS</div>
                                    </div>
                                </div>
                                <div class="ap-review-item">
                                    <div class="ri-icon"><i class="bi bi-layers bx bx-layer"></i></div>
                                    <div>
                                        <small>Quantity</small>
                                        <div class="ri-val" id="reviewQty">0</div>
                                    </div>
                                </div>
                                <div class="ap-review-item">
                                    <div class="ri-icon"><i class="bi bi-currency-rupee bx bx-dollar-circle"></i></div>
                                    <div>
                                        <small>Purchase Price</small>
                                        <div class="ri-val" id="reviewPrice">₹0.00</div>
                                    </div>
                                </div>
                                <div class="ap-review-item">
                                    <div class="ri-icon"><i class="bi bi-tag bx bx-wallet"></i></div>
                                    <div>
                                        <small>Sell Price</small>
                                        <div class="ri-val" id="reviewSellPrice">₹0.00</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="ap-footer">
                        <div class="ap-footer-left">
                            <i class="bi bi-info-circle bx bx-info-circle"></i> All required fields must be filled
                        </div>
                        <div class="ap-footer-right">
                            <button type="reset" class="ap-btn-reset" id="resetBtn">
                                <i class="bi bi-arrow-counterclockwise bx bx-reset"></i> Reset
                            </button>
                            <button type="submit" class="ap-btn-save" id="saveBtn">
                                <span class="spinner"></span>
                                <span class="btn-text"><i class="bi bi-check-all bx bx-check-double"></i> Save Product</span>
                                <span class="load-text">Saving...</span>
                            </button>
                        </div>
                    </div>
                </div>

            </form>

        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function () {

                // Character Counts
                $('#productName').on('input', function () {
                    let len = $(this).val().length;
                    $('#nameCharCount').text(len);
                    updateAll();
                });

                // Unit Cards
                $('.ap-unit input[type="radio"]').change(function () {
                    $('.ap-unit').removeClass('active');
                    $(this).closest('.ap-unit').addClass('active');
                    updateAll();
                });

                // Live Updates
                $('#categorySelect, #productBrand, #purchasePrice, #sellPrice, #productQty').on('input change', updateAll);

                function updateAll() {
                    updateReview();
                    updateQuickStats();
                    updateSectionBadges();
                }

                function updateReview() {
                    let name = $('#productName').val() || 'Product Name';
                    let cat = $('#categorySelect option:selected').text().trim();
                    let brand = $('#productBrand').val() || 'Brand';
                    let unit = $('input[name="unit"]:checked').val().toUpperCase();
                    let price = parseFloat($('#purchasePrice').val()) || 0;
                    let sellPrice = parseFloat($('#sellPrice').val()) || 0;
                    let qty = $('#productQty').val() || '0';

                    if (cat === '-- Select Category --') cat = 'Category';

                    $('#reviewName').text(name);
                    $('#reviewCategory').html('<i class="bi bi-folder bx bx-category"></i> ' + cat);
                    $('#reviewBrand').html('<i class="bi bi-shop bx bx-store"></i> ' + brand);
                    $('#reviewUnit').text(unit);
                    $('#reviewPrice').text('₹' + price.toFixed(2));
                    $('#reviewSellPrice').text('₹' + sellPrice.toFixed(2));
                    $('#reviewQty').text(qty);
                }

                function updateQuickStats() {
                    let unit = $('input[name="unit"]:checked').val().toUpperCase();
                    let qty = parseInt($('#productQty').val()) || 0;
                    let price = parseFloat($('#sellPrice').val()) || parseFloat($('#purchasePrice').val()) || 0;
                    let total = qty * price;

                    $('#qsUnit').text(unit);
                    $('#qsQty').text(qty);
                    $('#qsTotal').text('₹' + (total >= 1000 ? (total / 1000).toFixed(1) + 'k' : total.toFixed(0)));
                }

                function updateSectionBadges() {
                    // Basic
                    let basicDone = $('#productName').val().trim() && $('#categorySelect').val();
                    let $bb = $('#badgeBasic');
                    if (basicDone) {
                        $bb.addClass('filled').html('<i class="bi bi-check-circle-fill bx bx-check-circle"></i> Complete');
                    } else {
                        $bb.removeClass('filled').html('<i class="bi bi-circle bx bx-circle"></i> Pending');
                    }

                    // Pricing
                    let pricingDone = $('#productQty').val() && $('#purchasePrice').val();
                    let $bp = $('#badgePricing');
                    if (pricingDone) {
                        $bp.addClass('filled').html('<i class="bi bi-check-circle-fill bx bx-check-circle"></i> Complete');
                    } else {
                        $bp.removeClass('filled').html('<i class="bi bi-circle bx bx-circle"></i> Pending');
                    }
                }

                // Validation
                $('#productForm').on('submit', function (e) {
                    let form = this;
                    let isValid = true;

                    $(form).find('.ap-field').removeClass('is-invalid is-valid');

                    $(form).find('[required]').each(function () {
                        let $f = $(this);
                        let $af = $f.closest('.ap-field');
                        let val = $.trim($f.val());

                        if (!val || !this.checkValidity()) {
                            $af.addClass('is-invalid');
                            isValid = false;
                        } else {
                            $af.addClass('is-valid');
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();
                        let $first = $(form).find('.ap-field.is-invalid').first();
                        if ($first.length) {
                            $('html, body').animate({ scrollTop: $first.offset().top - 100 }, 400);
                            $first.find('input, select, textarea').first().focus();
                        }
                        return false;
                    }

                    $('#saveBtn').addClass('loading').prop('disabled', true);
                });

                // Real-time Validation
                $(document).on('input change', '.ap-field .fc, .ap-field .fs, .ap-field .ap-price-input', function () {
                    let $f = $(this);
                    let $af = $f.closest('.ap-field');

                    if ($f.prop('required')) {
                        if ($.trim($f.val()) && this.checkValidity()) {
                            $af.removeClass('is-invalid').addClass('is-valid');
                        }
                    } else {
                        $af.removeClass('is-invalid');
                    }
                });

                // Reset
                $('#resetBtn').on('click', function () {
                    setTimeout(function () {
                        $('.ap-field').removeClass('is-invalid is-valid');
                        $('.ap-unit').removeClass('active');
                        $('.ap-unit input[value="pcs"]').prop('checked', true).closest('.ap-unit').addClass('active');
                        updateAll();
                    }, 50);
                });

                updateAll();
            });
        </script>
    </div>
</div>
