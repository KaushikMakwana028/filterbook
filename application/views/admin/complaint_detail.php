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
            <?php if (!empty($cleanMobile)): ?>
                <a href="https://wa.me/91<?= $cleanMobile ?>" target="_blank" class="btn-act-whatsapp" style="text-decoration: none;">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
            <?php endif; ?>
            <a href="<?= site_url('admin/complaint') ?>" class="sv-btn-back">
                <i class="bi bi-arrow-left"></i> Back to Complaints
            </a>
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

    <!-- ═══ Action Toolbar ═══ -->
    <div class="cd-actions-bar">
        <form method="post" action="<?= site_url('admin/complaint/update_status/' . (int) $complaint->id) ?>" class="cd-status-form">
            <select name="status" class="cd-select">
                <option value="1" <?= $statusKey === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="2" <?= $statusKey === 'approved' ? 'selected' : '' ?>>Approved</option>
                <option value="3" <?= $statusKey === 'reject' ? 'selected' : '' ?>>Reject</option>
            </select>
            <button type="submit" class="btn-p">
                <i class="bi bi-check2-circle"></i> Update Status
            </button>
        </form>

        <div class="cd-action-group">
            <?php if (!empty($cleanMobile)): ?>
                <a href="tel:<?= $cleanMobile ?>" class="btn-act-call" style="text-decoration: none;">
                    <i class="bi bi-telephone-outbound"></i> Call
                </a>
            <?php endif; ?>

            <a href="<?= site_url('admin/complaint/delete/' . (int) $complaint->id) ?>" class="btn-act-delete" onclick="return confirm('Are you sure you want to permanently delete this complaint? This action cannot be undone.')">
                <i class="bi bi-trash3"></i> Delete
            </a>
        </div>
    </div>
</div>
