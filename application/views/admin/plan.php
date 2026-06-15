<?php
$planSummary = $plan_summary ?? null;
$subscription = $planSummary['subscription'] ?? null;
$currentPlanCode = $subscription->plan_code ?? '';
$isCurrentPlanExpired = !empty($planSummary['is_expired']);
$canPurchasePlan = !empty($planSummary['can_purchase_plan']);
$purchaseLockedMessage = (string) ($planSummary['purchase_locked_message'] ?? '');
$paymentLabel = !empty($planSummary['is_trial']) ? 'Trial Access' : 'Plan Payment';
$paymentValue = !empty($planSummary['is_trial'])
    ? 'Free'
    : 'Rs ' . number_format((float) ($planSummary['amount'] ?? 0), 0);
$razorpayEnabled = trim((string) ($razorpay_key_id ?? '')) !== '';
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

    /* ═══════════════════════════════════════
       PLAN PAGE — CSS VARIABLES
    ═══════════════════════════════════════ */
    .plan-page-wrap {
        --pp-bg: #060b18;
        --pp-surface: #0d1426;
        --pp-surface2: #111c35;
        --pp-border: rgba(255, 255, 255, 0.07);
        --pp-border2: rgba(255, 255, 255, 0.13);
        --pp-text1: #f1f5f9;
        --pp-text2: #94a3b8;
        --pp-text3: #64748b;

        --indigo: #6366f1;
        --indigo-l: #818cf8;
        --indigo-glow: rgba(99, 102, 241, 0.18);
        --emerald: #10b981;
        --emerald-l: #34d399;
        --emerald-glow: rgba(16, 185, 129, 0.18);
        --amber: #f59e0b;
        --amber-l: #fbbf24;
        --amber-glow: rgba(245, 158, 11, 0.18);
        --rose: #f43f5e;
        --rose-glow: rgba(244, 63, 94, 0.18);
        --violet: #8b5cf6;
        --violet-l: #a78bfa;
        --violet-glow: rgba(139, 92, 246, 0.18);

        --r-sm: 10px;
        --r-md: 16px;
        --r-lg: 20px;
        --r-xl: 28px;
    }

    /* ── Light theme ── */
    [data-theme="light"] .plan-page-wrap {
        --pp-bg: #eef2ff;
        --pp-surface: #ffffff;
        --pp-surface2: #f8fafc;
        --pp-border: rgba(0, 0, 0, 0.07);
        --pp-border2: rgba(0, 0, 0, 0.11);
        --pp-text1: #0f172a;
        --pp-text2: #475569;
        --pp-text3: #94a3b8;
    }

    /* ── Base ── */
    .plan-page-wrap {
        font-family: 'Inter', sans-serif;
        background: var(--pp-bg);
        min-height: 100vh;
        padding: 32px 20px 80px;
        position: relative;
        overflow-x: hidden;
        transition: background .3s;
    }

    .plan-shell {
        max-width: 1100px;
        margin: 0 auto;
    }

    /* ── Orbs (dark only) ── */
    .plan-orbs {
        pointer-events: none;
        position: fixed;
        inset: 0;
        z-index: 0;
        overflow: hidden;
    }

    .plan-orbs span {
        position: absolute;
        border-radius: 50%;
        filter: blur(110px);
        opacity: 0;
        animation: orbFloat 14s ease-in-out infinite alternate;
    }

    :not([data-theme="light"]) .plan-orbs span {
        opacity: 0.16;
    }

    [data-theme="light"] .plan-orbs span {
        opacity: 0.04;
    }

    .plan-orbs span:nth-child(1) {
        width: 560px;
        height: 560px;
        background: var(--indigo);
        top: -180px;
        right: -80px;
        animation-duration: 14s;
    }

    .plan-orbs span:nth-child(2) {
        width: 460px;
        height: 460px;
        background: var(--emerald);
        bottom: -120px;
        left: -60px;
        animation-duration: 19s;
        animation-delay: -6s;
    }

    .plan-orbs span:nth-child(3) {
        width: 360px;
        height: 360px;
        background: var(--amber);
        top: 38%;
        left: 42%;
        animation-duration: 23s;
        animation-delay: -10s;
        opacity: .08;
    }

    @keyframes orbFloat {
        from {
            transform: translate(0, 0) scale(1);
        }

        to {
            transform: translate(36px, 28px) scale(1.1);
        }
    }

    .plan-z {
        position: relative;
        z-index: 1;
    }

    /* ── Flash ── */
    .plan-flash {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
        animation: fadeSlide .3s ease;
    }

    .plan-flash.success {
        background: rgba(16, 185, 129, .1);
        border: 1px solid rgba(16, 185, 129, .25);
        color: var(--emerald-l);
    }

    .plan-flash.error {
        background: rgba(244, 63, 94, .09);
        border: 1px solid rgba(244, 63, 94, .22);
        color: #fb7185;
    }

    @keyframes fadeSlide {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ══════════════════════════
       HERO
    ══════════════════════════ */
    .plan-hero {
        position: relative;
        border-radius: var(--r-xl);
        padding: 52px 48px 76px;
        overflow: hidden;
        background: linear-gradient(135deg, #0f1a3a 0%, #1a0f3a 50%, #0f2a1a 100%);
        border: 1px solid var(--pp-border2);
        margin-bottom: 0;
    }

    [data-theme="light"] .plan-hero {
        background: linear-gradient(135deg, #1e2a5e 0%, #312060 50%, #0f3a20 100%);
    }

    .plan-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 50% at 80% 20%, rgba(99, 102, 241, .2) 0%, transparent 60%),
            radial-gradient(ellipse 40% 40% at 20% 80%, rgba(16, 185, 129, .15) 0%, transparent 60%);
    }

    .plan-hero-inner {
        position: relative;
        z-index: 1;
        max-width: 640px;
    }

    .plan-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        background: rgba(99, 102, 241, .18);
        border: 1px solid rgba(99, 102, 241, .35);
        border-radius: 100px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--indigo-l);
        margin-bottom: 20px;
    }

    .plan-hero h1 {
        font-size: clamp(1.9rem, 3.8vw, 3rem);
        font-weight: 900;
        line-height: 1.1;
        letter-spacing: -.03em;
        color: #f1f5f9;
        margin: 0 0 16px;
    }

    .plan-hero h1 em {
        font-style: normal;
        background: linear-gradient(135deg, var(--indigo-l), var(--emerald-l));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .plan-hero p {
        font-size: .98rem;
        color: rgba(241, 245, 249, .7);
        line-height: 1.75;
        margin: 0;
    }

    /* ══════════════════════════
       STATUS STRIP  (overlaps hero bottom)
    ══════════════════════════ */
    .plan-status-strip {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin: -38px 0 40px;
        position: relative;
        z-index: 2;
    }

    .plan-stat {
        background: var(--pp-surface);
        border: 1px solid var(--pp-border2);
        border-radius: var(--r-md);
        padding: 18px 20px 16px;
        backdrop-filter: blur(14px);
        transition: transform .2s, border-color .2s, box-shadow .2s;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .18);
    }

    [data-theme="light"] .plan-stat {
        box-shadow: 0 4px 16px rgba(0, 0, 0, .08);
    }

    .plan-stat:hover {
        transform: translateY(-3px);
        border-color: rgba(99, 102, 241, .3);
    }

    .plan-stat-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .7px;
        color: var(--pp-text3);
        margin-bottom: 6px;
        display: block;
    }

    .plan-stat-value {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--pp-text1);
        display: block;
        line-height: 1.3;
    }

    .plan-stat.s-indigo {
        border-top: 3px solid var(--indigo);
    }

    .plan-stat.s-emerald {
        border-top: 3px solid var(--emerald);
    }

    .plan-stat.s-amber {
        border-top: 3px solid var(--amber);
    }

    .plan-stat.s-rose {
        border-top: 3px solid var(--rose);
    }

    /* ══════════════════════════
       ALERT BANNER
    ══════════════════════════ */
    .plan-banner {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 24px;
        border-radius: var(--r-lg);
        margin-bottom: 52px;
        border: 1px solid var(--pp-border2);
        background: var(--pp-surface);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(0, 0, 0, .12);
    }

    [data-theme="light"] .plan-banner {
        box-shadow: 0 4px 16px rgba(0, 0, 0, .06);
    }

    .plan-banner::after {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        border-radius: var(--r-lg) 0 0 var(--r-lg);
    }

    .plan-banner.is-trial {
        border-left: 4px solid var(--indigo);
    }

    .plan-banner.is-active {
        border-left: 4px solid var(--emerald);
    }

    .plan-banner.is-expired {
        border-left: 4px solid var(--rose);
    }

    .plan-banner-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--r-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .is-trial .plan-banner-icon {
        background: var(--indigo-glow);
        color: var(--indigo-l);
    }

    .is-active .plan-banner-icon {
        background: var(--emerald-glow);
        color: var(--emerald-l);
    }

    .is-expired .plan-banner-icon {
        background: var(--rose-glow);
        color: #fb7185;
    }

    .plan-banner-body {
        flex: 1;
        min-width: 0;
    }

    .plan-banner-title {
        font-size: .95rem;
        font-weight: 700;
        color: var(--pp-text1);
        margin: 0 0 3px;
    }

    .plan-banner-msg {
        font-size: 13px;
        color: var(--pp-text2);
        margin: 0;
        line-height: 1.5;
    }

    .plan-banner-badge {
        flex-shrink: 0;
        padding: 10px 18px;
        background: var(--pp-surface2);
        border: 1px solid var(--pp-border2);
        border-radius: var(--r-sm);
        text-align: center;
        min-width: 110px;
    }

    [data-theme="light"] .plan-banner-badge {
        background: #f0f4ff;
        border-color: rgba(0, 0, 0, .08);
    }

    .plan-banner-badge-label {
        display: block;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
        color: var(--pp-text3);
        margin-bottom: 3px;
    }

    .plan-banner-badge-value {
        display: block;
        font-size: 1.4rem;
        font-weight: 900;
        color: var(--pp-text1);
    }

    /* ══════════════════════════
       SECTION HEAD
    ══════════════════════════ */
    .plan-section-head {
        text-align: center;
        margin-bottom: 36px;
    }

    .plan-section-head h2 {
        font-size: clamp(1.5rem, 2.8vw, 2.1rem);
        font-weight: 900;
        letter-spacing: -.03em;
        color: var(--pp-text1);
        margin: 0 0 10px;
    }

    .plan-section-head p {
        font-size: .95rem;
        color: var(--pp-text2);
        margin: 0;
        max-width: 500px;
        margin-inline: auto;
        line-height: 1.7;
    }

    /* ══════════════════════════
       PLAN CARDS — 2×2 GRID
    ══════════════════════════ */
    .plan-cards {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        /* Always 2 columns → 2×2 for 4 cards */
        gap: 20px;
        margin-bottom: 52px;
        align-items: start;
    }

    .plan-card {
        position: relative;
        background: var(--pp-surface);
        border: 1px solid var(--pp-border2);
        border-radius: var(--r-xl);
        padding: 32px 28px;
        display: flex;
        flex-direction: column;
        transition: transform .3s, box-shadow .3s, border-color .3s;
        overflow: hidden;
    }

    [data-theme="light"] .plan-card {
        box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
    }

    .plan-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        border-radius: var(--r-xl) var(--r-xl) 0 0;
        opacity: 0;
        transition: opacity .3s;
    }

    .plan-card:hover {
        transform: translateY(-6px);
    }

    .plan-card:hover::before {
        opacity: 1;
    }

    /* Card colour themes */
    .plan-card.c-monthly::before {
        background: linear-gradient(90deg, var(--indigo), var(--indigo-l));
    }

    .plan-card.c-monthly:hover {
        box-shadow: 0 20px 50px var(--indigo-glow);
        border-color: rgba(99, 102, 241, .35);
    }

    .plan-card.c-halfyearly {
        border-color: rgba(16, 185, 129, .35);
        box-shadow: 0 8px 32px var(--emerald-glow);
        background: linear-gradient(160deg, rgba(13, 31, 26, .6) 0%, var(--pp-surface) 60%);
    }

    .plan-card.c-halfyearly::before {
        background: linear-gradient(90deg, var(--emerald), var(--emerald-l));
        opacity: 1;
    }

    .plan-card.c-halfyearly:hover {
        transform: translateY(-8px);
        box-shadow: 0 24px 60px rgba(16, 185, 129, .28);
    }

    [data-theme="light"] .plan-card.c-halfyearly {
        background: linear-gradient(160deg, #edfcf4 0%, #fff 60%);
    }

    .plan-card.c-yearly::before {
        background: linear-gradient(90deg, var(--amber), var(--amber-l));
    }

    .plan-card.c-yearly:hover {
        box-shadow: 0 20px 50px var(--amber-glow);
        border-color: rgba(245, 158, 11, .35);
    }

    .plan-card.c-free::before {
        background: linear-gradient(90deg, var(--violet), var(--violet-l));
    }

    .plan-card.c-free:hover {
        box-shadow: 0 20px 50px var(--violet-glow);
        border-color: rgba(139, 92, 246, .35);
    }

    .plan-card.current-plan {
        border-color: rgba(16, 185, 129, .4) !important;
    }

    [data-theme="light"] .plan-card.current-plan {
        background: linear-gradient(160deg, #edfcf4 0%, #fff 70%);
    }

    /* Badge */
    .plan-card-badge {
        position: absolute;
        top: 18px;
        right: 18px;
        padding: 4px 11px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .4px;
    }

    .c-monthly .plan-card-badge {
        background: var(--indigo-glow);
        color: var(--indigo-l);
        border: 1px solid rgba(99, 102, 241, .25);
    }

    .c-halfyearly .plan-card-badge {
        background: var(--emerald-glow);
        color: var(--emerald-l);
        border: 1px solid rgba(16, 185, 129, .25);
    }

    .c-yearly .plan-card-badge {
        background: var(--amber-glow);
        color: var(--amber-l);
        border: 1px solid rgba(245, 158, 11, .25);
    }

    .c-free .plan-card-badge {
        background: var(--violet-glow);
        color: var(--violet-l);
        border: 1px solid rgba(139, 92, 246, .25);
    }

    /* Icon */
    .plan-card-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 18px;
        flex-shrink: 0;
    }

    .c-monthly .plan-card-icon {
        background: var(--indigo-glow);
        color: var(--indigo-l);
        border: 1px solid rgba(99, 102, 241, .18);
    }

    .c-halfyearly .plan-card-icon {
        background: var(--emerald-glow);
        color: var(--emerald-l);
        border: 1px solid rgba(16, 185, 129, .18);
    }

    .c-yearly .plan-card-icon {
        background: var(--amber-glow);
        color: var(--amber-l);
        border: 1px solid rgba(245, 158, 11, .18);
    }

    .c-free .plan-card-icon {
        background: var(--violet-glow);
        color: var(--violet-l);
        border: 1px solid rgba(139, 92, 246, .18);
    }

    /* Name / sub */
    .plan-card-name {
        font-size: 1.5rem;
        font-weight: 900;
        color: var(--pp-text1);
        letter-spacing: -.02em;
        margin: 0 0 4px;
    }

    .plan-card-sub {
        font-size: 12px;
        color: var(--pp-text3);
        font-weight: 500;
        margin-bottom: 20px;
    }

    /* Divider */
    .plan-divider {
        height: 1px;
        background: var(--pp-border);
        margin: 0 0 20px;
    }

    /* Price */
    .plan-card-price-wrap {
        margin-bottom: 24px;
    }

    .plan-card-price {
        font-size: 2.4rem;
        font-weight: 900;
        letter-spacing: -.04em;
        line-height: 1;
        margin-bottom: 5px;
    }

    .c-monthly .plan-card-price {
        color: var(--indigo-l);
    }

    .c-halfyearly .plan-card-price {
        color: var(--emerald-l);
    }

    .c-yearly .plan-card-price {
        color: var(--amber-l);
    }

    .c-free .plan-card-price {
        color: var(--violet-l);
    }

    .plan-card-price-note {
        font-size: 12px;
        color: var(--pp-text3);
        font-weight: 500;
    }

    /* Features */
    .plan-features {
        list-style: none;
        padding: 0;
        margin: 0 0 24px;
        flex: 1;
    }

    .plan-features li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        font-size: 13px;
        color: var(--pp-text2);
        padding: 7px 0;
        line-height: 1.5;
        border-bottom: 1px solid var(--pp-border);
    }

    .plan-features li:last-child {
        border-bottom: none;
    }

    .feat-dot {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .c-monthly .feat-dot {
        background: var(--indigo-glow);
        color: var(--indigo-l);
    }

    .c-halfyearly .feat-dot {
        background: var(--emerald-glow);
        color: var(--emerald-l);
    }

    .c-yearly .feat-dot {
        background: var(--amber-glow);
        color: var(--amber-l);
    }

    .c-free .feat-dot {
        background: var(--violet-glow);
        color: var(--violet-l);
    }

    /* Buttons */
    .plan-btn {
        display: block;
        width: 100%;
        padding: 14px 22px;
        border-radius: var(--r-md);
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all .2s ease;
        letter-spacing: .2px;
    }

    .plan-btn.btn-indigo {
        background: linear-gradient(135deg, #4f52d3, var(--indigo));
        color: #fff;
        box-shadow: 0 6px 18px var(--indigo-glow);
    }

    .plan-btn.btn-emerald {
        background: linear-gradient(135deg, #059669, var(--emerald));
        color: #fff;
        box-shadow: 0 6px 18px var(--emerald-glow);
    }

    .plan-btn.btn-amber {
        background: linear-gradient(135deg, #d97706, var(--amber));
        color: #fff;
        box-shadow: 0 6px 18px var(--amber-glow);
    }

    .plan-btn.btn-violet {
        background: linear-gradient(135deg, #7c3aed, var(--violet));
        color: #fff;
        box-shadow: 0 6px 18px var(--violet-glow);
        display: inline-block;
    }

    .plan-btn.btn-indigo:hover {
        box-shadow: 0 10px 28px rgba(99, 102, 241, .45);
        transform: translateY(-2px);
    }

    .plan-btn.btn-emerald:hover {
        box-shadow: 0 10px 28px rgba(16, 185, 129, .45);
        transform: translateY(-2px);
    }

    .plan-btn.btn-amber:hover {
        box-shadow: 0 10px 28px rgba(245, 158, 11, .45);
        transform: translateY(-2px);
    }

    .plan-btn.btn-violet:hover {
        box-shadow: 0 10px 28px rgba(139, 92, 246, .45);
        transform: translateY(-2px);
        color: #fff;
        text-decoration: none;
    }

    .plan-btn.btn-current {
        background: rgba(16, 185, 129, .08);
        color: var(--emerald-l);
        border: 1.5px solid rgba(16, 185, 129, .28);
        cursor: not-allowed;
    }

    .plan-btn.btn-current:hover {
        transform: none;
    }

    .plan-btn.btn-locked {
        background: rgba(255, 255, 255, .04);
        color: var(--pp-text3);
        border: 1px solid var(--pp-border);
        cursor: not-allowed;
    }

    [data-theme="light"] .plan-btn.btn-locked {
        background: rgba(0, 0, 0, .04);
    }

    .plan-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
        transform: none !important;
    }

    .plan-card-footnote {
        margin-top: 10px;
        font-size: 11px;
        color: var(--pp-text3);
        text-align: center;
        line-height: 1.5;
    }

    /* ══════════════════════════
       FOOTER BLOCK
    ══════════════════════════ */
    .plan-footer-block {
        background: var(--pp-surface);
        border: 1px solid var(--pp-border2);
        border-radius: var(--r-xl);
        padding: 44px 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .plan-footer-block::before {
        content: '';
        position: absolute;
        top: -50%;
        left: 50%;
        transform: translateX(-50%);
        width: 380px;
        height: 380px;
        background: radial-gradient(circle, rgba(99, 102, 241, .07) 0%, transparent 70%);
        pointer-events: none;
    }

    .plan-footer-block h3 {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--pp-text1);
        margin: 0 0 10px;
        position: relative;
    }

    .plan-footer-block p {
        font-size: .92rem;
        color: var(--pp-text2);
        margin: 0 0 28px;
        max-width: 500px;
        margin-inline: auto;
        margin-bottom: 28px;
        line-height: 1.7;
        position: relative;
    }

    .plan-footer-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 26px;
        background: rgba(255, 255, 255, .05);
        border: 1px solid var(--pp-border2);
        border-radius: var(--r-md);
        color: var(--pp-text1);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all .2s;
        position: relative;
    }

    [data-theme="light"] .plan-footer-link {
        background: rgba(99, 102, 241, .07);
        border-color: rgba(99, 102, 241, .2);
        color: var(--indigo);
    }

    .plan-footer-link:hover {
        background: var(--indigo);
        border-color: var(--indigo);
        color: #fff;
        box-shadow: 0 6px 20px var(--indigo-glow);
        transform: translateY(-2px);
    }

    /* ══════════════════════════
       QR MODAL
    ══════════════════════════ */
    .qr-modal {
        position: fixed;
        inset: 0;
        background: rgba(6, 11, 24, .75);
        backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 9999;
    }

    .qr-modal.is-open {
        display: flex;
    }

    .qr-modal-dialog {
        width: min(420px, 100%);
        background: var(--pp-surface);
        border: 1px solid var(--pp-border2);
        border-radius: var(--r-xl);
        padding: 32px 28px;
        text-align: center;
        position: relative;
        box-shadow: 0 32px 80px rgba(0, 0, 0, .5);
        animation: modalPop .28s ease;
    }

    @keyframes modalPop {
        from {
            opacity: 0;
            transform: scale(.93);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .qr-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 34px;
        height: 34px;
        border: none;
        border-radius: 50%;
        background: rgba(255, 255, 255, .06);
        color: var(--pp-text2);
        font-size: 20px;
        cursor: pointer;
        transition: background .2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qr-modal-close:hover {
        background: rgba(244, 63, 94, .2);
        color: #fb7185;
    }

    .qr-modal-title {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--pp-text1);
        margin: 0 0 8px;
    }

    .qr-modal-copy {
        font-size: 13px;
        color: var(--pp-text2);
        margin: 0 0 20px;
        line-height: 1.6;
    }

    .qr-modal-img-wrap {
        width: 230px;
        height: 230px;
        margin: 0 auto 20px;
        border-radius: var(--r-lg);
        border: 1px solid var(--pp-border2);
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .qr-modal-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .qr-modal-amount {
        font-size: 1.7rem;
        font-weight: 900;
        color: var(--pp-text1);
        margin-bottom: 6px;
    }

    .qr-modal-status {
        font-size: 13px;
        color: var(--pp-text3);
    }

    /* ══════════════════════════
       RESPONSIVE
    ══════════════════════════ */
    @media (max-width: 900px) {
        .plan-status-strip {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .plan-page-wrap {
            padding: 14px 12px 52px;
        }

        .plan-hero {
            padding: 26px 20px 56px;
            border-radius: var(--r-lg);
        }

        .plan-hero h1 {
            font-size: 1.6rem;
        }

        .plan-status-strip {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: -26px 0 30px;
        }

        .plan-stat {
            padding: 14px 14px 12px;
        }

        .plan-stat-value {
            font-size: .95rem;
        }

        .plan-banner {
            padding: 16px 16px;
            gap: 12px;
            margin-bottom: 36px;
        }

        .plan-banner-icon {
            width: 40px;
            height: 40px;
            font-size: 18px;
        }

        .plan-banner-title {
            font-size: .88rem;
        }

        .plan-banner-msg {
            font-size: 12px;
        }

        /* ★ 2 columns on tablet */
        .plan-cards {
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .plan-card {
            padding: 22px 18px;
            border-radius: var(--r-lg);
        }

        .plan-card-name {
            font-size: 1.25rem;
        }

        .plan-card-price {
            font-size: 2rem;
        }

        .plan-card-icon {
            width: 44px;
            height: 44px;
            font-size: 20px;
            margin-bottom: 14px;
        }

        .plan-card-badge {
            top: 14px;
            right: 14px;
            font-size: 10px;
            padding: 3px 9px;
        }

        .plan-footer-block {
            padding: 28px 18px;
            border-radius: var(--r-lg);
        }
    }

    @media (max-width: 540px) {

        /* ★ Single column only on small phones */
        .plan-cards {
            grid-template-columns: 1fr;
        }

        .plan-status-strip {
            grid-template-columns: 1fr 1fr;
        }

        .plan-banner-badge {
            display: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .plan-orbs span {
            animation: none;
        }

        .plan-card,
        .plan-stat,
        .plan-btn {
            transition: none;
        }
    }
</style>

<!-- Ambient background orbs -->
<div class="plan-orbs" aria-hidden="true">
    <span></span><span></span><span></span>
</div>

<div class="plan-page-wrap">
    <div class="plan-shell plan-z">

        <!-- Flash Messages -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="plan-flash success">
                <i class='bx bx-check-circle' style="font-size:18px;flex-shrink:0"></i>
                <?= html_escape($this->session->flashdata('success')); ?>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="plan-flash error">
                <i class='bx bx-error-circle' style="font-size:18px;flex-shrink:0"></i>
                <?= html_escape($this->session->flashdata('error')); ?>
            </div>
        <?php endif; ?>
        <?php if ($purchaseLockedMessage !== ''): ?>
            <div class="plan-flash error">
                <i class='bx bx-lock' style="font-size:18px;flex-shrink:0"></i>
                <?= html_escape($purchaseLockedMessage); ?>
            </div>
        <?php endif; ?>

        <!-- Hero -->
        <section class="plan-hero">
            <div class="plan-hero-inner">
                <div class="plan-eyebrow">
                    <i class='bx bx-crown'></i>
                    Subscription Plans
                </div>
                <h1>Choose the plan that <em>powers your growth</em></h1>
                <p>Start with a 30-day free trial — no credit card required. Upgrade anytime to unlock uninterrupted access to your full admin dashboard.</p>
            </div>
        </section>

        <!-- Status Strip -->
        <div class="plan-status-strip">
            <div class="plan-stat s-indigo">
                <span class="plan-stat-label">Status</span>
                <strong class="plan-stat-value"><?= html_escape($planSummary['status_label'] ?? '—'); ?></strong>
            </div>
            <div class="plan-stat s-emerald">
                <span class="plan-stat-label">Current Plan</span>
                <strong class="plan-stat-value"><?= html_escape($planSummary['plan_name'] ?? 'No Plan'); ?></strong>
            </div>
            <div class="plan-stat s-amber">
                <span class="plan-stat-label"><?= html_escape($paymentLabel); ?></span>
                <strong class="plan-stat-value"><?= html_escape($paymentValue); ?></strong>
            </div>
            <div class="plan-stat s-rose">
                <span class="plan-stat-label"><?= !empty($planSummary['is_trial']) ? 'Trial Ends' : 'Plan Ends'; ?></span>
                <strong class="plan-stat-value"><?= html_escape($planSummary['end_date'] ?? '—'); ?></strong>
            </div>
        </div>

        <!-- Alert Banner -->
        <?php
        $alertClass = !empty($planSummary['is_expired'])
            ? 'is-expired'
            : (!empty($planSummary['is_trial']) ? 'is-trial' : 'is-active');
        $alertTitle = !empty($planSummary['is_expired'])
            ? 'Plan Expired'
            : (!empty($planSummary['is_last_day'])
                ? 'Last Day of Free Trial'
                : (!empty($planSummary['is_trial']) ? 'Free Trial Active' : 'Plan Active'));
        $alertIcon = !empty($planSummary['is_expired'])
            ? 'bx-error-circle'
            : (!empty($planSummary['is_trial']) ? 'bx-time-five' : 'bx-badge-check');
        ?>
        <div class="plan-banner <?= $alertClass; ?>">
            <div class="plan-banner-icon">
                <i class='bx <?= $alertIcon; ?>'></i>
            </div>
            <div class="plan-banner-body">
                <h4 class="plan-banner-title"><?= html_escape($alertTitle); ?></h4>
                <p class="plan-banner-msg"><?= html_escape($planSummary['message'] ?? ''); ?></p>
            </div>
            <div class="plan-banner-badge">
                <span class="plan-banner-badge-label">
                    <?= !empty($planSummary['is_trial']) ? 'Days Left' : 'Plan Value'; ?>
                </span>
                <strong class="plan-banner-badge-value">
                    <?php if (!empty($planSummary['is_trial'])): ?>
                        <?= (int)($planSummary['days_left'] ?? 0); ?>d
                    <?php else: ?>
                        ₹<?= number_format((float)($planSummary['amount'] ?? 0), 0); ?>
                    <?php endif; ?>
                </strong>
            </div>
        </div>

        <!-- Section Heading -->
        <div class="plan-section-head">
            <h2>Pick Your Plan</h2>
            <p>All plans unlock full access to every premium feature. Choose the duration that suits your business.</p>
        </div>

        <!-- Plan Cards — 2×2 Grid -->
        <div class="plan-cards">
            <?php
            foreach ($plans as $plan):
                if (empty($plan['is_active']) && $currentPlanCode !== $plan['code']) continue;

                /* Card colour class */
                $cardClass = match (true) {
                    $plan['accent'] === 'half-yearly' => 'c-halfyearly',
                    $plan['accent'] === 'yearly'      => 'c-yearly',
                    in_array($plan['accent'], ['free', 'trial']) => 'c-free',
                    default => 'c-monthly',
                };

                $isCurrent = !$isCurrentPlanExpired && $currentPlanCode === $plan['code'];

                $btnClass = match ($cardClass) {
                    'c-halfyearly' => 'btn-emerald',
                    'c-yearly'     => 'btn-amber',
                    'c-free'       => 'btn-violet',
                    default        => 'btn-indigo',
                };

                /* Badge */
                $badgeLabel = '';
                if ($plan['code'] === 'trial') {
                    $badgeLabel = '🎁 100% Free';
                } elseif ($plan['code'] === 'half_yearly') {
                    $badgeLabel = '⭐ Most Popular';
                } elseif ($plan['code'] === 'yearly') {
                    $monthlyPrice = isset($plans['monthly']['price']) ? (float)$plans['monthly']['price'] : 0;
                    $yearlyPrice  = (float)($plan['price'] ?? 0);
                    $rawSaving    = max(0, ($monthlyPrice * 12) - $yearlyPrice);
                    $displaySaving = $rawSaving > 0 ? round($rawSaving / 100) * 100 : 0;
                    $badgeLabel   = $displaySaving > 0 ? '🔥 Save ₹' . number_format($displaySaving, 0) : '🔥 Best Value';
                }

                $buttonLabel = $isCurrent
                    ? '✓ Current Plan'
                    : (($currentPlanCode === $plan['code'] && $isCurrentPlanExpired) ? 'Renew Plan' : 'Get Started');

                $isTrialAlreadyUsed = $plan['code'] === 'trial' && !empty($planSummary['trial_used']) && !$isCurrent;
            ?>
                <article class="plan-card <?= $cardClass; ?> <?= $isCurrent ? 'current-plan' : ''; ?>">

                    <?php if ($badgeLabel !== ''): ?>
                        <span class="plan-card-badge"><?= html_escape($badgeLabel); ?></span>
                    <?php endif; ?>

                    <div class="plan-card-icon">
                        <i class='bx bx-crown'></i>
                    </div>

                    <h3 class="plan-card-name"><?= html_escape(str_replace(' Plan', '', $plan['name'])); ?></h3>
                    <p class="plan-card-sub"><?= html_escape($plan['duration_label']); ?> Subscription • <?= (int)$plan['duration_days']; ?> days</p>

                    <div class="plan-divider"></div>

                    <div class="plan-card-price-wrap">
                        <div class="plan-card-price"><?= html_escape($plan['price_label']); ?></div>
                        <p class="plan-card-price-note">Billed once · valid <?= (int)$plan['duration_days']; ?> days</p>
                    </div>

                    <ul class="plan-features">
                        <?php foreach ($plan['features'] as $feature): ?>
                            <li>
                                <span class="feat-dot">✓</span>
                                <?= html_escape($feature); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if ($isCurrent): ?>
                        <button class="plan-btn btn-current" disabled>✓ Active Plan</button>
                    <?php elseif ($isTrialAlreadyUsed): ?>
                        <button class="plan-btn btn-locked" disabled>Trial Already Used</button>
                    <?php elseif (!$canPurchasePlan && $purchaseLockedMessage !== ''): ?>
                        <button class="plan-btn btn-locked" disabled>Available After Expiry</button>
                    <?php elseif ((float)$plan['price'] <= 0): ?>
                        <a href="<?= site_url('admin/plan/activate/' . html_escape($plan['code'])); ?>" class="plan-btn <?= $btnClass; ?>">
                            <?= html_escape($buttonLabel); ?>
                        </a>
                    <?php else: ?>
                        <button type="button"
                            class="plan-btn <?= $btnClass; ?> js-razorpay-plan-btn"
                            data-plan-code="<?= html_escape($plan['code']); ?>"
                            data-plan-name="<?= html_escape($plan['name']); ?>"
                            <?= !$razorpayEnabled ? 'disabled' : ''; ?>>
                            <?= html_escape($razorpayEnabled ? $buttonLabel : 'Configure Razorpay First'); ?>
                        </button>
                    <?php endif; ?>

                    <p class="plan-card-footnote">
                        Activates immediately &nbsp;·&nbsp; Valid <?= (int)$plan['duration_days']; ?> days
                    </p>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Footer CTA -->
        <div class="plan-footer-block">
            <h3>🎉 Try Free for 30 Days</h3>
            <p>
                <?php if (!empty($planSummary['trial_used'])): ?>
                    Your free trial has been used. Choose any plan above to continue enjoying premium features.
                <?php else: ?>
                    Experience every premium feature risk-free for a full month. No credit card, no commitment — upgrade anytime.
                <?php endif; ?>
            </p>
            <a href="<?= site_url('admin/dashboard'); ?>" class="plan-footer-link">
                <i class='bx bx-arrow-back'></i>
                Back to Dashboard
            </a>
        </div>

    </div><!-- /.plan-shell -->
</div><!-- /.plan-page-wrap -->

<!-- QR Modal -->
<div class="qr-modal" id="qrPaymentModal" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="qr-modal-dialog">
        <button class="qr-modal-close" id="qrModalCloseBtn" aria-label="Close">×</button>
        <h3 class="qr-modal-title" id="qrModalTitle">Scan to Pay</h3>
        <p class="qr-modal-copy">Point your UPI app camera at the QR code below to complete payment.</p>
        <div class="qr-modal-img-wrap">
            <img class="qr-modal-img" id="qrModalImage" src="" alt="QR Code">
        </div>
        <div class="qr-modal-amount" id="qrModalAmount"></div>
        <div class="qr-modal-status" id="qrModalStatus">Waiting for payment…</div>
    </div>
</div>

<!-- Razorpay verify form -->
<form id="razorpayVerifyForm" method="post" action="<?= site_url('admin/plan/verify_payment'); ?>" style="display:none;">
    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
</form>

<?php if ($razorpayEnabled): ?>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var buttons = document.querySelectorAll('.js-razorpay-plan-btn');
            var verifyForm = document.getElementById('razorpayVerifyForm');
            var paymentIdInput = document.getElementById('razorpay_payment_id');
            var orderIdInput = document.getElementById('razorpay_order_id');
            var signatureInput = document.getElementById('razorpay_signature');
            var createOrderUrl = <?= json_encode(base_url('index.php/admin/plan/create_order')); ?>;
            var createQrUrl = <?= json_encode(base_url('index.php/admin/plan/create_qr')); ?>;
            var checkQrStatusUrl = <?= json_encode(base_url('index.php/admin/plan/check_qr_status')); ?>;
            var paymentFailedUrl = <?= json_encode(base_url('index.php/admin/plan/payment_failed')); ?>;
            var razorpayKey = <?= json_encode((string)($razorpay_key_id ?? '')); ?>;
            var companyName = <?= json_encode((string)($razorpay_company_name ?? 'Filter Book')); ?>;
            var logoUrl = <?= json_encode((string)($razorpay_logo_url ?? '')); ?>;
            var themeColor = <?= json_encode((string)($razorpay_theme_color ?? '#6366f1')); ?>;
            var qrModal = document.getElementById('qrPaymentModal');
            var qrModalImage = document.getElementById('qrModalImage');
            var qrModalStatus = document.getElementById('qrModalStatus');
            var qrModalTitle = document.getElementById('qrModalTitle');
            var qrModalAmount = document.getElementById('qrModalAmount');
            var qrModalCloseBtn = document.getElementById('qrModalCloseBtn');
            var qrPollTimer = null;

            function clearQrPolling() {
                if (qrPollTimer) {
                    clearInterval(qrPollTimer);
                    qrPollTimer = null;
                }
            }

            function closeQrModal() {
                clearQrPolling();
                qrModal.classList.remove('is-open');
                qrModal.setAttribute('aria-hidden', 'true');
                qrModalImage.setAttribute('src', '');
            }

            function openQrModal(qrData, planName) {
                qrModalTitle.textContent = planName ? planName + ' — QR Payment' : 'Scan QR Code';
                qrModalAmount.textContent = qrData.amount_label || '';
                qrModalStatus.textContent = 'Waiting for payment confirmation…';
                qrModalImage.setAttribute('src', qrData.image_url || '');
                qrModal.classList.add('is-open');
                qrModal.setAttribute('aria-hidden', 'false');
            }

            function pollQrStatus(qrId) {
                clearQrPolling();
                qrPollTimer = setInterval(function() {
                    var fd = new FormData();
                    fd.append('qr_id', qrId);
                    fetch(checkQrStatusUrl, {
                            method: 'POST',
                            body: fd,
                            credentials: 'same-origin'
                        })
                        .then(parseJsonResponse)
                        .then(function(result) {
                            if (!result || !result.status) return;
                            if (result.paid) {
                                qrModalStatus.textContent = 'Payment received — activating your plan…';
                                clearQrPolling();
                                setTimeout(function() {
                                    window.location.href = result.redirect_url || <?= json_encode(site_url('admin/plan')); ?>;
                                }, 1200);
                                return;
                            }
                            if (result.qr_status === 'closed') {
                                qrModalStatus.textContent = 'QR expired. Please generate a new code.';
                                clearQrPolling();
                            }
                        }).catch(function() {
                            qrModalStatus.textContent = 'Checking payment status…';
                        });
                }, 5000);
            }

            function setButtonState(btn, loading) {
                if (!btn) return;
                if (!btn.dataset.defaultLabel) btn.dataset.defaultLabel = btn.textContent;
                btn.disabled = loading;
                btn.textContent = loading ? 'Please wait…' : btn.dataset.defaultLabel;
            }

            function postFailure(orderId, reason) {
                var fd = new FormData();
                fd.append('razorpay_order_id', orderId || '');
                fd.append('reason', reason || 'Payment cancelled');
                fetch(paymentFailedUrl, {
                    method: 'POST',
                    body: fd,
                    credentials: 'same-origin'
                });
            }

            function parseJsonResponse(response) {
                return response.text().then(function(text) {
                    try {
                        return text ? JSON.parse(text) : {};
                    } catch (e) {
                        throw new Error(text || ('Request failed: ' + response.status));
                    }
                });
            }

            buttons.forEach(function(button) {
                button.addEventListener('click', function() {
                    var planCode = button.getAttribute('data-plan-code') || '';
                    if (!planCode) {
                        alert('Plan code missing.');
                        return;
                    }
                    setButtonState(button, true);
                    var fd = new FormData();
                    fd.append('plan_code', planCode);
                    fetch(createOrderUrl, {
                            method: 'POST',
                            body: fd,
                            credentials: 'same-origin'
                        })
                        .then(parseJsonResponse)
                        .then(function(result) {
                            if (!result || !result.status || !result.order) {
                                throw new Error(result && result.message ? result.message : 'Unable to create payment order.');
                            }
                            var order = result.order;
                            var prefill = result.prefill || {};
                            var rzp = new Razorpay({
                                key: razorpayKey,
                                amount: order.amount,
                                currency: order.currency || 'INR',
                                name: companyName,
                                description: result.plan && result.plan.name ? result.plan.name : 'Subscription Plan',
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
                                handler: function(response) {
                                    paymentIdInput.value = response.razorpay_payment_id || '';
                                    orderIdInput.value = response.razorpay_order_id || '';
                                    signatureInput.value = response.razorpay_signature || '';
                                    verifyForm.submit();
                                },
                                modal: {
                                    ondismiss: function() {
                                        postFailure(order.id, 'Popup closed');
                                        setButtonState(button, false);
                                    }
                                }
                            });
                            rzp.on('payment.failed', function(r) {
                                var err = r && r.error ? r.error.description : 'Payment failed';
                                postFailure(order.id, err);
                                alert(err);
                                setButtonState(button, false);
                            });
                            rzp.open();
                        })
                        .catch(function(error) {
                            alert(error && error.message ? error.message : 'Unable to start payment.');
                            setButtonState(button, false);
                        });
                });
            });

            qrModalCloseBtn.addEventListener('click', closeQrModal);
            qrModal.addEventListener('click', function(e) {
                if (e.target === qrModal) closeQrModal();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && qrModal.classList.contains('is-open')) closeQrModal();
            });
        });
    </script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($this->session->flashdata('plan_expired')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: '⚠️ Plan Expired',
                background: '#0d1426',
                color: '#f1f5f9',
                html: `<p style="color:#94a3b8;margin-bottom:12px;"><?= addslashes($this->session->flashdata('plan_expired_message')); ?></p>
                       <p style="color:#64748b;font-size:13px;">Purchase a plan below to restore full access.</p>`,
                confirmButtonText: '🛒 Choose a Plan',
                confirmButtonColor: '#6366f1',
                allowOutsideClick: false,
            });
        });
    </script>
<?php endif; ?>