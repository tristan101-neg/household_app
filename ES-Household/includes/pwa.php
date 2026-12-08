<?php
/**
 * includes/pwa.php
 * Makes the registry installable as an app (PWA).
 * Included by includes/navbar.php (all admin pages) and login.php.
 *
 * Any element with class "js-install-app" is shown only when the app can be
 * installed, and installs it when clicked. Elements with "js-install-ios"
 * are shown only on iPhone/iPad Safari (which has no install prompt).
 */
if (defined('ESH_PWA_INCLUDED')) return;
define('ESH_PWA_INCLUDED', true);
?>
<link rel="manifest" href="/manifest.webmanifest">
<meta name="theme-color" content="#f11616">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="ES Household">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="application-name" content="ES Household">
<link rel="apple-touch-icon" href="/assets/pwa/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/pwa/favicon-32.png">

<style>
.js-install-app, .js-install-ios { display: none !important; }
html.can-install .js-install-app { display: flex !important; }
html.is-ios-browser .js-install-ios { display: flex !important; }

/* Running as an installed app */
@media (display-mode: standalone) {
    html, body { overscroll-behavior-y: none; }
    body { -webkit-tap-highlight-color: transparent; }
}

/* iOS "Add to Home Screen" how-to sheet */
.ios-install-sheet { position: fixed; inset: 0; z-index: 1000001; background: rgba(0,0,0,.45); display: none; align-items: flex-end; justify-content: center; }
.ios-install-sheet.open { display: flex; }
.ios-install-card { width: 100%; max-width: 480px; background: #fff; padding: 22px 20px calc(22px + env(safe-area-inset-bottom)); font-family: 'Inter', -apple-system, 'Segoe UI', Arial, sans-serif; color: #1e1e1e; }
.ios-install-card h3 { font-size: 1.05rem; font-weight: 700; text-transform: uppercase; margin: 0 0 14px; }
.ios-install-card ol { margin: 0 0 18px; padding-left: 20px; line-height: 1.9; font-size: .95rem; }
.ios-install-card button { width: 100%; height: 46px; border: 1px solid #1e1e1e; background: #fff; font: 600 .9rem inherit; text-transform: uppercase; letter-spacing: .03em; }
</style>

<script>
(function () {
    var root = document.documentElement;
    var deferredPrompt = null;

    var standalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    if (standalone) root.classList.add('is-app');

    var ua = navigator.userAgent;
    var isIOS = /iPad|iPhone|iPod/.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    if (isIOS && !standalone) root.classList.add('is-ios-browser');

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function (e) {
                console.warn('Service worker not registered:', e);
            });
        });
    }

    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredPrompt = e;
        root.classList.add('can-install');
    });

    window.addEventListener('appinstalled', function () {
        deferredPrompt = null;
        root.classList.remove('can-install');
    });

    window.eshInstallApp = function () {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        deferredPrompt.userChoice.finally(function () {
            deferredPrompt = null;
            root.classList.remove('can-install');
        });
    };

    window.eshShowIosInstall = function () {
        var sheet = document.getElementById('iosInstallSheet');
        if (!sheet) {
            sheet = document.createElement('div');
            sheet.id = 'iosInstallSheet';
            sheet.className = 'ios-install-sheet';
            sheet.innerHTML =
                '<div class="ios-install-card" role="dialog" aria-modal="true" aria-label="Install app">' +
                '<h3>Install ES Household</h3>' +
                '<ol><li>Tap the <b>Share</b> button in Safari.</li>' +
                '<li>Choose <b>Add to Home Screen</b>.</li>' +
                '<li>Tap <b>Add</b>.</li></ol>' +
                '<button type="button">Got it</button></div>';
            sheet.addEventListener('click', function (ev) {
                if (ev.target === sheet || ev.target.tagName === 'BUTTON') sheet.classList.remove('open');
            });
            document.body.appendChild(sheet);
        }
        sheet.classList.add('open');
    };

    document.addEventListener('click', function (ev) {
        var a = ev.target.closest && ev.target.closest('.js-install-app, .js-install-ios');
        if (!a) return;
        ev.preventDefault();
        var drawer = document.getElementById('navDrawer');
        if (drawer && window.bootstrap && bootstrap.Offcanvas.getInstance(drawer)) bootstrap.Offcanvas.getInstance(drawer).hide();
        if (a.classList.contains('js-install-ios')) window.eshShowIosInstall();
        else window.eshInstallApp();
    });
})();
</script>
