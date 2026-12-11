<?php
defined('BASEPATH') or exit('No direct script access allowed');

$planSummary           = $plan_summary ?? [];
$subscription          = $planSummary['subscription'] ?? null;
$currentPlanCode       = (string) ($subscription->plan_code ?? '');
$isCurrentPlanExpired  = !empty($planSummary['is_expired']);
$isTrial               = !empty($planSummary['is_trial']);
$hasActivePaidPlan     = !empty($planSummary['has_active_paid_plan']);
$canPurchasePlan       = !empty($planSummary['can_purchase_plan']);
$purchaseLockedMessage = (string) ($planSummary['purchase_locked_message'] ?? '');
$showExpiryWarning     = !empty($planSummary['show_expiry_warning']);
$razorpayEnabled       = trim((string) ($razorpay_key_id ?? '')) !== '';

$paidPlans = [];
$monthlyPrice = 0;
foreach (($plans ?? []) as $p) {
    if (!empty($p['is_trial']) || empty($p['is_active'])) {
        continue;
    }
    $price = round((float) ($p['price'] ?? 0));
    if ($price <= 0) {
        continue;
    }
    if (($p['code'] ?? '') === 'monthly') {
        $monthlyPrice = $price;
    }
    $paidPlans[] = $p;
}
?>

<style>
    .fb-plan-wrap {
        --fb-navy: #04214A;
        --fb-blue-dark: #06336B;
        --fb-blue: #0B5CAD;
        --fb-blue-light: #1E8FE0;
        --fb-cyan: #5CCBF8;
        --fb-card-bg: var(--card, #ffffff);
        --fb-soft-bg: var(--soft, #f4f8fd);
        --fb-text: var(--ink, #0b2240);
        --fb-muted: var(--mut, #5d7490);
        --fb-border: var(--line, #dce8f5);
        max-width: 1140px;
        margin: 0 auto 48px;
    }

    /* ── Hero Banner ── */
    .fb-plan-hero {
        position: relative;
        border-radius: 24px;
        padding: 36px 36px 40px;
        background: linear-gradient(135deg, var(--fb-navy) 0%, var(--fb-blue-dark) 42%, var(--fb-blue) 78%, var(--fb-blue-light) 100%);
        color: #fff;
        overflow: hidden;
        box-shadow: 0 18px 42px -18px rgba(6, 51, 107, 0.55);
        margin-bottom: 24px;
    }

    .fb-plan-hero::before,
    .fb-plan-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        border: 1.5px solid rgba(255, 255, 255, 0.14);
        background: rgba(255, 255, 255, 0.04);
        pointer-events: none;
    }

    .fb-plan-hero::before {
        width: 280px;
        height: 280px;
        top: -110px;
        right: -70px;
    }

    .fb-plan-hero::after {
        width: 190px;
        height: 190px;
        bottom: -85px;
        left: -40px;
    }

    .fb-hero-top {
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .fb-hero-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #fff;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: background .2s;
    }

    .fb-hero-back:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #fff;
    }

    .fb-rzp-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        border-radius: 999px;
        background: rgba(16, 185, 129, 0.18);
        border: 1px solid rgba(110, 231, 183, 0.38);
        color: #d1fae5;
        font-size: 12px;
        font-weight: 600;
    }

    .fb-hero-content {
        position: relative;
        z-index: 1;
        max-width: 680px;
    }

    .fb-hero-content h1 {
        font-size: clamp(1.6rem, 3vw, 2.25rem);
        font-weight: 700;
        margin: 0 0 8px;
        letter-spacing: -0.02em;
        color: #fff;
    }

    .fb-hero-content p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.84);
        margin: 0 0 18px;
        line-height: 1.65;
    }

    .fb-hero-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .fb-hero-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.13);
        border: 1px solid rgba(255, 255, 255, 0.18);
        font-size: 12px;
        font-weight: 600;
        color: #f0f9ff;
    }

    /* ── Current Status Overview Card ── */
    .fb-status-card {
        background: var(--fb-card-bg);
        border: 1px solid var(--fb-border);
        border-radius: 20px;
        padding: 24px 26px;
        box-shadow: var(--sh, 0 8px 26px -14px rgba(11, 80, 150, .14));
        margin-bottom: 28px;
    }

    .fb-status-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--fb-border);
        margin-bottom: 18px;
    }

    .fb-status-title-group {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .fb-status-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .fb-status-icon.expired { background: #fee2e2; color: #dc2626; }
    .fb-status-icon.trial   { background: #e0f2fe; color: #0284c7; }
    .fb-status-icon.active  { background: #dcfce7; color: #059669; }

    .fb-status-eyebrow {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--fb-muted);
    }

    .fb-status-plan-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--fb-text);
        margin: 2px 0 0;
    }

    .fb-status-pills {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .fb-state-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
    }

    .fb-state-badge.expired { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .fb-state-badge.trial   { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .fb-state-badge.active  { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }

    .fb-days-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 999px;
        background: var(--fb-soft-bg);
        border: 1px solid var(--fb-border);
        color: var(--fb-text);
        font-size: 12px;
        font-weight: 600;
    }

    .fb-meta-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .fb-meta-box {
        background: var(--fb-soft-bg);
        border: 1px solid var(--fb-border);
        border-radius: 14px;
        padding: 13px 15px;
    }

    .fb-meta-box span {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: var(--fb-muted);
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .fb-meta-box strong {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: var(--fb-text);
        word-break: break-word;
    }

    .fb-status-msg {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 16px;
        border-radius: 13px;
        font-size: 13px;
        font-weight: 500;
    }

    .fb-status-msg.expired { background: #fff7ed; border: 1px solid #fed7aa; color: #9a3412; }
    .fb-status-msg.trial   { background: #eff6ff; border: 1px solid #dbeafe; color: #1e40af; }
    .fb-status-msg.active  { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }

    [data-theme="dark"] .fb-status-msg.expired { background: rgba(154, 52, 18, 0.22); border-color: rgba(251, 146, 60, 0.35); color: #fed7aa; }
    [data-theme="dark"] .fb-status-msg.trial   { background: rgba(30, 64, 175, 0.24); border-color: rgba(96, 165, 250, 0.32); color: #bfdbfe; }
    [data-theme="dark"] .fb-status-msg.active  { background: rgba(22, 101, 52, 0.22); border-color: rgba(74, 222, 128, 0.32); color: #bbf7d0; }

    /* ── Plan Grid ── */
    .fb-plans-heading {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 18px;
    }

    .fb-plans-heading h2 {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--fb-text);
        margin: 0;
    }

    .fb-plans-heading small {
        font-size: 13px;
        color: var(--fb-muted);
    }

    .fb-plans-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        align-items: stretch;
    }

    .fb-plan-card {
        position: relative;
        background: var(--fb-card-bg);
        border: 1.5px solid var(--fb-border);
        border-radius: 22px;
        padding: 26px 24px 22px;
        display: flex;
        flex-direction: column;
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        box-shadow: var(--sh, 0 8px 24px -14px rgba(11, 80, 150, .14));
    }

    .fb-plan-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 38px -18px rgba(11, 92, 173, 0.35);
    }

    .fb-plan-card.is-featured {
        border-color: #0B5CAD;
        background: linear-gradient(180deg, rgba(11, 92, 173, 0.05) 0%, var(--fb-card-bg) 36%);
        box-shadow: 0 18px 40px -18px rgba(11, 92, 173, 0.38);
    }

    .fb-plan-card.is-current {
        border-color: #10b981;
    }

    .fb-card-top-badge {
        position: absolute;
        top: 18px;
        right: 18px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }

    .fb-badge-monthly  { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .fb-badge-popular  { background: linear-gradient(135deg, #06336B, #0B5CAD); color: #fff; }
    .fb-badge-yearly   { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }

    .fb-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        margin-bottom: 16px;
    }

    .fb-ico-monthly  { background: #eff6ff; color: #2563eb; }
    .fb-ico-popular  { background: linear-gradient(135deg, #06336B, #1E8FE0); color: #fff; }
    .fb-ico-yearly   { background: #ecfdf5; color: #059669; }

    .fb-card-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--fb-text);
        margin: 0 0 4px;
    }

    .fb-card-duration {
        font-size: 12.5px;
        color: var(--fb-muted);
        font-weight: 500;
        margin: 0 0 18px;
    }

    .fb-card-price-row {
        display: flex;
        align-items: baseline;
        gap: 6px;
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid var(--fb-border);
    }

    .fb-card-price {
        font-size: 2.15rem;
        font-weight: 700;
        letter-spacing: -0.03em;
        color: var(--fb-text);
        line-height: 1;
    }

    .fb-plan-card.is-featured .fb-card-price {
        color: #0B5CAD;
    }

    [data-theme="dark"] .fb-plan-card.is-featured .fb-card-price {
        color: #5CCBF8;
    }

    .fb-card-price-cycle {
        font-size: 12px;
        color: var(--fb-muted);
        font-weight: 500;
    }

    .fb-card-features {
        list-style: none;
        padding: 0;
        margin: 0 0 22px;
        flex: 1;
    }

    .fb-card-features li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        font-size: 13px;
        color: var(--fb-text);
        padding: 6px 0;
        line-height: 1.45;
    }

    .fb-feat-check {
        width: 19px;
        height: 19px;
        border-radius: 50%;
        background: #dcfce7;
        color: #059669;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .fb-pay-btn {
        width: 100%;
        height: 46px;
        border-radius: 13px;
        border: none;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all .2s ease;
    }

    .fb-pay-btn.primary {
        background: linear-gradient(135deg, #06336B 0%, #0B5CAD 55%, #1E8FE0 100%);
        color: #fff;
        box-shadow: 0 10px 22px -10px rgba(11, 92, 173, 0.6);
    }

    .fb-pay-btn.primary:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px -10px rgba(11, 92, 173, 0.72);
    }

    .fb-pay-btn.secondary {
        background: var(--fb-soft-bg);
        color: #0B5CAD;
        border: 1.5px solid #bfdbfe;
    }

    [data-theme="dark"] .fb-pay-btn.secondary {
        color: #7cc8fc;
        border-color: #1e4b85;
    }

    .fb-pay-btn.secondary:hover:not(:disabled) {
        background: #0B5CAD;
        color: #fff;
        border-color: #0B5CAD;
    }

    .fb-pay-btn.current {
        background: #ecfdf5;
        color: #047857;
        border: 1.5px solid #86efac;
        cursor: default;
    }

    .fb-pay-btn.locked {
        background: var(--fb-soft-bg);
        color: var(--fb-muted);
        border: 1px solid var(--fb-border);
        cursor: not-allowed;
    }

    .fb-pay-btn:disabled {
        opacity: 0.72;
        cursor: not-allowed;
    }

    .fb-card-foot {
        margin-top: 10px;
        text-align: center;
        font-size: 11.5px;
        color: var(--fb-muted);
    }

    .fb-sync-btn {
        background: transparent;
        border: 1px solid var(--fb-border);
        color: var(--fb-text);
        border-radius: 10px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }

    .fb-sync-btn:hover {
        border-color: #0B5CAD;
        color: #0B5CAD;
    }

    /* Fullscreen Verification Overlay */
    .fb-verify-overlay {
        position: fixed;
        inset: 0;
        background: rgba(4, 33, 74, 0.72);
        backdrop-filter: blur(6px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 10500;
        padding: 20px;
    }

    .fb-verify-overlay.open {
        display: flex;
    }

    .fb-verify-box {
        background: var(--fb-card-bg);
        border: 1px solid var(--fb-border);
        border-radius: 22px;
        padding: 28px 32px;
        text-align: center;
        max-width: 380px;
        width: 100%;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
    }

    @media (max-width: 991px) {
        .fb-plans-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .fb-meta-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .fb-plan-hero {
            padding: 24px 20px 28px;
        }
        .fb-plans-grid,
        .fb-meta-grid {
            grid-template-columns: 1fr;
        }
        .fb-status-card {
            padding: 18px;
        }
    }
</style>

<div class="fb-plan-wrap">
    <!-- Hero -->
    <section class="fb-plan-hero">
        <div class="fb-hero-top">
            <a href="<?= site_url('admin/dashboard') ?>" class="fb-hero-back">
                <i class="bi bi-arrow-left"></i> Back to Home
            </a>
            <span class="fb-rzp-badge">
                <i class="bi bi-shield-fill-check"></i> Razorpay Secured
            </span>
        </div>
        <div class="fb-hero-content">
            <h1>Subscription Plans</h1>
            <p>Keep your FilterBook store unlocked across Web &amp; Mobile App with automated Service, EMI &amp; AMC reminders, customer tracking, and billing.</p>
            <div class="fb-hero-chips">
                <span class="fb-hero-chip"><i class="bi bi-lightning-charge-fill"></i> Instant Activation</span>
                <span class="fb-hero-chip"><i class="bi bi-credit-card-2-front"></i> UPI / Cards / Netbanking</span>
                <span class="fb-hero-chip"><i class="bi bi-phone"></i> Syncs with Mobile App</span>
            </div>
        </div>
    </section>

    <!-- Current / Previous Plan Overview -->
    <?php
    $stateClass = $isCurrentPlanExpired ? 'expired' : ($isTrial ? 'trial' : 'active');
    $stateIcon  = $isCurrentPlanExpired ? 'bi-lock-fill' : ($isTrial ? 'bi-clock-history' : 'bi-patch-check-fill');
    $daysLeft   = (int) ($planSummary['days_left'] ?? 0);
    ?>
    <section class="fb-status-card">
        <div class="fb-status-head">
            <div class="fb-status-title-group">
                <div class="fb-status-icon <?= $stateClass ?>">
                    <i class="bi <?= $stateIcon ?>"></i>
                </div>
                <div>
                    <div class="fb-status-eyebrow">Store Subscription</div>
                    <h2 class="fb-status-plan-name"><?= htmlspecialchars((string) ($planSummary['plan_name'] ?? 'Free Trial')) ?></h2>
                </div>
            </div>
            <div class="fb-status-pills">
                <span class="fb-state-badge <?= $stateClass ?>">
                    <?= htmlspecialchars((string) ($planSummary['status_label'] ?? ($isCurrentPlanExpired ? 'Expired' : 'Active'))) ?>
                </span>
                <span class="fb-days-badge">
                    <i class="bi bi-hourglass-split"></i>
                    <?= $isCurrentPlanExpired ? '0 days left' : ($daysLeft . ' day' . ($daysLeft === 1 ? '' : 's') . ' left') ?>
                </span>
            </div>
        </div>

        <div class="fb-meta-grid">
            <div class="fb-meta-box">
                <span><?= htmlspecialchars((string) ($planSummary['detail_plan_label'] ?? 'Current Plan')) ?></span>
                <strong><?= htmlspecialchars((string) ($planSummary['detail_plan_name'] ?? ($planSummary['plan_name'] ?? 'No Paid Plan'))) ?></strong>
            </div>
            <div class="fb-meta-box">
                <span>Start Date</span>
                <strong><?= htmlspecialchars((string) ($planSummary['start_date'] ?? '-')) ?></strong>
            </div>
            <div class="fb-meta-box">
                <span><?= $isTrial ? 'Trial Ends' : 'Plan Ends' ?></span>
                <strong><?= htmlspecialchars((string) ($planSummary['end_date'] ?? '-')) ?></strong>
            </div>
            <div class="fb-meta-box">
                <span><?= $isTrial ? 'Trial Access' : 'Plan Value' ?></span>
                <strong><?= $isTrial ? 'Free' : ('₹' . number_format((float) ($planSummary['amount'] ?? 0), 0)) ?></strong>
            </div>
        </div>

        <div class="fb-status-msg <?= $stateClass ?>">
            <div>
                <i class="bi bi-info-circle me-1"></i>
                <?= htmlspecialchars((string) ($planSummary['message'] ?? '')) ?>
                <?php if ($showExpiryWarning && !empty($planSummary['warning_message'])): ?>
                    <strong class="ms-1"><?= htmlspecialchars((string) $planSummary['warning_message']) ?></strong>
                <?php endif; ?>
            </div>
            <?php if ($canPurchasePlan && $razorpayEnabled): ?>
                <button type="button" class="fb-sync-btn" id="syncPendingPaymentBtn">
                    <i class="bi bi-arrow-repeat"></i> Check Payment Status
                </button>
            <?php endif; ?>
        </div>

        <?php if ($purchaseLockedMessage !== ''): ?>
            <div class="alert alert-info d-flex align-items-center gap-2 mt-3 mb-0" style="border-radius:12px;">
                <i class="bi bi-shield-lock-fill"></i>
                <span><?= htmlspecialchars($purchaseLockedMessage) ?></span>
            </div>
        <?php endif; ?>
    </section>

    <!-- Purchasable Plans -->
    <div class="fb-plans-heading">
        <div>
            <h2>Choose a Plan</h2>
            <small>Select the billing duration that fits your store. Upgrades apply immediately across Web &amp; App.</small>
        </div>
    </div>

    <div class="fb-plans-grid">
        <?php foreach ($paidPlans as $plan):
            $code        = (string) ($plan['code'] ?? '');
            $accent      = (string) ($plan['accent'] ?? 'monthly');
            $price       = round((float) ($plan['price'] ?? 0));
            $duration    = (int) ($plan['duration_days'] ?? 0);
            $isPopular   = ($code === 'half_yearly' || $accent === 'half-yearly');
            $isYearly    = ($code === 'yearly' || $accent === 'yearly');
            $isCurrent   = !$isCurrentPlanExpired && $currentPlanCode === $code;

            $badgeText  = '';
            $badgeClass = 'fb-badge-monthly';
            $icoClass   = 'fb-ico-monthly';
            $icoName    = 'bi-lightning-charge-fill';

            if ($isPopular) {
                $badgeText  = 'Most Popular';
                $badgeClass = 'fb-badge-popular';
                $icoClass   = 'fb-ico-popular';
                $icoName    = 'bi-stars';
            } elseif ($isYearly) {
                $saving = $monthlyPrice > 0 ? max(0, ($monthlyPrice * 12) - $price) : 0;
                $badgeText  = $saving > 0 ? ('Save ₹' . number_format(round($saving), 0)) : 'Best Value';
                $badgeClass = 'fb-badge-yearly';
                $icoClass   = 'fb-ico-yearly';
                $icoName    = 'bi-trophy-fill';
            } elseif (!empty($plan['tag'])) {
                $badgeText = (string) $plan['tag'];
            }

            $btnLabel = $isCurrent
                ? 'Active Plan'
                : (($currentPlanCode === $code && $isCurrentPlanExpired) ? 'Renew Plan' : 'Buy Plan Now');
        ?>
            <article class="fb-plan-card <?= $isPopular ? 'is-featured' : '' ?> <?= $isCurrent ? 'is-current' : '' ?>">
                <?php if ($badgeText !== ''): ?>
                    <span class="fb-card-top-badge <?= $badgeClass ?>"><?= htmlspecialchars($badgeText) ?></span>
                <?php endif; ?>

                <div class="fb-card-icon <?= $icoClass ?>">
                    <i class="bi <?= $icoName ?>"></i>
                </div>

                <h3 class="fb-card-name"><?= htmlspecialchars((string) str_replace(' Plan', '', (string) ($plan['name'] ?? ''))) ?></h3>
                <p class="fb-card-duration"><?= htmlspecialchars((string) ($plan['duration_label'] ?? ($duration . ' Days'))) ?> · Full Store Access</p>

                <div class="fb-card-price-row">
                    <span class="fb-card-price">₹<?= number_format($price, 0) ?></span>
                    <span class="fb-card-price-cycle">/ <?= $duration ?> days</span>
                </div>

                <ul class="fb-card-features">
                    <?php foreach (($plan['features'] ?? []) as $feature): ?>
                        <li>
                            <span class="fb-feat-check"><i class="bi bi-check-lg"></i></span>
                            <span><?= htmlspecialchars((string) $feature) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php if ($isCurrent): ?>
                    <button type="button" class="fb-pay-btn current" disabled>
                        <i class="bi bi-check-circle-fill"></i> Active Plan
                    </button>
                <?php elseif (!$canPurchasePlan && $purchaseLockedMessage !== ''): ?>
                    <button type="button" class="fb-pay-btn locked" disabled>
                        <i class="bi bi-lock-fill"></i> Available After Expiry
                    </button>
                <?php else: ?>
                    <button
                        type="button"
                        class="fb-pay-btn <?= $isPopular ? 'primary' : 'secondary' ?> js-razorpay-plan-btn"
                        data-plan-code="<?= htmlspecialchars($code) ?>"
                        data-plan-name="<?= htmlspecialchars((string) ($plan['name'] ?? '')) ?>"
                        <?= !$razorpayEnabled ? 'disabled' : '' ?>
                    >
                        <i class="bi bi-gem"></i>
                        <span><?= htmlspecialchars($razorpayEnabled ? $btnLabel : 'Configure Razorpay Keys') ?></span>
                    </button>
                <?php endif; ?>

                <div class="fb-card-foot">Activates immediately · Works on Web &amp; App</div>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<!-- Verification Loading Overlay -->
<div class="fb-verify-overlay" id="planVerifyOverlay" aria-hidden="true">
    <div class="fb-verify-box">
        <div class="spinner-border text-primary mb-3" role="status" style="width:2.5rem;height:2.5rem;"></div>
        <h5 class="fw-bold mb-1" id="planVerifyTitle">Activating Your Plan</h5>
        <p class="text-muted small mb-0" id="planVerifyDesc">Verifying Razorpay payment with server. Please do not close or refresh this tab.</p>
    </div>
</div>

<!-- Fallback form if AJAX verify encounters an issue -->
<form id="razorpayVerifyForm" method="post" action="<?= site_url('admin/plan/verify_payment') ?>" style="display:none;">
    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
</form>

<?php if ($razorpayEnabled): ?>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var PENDING_KEY       = 'fb_web_pending_plan_order';
            var buttons           = document.querySelectorAll('.js-razorpay-plan-btn');
            var syncBtn           = document.getElementById('syncPendingPaymentBtn');
            var overlay           = document.getElementById('planVerifyOverlay');
            var verifyTitle       = document.getElementById('planVerifyTitle');
            var verifyDesc        = document.getElementById('planVerifyDesc');
            var verifyForm        = document.getElementById('razorpayVerifyForm');
            var paymentIdInput    = document.getElementById('razorpay_payment_id');
            var orderIdInput      = document.getElementById('razorpay_order_id');
            var signatureInput    = document.getElementById('razorpay_signature');

            var createOrderUrl    = <?= json_encode(site_url('admin/plan/create_order')) ?>;
            var verifyPaymentUrl  = <?= json_encode(site_url('admin/plan/verify_payment')) ?>;
            var syncPaymentUrl    = <?= json_encode(site_url('admin/plan/sync_payment')) ?>;
            var paymentFailedUrl  = <?= json_encode(site_url('admin/plan/payment_failed')) ?>;
            var dashboardUrl      = <?= json_encode(site_url('admin/dashboard')) ?>;
            var plansUrl          = <?= json_encode(site_url('admin/plan')) ?>;

            var razorpayKey       = <?= json_encode((string) ($razorpay_key_id ?? '')) ?>;
            var companyName       = <?= json_encode((string) ($razorpay_company_name ?? 'FilterBook')) ?>;
            var logoUrl           = <?= json_encode((string) ($razorpay_logo_url ?? '')) ?>;
            var themeColor        = <?= json_encode((string) ($razorpay_theme_color ?? '#0B5CAD')) ?>;

            function showAlert(icon, title, text) {
                if (typeof Swal !== 'undefined') {
                    return Swal.fire({
                        icon: icon,
                        title: title,
                        text: text,
                        confirmButtonColor: '#0B5CAD'
                    });
                }
                alert(title + ': ' + text);
                return Promise.resolve();
            }

            function showActivatedSuccess(msg) {
                try { sessionStorage.removeItem(PENDING_KEY); } catch (e) {}
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Plan Activated!',
                        text: msg || 'Your subscription plan is now active.',
                        showCancelButton: true,
                        confirmButtonText: 'Go to Dashboard',
                        cancelButtonText: 'Stay on Plans',
                        confirmButtonColor: '#0B5CAD'
                    }).then(function (r) {
                        window.location.href = r.isConfirmed ? dashboardUrl : plansUrl;
                    });
                } else {
                    window.location.href = plansUrl;
                }
            }

            function setOverlay(open, title, desc) {
                if (!overlay) return;
                if (title && verifyTitle) verifyTitle.textContent = title;
                if (desc && verifyDesc) verifyDesc.textContent = desc;
                overlay.classList.toggle('open', Boolean(open));
                overlay.setAttribute('aria-hidden', open ? 'false' : 'true');
            }

            function setButtonLoading(btn, loading) {
                if (!btn) return;
                if (!btn.dataset.origHtml) btn.dataset.origHtml = btn.innerHTML;
                btn.disabled = loading;
                btn.innerHTML = loading
                    ? '<span class="spinner-border spinner-border-sm"></span><span>Please wait...</span>'
                    : btn.dataset.origHtml;
            }

            function parseJson(response) {
                return response.text().then(function (txt) {
                    var parsed = null;
                    try {
                        parsed = txt ? JSON.parse(txt) : {};
                    } catch (e) {
                        throw new Error('Unexpected server response (' + response.status + ').');
                    }
                    if (!response.ok || (parsed && parsed.status === false)) {
                        throw new Error((parsed && parsed.message) || ('Request failed (' + response.status + ').'));
                    }
                    return parsed;
                });
            }

            function checkPendingPayment(orderId, markFailedIfUnpaid, reason, description) {
                return fetch(syncPaymentUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        razorpay_order_id: orderId || '',
                        mark_failed_if_unpaid: Boolean(markFailedIfUnpaid),
                        reason: reason || '',
                        description: description || ''
                    })
                }).then(parseJson);
            }

            if (syncBtn) {
                syncBtn.addEventListener('click', function () {
                    var pendingOrder = '';
                    try { pendingOrder = sessionStorage.getItem(PENDING_KEY) || ''; } catch (e) {}
                    syncBtn.disabled = true;
                    checkPendingPayment(pendingOrder, false, '', '')
                        .then(function (res) {
                            if (res && res.plan_activated) {
                                showActivatedSuccess(res.message);
                            } else {
                                showAlert('info', 'No Pending Payment', 'No completed Razorpay payment was found waiting activation.');
                            }
                        })
                        .catch(function (err) {
                            showAlert('error', 'Sync Failed', err.message || 'Unable to verify pending payment.');
                        })
                        .finally(function () {
                            syncBtn.disabled = false;
                        });
                });
            }

            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    if (typeof Razorpay === 'undefined') {
                        showAlert('error', 'Checkout Unavailable', 'Razorpay checkout script failed to load. Please check your internet connection and reload.');
                        return;
                    }

                    var planCode = button.getAttribute('data-plan-code') || '';
                    if (!planCode) {
                        showAlert('error', 'Error', 'Plan code missing.');
                        return;
                    }

                    setButtonLoading(button, true);

                    fetch(createOrderUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ plan_code: planCode })
                    })
                        .then(parseJson)
                        .then(function (result) {
                            if (result && result.plan_activated) {
                                showActivatedSuccess(result.message);
                                return;
                            }
                            if (!result || !result.order || !result.order.id) {
                                throw new Error((result && result.message) || 'Unable to create Razorpay order.');
                            }

                            var order = result.order;
                            var prefill = result.prefill || {};
                            try { sessionStorage.setItem(PENDING_KEY, order.id); } catch (e) {}

                            var rzp = new Razorpay({
                                key: razorpayKey,
                                amount: order.amount,
                                currency: order.currency || 'INR',
                                name: companyName,
                                description: (result.plan && result.plan.name) ? result.plan.name : 'Subscription Plan',
                                image: logoUrl,
                                order_id: order.id,
                                prefill: {
                                    name: prefill.name || '',
                                    email: prefill.email || '',
                                    contact: prefill.contact || ''
                                },
                                notes: {
                                    plan_name: (result.plan && result.plan.name) ? result.plan.name : '',
                                    user: prefill.name || ''
                                },
                                theme: {
                                    color: themeColor
                                },
                                handler: function (response) {
                                    setOverlay(true, 'Activating Your Plan', 'Payment received! Confirming with server...');
                                    fetch(verifyPaymentUrl, {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json'
                                        },
                                        credentials: 'same-origin',
                                        body: JSON.stringify({
                                            razorpay_payment_id: response.razorpay_payment_id || '',
                                            razorpay_order_id: response.razorpay_order_id || '',
                                            razorpay_signature: response.razorpay_signature || ''
                                        })
                                    })
                                        .then(parseJson)
                                        .then(function (verifyRes) {
                                            setOverlay(false);
                                            showActivatedSuccess(verifyRes && verifyRes.message);
                                        })
                                        .catch(function () {
                                            paymentIdInput.value = response.razorpay_payment_id || '';
                                            orderIdInput.value   = response.razorpay_order_id || '';
                                            signatureInput.value = response.razorpay_signature || '';
                                            verifyForm.submit();
                                        });
                                },
                                modal: {
                                    ondismiss: function () {
                                        checkPendingPayment(order.id, true, 'payment_cancelled', 'Checkout closed by user')
                                            .then(function (syncRes) {
                                                if (syncRes && syncRes.plan_activated) {
                                                    showActivatedSuccess(syncRes.message);
                                                }
                                            })
                                            .catch(function () {
                                                fetch(paymentFailedUrl, {
                                                    method: 'POST',
                                                    headers: { 'Content-Type': 'application/json' },
                                                    credentials: 'same-origin',
                                                    body: JSON.stringify({ razorpay_order_id: order.id, reason: 'Popup closed' })
                                                }).catch(function () {});
                                            })
                                            .finally(function () {
                                                setButtonLoading(button, false);
                                            });
                                    }
                                }
                            });

                            rzp.on('payment.failed', function (r) {
                                var errDesc = (r && r.error && r.error.description) ? r.error.description : 'Payment failed';
                                checkPendingPayment(order.id, true, (r && r.error && r.error.reason) || 'payment_failed', errDesc)
                                    .then(function (syncRes) {
                                        if (syncRes && syncRes.plan_activated) {
                                            showActivatedSuccess(syncRes.message);
                                        } else {
                                            showAlert('error', 'Payment Failed', errDesc);
                                        }
                                    })
                                    .catch(function () {
                                        showAlert('error', 'Payment Failed', errDesc);
                                    })
                                    .finally(function () {
                                        setButtonLoading(button, false);
                                    });
                            });

                            rzp.open();
                        })
                        .catch(function (error) {
                            showAlert('error', 'Unable to Start Payment', (error && error.message) || 'Please try again.');
                            setButtonLoading(button, false);
                        });
                });
            });
        });
    </script>
<?php endif; ?>

<?php if ($this->session->flashdata('plan_expired')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Plan Expired',
                    text: <?= json_encode((string) ($this->session->flashdata('plan_expired_message') ?: 'Your subscription plan has expired. Please choose a plan to restore full access.')) ?>,
                    confirmButtonText: 'Choose a Plan',
                    confirmButtonColor: '#0B5CAD'
                });
            }
        });
    </script>
<?php endif; ?>
