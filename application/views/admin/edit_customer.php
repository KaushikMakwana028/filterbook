<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$initials = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', (string)($customer->name ?? 'CU')) ?: 'CU', 0, 2));
?>

<style>
    /* ══════ Edit Customer Page · Filter Book Theme ══════ */
    .ec-view-wrap {
        padding: 4px 0 32px 0;
        font-family: var(--font, 'Poppins', sans-serif);
        color: var(--ink);
    }

    /* ── Page Header ── */
    .ec-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .ec-head-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .ec-head-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--brand, #0a9bf5) 0%, var(--link, #1a7fe0) 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(10, 155, 245, 0.25);
    }
    .ec-head-left h1 {
        font-size: clamp(22px, 3.5vw, 26px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink);
        margin: 0 0 4px 0;
    }
    .ec-head-left p {
        color: var(--mut);
        font-size: 13.5px;
        margin: 0;
    }
    .ec-head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ec-btn-back {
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
    .ec-btn-back:hover {
        background: var(--soft);
        color: var(--brand) !important;
        border-color: var(--brand);
    }

    /* ── Main Form Card ── */
    .ec-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        overflow: hidden;
        width: 100%;
        margin-bottom: 24px;
    }
    .ec-card-header {
        padding: 20px 26px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .ec-card-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .ec-card-header-icon {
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
    .ec-card-header h3 {
        margin: 0;
        font-size: 16.5px;
        font-weight: 700;
        color: var(--ink);
    }
    .ec-card-header p {
        margin: 2px 0 0 0;
        font-size: 12.5px;
        color: var(--mut);
    }
    .ec-id-pill {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: var(--soft);
        color: var(--mut);
        border: 1px solid var(--line);
    }

    /* ── Form Body & Fields ── */
    .ec-form-body {
        padding: 28px;
    }
    .ec-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }
    .ec-field.full {
        grid-column: 1 / -1;
    }
    .ec-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
    }
    .ec-label i {
        color: var(--mut);
        font-size: 15px;
    }
    .ec-label .req {
        color: var(--red, #ef4444);
        font-weight: 700;
    }
    .ec-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }
    .ec-input-wrap i.field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--mut);
        font-size: 16px;
        pointer-events: none;
        z-index: 5;
    }
    .ec-input {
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
    .ec-textarea {
        width: 100%;
        min-height: 120px;
        padding: 12px 14px 12px 48px !important;
        background: var(--card);
        border: 1.5px solid var(--line);
        border-radius: 12px;
        font-size: 13.5px;
        font-family: inherit;
        color: var(--ink);
        transition: all 0.2s ease;
        outline: none;
        resize: vertical;
    }
    .ec-textarea-wrap i.field-icon {
        top: 16px;
        transform: none;
        align-self: flex-start;
    }
    .ec-input:focus,
    .ec-textarea:focus {
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(10, 155, 245, 0.15);
    }
    .ec-input::placeholder,
    .ec-textarea::placeholder {
        color: var(--mut);
        opacity: 0.7;
    }
    .ec-hint {
        margin-top: 6px;
        font-size: 12px;
        color: var(--mut);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* ── Card Footer Actions ── */
    .ec-card-footer {
        padding: 20px 28px;
        background: var(--soft);
        border-top: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }
    .ec-btn-cancel {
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
    .ec-btn-cancel:hover {
        background: var(--line);
        color: var(--ink) !important;
    }
    .ec-btn-save {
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
    .ec-btn-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(10, 155, 245, 0.38);
    }

    /* Dark Mode fine-tuning */
    [data-theme="dark"] .ec-card-footer {
        background: rgba(255, 255, 255, 0.02);
    }

    @media (max-width: 768px) {
        .ec-head {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            margin-bottom: 18px;
        }
        .ec-head-actions {
            width: 100%;
        }
        .ec-btn-back {
            width: 100%;
            justify-content: center;
        }
        .ec-grid {
            grid-template-columns: 1fr;
        }
        .ec-card-footer {
            flex-direction: column-reverse;
        }
        .ec-btn-cancel,
        .ec-btn-save {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="ec-view-wrap">
    <!-- ═══ Page Header ═══ -->
    <div class="ec-head">
        <div class="ec-head-left">
            <div class="ec-head-avatar"><?= $initials ?></div>
            <div>
                <h1>Edit <?= htmlspecialchars($customer->name) ?></h1>
                <p>Customer ID #<?= (int) $customer->id ?> &bull; Update customer profile details used across the order history</p>
            </div>
        </div>
        <div class="ec-head-actions">
            <a href="<?= site_url('admin/orders/customer/' . $customer->id) ?>" class="ec-btn-back">
                <i class="bi bi-arrow-left"></i> Back to Details
            </a>
        </div>
    </div>

    <!-- ═══ Edit Customer Card ═══ -->
    <div class="ec-card">
        <div class="ec-card-header">
            <div class="ec-card-header-left">
                <div class="ec-card-header-icon">
                    <i class="bi bi-person-gear"></i>
                </div>
                <div>
                    <h3>Customer Information</h3>
                    <p>Modify customer profile and contact details</p>
                </div>
            </div>
            <span class="ec-id-pill">ID #<?= (int) $customer->id ?></span>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 m-4 mb-0">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div><?= htmlspecialchars($this->session->flashdata('error')) ?></div>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/orders/update_customer/' . $customer->id) ?>" method="post">
            <div class="ec-form-body">
                <div class="ec-grid">
                    <!-- Customer Name -->
                    <div class="ec-field">
                        <label class="ec-label" for="customerName">
                            <i class="bi bi-person"></i> Customer Name <span class="req">*</span>
                        </label>
                        <div class="ec-input-wrap">
                            <i class="bi bi-person field-icon"></i>
                            <input type="text" id="customerName" name="name" class="ec-input" value="<?= htmlspecialchars($customer->name) ?>" placeholder="Enter customer full name" required>
                        </div>
                    </div>

                    <!-- Mobile Number -->
                    <div class="ec-field">
                        <label class="ec-label" for="customerMobile">
                            <i class="bi bi-telephone"></i> Mobile Number <span class="req">*</span>
                        </label>
                        <div class="ec-input-wrap">
                            <i class="bi bi-telephone field-icon"></i>
                            <input type="text" id="customerMobile" name="mobile" class="ec-input" value="<?= htmlspecialchars($customer->mobile) ?>" placeholder="10-digit mobile number" required>
                        </div>
                        <div class="ec-hint">
                            <i class="bi bi-info-circle"></i> Use a unique mobile number for this customer
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="ec-field full">
                        <label class="ec-label" for="customerAddress">
                            <i class="bi bi-geo-alt"></i> Complete Address
                        </label>
                        <div class="ec-input-wrap ec-textarea-wrap">
                            <i class="bi bi-geo-alt field-icon"></i>
                            <textarea id="customerAddress" name="address" class="ec-textarea" placeholder="Enter street, apartment, locality, city and pincode..."><?= htmlspecialchars($customer->address) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Actions -->
            <div class="ec-card-footer">
                <a href="<?= site_url('admin/orders/customer/' . $customer->id) ?>" class="ec-btn-cancel">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
                <button type="submit" class="ec-btn-save">
                    <i class="bi bi-check2-circle"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
