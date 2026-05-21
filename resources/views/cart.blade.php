@extends('layouts.app')

@section('title', 'Your Cart — Levitas Gaming')
@section('meta_description', 'Review your selected Levitas Gaming builds and proceed to checkout.')

@section('extra_css')
<style>
/* ── Cart Page ─────────────────────────────────────────── */
.cart-wrap {
  min-height: 70vh;
  padding: 6rem 2rem 4rem;
  max-width: 1100px;
  margin: 0 auto;
}

.cart-heading {
  font-size: clamp(1.8rem, 4vw, 2.8rem);
  font-weight: 800;
  background: linear-gradient(135deg, #00f5ff, #bf5fff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: 0.3rem;
}
.cart-sub { color: var(--muted); margin-bottom: 2.5rem; }

/* ── Empty State ───────────────────────────────────────── */
.cart-empty {
  text-align: center;
  padding: 5rem 2rem;
}
.cart-empty-icon { font-size: 5rem; margin-bottom: 1rem; display: block; }
.cart-empty h2 { font-size: 1.6rem; font-weight: 700; margin-bottom: 0.6rem; }
.cart-empty p { color: var(--muted); margin-bottom: 2rem; }

/* ── Layout ────────────────────────────────────────────── */
.cart-layout {
  display: grid;
  grid-template-columns: 1fr 340px;
  gap: 2rem;
  align-items: start;
}
@media (max-width: 820px) {
  .cart-layout { grid-template-columns: 1fr; }
}

/* ── Cart Items ────────────────────────────────────────── */
.cart-items { display: flex; flex-direction: column; gap: 1.2rem; }

.cart-item {
  display: grid;
  grid-template-columns: 100px 1fr auto;
  gap: 1.2rem;
  align-items: center;
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 16px;
  padding: 1.2rem;
  transition: border-color 0.2s;
}
.cart-item:hover { border-color: rgba(0,245,255,0.25); }

.cart-item-img {
  width: 100px;
  height: 70px;
  object-fit: cover;
  border-radius: 10px;
  background: rgba(255,255,255,0.05);
}

.cart-item-info { min-width: 0; }
.cart-item-cat  { font-size: 0.7rem; color: var(--cyan); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.25rem; }
.cart-item-name { font-size: 1rem; font-weight: 700; margin-bottom: 0.4rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cart-item-price { font-size: 0.9rem; color: var(--muted); }

.cart-item-actions { display: flex; flex-direction: column; align-items: flex-end; gap: 0.7rem; }
.cart-item-subtotal { font-size: 1.1rem; font-weight: 800; color: var(--cyan); white-space: nowrap; }

.qty-form { display: flex; align-items: center; gap: 0.4rem; }
.qty-input {
  width: 52px;
  padding: 0.3rem 0.4rem;
  text-align: center;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.12);
  border-radius: 8px;
  color: #fff;
  font-size: 0.9rem;
}
.qty-btn {
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.1);
  color: #fff;
  width: 28px; height: 28px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 1rem;
  line-height: 1;
  transition: background 0.2s;
}
.qty-btn:hover { background: rgba(0,245,255,0.15); }

.btn-remove {
  background: none;
  border: 1px solid rgba(255,80,80,0.3);
  color: #ff6b6b;
  padding: 0.3rem 0.75rem;
  border-radius: 8px;
  font-size: 0.78rem;
  cursor: pointer;
  transition: all 0.2s;
}
.btn-remove:hover { background: rgba(255,80,80,0.12); border-color: #ff6b6b; }

/* ── Order Summary ─────────────────────────────────────── */
.cart-summary {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 20px;
  padding: 1.8rem;
  position: sticky;
  top: 6rem;
}
.summary-title {
  font-size: 1.1rem;
  font-weight: 700;
  margin-bottom: 1.4rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}
.summary-row {
  display: flex;
  justify-content: space-between;
  font-size: 0.9rem;
  color: var(--muted);
  margin-bottom: 0.7rem;
}
.summary-row.total {
  font-size: 1.15rem;
  font-weight: 800;
  color: #fff;
  margin-top: 1.2rem;
  padding-top: 1rem;
  border-top: 1px solid rgba(255,255,255,0.08);
}
.summary-row.total span:last-child { color: var(--cyan); }

.btn-checkout {
  display: block;
  width: 100%;
  margin-top: 1.4rem;
  padding: 0.9rem;
  background: linear-gradient(135deg, #00f5ff, #bf5fff);
  color: #0a0a0f;
  font-weight: 800;
  font-size: 1rem;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  text-align: center;
  text-decoration: none;
  transition: opacity 0.2s, transform 0.2s;
}
.btn-checkout:hover { opacity: 0.9; transform: translateY(-1px); }

.btn-clear-cart {
  display: block;
  width: 100%;
  margin-top: 0.8rem;
  padding: 0.65rem;
  background: rgba(255,80,80,0.08);
  border: 1px solid rgba(255,80,80,0.25);
  color: #ff6b6b;
  font-size: 0.85rem;
  font-weight: 600;
  border-radius: 10px;
  cursor: pointer;
  text-align: center;
  transition: all 0.2s;
}
.btn-clear-cart:hover { background: rgba(255,80,80,0.18); }

/* ── Flash ─────────────────────────────────────────────── */
.cart-flash {
  background: rgba(0,200,150,0.12);
  border: 1px solid rgba(0,200,150,0.3);
  color: #00c896;
  border-radius: 10px;
  padding: 0.75rem 1rem;
  margin-bottom: 1.4rem;
  font-size: 0.9rem;
}
</style>
@endsection

@section('content')
<div class="cart-wrap">

  <h1 class="cart-heading">🛒 Your Cart</h1>
  <p class="cart-sub">{{ count($items) }} item{{ count($items) !== 1 ? 's' : '' }} selected</p>

  @if(session('success'))
    <div class="cart-flash">✅ {{ session('success') }}</div>
  @endif

  @if(count($items) === 0)
    {{-- Empty State --}}
    <div class="cart-empty">
      <span class="cart-empty-icon">🛒</span>
      <h2>Your cart is empty</h2>
      <p>Looks like you haven't added any builds yet.</p>
      <a href="{{ route('products.index') }}" class="btn-hero primary" id="btn-shop-now">⚡ Browse Builds</a>
    </div>

  @else
    <div class="cart-layout">

      {{-- ── Cart Items ── --}}
      <div class="cart-items" id="cart-items-list">
        @foreach($items as $item)
          @php
            $product = $item['product'];
            $imgSrc  = $product->image_url ? asset($product->image_url) : asset('assets/pc_titan.png');
          @endphp
          <div class="cart-item" id="cart-item-{{ $product->id }}">

            <img src="{{ $imgSrc }}"
                 alt="{{ $product->model_name }}"
                 class="cart-item-img"
                 onerror="this.src='{{ asset('assets/pc_titan.png') }}'"/>

            <div class="cart-item-info">
              <p class="cart-item-cat">{{ strtoupper($product->category->name ?? '') }} CLASS</p>
              <p class="cart-item-name">{{ $product->model_name }}</p>
              <p class="cart-item-price">${{ number_format($product->price, 2) }} each</p>
            </div>

            <div class="cart-item-actions">
              <span class="cart-item-subtotal">${{ number_format($item['subtotal'], 2) }}</span>

              {{-- Quantity form --}}
              <form method="POST" action="{{ route('cart.update', $product->id) }}" class="qty-form">
                @csrf @method('PATCH')
                <button type="submit" name="qty" value="{{ max(1, $item['qty'] - 1) }}" class="qty-btn" aria-label="Decrease">−</button>
                <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="99"
                       class="qty-input" aria-label="Quantity"
                       onchange="this.form.submit()"/>
                <button type="submit" name="qty" value="{{ $item['qty'] + 1 }}" class="qty-btn" aria-label="Increase">+</button>
              </form>

              {{-- Remove --}}
              <form method="POST" action="{{ route('cart.remove', $product->id) }}">
                @csrf @method('DELETE')
                <button type="submit" class="btn-remove" aria-label="Remove {{ $product->model_name }}">🗑 Remove</button>
              </form>
            </div>

          </div>
        @endforeach
      </div>

      {{-- ── Order Summary ── --}}
      <aside class="cart-summary" aria-label="Order summary">
        <h2 class="summary-title">📋 Order Summary</h2>

        @foreach($items as $item)
          <div class="summary-row">
            <span>{{ $item['product']->model_name }} ×{{ $item['qty'] }}</span>
            <span>${{ number_format($item['subtotal'], 2) }}</span>
          </div>
        @endforeach

        <div class="summary-row">
          <span>Shipping</span>
          <span style="color:#00c896">Free 🚚</span>
        </div>

        <div class="summary-row total">
          <span>Total</span>
          <span>${{ number_format($total, 2) }}</span>
        </div>

        <button class="btn-checkout" id="btn-checkout"
                onclick="showToast('🚀', 'Checkout coming soon! We\'ll notify you.')">
          🚀 Proceed to Checkout
        </button>

        <form method="POST" action="{{ route('cart.clear') }}">
          @csrf
          <button type="submit" class="btn-clear-cart" id="btn-clear-cart">🗑 Clear Cart</button>
        </form>

        <a href="{{ route('products.index') }}" style="display:block;text-align:center;margin-top:1rem;font-size:0.85rem;color:var(--muted);">
          ← Continue Shopping
        </a>
      </aside>

    </div>
  @endif
</div>
@endsection
