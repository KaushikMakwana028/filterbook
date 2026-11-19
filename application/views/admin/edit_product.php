<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$currentUnit = strtolower((string) ($product->unit ?? 'pcs'));
$allowedUnits = [
    'pcs' => ['name' => 'PCS', 'icon' => '📦', 'label' => 'Pieces'],
    'box' => ['name' => 'BOX', 'icon' => '📋', 'label' => 'Boxes'],
    'liter' => ['name' => 'LITER', 'icon' => '🧴', 'label' => 'Liters'],
    'kg' => ['name' => 'KG', 'icon' => '⚖️', 'label' => 'Kilograms'],
];
if (!array_key_exists($currentUnit, $allowedUnits)) {
    $currentUnit = 'pcs';
}

function getProductStockStatus($qty)
{
    $qty = (int) $qty;
    if ($qty <= 0) return ['class' => 'out-of-stock', 'text' => 'Out of Stock', 'color' => '#ef4444', 'bg' => 'rgba(239, 68, 68, 0.12)'];
    if ($qty <= 10) return ['class' => 'low-stock', 'text' => 'Low Stock', 'color' => '#f59e0b', 'bg' => 'rgba(245, 158, 11, 0.12)'];
    return ['class' => 'in-stock', 'text' => 'In Stock', 'color' => '#10b981', 'bg' => 'rgba(16, 185, 129, 0.12)'];
}
$stockInfo = getProductStockStatus($product->quantity);
?>

<style>
    /* ══════ Edit Product · Filter Book Unified Theme ══════ */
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

    .prd-id-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        background: var(--tint);
        color: var(--brand);
        border: 1px solid rgba(10, 155, 245, 0.2);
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

    /* ── Stepper Input for Quantity ── */
    .prd-stepper-wrap {
        display: flex;
        align-items: center;
        width: 100%;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: var(--card);
        overflow: hidden;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .prd-stepper-wrap:focus-within {
        border-color: var(--brand);
        box-shadow: 0 0 0 3px var(--tint);
    }

    .prd-stepper-btn {
        width: 42px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--soft);
        border: none;
        color: var(--ink);
        cursor: pointer;
        font-size: 16px;
        transition: background 0.15s;
        flex-shrink: 0;
    }

    .prd-stepper-btn:hover {
        background: var(--tint);
        color: var(--brand);
    }

    .prd-stepper-input {
        flex: 1;
        height: 44px;
        border: none !important;
        background: transparent !important;
        text-align: center;
        font-size: 15px;
        font-weight: 700;
        color: var(--ink);
        outline: none !important;
        padding: 0 8px;
    }

    /* ── Stock Status Badge ── */
    .stock-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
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

    /* ── Info Box ── */
    .prd-info-box {
        display: flex;
        gap: 14px;
        padding: 16px 20px;
        border-radius: 14px;
        background: var(--soft);
        border: 1px solid var(--line);
        margin-bottom: 20px;
    }

    .prd-info-box i {
        font-size: 20px;
        color: var(--brand);
        flex-shrink: 0;
        margin-top: 2px;
    }

    .prd-info-box h5 {
        font-size: 13.5px;
        font-weight: 700;
        margin: 0 0 4px 0;
        color: var(--ink);
    }

    .prd-info-box p {
        font-size: 12.5px;
        color: var(--mut);
        margin: 0;
        line-height: 1.5;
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
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .prd-btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.25);
        color: #ef4444 !important;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.2s;
    }

    .prd-btn-delete:hover {
        background: #ef4444;
        color: #ffffff !important;
        border-color: #ef4444;
    }

    .prd-footer-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .prd-btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        background: var(--card);
        border: 1px solid var(--line);
        color: var(--mut) !important;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.2s;
    }

    .prd-btn-cancel:hover {
        background: var(--soft);
        color: var(--ink) !important;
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
            gap: 14px;
        }

        .prd-footer-left {
            width: 100%;
        }

        .prd-btn-delete {
            width: 100%;
            justify-content: center;
        }

        .prd-footer-right {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .prd-btn-save,
        .prd-btn-cancel {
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
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h1>Edit <?= htmlspecialchars($product->name) ?></h1>
                <p>Product ID #<?= (int) $product->id ?> • Update inventory, pricing, and specifications</p>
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
    <form method="post" action="<?= site_url('admin/product/update/' . (int) $product->id) ?>" id="editForm" novalidate>

        <!-- Basic Information Card -->
        <div class="prd-card">
            <div class="prd-card-head">
                <div class="h-icon"><i class="bi bi-box-seam"></i></div>
                <div>
                    <h3>Basic Information</h3>
                    <p>Product name, category classification and brand</p>
                </div>
                <div class="head-right">
                    <span class="prd-id-badge"><i class="bi bi-hash"></i> ID #<?= (int) $product->id ?></span>
                </div>
            </div>
            <div class="prd-card-body">

                <div class="prd-field">
                    <label>
                        <i class="bi bi-tag li"></i> Product Name <span class="req"></span>
                    </label>
                    <div class="iw">
                        <i class="bi bi-type fi"></i>
                        <input type="text" name="name" id="productName" class="fc"
                            value="<?= htmlspecialchars($product->name) ?>"
                            placeholder="e.g. RO Membrane 75 GPD" required maxlength="150"
                            autocomplete="off">
                        <i class="bi bi-check-circle status-icon valid-ico"></i>
                        <i class="bi bi-exclamation-circle status-icon invalid-ico"></i>
                    </div>
                    <div class="inv-msg"><i class="bi bi-exclamation-triangle"></i> Please enter product name.</div>
                    <div class="prd-field-footer">
                        <span class="hint"><i class="bi bi-info-circle"></i> Descriptive name visible on invoices and orders</span>
                        <span class="char-count"><span id="nameCharCount"><?= strlen((string) $product->name) ?></span>/150</span>
                    </div>
                </div>

                <div class="row g-3">
                    <?php /* Category commented out as per request
                    <div class="col-md-6">
                        <div class="prd-field">
                            <label>
                                <i class="bi bi-folder li"></i> Category <span class="req"></span>
                            </label>
                            <div class="iw">
                                <i class="bi bi-folder2-open fi"></i>
                                <select name="category_id" id="categorySelect" class="fs">
                                    <option value="">-- Select Category --</option>
                                    <?php foreach ($categories as $cat) { ?>
                                        <option value="<?= $cat->id ?>" <?= ((int) $cat->id === (int) $product->category_id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat->name) ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="inv-msg"><i class="bi bi-exclamation-triangle"></i> Please select a category.</div>
                        </div>
                    </div>
                    */ ?>
                    <div class="col-md-12">
                        <div class="prd-field">
                            <label>
                                <i class="bi bi-shop li"></i> Brand <span class="opt">Optional</span>
                            </label>
                            <div class="iw">
                                <i class="bi bi-award fi"></i>
                                <input type="text" name="brand" id="productBrand" class="fc"
                                    value="<?= htmlspecialchars($product->brand ?? '') ?>"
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
                    <h3>Pricing & Inventory</h3>
                    <p>Unit type, stock quantity, purchase price, and selling terms</p>
                </div>
                <div class="head-right">
                    <span class="stock-badge-pill" id="stockBadge"
                        style="background: <?= $stockInfo['bg'] ?>; color: <?= $stockInfo['color'] ?>;">
                        <i class="bi bi-dot"></i> <span id="stockBadgeText"><?= $stockInfo['text'] ?></span>
                    </span>
                </div>
            </div>
            <div class="prd-card-body">

                <div class="prd-field">
                    <label><i class="bi bi-box li"></i> Unit Type <span class="req"></span></label>
                    <div class="prd-units">
                        <?php foreach ($allowedUnits as $uKey => $uData): ?>
                            <label class="prd-unit <?= ($currentUnit === $uKey) ? 'active' : '' ?>">
                                <input type="radio" name="unit" value="<?= $uKey ?>" <?= ($currentUnit === $uKey) ? 'checked' : '' ?>>
                                <div class="prd-unit-inner">
                                    <div class="u-ico"><?= $uData['icon'] ?></div>
                                    <span class="u-name"><?= $uData['name'] ?></span>
                                    <small><?= $uData['label'] ?></small>
                                </div>
                                <div class="u-check"><i class="bi bi-check"></i></div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="prd-field">
                            <label><i class="bi bi-hash li"></i> Quantity <span class="req"></span></label>
                            <div class="prd-stepper-wrap">
                                <button type="button" class="prd-stepper-btn" onclick="stepQuantity(-1)">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" name="quantity" id="productQty" class="prd-stepper-input"
                                    value="<?= (int) $product->quantity ?>" min="0" required>
                                <button type="button" class="prd-stepper-btn" onclick="stepQuantity(1)">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                            <div class="inv-msg"><i class="bi bi-exclamation-triangle"></i> Please enter quantity.</div>
                            <div class="hint"><i class="bi bi-info-circle"></i> Below 10 triggers low stock warning</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="prd-field">
                            <label><i class="bi bi-currency-rupee li"></i> Purchase Price <span class="req"></span></label>
                            <div class="prd-price-wrap">
                                <div class="prd-price-symbol"><span>₹</span></div>
                                <input type="number" name="purchase_price" id="purchasePrice"
                                    class="prd-price-input"
                                    value="<?= htmlspecialchars((string) $product->purchase_price) ?>"
                                    placeholder="0.00" min="0" step="0.01" required>
                            </div>
                            <div class="inv-msg"><i class="bi bi-exclamation-triangle"></i> Please enter purchase price.</div>
                            <div class="hint"><i class="bi bi-info-circle"></i> Cost price per unit</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="prd-field">
                            <label><i class="bi bi-tag li"></i> Sell Price <span class="opt">Optional</span></label>
                            <div class="prd-price-wrap">
                                <div class="prd-price-symbol"><span>₹</span></div>
                                <input type="number" name="sell_price" id="sellPrice" class="prd-price-input"
                                    value="<?= htmlspecialchars((string) ($product->sell_price ?? '')) ?>"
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
                        <div class="qs-val" id="qsUnit"><?= strtoupper($currentUnit) ?></div>
                        <div class="qs-label">Unit Type</div>
                    </div>
                    <div class="prd-quick-stat">
                        <div class="qs-icon"><i class="bi bi-layers"></i></div>
                        <div class="qs-val" id="qsQty"><?= (int) $product->quantity ?></div>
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

        <!-- Guidelines & Actions Card -->
        <div class="prd-card">
            <div class="prd-card-body">
                <div class="prd-info-box">
                    <i class="bi bi-info-circle"></i>
                    <div>
                        <h5>Product Guidelines</h5>
                        <p>Changes saved here update the product details immediately across the catalog, existing orders, and upcoming service schedules linked to this product.</p>
                    </div>
                </div>
            </div>

            <div class="prd-footer">
                <div class="prd-footer-left">
                    <a href="<?= site_url('admin/product/delete/' . (int) $product->id) ?>" class="prd-btn-delete"
                        data-confirm="Are you sure you want to delete this product? This action cannot be undone.">
                        <i class="bi bi-trash"></i> Delete Product
                    </a>
                </div>
                <div class="prd-footer-right">
                    <a href="<?= site_url('admin/product') ?>" class="prd-btn-cancel">
                        <i class="bi bi-x-lg"></i> Cancel
                    </a>
                    <button type="submit" class="prd-btn-save" id="saveBtn">
                        <span class="spinner"></span>
                        <span class="btn-text"><i class="bi bi-check2-circle"></i> Update Product</span>
                        <span class="load-text">Updating...</span>
                    </button>
                </div>
            </div>
        </div>

    </form>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function stepQuantity(delta) {
        let $qty = $('#productQty');
        let current = parseInt($qty.val()) || 0;
        let next = Math.max(0, current + delta);
        $qty.val(next).trigger('input');
    }

    $(document).ready(function () {

        // Character Counts
        $('#productName').on('input', function () {
            let len = $(this).val().length;
            $('#nameCharCount').text(len);
        });

        // Unit Cards
        $('.prd-unit').on('click', function () {
            $('.prd-unit').removeClass('active');
            $(this).addClass('active');
            $(this).find('input[type="radio"]').prop('checked', true);
            updateQuickStats();
        });

        // Live Calculations
        $('#purchasePrice, #sellPrice, #productQty').on('input change', updateQuickStats);

        function updateQuickStats() {
            let unit = $('input[name="unit"]:checked').val() ? $('input[name="unit"]:checked').val().toUpperCase() : 'PCS';
            let qty = parseInt($('#productQty').val()) || 0;
            let price = parseFloat($('#sellPrice').val()) || parseFloat($('#purchasePrice').val()) || 0;
            let total = qty * price;

            $('#qsUnit').text(unit);
            $('#qsQty').text(qty);
            $('#qsTotal').text('₹' + (total >= 1000 ? (total / 1000).toFixed(1) + 'k' : total.toFixed(0)));

            // Stock Badge
            let $badge = $('#stockBadge');
            let $badgeText = $('#stockBadgeText');
            if (qty <= 0) {
                $badge.css({ 'background': 'rgba(239, 68, 68, 0.12)', 'color': '#ef4444' });
                $badgeText.text('Out of Stock');
            } else if (qty <= 10) {
                $badge.css({ 'background': 'rgba(245, 158, 11, 0.12)', 'color': '#f59e0b' });
                $badgeText.text('Low Stock');
            } else {
                $badge.css({ 'background': 'rgba(16, 185, 129, 0.12)', 'color': '#10b981' });
                $badgeText.text('In Stock');
            }
        }

        // Validation
        $('#editForm').on('submit', function (e) {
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
        $(document).on('input change', '.prd-field .fc, .prd-field .fs, .prd-field .prd-price-input, #productQty', function () {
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

        updateQuickStats();
    });
</script>
