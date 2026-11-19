<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$isEdit = isset($is_edit) && $is_edit && !empty($amc);
$formAction = $isEdit ? site_url('admin/amc/update/' . (int) $amc->id) : site_url('admin/amc/save');
$formTitle = $isEdit ? 'Edit AMC Contract' : 'AMC Registration';
$formSubtitle = $isEdit
    ? 'Update customer and contract details for this AMC record'
    : 'Select an existing customer, pick their product and register contract terms';
$formTip = $isEdit
    ? 'Update the AMC details below and save your changes.'
    : 'Start by selecting a customer. The product dropdown will activate once a customer is selected.';
$selectedCustomerLabel = $isEdit ? trim((string) $amc->customer_name . ' - ' . (string) $amc->customer_mobile) : '';
$selectedCustomerId = $isEdit ? (int) $amc->customer_id : 0;
$selectedProductId = $isEdit ? (int) $amc->product_id : 0;
$selectedStartDate = $isEdit ? (string) $amc->start_date : date('Y-m-d');
$selectedEndDate = $isEdit ? (string) $amc->end_date : date('Y-m-d', strtotime('+1 year'));
$selectedAmount = $isEdit ? (string) $amc->amc_amount : '';
?>

<style>
    /* ══════ Add/Edit AMC Contract · Filter Book Theme ══════ */
    .amc-view-wrap {
        padding: 4px 0 32px 0;
        font-family: var(--font, 'Poppins', sans-serif);
        color: var(--ink);
    }

    /* ── Page Header ── */
    .amc-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .amc-head-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .amc-head-avatar {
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
    .amc-head-left h1 {
        font-size: clamp(22px, 3.5vw, 26px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink);
        margin: 0 0 4px 0;
    }
    .amc-head-left p {
        color: var(--mut);
        font-size: 13.5px;
        margin: 0;
    }
    .amc-head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .amc-btn-back {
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
    .amc-btn-back:hover {
        background: var(--soft);
        color: var(--brand) !important;
        border-color: var(--brand);
    }

    /* ── Main Form Card ── */
    .amc-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        overflow: hidden;
        width: 100%;
        margin-bottom: 24px;
    }
    .amc-card-header {
        padding: 20px 26px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .amc-card-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .amc-card-header-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: var(--tint);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
    .amc-card-header h3 {
        margin: 0;
        font-size: 16.5px;
        font-weight: 700;
        color: var(--ink);
    }
    .amc-card-header p {
        margin: 2px 0 0 0;
        font-size: 12.5px;
        color: var(--mut);
    }
    .amc-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    /* ── Info Notice ── */
    .amc-tip {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        margin: 24px 28px 0 28px;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 500;
        background: var(--tint);
        border: 1px solid rgba(10, 155, 245, 0.2);
        color: var(--brand);
    }
    .amc-tip.error {
        background: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.25);
        color: #ef4444;
    }
    .amc-tip-icon {
        font-size: 18px;
        flex-shrink: 0;
    }

    /* ── Form Body & Sections ── */
    .amc-form-body {
        padding: 24px 28px;
    }
    .amc-section {
        padding-bottom: 24px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--line);
    }
    .amc-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .amc-section-label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }
    .amc-sec-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: var(--soft);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }
    .amc-section-label h5 {
        margin: 0;
        font-size: 14.5px;
        font-weight: 700;
        color: var(--ink);
    }

    .amc-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }
    .amc-field.full {
        grid-column: 1 / -1;
    }
    .amc-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
    }
    .amc-label i {
        color: var(--mut);
        font-size: 15px;
    }
    .amc-label .req {
        color: var(--red, #ef4444);
        font-weight: 700;
    }
    .amc-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }
    .amc-input-wrap i.field-icon,
    .amc-input-wrap span.field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--mut);
        font-size: 16px;
        font-weight: 600;
        pointer-events: none;
        z-index: 5;
    }
    .amc-input,
    .amc-select {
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
    }
    .amc-input:focus,
    .amc-select:focus {
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(10, 155, 245, 0.15);
    }
    .amc-input::placeholder {
        color: var(--mut);
        opacity: 0.7;
    }
    .amc-hint {
        margin-top: 6px;
        font-size: 12px;
        color: var(--mut);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* ══════ Customer Suggestions Dropdown ══════ */
    .amc-cust-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        margin-top: 6px;
        background: var(--card, #ffffff);
        border: 1px solid var(--line, #e2e8f0);
        border-radius: 14px;
        box-shadow: 0 14px 35px -5px rgba(15, 23, 42, 0.14), 0 8px 16px -6px rgba(15, 23, 42, 0.08);
        z-index: 1050;
        max-height: 290px;
        overflow-y: auto;
        padding: 6px;
    }
    [data-theme="dark"] .amc-cust-dropdown {
        background: #1e293b;
        border-color: rgba(255, 255, 255, 0.1);
        box-shadow: 0 14px 35px -5px rgba(0, 0, 0, 0.5);
    }
    .amc-cust-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.15s ease;
        border: 1px solid transparent;
        border-bottom: 1px solid rgba(226, 232, 240, 0.4);
    }
    .amc-cust-item:last-child {
        border-bottom: none;
    }
    .amc-cust-item:hover,
    .amc-cust-item.active {
        background: #f0f9ff;
        border-color: #bae6fd;
    }
    [data-theme="dark"] .amc-cust-item:hover,
    [data-theme="dark"] .amc-cust-item.active {
        background: rgba(2, 132, 199, 0.2);
        border-color: rgba(2, 132, 199, 0.4);
    }
    .amc-cust-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
        color: #0284c7;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    [data-theme="dark"] .amc-cust-avatar {
        background: linear-gradient(135deg, #0c4a6e 0%, #075985 100%);
        color: #38bdf8;
    }
    .amc-cust-info {
        flex: 1;
        min-width: 0;
    }
    .amc-cust-name {
        font-weight: 600;
        font-size: 13.5px;
        color: var(--ink, #0f172a);
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .amc-cust-meta {
        font-size: 12px;
        color: var(--mut, #64748b);
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .amc-cust-badge {
        padding: 3px 10px;
        border-radius: 20px;
        background: rgba(10, 155, 245, 0.1);
        color: var(--brand, #0a9bf5);
        font-size: 11.5px;
        font-weight: 600;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }
    .amc-cust-item:hover .amc-cust-badge,
    .amc-cust-item.active .amc-cust-badge {
        background: var(--brand, #0a9bf5);
        color: #ffffff;
    }
    .amc-cust-empty {
        padding: 16px;
        text-align: center;
        color: var(--mut);
        font-size: 13px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }
    .amc-cust-empty i {
        font-size: 24px;
        opacity: 0.6;
    }

    /* Customer Selected Badge */
    .customer-selected-badge {
        display: none;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        padding: 8px 14px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.25);
        color: #10b981;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 600;
    }
    .customer-selected-badge.show {
        display: inline-flex;
    }

    /* Preview Cards */
    .preview-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-top: 14px;
    }
    .preview-item {
        background: var(--soft);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 14px 16px;
        transition: all 0.2s ease;
    }
    .preview-item.filled {
        background: var(--card);
        border-color: rgba(10, 155, 245, 0.3);
    }
    .preview-label {
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--mut);
        letter-spacing: 0.4px;
        display: block;
        margin-bottom: 4px;
    }
    .preview-value {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .preview-value.placeholder {
        color: var(--mut);
        font-weight: 400;
        font-style: italic;
    }

    /* Status preview pill */
    .status-preview-display {
        height: 46px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 16px;
        border-radius: 12px;
        background: var(--soft);
        border: 1.5px solid var(--line);
        font-size: 13.5px;
        font-weight: 600;
    }
    .status-preview-display.active {
        color: #10b981;
        background: rgba(16, 185, 129, 0.08);
        border-color: rgba(16, 185, 129, 0.25);
    }
    .status-preview-display.expired {
        color: #ef4444;
        background: rgba(239, 68, 68, 0.08);
        border-color: rgba(239, 68, 68, 0.25);
    }
    .status-preview-display.pending {
        color: #f59e0b;
        background: rgba(245, 158, 11, 0.08);
        border-color: rgba(245, 158, 11, 0.25);
    }
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    /* ── Card Footer Actions ── */
    .amc-card-footer {
        padding: 20px 28px;
        background: var(--soft);
        border-top: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }
    .amc-footer-note {
        font-size: 12.5px;
        color: var(--mut);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .amc-footer-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .amc-btn-cancel {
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
    .amc-btn-cancel:hover {
        background: var(--line);
        color: var(--ink) !important;
    }
    .amc-btn-save {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--btn);
        color: #ffffff !important;
        border: 0;
        border-radius: 12px;
        padding: 10px 24px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(10, 155, 245, 0.28);
        transition: all 0.15s ease;
    }
    .amc-btn-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(10, 155, 245, 0.38);
    }

    @media (max-width: 768px) {
        .amc-head {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            margin-bottom: 18px;
        }
        .amc-head-actions {
            width: 100%;
        }
        .amc-btn-back {
            width: 100%;
            justify-content: center;
        }
        .amc-tip {
            margin: 16px 16px 0 16px;
        }
        .amc-form-body {
            padding: 18px 16px;
        }
        .amc-grid {
            grid-template-columns: 1fr;
        }
        .preview-grid {
            grid-template-columns: 1fr;
        }
        .amc-card-footer {
            flex-direction: column;
            align-items: stretch;
            padding: 16px;
        }
        .amc-footer-actions {
            flex-direction: column-reverse;
            width: 100%;
        }
        .amc-btn-cancel,
        .amc-btn-save {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="amc-view-wrap">
    <!-- ═══ Page Header ═══ -->
    <div class="amc-head">
        <div class="amc-head-left">
            <div class="amc-head-avatar">
                <i class="bi bi-shield-check"></i>
            </div>
            <div>
                <h1><?= htmlspecialchars($formTitle) ?></h1>
                <p><?= htmlspecialchars($formSubtitle) ?></p>
            </div>
        </div>
        <div class="amc-head-actions">
            <a href="<?= site_url('admin/amc') ?>" class="amc-btn-back">
                <i class="bi bi-arrow-left"></i> Back to AMC List
            </a>
        </div>
    </div>

    <!-- ═══ Main AMC Card ═══ -->
    <div class="amc-card">
        <div class="amc-card-header">
            <div class="amc-card-header-left">
                <div class="amc-card-header-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div>
                    <h3>Contract Information</h3>
                    <p>Enter customer, product coverage, and annual terms</p>
                </div>
            </div>
            <span class="amc-badge-pill">
                <i class="bi bi-shield-check"></i> AMC Contract
            </span>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="amc-tip error">
                <i class="bi bi-exclamation-triangle-fill amc-tip-icon"></i>
                <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
            </div>
        <?php else: ?>
            <div class="amc-tip">
                <i class="bi bi-lightbulb amc-tip-icon"></i>
                <span><?= htmlspecialchars($formTip) ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= $formAction ?>" method="post">
            <div class="amc-form-body">

                <!-- ── Section 1: Customer Selection ── -->
                <div class="amc-section">
                    <div class="amc-section-label">
                        <div class="amc-sec-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <h5>1. Customer Information</h5>
                    </div>

                    <div class="amc-grid">
                        <div class="amc-field full">
                            <label class="amc-label" for="amcCustomer">
                                <i class="bi bi-search"></i> Search Customer <span class="req">*</span>
                            </label>
                            <div class="amc-input-wrap">
                                <i class="bi bi-search field-icon"></i>
                                <input type="text" id="amcCustomer" class="amc-input"
                                    placeholder="Type customer name or mobile number..." autocomplete="off"
                                    value="<?= htmlspecialchars($selectedCustomerLabel) ?>" required>
                                <input type="hidden" name="customer_id" id="amcCustomerId"
                                    value="<?= $selectedCustomerId ?>" required>
                                <div id="amcCustomerSuggestions" class="amc-cust-dropdown" style="display: none;"></div>
                            </div>
                            <div class="amc-hint">
                                <i class="bi bi-info-circle"></i> Type name or mobile number to search existing customers
                            </div>

                            <div class="customer-selected-badge" id="customerSelectedBadge">
                                <i class="bi bi-check-circle-fill"></i>
                                <span id="customerSelectedText">Customer selected</span>
                            </div>
                        </div>

                        <!-- Preview Cards -->
                        <div class="amc-field full">
                            <div class="preview-grid">
                                <div class="preview-item" id="previewNameCard">
                                    <span class="preview-label">Customer Name</span>
                                    <div class="preview-value placeholder" id="previewCustomerName">Select a customer</div>
                                </div>
                                <div class="preview-item" id="previewMobileCard">
                                    <span class="preview-label">Mobile Number</span>
                                    <div class="preview-value placeholder" id="previewCustomerMobile">Select a customer</div>
                                </div>
                                <div class="preview-item" id="previewAddressCard">
                                    <span class="preview-label">Address</span>
                                    <div class="preview-value placeholder" id="previewCustomerAddress">Select a customer</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Section 2: Product Selection ── -->
                <div class="amc-section">
                    <div class="amc-section-label">
                        <div class="amc-sec-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h5>2. Product Selection</h5>
                    </div>

                    <div class="amc-grid">
                        <div class="amc-field full">
                            <label class="amc-label" for="amcProduct">
                                <i class="bi bi-box"></i> Customer Product <span class="req">*</span>
                            </label>
                            <div class="amc-input-wrap">
                                <i class="bi bi-box-seam field-icon"></i>
                                <select name="product_id" id="amcProduct" class="amc-select" required <?= $selectedCustomerId > 0 ? '' : 'disabled' ?>>
                                    <option value="">Select customer first</option>
                                </select>
                            </div>
                            <div class="amc-hint">
                                <i class="bi bi-info-circle"></i> Products will load automatically after customer selection
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Section 3: Contract Details ── -->
                <div class="amc-section">
                    <div class="amc-section-label">
                        <div class="amc-sec-icon">
                            <i class="bi bi-calendar3"></i>
                        </div>
                        <h5>3. Contract Details</h5>
                    </div>

                    <div class="amc-grid">
                        <!-- Start Date -->
                        <div class="amc-field">
                            <label class="amc-label" for="amcStartDate">
                                <i class="bi bi-calendar-event"></i> AMC Start Date <span class="req">*</span>
                            </label>
                            <div class="amc-input-wrap">
                                <i class="bi bi-calendar-event field-icon"></i>
                                <input type="date" name="start_date" id="amcStartDate" class="amc-input"
                                    value="<?= htmlspecialchars($selectedStartDate) ?>" required>
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="amc-field">
                            <label class="amc-label" for="amcEndDate">
                                <i class="bi bi-calendar-check"></i> AMC End Date <span class="req">*</span>
                            </label>
                            <div class="amc-input-wrap">
                                <i class="bi bi-calendar-check field-icon"></i>
                                <input type="date" name="end_date" id="amcEndDate" class="amc-input"
                                    value="<?= htmlspecialchars($selectedEndDate) ?>" required>
                            </div>
                        </div>

                        <!-- Amount -->
                        <div class="amc-field">
                            <label class="amc-label" for="amcAmount">
                                <i class="bi bi-currency-rupee"></i> AMC Amount (₹) <span class="req">*</span>
                            </label>
                            <div class="amc-input-wrap">
                                <span class="field-icon">₹</span>
                                <input type="number" name="amc_amount" id="amcAmount" class="amc-input" min="0" step="0.01"
                                    placeholder="Enter AMC amount in INR" value="<?= htmlspecialchars($selectedAmount) ?>" required>
                            </div>
                            <div class="amc-hint">
                                <i class="bi bi-info-circle"></i> Annual maintenance contract value in ₹
                            </div>
                        </div>

                        <!-- Status Preview -->
                        <div class="amc-field">
                            <label class="amc-label">
                                <i class="bi bi-check-circle"></i> Status Preview
                            </label>
                            <div class="status-preview-display active" id="statusPreviewDisplay">
                                <span class="status-dot"></span>
                                <span id="statusPreviewText"><?= strtotime($selectedEndDate) >= strtotime(date('Y-m-d')) ? 'Active' : 'Expired' ?></span>
                            </div>
                            <input type="hidden" id="amcStatusPreview" value="<?= strtotime($selectedEndDate) >= strtotime(date('Y-m-d')) ? 'Active' : 'Expired' ?>">
                        </div>
                    </div>
                </div>

            </div>

            <!-- Footer Actions -->
            <div class="amc-card-footer">
                <div class="amc-footer-note">
                    <i class="bi bi-shield-lock"></i> All contract data is stored securely in your database
                </div>
                <div class="amc-footer-actions">
                    <a href="<?= site_url('admin/amc') ?>" class="amc-btn-cancel">
                        <i class="bi bi-x-lg"></i> Cancel
                    </a>
                    <button type="submit" class="amc-btn-save">
                        <i class="bi bi-check2-circle"></i>
                        <?= $isEdit ? 'Update AMC Contract' : 'Save AMC Contract' ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const customerInput = document.getElementById('amcCustomer');
        const customerIdInput = document.getElementById('amcCustomerId');
        const suggBox = document.getElementById('amcCustomerSuggestions');
        const productSelect = document.getElementById('amcProduct');
        const endDateInput = document.getElementById('amcEndDate');
        const statusPreviewDisplay = document.getElementById('statusPreviewDisplay');
        const statusPreviewText = document.getElementById('statusPreviewText');
        const customerSelectedBadge = document.getElementById('customerSelectedBadge');
        const customerSelectedText = document.getElementById('customerSelectedText');
        const customerProductsBaseUrl = <?= json_encode(site_url('admin/amc/customer_products')) ?>;
        const selectedCustomerId = <?= json_encode($selectedCustomerId) ?>;
        const selectedProductId = <?= json_encode($selectedProductId) ?>;

        const customers = <?= json_encode(array_map(function ($customer) {
            return [
                'id' => (int) $customer->id,
                'name' => (string) $customer->name,
                'mobile' => (string) $customer->mobile,
                'address' => (string) $customer->address,
                'label' => (string) $customer->name . ' - ' . (string) $customer->mobile
            ];
        }, $customers)) ?>;

        let currentSuggestions = [];
        let activeCustIndex = -1;
        let isSelectingCustomer = false;

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderSuggestions(list) {
            currentSuggestions = list || [];
            activeCustIndex = -1;

            if (!currentSuggestions.length) {
                suggBox.innerHTML = `
                    <div class="amc-cust-empty">
                        <i class="bi bi-person-x"></i>
                        <span>No customer found matching your search</span>
                    </div>
                `;
                suggBox.style.display = 'block';
                return;
            }

            let html = '';
            currentSuggestions.forEach(function(cust, idx) {
                const initials = ((cust.name || 'CU').substring(0, 2)).toUpperCase();
                const safeName = escapeHtml(cust.name || 'Unnamed Customer');
                const safeMobile = escapeHtml(cust.mobile || '');
                const safeAddress = escapeHtml(cust.address || 'No address saved');

                html += `
                    <div class="amc-cust-item" data-index="${idx}">
                        <div class="amc-cust-avatar">${initials}</div>
                        <div class="amc-cust-info">
                            <div class="amc-cust-name">${safeName}</div>
                            <div class="amc-cust-meta">
                                <span><i class="bi bi-telephone"></i> ${safeMobile}</span>
                                <span><i class="bi bi-geo-alt"></i> ${safeAddress}</span>
                            </div>
                        </div>
                        <span class="amc-cust-badge">Select</span>
                    </div>
                `;
            });

            suggBox.innerHTML = html;
            suggBox.style.display = 'block';

            suggBox.querySelectorAll('.amc-cust-item').forEach(function(item) {
                item.addEventListener('mousedown', function(e) {
                    e.preventDefault();
                    const idx = parseInt(this.getAttribute('data-index'), 10);
                    if (!isNaN(idx) && currentSuggestions[idx]) {
                        selectCustomer(currentSuggestions[idx]);
                    }
                });
            });
        }

        function highlightCustItem(index) {
            const items = suggBox.querySelectorAll('.amc-cust-item');
            if (!items.length) return;

            if (index >= items.length) index = 0;
            if (index < 0) index = items.length - 1;

            activeCustIndex = index;
            items.forEach(function(el, i) {
                if (i === activeCustIndex) {
                    el.classList.add('active');
                } else {
                    el.classList.remove('active');
                }
            });

            const activeEl = items[activeCustIndex];
            if (activeEl) {
                const cTop = suggBox.scrollTop;
                const cBottom = cTop + suggBox.clientHeight;
                const eTop = activeEl.offsetTop;
                const eBottom = eTop + activeEl.offsetHeight;

                if (eTop < cTop) {
                    suggBox.scrollTop = eTop;
                } else if (eBottom > cBottom) {
                    suggBox.scrollTop = eBottom - suggBox.clientHeight;
                }
            }
        }

        function hideSuggestions() {
            suggBox.style.display = 'none';
            suggBox.innerHTML = '';
            activeCustIndex = -1;
        }

        function selectCustomer(customer) {
            if (!customer) return;
            isSelectingCustomer = true;

            customerIdInput.value = customer.id;
            customerInput.value = customer.label;
            setPreview(customer);
            loadProducts(customer.id, null);
            hideSuggestions();

            setTimeout(function() {
                isSelectingCustomer = false;
            }, 200);
        }

        function filterCustomers(query) {
            const q = (query || '').trim().toLowerCase();
            if (!q) {
                return customers.slice(0, 10);
            }
            return customers.filter(function(c) {
                return (c.name && c.name.toLowerCase().includes(q)) ||
                    (c.mobile && c.mobile.includes(q)) ||
                    (c.address && c.address.toLowerCase().includes(q)) ||
                    (c.label && c.label.toLowerCase().includes(q));
            }).slice(0, 15);
        }

        function setPreview(customer) {
            const nameEl = document.getElementById('previewCustomerName');
            const mobileEl = document.getElementById('previewCustomerMobile');
            const addressEl = document.getElementById('previewCustomerAddress');
            const nameCard = document.getElementById('previewNameCard');
            const mobileCard = document.getElementById('previewMobileCard');
            const addressCard = document.getElementById('previewAddressCard');

            if (customer) {
                nameEl.textContent = customer.name;
                nameEl.classList.remove('placeholder');
                nameCard.classList.add('filled');

                mobileEl.textContent = customer.mobile;
                mobileEl.classList.remove('placeholder');
                mobileCard.classList.add('filled');

                addressEl.textContent = customer.address || 'Address not available';
                addressEl.classList.remove('placeholder');
                addressCard.classList.add('filled');

                customerSelectedBadge.classList.add('show');
                customerSelectedText.textContent = customer.name + ' selected successfully';
            } else {
                nameEl.textContent = 'Select a customer';
                nameEl.classList.add('placeholder');
                nameCard.classList.remove('filled');

                mobileEl.textContent = 'Select a customer';
                mobileEl.classList.add('placeholder');
                mobileCard.classList.remove('filled');

                addressEl.textContent = 'Select a customer';
                addressEl.classList.add('placeholder');
                addressCard.classList.remove('filled');

                customerSelectedBadge.classList.remove('show');
            }
        }

        function resetProducts(message) {
            productSelect.innerHTML = '';
            const option = document.createElement('option');
            option.value = '';
            option.textContent = message;
            productSelect.appendChild(option);
            productSelect.disabled = true;
        }

        function updateStatusPreview() {
            if (!endDateInput.value) {
                statusPreviewDisplay.className = 'status-preview-display pending';
                statusPreviewText.textContent = 'Pending';
                return;
            }

            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const selectedDate = new Date(endDateInput.value + 'T00:00:00');

            if (selectedDate >= today) {
                statusPreviewDisplay.className = 'status-preview-display active';
                statusPreviewText.textContent = 'Active';
            } else {
                statusPreviewDisplay.className = 'status-preview-display expired';
                statusPreviewText.textContent = 'Expired';
            }
        }

        function findCustomer(term) {
            const value = (term || '').trim().toLowerCase();
            if (!value) return null;

            return customers.find(function(customer) {
                return customer.label.toLowerCase() === value ||
                    customer.mobile.toLowerCase() === value ||
                    customer.name.toLowerCase() === value;
            }) || null;
        }

        function loadProducts(customerId, preselectedProductId) {
            resetProducts('Loading products...');

            fetch(customerProductsBaseUrl + '/' + customerId, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function(response) {
                    return response.json();
                })
                .then(function(data) {
                    const products = data && Array.isArray(data.products) ? data.products : [];
                    productSelect.innerHTML = '';

                    const defaultOption = document.createElement('option');
                    defaultOption.value = '';
                    defaultOption.textContent = products.length ? 'Select product' : 'No product found for this customer';
                    productSelect.appendChild(defaultOption);

                    if (!products.length) {
                        productSelect.disabled = true;
                        return;
                    }

                    products.forEach(function(product) {
                        const option = document.createElement('option');
                        option.value = product.id;
                        option.textContent = product.product_name +
                            (product.product_modal ? ' | Model: ' + product.product_modal : '') +
                            (product.date_of_purchase ? ' | Purchase: ' + product.date_of_purchase : '');

                        if (String(preselectedProductId || '') === String(product.id)) {
                            option.selected = true;
                        }

                        productSelect.appendChild(option);
                    });

                    productSelect.disabled = false;
                })
                .catch(function() {
                    resetProducts('Unable to load products');
                });
        }

        // Suggestions Event Listeners
        customerInput.addEventListener('focus', function() {
            if (isSelectingCustomer) return;
            const matches = filterCustomers(customerInput.value);
            renderSuggestions(matches);
        });

        customerInput.addEventListener('input', function() {
            if (isSelectingCustomer) return;
            const matches = filterCustomers(customerInput.value);
            renderSuggestions(matches);

            const exactMatch = findCustomer(customerInput.value);
            if (!exactMatch) {
                customerIdInput.value = '';
                setPreview(null);
                resetProducts('Select customer first');
            }
        });

        customerInput.addEventListener('keydown', function(e) {
            if (suggBox.style.display === 'none') {
                if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    const matches = filterCustomers(customerInput.value);
                    renderSuggestions(matches);
                    highlightCustItem(0);
                    e.preventDefault();
                }
                return;
            }

            const items = suggBox.querySelectorAll('.amc-cust-item');
            if (!items.length) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                highlightCustItem(activeCustIndex + 1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                highlightCustItem(activeCustIndex - 1);
            } else if (e.key === 'Enter') {
                if (activeCustIndex >= 0 && activeCustIndex < currentSuggestions.length) {
                    e.preventDefault();
                    selectCustomer(currentSuggestions[activeCustIndex]);
                }
            } else if (e.key === 'Escape') {
                hideSuggestions();
            }
        });

        document.addEventListener('click', function(e) {
            if (!customerInput.contains(e.target) && !suggBox.contains(e.target)) {
                hideSuggestions();
            }
        });

        resetProducts('Select customer first');
        updateStatusPreview();

        if (selectedCustomerId) {
            const selectedCustomer = customers.find(function(customer) {
                return String(customer.id) === String(selectedCustomerId);
            }) || findCustomer(customerInput.value);

            if (selectedCustomer) {
                customerInput.value = selectedCustomer.label;
                customerIdInput.value = selectedCustomer.id;
                setPreview(selectedCustomer);
                loadProducts(selectedCustomer.id, selectedProductId);
            }
        }

        endDateInput.addEventListener('change', updateStatusPreview);
    });
</script>
