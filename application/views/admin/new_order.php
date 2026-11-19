<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
    /* ══════════════════════════════════════════════════════════
       Create New Order · Filter Book Modern 2-Column Design
       ══════════════════════════════════════════════════════════ */
    .no-view-wrap {
        padding: 4px 0 36px 0;
        font-family: var(--font, 'Poppins', sans-serif);
        color: var(--ink);
    }

    /* ── Page Header ── */
    .no-head {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
    }
    .no-head-avatar {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--brand, #0a9bf5) 0%, var(--link, #1a7fe0) 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 6px 16px rgba(10, 155, 245, 0.28);
    }
    .no-head h1 {
        font-size: clamp(22px, 3.5vw, 26px);
        font-weight: 700;
        letter-spacing: -0.5px;
        color: var(--ink);
        margin: 0 0 4px 0;
    }
    .no-head p {
        color: var(--mut);
        font-size: 13.5px;
        margin: 0;
    }

    /* ── Cards ── */
    .ord-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--sh);
        overflow: visible;
        margin-bottom: 20px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .ord-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        gap: 14px;
        background: var(--card);
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
    }
    .ord-card-header .icon-box {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--tint);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .ord-card-header .header-info h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
    }
    .ord-card-header .header-info p {
        margin: 2px 0 0 0;
        font-size: 12.5px;
        color: var(--mut);
    }
    .ord-card-body {
        padding: 24px;
    }

    /* ══════ Customer Card / Banner Redesign ══════ */
    .ord-cust-box {
        border-radius: 16px;
        padding: 14px 18px;
        margin: 0 0 20px 0;
        transition: all 0.2s ease;
        animation: fadeInBox 0.25s ease-out;
    }
    @keyframes fadeInBox {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: translateY(0); }
    }
    /* Existing Customer (Green) */
    .ord-cust-box.is-existing {
        background: #f0fdf4;
        border: 1.5px solid #86efac;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.08);
    }
    [data-theme="dark"] .ord-cust-box.is-existing {
        background: rgba(16, 185, 129, 0.12);
        border-color: rgba(52, 211, 153, 0.35);
        box-shadow: none;
    }
    /* New Customer (Blue) */
    .ord-cust-box.is-new {
        background: #f0f9ff;
        border: 1.5px solid #bae6fd;
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.08);
    }
    [data-theme="dark"] .ord-cust-box.is-new {
        background: rgba(10, 155, 245, 0.12);
        border-color: rgba(56, 189, 248, 0.35);
        box-shadow: none;
    }

    .ord-cust-box-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    .ord-cust-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #059669;
        background: #dcfce7;
        padding: 3px 10px;
        border-radius: 999px;
    }
    [data-theme="dark"] .ord-cust-tag {
        background: rgba(16, 185, 129, 0.25);
        color: #34d399;
    }
    .ord-cust-tag.is-new-tag {
        color: #0284c7;
        background: #e0f2fe;
    }
    [data-theme="dark"] .ord-cust-tag.is-new-tag {
        background: rgba(2, 132, 199, 0.25);
        color: #38bdf8;
    }
    .ord-cust-btn-reset {
        border: none;
        background: transparent;
        color: var(--mut);
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        padding: 3px 8px;
        border-radius: 6px;
        transition: all 0.15s ease;
    }
    .ord-cust-btn-reset:hover {
        background: rgba(0, 0, 0, 0.06);
        color: var(--ink);
    }
    [data-theme="dark"] .ord-cust-btn-reset:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
    }

    .ord-cust-box-details {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .ord-cust-box-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 3px 8px rgba(16, 185, 129, 0.3);
    }
    .ord-cust-box-avatar.is-new-avatar {
        background: linear-gradient(135deg, #0a9bf5 0%, #0284c7 100%);
        box-shadow: 0 3px 8px rgba(10, 155, 245, 0.3);
    }
    .ord-cust-box-text {
        flex: 1;
        min-width: 0;
    }
    .ord-cust-box-name {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.3;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ord-cust-box-meta {
        font-size: 12px;
        color: var(--mut);
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }
    .ord-cust-box-meta .sep {
        color: var(--line);
        font-size: 10px;
    }

    /* ── Form Fields ── */
    .ord-field {
        margin-bottom: 18px;
    }
    .ord-field:last-child {
        margin-bottom: 0;
    }
    .ord-field label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
    }
    .ord-field label .label-icon {
        color: var(--mut);
        font-size: 15px;
    }
    .ord-field label .required-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--red, #ef4444);
        display: inline-block;
    }
    .ord-field .input-wrap {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }
    .ord-field .field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--mut);
        font-size: 16px;
        pointer-events: none;
        z-index: 5;
    }
    .ord-field .form-control,
    .ord-field .form-select {
        width: 100%;
        height: 46px;
        padding: 10px 14px 10px 44px !important;
        background: var(--card);
        border: 1.5px solid var(--line);
        border-radius: 12px;
        font-size: 13.5px;
        font-family: inherit;
        color: var(--ink);
        transition: all 0.2s ease;
        outline: none;
        box-shadow: none;
    }
    .ord-field .form-control:focus,
    .ord-field .form-select:focus {
        border-color: var(--brand);
        background: var(--card);
        box-shadow: 0 0 0 3.5px rgba(10, 155, 245, 0.15);
    }
    .ord-field .form-control::placeholder {
        color: var(--mut);
        opacity: 0.65;
    }
    .ord-field.is-invalid .form-control,
    .ord-field.is-invalid .form-select {
        border-color: #ef4444 !important;
        background: rgba(239, 68, 68, 0.02);
    }
    .ord-field .invalid-feedback {
        display: none;
        margin-top: 6px;
        font-size: 12px;
        color: #ef4444;
        font-weight: 500;
    }
    .ord-field.is-invalid .invalid-feedback {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .ord-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 22px 0 16px 0;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--mut);
    }
    .ord-divider::before,
    .ord-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--line);
    }

    /* ── Payment Toggle Pills ── */
    .ord-pill-toggle {
        background: var(--soft, #f1f5f9);
        border-radius: 12px;
        display: flex;
        padding: 4px;
        margin-bottom: 14px;
        position: relative;
    }
    .ord-pill-toggle input[type="radio"] {
        display: none;
    }
    .ord-pill-toggle label {
        flex: 1;
        text-align: center;
        padding: 10px 14px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s ease;
        color: var(--mut);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin: 0;
    }
    .ord-pill-toggle input[type="radio"]:checked + label {
        background: var(--card);
        color: var(--brand);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }
    [data-theme="dark"] .ord-pill-toggle input[type="radio"]:checked + label {
        background: var(--card);
        color: #38bdf8;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }
    .ord-status-bar {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        background: var(--soft);
        border-radius: 10px;
        font-size: 12px;
        color: var(--mut);
        margin-bottom: 18px;
        font-weight: 500;
    }
    .ord-status-bar .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
    }
    .ord-status-bar.is-emi .pulse-dot {
        background: #f59e0b;
    }

    /* ── Installment / EMI Panel Modern Redesign ── */
    .ord-emi-panel {
        display: none;
        background: #f8fafc;
        border: 1.5px solid var(--line, #e2e8f0);
        border-radius: 18px;
        padding: 22px;
        margin: 20px 0 24px 0;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
    }
    [data-theme="dark"] .ord-emi-panel {
        background: rgba(255, 255, 255, 0.025);
        border-color: rgba(255, 255, 255, 0.1);
        box-shadow: none;
    }
    .ord-emi-panel .emi-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--line, #e2e8f0);
        flex-wrap: wrap;
    }
    .ord-emi-panel .emi-top-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .ord-emi-panel .emi-top .emi-badge {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: linear-gradient(135deg, rgba(10, 155, 245, 0.12) 0%, rgba(2, 132, 199, 0.12) 100%);
        color: var(--brand, #0a9bf5);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(10, 155, 245, 0.15);
    }
    .ord-emi-panel .emi-top h6 {
        font-size: 15px;
        font-weight: 700;
        color: var(--ink);
        margin: 0;
    }
    .ord-emi-panel .emi-top p {
        font-size: 12px;
        color: var(--mut);
        margin: 1px 0 0 0;
    }
    .emi-balance-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        padding: 6px 14px;
        background: var(--card, #ffffff);
        border: 1px solid var(--line, #e2e8f0);
        border-radius: 10px;
        color: var(--mut);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
    }
    [data-theme="dark"] .emi-balance-pill {
        background: #1e293b;
        border-color: rgba(255, 255, 255, 0.1);
    }
    .emi-balance-pill strong {
        color: var(--brand, #0a9bf5);
        font-weight: 700;
    }
    .ord-field-hint {
        font-size: 11px;
        color: var(--mut);
        margin-top: 5px;
        display: block;
    }
    .input-calc-highlight {
        background: rgba(10, 155, 245, 0.05) !important;
        border-color: rgba(10, 155, 245, 0.3) !important;
        color: var(--brand, #0a9bf5) !important;
        font-weight: 700 !important;
        cursor: not-allowed;
    }

    /* ══════ Live Service Schedule Timeline ══════ */
    .ord-sched-timeline-wrap {
        background: #f8fafc;
        border: 1px dashed rgba(10, 155, 245, 0.45);
        border-radius: 14px;
        padding: 12px 16px;
        margin-top: 12px;
        margin-bottom: 6px;
        animation: fadeInBox 0.25s ease-out;
    }
    [data-theme="dark"] .ord-sched-timeline-wrap {
        background: rgba(255, 255, 255, 0.03);
        border-color: rgba(10, 155, 245, 0.35);
    }
    .ord-sched-timeline-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    .ord-sched-timeline-header .timeline-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 700;
        color: var(--ink);
    }
    .ord-sched-timeline-header .timeline-title i {
        color: var(--brand, #0a9bf5);
        font-size: 14px;
    }
    .ord-sched-timeline-chips {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .ord-sched-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        background: var(--card, #ffffff);
        border: 1px solid var(--line, #e2e8f0);
        border-radius: 8px;
        font-size: 11.5px;
        color: var(--ink);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    [data-theme="dark"] .ord-sched-chip {
        background: #1e293b;
        border-color: rgba(255, 255, 255, 0.1);
    }
    .ord-sched-chip.is-first {
        border-color: rgba(10, 155, 245, 0.4);
        background: rgba(10, 155, 245, 0.06);
    }
    .ord-sched-chip .chip-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--brand, #0a9bf5);
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
    }
    .ord-sched-chip .chip-date {
        font-weight: 600;
        color: var(--ink);
    }
    .ord-sched-arrow {
        color: var(--mut);
        font-size: 11px;
    }

    /* ══════ Total Amount Display Card (Above Create Order) ══════ */
    .ord-total-card {
        background: linear-gradient(135deg, #0a9bf5 0%, #0284c7 100%);
        border-radius: 18px;
        padding: 20px 24px;
        color: #ffffff;
        margin-top: 24px;
        margin-bottom: 14px;
        box-shadow: 0 10px 25px -4px rgba(10, 155, 245, 0.35);
        position: relative;
        overflow: hidden;
    }
    .ord-total-card::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        pointer-events: none;
    }
    .ord-total-main {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        position: relative;
        z-index: 2;
    }
    .ord-total-label-wrap {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .ord-total-eyebrow {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: rgba(255, 255, 255, 0.82);
    }
    .ord-total-type-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.2);
        padding: 3px 10px;
        border-radius: 999px;
        width: fit-content;
        color: #ffffff;
    }
    .ord-total-price {
        font-size: clamp(24px, 3.2vw, 32px);
        font-weight: 800;
        letter-spacing: -0.6px;
        color: #ffffff;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .ord-total-emi-chips {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.22);
        position: relative;
        z-index: 2;
    }
    .ord-emi-chip {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 12px;
        padding: 8px 12px;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .ord-emi-chip.highlight {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.4);
    }
    .ord-emi-chip .chip-lbl {
        font-size: 11px;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.85);
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .ord-emi-chip .chip-val {
        font-size: 13.5px;
        font-weight: 700;
        color: #ffffff;
        white-space: nowrap;
    }

    /* ── Submit Button ── */
    .ord-submit-btn {
        width: 100%;
        height: 50px;
        border-radius: 14px;
        background: var(--btn, #0a9bf5);
        color: #ffffff;
        border: none;
        font-size: 15px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(10, 155, 245, 0.32);
        transition: all 0.2s ease;
    }
    .ord-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(10, 155, 245, 0.42);
    }
    .ord-submit-btn .spinner {
        display: none;
        width: 18px;
        height: 18px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    .ord-submit-btn.loading .spinner {
        display: inline-block;
    }
    .ord-submit-btn.loading .btn-label {
        display: none;
    }
    .ord-submit-btn .loading-label {
        display: none;
    }
    .ord-submit-btn.loading .loading-label {
        display: inline;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* ── Left Side Guide Card ── */
    .ord-guide-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: 20px;
        padding: 22px;
        box-shadow: var(--sh);
    }
    .ord-guide-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--ink);
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }
    .ord-guide-title i {
        color: var(--brand);
        font-size: 17px;
    }
    .ord-guide-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .ord-guide-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12.5px;
        color: var(--mut);
        line-height: 1.45;
    }
    .ord-guide-item .guide-icon {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background: var(--tint);
        color: var(--brand);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .ord-guide-item strong {
        color: var(--ink);
        font-weight: 600;
    }

    /* ══════ Customer Suggestions Dropdown ══════ */
    .ord-cust-dropdown {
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
    .ord-cust-item {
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
    .ord-cust-item:last-child {
        border-bottom: none;
    }
    .ord-cust-item:hover,
    .ord-cust-item.active {
        background: #f0f9ff;
        border-color: #bae6fd;
    }
    [data-theme="dark"] .ord-cust-dropdown {
        background: #1e293b;
        border-color: rgba(255, 255, 255, 0.1);
        box-shadow: 0 14px 35px -5px rgba(0, 0, 0, 0.5);
    }
    [data-theme="dark"] .ord-cust-item:hover,
    [data-theme="dark"] .ord-cust-item.active {
        background: rgba(2, 132, 199, 0.2);
        border-color: rgba(2, 132, 199, 0.4);
    }
    .ord-cust-avatar {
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
    .ord-cust-info {
        flex: 1;
        min-width: 0;
    }
    .ord-cust-name {
        font-weight: 600;
        font-size: 13.5px;
        color: var(--ink, #0f172a);
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ord-cust-meta {
        font-size: 12px;
        color: var(--mut, #64748b);
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ord-cust-badge {
        font-size: 11px;
        padding: 3px 9px;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0284c7;
        font-weight: 600;
        white-space: nowrap;
        margin-left: auto;
    }

    /* ══════ Modern Product Suggestions Dropdown ══════ */
    .ord-prod-dropdown {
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
        max-height: 280px;
        overflow-y: auto;
        padding: 6px;
    }
    [data-theme="dark"] .ord-prod-dropdown {
        background: #1e293b;
        border-color: rgba(255, 255, 255, 0.1);
        box-shadow: 0 14px 35px -5px rgba(0, 0, 0, 0.5);
    }
    .ord-prod-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.15s ease;
        border: 1px solid transparent;
        border-bottom: 1px solid rgba(226, 232, 240, 0.4);
    }
    .ord-prod-item:last-child {
        border-bottom: none;
    }
    .ord-prod-item:hover,
    .ord-prod-item.active {
        background: #f0f9ff;
        border-color: #bae6fd;
    }
    [data-theme="dark"] .ord-prod-item:hover,
    [data-theme="dark"] .ord-prod-item.active {
        background: rgba(2, 132, 199, 0.2);
        border-color: rgba(2, 132, 199, 0.4);
    }
    .ord-prod-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(10, 155, 245, 0.1);
        color: var(--brand, #0a9bf5);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .ord-prod-info {
        flex: 1;
        min-width: 0;
    }
    .ord-prod-name {
        font-weight: 600;
        font-size: 13.5px;
        color: var(--ink, #0f172a);
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ord-prod-meta {
        font-size: 12px;
        color: var(--mut, #64748b);
    }
    .ord-prod-price-badge {
        font-size: 12px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 8px;
        background: #e0f2fe;
        color: #0284c7;
        white-space: nowrap;
    }
    [data-theme="dark"] .ord-prod-price-badge {
        background: rgba(2, 132, 199, 0.25);
        color: #38bdf8;
    }
    .ord-prod-badge-select {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 999px;
        background: var(--soft);
        color: var(--mut);
    }

    @media (max-width: 768px) {
        .ord-total-main {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        .ord-total-emi-chips {
            grid-template-columns: 1fr;
            gap: 8px;
        }
    }
</style>

<div class="no-view-wrap">
    <!-- ═══ Page Header ═══ -->
    <div class="no-head">
        <div class="no-head-avatar">
            <i class="bi bi-bag-plus"></i>
        </div>
        <div>
            <h1>Create New Order</h1>
            <p>Fill in customer details, product, pricing and service interval</p>
        </div>
    </div>

    <!-- ═══ Flash Messages ═══ -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-check-circle-fill"></i>
            <div><?= htmlspecialchars($this->session->flashdata('success')) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?= htmlspecialchars($this->session->flashdata('error')) ?></div>
        </div>
    <?php endif; ?>

    <!-- ═══ Main Order Form ═══ -->
    <form id="orderForm" action="<?= site_url('admin/orders/save_order') ?>" method="post" novalidate>
        <div class="row g-4">

            <!-- ═════ LEFT COLUMN: Customer Details & Guidance ═════ -->
            <div class="col-12 col-lg-5 col-xl-5">
                <!-- Customer Details Card -->
                <div class="ord-card">
                    <div class="ord-card-header">
                        <div class="icon-box">
                            <i class="bi bi-person"></i>
                        </div>
                        <div class="header-info">
                            <h5>Customer Details</h5>
                            <p>New or existing customer info</p>
                        </div>
                    </div>
                    <div class="ord-card-body">
                        <!-- Customer status card (Existing Customer vs New Customer) -->
                        <div id="ordCustCardWrap" style="display: none;"></div>

                        <!-- Mobile Number with Autocomplete Dropdown -->
                        <div class="ord-field position-relative">
                            <label for="ordcustomerMobile">
                                <i class="bi bi-telephone label-icon"></i>
                                Mobile Number
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap position-relative">
                                <i class="bi bi-telephone field-icon"></i>
                                <input type="tel" class="form-control" id="ordcustomerMobile" name="customerMobile"
                                    maxlength="10" inputmode="numeric" pattern="[0-9]{10}" placeholder="Enter 10-digit customer mobile" autocomplete="off" required>
                                <input type="hidden" id="customer_id" name="customer_id">
                                <div id="customerSuggestions" class="ord-cust-dropdown" style="display: none;"></div>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please enter a valid mobile number.
                            </div>
                        </div>

                        <!-- Customer Name -->
                        <div class="ord-field">
                            <label for="cust_Name">
                                <i class="bi bi-person label-icon"></i>
                                Customer Name
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-person field-icon"></i>
                                <input type="text" class="form-control" id="cust_Name" name="customerName"
                                    placeholder="Enter customer full name" required>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please enter customer name.
                            </div>
                        </div>

                        <!-- Full Address -->
                        <div class="ord-field">
                            <label for="ordcustomerAddress">
                                <i class="bi bi-geo-alt label-icon"></i>
                                Full Address
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap">
                                <i class="bi bi-geo-alt field-icon"></i>
                                <input type="text" class="form-control" id="ordcustomerAddress" name="address"
                                    placeholder="Enter street, area, city" required>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please enter address.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Help / Information Card -->
                <div class="ord-guide-card d-none d-lg-block">
                    <div class="ord-guide-title">
                        <i class="bi bi-lightning-charge"></i>
                        <span>Smart Order Highlights</span>
                    </div>
                    <div class="ord-guide-list">
                        <div class="ord-guide-item">
                            <div class="guide-icon"><i class="bi bi-search"></i></div>
                            <div><strong>Auto Customer Lookup:</strong> Type mobile number to search and auto-complete existing customer info instantly. Use keyboard ↑ / ↓ arrows and Enter to pick.</div>
                        </div>
                        <div class="ord-guide-item">
                            <div class="guide-icon"><i class="bi bi-calendar-check"></i></div>
                            <div><strong>Automatic Service Schedule:</strong> All future service dates are calculated automatically based on interval.</div>
                        </div>
                        <div class="ord-guide-item">
                            <div class="guide-icon"><i class="bi bi-credit-card-2-front"></i></div>
                            <div><strong>Flexible Installments (EMI):</strong> Choose installment mode to split balance into monthly installments with down payment.</div>
                        </div>
                        <div class="ord-guide-item">
                            <div class="guide-icon"><i class="bi bi-receipt"></i></div>
                            <div><strong>WhatsApp PDF Bill:</strong> Official invoice PDF is auto-generated and sent to customer on WhatsApp.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ═════ RIGHT COLUMN: Order, Pricing, Schedule & Total ═════ -->
            <div class="col-12 col-lg-7 col-xl-7">
                <div class="ord-card">
                    <div class="ord-card-header">
                        <div class="icon-box">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div class="header-info">
                            <h5>Order Details</h5>
                            <p>Product, pricing, installment & service schedule</p>
                        </div>
                    </div>
                    <div class="ord-card-body">
                        <!-- Payment Type Toggle -->
                        <div class="ord-pill-toggle">
                            <input type="radio" id="radio1" name="customRadio" value="full_payment" checked>
                            <label for="radio1">
                                <i class="bi bi-wallet2"></i> Full Payment
                            </label>
                            <input type="radio" id="radio2" name="customRadio" value="installment">
                            <label for="radio2">
                                <i class="bi bi-calendar-check"></i> Installment / EMI
                            </label>
                        </div>

                        <div class="ord-status-bar" id="ordStatusBar">
                            <div class="pulse-dot"></div>
                            <span>Payment type: <strong id="paymentTypeLabel">Full Payment</strong></span>
                        </div>

                        <!-- Product Name with Custom Styled Dropdown -->
                        <div class="ord-field position-relative">
                            <label for="product_name">
                                <i class="bi bi-tag label-icon"></i>
                                Product Name
                                <span class="required-dot"></span>
                            </label>
                            <div class="input-wrap position-relative">
                                <i class="bi bi-tag field-icon"></i>
                                <input type="text" class="form-control" id="product_name" name="product_name"
                                    placeholder="Search or select product" autocomplete="off" required>
                                <div id="productSuggestions" class="ord-prod-dropdown" style="display: none;"></div>
                            </div>
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> Please enter or select product.
                            </div>
                        </div>

                        <div class="row g-3">
                            <!-- Date of Purchase -->
                            <div class="col-12 col-md-6">
                                <div class="ord-field">
                                    <label for="purchasedate">
                                        <i class="bi bi-calendar-event label-icon"></i>
                                        Date of Purchase
                                        <span class="required-dot"></span>
                                    </label>
                                    <div class="input-wrap">
                                        <i class="bi bi-calendar-event field-icon"></i>
                                        <input type="date" class="form-control" id="purchasedate" name="purchasedate"
                                            value="<?= date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle"></i> Please select purchase date.
                                    </div>
                                </div>
                            </div>

                            <!-- Sell Price -->
                            <div class="col-12 col-md-6">
                                <div class="ord-field">
                                    <label for="inputProductTags">
                                        <i class="bi bi-currency-rupee label-icon"></i>
                                        Sell Price (₹)
                                        <span class="required-dot"></span>
                                    </label>
                                    <div class="input-wrap">
                                        <i class="bi bi-currency-rupee field-icon"></i>
                                        <input type="number" class="form-control" name="price" id="inputProductTags" min="0"
                                            placeholder="0.00" step="0.01" required>
                                    </div>
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle"></i> Please enter sell price.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ===== EMI / Installment Section ===== -->
                        <div class="ord-emi-panel" id="emiSection">
                            <div class="emi-top">
                                <div class="emi-top-left">
                                    <div class="emi-badge">
                                        <i class="bi bi-calendar2-range"></i>
                                    </div>
                                    <div>
                                        <h6>Installment Plan Details</h6>
                                        <p>Custom flexible monthly installments</p>
                                    </div>
                                </div>
                                <div class="emi-balance-pill" id="emiBalancePill">
                                    <span>Balance to Finance:</span> <strong id="emiRemainingVal">₹0.00</strong>
                                </div>
                            </div>

                            <div class="row g-3">
                                <!-- Down Payment -->
                                <div class="col-12 col-md-6">
                                    <div class="ord-field">
                                        <label for="dp">
                                            <i class="bi bi-cash-stack label-icon"></i>
                                            Down Payment (₹)
                                        </label>
                                        <div class="input-wrap">
                                            <i class="bi bi-cash-stack field-icon"></i>
                                            <input type="number" class="form-control" name="down_payment" id="dp" min="0" step="0.01" placeholder="0.00" value="0">
                                        </div>
                                        <span class="ord-field-hint" id="dpHint">Maximum allowed: ₹0.00</span>
                                        <div class="invalid-feedback" id="dpFeedback">
                                            <i class="bi bi-exclamation-circle"></i> Down payment cannot exceed sell price.
                                        </div>
                                    </div>
                                </div>

                                <!-- EMI Duration -->
                                <div class="col-12 col-md-6">
                                    <div class="ord-field">
                                        <label for="inputEmiDuration">
                                            <i class="bi bi-calendar-range label-icon"></i>
                                            EMI Duration (Months)
                                            <span class="required-dot"></span>
                                        </label>
                                        <div class="input-wrap">
                                            <i class="bi bi-hash field-icon"></i>
                                            <input type="number" class="form-control" name="emi_month" id="inputEmiDuration" min="1" placeholder="e.g. 6, 12, 24">
                                        </div>
                                        <span class="ord-field-hint">Number of monthly installments</span>
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> Please enter EMI duration in months.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mt-1">
                                <!-- EMI Amount (Auto-calculated) -->
                                <div class="col-12 col-md-6">
                                    <div class="ord-field">
                                        <label for="inputEmiAmount">
                                            <i class="bi bi-calculator label-icon"></i>
                                            Monthly EMI (₹/Month)
                                            <span class="badge bg-primary-subtle text-primary ms-1" style="font-size: 10px; font-weight: 600;">Auto-calculated</span>
                                        </label>
                                        <div class="input-wrap">
                                            <i class="bi bi-currency-rupee field-icon"></i>
                                            <input type="text" class="form-control input-calc-highlight" name="emi_amount" id="inputEmiAmount" readonly placeholder="Calculated automatically">
                                        </div>
                                        <span class="ord-field-hint">Remaining balance divided by duration</span>
                                    </div>
                                </div>

                                <!-- EMI Start Date -->
                                <div class="col-12 col-md-6">
                                    <div class="ord-field" style="margin-bottom: 0;">
                                        <label for="emi_date">
                                            <i class="bi bi-calendar-event label-icon"></i>
                                            EMI Start Date
                                            <span class="required-dot"></span>
                                        </label>
                                        <div class="input-wrap">
                                            <i class="bi bi-calendar-event field-icon"></i>
                                            <input type="date" class="form-control" name="emi_date" id="emi_date" value="<?= date('Y-m-d', strtotime('+1 month')) ?>">
                                        </div>
                                        <span class="ord-field-hint">First installment due date (starts next month)</span>
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i> Please select EMI start date.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="ord-divider">
                            <span>Service Schedule</span>
                        </div>

                        <div class="row g-3">
                            <!-- Service Start Date (Date Picker) -->
                            <div class="col-12 col-md-4">
                                <div class="ord-field">
                                    <label for="start_service_date">
                                        <i class="bi bi-calendar-check label-icon"></i>
                                        Service Start Date
                                        <span class="required-dot"></span>
                                    </label>
                                    <div class="input-wrap">
                                        <i class="bi bi-calendar-check field-icon"></i>
                                        <input type="date" class="form-control" name="start_service_date" id="start_service_date"
                                            value="<?= date('Y-m-d', strtotime('+1 month')) ?>" required>
                                    </div>
                                    <span class="ord-field-hint">First service date</span>
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle"></i> Please select service start date.
                                    </div>
                                </div>
                            </div>

                            <!-- Service Interval -->
                            <div class="col-12 col-md-4">
                                <div class="ord-field">
                                    <label for="inputProductType">
                                        <i class="bi bi-clock-history label-icon"></i>
                                        Service Interval
                                        <span class="required-dot"></span>
                                    </label>
                                    <div class="input-wrap">
                                        <i class="bi bi-clock-history field-icon"></i>
                                        <select class="form-select" name="service_interval" id="inputProductType" required>
                                            <option value="">Select Interval</option>
                                            <option value="1">Every 1 Month</option>
                                            <option value="2">Every 2 Months</option>
                                            <option value="3">Every 3 Months</option>
                                            <option value="4">Every 4 Months</option>
                                            <option value="5">Every 5 Months</option>
                                            <option value="6">Every 6 Months</option>
                                            <option value="12">Every 12 Months (1 Year)</option>
                                        </select>
                                    </div>
                                    <span class="ord-field-hint">Gap between visits</span>
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle"></i> Please select service interval.
                                    </div>
                                </div>
                            </div>

                            <!-- Total Services -->
                            <div class="col-12 col-md-4">
                                <div class="ord-field">
                                    <label for="total_services">
                                        <i class="bi bi-tools label-icon"></i>
                                        Total Services
                                        <span class="required-dot"></span>
                                    </label>
                                    <div class="input-wrap">
                                        <i class="bi bi-hash field-icon"></i>
                                        <input type="number" class="form-control" name="total_services" id="total_services"
                                            min="1" max="24" placeholder="e.g. 4" required>
                                    </div>
                                    <span class="ord-field-hint">Total service visits</span>
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle"></i> Please enter total services count.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Live Interactive Service Schedule Timeline Card -->
                        <div class="ord-sched-timeline-wrap" id="scheduleTimelineWrap" style="display: none;">
                            <div class="ord-sched-timeline-header">
                                <div class="timeline-title">
                                    <i class="bi bi-calendar3-range"></i>
                                    <span>Generated Service Timeline</span>
                                </div>
                                <span class="badge bg-primary-subtle text-primary fw-semibold" id="schedCountBadge">0 Services</span>
                            </div>
                            <div class="ord-sched-timeline-chips" id="schedTimelineChips">
                                <!-- Dynamically generated timeline chips -->
                            </div>
                        </div>

                        <!-- ═══ Total Amount Card (Directly Above Submit Button) ═══ -->
                        <div class="ord-total-card" id="ordTotalCard">
                            <div class="ord-total-main">
                                <div class="ord-total-label-wrap">
                                    <span class="ord-total-eyebrow" id="ordTotalEyebrow">Total Order Amount</span>
                                    <div class="ord-total-type-pill" id="ordTotalTypeBadge">
                                        <i class="bi bi-wallet2"></i> <span>Full Payment</span>
                                    </div>
                                </div>
                                <div class="ord-total-price" id="ordTotalDisplay">₹0.00</div>
                            </div>

                            <!-- EMI breakdown chips (active when installment is chosen) -->
                            <div class="ord-total-emi-chips" id="ordTotalEmiChips" style="display: none;">
                                <div class="ord-emi-chip">
                                    <span class="chip-lbl"><i class="bi bi-cash-stack"></i> Down Payment</span>
                                    <span class="chip-val" id="ordChipDp">₹0.00</span>
                                </div>
                                <div class="ord-emi-chip highlight">
                                    <span class="chip-lbl"><i class="bi bi-calendar2-check"></i> Monthly EMI</span>
                                    <span class="chip-val" id="ordChipMonthly">₹0 / mo</span>
                                </div>
                                <div class="ord-emi-chip">
                                    <span class="chip-lbl"><i class="bi bi-clock-history"></i> Duration</span>
                                    <span class="chip-val" id="ordChipDuration">0 Months</span>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="ord-submit-btn saveorder">
                            <span class="spinner"></span>
                            <span class="btn-label">
                                <i class="bi bi-check2-circle"></i> Create Order
                            </span>
                            <span class="loading-label">Creating Order...</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<!-- ================= Scripts ================= -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        const allProducts = <?= !empty($products) ? json_encode($products) : '[]' ?>;

        /* Form Validation */
        $('#orderForm').on('submit', function(e) {
            let form = this;
            let isValid = true;

            $(form).find('.ord-field').removeClass('is-invalid is-valid');

            $(form).find('[required]').each(function() {
                let $field = $(this);
                let $ordField = $field.closest('.ord-field');
                let value = $.trim($field.val());

                if (!$field.is(':visible')) return;

                if (!value || !this.checkValidity()) {
                    $ordField.addClass('is-invalid');
                    isValid = false;
                } else {
                    $ordField.addClass('is-valid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                e.stopPropagation();
                let $firstError = $(form).find('.ord-field.is-invalid').first();
                if ($firstError.length) {
                    $('html, body').animate({
                        scrollTop: $firstError.offset().top - 100
                    }, 300);
                    $firstError.find('.form-control, .form-select').focus();
                }
                return false;
            }

            $('.ord-submit-btn').addClass('loading').prop('disabled', true);
        });

        $(document).on('input change', '.ord-field .form-control, .ord-field .form-select', function() {
            let $field = $(this);
            let $ordField = $field.closest('.ord-field');
            if ($ordField.hasClass('is-invalid')) {
                let val = $.trim($field.val());
                if (val && this.checkValidity()) {
                    $ordField.removeClass('is-invalid').addClass('is-valid');
                }
            }
        });

        /* Formatting Helpers */
        function formatRupees(amount) {
            return '₹' + (parseFloat(amount) || 0).toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function formatEmiRupees(amount) {
            let rounded = Math.round(parseFloat(amount) || 0);
            return '₹' + rounded.toLocaleString('en-IN');
        }

        function escapeHtml(text) {
            return $('<div>').text(text || '').html();
        }

        function toInputDate(date) {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        let emiDateManuallyChanged = false;
        let serviceStartDateManuallyChanged = false;

        function addMonthsClampedJS(baseDate, months) {
            const targetMonth = baseDate.getMonth() + months;
            const targetYear = baseDate.getFullYear() + Math.floor(targetMonth / 12);
            const normalizedMonth = ((targetMonth % 12) + 12) % 12;
            const lastDay = new Date(targetYear, normalizedMonth + 1, 0).getDate();
            const actualDay = Math.min(baseDate.getDate(), lastDay);
            return new Date(targetYear, normalizedMonth, actualDay);
        }

        function getSuggestedEmiDate() {
            const purchaseVal = $('#purchasedate').val();
            if (!purchaseVal) return '';
            const baseDate = new Date(purchaseVal + 'T00:00:00');
            if (isNaN(baseDate.getTime())) return '';
            const target = addMonthsClampedJS(baseDate, 1);
            return toInputDate(target);
        }

        function getSuggestedServiceStartDate() {
            const purchaseVal = $('#purchasedate').val();
            const intervalMonths = parseInt($('#inputProductType').val(), 10);
            if (!purchaseVal) return '';

            const baseDate = new Date(purchaseVal + 'T00:00:00');
            if (isNaN(baseDate.getTime())) return '';

            const monthsToAdd = (intervalMonths && intervalMonths > 0) ? intervalMonths : 1;
            const target = addMonthsClampedJS(baseDate, monthsToAdd);
            return toInputDate(target);
        }

        function syncDatesFromPurchase(forceUpdate) {
            if (forceUpdate || !emiDateManuallyChanged || !$('#emi_date').val()) {
                const suggestedEmi = getSuggestedEmiDate();
                if (suggestedEmi) {
                    $('#emi_date').val(suggestedEmi);
                    if (forceUpdate) emiDateManuallyChanged = false;
                }
            }

            if (forceUpdate || !serviceStartDateManuallyChanged || !$('#start_service_date').val()) {
                const suggestedService = getSuggestedServiceStartDate();
                if (suggestedService) {
                    $('#start_service_date').val(suggestedService);
                    if (forceUpdate) serviceStartDateManuallyChanged = false;
                }
            }

            updateServiceTimeline();
        }

        function updateServiceTimeline() {
            const startDateVal = $('#start_service_date').val();
            const intervalMonths = parseInt($('#inputProductType').val(), 10);
            const totalServices = parseInt($('#total_services').val(), 10);

            if (!startDateVal || isNaN(intervalMonths) || intervalMonths <= 0 || isNaN(totalServices) || totalServices <= 0) {
                $('#scheduleTimelineWrap').stop(true, true).slideUp(200);
                return;
            }

            const baseDate = new Date(startDateVal + 'T00:00:00');
            if (isNaN(baseDate.getTime())) return;

            const count = Math.min(Math.max(totalServices, 1), 24);
            let chipsHtml = '';
            const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            for (let i = 1; i <= count; i++) {
                const targetDate = addMonthsClampedJS(baseDate, intervalMonths * (i - 1));
                const padDay = String(targetDate.getDate()).padStart(2, '0');
                const formattedDate = `${padDay} ${monthNames[targetDate.getMonth()]} ${targetDate.getFullYear()}`;

                chipsHtml += `
                    <div class="ord-sched-chip ${i === 1 ? 'is-first' : ''}">
                        <span class="chip-num">${i}</span>
                        <span class="chip-date">${formattedDate}</span>
                    </div>
                `;

                if (i < count) {
                    chipsHtml += `<i class="bi bi-chevron-right ord-sched-arrow"></i>`;
                }
            }

            $('#schedCountBadge').text(`${totalServices} Service${totalServices > 1 ? 's' : ''}`);
            $('#schedTimelineChips').html(chipsHtml);
            $('#scheduleTimelineWrap').stop(true, true).slideDown(220);
        }

        /* ══════════════════════════════════════════════════
           CUSTOMER STATUS CARD (Existing Customer vs New Customer)
           ══════════════════════════════════════════════════ */
        const $custWrap = $('#ordCustCardWrap');

        function setCustomerStatus(type, data) {
            if (!type) {
                $custWrap.empty().hide();
                return;
            }

            if (type === 'existing') {
                const name = escapeHtml(data.name || 'Customer');
                const mobile = escapeHtml(data.mobile || '');
                const addr = escapeHtml(data.address || '');
                const initials = (data.name || 'CU').substring(0, 2).toUpperCase();

                $custWrap.html(`
                    <div class="ord-cust-box is-existing">
                        <div class="ord-cust-box-top">
                            <span class="ord-cust-tag"><i class="bi bi-patch-check-fill"></i> Existing Customer</span>
                            <button type="button" class="ord-cust-btn-reset" id="btnChangeCustomer" title="Change customer">
                                <i class="bi bi-x-circle"></i> Change
                            </button>
                        </div>
                        <div class="ord-cust-box-details">
                            <div class="ord-cust-box-avatar">${initials}</div>
                            <div class="ord-cust-box-text">
                                <div class="ord-cust-box-name">${name}</div>
                                <div class="ord-cust-box-meta">
                                    <span><i class="bi bi-telephone"></i> ${mobile}</span>
                                    ${addr ? `<span class="sep">•</span><span><i class="bi bi-geo-alt"></i> ${addr}</span>` : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                `).show();
            } else if (type === 'new') {
                $custWrap.html(`
                    <div class="ord-cust-box is-new">
                        <div class="ord-cust-box-top">
                            <span class="ord-cust-tag is-new-tag"><i class="bi bi-person-plus-fill"></i> New Customer</span>
                        </div>
                        <div class="ord-cust-box-details">
                            <div class="ord-cust-box-avatar is-new-avatar"><i class="bi bi-person-plus"></i></div>
                            <div class="ord-cust-box-text">
                                <div class="ord-cust-box-name">New User Registration</div>
                                <div class="ord-cust-box-meta">Enter customer name & address below. Will be registered with this order.</div>
                            </div>
                        </div>
                    </div>
                `).show();
            }
        }

        /* ══════════════════════════════════════════════════
           CUSTOMER LOOKUP, AUTOCOMPLETE & KEYBOARD NAVIGATION
           ══════════════════════════════════════════════════ */
        let lookupTimer = null;
        const $suggBox = $('#customerSuggestions');
        let currentSuggestions = [];
        let activeCustIndex = -1;
        let selectedCustomerId = null;
        let selectedCustomerMobile = null;
        let isSelectingCustomer = false;

        function renderCustomerSuggestions(customers) {
            currentSuggestions = customers || [];
            activeCustIndex = -1;

            if (!currentSuggestions.length) {
                $suggBox.hide().empty();
                // When 0 suggestions match, show New Customer status
                const currentVal = $.trim($('#ordcustomerMobile').val());
                if (currentVal.length >= 3 && !selectedCustomerId) {
                    setCustomerStatus('new');
                } else if (!selectedCustomerId) {
                    setCustomerStatus(null);
                }
                return;
            }

            // While suggestions are visible, do NOT show New Customer banner
            if (!selectedCustomerId) {
                setCustomerStatus(null);
            }

            let html = '';
            currentSuggestions.forEach(function(cust, idx) {
                const initials = (cust.name || 'CU').substring(0, 2).toUpperCase();
                const safeName = escapeHtml(cust.name || 'Unnamed Customer');
                const safeMobile = escapeHtml(cust.mobile || '');
                const safeAddress = escapeHtml(cust.address || 'No address saved');

                html += `
                    <div class="ord-cust-item" data-index="${idx}">
                        <div class="ord-cust-avatar">${initials}</div>
                        <div class="ord-cust-info">
                            <div class="ord-cust-name">${safeName}</div>
                            <div class="ord-cust-meta">
                                <span><i class="bi bi-telephone"></i> ${safeMobile}</span>
                                <span><i class="bi bi-geo-alt"></i> ${safeAddress}</span>
                            </div>
                        </div>
                        <span class="ord-cust-badge">Select</span>
                    </div>
                `;
            });

            $suggBox.html(html).show();
        }

        function highlightCustItem(index) {
            const $items = $suggBox.find('.ord-cust-item');
            if (!$items.length) return;

            if (index >= $items.length) index = 0;
            if (index < 0) index = $items.length - 1;

            activeCustIndex = index;
            $items.removeClass('active');
            const $target = $items.eq(activeCustIndex).addClass('active');

            if ($target.length) {
                const container = $suggBox[0];
                const elem = $target[0];
                const containerTop = container.scrollTop;
                const containerBottom = containerTop + container.clientHeight;
                const elemTop = elem.offsetTop;
                const elemBottom = elemTop + elem.offsetHeight;

                if (elemTop < containerTop) {
                    container.scrollTop = elemTop;
                } else if (elemBottom > containerBottom) {
                    container.scrollTop = elemBottom - container.clientHeight;
                }
            }
        }

        function selectCustomer(cust) {
            if (!cust) return;

            isSelectingCustomer = true;
            clearTimeout(lookupTimer);

            selectedCustomerId = cust.id || '';
            selectedCustomerMobile = cust.mobile || '';

            $('#customer_id').val(selectedCustomerId);
            $('#ordcustomerMobile').val(selectedCustomerMobile);
            $('#cust_Name').val(cust.name || '');
            if (cust.address) {
                $('#ordcustomerAddress').val(cust.address);
            }

            // Show Existing Customer Card
            setCustomerStatus('existing', cust);

            // Hide suggestions immediately & reset index
            $suggBox.hide().empty();
            activeCustIndex = -1;

            $('#ordcustomerMobile, #cust_Name, #ordcustomerAddress')
                .closest('.ord-field').removeClass('is-invalid').addClass('is-valid');

            setTimeout(function() {
                isSelectingCustomer = false;
            }, 300);
        }

        function fetchCustomerSuggestions(query) {
            if (isSelectingCustomer) return;
            if (!query || query.length < 2) {
                $suggBox.hide().empty();
                return;
            }

            $.ajax({
                url: '<?= site_url("admin/orders/search_customers") ?>',
                type: 'GET',
                dataType: 'json',
                data: { q: query },
                success: function(resp) {
                    if (isSelectingCustomer) return;

                    // If user already selected this exact customer, keep dropdown closed
                    if (selectedCustomerId && selectedCustomerMobile === $.trim($('#ordcustomerMobile').val())) {
                        $suggBox.hide().empty();
                        return;
                    }

                    if (resp && resp.length > 0) {
                        renderCustomerSuggestions(resp);
                    } else {
                        $suggBox.hide().empty();
                        setCustomerStatus('new');
                    }
                },
                error: function() {
                    $suggBox.hide().empty();
                    if (!selectedCustomerId) {
                        setCustomerStatus('new');
                    }
                }
            });
        }

        $('#ordcustomerMobile').on('input', function() {
            if (isSelectingCustomer) return;

            // Enforce max 10 numeric digits only
            let raw = $(this).val();
            let digits = raw.replace(/\D/g, '');
            if (digits.length > 10) {
                digits = digits.substring(0, 10);
            }
            if (raw !== digits) {
                $(this).val(digits);
            }

            const val = digits;

            // If user modifies the mobile number after having selected an existing customer
            if (selectedCustomerMobile && val !== selectedCustomerMobile) {
                selectedCustomerId = null;
                selectedCustomerMobile = null;
                $('#customer_id').val('');
                setCustomerStatus(null);
            }

            if (val.length < 2) {
                $suggBox.hide().empty();
                setCustomerStatus(null);
                return;
            }

            clearTimeout(lookupTimer);
            lookupTimer = setTimeout(function() {
                fetchCustomerSuggestions(val);
            }, 180);
        });

        $('#ordcustomerMobile').on('keypress', function(e) {
            // Block non-digits
            if (e.which < 48 || e.which > 57) {
                e.preventDefault();
                return false;
            }
            // Block if already 10 digits and no text is selected
            const input = this;
            const hasSelection = (input.selectionStart !== input.selectionEnd);
            if (!hasSelection && $(this).val().length >= 10) {
                e.preventDefault();
                return false;
            }
        });

        $('#ordcustomerMobile').on('paste', function(e) {
            e.preventDefault();
            let pasteData = (e.originalEvent.clipboardData || window.clipboardData).getData('text') || '';
            let digits = pasteData.replace(/\D/g, '').substring(0, 10);
            $(this).val(digits).trigger('input');
        });

        /* Keyboard Navigation for Customer Suggestions (Arrow Up/Down, Enter, Esc) */
        $('#ordcustomerMobile').on('keydown', function(e) {
            if (!$suggBox.is(':visible')) return;

            const $items = $suggBox.find('.ord-cust-item');
            if (!$items.length) return;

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
                $suggBox.hide();
                activeCustIndex = -1;
            }
        });

        $('#ordcustomerMobile').on('focus', function() {
            if (isSelectingCustomer) return;
            if (selectedCustomerId && selectedCustomerMobile === $.trim($(this).val())) {
                return; // Already selected, don't reopen
            }
            const val = $.trim($(this).val());
            if (val.length >= 2) {
                fetchCustomerSuggestions(val);
            }
        });

        $('#ordcustomerMobile').on('blur', function() {
            setTimeout(function() {
                const val = $.trim($('#ordcustomerMobile').val());
                if (val.length >= 7 && !selectedCustomerId && !$suggBox.is(':visible')) {
                    setCustomerStatus('new');
                }
            }, 220);
        });

        // Click suggestion to auto-fill
        $(document).on('click', '.ord-cust-item', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const idx = $(this).data('index');
            if (currentSuggestions[idx]) {
                selectCustomer(currentSuggestions[idx]);
            }
        });

        // Clear customer selection button
        $(document).on('click', '#btnChangeCustomer', function(e) {
            e.preventDefault();
            selectedCustomerId = null;
            selectedCustomerMobile = null;
            $('#customer_id').val('');
            $('#ordcustomerMobile').val('').focus();
            $('#cust_Name').val('');
            $('#ordcustomerAddress').val('');
            setCustomerStatus(null);
            $suggBox.hide().empty();
            activeCustIndex = -1;
        });

        /* ══════════════════════════════════════════════════
           MODERN PRODUCT SUGGESTIONS DROPDOWN & KEYBOARD NAV
           ══════════════════════════════════════════════════ */
        const $prodSuggBox = $('#productSuggestions');
        let currentProductMatches = [];
        let activeProdIndex = -1;

        function renderProductSuggestions(query) {
            const q = $.trim(query || '').toLowerCase();
            currentProductMatches = allProducts.filter(function(p) {
                if (!q) return true;
                const name = (p.name || '').toLowerCase();
                return name.includes(q);
            });
            activeProdIndex = -1;

            if (!currentProductMatches.length) {
                $prodSuggBox.html(`
                    <div style="padding: 12px 14px; font-size: 12.5px; color: var(--mut); text-align: center;">
                        <i class="bi bi-info-circle me-1"></i> No matching products found. You can enter a custom product name.
                    </div>
                `).show();
                return;
            }

            let html = '';
            currentProductMatches.forEach(function(p, idx) {
                const safeName = escapeHtml(p.name || 'Product');
                const priceNum = parseFloat(p.sell_price) || 0;
                const priceFormatted = priceNum > 0 ? formatRupees(priceNum) : '';

                html += `
                    <div class="ord-prod-item" data-index="${idx}" data-id="${p.id}" data-name="${safeName}" data-price="${priceNum}">
                        <div class="ord-prod-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div class="ord-prod-info">
                            <div class="ord-prod-name">${safeName}</div>
                            <div class="ord-prod-meta">${priceNum > 0 ? 'Price: ' + priceFormatted : 'Standard Product'}</div>
                        </div>
                        ${priceNum > 0 ? `<div class="ord-prod-price-badge">${priceFormatted}</div>` : `<div class="ord-prod-badge-select">Select</div>`}
                    </div>
                `;
            });

            $prodSuggBox.html(html).show();
        }

        function highlightProdItem(index) {
            const $items = $prodSuggBox.find('.ord-prod-item');
            if (!$items.length) return;

            if (index >= $items.length) index = 0;
            if (index < 0) index = $items.length - 1;

            activeProdIndex = index;
            $items.removeClass('active');
            const $target = $items.eq(activeProdIndex).addClass('active');

            if ($target.length) {
                const container = $prodSuggBox[0];
                const elem = $target[0];
                const containerTop = container.scrollTop;
                const containerBottom = containerTop + container.clientHeight;
                const elemTop = elem.offsetTop;
                const elemBottom = elemTop + elem.offsetHeight;

                if (elemTop < containerTop) {
                    container.scrollTop = elemTop;
                } else if (elemBottom > containerBottom) {
                    container.scrollTop = elemBottom - container.clientHeight;
                }
            }
        }

        function selectProduct(p) {
            if (!p) return;
            const safeName = p.name || '';
            const priceNum = parseFloat(p.sell_price) || 0;

            $('#product_name').val(safeName).closest('.ord-field').removeClass('is-invalid').addClass('is-valid');
            if (priceNum > 0) {
                $('#inputProductTags').val(priceNum).trigger('input').closest('.ord-field').removeClass('is-invalid').addClass('is-valid');
            }
            $prodSuggBox.hide().empty();
            activeProdIndex = -1;
        }

        $('#product_name').on('focus input', function() {
            renderProductSuggestions($(this).val());
        });

        /* Keyboard Navigation for Product Suggestions (Arrow Up/Down, Enter, Esc) */
        $('#product_name').on('keydown', function(e) {
            if (!$prodSuggBox.is(':visible')) return;

            const $items = $prodSuggBox.find('.ord-prod-item');
            if (!$items.length) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                highlightProdItem(activeProdIndex + 1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                highlightProdItem(activeProdIndex - 1);
            } else if (e.key === 'Enter') {
                if (activeProdIndex >= 0 && activeProdIndex < currentProductMatches.length) {
                    e.preventDefault();
                    selectProduct(currentProductMatches[activeProdIndex]);
                }
            } else if (e.key === 'Escape') {
                $prodSuggBox.hide();
                activeProdIndex = -1;
            }
        });

        // Click a product suggestion item
        $(document).on('click', '.ord-prod-item', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const idx = $(this).data('index');
            if (currentProductMatches[idx]) {
                selectProduct(currentProductMatches[idx]);
            }
        });

        // Hide dropdowns when clicking outside
        $(document).on('mousedown click', function(e) {
            if (!$(e.target).closest('#ordcustomerMobile, #customerSuggestions').length) {
                $suggBox.hide();
                activeCustIndex = -1;
            }
            if (!$(e.target).closest('#product_name, #productSuggestions').length) {
                $prodSuggBox.hide();
                activeProdIndex = -1;
            }
        });

        /* ══════════════════════════════════════════════════
           DATE & SERVICE SCHEDULE SYNC
           ══════════════════════════════════════════════════ */
        $('#purchasedate').on('change input', function() {
            syncDatesFromPurchase(false);
        });

        $('#emi_date').on('input change', function() {
            emiDateManuallyChanged = !!$(this).val();
        });

        $('#start_service_date').on('input change', function() {
            serviceStartDateManuallyChanged = !!$(this).val();
            updateServiceTimeline();
        });

        $('#inputProductType').on('change', function() {
            if (!serviceStartDateManuallyChanged) {
                const suggested = getSuggestedServiceStartDate();
                if (suggested) {
                    $('#start_service_date').val(suggested);
                }
            }
            updateServiceTimeline();
        });

        $('#total_services').on('input change', function() {
            updateServiceTimeline();
        });

        function enforceDownPaymentLimit() {
            let price = parseFloat($('#inputProductTags').val()) || 0;
            let rawDp = $('#dp').val();
            let dp = parseFloat(rawDp) || 0;
            let $dpField = $('#dp').closest('.ord-field');

            if (dp < 0) {
                dp = 0;
                $('#dp').val(0);
            }

            if (price > 0) {
                $('#dp').attr('max', price);
                $('#dpHint').text('Maximum allowed: ' + formatRupees(price));

                if (dp > price) {
                    $('#dp').val(price);
                    dp = price;
                    $dpField.addClass('is-invalid');
                    $('#dpFeedback').html('<i class="bi bi-exclamation-circle"></i> Down payment cannot exceed sell price (' + formatRupees(price) + '). Capped to sell price.').show();
                    setTimeout(function() {
                        $dpField.removeClass('is-invalid');
                        $('#dpFeedback').hide();
                    }, 3000);
                } else {
                    $dpField.removeClass('is-invalid');
                    $('#dpFeedback').hide();
                }
            } else {
                $('#dpHint').text('Enter sell price first');
            }

            return dp;
        }

        $('#inputProductTags').on('input change', function() {
            let price = parseFloat($(this).val()) || 0;
            $('#dp').attr('max', price);
            enforceDownPaymentLimit();
            $('#ordTotalDisplay').text(formatRupees(price));
            calculateEMI();
        });

        /* ══════════════════════════════════════════════════
           PAYMENT & EMI LOGIC
           ══════════════════════════════════════════════════ */
        function applyPaymentType(type) {
            let isInstallment = (type === 'installment');
            $('#radio1').prop('checked', !isInstallment);
            $('#radio2').prop('checked', isInstallment);

            let price = parseFloat($('#inputProductTags').val()) || 0;
            $('#ordTotalDisplay').text(formatRupees(price));

            if (isInstallment) {
                $('#emiSection').stop(true, true).slideDown(280);
                $('#paymentTypeLabel').text('Installment / EMI');
                $('#ordStatusBar').addClass('is-emi');
                $('#inputEmiDuration, #emi_date').prop('required', true);

                // Update Total Card
                $('#ordTotalEyebrow').text('Installment Order Total');
                $('#ordTotalTypeBadge').html('<i class="bi bi-calendar-check"></i> <span>Installment / EMI</span>');
                $('#ordTotalEmiChips').stop(true, true).slideDown(240);

                calculateEMI();
            } else {
                $('#emiSection').stop(true, true).slideUp(280);
                $('#paymentTypeLabel').text('Full Payment');
                $('#ordStatusBar').removeClass('is-emi');
                $('#inputEmiDuration, #emi_date').prop('required', false);
                $('#dp').val('0');
                $('#inputEmiDuration').val('');
                $('#inputEmiAmount').val('');

                // Update Total Card
                $('#ordTotalEyebrow').text('Total Order Amount');
                $('#ordTotalTypeBadge').html('<i class="bi bi-wallet2"></i> <span>Full Payment</span>');
                $('#ordTotalEmiChips').stop(true, true).slideUp(240);
            }
        }

        function calculateEMI() {
            let price = parseFloat($('#inputProductTags').val()) || 0;
            let dp = enforceDownPaymentLimit();
            let months = parseInt($('#inputEmiDuration').val()) || 0;

            let remaining = Math.max(0, price - dp);
            $('#emiRemainingVal').text(formatRupees(remaining));
            $('#ordTotalDisplay').text(formatRupees(price));

            if (price > 0 && months > 0) {
                // Round EMI to nearest integer (round-half-up: e.g. 166.45 -> 166, 166.52 -> 167)
                let emi = Math.round(remaining / months);

                $('#inputEmiAmount').val(formatEmiRupees(emi) + ' / mo');

                // Update chips in Total Card
                $('#ordChipDp').text(formatRupees(dp));
                $('#ordChipMonthly').text(formatEmiRupees(emi) + ' / mo');
                $('#ordChipDuration').text(months + ' Months');
            } else {
                $('#inputEmiAmount').val('');
                $('#ordChipDp').text(formatRupees(dp));
                $('#ordChipMonthly').text('₹0 / mo');
                $('#ordChipDuration').text(months ? (months + ' Months') : '0 Months');
            }
        }

        $('input[name="customRadio"]').on('change', function() {
            applyPaymentType($(this).val());
        });

        $('#dp, #inputEmiDuration').on('input change', function() {
            calculateEMI();
        });

        /* ══════════════════════════════════════════════════
           ORDER FORM VALIDATION ON SUBMIT
           ══════════════════════════════════════════════════ */
        $('#orderForm').on('submit', function(e) {
            let isInstallment = $('input[name="customRadio"]:checked').val() === 'installment';
            if (isInstallment) {
                let price = parseFloat($('#inputProductTags').val()) || 0;
                let dp = parseFloat($('#dp').val()) || 0;
                let months = parseInt($('#inputEmiDuration').val()) || 0;
                let emiDate = $('#emi_date').val();

                if (dp > price) {
                    e.preventDefault();
                    $('.ord-submit-btn').removeClass('loading').prop('disabled', false);
                    window.fbAlert('Down payment cannot be greater than order price.', 'warning');
                    return false;
                }

                if (months <= 0) {
                    e.preventDefault();
                    $('.ord-submit-btn').removeClass('loading').prop('disabled', false);
                    window.fbAlert('Please enter EMI duration in months.', 'warning');
                    $('#inputEmiDuration').focus();
                    return false;
                }

                if (!emiDate) {
                    e.preventDefault();
                    $('.ord-submit-btn').removeClass('loading').prop('disabled', false);
                    window.fbAlert('Please select an EMI start date.', 'warning');
                    $('#emi_date').focus();
                    return false;
                }
            }
        });

        syncDatesFromPurchase(true);
        updateServiceTimeline();
        applyPaymentType($('input[name="customRadio"]:checked').val() || 'full_payment');
    });
</script>
