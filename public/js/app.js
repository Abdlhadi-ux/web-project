/* ═══════════════════════════════════════════
   Levitas Gaming — app.js
═══════════════════════════════════════════ */

// ── DOM refs ──────────────────────────────
const cartCount = document.getElementById('cart-count');
const toast     = document.getElementById('toast');
const toastMsg  = document.getElementById('toast-msg');
const toastIcon = document.getElementById('toast-icon');
const navbar    = document.getElementById('navbar');
const hamburger = document.getElementById('hamburger');
const navLinks  = document.getElementById('nav-links');
const cartBtn   = document.getElementById('btn-cart');

// ── CSRF token (needed for POST requests) ─
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

// ── Toast ─────────────────────────────────
let toastTimer;
function showToast(icon, msg) {
  if (!toast || !toastIcon || !toastMsg) return;
  toastIcon.textContent = icon;
  toastMsg.textContent  = msg;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
}

// ── Cart — addToCart ──────────────────────
// Called from Blade template: addToCart(id, name)
// Sends a POST to the Laravel CartController via fetch (AJAX).
function addToCart(id, name) {
  fetch('/cart/add', {
    method: 'POST',
    credentials: 'same-origin',        // ← sends the session cookie
    headers: {
      'Content-Type': 'application/json',
      'Accept':       'application/json',
      'X-CSRF-TOKEN': csrfToken,
    },
    body: JSON.stringify({ product_id: id }),
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      if (cartCount) cartCount.textContent = data.count;
      showToast('✅', name + ' added to cart!');
      
      // Redirect to cart page so user can "see it after" adding
      setTimeout(() => {
        window.location.href = '/cart';
      }, 500); // 500ms delay to let the user see the success toast briefly
      
      if (cartBtn) {
        cartBtn.style.transform = 'scale(1.4)';
        setTimeout(() => cartBtn.style.transform = 'scale(1)', 300);
      }
    } else {
      showToast('❌', 'Could not add item. Please try again.');
    }
  })
  .catch(() => showToast('❌', 'Network error. Please check your connection.'));
}

// ── Search ────────────────────────────────
document.querySelectorAll('#btn-search, #btn-search-icon').forEach(btn => {
  btn.addEventListener('click', () => {
    showToast('🔍', 'Search functionality coming soon!');
  });
});

// ── Newsletter ────────────────────────────
function handleNewsletter(e) {
  e.preventDefault();
  const input = document.getElementById('email-input');
  if (!input || !input.value || !input.value.includes('@')) {
    showToast('⚠️', 'Please enter a valid email address.');
    return;
  }
  showToast('🚀', "You're on the list! Welcome to Levitas Gaming.");
  input.value = '';
}

// ── Navbar Scroll ─────────────────────────
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
  }, { passive: true });
}

// ── Hamburger ─────────────────────────────
if (hamburger && navLinks) {
  hamburger.addEventListener('click', () => {
    const isOpen = navLinks.classList.toggle('open');
    hamburger.setAttribute('aria-expanded', isOpen);
  });

  navLinks.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => {
      navLinks.classList.remove('open');
      hamburger.setAttribute('aria-expanded', false);
    });
  });
}

// ── Scroll Reveal ─────────────────────────
function observeReveal() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('visible'), i * 80);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
}

// ── Animated Counter ──────────────────────
function animateCounter(el, target, suffix = '') {
  let start = 0;
  const duration = 1800;
  const step = (timestamp) => {
    if (!start) start = timestamp;
    const progress = Math.min((timestamp - start) / duration, 1);
    const ease = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.floor(ease * target) + suffix;
    if (progress < 1) requestAnimationFrame(step);
  };
  requestAnimationFrame(step);
}

const statObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const el = document.querySelector('.stat-num');
      if (el) animateCounter(el, 1200, '+');
      statObserver.disconnect();
    }
  });
}, { threshold: 0.5 });

const statBuilds = document.getElementById('stat-builds');
if (statBuilds) statObserver.observe(statBuilds);

// ── Init ──────────────────────────────────
// Products are server-rendered by Blade/PHP from the real database.
observeReveal();
