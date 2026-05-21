/* ═══════════════════════════════════════════════════════════════
   tilt.js — Levitas Gaming 3D card tilt engine
   Zero dependencies. Works on every .product-card element.
═══════════════════════════════════════════════════════════════ */

const Tilt = (() => {

  // ── Config ────────────────────────────────────────────────────
  const CONFIG = {
    maxTilt:        12,       // max degrees of rotation on each axis
    perspective:    900,      // CSS perspective depth (px)
    scalePeak:      1.04,     // scale factor at max tilt
    glareOpacity:   0.18,     // peak opacity of the specular glare sweep
    glareSize:      65,       // glare ellipse size (% of card)
    resetDuration:  600,      // ms for the ease-back-to-flat transition
    resetEasing:    'cubic-bezier(0.23, 1, 0.32, 1)',
    activeDuration: 80,       // ms transition while actively tilting (snappy)
  };

  // ── Per-card state ────────────────────────────────────────────
  const state = new WeakMap();

  // ── Helpers ───────────────────────────────────────────────────
  function clamp(val, min, max) {
    return Math.min(Math.max(val, min), max);
  }

  /** Inject a glare <div> inside the card if not already present. */
  function ensureGlare(card) {
    if (card.querySelector('.tilt-glare')) return;
    const glare = document.createElement('div');
    glare.className = 'tilt-glare';
    glare.setAttribute('aria-hidden', 'true');
    card.appendChild(glare);
  }

  /** Apply tilt transform + glare position to a card. */
  function applyTilt(card, rx, ry, scale, glareX, glareY) {
    card.style.transform =
      `perspective(${CONFIG.perspective}px) ` +
      `rotateX(${rx}deg) ` +
      `rotateY(${ry}deg) ` +
      `scale3d(${scale},${scale},${scale})`;

    const glare = card.querySelector('.tilt-glare');
    if (!glare) return;

    // Glare moves with the "light source" — opposite of tilt direction
    glare.style.opacity = CONFIG.glareOpacity;
    glare.style.background =
      `radial-gradient(ellipse ${CONFIG.glareSize}% ${CONFIG.glareSize}% ` +
      `at ${glareX}% ${glareY}%, ` +
      `rgba(255,255,255,0.55), transparent)`;
  }

  /** Smoothly reset a card back to flat. */
  function reset(card) {
    card.style.transition =
      `transform ${CONFIG.resetDuration}ms ${CONFIG.resetEasing}, ` +
      `box-shadow ${CONFIG.resetDuration}ms ${CONFIG.resetEasing}`;
    card.style.transform =
      `perspective(${CONFIG.perspective}px) rotateX(0deg) rotateY(0deg) scale3d(1,1,1)`;

    const glare = card.querySelector('.tilt-glare');
    if (glare) glare.style.opacity = '0';

    // Re-enable the float animation after reset settles
    const s = state.get(card);
    if (s?.floatTimeout) clearTimeout(s.floatTimeout);
    const floatTimeout = setTimeout(() => {
      card.style.animation = '';
    }, CONFIG.resetDuration);
    if (s) s.floatTimeout = floatTimeout;
  }

  // ── Event handlers ────────────────────────────────────────────
  function onMouseMove(e) {
    const card = e.currentTarget;
    const rect = card.getBoundingClientRect();

    // Normalise mouse position to [-1, 1] within the card
    const relX = (e.clientX - rect.left)  / rect.width;   // 0→1
    const relY = (e.clientY - rect.top)   / rect.height;  // 0→1
    const normX = (relX - 0.5) * 2;   // -1 → +1  (left → right)
    const normY = (relY - 0.5) * 2;   // -1 → +1  (top  → bottom)

    // rotateX: tilt up when cursor is near top (negative), down near bottom
    const rx = clamp(-normY * CONFIG.maxTilt, -CONFIG.maxTilt, CONFIG.maxTilt);
    // rotateY: tilt right when cursor is right (positive), left when left
    const ry = clamp( normX * CONFIG.maxTilt, -CONFIG.maxTilt, CONFIG.maxTilt);

    // Scale peaks at corners (where normX/normY are highest)
    const distFromCenter = Math.sqrt(normX ** 2 + normY ** 2) / Math.SQRT2;
    const scale = 1 + (CONFIG.scalePeak - 1) * distFromCenter;

    // Glare position — moves in the opposite quadrant to the tilt
    const glareX = clamp((1 - relX) * 100, 10, 90);
    const glareY = clamp((1 - relY) * 100, 10, 90);

    // Snap transition while actively moving
    card.style.transition =
      `transform ${CONFIG.activeDuration}ms linear, ` +
      `box-shadow ${CONFIG.activeDuration}ms linear`;

    applyTilt(card, rx, ry, scale, glareX, glareY);

    // Neon shadow shifts with the tilt for a parallax-depth illusion
    const shadowX = clamp(-ry * 2, -24, 24);
    const shadowY = clamp(-rx * 2, -24, 24);
    card.style.boxShadow =
      `${shadowX}px ${shadowY + 20}px 60px rgba(0,0,0,0.55), ` +
      `0 0 ${30 + distFromCenter * 30}px rgba(0,245,255,0.25), ` +
      `0 0 ${60 + distFromCenter * 40}px rgba(191,0,255,0.12)`;
  }

  function onMouseEnter(card) {
    // Freeze the CSS float animation while tilting
    card.style.animation = 'none';
    ensureGlare(card);
  }

  function onMouseLeave(card) {
    reset(card);
  }

  // Touch support — use first touch point
  function onTouchMove(e) {
    if (e.touches.length !== 1) return;
    e.preventDefault();
    onMouseMove({ currentTarget: e.currentTarget, clientX: e.touches[0].clientX, clientY: e.touches[0].clientY });
  }

  // ── Public API ────────────────────────────────────────────────

  /**
   * Attach tilt to a single card element.
   * Safe to call multiple times — won't double-bind.
   */
  function attachCard(card) {
    if (state.has(card)) return; // already bound

    // Prepare the card for 3-D transforms
    card.style.willChange      = 'transform';
    card.style.transformStyle  = 'preserve-3d';
    card.style.transformOrigin = 'center center';

    const handlers = {
      mousemove:  (e) => onMouseMove(e),
      mouseenter: ()  => onMouseEnter(card),
      mouseleave: ()  => onMouseLeave(card),
      touchmove:  (e) => onTouchMove(e),
      touchend:   ()  => onMouseLeave(card),
    };

    for (const [event, handler] of Object.entries(handlers)) {
      card.addEventListener(event, handler, { passive: event === 'touchmove' ? false : true });
    }

    state.set(card, { handlers, floatTimeout: null });
  }

  /**
   * Remove tilt from a card and restore its original state.
   */
  function detachCard(card) {
    const s = state.get(card);
    if (!s) return;

    for (const [event, handler] of Object.entries(s.handlers)) {
      card.removeEventListener(event, handler);
    }
    clearTimeout(s.floatTimeout);
    card.style.cssText = '';           // wipe inline styles
    card.querySelector('.tilt-glare')?.remove();
    state.delete(card);
  }

  /**
   * Initialise tilt on all matching elements.
   * @param {string} selector  CSS selector (default: '.product-card')
   */
  function init(selector = '.product-card') {
    document.querySelectorAll(selector).forEach(attachCard);
  }

  /**
   * Re-scan the DOM for new cards (call after dynamic renders).
   * @param {string} selector
   */
  function refresh(selector = '.product-card') {
    document.querySelectorAll(selector).forEach(card => {
      if (!state.has(card)) attachCard(card);
    });
  }

  /**
   * Destroy all tilt instances (e.g. on low-power / reduced-motion).
   */
  function destroyAll(selector = '.product-card') {
    document.querySelectorAll(selector).forEach(detachCard);
  }

  return { init, refresh, destroyAll, attachCard, detachCard };

})();

// ── Auto-init with reduced-motion respect ─────────────────────
(function autoInit() {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced) return;  // respect accessibility setting

  // Init once DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Tilt.init());
  } else {
    Tilt.init();
  }

  // Re-init whenever new cards are injected (e.g. JS filter renders)
  const observer = new MutationObserver(() => Tilt.refresh());
  observer.observe(document.body, { childList: true, subtree: true });
})();

