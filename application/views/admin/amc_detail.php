<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$today = strtotime(date('Y-m-d'));
$startTs = !empty($amc->start_date) ? strtotime($amc->start_date) : null;
$endTs = !empty($amc->end_date) ? strtotime($amc->end_date) : null;
$isActive = (int) ($amc->status ?? 0) === 1 && $endTs && $endTs >= $today;
$daysLeft = $endTs ? (int) floor(($endTs - $today) / 86400) : null;
$statusLabel = $isActive ? 'Active' : 'Expired';
$initials = strtoupper(substr((string) ($amc->customer_name ?? 'NA'), 0, 2));
$cleanMobile = preg_replace('/\D+/', '', (string) ($amc->mobile ?? ''));
if (strlen($cleanMobile) > 10) {
    $cleanMobile = substr($cleanMobile, -10);
}
?>

<style>
    .sv-view-wrap {
        padding: 4px 0 32px 0;
    }

    /* ── Page Header ── */
    .sv-head {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .sv-head-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .sv-head-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
        color: #0369a1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(10, 155, 245, 0.15);
    }
    [data-theme="dark"] .sv-head-avatar {
        background: linear-gradient(135deg, #0c4a6e 0%, #075985 100%);
        color: #38bdf8;
    }
    .sv-head-left h1 {
        font-size: clamp(22px, 3.5vw, 26px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink);
        margin: 0 0 4px 0;
    }
    .sv-head-left p {
        color: var(--mut);
        font-size: 13.5px;
        margin: 0;
    }
    .sv-head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .sv-btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--card);
        color: var(--ink) !important;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sv-btn-back:hover {
        background: var(--soft);
        color: var(--brand) !important;
        border-color: var(--brand);
    }
    .sv-btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--tint);
        color: var(--brand) !important;
        border: 1px solid rgba(10, 155, 245, 0.25);
        border-radius: 12px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .sv-btn-edit:hover {
        background: var(--brand);
        color: #ffffff !important;
    }
    .sv-btn-del {
        display: inline-flex;
        align-items: center;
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
    }
    .sv-btn-del:hover {
        background: #ef4444;
        color: #ffffff !important;
    }
    .sv-btn-wa {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(16, 185, 129, 0.12);
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.25);
        border-radius: 12px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .sv-btn-wa:hover {
        background: #10b981;
        color: #ffffff !important;
    }
    .sv-btn-call {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--tint);
        color: var(--brand) !important;
        border: 1px solid rgba(10, 155, 245, 0.25);
        border-radius: 12px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .sv-btn-call:hover {
        background: var(--brand);
        color: #ffffff !important;
    }

    /* ── Stat Cards ── */
    .sv-stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .sv-stat-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: var(--sh);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        transition: transform 0.15s ease;
    }
    .sv-stat-card:hover {
        transform: translateY(-2px);
    }
    .sv-stat-label {
        font-size: 12.5px;
        color: var(--mut);
        margin-bottom: 4px;
        font-weight: 500;
    }
    .sv-stat-val {
        font-size: 20px;
        font-weight: 700;
        color: var(--ink);
        letter-spacing: -0.3px;
    }
    .sv-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .sv-stat-icon.blue {
        background: var(--tint);
        color: var(--brand);
    }
    .sv-stat-icon.green {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }
    .sv-stat-icon.amber {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
    }
    .sv-stat-icon.red {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
    }

    /* ── 2-Column Info Grid ── */
    .sv-grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .sv-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 18px;
        box-shadow: var(--sh);
        overflow: hidden;
    }
    .sv-card-header {
        background: var(--soft);
        border-bottom: 1px solid var(--line);
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .sv-card-header-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        background: var(--tint);
        color: var(--brand);
    }
    .sv-card-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--ink);
        margin: 0;
    }
    .sv-card-body {
        padding: 20px;
    }

    /* ── Detail Row ── */
    .sv-row-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--line);
    }
    .sv-row-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .sv-row-item:first-child {
        padding-top: 0;
    }
    .sv-row-label {
        font-size: 13px;
        color: var(--mut);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sv-row-val {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink);
        text-align: right;
        word-break: break-word;
    }

    /* ── Pill Badges ── */
    .sv-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
    }
    .sv-pill.is-success {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }
    .sv-pill.is-danger {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
    }
    .sv-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* Notice Card */
    .sv-notice {
        background: var(--soft);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 16px 20px;
        margin-top: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 13px;
        color: var(--ink);
    }
    .sv-notice i {
        font-size: 20px;
        color: var(--brand);
        flex-shrink: 0;
    }

    @media (max-width: 768px) {
        .sv-head {
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
            margin-bottom: 20px;
        }
        .sv-head-left {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 14px !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        .sv-head-avatar {
            width: 44px !important;
            height: 44px !important;
            font-size: 15px !important;
            flex-shrink: 0 !important;
        }
        .sv-head-left > div:not(.sv-head-avatar) {
            min-width: 0 !important;
            flex: 1 1 auto !important;
            overflow: hidden !important;
        }
        .sv-head-left h1 {
            font-size: 21px !important;
            margin: 0 !important;
            line-height: 1.25 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .sv-head-left p {
            font-size: 12px !important;
            margin: 2px 0 0 0 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .sv-head-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            width: 100%;
        }
        .sv-head-actions > * {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 12px;
            font-size: 13px;
            border-radius: 12px;
            text-align: center;
            white-space: nowrap;
            height: 42px;
            box-sizing: border-box;
        }
        .sv-btn-back {
            display: none !important;
        }
        .sv-btn-edit {
            flex: 1 1 calc(50% - 4px) !important;
            width: calc(50% - 4px) !important;
            order: 1;
        }
        .sv-btn-del {
            flex: 1 1 calc(50% - 4px) !important;
            width: calc(50% - 4px) !important;
            order: 2;
        }
        .sv-btn-wa {
            flex: 1 1 calc(50% - 4px) !important;
            width: calc(50% - 4px) !important;
            order: 3;
        }
        .sv-btn-call {
            flex: 1 1 calc(50% - 4px) !important;
            width: calc(50% - 4px) !important;
            order: 4;
        }
    }
</style>

<div class="sv-view-wrap">
    <!-- ═══ Page Header ═══ -->
    <div class="sv-head">
        <div class="sv-head-left">
            <div class="sv-head-avatar"><?= $initials ?></div>
            <div>
                <h1>AMC Contract #<?= (int) ($amc->id ?? 0) ?></h1>
                <p><?= htmlspecialchars($amc->customer_name ?? 'Customer') ?> &bull; <?= htmlspecialchars($amc->product_name ?? '-') ?></p>
            </div>
        </div>
        <div class="sv-head-actions">
            <?php $this->load->view('admin/partials/send_notification_button', ['notif_entity_type' => 'amc', 'notif_entity_id' => (int) ($amc->id ?? 0)]); ?>
            <a href="<?= site_url('admin/amc/edit/' . (int) $amc->id) ?>" class="sv-btn-edit">
                <i class="bi bi-pencil"></i> Edit Contract
            </a>
            <?php if (!empty($cleanMobile)): ?>
                <a href="https://wa.me/91<?= $cleanMobile ?>" target="_blank" class="sv-btn-wa" title="WhatsApp Customer">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
                <a href="tel:<?= $cleanMobile ?>" class="sv-btn-call" title="Call Customer">
                    <i class="bi bi-telephone"></i> Call
                </a>
            <?php endif; ?>
            <a href="<?= site_url('admin/amc/delete/' . (int) $amc->id) ?>" class="sv-btn-del" data-confirm="Are you sure you want to delete this AMC contract?">
                <i class="bi bi-trash3"></i> Delete
            </a>
            <!-- <a href="<?= site_url('admin/amc') ?>" class="sv-btn-back">
                <i class="bi bi-arrow-left"></i> Back to AMC
            </a> -->
        </div>
    </div>

    <!-- ═══ Stats Cards ═══ -->
    <div class="sv-stats-row">
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Contract Amount</div>
                <div class="sv-stat-val">₹<?= number_format((float) ($amc->amount ?? 0), 2) ?></div>
            </div>
            <div class="sv-stat-icon blue">
                <i class="bi bi-wallet2"></i>
            </div>
        </div>
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Contract Status</div>
                <div class="sv-stat-val">
                    <?php if ($isActive): ?>
                        <span class="sv-pill is-success"><span class="sv-dot"></span> Active</span>
                    <?php else: ?>
                        <span class="sv-pill is-danger"><span class="sv-dot"></span> Expired</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="sv-stat-icon <?= $isActive ? 'green' : 'red' ?>">
                <i class="bi <?= $isActive ? 'bi-shield-check' : 'bi-shield-x' ?>"></i>
            </div>
        </div>
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Total Duration</div>
                <div class="sv-stat-val">
                    <?= ($startTs && $endTs) ? round(($endTs - $startTs) / 86400) . ' Days' : '-' ?>
                </div>
            </div>
            <div class="sv-stat-icon amber">
                <i class="bi bi-calendar-range"></i>
            </div>
        </div>
        <div class="sv-stat-card">
            <div>
                <div class="sv-stat-label">Days Remaining</div>
                <div class="sv-stat-val">
                    <?= $daysLeft !== null ? ($daysLeft > 0 ? $daysLeft . ' Days' : 'Expired') : '-' ?>
                </div>
            </div>
            <div class="sv-stat-icon <?= ($daysLeft !== null && $daysLeft > 0) ? 'blue' : 'red' ?>">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>

    <!-- ═══ 2-Column Information Cards ═══ -->
    <div class="sv-grid-2">
        <!-- Customer Info -->
        <div class="sv-card">
            <div class="sv-card-header">
                <div class="sv-card-header-icon"><i class="bi bi-person"></i></div>
                <h5>Customer Information</h5>
            </div>
            <div class="sv-card-body">
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-person"></i> Customer Name</div>
                    <div class="sv-row-val"><?= htmlspecialchars($amc->customer_name ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-telephone"></i> Mobile Number</div>
                    <div class="sv-row-val">
                        <?php if (!empty($cleanMobile)): ?>
                            <a href="tel:<?= $cleanMobile ?>" style="color: var(--brand); text-decoration: none;">
                                <?= htmlspecialchars($amc->mobile) ?>
                            </a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-geo-alt"></i> Address</div>
                    <div class="sv-row-val"><?= htmlspecialchars($amc->address ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-pin-map"></i> Area</div>
                    <div class="sv-row-val"><?= htmlspecialchars($amc->area ?? '-') ?></div>
                </div>
            </div>
        </div>

        <!-- Contract & Product Details -->
        <div class="sv-card">
            <div class="sv-card-header">
                <div class="sv-card-header-icon"><i class="bi bi-file-earmark-check"></i></div>
                <h5>Contract & Product Details</h5>
            </div>
            <div class="sv-card-body">
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-box-seam"></i> Product Name</div>
                    <div class="sv-row-val"><?= htmlspecialchars($amc->product_name ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-tag"></i> Model</div>
                    <div class="sv-row-val"><?= htmlspecialchars($amc->product_modal ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-qr-code"></i> Serial Number</div>
                    <div class="sv-row-val"><?= htmlspecialchars($amc->serial_number ?? '-') ?></div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-calendar-check"></i> Start Date</div>
                    <div class="sv-row-val">
                        <?= !empty($amc->start_date) ? date('d M Y', strtotime($amc->start_date)) : '-' ?>
                    </div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-calendar-x"></i> End Date</div>
                    <div class="sv-row-val">
                        <?= !empty($amc->end_date) ? date('d M Y', strtotime($amc->end_date)) : '-' ?>
                    </div>
                </div>
                <div class="sv-row-item">
                    <div class="sv-row-label"><i class="bi bi-currency-rupee"></i> Total Amount</div>
                    <div class="sv-row-val" style="color: var(--brand); font-weight: 700;">
                        ₹<?= number_format((float) ($amc->amount ?? 0), 2) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notice / Status Note -->
    <?php if ($isActive && $daysLeft !== null && $daysLeft <= 30): ?>
        <div class="sv-notice" style="background: rgba(245, 158, 11, 0.08); border-color: rgba(245, 158, 11, 0.25);">
            <i class="bi bi-exclamation-triangle-fill" style="color: #f59e0b;"></i>
            <div>
                <strong>Renewal Reminder:</strong> This AMC contract will expire in <strong><?= $daysLeft ?> days</strong>. Please reach out to the customer for renewal.
            </div>
        </div>
    <?php elseif (!$isActive): ?>
        <div class="sv-notice" style="background: rgba(239, 68, 68, 0.08); border-color: rgba(239, 68, 68, 0.25);">
            <i class="bi bi-info-circle-fill" style="color: #ef4444;"></i>
            <div>
                <strong>Contract Expired:</strong> This contract expired on <strong><?= !empty($amc->end_date) ? date('d M Y', strtotime($amc->end_date)) : '-' ?></strong>. Contact customer for contract renewal.
            </div>
        </div>
    <?php endif; ?>
</div>
