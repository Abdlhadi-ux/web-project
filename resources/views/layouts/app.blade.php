<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Levitas Gaming — Premium Gaming Builds')</title>
  <meta name="description" content="@yield('meta_description', 'Levitas Gaming delivers extreme-performance custom gaming PCs. Browse our curated builds and defy gravity.')" />
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🚀</text></svg>" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  @yield('extra_css')
</head>
<body>

{{-- ═══════════════════ NAVBAR ═══════════════════ --}}
<nav id="navbar" role="navigation" aria-label="Main navigation">
  <a href="{{ route('home') }}" class="nav-logo" id="nav-logo" aria-label="Levitas Gaming Home">LEVITAS<span>GAMING</span></a>

  <ul class="nav-links" id="nav-links" role="list">
    <li><a href="{{ route('products.index') }}" id="nav-products">Builds</a></li>
    <li><a href="#why" id="nav-why">Why Us</a></li>
    <li><a href="#" id="nav-custom">Custom</a></li>
    <li><a href="#" id="nav-support">Support</a></li>
    @auth
      @if(auth()->user()->isAdmin())
        <li><a href="{{ route('admin.dashboard') }}" id="nav-admin" style="color:var(--purple);">⚡ Admin</a></li>
      @endif
    @endauth
  </ul>

  <div class="nav-actions">
    <button class="btn-icon" aria-label="Search" id="btn-search">🔍</button>
    <a href="{{ route('cart.index') }}" class="btn-icon cart-badge" aria-label="View Cart" id="btn-cart" style="text-decoration:none;display:inline-flex;align-items:center;gap:0.3rem">
      🛒<span class="badge" id="cart-count">@php
        $scope = auth()->check() ? ['user_id' => auth()->id()] : ['session_id' => session()->getId()];
        echo (int) \App\Models\CartItem::where($scope)->sum('qty');
      @endphp</span>
    </a>
    @auth
      <a href="{{ route('admin.dashboard') }}" class="btn-primary" id="btn-dashboard" style="text-decoration:none"><span>Dashboard</span></a>
    @else
      <a href="{{ route('login') }}" class="btn-primary" id="btn-signin" style="text-decoration:none"><span>Sign In</span></a>
    @endauth
    <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

{{-- ═══════════════════ PAGE CONTENT ═══════════════════ --}}
@yield('content')

{{-- ═══════════════════ FOOTER ═══════════════════ --}}
<footer role="contentinfo">
  <div class="footer-grid">
    <div class="footer-brand">
      <a href="{{ route('home') }}" class="nav-logo">LEVITAS<span>GAMING</span></a>
      <p>Premium custom gaming PCs for those who demand the absolute best. Engineered to defy limits.</p>
    </div>
    <div class="footer-col">
      <h4>Shop</h4>
      <ul role="list">
        <li><a href="{{ route('products.index') }}" id="f-builds">All Builds</a></li>
        <li><a href="#" id="f-custom-pc">Custom PC</a></li>
        <li><a href="#" id="f-upgrade">Upgrades</a></li>
        <li><a href="#" id="f-peripherals">Peripherals</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Support</h4>
      <ul role="list">
        <li><a href="#" id="f-warranty">Warranty</a></li>
        <li><a href="#" id="f-tracking">Order Tracking</a></li>
        <li><a href="#" id="f-faq">FAQ</a></li>
        <li><a href="#" id="f-contact">Contact Us</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Account</h4>
      <ul role="list">
        @auth
          <li><a href="{{ route('admin.dashboard') }}" id="f-dashboard">Dashboard</a></li>
          <li>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
              @csrf
              <button type="submit" style="background:none;border:none;color:inherit;cursor:pointer;padding:0;font:inherit;" id="f-logout">Sign Out</button>
            </form>
          </li>
        @else
          <li><a href="{{ route('login') }}" id="f-login">Sign In</a></li>
          <li><a href="{{ route('register') }}" id="f-register">Create Account</a></li>
        @endauth
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© {{ date('Y') }} Levitas Gaming. All rights reserved.</p>
    <div class="socials" aria-label="Social media links">
      <a href="#" class="social-link" id="social-x" aria-label="X (Twitter)">𝕏</a>
      <a href="#" class="social-link" id="social-ig" aria-label="Instagram">📸</a>
      <a href="#" class="social-link" id="social-yt" aria-label="YouTube">▶</a>
      <a href="#" class="social-link" id="social-dc" aria-label="Discord">💬</a>
    </div>
  </div>
</footer>

{{-- Toast Notification --}}
<div class="toast" id="toast" role="alert" aria-live="polite">
  <span class="toast-icon" id="toast-icon">✅</span>
  <span class="toast-msg" id="toast-msg">Done!</span>
</div>

<script src="{{ asset('js/tilt.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
@yield('extra_js')
</body>
</html>

