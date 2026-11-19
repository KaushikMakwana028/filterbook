<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
    /* ══════ Add Product · Filter Book Unified Theme ══════ */
    .prd-view-wrap {
        padding: 4px 0 32px 0;
        font-family: var(--font, 'Poppins', sans-serif);
        color: var(--ink);
        width: 100%;
    }

    /* ── Page Header ── */
    .prd-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    .prd-head-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .prd-head-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--brand, #0a9bf5) 0%, var(--link, #1a7fe0) 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(10, 155, 245, 0.25);
    }

    .prd-head-left h1 {
        font-size: clamp(22px, 3.5vw, 26px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink);
        margin: 0 0 4px 0;
    }

    .prd-head-left p {
        color: var(--mut);
        font-size: 13.5px;
        margin: 0;
    }

    .prd-head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .prd-btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--card);
        color: var(--ink) !important;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 10px 20px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .prd-btn-back:hover {
        background: var(--soft);
        color: var(--brand) !important;
        border-color: var(--brand);
    }

    /* ── Flash Alerts ── */
    .prd-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        border-radius: 14px;
        margin-bottom: 20px;
        font-size: 13.5px;
        font-weight: 500;
    }

    .prd-alert.success {
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.25);
        color: #10b981;
    }

    .prd-alert.error {
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.25);
        color: #ef4444;
    }

    .prd-alert .close-alert {
        margin-left: auto;
        background: none;
        border: none;
        color: inherit;
        cursor: pointer;
        font-size: 16px;
    }

    /* ── Card Styles ── */
    .prd-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        margin-bottom: 22px;
        overflow: hidden;
        width: 100%;
    }

    .prd-card-head {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 24px;
        border-bottom: 1px solid var(--line);
    }

    .prd-card-head .h-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        background: var(--tint);
        color: var(--brand);
        flex-shrink: 0;
    }

    .prd-card-head h3 {
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 2px;
    }

    .prd-card-head p {
        font-size: 12.5px;
        color: var(--mut);
        margin: 0;
    }

    .head-right {
        margin-left: auto;
    }

    .prd-section-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 20px;
        background: var(--soft);
        color: var(--mut);
        border: 1px solid var(--line);
    }

    .prd-section-badge.filled {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border-color: rgba(16, 185, 129, 0.3);
    }

    .prd-card-body {
        padding: 24px;
    }

    /* ── Form Fields ── */
    .prd-field {
        margin-bottom: 20px;
    }

    .prd-field label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 8px;
    }

    .prd-field label i.li {
        color: var(--brand);
        font-size: 15px;
    }

    .prd-field label .req::after {
        content: " *";
        color: #ef4444;
    }

    .prd-field label .opt {
        font-size: 11px;
        font-weight: 500;
        color: var(--mut);
        margin-left: 6px;
    }

    .iw {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    .iw .fi {
        position: absolute !important;
        left: 14px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: var(--mut) !important;
        font-size: 16px !important;
        pointer-events: none !important;
        z-index: 5 !important;
    }

    .iw input.fc,
    .iw select.fs {
        width: 100% !important;
        height: 44px !important;
        padding: 10px 16px 10px 48px !important;
        border-radius: 12px !important;
        border: 1px solid var(--line) !important;
        background: var(--card) !important;
        color: var(--ink) !important;
        font-size: 13.5px !important;
        font-family: inherit;
        outline: none !important;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .iw input.fc:focus,
    .iw select.fs:focus {
        border-color: var(--brand) !important;
        box-shadow: 0 0 0 3px var(--tint) !important;
    }

    .iw .status-icon {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 16px;
        display: none;
        z-index: 5;
    }

    .prd-field.is-valid .iw .valid-ico {
        display: block;
        color: #10b981;
    }

    .prd-field.is-invalid .iw .invalid-ico {
        display: block;
        color: #ef4444;
    }

    .prd-field.is-invalid .fc,
    .prd-field.is-invalid .fs,
    .prd-field.is-invalid .prd-price-input {
        border-color: #ef4444 !important;
    }

    .inv-msg {
        display: none;
        font-size: 11.5px;
        color: #ef4444;
        margin-top: 5px;
    }

    .prd-field.is-invalid .inv-msg {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .prd-field-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 6px;
        font-size: 11.5px;
        color: var(--mut);
    }

    .hint {
        font-size: 11.5px;
        color: var(--mut);
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* ── Unit Selection Cards ── */
    .prd-units {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        max-width: 520px;
    }

    .prd-unit {
        flex: 1 1 110px;
        max-width: 125px;
        min-width: 90px;
        position: relative;
        cursor: pointer;
        margin: 0;
        user-select: none;
        display: block;
    }

    /* Hide native radio button completely to prevent rogue blue dot */
    .prd-unit input[type="radio"] {
        position: absolute !important;
        opacity: 0 !important;
        width: 0 !important;
        height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        pointer-events: none !important;
        display: none !important;
        visibility: hidden !important;
        appearance: none !important;
        -webkit-appearance: none !important;
    }

    .prd-unit-inner {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 12px 10px;
        border: 1.5px solid var(--line);
        border-radius: 14px;
        background: var(--card);
        color: var(--ink);
        transition: all 0.2s ease;
        text-align: center;
        gap: 4px;
        width: 100%;
        box-sizing: border-box;
    }

    .prd-unit-inner .u-ico {
        font-size: 24px;
        line-height: 1;
        margin-bottom: 4px;
    }

    .prd-unit-inner .u-name {
        font-weight: 700;
        font-size: 13px;
        color: var(--ink);
    }

    .prd-unit-inner small {
        font-size: 11px;
        color: var(--mut);
    }

    .prd-unit .u-check {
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

    .prd-unit.active .prd-unit-inner {
        border-color: var(--brand);
        background: var(--tint);
    }

    .prd-unit.active .prd-unit-inner .u-name {
        color: var(--brand);
    }

    .prd-unit.active .u-check {
        opacity: 1;
        transform: scale(1);
    }

    /* ── Price Inputs ── */
    .prd-price-wrap {
        display: flex;
        align-items: center;
        width: 100%;
    }

    .prd-price-symbol {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        background: var(--soft);
        border: 1px solid var(--line);
        border-right: none;
        border-radius: 12px 0 0 12px;
        color: var(--ink);
        font-weight: 700;
        font-size: 15px;
        flex-shrink: 0;
    }

    .prd-price-input {
        flex: 1;
        height: 44px;
        padding: 10px 14px !important;
        border-radius: 0 12px 12px 0 !important;
        border: 1px solid var(--line);
        background: var(--card);
        color: var(--ink);
        font-size: 14px;
        font-weight: 600;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .prd-price-input:focus {
        border-color: var(--brand);
        box-shadow: 0 0 0 3px var(--tint);
    }

    /* ── Quick Stats ── */
    .prd-quick-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .prd-quick-stats {
            grid-template-columns: 1fr;
        }
    }

    .prd-quick-stat {
        background: var(--soft);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 16px;
        text-align: center;
    }

    .prd-quick-stat .qs-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        margin: 0 auto 8px;
        background: var(--tint);
        color: var(--brand);
    }

    .prd-quick-stat .qs-val {
        font-size: 18px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 2px;
    }

    .prd-quick-stat .qs-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--mut);
        letter-spacing: .04em;
    }

    /* ── Review Section ── */
    .prd-review {
        background: var(--soft);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 20px;
    }

    .prd-review-head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 18px;
    }

    .prd-review-ico {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: var(--tint);
        color: var(--brand);
        font-size: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .prd-review-name {
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 4px;
    }

    .prd-review-tags {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .prd-review-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 600;
        background: var(--card);
        color: var(--mut);
        border: 1px solid var(--line);
    }

    .prd-review-details {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
    }

    @media (max-width: 768px) {
        .prd-review-details {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .prd-review-item {
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 12px;
    }

    .prd-review-item .ri-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: var(--tint);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .prd-review-item small {
        font-size: 11px;
        color: var(--mut);
        display: block;
    }

    .prd-review-item .ri-val {
        font-size: 13px;
        font-weight: 700;
        color: var(--ink);
    }

    /* ── Footer Bar ── */
    .prd-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px;
        border-top: 1px solid var(--line);
        background: var(--card);
        gap: 14px;
        flex-wrap: wrap;
    }

    .prd-footer-left {
        font-size: 12.5px;
        color: var(--mut);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .prd-footer-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .prd-btn-reset {
        padding: 10px 18px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        background: var(--card);
        border: 1px solid var(--line);
        color: var(--mut);
        cursor: pointer;
        transition: all 0.2s;
    }

    .prd-btn-reset:hover {
        background: var(--soft);
        color: var(--ink);
    }

    .prd-btn-save {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 24px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        background: var(--btn);
        color: #fff !important;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(10, 155, 245, .3);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .prd-btn-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(10, 155, 245, .4);
    }

    .prd-btn-save.loading .spinner {
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 2px solid #fff;
        border-right-color: transparent;
        border-radius: 50%;
        animation: spin 0.6s linear infinite;
    }

    .prd-btn-save.loading .btn-text {
        display: none;
    }

    .prd-btn-save.loading .load-text {
        display: inline-block;
    }

    .prd-btn-save .load-text {
        display: none;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* ── Mobile Responsive ── */
    @media (max-width: 768px) {
        .prd-head {
            flex-direction: column;
            align-items: flex-start;
            gap: 14px;
        }

        .prd-head-actions {
            width: 100%;
        }

        .prd-btn-back {
            width: 100%;
            justify-content: center;
        }

        .prd-footer {
            flex-direction: column;
            align-items: stretch;
        }

        .prd-footer-right {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .prd-btn-save,
        .prd-btn-reset {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="prd-view-wrap">

    <!-- Page Header -->
    <div class="prd-head">
        <div class="prd-head-left">
            <div class="prd-head-avatar">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <h1>Add New Product</h1>
                <p>Add inventory item, pricing, category, and unit specifications</p>
            </div>
        </div>
        <div class="prd-head-actions">
            <a href="<?= site_url('admin/product') ?>" class="prd-btn-back">
                <i class="bi bi-arrow-left"></i> Back to Products
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="prd-alert success">
            <i class="bi bi-check-circle-fill"></i>
            <span><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
            <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="prd-alert error">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
            <button class="close-alert" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
        </div>
    <?php endif; ?>

    <!-- Form -->
    <form method="post" action="<?= site_url('admin/product/save') ?>" id="productForm" novalidate>

        <!-- Basic Info Card -->
        <div class="prd-card">
            <div class="prd-card-head">
                <div class="h-icon"><i class="bi bi-box-seam"></i></div>
                <div>
                    <h3>Basic Information</h3>
                    <p>Product name, category and brand</p>
                </div>
                <div class="head-right">
                    <span class="prd-section-badge" id="badgeBasic"><i class="bi bi-circle"></i> Pending</span>
                </div>
            </div>
            <div class="prd-card-body">

                <div class="prd-field" data-track="basic">
                    <label>
                        <i class="bi bi-tag li"></i> Product Name <span class="req"></span>
                    </label>
                    <div class="iw">
                        <i class="bi bi-type fi"></i>
                        <input type="text" name="name" id="productName" class="fc has-right"
                            placeholder="e.g. RO Membrane 75 GPD" required maxlength="150"
                            autocomplete="off">
                        <i class="bi bi-check-circle status-icon valid-ico"></i>
                        <i class="bi bi-exclamation-circle status-icon invalid-ico"></i>
                    </div>
                    <div class="inv-msg"><i class="bi bi-exclamation-triangle"></i> Please enter product name.</div>
                    <div class="prd-field-footer">
                        <span class="hint"><i class="bi bi-info-circle"></i> Enter a unique, descriptive name</span>
                        <span class="char-count"><span id="nameCharCount">0</span>/150</span>
                    </div>
                </div>

                <div class="row g-3">
                    <?php /* Category commented out as per request
                    <div class="col-md-6">
                        <div class="prd-field" data-track="basic">
                            <label>
                                <i class="bi bi-folder li"></i> Category <span class="req"></span>
                            </label>
                            <div class="iw">
                                <i class="bi bi-folder2-open fi"></i>
                                <select name="category_id" id="categorySelect" class="fs">
                                    <option value="">-- Select Category --</option>
                                    <?php foreach ($categories as $cat) { ?>
                                        <option value="<?= $cat->id ?>"><?= htmlspecialchars($cat->name) ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="inv-msg"><i class="bi bi-exclamation-triangle"></i> Please select a category.</div>
                        </div>
                    </div>
                    */ ?>
                    <div class="col-md-12">
                        <div class="prd-field" data-track="basic">
                            <label>
                                <i class="bi bi-shop li"></i> Brand <span class="opt">Optional</span>
                            </label>
                            <div class="iw">
                                <i class="bi bi-award fi"></i>
                                <input type="text" name="brand" id="productBrand" class="fc"
                                    placeholder="e.g. Kent, Aquaguard, Pureit" maxlength="100">
                            </div>
                            <div class="hint"><i class="bi bi-info-circle"></i> Manufacturer or brand name</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Pricing & Stock Card -->
        <div class="prd-card">
            <div class="prd-card-head">
                <div class="h-icon"><i class="bi bi-currency-rupee"></i></div>
                <div>
                    <h3>Pricing & Stock</h3>
                    <p>Unit type, quantity and purchase price</p>
                </div>
                <div class="head-right">
                    <span class="prd-section-badge" id="badgePricing"><i class="bi bi-circle"></i> Pending</span>
                </div>
            </div>
            <div class="prd-card-body">

                <div class="prd-field" data-track="pricing">
                    <label><i class="bi bi-box li"></i> Unit Type</label>
                    <div class="prd-units">
                        <label class="prd-unit active">
                            <input type="radio" name="unit" value="pcs" checked>
                            <div class="prd-unit-inner">
                                <div class="u-ico">📦</div>
                                <span class="u-name">PCS</span>
                                <small>Pieces</small>
                            </div>
                            <div class="u-check"><i class="bi bi-check"></i></div>
                        </label>
                        <label class="prd-unit">
                            <input type="radio" name="unit" value="box">
                            <div class="prd-unit-inner">
                                <div class="u-ico">📋</div>
                                <span class="u-name">BOX</span>
                                <small>Boxes</small>
                            </div>
                            <div class="u-check"><i class="bi bi-check"></i></div>
                        </label>
                        <label class="prd-unit">
                            <input type="radio" name="unit" value="liter">
                            <div class="prd-unit-inner">
                                <div class="u-ico">🧴</div>
                                <span class="u-name">LITER</span>
                                <small>Liters</small>
                            </div>
                            <div class="u-check"><i class="bi bi-check"></i></div>
                        </label>
                        <label class="prd-unit">
                            <input type="radio" name="unit" value="kg">
                            <div class="prd-unit-inner">
                                <div class="u-ico">⚖️</div>
                                <span class="u-name">KG</span>
                                <small>Kilograms</small>
                            </div>
                            <div class="u-check"><i class="bi bi-check"></i></div>
                        </label>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="prd-field" data-track="pricing">
                            <label><i class="bi bi-hash li"></i> Quantity <span class="req"></span></label>
                            <div class="iw">
                                <i class="bi bi-layers fi"></i>
                                <input type="number" name="quantity" id="productQty" class="fc"
                                    placeholder="Enter quantity" min="0" required>
                            </div>
                            <div class="inv-msg"><i class="bi bi-exclamation-triangle"></i> Please enter quantity.</div>
                            <div class="hint"><i class="bi bi-info-circle"></i> Available units in stock</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="prd-field" data-track="pricing">
                            <label><i class="bi bi-currency-rupee li"></i> Purchase Price <span class="req"></span></label>
                            <div class="prd-price-wrap">
                                <div class="prd-price-symbol"><span>₹</span></div>
                                <input type="number" name="purchase_price" id="purchasePrice"
                                    class="prd-price-input" placeholder="0.00" min="0" step="0.01" required>
                            </div>
                            <div class="inv-msg"><i class="bi bi-exclamation-triangle"></i> Please enter purchase price.</div>
                            <div class="hint"><i class="bi bi-info-circle"></i> Cost price per unit</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="prd-field" data-track="pricing">
                            <label><i class="bi bi-tag li"></i> Sell Price <span class="opt">Optional</span></label>
                            <div class="prd-price-wrap">
                                <div class="prd-price-symbol"><span>₹</span></div>
                                <input type="number" name="sell_price" id="sellPrice" class="prd-price-input"
                                    placeholder="0.00" min="0" step="0.01">
                            </div>
                            <div class="hint"><i class="bi bi-info-circle"></i> Customer selling price</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="prd-quick-stats">
                    <div class="prd-quick-stat">
                        <div class="qs-icon"><i class="bi bi-box"></i></div>
                        <div class="qs-val" id="qsUnit">PCS</div>
                        <div class="qs-label">Unit Type</div>
                    </div>
                    <div class="prd-quick-stat">
                        <div class="qs-icon"><i class="bi bi-layers"></i></div>
                        <div class="qs-val" id="qsQty">0</div>
                        <div class="qs-label">Total Quantity</div>
                    </div>
                    <div class="prd-quick-stat">
                        <div class="qs-icon"><i class="bi bi-currency-rupee"></i></div>
                        <div class="qs-val" id="qsTotal">₹0</div>
                        <div class="qs-label">Estimated Stock Value</div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Review & Save Card -->
        <div class="prd-card">
            <div class="prd-card-head">
                <div class="h-icon"><i class="bi bi-shield-check"></i></div>
                <div>
                    <h3>Review & Save</h3>
                    <p>Verify product specifications before creating</p>
                </div>
            </div>
            <div class="prd-card-body">

                <div class="prd-review">
                    <div class="prd-review-head">
                        <div class="prd-review-ico"><i class="bi bi-box-seam"></i></div>
                        <div>
                            <div class="prd-review-name" id="reviewName">Product Name</div>
                            <div class="prd-review-tags">
                                <span class="prd-review-tag" id="reviewCategory"><i class="bi bi-folder"></i> Category</span>
                                <span class="prd-review-tag" id="reviewBrand"><i class="bi bi-shop"></i> Brand</span>
                            </div>
                        </div>
                    </div>

                    <div class="prd-review-details">
                        <div class="prd-review-item">
                            <div class="ri-icon"><i class="bi bi-box"></i></div>
                            <div>
                                <small>Unit Type</small>
                                <div class="ri-val" id="reviewUnit">PCS</div>
                            </div>
                        </div>
                        <div class="prd-review-item">
                            <div class="ri-icon"><i class="bi bi-layers"></i></div>
                            <div>
                                <small>Quantity</small>
                                <div class="ri-val" id="reviewQty">0</div>
                            </div>
                        </div>
                        <div class="prd-review-item">
                            <div class="ri-icon"><i class="bi bi-currency-rupee"></i></div>
                            <div>
                                <small>Purchase Price</small>
                                <div class="ri-val" id="reviewPrice">₹0.00</div>
                            </div>
                        </div>
                        <div class="prd-review-item">
                            <div class="ri-icon"><i class="bi bi-tag"></i></div>
                            <div>
                                <small>Sell Price</small>
                                <div class="ri-val" id="reviewSellPrice">₹0.00</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="prd-footer">
                <div class="prd-footer-left">
                    <i class="bi bi-info-circle"></i> Fields marked with * are required
                </div>
                <div class="prd-footer-right">
                    <button type="reset" class="prd-btn-reset" id="resetBtn">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                    <button type="submit" class="prd-btn-save" id="saveBtn">
                        <span class="spinner"></span>
                        <span class="btn-text"><i class="bi bi-check2-circle"></i> Save Product</span>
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
        $('.prd-unit').on('click', function () {
            $('.prd-unit').removeClass('active');
            $(this).addClass('active');
            $(this).find('input[type="radio"]').prop('checked', true);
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
            let unit = $('input[name="unit"]:checked').val() ? $('input[name="unit"]:checked').val().toUpperCase() : 'PCS';
            let price = parseFloat($('#purchasePrice').val()) || 0;
            let sellPrice = parseFloat($('#sellPrice').val()) || 0;
            let qty = $('#productQty').val() || '0';

            if (cat === '-- Select Category --') cat = 'Category';

            $('#reviewName').text(name);
            $('#reviewCategory').html('<i class="bi bi-folder"></i> ' + cat);
            $('#reviewBrand').html('<i class="bi bi-shop"></i> ' + brand);
            $('#reviewUnit').text(unit);
            $('#reviewPrice').text('₹' + price.toFixed(2));
            $('#reviewSellPrice').text('₹' + sellPrice.toFixed(2));
            $('#reviewQty').text(qty);
        }

        function updateQuickStats() {
            let unit = $('input[name="unit"]:checked').val() ? $('input[name="unit"]:checked').val().toUpperCase() : 'PCS';
            let qty = parseInt($('#productQty').val()) || 0;
            let price = parseFloat($('#sellPrice').val()) || parseFloat($('#purchasePrice').val()) || 0;
            let total = qty * price;

            $('#qsUnit').text(unit);
            $('#qsQty').text(qty);
            $('#qsTotal').text('₹' + (total >= 1000 ? (total / 1000).toFixed(1) + 'k' : total.toFixed(0)));
        }

        function updateSectionBadges() {
            // Basic
            let basicDone = !!$('#productName').val().trim();
            let $bb = $('#badgeBasic');
            if (basicDone) {
                $bb.addClass('filled').html('<i class="bi bi-check-circle-fill"></i> Complete');
            } else {
                $bb.removeClass('filled').html('<i class="bi bi-circle"></i> Pending');
            }

            // Pricing
            let pricingDone = $('#productQty').val() && $('#purchasePrice').val();
            let $bp = $('#badgePricing');
            if (pricingDone) {
                $bp.addClass('filled').html('<i class="bi bi-check-circle-fill"></i> Complete');
            } else {
                $bp.removeClass('filled').html('<i class="bi bi-circle"></i> Pending');
            }
        }

        // Validation
        $('#productForm').on('submit', function (e) {
            let form = this;
            let isValid = true;

            $(form).find('.prd-field').removeClass('is-invalid is-valid');

            $(form).find('[required]').each(function () {
                let $f = $(this);
                let $af = $f.closest('.prd-field');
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
                let $first = $(form).find('.prd-field.is-invalid').first();
                if ($first.length) {
                    $('html, body').animate({ scrollTop: $first.offset().top - 100 }, 400);
                    $first.find('input, select, textarea').first().focus();
                }
                return false;
            }

            $('#saveBtn').addClass('loading').prop('disabled', true);
        });

        // Real-time Validation
        $(document).on('input change', '.prd-field .fc, .prd-field .fs, .prd-field .prd-price-input', function () {
            let $f = $(this);
            let $af = $f.closest('.prd-field');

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
                $('.prd-field').removeClass('is-invalid is-valid');
                $('.prd-unit').removeClass('active');
                $('.prd-unit input[value="pcs"]').prop('checked', true).closest('.prd-unit').addClass('active');
                updateAll();
            }, 50);
        });

        updateAll();
    });
</script>
