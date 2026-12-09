<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$rawStatus = (int) ($complaint->status ?? 0);
$statusKey = 'approved';
$statusLabel = 'Approved';
$statusText = 'This complaint has been approved and resolved.';
if ($rawStatus === 1) {
    $statusKey = 'pending';
    $statusLabel = 'Pending';
    $statusText = 'This complaint is awaiting review and action.';
} elseif ($rawStatus === 3) {
    $statusKey = 'reject';
    $statusLabel = 'Rejected';
    $statusText = 'This complaint has been rejected.';
}
$initials = strtoupper(substr((string) ($complaint->name ?? 'CU'), 0, 2));
$cleanMobile = preg_replace('/\D+/', '', (string) ($complaint->mobile ?? ''));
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

    /* ── Bottom Management Card ── */
    .cd-manage-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        padding: 22px 24px;
        box-shadow: var(--sh, 0 4px 20px rgba(15, 23, 42, 0.04));
        margin-top: 24px;
        transition: all 0.2s ease;
    }
    .cd-manage-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
    }
    .cd-manage-header-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(10, 155, 245, 0.1);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }
    [data-theme="dark"] .cd-manage-header-icon {
        background: rgba(14, 165, 233, 0.15);
        color: #38bdf8;
    }
    .cd-manage-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.25;
        margin: 0;
    }
    .cd-manage-sub {
        font-size: 12.5px;
        color: var(--mut);
        margin-top: 3px;
    }
    .cd-manage-status-form {
        margin: 0;
    }
    .cd-manage-status-row {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
    }
    .cd-select-wrap {
        position: relative;
        flex: 1;
        width: 100%;
    }
    .cd-select-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--brand);
        font-size: 15px;
        pointer-events: none;
    }
    .cd-manage-select {
        width: 100%;
        height: 44px;
        padding: 0 16px 0 40px;
        border-radius: 12px;
        border: 1.5px solid var(--line);
        background: var(--soft);
        color: var(--ink);
        font-size: 13.5px;
        font-weight: 600;
        outline: none;
        cursor: pointer;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .cd-manage-select:focus {
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(10, 155, 245, 0.12);
    }
    .cd-btn-update {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 44px;
        padding: 0 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 13.5px;
        background: linear-gradient(135deg, var(--brand, #0a9bf5) 0%, #1a7fe0 100%);
        color: #ffffff;
        border: none;
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.28);
        cursor: pointer;
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    .cd-btn-update:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(10, 155, 245, 0.38);
    }
    .cd-manage-divider {
        height: 1px;
        background: var(--line);
        margin: 20px 0;
    }
    .cd-manage-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .cd-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
        padding: 0 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.18s ease;
        cursor: pointer;
        box-sizing: border-box;
    }
    .cd-action-btn.wa {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }
    .cd-action-btn.wa:hover {
        background: #10b981;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.28);
    }
    .cd-action-btn.call {
        background: rgba(10, 155, 245, 0.1);
        color: var(--brand, #0a9bf5) !important;
        border: 1px solid rgba(10, 155, 245, 0.25);
    }
    .cd-action-btn.call:hover {
        background: var(--brand, #0a9bf5);
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.28);
    }
    .cd-action-btn.del {
        background: rgba(239, 68, 68, 0.08);
        color: #ef4444 !important;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }
    .cd-action-btn.del:hover {
        background: #ef4444;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.28);
    }

    @media (max-width: 768px) {
        .sv-head {
            margin-bottom: 16px;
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
        .cd-manage-card {
            padding: 18px 16px;
        }
        .cd-manage-status-row {
            flex-direction: column;
            gap: 10px;
        }
        .cd-select-wrap,
        .cd-manage-select,
        .cd-btn-update {
            width: 100% !important;
        }
        .cd-manage-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            width: 100%;
        }
        .cd-action-btn.wa {
            flex: 1 1 calc(50% - 4px) !important;
            width: calc(50% - 4px) !important;
            order: 1;
        }
        .cd-action-btn.call {
            flex: 1 1 calc(50% - 4px) !important;
            width: calc(50% - 4px) !important;
            order: 2;
        }
        .cd-action-btn.del {
            flex: 1 1 100% !important;
            width: 100% !important;
            order: 3;
        }
        .cd-status-strip {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
        }
    }
</style>

<div class="sv-view-wrap">
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success d-flex align-items-center gap-2 mb-3 rounded-3" style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.25); color: #10b981;">
            <i class="bi bi-check-circle-fill"></i>
            <div><?= htmlspecialchars($this->session->flashdata('success')) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-3 rounded-3" style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.25); color: #ef4444;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?= htmlspecialchars($this->session->flashdata('error')) ?></div>
        </div>
    <?php endif; ?>

    <!-- ═══ Page Header ═══ -->
    <div class="sv-head">
        <div class="sv-head-left">
            <div class="sv-head-avatar"><?= $initials ?></div>
            <div>
                <h1>Complaint #<?= (int) ($complaint->id ?? 0) ?></h1>
                <p>Submitted by <?= htmlspecialchars($complaint->name ?? '-') ?> &bull; <?= htmlspecialchars($complaint->product_name ?? '-') ?></p>
            </div>
        </div>
        <div class="sv-head-actions">
            <?php $this->load->view('admin/partials/send_notification_button', ['notif_entity_type' => 'complaint', 'notif_entity_id' => (int) ($complaint->id ?? 0)]); ?>
        </div>
    </div>

    <!-- ═══ Status Strip ═══ -->
    <div class="cd-status-strip <?= $statusKey ?>">
        <div class="cd-status-left">
            <div class="cd-status-icon">
                <i class="bi <?= $statusKey === 'pending' ? 'bi-clock-history' : ($statusKey === 'reject' ? 'bi-x-circle' : 'bi-check2-circle') ?>"></i>
            </div>
            <div>
                <div class="cd-status-text"><?= $statusText ?></div>
                <div class="cd-status-sub">
                    <?php if (!empty($complaint->created_at)): ?>
                        Submitted on <?= date('d M Y \a\t h:i A', strtotime($complaint->created_at)) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="cd-status-badge">
            <span class="bi bi-circle-fill" style="font-size: 8px;"></span>
            <?= $statusLabel ?>
        </div>
    </div>

    <!-- ═══ Two-Column Information Cards ═══ -->
    <div class="cd-grid">
        <!-- Customer Information Card -->
        <div class="cd-card">
            <div class="cd-card-header">
                <div class="cd-card-header-icon">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div class="cd-card-title">Customer Information</div>
            </div>
            <div class="cd-card-body">
                <div class="cd-detail-row">
                    <div class="cd-detail-label"><i class="bi bi-person"></i> Full Name</div>
                    <div class="cd-detail-value"><?= htmlspecialchars($complaint->name ?? '-') ?></div>
                </div>
                <div class="cd-detail-row">
                    <div class="cd-detail-label"><i class="bi bi-telephone"></i> Mobile Number</div>
                    <div class="cd-detail-value">
                        <?php if (!empty($cleanMobile)): ?>
                            <a href="tel:<?= $cleanMobile ?>" style="color: var(--brand); text-decoration: none;">
                                <?= htmlspecialchars($complaint->mobile) ?>
                            </a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                </div>
                <div class="cd-detail-row">
                    <div class="cd-detail-label"><i class="bi bi-geo-alt"></i> Address</div>
                    <div class="cd-detail-value"><?= htmlspecialchars($complaint->address ?? '-') ?></div>
                </div>
                <div class="cd-detail-row">
                    <div class="cd-detail-label"><i class="bi bi-pin-map"></i> Area / Location</div>
                    <div class="cd-detail-value"><?= htmlspecialchars($complaint->area ?? '-') ?></div>
                </div>
            </div>
        </div>

        <!-- Product & Issue Details Card -->
        <div class="cd-card">
            <div class="cd-card-header">
                <div class="cd-card-header-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="cd-card-title">Product & Issue Details</div>
            </div>
            <div class="cd-card-body">
                <div class="cd-detail-row">
                    <div class="cd-detail-label"><i class="bi bi-box-seam"></i> Product Name</div>
                    <div class="cd-detail-value"><?= htmlspecialchars($complaint->product_name ?? '-') ?></div>
                </div>
                <div class="cd-detail-row">
                    <div class="cd-detail-label"><i class="bi bi-qr-code"></i> Serial Number</div>
                    <div class="cd-detail-value"><?= htmlspecialchars($complaint->serial_number ?? '-') ?></div>
                </div>
                <div class="cd-detail-row">
                    <div class="cd-detail-label"><i class="bi bi-exclamation-triangle"></i> Issue Type</div>
                    <div class="cd-detail-value" style="color: #ef4444; font-weight: 700;"><?= htmlspecialchars($complaint->issue ?? '-') ?></div>
                </div>
                <div class="cd-detail-row">
                    <div class="cd-detail-label"><i class="bi bi-calendar3"></i> Submission Date</div>
                    <div class="cd-detail-value">
                        <?= !empty($complaint->created_at) ? date('d M Y, h:i A', strtotime($complaint->created_at)) : '-' ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ Complaint Description Card ═══ -->
    <div class="cd-message-card">
        <div class="cd-card-header">
            <div class="cd-card-header-icon">
                <i class="bi bi-file-text"></i>
            </div>
            <div class="cd-card-title">Complaint Description</div>
        </div>
        <?php $details = trim((string) ($complaint->complain_details ?? '')); ?>
        <?php if (!empty($details)): ?>
            <div class="cd-message-body">
                <div class="cd-message-box"><?= nl2br(htmlspecialchars($details)) ?></div>
            </div>
        <?php else: ?>
            <div class="cd-message-empty">
                <i class="bi bi-info-circle fs-3 d-block mb-2 text-muted"></i>
                No additional details provided for this complaint.
            </div>
        <?php endif; ?>
        <div class="cd-meta-strip">
            <div class="cd-meta-item">
                <i class="bi bi-hash"></i>
                <span>Complaint ID: #<?= (int) ($complaint->id ?? 0) ?></span>
            </div>
            <?php if (!empty($complaint->created_at)): ?>
                <div class="cd-meta-item">
                    <i class="bi bi-calendar-event"></i>
                    <span><?= date('d M Y', strtotime($complaint->created_at)) ?></span>
                </div>
                <div class="cd-meta-item">
                    <i class="bi bi-clock"></i>
                    <span><?= date('h:i A', strtotime($complaint->created_at)) ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ═══ Bottom Management Card ═══ -->
    <div class="cd-manage-card">
        <div class="cd-manage-header">
            <div class="cd-manage-header-icon">
                <i class="bi bi-sliders"></i>
            </div>
            <div>
                <div class="cd-manage-title">Complaint Actions & Status</div>
                <div class="cd-manage-sub">Update current resolution status or reach out to customer</div>
            </div>
        </div>

        <div class="cd-manage-body">
            <!-- Status Update Row -->
            <form method="post" action="<?= site_url('admin/complaint/update_status/' . (int) $complaint->id) ?>" class="cd-manage-status-form">
                <div class="cd-manage-status-row">
                    <div class="cd-select-wrap">
                        <i class="bi bi-arrow-repeat cd-select-icon"></i>
                        <select name="status" class="cd-manage-select" aria-label="Complaint Status">
                            <option value="1" <?= $statusKey === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="2" <?= $statusKey === 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="3" <?= $statusKey === 'reject' ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>
                    <button type="submit" class="cd-btn-update">
                        <i class="bi bi-check2-circle"></i> <span>Update Status</span>
                    </button>
                </div>
            </form>

            <!-- Divider -->
            <div class="cd-manage-divider"></div>

            <!-- Communication & Management Buttons -->
            <div class="cd-manage-actions">
                <?php if (!empty($cleanMobile)): ?>
                    <a href="https://wa.me/91<?= $cleanMobile ?>" target="_blank" class="cd-action-btn wa" title="WhatsApp Customer">
                        <i class="bi bi-whatsapp"></i> <span>WhatsApp</span>
                    </a>
                    <a href="tel:<?= $cleanMobile ?>" class="cd-action-btn call" title="Call Customer">
                        <i class="bi bi-telephone-outbound"></i> <span>Call</span>
                    </a>
                <?php endif; ?>
                <a href="<?= site_url('admin/complaint/delete/' . (int) $complaint->id) ?>" class="cd-action-btn del" data-confirm="Are you sure you want to permanently delete this complaint? This action cannot be undone." title="Delete Complaint">
                    <i class="bi bi-trash3"></i> <span>Delete</span>
                </a>
            </div>
        </div>
    </div>
</div>
