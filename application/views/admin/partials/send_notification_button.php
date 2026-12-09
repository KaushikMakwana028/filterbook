<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$notifEntityType = isset($notif_entity_type) ? trim((string) $notif_entity_type) : '';
$notifEntityId   = isset($notif_entity_id) ? (int) $notif_entity_id : 0;
$notifEndpoint   = site_url('admin/dashboard/send_detail_notification');
?>
<?php if ($notifEntityType !== '' && $notifEntityId > 0): ?>
<button type="button"
        class="fb-notify-btn"
        data-entity-type="<?= htmlspecialchars($notifEntityType) ?>"
        data-entity-id="<?= $notifEntityId ?>"
        data-endpoint="<?= htmlspecialchars($notifEndpoint) ?>"
        onclick="window.fbSendDetailNotification(this)">
    <i class="bi bi-bell-fill"></i>
    <span class="fb-notify-label">Send Notification</span>
</button>

<?php if (!defined('FB_NOTIFY_BTN_ASSETS')): define('FB_NOTIFY_BTN_ASSETS', true); ?>
<style>
    .fb-notify-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #0284c7 0%, #0a9bf5 100%);
        color: #ffffff !important;
        border: 1px solid rgba(2, 132, 199, 0.35);
        border-radius: 12px;
        padding: 9px 18px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        box-shadow: 0 3px 10px rgba(10, 155, 245, 0.22);
        font-family: inherit;
        white-space: nowrap;
    }
    .fb-notify-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(10, 155, 245, 0.3);
        filter: brightness(1.04);
    }
    .fb-notify-btn:disabled {
        opacity: 0.7;
        cursor: wait;
    }
    #fb-notify-toast-stack {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 99999;
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-width: 340px;
        pointer-events: none;
    }
    .fb-notify-toast {
        pointer-events: auto;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        color: #ffffff;
        background: #0f172a;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }
    .fb-notify-toast.ok { background: #047857; }
    .fb-notify-toast.warn { background: #b45309; }
    .fb-notify-toast.err { background: #b91c1c; }
</style>
<script>
(function () {
    if (window.fbSendDetailNotification) return;
    var clickCounter = 0;

    function showToast(msg, kind) {
        var stack = document.getElementById('fb-notify-toast-stack');
        if (!stack) {
            stack = document.createElement('div');
            stack.id = 'fb-notify-toast-stack';
            document.body.appendChild(stack);
        }
        var el = document.createElement('div');
        el.className = 'fb-notify-toast ' + (kind || 'ok');
        el.textContent = msg;
        stack.appendChild(el);
        setTimeout(function () {
            if (el && el.parentNode) el.parentNode.removeChild(el);
        }, 3500);
    }

    window.fbSendDetailNotification = function (btn) {
        if (!btn || btn.disabled) return;
        var entityType = btn.getAttribute('data-entity-type');
        var entityId = parseInt(btn.getAttribute('data-entity-id') || '0', 10);
        var endpoint = btn.getAttribute('data-endpoint');
        var labelEl = btn.querySelector('.fb-notify-label');
        var origText = labelEl ? labelEl.textContent : 'Send Notification';

        btn.disabled = true;
        if (labelEl) labelEl.textContent = 'Sending...';

        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                entity_type: entityType,
                entity_id: entityId
            })
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            clickCounter += 1;
            if (res && res.status) {
                var okPush = (res.sent_count || 0) > 0;
                showToast(
                    '#' + clickCounter + ' • ' + (res.message || 'Notification sent!') + (res.sent_at ? ' (' + res.sent_at + ')' : ''),
                    okPush ? 'ok' : 'warn'
                );
            } else {
                showToast((res && res.message) ? res.message : 'Unable to send notification.', 'err');
            }
        })
        .catch(function (err) {
            showToast('Request failed: ' + (err && err.message ? err.message : 'network error'), 'err');
        })
        .finally(function () {
            btn.disabled = false;
            if (labelEl) labelEl.textContent = origText;
        });
    };
})();
</script>
<?php endif; ?>
<?php endif; ?>
