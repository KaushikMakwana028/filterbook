<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$paid_count = 0;
$pending_count = 0;
foreach ($emis as $e) {
    if ((string)$e->status === '1' || strtolower((string)$e->status) === 'paid')
        $paid_count++;
    else
        $pending_count++;
}
$total_emis = count($emis);
$progress = $total_emis > 0 ? round(($paid_count / $total_emis) * 100) : 0;
?>

<style>
    /* ══════ Edit EMI Order · Filter Book Theme ══════ */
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

    /* ── Main Form Cards ── */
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
    .eo-badge-emi {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: rgba(139, 92, 246, 0.1);
        color: #8b5cf6;
        border: 1px solid rgba(139, 92, 246, 0.2);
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

    /* ── Progress Section ── */
    .eo-progress-wrap {
        margin-bottom: 20px;
    }
    .eo-progress-info {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
    }
    .eo-progress-bar {
        width: 100%;
        height: 8px;
        background: var(--soft);
        border-radius: 999px;
        overflow: hidden;
    }
    .eo-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #0aa0f6, #10b981);
        border-radius: 999px;
        transition: width 0.6s ease;
    }

    /* ── EMI Schedule Table ── */
    .eo-table-wrap {
        border: 1px solid var(--line);
        border-radius: 14px;
        overflow: hidden;
    }
    .eo-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .eo-table th {
        background: var(--soft);
        padding: 12px 18px;
        font-size: 12px;
        font-weight: 700;
        color: var(--mut);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--line);
        text-align: left;
    }
    .eo-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--line);
        color: var(--ink);
    }
    .eo-table tbody tr:last-child td {
        border-bottom: none;
    }
    .eo-table tbody tr:hover {
        background: var(--soft);
    }
    .eo-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .eo-pill.paid {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }
    .eo-pill.pending {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
    }

    /* ── Card Footer Actions ── */
    .eo-card-footer {
        padding: 20px 28px;
        background: var(--soft);
        border-top: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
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
                <i class="bi bi-credit-card-2-front"></i>
            </div>
            <div>
                <h1>Edit EMI Order</h1>
                <p>Order #<?= (int) $order->id ?> &bull; Update order details and manage installment schedule</p>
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
                <div class="eo-stat-label">Total Price</div>
                <div class="eo-stat-val">₹<?= number_format((float) $order->price, 2) ?></div>
            </div>
            <div class="eo-stat-icon blue">
                <i class="bi bi-currency-rupee"></i>
            </div>
        </div>
        <div class="eo-stat-card">
            <div>
                <div class="eo-stat-label">Down Payment</div>
                <div class="eo-stat-val">₹<?= number_format((float) $order->down_payment, 2) ?></div>
            </div>
            <div class="eo-stat-icon green">
                <i class="bi bi-wallet2"></i>
            </div>
        </div>
        <div class="eo-stat-card">
            <div>
                <div class="eo-stat-label">Monthly EMI</div>
                <div class="eo-stat-val">₹<?= number_format((float) $order->emi_amount, 2) ?></div>
            </div>
            <div class="eo-stat-icon amber">
                <i class="bi bi-calendar-check"></i>
            </div>
        </div>
        <div class="eo-stat-card">
            <div>
                <div class="eo-stat-label">Duration</div>
                <div class="eo-stat-val"><?= (int) $order->emi_duration ?> Months</div>
            </div>
            <div class="eo-stat-icon purple">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
    </div>

    <form method="post" action="<?= site_url('admin/orders/update_order_emi') ?>">
        <input type="hidden" name="id" value="<?= (int) $order->id ?>">

        <!-- ═══ Edit Order Card ═══ -->
        <div class="eo-card">
            <div class="eo-card-header">
                <div class="eo-card-header-left">
                    <div class="eo-card-header-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h3>Order Details</h3>
                        <p>Modify the product specification and installment terms</p>
                    </div>
                </div>
                <span class="eo-badge-emi">
                    <i class="bi bi-credit-card-2-front"></i> EMI Plan
                </span>
            </div>

            <div class="eo-form-body">
                <div class="eo-grid">
                    <!-- Product Name -->
                    <div class="eo-field full">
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

                    <!-- Total Price -->
                    <div class="eo-field">
                        <label class="eo-label" for="orderPrice">
                            <i class="bi bi-currency-rupee"></i> Total Price (₹) <span class="req">*</span>
                        </label>
                        <div class="eo-input-wrap">
                            <span class="field-icon">₹</span>
                            <input type="number" id="orderPrice" name="price" class="eo-input"
                                value="<?= htmlspecialchars($order->price) ?>"
                                placeholder="0.00" min="0" step="0.01" required>
                        </div>
                    </div>

                    <!-- Down Payment -->
                    <div class="eo-field">
                        <label class="eo-label" for="downPayment">
                            <i class="bi bi-wallet2"></i> Down Payment (₹)
                        </label>
                        <div class="eo-input-wrap">
                            <span class="field-icon">₹</span>
                            <input type="number" id="downPayment" name="down_payment" class="eo-input"
                                value="<?= htmlspecialchars($order->down_payment) ?>"
                                placeholder="0.00" min="0" step="0.01">
                        </div>
                    </div>

                    <!-- EMI Amount -->
                    <div class="eo-field">
                        <label class="eo-label" for="emiAmount">
                            <i class="bi bi-cash-stack"></i> Monthly EMI Amount (₹) <span class="req">*</span>
                        </label>
                        <div class="eo-input-wrap">
                            <span class="field-icon">₹</span>
                            <input type="number" id="emiAmount" name="emi_amount" class="eo-input"
                                value="<?= htmlspecialchars($order->emi_amount) ?>"
                                placeholder="0.00" min="0" step="0.01" required>
                        </div>
                    </div>

                    <!-- Total Months -->
                    <div class="eo-field">
                        <label class="eo-label" for="emiDuration">
                            <i class="bi bi-calendar3"></i> Total Months <span class="req">*</span>
                        </label>
                        <div class="eo-input-wrap">
                            <i class="bi bi-clock field-icon"></i>
                            <input type="number" id="emiDuration" name="emi_duration" class="eo-input"
                                value="<?= htmlspecialchars($order->emi_duration) ?>"
                                placeholder="e.g. 6, 12, 24" min="1" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ═══ EMI Schedule Card ═══ -->
        <div class="eo-card">
            <div class="eo-card-header">
                <div class="eo-card-header-left">
                    <div class="eo-card-header-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <h3>EMI Schedule</h3>
                        <p>Track payment status across all installments</p>
                    </div>
                </div>
                <div style="display:flex; gap:8px;">
                    <span class="eo-pill paid"><i class="bi bi-check-circle-fill"></i> <?= $paid_count ?> Paid</span>
                    <span class="eo-pill pending"><i class="bi bi-hourglass-split"></i> <?= $pending_count ?> Pending</span>
                </div>
            </div>

            <div class="eo-form-body">
                <!-- Progress Bar -->
                <div class="eo-progress-wrap">
                    <div class="eo-progress-info">
                        <span>Payment Progress</span>
                        <span><?= $progress ?>% Complete</span>
                    </div>
                    <div class="eo-progress-bar">
                        <div class="eo-progress-fill" style="width: <?= $progress ?>%;"></div>
                    </div>
                </div>

                <?php if ($total_emis > 0): ?>
                    <div class="eo-table-wrap">
                        <table class="eo-table">
                            <thead>
                                <tr>
                                    <th>EMI #</th>
                                    <th>Due Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($emis as $e): ?>
                                    <tr>
                                        <td><strong>#<?= htmlspecialchars($e->emi_number) ?></strong></td>
                                        <td>
                                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                                            <?= !empty($e->emi_date) ? date('d M Y', strtotime($e->emi_date)) : '—' ?>
                                        </td>
                                        <td><strong>₹<?= number_format((float) ($e->amount ?? $order->emi_amount), 2) ?></strong></td>
                                        <td>
                                            <?php if ((string)$e->status === '1' || strtolower((string)$e->status) === 'paid'): ?>
                                                <span class="eo-pill paid"><i class="bi bi-check-circle-fill"></i> Paid</span>
                                            <?php else: ?>
                                                <span class="eo-pill pending"><i class="bi bi-clock"></i> Pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 32px; color: var(--mut);">
                        <i class="bi bi-calendar-x" style="font-size: 36px; display: block; margin-bottom: 8px;"></i>
                        <p style="margin: 0;">No EMI installment records generated yet.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Footer Actions -->
            <div class="eo-card-footer">
                <a href="<?= site_url('admin/orders/view/' . $order->id) ?>" class="eo-btn-cancel">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
                <button type="submit" class="eo-btn-save" onclick="return confirm('Are you sure you want to update this EMI order?')">
                    <i class="bi bi-check2-circle"></i> Save Changes
                </button>
            </div>
        </div>
    </form>
</div>
