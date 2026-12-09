<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$productName   = trim($product->name ?? 'Unnamed Product');
$initials      = strtoupper(substr($productName, 0, 2)) ?: 'PR';
$brandName     = !empty($product->brand) ? trim($product->brand) : '—';
$categoryName  = !empty($product->category_name) ? trim($product->category_name) : 'General';
$unitType      = strtoupper($product->unit ?? 'PCS');
$quantity      = (int) ($product->quantity ?? 0);
$purchasePrice = (float) ($product->purchase_price ?? 0);
$sellPrice     = ($product->sell_price !== null && $product->sell_price > 0) ? (float) $product->sell_price : $purchasePrice;
$margin        = max(0, $sellPrice - $purchasePrice);
$marginPct     = $sellPrice > 0 ? round(($margin / $sellPrice) * 100, 1) : 0;
$totalStockVal = $quantity * $sellPrice;
$totalCostVal  = $quantity * $purchasePrice;
$createdDate   = !empty($product->created_at) ? date('d M Y, h:i A', strtotime($product->created_at)) : '—';
$isLowStock    = $quantity <= 5;
$isOutOfStock  = $quantity <= 0;
?>

<div class="page-wrapper">
    <div class="page-content">
        <style>
            /* ══════ Product Detail · FilterBook Theme ══════ */
            .pd-view-wrap {
                padding: 4px 0 32px 0;
                font-family: var(--font, 'Poppins', sans-serif);
                color: var(--ink, #0f172a);
            }

            /* ── Page Header ── */
            .pd-head {
                display: flex;
                flex-wrap: wrap;
                gap: 16px;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 24px;
            }
            .pd-head-left {
                display: flex;
                align-items: center;
                gap: 16px;
            }
            .pd-head-avatar {
                width: 56px;
                height: 56px;
                border-radius: 16px;
                background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
                color: #0369a1;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 22px;
                font-weight: 700;
                flex-shrink: 0;
                box-shadow: 0 4px 14px rgba(2, 132, 199, 0.2);
            }
            [data-theme="dark"] .pd-head-avatar {
                background: linear-gradient(135deg, #0c4a6e 0%, #075985 100%);
                color: #38bdf8;
            }
            .pd-head-left h1 {
                font-size: clamp(22px, 3.5vw, 26px);
                font-weight: 700;
                letter-spacing: -0.5px;
                color: var(--ink, #0f172a);
                margin: 0 0 4px 0;
            }
            .pd-head-left p {
                color: var(--mut, #64748b);
                font-size: 13.5px;
                margin: 0;
            }
            .pd-head-actions {
                display: flex;
                align-items: center;
                gap: 10px;
                flex-wrap: wrap;
            }

            /* Buttons */
            .pd-btn-back {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: var(--card, #ffffff);
                color: var(--ink, #0f172a) !important;
                border: 1px solid var(--line, #e2e8f0);
                border-radius: 12px;
                padding: 9px 18px;
                font-size: 13.5px;
                font-weight: 600;
                text-decoration: none !important;
                cursor: pointer;
                transition: all 0.15s ease;
            }
            .pd-btn-back:hover {
                background: var(--soft, #f8fafc);
                color: var(--brand, #0284c7) !important;
                border-color: var(--brand, #0284c7);
            }
            .pd-btn-edit {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: var(--btn, #0284c7);
                color: #ffffff !important;
                border: 0;
                border-radius: 12px;
                padding: 10px 22px;
                font-size: 13.5px;
                font-weight: 600;
                text-decoration: none !important;
                box-shadow: 0 4px 14px rgba(2, 132, 199, 0.28);
                transition: all 0.18s ease;
                box-sizing: border-box;
            }
            .pd-btn-edit:hover {
                transform: translateY(-1px);
                box-shadow: 0 6px 18px rgba(2, 132, 199, 0.38);
            }
            .pd-btn-delete {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: rgba(239, 68, 68, 0.1);
                color: #ef4444 !important;
                border: 1px solid rgba(239, 68, 68, 0.25);
                border-radius: 12px;
                padding: 9px 18px;
                font-size: 13.5px;
                font-weight: 600;
                text-decoration: none !important;
                transition: all 0.15s ease;
                box-sizing: border-box;
            }
            .pd-btn-delete:hover {
                background: #ef4444;
                color: #ffffff !important;
                border-color: #ef4444;
            }

            /* ── KPI Stat Cards ── */
            .pd-kpi-row {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 16px;
                margin-bottom: 24px;
            }
            .pd-kpi-card {
                background: var(--card, #ffffff);
                border: 1px solid var(--line, #e2e8f0);
                border-radius: 18px;
                padding: 18px 20px;
                box-shadow: var(--sh, 0 1px 3px rgba(0, 0, 0, 0.05));
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 14px;
                transition: transform 0.15s ease, box-shadow 0.15s ease;
            }
            .pd-kpi-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            }
            .pd-kpi-label {
                font-size: 12.5px;
                color: var(--mut, #64748b);
                margin-bottom: 4px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.4px;
            }
            .pd-kpi-val {
                font-size: 22px;
                font-weight: 700;
                color: var(--ink, #0f172a);
                letter-spacing: -0.3px;
                line-height: 1.2;
            }
            .pd-kpi-sub {
                font-size: 11.5px;
                color: var(--mut, #64748b);
                margin-top: 3px;
            }
            .pd-kpi-icon {
                width: 48px;
                height: 48px;
                border-radius: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 22px;
                flex-shrink: 0;
            }
            .pd-kpi-icon.blue {
                background: var(--tint, #e0f2fe);
                color: var(--brand, #0284c7);
            }
            .pd-kpi-icon.green {
                background: rgba(16, 185, 129, 0.12);
                color: #10b981;
            }
            .pd-kpi-icon.amber {
                background: rgba(245, 158, 11, 0.12);
                color: #f59e0b;
            }
            .pd-kpi-icon.purple {
                background: rgba(139, 92, 246, 0.12);
                color: #8b5cf6;
            }

            /* ── Details Grid ── */
            .pd-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                margin-bottom: 24px;
            }
            @media (max-width: 768px) {
                .pd-head {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 14px;
                    margin-bottom: 20px;
                }
                .pd-head-left {
                    width: 100%;
                    gap: 12px;
                }
                .pd-head-avatar {
                    width: 44px;
                    height: 44px;
                    font-size: 18px;
                }
                .pd-head-left h1 {
                    font-size: 21px;
                    margin: 0;
                    line-height: 1.25;
                }
                .pd-head-left p {
                    font-size: 12px;
                    margin: 2px 0 0 0;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }
                .pd-head-actions {
                    display: flex !important;
                    flex-direction: row !important;
                    width: 100% !important;
                    gap: 8px !important;
                }
                .pd-btn-back {
                    display: none !important;
                }
                .pd-btn-edit {
                    flex: 1 1 calc(50% - 4px) !important;
                    width: calc(50% - 4px) !important;
                    height: 42px !important;
                    padding: 0 10px !important;
                    font-size: 13px !important;
                    order: 1;
                }
                .pd-btn-delete {
                    flex: 1 1 calc(50% - 4px) !important;
                    width: calc(50% - 4px) !important;
                    height: 42px !important;
                    padding: 0 10px !important;
                    font-size: 13px !important;
                    order: 2;
                }
                .pd-grid {
                    grid-template-columns: 1fr;
                }
            }

            /* Cards */
            .pd-card {
                background: var(--card, #ffffff);
                border: 1px solid var(--line, #e2e8f0);
                border-radius: 18px;
                padding: 22px;
                box-shadow: var(--sh, 0 1px 3px rgba(0, 0, 0, 0.05));
            }
            .pd-card-title {
                display: flex;
                align-items: center;
                gap: 10px;
                font-size: 15px;
                font-weight: 700;
                color: var(--ink, #0f172a);
                margin-bottom: 18px;
                padding-bottom: 12px;
                border-bottom: 1px solid var(--line, #e2e8f0);
            }
            .pd-card-title i {
                color: var(--brand, #0284c7);
                font-size: 18px;
            }

            /* Field rows */
            .pd-field-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 10px 0;
                border-bottom: 1px dashed var(--line, #e2e8f0);
                font-size: 13.5px;
            }
            .pd-field-row:last-child {
                border-bottom: 0;
            }
            .pd-field-lbl {
                color: var(--mut, #64748b);
                font-weight: 500;
            }
            .pd-field-val {
                color: var(--ink, #0f172a);
                font-weight: 600;
                text-align: right;
            }

            /* Status Pills */
            .pd-stock-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 12px;
                font-weight: 600;
                padding: 4px 10px;
                border-radius: 999px;
            }
            .pd-stock-badge.in-stock {
                background: rgba(16, 185, 129, 0.12);
                color: #10b981;
            }
            .pd-stock-badge.low-stock {
                background: rgba(245, 158, 11, 0.12);
                color: #f59e0b;
            }
            .pd-stock-badge.out-of-stock {
                background: rgba(239, 68, 68, 0.12);
                color: #ef4444;
            }
            .pd-stock-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
            }
        </style>

        <div class="pd-view-wrap">

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= htmlspecialchars($this->session->flashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= htmlspecialchars($this->session->flashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="pd-head">
                <div class="pd-head-left">
                    <div class="pd-head-avatar">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h1><?= htmlspecialchars($productName) ?></h1>
                        <p><?= htmlspecialchars($brandName !== '—' ? ($brandName . ' • ') : '') ?>Product details, inventory status & pricing</p>
                    </div>
                </div>
                <div class="pd-head-actions">
                    <?php $this->load->view('admin/partials/send_notification_button', ['notif_entity_type' => 'product', 'notif_entity_id' => (int) ($product->id ?? 0)]); ?>
                    <!-- <a href="<?= site_url('admin/product') ?>" class="pd-btn-back">
                        <i class="bi bi-arrow-left"></i> Back to Products
                    </a> -->
                    <a href="<?= site_url('admin/product/edit/' . (int) $product->id) ?>" class="pd-btn-edit">
                        <i class="bi bi-pencil-square"></i> Edit Product
                    </a>
                    <a href="<?= site_url('admin/product/delete/' . (int) $product->id) ?>"
                       class="pd-btn-delete"
                       data-confirm="Are you sure you want to delete this product: <?= htmlspecialchars(addslashes($productName)) ?>?">
                        <i class="bi bi-trash3"></i> Delete
                    </a>
                </div>
            </div>

            <!-- KPI Row -->
            <div class="pd-kpi-row">
                <!-- Selling Price -->
                <div class="pd-kpi-card">
                    <div>
                        <div class="pd-kpi-label">Selling Price</div>
                        <div class="pd-kpi-val" style="color: #10b981;">₹<?= number_format($sellPrice, 2) ?></div>
                        <div class="pd-kpi-sub">Customer billing rate</div>
                    </div>
                    <div class="pd-kpi-icon green">
                        <i class="bi bi-tag-fill"></i>
                    </div>
                </div>

                <!-- Purchase Price -->
                <div class="pd-kpi-card">
                    <div>
                        <div class="pd-kpi-label">Purchase Price</div>
                        <div class="pd-kpi-val">₹<?= number_format($purchasePrice, 2) ?></div>
                        <div class="pd-kpi-sub">Cost of acquisition</div>
                    </div>
                    <div class="pd-kpi-icon blue">
                        <i class="bi bi-cart-check"></i>
                    </div>
                </div>

                <!-- Profit Margin -->
                <div class="pd-kpi-card">
                    <div>
                        <div class="pd-kpi-label">Estimated Margin</div>
                        <div class="pd-kpi-val" style="color: #8b5cf6;">₹<?= number_format($margin, 2) ?></div>
                        <div class="pd-kpi-sub"><?= $marginPct ?>% profit margin per unit</div>
                    </div>
                    <div class="pd-kpi-icon purple">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>

                <!-- Stock Quantity -->
                <div class="pd-kpi-card">
                    <div>
                        <div class="pd-kpi-label">Available Stock</div>
                        <div class="pd-kpi-val" style="color: <?= $isOutOfStock ? '#ef4444' : ($isLowStock ? '#f59e0b' : '#0284c7') ?>;">
                            <?= number_format($quantity) ?> <span style="font-size: 14px; font-weight: 500; color: var(--mut);"><?= $unitType ?></span>
                        </div>
                        <div class="pd-kpi-sub">
                            <?php if ($isOutOfStock): ?>
                                <span class="text-danger fw-bold"><i class="bi bi-exclamation-circle"></i> Out of stock</span>
                            <?php elseif ($isLowStock): ?>
                                <span class="text-warning fw-bold"><i class="bi bi-exclamation-triangle"></i> Low stock warning</span>
                            <?php else: ?>
                                <span class="text-success"><i class="bi bi-check-circle"></i> In stock</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="pd-kpi-icon <?= $isOutOfStock ? 'amber' : 'blue' ?>">
                        <i class="bi bi-layers-fill"></i>
                    </div>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="pd-grid">
                <!-- Basic Product Information -->
                <div class="pd-card">
                    <div class="pd-card-title">
                        <i class="bi bi-info-circle-fill"></i> Product Information
                    </div>
                    <div class="pd-field-row">
                        <span class="pd-field-lbl">Product Name</span>
                        <span class="pd-field-val"><?= htmlspecialchars($productName) ?></span>
                    </div>
                    <div class="pd-field-row">
                        <span class="pd-field-lbl">Brand / Manufacturer</span>
                        <span class="pd-field-val"><?= htmlspecialchars($brandName) ?></span>
                    </div>
                    <div class="pd-field-row">
                        <span class="pd-field-lbl">Unit Type</span>
                        <span class="pd-field-val"><?= htmlspecialchars($unitType) ?></span>
                    </div>
                    <div class="pd-field-row">
                        <span class="pd-field-lbl">Category</span>
                        <span class="pd-field-val"><?= htmlspecialchars($categoryName) ?></span>
                    </div>
                    <div class="pd-field-row">
                        <span class="pd-field-lbl">Created Date</span>
                        <span class="pd-field-val"><?= htmlspecialchars($createdDate) ?></span>
                    </div>
                </div>

                <!-- Inventory & Pricing Summary -->
                <div class="pd-card">
                    <div class="pd-card-title">
                        <i class="bi bi-currency-rupee"></i> Pricing & Inventory Value
                    </div>
                    <div class="pd-field-row">
                        <span class="pd-field-lbl">Selling Price</span>
                        <span class="pd-field-val" style="color: #10b981;">₹<?= number_format($sellPrice, 2) ?></span>
                    </div>
                    <div class="pd-field-row">
                        <span class="pd-field-lbl">Cost / Purchase Price</span>
                        <span class="pd-field-val">₹<?= number_format($purchasePrice, 2) ?></span>
                    </div>
                    <div class="pd-field-row">
                        <span class="pd-field-lbl">Profit Margin (Unit)</span>
                        <span class="pd-field-val" style="color: #8b5cf6;">₹<?= number_format($margin, 2) ?> (<?= $marginPct ?>%)</span>
                    </div>
                    <div class="pd-field-row">
                        <span class="pd-field-lbl">Stock Status</span>
                        <span class="pd-field-val">
                            <?php if ($isOutOfStock): ?>
                                <span class="pd-stock-badge out-of-stock"><span class="pd-stock-dot"></span> Out of Stock</span>
                            <?php elseif ($isLowStock): ?>
                                <span class="pd-stock-badge low-stock"><span class="pd-stock-dot"></span> Low Stock (<?= $quantity ?>)</span>
                            <?php else: ?>
                                <span class="pd-stock-badge in-stock"><span class="pd-stock-dot"></span> In Stock (<?= $quantity ?>)</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="pd-field-row">
                        <span class="pd-field-lbl">Total Inventory Sell Value</span>
                        <span class="pd-field-val" style="color: var(--brand, #0284c7);">₹<?= number_format($totalStockVal, 2) ?></span>
                    </div>
                </div>
            </div>

            <!-- Quick Action Shortcuts -->
            <div class="pd-card">
                <div class="pd-card-title">
                    <i class="bi bi-lightning-charge-fill"></i> Quick Actions
                </div>
                <div class="d-flex flex-wrap gap-2 pt-1">
                    <a href="<?= site_url('admin/orders/new_order') ?>" class="pd-btn-back">
                        <i class="bi bi-cart-plus text-primary"></i> Create Order with this Product
                    </a>
                    <a href="<?= site_url('admin/product/edit/' . (int) $product->id) ?>" class="pd-btn-back">
                        <i class="bi bi-pencil-square text-success"></i> Edit Details & Stock
                    </a>
                    <a href="<?= site_url('publiccatalog/view/' . (int) $product->user_id) ?>" target="_blank" class="pd-btn-back">
                        <i class="bi bi-qr-code text-info"></i> View Public Catalog
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
