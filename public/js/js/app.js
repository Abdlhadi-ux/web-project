/* ═══════════════════════════════════════════
   Levitas Gaming — app.js
═══════════════════════════════════════════ */

// ── Data ──────────────────────────────────
const PRODUCTS = [
  {
    id: 1,
    name: "TITAN X Pro",
    category: "ultra",
    tier: "🔥",
    badge: { text: "HOT", cls: "badge-hot" },
    img: "assets/pc_titan.png",
    desc: "Our flagship beast. RTX 5090 + Ryzen 9 9950X for unmatched 4K gaming dominance.",
    specs: ["RTX 5090", "Ryzen 9 9950X", "64GB DDR5", "4TB NVMe"],
    priceOld: "$5,299",
    price: "$4,799",
  },
  {
    id: 2,
    name: "PHANTOM Ultra",
    category: "ultra",
    tier: "💜",
    badge: { text: "NEW", cls: "badge-new" },
    img: "assets/pc_phantom.png",
    desc: "Purple-lit precision rig. RTX 5080 powerhouse with full liquid cooling loop.",
    specs: ["RTX 5080", "Ryzen 9 9900X", "32GB DDR5", "2TB NVMe"],
    priceOld: null,
    price: "$3,499",
  },
  {
    id: 3,
    name: "NOVA Creator",
    category: "workstation",
    tier: "⚗️",
    badge: { text: "NEW", cls: "badge-new" },
    img: "assets/pc_nova.png",
    desc: "A dual-purpose powerhouse for creatives and gamers — 3D rendering, streaming, gaming.",
    specs: ["RTX 4090", "Core i9-14900K", "128GB DDR5", "8TB RAID"],
    priceOld: null,
    price: "$5,999",
  },
  {
    id: 4,
    name: "PULSE Mid",
    category: "mid",
    tier: "⚡",
    badge: { text: "SALE", cls: "badge-sale" },
    img: "assets/pc_titan.png",
    desc: "Perfect 1440p gaming at an accessible price. Immaculate build quality, serious fps.",
    specs: ["RTX 4070 Super", "Ryzen 7 7800X3D", "32GB DDR5", "1TB NVMe"],
    priceOld: "$2,199",
    price: "$1,799",
  },
  {
    id: 5,
    name: "ORBIT Entry",
    category: "entry",
    tier: "🌟",
    badge: null,
    img: "assets/pc_phantom.png",
    desc: "Your gateway to high-performance gaming. 1080p+ at max settings, stylish RGB.",
    specs: ["RTX 4060 Ti", "Ryzen 5 7600X", "16GB DDR5", "1TB NVMe"],
    priceOld: null,
    price: "$1,199",
  },
  {
    id: 6,
    name: "ZENITH Elite",
    category: "ultra",
    tier: "🏆",
    badge: { text: "HOT", cls: "badge-hot" },
    img: "assets/pc_nova.png",
    desc: "Liquid-cooled triple-monitor warrior. No compromises, no limits.",
    specs: ["RTX 5090", "Core i9-14900KS", "96GB DDR5", "6TB NVMe"],
    priceOld: "$7,499",
    price: "$6,799",
  },
];

// ── State ─────────────────────────────────
let cart = [];
let activeFilter = "all";

// ── DOM refs ──────────────────────────────
const grid        = document.getElementById("products-grid");
const cartCount   = document.getElementById("cart-count");
const toast       = document.getElementById("toast");
const toastMsg    = document.getElementById("toast-msg");
const toastIcon   = document.getElementById("toast-icon");
const navbar      = document.getElementById("navbar");
const hamburger   = document.getElementById("hamburger");
const navLinks    = document.getElementById("nav-links");

// ── Render Products ───────────────────────
function renderProducts(filter = "all") {
  const filtered = filter === "all" ? PRODUCTS : PRODUCTS.filter(p => p.category === filter);
  grid.innerHTML = "";

  filtered.forEach((p, i) => {
    const card = document.createElement("article");
    card.className = "product-card";
    card.setAttribute("role", "listitem");
    card.setAttribute("aria-label", p.name);
    card.style.animationDelay = `${i * -1.2}s`;

    card.innerHTML = `
      <div class="card-img-wrap">
        <img src="${p.img}" alt="${p.name} gaming PC" loading="lazy" />
        ${p.badge ? `<span class="card-badge ${p.badge.cls}">${p.badge.text}</span>` : ""}
        <span class="card-tier" aria-hidden="true">${p.tier}</span>
      </div>
      <div class="card-body">
        <p class="card-category">${p.category.toUpperCase()} CLASS</p>
        <h3 class="card-name">${p.name}</h3>
        <p class="card-desc">${p.desc}</p>
        <div class="card-specs">
          ${p.specs.map(s => `<span class="spec-chip">${s}</span>`).join("")}
        </div>
        <div class="card-footer">
          <div class="card-price">
            ${p.priceOld ? `<span class="price-old">${p.priceOld}</span>` : ""}
            <span class="price-current">${p.price}</span>
          </div>
          <button class="btn-add" id="add-to-cart-${p.id}" onclick="addToCart(${p.id})" aria-label="Add ${p.name} to cart">
            🛒 Add
          </button>
        </div>
      </div>
    `;
    grid.appendChild(card);
  });

  // Re-trigger reveal observer
  observeReveal();
}

// ── Filter Buttons ────────────────────────
document.querySelectorAll(".filter-btn").forEach(btn => {
  btn.addEventListener("click", () => {
    document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
    btn.classList.add("active");
    activeFilter = btn.dataset.filter;
    renderProducts(activeFilter);
  });
});

// ── Cart ──────────────────────────────────
function addToCart(id) {
  const product = PRODUCTS.find(p => p.id === id);
  if (!product) return;
  cart.push(product);
  cartCount.textContent = cart.length;
  showToast(`✅`, `${product.name} added to cart!`);
  // Animate cart icon
  const cartBtn = document.getElementById("btn-cart");
  if (cartBtn) {
    cartBtn.style.transform = "scale(1.4)";
    setTimeout(() => cartBtn.style.transform = "scale(1)", 300);
  }
}

const cartBtn = document.getElementById("btn-cart");
if (cartBtn) {
  cartBtn.addEventListener("click", () => {
    if (cart.length === 0) {
      showToast("🛒", "Your cart is currently empty.");
    } else {
      showToast("🛒", `You have ${cart.length} item(s) in your cart. Checkout coming soon!`);
    }
  });
}

const searchBtns = document.querySelectorAll("#btn-search, #btn-search-icon");
searchBtns.forEach(btn => {
  btn.addEventListener("click", () => {
    showToast("🔍", "Search functionality coming soon!");
  });
});

// ── Toast ─────────────────────────────────
let toastTimer;
function showToast(icon, msg) {
  toastIcon.textContent = icon;
  toastMsg.textContent = msg;
  toast.classList.add("show");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove("show"), 3000);
}

// ── Newsletter ────────────────────────────
function handleNewsletter(e) {
  e.preventDefault();
  const input = document.getElementById("email-input");
  if (!input.value || !input.value.includes("@")) {
    showToast("⚠️", "Please enter a valid email address.");
    return;
  }
  showToast("🚀", "You're on the list! Welcome to Levitas Gaming.");
  input.value = "";
}

// ── Navbar Scroll ─────────────────────────
window.addEventListener("scroll", () => {
  navbar.classList.toggle("scrolled", window.scrollY > 50);
}, { passive: true });

// ── Hamburger ─────────────────────────────
hamburger.addEventListener("click", () => {
  const isOpen = navLinks.classList.toggle("open");
  hamburger.setAttribute("aria-expanded", isOpen);
});

// Close menu on nav link click
navLinks.querySelectorAll("a").forEach(a => {
  a.addEventListener("click", () => {
    navLinks.classList.remove("open");
    hamburger.setAttribute("aria-expanded", false);
  });
});

// ── Scroll Reveal ─────────────────────────
function observeReveal() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add("visible"), i * 80);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll(".reveal").forEach(el => observer.observe(el));
}

// ── Animated Counter ──────────────────────
function animateCounter(el, target, suffix = "") {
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
      animateCounter(document.querySelector(".stat-num"), 1200, "+");
      statObserver.disconnect();
    }
  });
}, { threshold: 0.5 });

const statBuilds = document.getElementById("stat-builds");
if (statBuilds) statObserver.observe(statBuilds);

// ── Init ──────────────────────────────────
renderProducts();
observeReveal();

