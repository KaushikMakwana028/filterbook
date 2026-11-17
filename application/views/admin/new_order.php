<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
    /* ══════ Create New Order · Filter Book Theme ══════ */
    .no-view-wrap {
        padding: 4px 0 32px 0;
        font-family: var(--font, 'Poppins', sans-serif);
        color: var(--ink);
    }

    /* ── Page Header ── */
    .no-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .no-head-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .no-head-avatar {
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
    .no-head-left h1 {
        font-size: clamp(22px, 3.5vw, 26px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink);
        margin: 0 0 4px 0;
    }
    .no-head-left p {
        color: var(--mut);
        font-size: 13.5px;
        margin: 0;
    }
    .no-head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .no-btn-back {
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
    .no-btn-back:hover {
        background: var(--soft);
        color: var(--brand) !important;
        border-color: var(--brand);
    }

    /* ── Cards ── */
    .ord-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        overflow: hidden;
        margin-bottom: 24px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .ord-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .ord-card-header .icon-box {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--tint);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .ord-card-header .header-info h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
    }
    .ord-card-header .header-info p {
        margin: 2px 0 0 0;
        font-size: 12.5px;
        color: var(--mut);
    }
    .ord-card-body {
        padding: 24px;
    }

    /* ── Lookup Note ── */
    .ord-lookup-note {
        display: none;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 10px;
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        font-size: 12.5px;
        font-weight: 600;
        margin-bottom: 18px;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }
    .ord-lookup-note.show {
        display: flex;
    }

    /* ── Form Fields ── */
    .ord-field {
        margin-bottom: 18px;
    }
    .ord-field:last-child {
        margin-bottom: 0;
    }
    .ord-field label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
    }
    .ord-field label .label-icon {
        color: var(--mut);
        font-size: 15px;
    }
    .ord-field label .required-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--red, #ef4444);
        display: inline-block;
    }
    .ord-field .input-wrap {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }
    .ord-field .field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--mut);
        font-size: 16px;
        pointer-events: none;
        z-index: 5;
    }
    .ord-field .form-control,
    .ord-field .form-select {
        width: 100%;
        height: 46px;
        padding: 10px 14px 10px 48px !important;
        background: var(--card);
        border: 1.5px solid var(--line);
        border-radius: 12px;
        font-size: 13.5px;
        font-family: inherit;
        color: var(--ink);
        transition: all 0.2s ease;
        outline: none;
        box-shadow: none;
    }
    .ord-field .form-control:focus,
    .ord-field .form-select:focus {
        border-color: var(--brand);
        background: var(--card);
        box-shadow: 0 0 0 3px rgba(10, 155, 245, 0.15);
    }
    .ord-field .form-control::placeholder {
        color: var(--mut);
        opacity: 0.65;
    }
    .ord-field.is-invalid .form-control,
    .ord-field.is-invalid .form-select {
        border-color: #ef4444 !important;
        background: rgba(239, 68, 68, 0.02);
    }
    .ord-field .invalid-feedback {
        display: none;
        margin-top: 6px;
        font-size: 12px;
        color: #ef4444;
        font-weight: 500;
    }
    .ord-field.is-invalid .invalid-feedback {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .ord-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 22px 0 16px 0;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--mut);
    }
    .ord-divider::before,
    .ord-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--line);
    }

    /* ── Submit Button ── */
    .ord-submit-btn {
        width: 100%;
        height: 48px;
        border-radius: 12px;
        background: var(--btn);
        color: #ffffff;
        border: none;
        font-size: 14.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.28);
        transition: all 0.2s ease;
        margin-top: 24px;
    }
    .ord-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(10, 155, 245, 0.38);
    }
    .ord-submit-btn .spinner {
        display: none;
        width: 18px;
        height: 18px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    .ord-submit-btn.loading .spinner {
        display: inline-block;
    }
    .ord-submit-btn.loading .btn-label {
        display: none;
    }
    .ord-submit-btn .loading-label {
        display: none;
    }
    .ord-submit-btn.loading .loading-label {
        display: inline;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* ── Order Summary Card ── */
    .ord-summary-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        overflow: hidden;
        position: sticky;
        top: 20px;
    }
    .ord-summary-card .sum-header {
        padding: 18px 22px;
        background: var(--soft);
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ord-summary-card .sum-header i {
        font-size: 18px;
        color: var(--brand);
    }
    .ord-summary-card .sum-header h6 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: var(--ink);
    }
    .ord-summary-card .sum-body {
        padding: 20px 22px;
    }
    .sum-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px dashed var(--line);
        font-size: 13px;
    }
    .sum-row:last-of-type {
        border-bottom: none;
    }
    .sum-label {
        color: var(--mut);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .sum-label i {
        font-size: 14px;
    }
    .summary-value {
        font-weight: 600;
        color: var(--ink);
        text-align: right;
        max-width: 140px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .summary-value.empty {
        color: var(--mut);
        font-weight: 400;
        font-style: italic;
    }
    .sum-total {
        margin-top: 18px;
        padding: 16px 18px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--brand, #0a9bf5) 0%, var(--link, #1a7fe0) 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.25);
    }
    .total-label {
        font-size: 13px;
        font-weight: 600;
        opacity: 0.9;
    }
    .total-value {
        font-size: 19px;
        font-weight: 700;
        letter-spacing: -0.3px;
    }

    /* Dark Mode fine-tuning */
    [data-theme="dark"] .ord-summary-card .sum-header {
        background: rgba(255, 255, 255, 0.02);
    }

    @media (max-width: 991px) {
        .ord-summary-card {
            position: static;
            margin-top: 8px;
        }
    }

    @media (max-width: 768px) {
        .no-head {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            margin-bottom: 18px;
        }
        .no-head-actions {
            width: 100%;
        }
        .no-btn-back {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="no-view-wrap">
    <!-- ═══ Page Header ═══ -->
    <div class="no-head">
        <div class="no-head-left">
            <div class="no-head-avatar">
                <i class="bi bi-bag-plus"></i>
            </div>
            <div>
                <h1>Create New Order</h1>
                <p>Fill in customer details, product, pricing and service interval</p>
            </div>
        </div>
        <div class="no-head-actions">
            <a href="<?= site_url('admin/orders/order_list'); ?>" class="no-btn-back">
                <i class="bi bi-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>

    <!-- ═══ Flash Messages ═══ -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <div><?= htmlspecialchars($this->session->flashdata('success')) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?= htmlspecialchars($this->session->flashdata('error')) ?></div>
        </div>
    <?php endif; ?>

    <!-- ═══ Main Order Form ═══ -->
    <form id="orderForm" action="<?= site_url('admin/orders/save_order') ?>" method="post" novalidate>
        <div class="row g-4">

            <!-- ═════ LEFT: Customer Details ═════ -->
            <div class="col-12 col-lg-4">
                <div class="ord-card">
                    <div class="ord-card-header">
                        <div class="icon-box">
                            <i class="bi bi-person"></i>
                        </div>
                        <div class="header-info">
                            <h5>Customer Details</h5>
                            <p>New or existing customer info</p>
                        </div>
                    </div>
                    <div class="ord-card-body">
                        <!-- Auto-lookup note -->
                        <div class="ord-lookup-note" id="ordLookupNote">
                            <i class="bi bi-check-circle-fill"></i>
                            <span id="ordLookupText"></span>
                        </div>

                        <!-- Mobile Number -->
                        <div class="ord-field">
                            <label for="ordcustomerMobile">
                                <i class="bi bi-telephone label-icon"></i>
                                Mobile Number
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-telephone field-icon"></i>
                                <input type="tel" class="form-control" id="ordcustomerMobile" name="customerMobile"
                                    pattern="^\+?[0-9\s\-]{7,20}" placeholder="Enter customer mobile" required>
                                <input type="hidden" id="customer_id" name="customer_id">
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please enter a valid mobile number.
                            </div>
                        </div>

                        <!-- Customer Name -->
                        <div class="ord-field">
                            <label for="cust_Name">
                                <i class="bi bi-person label-icon"></i>
                                Customer Name
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-person field-icon"></i>
                                <input type="text" class="form-control" id="cust_Name" name="customerName"
                                    placeholder="Enter customer full name" required>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please enter customer name.
                            </div>
                        </div>

                        <!-- Full Address -->
                        <div class="ord-field">
                            <label for="ordcustomerAddress">
                                <i class="bi bi-geo-alt label-icon"></i>
                                Full Address
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-geo-alt field-icon"></i>
                                <input type="text" class="form-control" id="ordcustomerAddress" name="address"
                                    placeholder="Enter street, area, city" required>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please enter address.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ═════ CENTER: Order Details ═════ -->
            <div class="col-12 col-lg-5">
                <div class="ord-card">
                    <div class="ord-card-header">
                        <div class="icon-box">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div class="header-info">
                            <h5>Order Details</h5>
                            <p>Product, pricing & service interval</p>
                        </div>
                    </div>
                    <div class="ord-card-body">
                        <input type="hidden" id="radio1" name="customRadio" value="full_payment">

                        <!-- Product Name -->
                        <div class="ord-field">
                            <label for="product_name">
                                <i class="bi bi-tag label-icon"></i>
                                Product Name
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-tag field-icon"></i>
                                <input type="text" class="form-control" id="product_name" name="product_name"
                                    placeholder="Select or enter product" list="productNameList" autocomplete="off" required>
                                <datalist id="productNameList">
                                    <?php if (!empty($products)): ?>
                                        <?php foreach ($products as $product): ?>
                                            <option value="<?= htmlspecialchars($product->name) ?>" data-id="<?= $product->id ?>"></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </datalist>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please enter or select product.
                            </div>
                        </div>

                        <!-- Date of Purchase -->
                        <div class="ord-field">
                            <label for="purchasedate">
                                <i class="bi bi-calendar-event label-icon"></i>
                                Date of Purchase
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-calendar-event field-icon"></i>
                                <input type="date" class="form-control" id="purchasedate" name="purchasedate"
                                    value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please select purchase date.
                            </div>
                        </div>

                        <!-- Sell Price -->
                        <div class="ord-field">
                            <label for="inputProductTags">
                                <i class="bi bi-currency-rupee label-icon"></i>
                                Sell Price (₹)
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-currency-rupee field-icon"></i>
                                <input type="number" class="form-control" name="price" id="inputProductTags" min="0"
                                    placeholder="0.00" step="0.01" required>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please enter sell price.
                            </div>
                        </div>

                        <div class="ord-divider">
                            <span>Service Schedule</span>
                        </div>

                        <!-- Total Services -->
                        <div class="ord-field">
                            <label for="total_services">
                                <i class="bi bi-tools label-icon"></i>
                                Total Services
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-hash field-icon"></i>
                                <input type="number" class="form-control" name="total_services" id="total_services"
                                    min="0" placeholder="e.g. 4" required>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please enter total services count.
                            </div>
                        </div>

                        <!-- Service Interval -->
                        <div class="ord-field">
                            <label for="inputProductType">
                                <i class="bi bi-clock-history label-icon"></i>
                                Service Interval
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-clock-history field-icon"></i>
                                <select class="form-select" name="service_interval" id="inputProductType" required>
                                    <option value="">Select Interval</option>
                                    <option value="1">Every 1 Month</option>
                                    <option value="2">Every 2 Months</option>
                                    <option value="3">Every 3 Months</option>
                                    <option value="4">Every 4 Months</option>
                                    <option value="5">Every 5 Months</option>
                                </select>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please select service interval.
                            </div>
                        </div>

                        <!-- Service Start Date (Hidden/Sync) -->
                        <div class="ord-field" id="serviceStartDateField" style="display:none;">
                            <label for="start_service_date">
                                <i class="bi bi-calendar-check label-icon"></i>
                                Service Start Date
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-calendar-check field-icon"></i>
                                <input type="date" class="form-control" name="start_service_date" id="start_service_date">
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="ord-submit-btn saveorder">
                            <span class="spinner"></span>
                            <span class="btn-label">
                                <i class="bi bi-check2-circle"></i> Create Order
                            </span>
                            <span class="loading-label">Processing Order...</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ═════ RIGHT: Order Summary ═════ -->
            <div class="col-12 col-lg-3">
                <div class="ord-summary-card">
                    <div class="sum-header">
                        <i class="bi bi-receipt"></i>
                        <h6>Order Summary</h6>
                    </div>
                    <div class="sum-body">
                        <div class="sum-row">
                            <span class="sum-label"><i class="bi bi-person"></i> Customer</span>
                            <span class="summary-value empty" id="sumCustomer">Not set</span>
                        </div>
                        <div class="sum-row">
                            <span class="sum-label"><i class="bi bi-telephone"></i> Mobile</span>
                            <span class="summary-value empty" id="sumMobile">Not set</span>
                        </div>
                        <div class="ord-divider" style="margin: 12px 0;">
                            <span>Product</span>
                        </div>
                        <div class="sum-row">
                            <span class="sum-label"><i class="bi bi-box-seam"></i> Product</span>
                            <span class="summary-value empty" id="sumProduct">Not set</span>
                        </div>
                        <div class="sum-row">
                            <span class="sum-label"><i class="bi bi-calendar"></i> Purchased</span>
                            <span class="summary-value empty" id="sumDate">Not set</span>
                        </div>
                        <div class="sum-row">
                            <span class="sum-label"><i class="bi bi-wallet2"></i> Payment</span>
                            <span class="summary-value" id="sumPayment">Full Payment</span>
                        </div>
                        <div class="sum-row">
                            <span class="sum-label"><i class="bi bi-tools"></i> Services</span>
                            <span class="summary-value empty" id="sumServices">Not set</span>
                        </div>
                        <div class="sum-row">
                            <span class="sum-label"><i class="bi bi-clock"></i> Interval</span>
                            <span class="summary-value empty" id="sumInterval">Not set</span>
                        </div>

                        <!-- Total Price Block -->
                        <div class="sum-total">
                            <span class="total-label">Total Price</span>
                            <span class="total-value" id="sumTotal">₹0.00</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<!-- ================= Scripts ================= -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        const productMasterMap = {
            <?php if (!empty($products)) { ?>
                <?php foreach ($products as $index => $product) { ?> "<?= strtolower(addslashes(trim((string) $product->name))) ?>": {
                        id: <?= (int) $product->id ?>,
                        name: "<?= addslashes((string) $product->name) ?>",
                        purchase_price: "<?= addslashes((string) $product->purchase_price) ?>",
                        sell_price: "<?= addslashes((string) ($product->sell_price !== null ? $product->sell_price : '')) ?>"
                    }
                    <?= $index < count($products) - 1 ? ',' : '' ?>
                <?php } ?>
            <?php } ?>
        };

        /* Form Validation */
        $('#orderForm').on('submit', function(e) {
            let form = this;
            let isValid = true;

            $(form).find('.ord-field').removeClass('is-invalid is-valid');

            $(form).find('[required]').each(function() {
                let $field = $(this);
                let $ordField = $field.closest('.ord-field');
                let value = $.trim($field.val());

                if (!$field.is(':visible')) return;

                if (!value || !this.checkValidity()) {
                    $ordField.addClass('is-invalid');
                    isValid = false;
                } else {
                    $ordField.addClass('is-valid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                e.stopPropagation();
                let $firstError = $(form).find('.ord-field.is-invalid').first();
                if ($firstError.length) {
                    $('html, body').animate({
                        scrollTop: $firstError.offset().top - 100
                    }, 300);
                    $firstError.find('.form-control, .form-select').focus();
                }
                return false;
            }

            $('.ord-submit-btn').addClass('loading').prop('disabled', true);
        });

        $(document).on('input change', '.ord-field .form-control, .ord-field .form-select', function() {
            let $field = $(this);
            let $ordField = $field.closest('.ord-field');
            if ($ordField.hasClass('is-invalid')) {
                let val = $.trim($field.val());
                if (val && this.checkValidity()) {
                    $ordField.removeClass('is-invalid').addClass('is-valid');
                }
            }
        });

        /* Formatting Helpers */
        function formatRupees(amount) {
            return '₹' + (parseFloat(amount) || 0).toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function toInputDate(date) {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        let serviceStartDateManuallyChanged = false;

        function getSuggestedServiceStartDate() {
            const purchaseVal = $('#purchasedate').val();
            const intervalMonths = parseInt($('#inputProductType').val(), 10);
            if (!purchaseVal || !intervalMonths) return '';

            const baseDate = new Date(purchaseVal + 'T00:00:00');
            if (isNaN(baseDate.getTime())) return '';

            const target = new Date(baseDate.getTime());
            target.setMonth(target.getMonth() + intervalMonths);
            return toInputDate(target);
        }

        function syncServiceStartDate(forceUpdate) {
            const $startField = $('#serviceStartDateField');
            const $startInput = $('#start_service_date');
            const suggested = getSuggestedServiceStartDate();

            if (!suggested) {
                $startField.hide();
                $startInput.prop('required', false);
                return;
            }

            $startField.show();
            $startInput.prop('required', true);

            if (forceUpdate || !serviceStartDateManuallyChanged || !$startInput.val()) {
                $startInput.val(suggested);
                serviceStartDateManuallyChanged = false;
            }
        }

        function showLookupNote(message) {
            const $note = $('#ordLookupNote');
            const $text = $('#ordLookupText');
            if (!message) {
                $note.removeClass('show');
                $text.text('');
                return;
            }
            $text.text(message);
            $note.addClass('show');
        }

        function fillOrderDetails(order) {
            if (!order) return;

            if (order.customer_id) {
                $('#customer_id').val(order.customer_id);
            }
            if (order.customer_name) {
                $('#cust_Name').val(order.customer_name).trigger('input');
            }
            if (order.mobile) {
                $('#ordcustomerMobile').val(order.mobile).trigger('input');
            }
            if (order.address) {
                $('#ordcustomerAddress').val(order.address).trigger('input');
            }
            if (order.product_name) {
                $('#product_name').val(order.product_name).trigger('input');
            }
            if (order.price) {
                $('#inputProductTags').val(order.price).trigger('input');
            }
            if (order.total_services) {
                $('#total_services').val(order.total_services).trigger('input');
            }
            if (order.service_interval) {
                $('#inputProductType').val(order.service_interval).trigger('change');
            }

            syncServiceStartDate(true);
        }

        function fillProductMasterDetails(product) {
            if (!product) return;
            if (product.sell_price !== undefined && product.sell_price !== '') {
                $('#inputProductTags').val(product.sell_price).trigger('input');
            }
        }

        function getMatchedProductFromMaster(productName) {
            const key = $.trim(productName || '').toLowerCase();
            return productMasterMap[key] || null;
        }

        let lookupTimer = null;
        let lastLookupQuery = '';

        function performOrderLookup() {
            const mobile = $.trim($('#ordcustomerMobile').val());
            const name = $.trim($('#cust_Name').val());
            const query = mobile.length >= 4 ? mobile : (name.length >= 3 ? name : '');

            if (!query) {
                lastLookupQuery = '';
                showLookupNote('');
                return;
            }

            if (query === lastLookupQuery) return;
            lastLookupQuery = query;

            $.ajax({
                url: '<?= site_url("admin/orders/search_customer_orders") ?>',
                type: 'GET',
                dataType: 'json',
                data: { query: query },
                success: function(resp) {
                    if (!resp || !resp.found || !resp.order) {
                        showLookupNote('');
                        return;
                    }

                    const o = resp.order;
                    const matchedBy = resp.matched_by === 'mobile' ? 'mobile number' : 'customer name';
                    showLookupNote(`Existing customer found by ${matchedBy}. Details auto-filled.`);

                    if (o.customer_id) $('#customer_id').val(o.customer_id);
                    if (o.customer_name && !$('#cust_Name').val()) $('#cust_Name').val(o.customer_name).trigger('input');
                    if (o.mobile && !$('#ordcustomerMobile').val()) $('#ordcustomerMobile').val(o.mobile).trigger('input');
                    if (o.address && !$('#ordcustomerAddress').val()) $('#ordcustomerAddress').val(o.address).trigger('input');
                },
                error: function() {
                    showLookupNote('');
                }
            });
        }

        function triggerOrderLookup() {
            clearTimeout(lookupTimer);
            lookupTimer = setTimeout(performOrderLookup, 300);
        }

        $('#ordcustomerMobile').on('input change', triggerOrderLookup);
        $('#cust_Name').on('input change', function() {
            if (!$('#ordcustomerMobile').val()) {
                triggerOrderLookup();
            }
        });

        /* Product Master matching */
        $('#product_name').on('input change', function() {
            const val = $(this).val();
            const matched = getMatchedProductFromMaster(val);
            if (matched) {
                fillProductMasterDetails(matched);
            }
            $('#sumProduct').text(val ? val : 'Not set').removeClass('empty');
            if (!val) $('#sumProduct').addClass('empty');
        });

        /* Summary Listeners */
        $('#cust_Name').on('input', function() {
            let val = $(this).val();
            $('#sumCustomer').text(val || 'Not set').toggleClass('empty', !val);
        });

        $('#ordcustomerMobile').on('input', function() {
            let val = $(this).val();
            $('#sumMobile').text(val || 'Not set').toggleClass('empty', !val);
        });

        $('#purchasedate').on('change input', function() {
            let val = $(this).val();
            if (val) {
                let d = new Date(val + 'T00:00:00');
                let formatted = d.toLocaleDateString('en-IN', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                });
                $('#sumDate').text(formatted).removeClass('empty');
            } else {
                $('#sumDate').text('Not set').addClass('empty');
            }
            syncServiceStartDate(true);
        });

        $('#total_services').on('input', function() {
            let val = $(this).val();
            $('#sumServices').text(val ? val + ' Services' : 'Not set').toggleClass('empty', !val);
        });

        $('#inputProductType').change(function() {
            let text = $(this).find('option:selected').text();
            let val = $(this).val();
            $('#sumInterval').text(val ? text : 'Not set').toggleClass('empty', !val);
            syncServiceStartDate(true);
        });

        $('#start_service_date').on('input change', function() {
            serviceStartDateManuallyChanged = !!$(this).val();
        });

        $('#inputProductTags').on('input', function() {
            let price = parseFloat($(this).val()) || 0;
            $('#sumTotal').text(formatRupees(price));
        });

        syncServiceStartDate(true);
        $('#purchasedate').trigger('change');
    });
</script>
