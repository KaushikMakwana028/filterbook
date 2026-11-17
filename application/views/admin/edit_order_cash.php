<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
    /* ══════ Edit Cash Order · Filter Book Theme ══════ */
    .eo-view-wrap {
        padding: 4px 0 32px 0;
        font-family: var(--font, 'Poppins', sans-serif);
        color: var(--ink);
    }

    /* ── Page Header ── */
    .eo-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .eo-head-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .eo-head-avatar {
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
    .eo-head-left h1 {
        font-size: clamp(22px, 3.5vw, 26px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink);
        margin: 0 0 4px 0;
    }
    .eo-head-left p {
        color: var(--mut);
        font-size: 13.5px;
        margin: 0;
    }
    .eo-head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .eo-btn-back {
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
    .eo-btn-back:hover {
        background: var(--soft);
        color: var(--brand) !important;
        border-color: var(--brand);
    }

    /* ── Stats Preview Row ── */
    .eo-stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
        width: 100%;
    }
    .eo-stat-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: var(--sh);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .eo-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(10, 155, 245, 0.08);
    }
    .eo-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--mut);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .eo-stat-val {
        font-size: 17px;
        font-weight: 700;
        color: var(--ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 150px;
    }
    .eo-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .eo-stat-icon.blue { background: rgba(10, 155, 245, 0.1); color: var(--brand); }
    .eo-stat-icon.purple { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }
    .eo-stat-icon.green { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .eo-stat-icon.amber { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }

    /* ── Main Form Card ── */
    .eo-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        overflow: hidden;
        width: 100%;
        margin-bottom: 24px;
    }
    .eo-card-header {
        padding: 20px 26px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .eo-card-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .eo-card-header-icon {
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
    .eo-card-header h3 {
        margin: 0;
        font-size: 16.5px;
        font-weight: 700;
        color: var(--ink);
    }
    .eo-card-header p {
        margin: 2px 0 0 0;
        font-size: 12.5px;
        color: var(--mut);
    }
    .eo-badge-cash {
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

    /* ── Form Body & Fields ── */
    .eo-form-body {
        padding: 28px;
    }
    .eo-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }
    .eo-field.full {
        grid-column: 1 / -1;
    }
    .eo-section-divider {
        grid-column: 1 / -1;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 6px 0 0 0;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--mut);
    }
    .eo-section-divider::before,
    .eo-section-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--line);
    }
    .eo-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
    }
    .eo-label i {
        color: var(--mut);
        font-size: 15px;
    }
    .eo-label .req {
        color: var(--red, #ef4444);
        font-weight: 700;
    }
    .eo-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }
    .eo-input-wrap i.field-icon,
    .eo-input-wrap span.field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--mut);
        font-size: 16px;
        font-weight: 700;
        pointer-events: none;
        z-index: 5;
    }
    .eo-input {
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
    .eo-input:focus {
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(10, 155, 245, 0.15);
    }
    .eo-input::placeholder {
        color: var(--mut);
        opacity: 0.7;
    }
    .eo-hint {
        margin-top: 6px;
        font-size: 12px;
        color: var(--mut);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* ── Card Footer Actions ── */
    .eo-card-footer {
        padding: 20px 28px;
        background: var(--soft);
        border-top: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .eo-footer-hint {
        font-size: 12.5px;
        color: var(--mut);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .eo-footer-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .eo-btn-cancel {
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
    .eo-btn-cancel:hover {
        background: var(--line);
        color: var(--ink) !important;
    }
    .eo-btn-save {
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
    .eo-btn-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(10, 155, 245, 0.38);
    }

    /* Dark Mode fine-tuning */
    [data-theme="dark"] .eo-card-footer {
        background: rgba(255, 255, 255, 0.02);
    }

    @media (max-width: 768px) {
        .eo-head {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            margin-bottom: 18px;
        }
        .eo-head-actions {
            width: 100%;
        }
        .eo-btn-back {
            width: 100%;
            justify-content: center;
        }
        .eo-grid {
            grid-template-columns: 1fr;
        }
        .eo-card-footer {
            flex-direction: column;
            align-items: stretch;
        }
        .eo-footer-actions {
            flex-direction: column-reverse;
        }
        .eo-btn-cancel,
        .eo-btn-save {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="eo-view-wrap">
    <!-- ═══ Page Header ═══ -->
    <div class="eo-head">
        <div class="eo-head-left">
            <div class="eo-head-avatar">
                <i class="bi bi-bag-check"></i>
            </div>
            <div>
                <h1>Edit Cash Order</h1>
                <p>Order #<?= (int) $order->id ?> &bull; Update order and payment details for <?= htmlspecialchars($order->product_name ?? 'Product') ?></p>
            </div>
        </div>
        <div class="eo-head-actions">
            <a href="<?= site_url('admin/orders/view/' . $order->id) ?>" class="eo-btn-back">
                <i class="bi bi-arrow-left"></i> Back to Order
            </a>
        </div>
    </div>

    <!-- ═══ Live Preview Stat Cards ═══ -->
    <div class="eo-stats-row">
        <div class="eo-stat-card">
            <div>
                <div class="eo-stat-label">Product</div>
                <div class="eo-stat-val" title="<?= htmlspecialchars($order->product_name) ?>"><?= htmlspecialchars($order->product_name) ?></div>
            </div>
            <div class="eo-stat-icon blue">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
        <div class="eo-stat-card">
            <div>
                <div class="eo-stat-label">Model</div>
                <div class="eo-stat-val" title="<?= htmlspecialchars($order->product_modal) ?>"><?= htmlspecialchars($order->product_modal ?: '—') ?></div>
            </div>
            <div class="eo-stat-icon purple">
                <i class="bi bi-cpu"></i>
            </div>
        </div>
        <div class="eo-stat-card">
            <div>
                <div class="eo-stat-label">Price</div>
                <div class="eo-stat-val">₹<?= number_format((float) $order->price, 2) ?></div>
            </div>
            <div class="eo-stat-icon green">
                <i class="bi bi-currency-rupee"></i>
            </div>
        </div>
        <div class="eo-stat-card">
            <div>
                <div class="eo-stat-label">Down Payment</div>
                <div class="eo-stat-val"><?= !empty($order->down_payment) ? '₹' . number_format((float) $order->down_payment, 2) : '—' ?></div>
            </div>
            <div class="eo-stat-icon amber">
                <i class="bi bi-wallet2"></i>
            </div>
        </div>
    </div>

    <!-- ═══ Edit Order Card ═══ -->
    <div class="eo-card">
        <div class="eo-card-header">
            <div class="eo-card-header-left">
                <div class="eo-card-header-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h3>Order Details</h3>
                    <p>Modify the product specification and payment terms</p>
                </div>
            </div>
            <span class="eo-badge-cash">
                <i class="bi bi-check-circle-fill"></i> Cash Order
            </span>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 m-4 mb-0">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div><?= htmlspecialchars($this->session->flashdata('error')) ?></div>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('admin/orders/update_order') ?>" id="editOrderForm">
            <input type="hidden" name="id" value="<?= (int) $order->id ?>">

            <div class="eo-form-body">
                <div class="eo-grid">
                    <!-- Product Section -->
                    <div class="eo-field">
                        <label class="eo-label" for="productName">
                            <i class="bi bi-box-seam"></i> Product Name <span class="req">*</span>
                        </label>
                        <div class="eo-input-wrap">
                            <i class="bi bi-box-seam field-icon"></i>
                            <input type="text" id="productName" name="product_name" class="eo-input"
                                value="<?= htmlspecialchars($order->product_name) ?>"
                                placeholder="Enter product name" required>
                        </div>
                    </div>

                    <div class="eo-field">
                        <label class="eo-label" for="modalNumb">
                            <i class="bi bi-cpu"></i> Model Number <span class="req">*</span>
                        </label>
                        <div class="eo-input-wrap">
                            <i class="bi bi-hash field-icon"></i>
                            <input type="text" id="modalNumb" name="modal_numb" class="eo-input"
                                value="<?= htmlspecialchars($order->product_modal) ?>"
                                placeholder="Enter model number" required>
                        </div>
                    </div>

                    <!-- Payment Section Divider -->
                    <div class="eo-section-divider">
                        <span>Payment Terms</span>
                    </div>

                    <!-- Price -->
                    <div class="eo-field">
                        <label class="eo-label" for="orderPrice">
                            <i class="bi bi-currency-rupee"></i> Sell Price <span class="req">*</span>
                        </label>
                        <div class="eo-input-wrap">
                            <span class="field-icon">₹</span>
                            <input type="number" id="orderPrice" name="price" class="eo-input"
                                value="<?= htmlspecialchars($order->price) ?>"
                                placeholder="0.00" min="0" step="0.01" required>
                        </div>
                        <div class="eo-hint">
                            <i class="bi bi-info-circle"></i> Total purchase price in INR
                        </div>
                    </div>

                    <!-- Down Payment -->
                    <div class="eo-field">
                        <label class="eo-label" for="downPayment">
                            <i class="bi bi-wallet2"></i> Down Payment (Optional)
                        </label>
                        <div class="eo-input-wrap">
                            <span class="field-icon">₹</span>
                            <input type="number" id="downPayment" name="down_payment" class="eo-input"
                                value="<?= htmlspecialchars($order->down_payment) ?>"
                                placeholder="0.00" min="0" step="0.01">
                        </div>
                        <div class="eo-hint">
                            <i class="bi bi-info-circle"></i> Initial cash collected (leave 0 or empty if none)
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="eo-card-footer">
                <div class="eo-footer-hint">
                    <i class="bi bi-info-circle"></i>
                    Fields marked with <span style="color:#ef4444; font-weight:700;">*</span> are required
                </div>
                <div class="eo-footer-actions">
                    <a href="<?= site_url('admin/orders/view/' . $order->id) ?>" class="eo-btn-cancel">
                        <i class="bi bi-x-lg"></i> Cancel
                    </a>
                    <button type="submit" class="eo-btn-save" onclick="return confirm('Are you sure you want to update this order?')">
                        <i class="bi bi-check2-circle"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
