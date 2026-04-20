(function () {
  var LS_INSTALLED = 'nia_pwa_installed';
  var LS_DISMISSED = 'nia_pwa_install_dismissed';

  /** Vista previa: ?nia_pwa_demo=1 | chrome | ios | fallback (o ?nia_pwa_demo sin valor = chrome). */
  function getDemoMode() {
    try {
      var q = new URLSearchParams(window.location.search);
      if (!q.has('nia_pwa_demo')) return null;
      var v = (q.get('nia_pwa_demo') || '').toLowerCase();
      if (v === '' || v === '1' || v === 'chrome') return 'chrome';
      if (v === 'ios') return 'ios';
      if (v === 'fallback') return 'fallback';
      return 'chrome';
    } catch (e) {}
    return null;
  }

  var demoMode = getDemoMode();

  var deferredPrompt = null;
  var bar = null;
  var chromeBlock = null;
  var iosBlock = null;
  var fallbackBlock = null;

  window.__niaConsumeBip = function (e) {
    deferredPrompt = e;
    if (bar && !alreadyAnswered()) showChromeUI();
  };

  function isStandalone() {
    return (
      window.matchMedia('(display-mode: standalone)').matches ||
      window.matchMedia('(display-mode: fullscreen)').matches ||
      (typeof navigator.standalone === 'boolean' && navigator.standalone)
    );
  }

  function alreadyAnswered() {
    if (demoMode) return false;
    return localStorage.getItem(LS_INSTALLED) === '1' || localStorage.getItem(LS_DISMISSED) === '1';
  }

  function hideBar() {
    if (!bar) return;
    bar.setAttribute('hidden', '');
    bar.setAttribute('aria-hidden', 'true');
  }

  function showBar() {
    if (!bar) return;
    bar.removeAttribute('hidden');
    bar.setAttribute('aria-hidden', 'false');
  }

  function showChromeUI() {
    if (fallbackBlock) fallbackBlock.setAttribute('hidden', '');
    if (chromeBlock) chromeBlock.removeAttribute('hidden');
    if (iosBlock) iosBlock.setAttribute('hidden', '');
    showBar();
  }

  function showIosUI() {
    if (fallbackBlock) fallbackBlock.setAttribute('hidden', '');
    if (chromeBlock) chromeBlock.setAttribute('hidden', '');
    if (iosBlock) iosBlock.removeAttribute('hidden');
    showBar();
  }

  function showFallbackUI() {
    if (chromeBlock) chromeBlock.setAttribute('hidden', '');
    if (iosBlock) iosBlock.setAttribute('hidden', '');
    if (fallbackBlock) fallbackBlock.removeAttribute('hidden');
    showBar();
  }

  bar = document.getElementById('nia-pwa-install-bar');
  if (!bar) {
    delete window.__niaConsumeBip;
    return;
  }

  chromeBlock = bar.querySelector('.nia-pwa-install-chrome');
  iosBlock = bar.querySelector('.nia-pwa-install-ios');
  fallbackBlock = bar.querySelector('.nia-pwa-install-fallback');

  if (isStandalone() && !demoMode) {
    try {
      localStorage.setItem(LS_INSTALLED, '1');
    } catch (e) {}
    hideBar();
    delete window.__niaConsumeBip;
    return;
  }

  if (alreadyAnswered()) {
    hideBar();
    delete window.__niaConsumeBip;
    return;
  }

  if (demoMode && chromeBlock) {
    var hint = document.getElementById('nia-pwa-demo-hint');
    if (!hint) {
      hint = document.createElement('p');
      hint.id = 'nia-pwa-demo-hint';
      hint.className = 'small mb-2 opacity-75';
      hint.style.marginBottom = '0.35rem';
      hint.textContent =
        'Modo vista previa (parámetro nia_pwa_demo). "Ahora no" solo oculta hasta recargar sin el parámetro.';
      chromeBlock.insertBefore(hint, chromeBlock.firstChild);
    }
  }

  if (window.__niaDeferredBIP) {
    deferredPrompt = window.__niaDeferredBIP;
    window.__niaDeferredBIP = null;
    if (!alreadyAnswered()) showChromeUI();
  }

  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function () {});
  }

  function isLikelyIOSSafari() {
    var ua = navigator.userAgent || '';
    var iOS = /iPad|iPhone|iPod/.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    var webkit = /WebKit/.test(ua);
    var noOther = !/CriOS|FxiOS|EdgiOS/.test(ua);
    return iOS && webkit && noOther;
  }

  function isChromiumDesktop() {
    var ua = navigator.userAgent || '';
    if (/Android|iPhone|iPad|iPod/i.test(ua)) return false;
    if (!/Chrome|Chromium|Edg\//.test(ua)) return false;
    if (/Brave/i.test(ua)) return true;
    if (/Edg\//.test(ua)) return true;
    if (/Chrome/.test(ua) && /Google Inc/.test(navigator.vendor || '')) return true;
    if (/Chromium/.test(ua)) return true;
    return false;
  }

  if (demoMode) {
    window.setTimeout(function () {
      if (demoMode === 'ios') showIosUI();
      else if (demoMode === 'fallback') showFallbackUI();
      else showChromeUI();
    }, 400);
  } else {
    window.setTimeout(function () {
      if (alreadyAnswered() || isStandalone()) return;
      if (deferredPrompt) return;
      if (isLikelyIOSSafari()) showIosUI();
    }, 1800);

    window.setTimeout(function () {
      if (alreadyAnswered() || isStandalone()) return;
      if (deferredPrompt) return;
      if (isLikelyIOSSafari()) return;
      if (fallbackBlock && isChromiumDesktop()) showFallbackUI();
    }, 5000);
  }

  var btnInstall = bar.querySelector('[data-pwa-install]');
  var btnDismiss = bar.querySelector('[data-pwa-dismiss]');
  var btnIosOk = bar.querySelector('[data-pwa-ios-ok]');
  var btnFallbackOk = bar.querySelector('[data-pwa-fallback-ok]');

  function dismissChoice() {
    if (demoMode) {
      hideBar();
      return;
    }
    try {
      localStorage.setItem(LS_DISMISSED, '1');
    } catch (e) {}
    hideBar();
  }

  if (btnDismiss) btnDismiss.addEventListener('click', dismissChoice);
  if (btnIosOk) btnIosOk.addEventListener('click', dismissChoice);
  if (btnFallbackOk) btnFallbackOk.addEventListener('click', dismissChoice);

  if (btnInstall) {
    btnInstall.addEventListener('click', function () {
      if (!deferredPrompt) {
        if (demoMode) {
          window.alert(
            'En vista previa no hay diálogo del navegador. Con instalación real, aquí aparecería el mensaje de Chrome. Quita nia_pwa_demo de la URL para probar el flujo normal.'
          );
        }
        return;
      }
      var promptEvent = deferredPrompt;
      deferredPrompt = null;
      promptEvent.prompt();
      promptEvent.userChoice.then(function (choice) {
        try {
          if (choice.outcome === 'accepted') localStorage.setItem(LS_INSTALLED, '1');
          else localStorage.setItem(LS_DISMISSED, '1');
        } catch (e) {}
        hideBar();
      });
    });
  }

  window.addEventListener('appinstalled', function () {
    try {
      localStorage.setItem(LS_INSTALLED, '1');
    } catch (e) {}
    hideBar();
    deferredPrompt = null;
  });
})();
