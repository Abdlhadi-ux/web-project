@extends('layouts.app')

@section('title', 'Levitas Gaming — Premium Gaming Builds')

@section('content')

{{-- ═══════════════════ HERO ═══════════════════ --}}
<section id="hero" aria-label="Hero section">
  <div class="hero-bg" aria-hidden="true"></div>
  <div class="hero-grid" aria-hidden="true"></div>
  <div class="orb orb-1" aria-hidden="true"></div>
  <div class="orb orb-2" aria-hidden="true"></div>

  <div class="hero-content">
    <div class="hero-badge" role="status">
      <span class="dot" aria-hidden="true"></span>
      New 2026 Builds Available
    </div>

    <h1 class="hero-title">
      PCs That<br><span class="gradient-text">Defy Gravity</span>
    </h1>

    <p class="hero-sub">
      Custom gaming rigs engineered for those who refuse to be limited. Extreme performance, striking aesthetics — built for champions.
    </p>

    <div class="hero-cta">
      <a href="{{ route('products.index') }}" class="btn-hero primary" id="cta-explore">⚡ Explore Builds</a>
      <a href="#" class="btn-hero outline" id="cta-custom">🔧 Build Your Own</a>
    </div>

    <div class="hero-stats" aria-label="Site statistics">
      <div class="stat">
        <div class="stat-num" id="stat-builds">1200+</div>
        <div class="stat-label">Builds Shipped</div>
      </div>
      <div class="stat">
        <div class="stat-num">4.9★</div>
        <div class="stat-label">Avg. Rating</div>
      </div>
      <div class="stat">
        <div class="stat-num">3yr</div>
        <div class="stat-label">Warranty</div>
      </div>
    </div>
  </div>
</section>

{{-- ═══════════════════ MARQUEE ═══════════════════ --}}
<div class="marquee-section" aria-hidden="true">
  <div class="marquee-track">
    <span class="marquee-item"><span class="icon">⚡</span> RTX 5090 Ready</span>
    <span class="marquee-item"><span class="icon">🧊</span> Custom Water Cooling</span>
    <span class="marquee-item"><span class="icon">🚀</span> AMD Ryzen 9 9950X</span>
    <span class="marquee-item"><span class="icon">💾</span> DDR5 RAM</span>
    <span class="marquee-item"><span class="icon">🎮</span> 240Hz+ Gaming</span>
    <span class="marquee-item"><span class="icon">🛡️</span> 3-Year Warranty</span>
    <span class="marquee-item"><span class="icon">⚡</span> RTX 5090 Ready</span>
    <span class="marquee-item"><span class="icon">🧊</span> Custom Water Cooling</span>
    <span class="marquee-item"><span class="icon">🚀</span> AMD Ryzen 9 9950X</span>
    <span class="marquee-item"><span class="icon">💾</span> DDR5 RAM</span>
    <span class="marquee-item"><span class="icon">🎮</span> 240Hz+ Gaming</span>
    <span class="marquee-item"><span class="icon">🛡️</span> 3-Year Warranty</span>
  </div>
</div>

{{-- ═══════════════════ PRODUCTS ═══════════════════ --}}
<section id="products" aria-labelledby="products-heading">
  <div class="section-header">
    <p class="section-label">Featured Builds</p>
    <h2 class="section-title" id="products-heading">Choose Your Weapon</h2>
    <p class="section-sub">Every rig is hand-assembled, stress-tested, and fine-tuned before it ships to your door.</p>
  </div>

  <div class="filter-bar" role="group" aria-label="Product filters">
    <button class="filter-btn active" id="filter-all"         data-filter="all">All Builds</button>
    <button class="filter-btn"        id="filter-entry"       data-filter="entry">Entry</button>
    <button class="filter-btn"        id="filter-mid-range"   data-filter="mid-range">Mid-Range</button>
    <button class="filter-btn"        id="filter-ultra"       data-filter="ultra">Ultra</button>
    <button class="filter-btn"        id="filter-workstation" data-filter="workstation">Workstation</button>
  </div>

  <div class="products-grid" id="products-grid" role="list" aria-label="Product listings">
    @forelse($products as $product)
      @php
        $cat      = strtolower($product->category->name ?? '');
        $inStock  = $product->stock_quantity;
        $hasOld   = !empty($product->old_price);
        $discount = $product->discount_pct;
        $accentClass = match($cat) {
          'ultra'       => 'accent-cyan',
          'workstation' => 'accent-purple',
          'mid-range'   => 'accent-mixed',
          default       => 'accent-muted',
        };
        $imgSrc = $product->image_url
          ? asset($product->image_url)
          : asset('assets/pc_titan.png');
      @endphp

      <article class="product-card {{ $accentClass }}"
               id="product-card-{{ $product->id }}"
               data-product-id="{{ $product->id }}"
               data-category="{{ $cat }}"
               role="listitem"
               aria-label="{{ $product->model_name }}">

        <div class="card-img-wrap">
          <a href="{{ route('products.index') }}" tabindex="-1" aria-hidden="true">
            <img src="{{ $imgSrc }}"
                 alt="{{ $product->model_name }} gaming PC"
                 loading="lazy" width="400" height="220"
                 onerror="this.src='{{ asset('assets/pc_titan.png') }}'"/>
          </a>

          @if($inStock === 0)
            <span class="card-badge badge-sold" aria-label="Sold Out">Sold Out</span>
          @elseif($inStock <= 3)
            <span class="card-badge badge-hot" aria-label="Almost Gone">Almost Gone</span>
          @elseif($hasOld && $discount)
            <span class="card-badge badge-sale" aria-label="-{{ $discount }}%">-{{ $discount }}%</span>
          @elseif($product->is_featured)
            <span class="card-badge badge-new" aria-label="Featured">Featured</span>
          @endif

          @if($inStock === 0)
            <div class="card-out-of-stock-overlay" aria-hidden="true"><span>Out of Stock</span></div>
          @endif
        </div>

        <div class="card-body">
          <p class="card-category">{{ strtoupper($product->category->name ?? '') }} CLASS</p>
          <h3 class="card-name">
            <a href="{{ route('products.index') }}" class="card-name-link">{{ $product->model_name }}</a>
          </h3>

          <div class="card-specs" aria-label="Specifications">
            @foreach(array_filter([$product->cpu, $product->gpu, $product->ram, $product->storage]) as $spec)
              <span class="spec-chip">{{ $spec }}</span>
            @endforeach
          </div>

          <p class="card-stock {{ $inStock <= 5 ? 'stock-low' : '' }}">
            @if($inStock === 0) ⛔ Out of stock
            @elseif($inStock <= 5) 🔥 Only {{ $inStock }} left!
            @else ✅ In stock ({{ $inStock }})
            @endif
          </p>

          <div class="card-footer">
            <div class="card-price">
              @if($hasOld)
                <span class="price-old" aria-label="Original price">${{ number_format($product->old_price, 2) }}</span>
              @endif
              <span class="price-current" aria-label="Current price">${{ number_format($product->price, 2) }}</span>
            </div>
            @if($inStock === 0)
              <button class="btn-add btn-disabled" id="btn-notify-{{ $product->id }}"
                      onclick="showToast('🔔','We\'ll email you when it\'s back in stock!')"
                      aria-label="Notify me when {{ $product->model_name }} is back in stock">🔔 Notify Me</button>
            @else
              <button class="btn-add" id="btn-cart-{{ $product->id }}"
                      onclick="addToCart({{ $product->id }}, '{{ addslashes($product->model_name) }}')"
                      aria-label="Add {{ $product->model_name }} to cart">🛒 Add</button>
            @endif
          </div>
        </div>
      </article>
    @empty
      <div class="products-empty" role="alert" id="products-empty-msg">
        <span class="empty-icon">🔍</span>
        <p>No builds found. <a href="{{ route('products.index') }}">View all builds</a>.</p>
      </div>
    @endforelse
  </div>
</section>

{{-- ═══════════════════ WHY US ═══════════════════ --}}
<section id="why" aria-labelledby="why-heading">
  <div class="section-header reveal">
    <p class="section-label">Why Levitas Gaming</p>
    <h2 class="section-title" id="why-heading">Built Different</h2>
    <p class="section-sub">We obsess over every component so you can focus on what matters — winning.</p>
  </div>

  <div class="features-grid">
    <div class="feature-card reveal" id="feat-perf">
      <div class="feature-icon">⚡</div>
      <h3 class="feature-title">Max Performance</h3>
      <p class="feature-desc">Only tier-1 components make the cut. Every build is overclocked, stress-tested, and benchmarked before delivery.</p>
    </div>
    <div class="feature-card reveal" id="feat-ship">
      <div class="feature-icon">📦</div>
      <h3 class="feature-title">Safe Shipping</h3>
      <p class="feature-desc">Military-grade packaging with shock-absorption foam. Your rig arrives battle-ready, always.</p>
    </div>
    <div class="feature-card reveal" id="feat-support">
      <div class="feature-icon">🛡️</div>
      <h3 class="feature-title">3-Year Warranty</h3>
      <p class="feature-desc">Full parts and labor coverage. If it breaks — we fix it, free, no questions asked.</p>
    </div>
    <div class="feature-card reveal" id="feat-custom">
      <div class="feature-icon">🎨</div>
      <h3 class="feature-title">Custom Builds</h3>
      <p class="feature-desc">Tell us your vision and budget. Our engineers will craft a machine that's uniquely yours.</p>
    </div>
  </div>
</section>

{{-- ═══════════════════ NEWSLETTER ═══════════════════ --}}
<section id="newsletter" aria-labelledby="newsletter-heading">
  <div class="reveal">
    <p class="section-label">Stay in the Loop</p>
    <h2 class="section-title" id="newsletter-heading">Get Early Access</h2>
    <p class="section-sub" style="margin:0 auto 0">Be first to know about new builds, drops, and exclusive member discounts.</p>
    <form class="newsletter-form" id="newsletter-form" onsubmit="handleNewsletter(event)" novalidate>
      <input type="email" id="email-input" placeholder="your@email.com" autocomplete="email" aria-label="Email address" required />
      <button type="submit" class="btn-hero primary" id="btn-subscribe" style="font-size:0.9rem;padding:0.75rem 1.8rem">🚀 Subscribe</button>
    </form>
  </div>
</section>

@endsection

@section('extra_js')
<script>
// Client-side category filter for server-rendered cards
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const filter = btn.dataset.filter;
    document.querySelectorAll('.product-card').forEach(card => {
      card.style.display = (filter === 'all' || card.dataset.category === filter) ? '' : 'none';
    });
  });
});
// NOTE: addToCart(id, name) is defined in app.js and saves to sessionStorage.
// Do NOT redefine it here — that would break the cart count on the cart button.
</script>
@endsection

