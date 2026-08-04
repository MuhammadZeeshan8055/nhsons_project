/**
 * Simple order notification helper — sound + browser alert + in-page toast.
 */
var OrderNotify = (function () {
    var muted = localStorage.getItem('orderNotifyMuted') === '1';

    function playSound() {
        if (muted) return;
        try {
            var ctx = new (window.AudioContext || window.webkitAudioContext)();
            [0, 0.25].forEach(function (delay) {
                var osc = ctx.createOscillator();
                var gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.value = 880;
                gain.gain.setValueAtTime(0.25, ctx.currentTime + delay);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + delay + 0.35);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(ctx.currentTime + delay);
                osc.stop(ctx.currentTime + delay + 0.35);
            });
        } catch (e) { /* ignore */ }
    }

    function showDesktop(title, body, url) {
        if (muted || !('Notification' in window) || Notification.permission !== 'granted') return;
        var n = new Notification(title, { body: body, icon: '/assets/img/nh_logo.png' });
        if (url) {
            n.onclick = function () { window.focus(); window.location.href = url; n.close(); };
        }
    }

    function showToast(title, text) {
        if (typeof swal === 'function') {
            swal({ title: title, text: text, type: 'info', timer: 6000, showConfirmButton: false });
        }
    }

    function alert(title, body, url) {
        playSound();
        showToast(title, body);
        showDesktop(title, body, url);
    }

    function requestPermission() {
        if (!('Notification' in window)) return;
        if (Notification.permission === 'default') {
            Notification.requestPermission();
        }
    }

    function setMuted(value) {
        muted = value;
        localStorage.setItem('orderNotifyMuted', value ? '1' : '0');
        updateBellIcon();
    }

    function isMuted() { return muted; }

    function updateBellIcon() {
        var $icon = $('#order-notify-bell');
        if (!$icon.length) return;
        $icon.removeClass('fa-bell fa-bell-slash text-muted');
        if (muted) {
            $icon.addClass('fa-bell-slash text-muted');
        } else {
            $icon.addClass('fa-bell');
        }
    }

    function bindToggle() {
        $('#order-notify-toggle').on('click', function (e) {
            e.preventDefault();
            if (isMuted()) {
                setMuted(false);
                requestPermission();
            } else {
                setMuted(true);
            }
        });
        updateBellIcon();
    }

    return {
        alert: alert,
        playSound: playSound,
        requestPermission: requestPermission,
        setMuted: setMuted,
        isMuted: isMuted,
        bindToggle: bindToggle
    };
})();
