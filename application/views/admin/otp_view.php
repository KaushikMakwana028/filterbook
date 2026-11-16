<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0a9bf5;
            --primary-dark: #1a7fe0;
            --btn: linear-gradient(135deg, #0690ec, #1766d6);
            --danger: #e0434a;
            --amber: #e8920c;
            --success: #0f9d6b;
            --ink: #0b2240;
            --ink-muted: #5d7490;
            --ring-bg: #e1f2fe;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: #eaf4fc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .otp-card {
            background: #ffffff;
            border-radius: 28px;
            padding: 40px 36px 32px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.35);
        }

        /* ---- Header / ring signature ---- */
        .otp-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .ring-wrap {
            position: relative;
            width: 92px;
            height: 92px;
            margin: 0 auto 18px;
        }

        .ring-wrap svg {
            transform: rotate(-90deg);
        }

        .ring-track {
            fill: none;
            stroke: var(--ring-bg);
            stroke-width: 6;
        }

        .ring-progress {
            fill: none;
            stroke: var(--primary);
            stroke-width: 6;
            stroke-linecap: round;
            transition: stroke 0.4s ease;
        }

        .ring-icon {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: var(--primary-dark);
        }

        .otp-header h3 {
            color: var(--ink);
            font-weight: 800;
            font-size: 24px;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .otp-header p {
            color: var(--ink-muted);
            font-size: 14px;
            margin: 0;
        }

        .mobile-info {
            background: #f5f6fb;
            border-radius: 12px;
            padding: 11px 16px;
            text-align: center;
            margin-bottom: 24px;
            border: 1px solid #eceefa;
            font-size: 14px;
            color: var(--ink);
        }

        .mobile-info i {
            color: var(--primary);
            margin-right: 8px;
        }

        .mobile-info span {
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* ---- Alerts ---- */
        .otp-alert {
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 13.5px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .otp-alert.error {
            background: #fdecef;
            color: #b3273e;
        }

        .otp-alert.success {
            background: #e9f7ee;
            color: #157347;
        }

        /* ---- Segmented OTP input ---- */
        .otp-boxes {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 22px;
        }

        .otp-boxes input {
            width: 46px;
            height: 56px;
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            color: var(--ink);
            border: 2px solid #e2e5f5;
            border-radius: 12px;
            background: #f7f8fc;
            transition: all 0.2s ease;
        }

        .otp-boxes input:focus {
            outline: none;
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(91, 110, 232, 0.15);
        }

        .otp-boxes input.filled {
            border-color: var(--primary);
            background: #fff;
        }

        .otp-boxes input:disabled {
            opacity: 0.5;
        }

        /* ---- Buttons ---- */
        .btn-verify {
            width: 100%;
            padding: 14px;
            background: var(--btn);
            border: none;
            border-radius: 14px;
            color: white;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.25s ease;
            box-shadow: 0 8px 18px -8px rgba(10, 110, 220, 0.8);
            margin-bottom: 14px;
        }

        .btn-verify:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(10, 110, 220, 0.9);
        }

        .btn-verify:disabled {
            opacity: 0.55;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-resend {
            width: 100%;
            padding: 11px;
            background: transparent;
            border: 1.5px solid #e2e5f5;
            border-radius: 12px;
            color: var(--ink-muted);
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-resend.is-ready {
            color: var(--primary-dark);
            border-color: var(--primary);
        }

        .btn-resend.is-ready:hover {
            background: #f3f4fd;
        }

        .btn-resend.is-disabled {
            pointer-events: none;
            opacity: 0.7;
        }

        .otp-footer {
            text-align: center;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #eceefa;
        }

        .otp-footer small {
            color: var(--ink-muted);
            font-size: 12.5px;
        }

        .otp-footer .expiry {
            font-weight: 700;
        }

        .otp-footer .expiry.is-low {
            color: var(--danger);
        }

        .otp-footer a {
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 600;
        }

        .otp-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 400px) {
            .otp-card {
                padding: 32px 20px 26px;
            }

            .otp-boxes {
                gap: 7px;
            }

            .otp-boxes input {
                width: 40px;
                height: 50px;
                font-size: 19px;
            }
        }
    </style>
</head>

<body>
    <div class="otp-card">
        <div class="otp-header">
            <div class="ring-wrap">
                <svg width="92" height="92" viewBox="0 0 92 92">
                    <circle class="ring-track" cx="46" cy="46" r="34"></circle>
                    <circle id="ringProgress" class="ring-progress" cx="46" cy="46" r="34"
                        stroke-dasharray="213.6" stroke-dashoffset="0"></circle>
                </svg>
                <div class="ring-icon"><i class="fas fa-shield-alt"></i></div>
            </div>
            <h3>Verify OTP</h3>
            <p>Enter the 6-digit code sent to your mobile</p>
        </div>

        <?php 
        $displayError = !empty($error) ? $error : $this->session->flashdata('error');
        $displaySuccess = !empty($success) ? $success : $this->session->flashdata('success');
        ?>
        <?php if (!empty($displayError)): ?>
            <div class="otp-alert error"><i class="fas fa-circle-exclamation me-1"></i> <?= html_escape($displayError) ?></div>
        <?php endif; ?>
        <?php if (!empty($displaySuccess)): ?>
            <div class="otp-alert success"><i class="fas fa-circle-check me-1"></i> <?= html_escape($displaySuccess) ?></div>
        <?php endif; ?>

        <form method="post" id="otpForm"
            action="<?= $otp_type == 'login' ? site_url('admin/verify-login-otp') : site_url('admin/verify-register-otp') ?>">
            <input type="hidden" name="mobile" value="<?= html_escape($mobile) ?>">

            <div class="mobile-info">
                <i class="fas fa-phone-alt"></i>
                <span>******<?= html_escape(substr($mobile, -4)) ?></span>
            </div>

            <div class="otp-boxes" id="otpBoxes">
                <?php for ($i = 0; $i < 6; $i++): ?>
                    <input
                        type="text"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="1"
                        autocomplete="<?= $i === 0 ? 'one-time-code' : 'off' ?>"
                        <?= $i === 0 ? 'autofocus' : '' ?>>
                <?php endfor; ?>
            </div>
            <input type="hidden" name="otp" id="otpValue">

            <button type="submit" class="btn-verify" id="verifyBtn">
                <i class="fas fa-check-circle me-2"></i> Verify OTP
            </button>

            <a href="<?= site_url('admin/resend-otp/' . $otp_type) ?>" class="btn-resend is-disabled" id="resendBtn">
                <i class="fas fa-sync-alt"></i> <span id="resendLabel">Resend in 0:30</span>
            </a>
        </form>

        <div class="otp-footer">
            <small><i class="fas fa-clock me-1"></i> Code expires in <span class="expiry" id="expiryText">5:00</span></small>
            <br>
            <small><a href="<?= site_url('admin/login') ?>"><i class="fas fa-arrow-left me-1"></i> Back to Login</a></small>
        </div>
    </div>

    <script>
        const boxes = Array.from(document.querySelectorAll('#otpBoxes input'));
        const hiddenValue = document.getElementById('otpValue');
        const form = document.getElementById('otpForm');
        const verifyBtn = document.getElementById('verifyBtn');

        function syncHiddenValue() {
            hiddenValue.value = boxes.map(b => b.value).join('');
        }

        form.addEventListener('submit', function(e) {
            syncHiddenValue();
            if (hiddenValue.value.length !== 6) {
                e.preventDefault();
                return false;
            }
        });

        function submitIfComplete() {
            syncHiddenValue();
            if (hiddenValue.value.length === 6) form.submit();
        }

        boxes.forEach((box, i) => {
            box.addEventListener('input', () => {
                box.value = box.value.replace(/\D/g, '').slice(0, 1);
                box.classList.toggle('filled', box.value !== '');
                if (box.value && boxes[i + 1]) boxes[i + 1].focus();
                submitIfComplete();
            });

            box.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !box.value && boxes[i - 1]) {
                    boxes[i - 1].focus();
                }
            });

            box.addEventListener('paste', (e) => {
                e.preventDefault();
                const digits = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6).split('');
                digits.forEach((d, idx) => {
                    if (boxes[idx]) {
                        boxes[idx].value = d;
                        boxes[idx].classList.add('filled');
                    }
                });
                (boxes[digits.length] || boxes[boxes.length - 1]).focus();
                submitIfComplete();
            });
        });

        // WebOTP autofill (Android Chrome)
        if ('OTPCredential' in window) {
            const ac = new AbortController();
            navigator.credentials.get({
                    otp: {
                        transport: ['sms']
                    },
                    signal: ac.signal
                })
                .then(otp => {
                    const digits = (otp.code || '').replace(/\D/g, '').slice(0, 6).split('');
                    digits.forEach((d, idx) => {
                        if (boxes[idx]) {
                            boxes[idx].value = d;
                            boxes[idx].classList.add('filled');
                        }
                    });
                    submitIfComplete();
                })
                .catch(() => {});
            window.addEventListener('beforeunload', () => ac.abort());
        }

        // ---- Expiry ring + countdown ----
        const RING_CIRCUMFERENCE = 213.6;
        const ring = document.getElementById('ringProgress');
        const expiryText = document.getElementById('expiryText');
        let secondsLeft = 300; // 5 minutes

        function tickExpiry() {
            const minutes = Math.floor(secondsLeft / 60);
            const seconds = secondsLeft % 60;
            expiryText.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
            expiryText.classList.toggle('is-low', secondsLeft <= 60);

            const offset = RING_CIRCUMFERENCE * (1 - secondsLeft / 300);
            ring.style.strokeDashoffset = offset;
            ring.style.stroke = secondsLeft <= 60 ? 'var(--danger)' : (secondsLeft <= 150 ? 'var(--amber)' : 'var(--primary)');

            if (secondsLeft <= 0) {
                clearInterval(expiryInterval);
                expiryText.textContent = 'Expired';
                boxes.forEach(b => b.disabled = true);
                verifyBtn.disabled = true;
                return;
            }
            secondsLeft--;
        }
        const expiryInterval = setInterval(tickExpiry, 1000);
        tickExpiry();

        // ---- Resend cooldown (separate, short) ----
        const resendBtn = document.getElementById('resendBtn');
        const resendLabel = document.getElementById('resendLabel');
        let resendLeft = 30;

        function tickResend() {
            if (resendLeft <= 0) {
                clearInterval(resendInterval);
                resendBtn.classList.remove('is-disabled');
                resendBtn.classList.add('is-ready');
                resendLabel.textContent = 'Resend OTP';
                return;
            }
            resendLabel.textContent = `Resend in 0:${resendLeft.toString().padStart(2, '0')}`;
            resendLeft--;
        }
        const resendInterval = setInterval(tickResend, 1000);
        tickResend();

        document.addEventListener('click', (e) => {
            if (e.target.closest('#resendBtn') && resendBtn.classList.contains('is-disabled')) {
                e.preventDefault();
            }
        });
    </script>
</body>

</html>