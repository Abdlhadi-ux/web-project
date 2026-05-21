@extends('layouts.app')

@section('title', $pageTitle . ' — Levitas Gaming')
@section('meta_description', 'Browse Levitas Gaming full lineup of custom high-performance gaming builds.')

@section('extra_css')
  <link rel="stylesheet" href="{{ asset('css/products-page.css') }}" />
@endsection

@section('content')

{{-- ── Page Header ── --}}
<header class="page-header" id="page-header">
  <div class="page-header-inner">
    <p class="section-label">Our Lineup</p>
    <h1 class="section-title">
      @if($search !== '')
        Results for <span class="gradient-text">"{{ $search }}"</span>
      @elseif($category !== '')
        <span class="gradient-text">{{ $category }}</span> Builds
      @else
        Choose Your <span class="gradient-text">Weapon</span>
      @endif
    </h1>

    <form class="search-form" id="search-form" method="GET" action="{{ route('products.index') }}" role="search">
      <input type="search" name="search" id="search-input"
             value="{{ $search }}" placeholder="Search by GPU, CPU, model…"
             aria-label="Search products" />
      <button type="submit" class="btn-primary" id="btn-search-submit"><span>Search</span></button>
    </form>
  </div>
</header>

{{-- ── Main Content ── --}}
<main id="main-content">

  {{-- Filter bar --}}
  <nav class="filter-bar" aria-label="Category filters" id="filter-bar">
    @foreach($filterCategories as $cat)
      @php
        $filterValue = $cat === 'All' ? '' : $cat;
        $isActive    = ($filterValue === $category);
        $href        = $filterValue === '' ? route('products.index') : route('products.index', ['category' => $filterValue]);
      @endphp
      <a href="{{ $href }}"
         class="filter-btn {{ $isActive ? 'active' : '' }}"
         id="filter-{{ strtolower(str_replace(['-',' '], '', $cat)) }}"
         aria-current="{{ $isActive ? 'true' : 'false' }}">{{ $cat }}</a>
    @endforeach
  </nav>

  {{-- Result count --}}
  <p class="result-count" id="result-count" aria-live="polite">
    {{ $products->count() }} build{{ $products->count() !== 1 ? 's' : '' }} found
  </p>

  {{-- Product grid --}}
  @if($products->isEmpty())
    <div class="products-empty" role="alert" id="products-empty-msg">
      <span class="empty-icon">🔍</span>
      <p>No builds found. Try a different filter or <a href="{{ route('products.index') }}">view all</a>.</p>
    </div>
  @else
    <div class="products-grid" id="products-grid" role="list" aria-label="Product listings">
      @foreach($products as $product)
        @php
          $cat      = strtolower($product->category->name ?? '');
          $inStock  = $product->stock_quantity;
          $hasOld   = !empty($product->old_price);
          $discount = $product->discount_pct;
          $imgSrc   = $product->image_url ? asset($product->image_url) : asset('assets/pc_titan.png');
          $accentClass = match($cat) {
            'ultra'       => 'accent-cyan',
            'workstation' => 'accent-purple',
            'mid-range'   => 'accent-mixed',
            default       => 'accent-muted',
          };
        @endphp

        <article class="product-card {{ $accentClass }}"
                 id="product-card-{{ $product->id }}"
                 data-product-id="{{ $product->id }}"
                 data-category="{{ $cat }}"
                 role="listitem"
                 aria-label="{{ $product->model_name }}">

          <div class="card-img-wrap">
            <img src="{{ $imgSrc }}" alt="{{ $product->model_name }} gaming PC"
                 loading="lazy" width="400" height="220"
                 onerror="this.src='{{ asset('assets/pc_titan.png') }}'"/>

            @if($inStock === 0)
              <span class="card-badge badge-sold">Sold Out</span>
            @elseif($inStock <= 3)
              <span class="card-badge badge-hot">Almost Gone</span>
            @elseif($hasOld && $discount)
              <span class="card-badge badge-sale">-{{ $discount }}%</span>
            @elseif($product->is_featured)
              <span class="card-badge badge-new">Featured</span>
            @endif

            @if($inStock === 0)
              <div class="card-out-of-stock-overlay" aria-hidden="true"><span>Out of Stock</span></div>
            @endif
          </div>

          <div class="card-body">
            <p class="card-category">{{ strtoupper($product->category->name ?? '') }} CLASS</p>
            <h3 class="card-name">{{ $product->model_name }}</h3>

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
                  <span class="price-old">${{ number_format($product->old_price, 2) }}</span>
                @endif
                <span class="price-current">${{ number_format($product->price, 2) }}</span>
              </div>
              @if($inStock === 0)
                <button class="btn-add btn-disabled" id="btn-notify-{{ $product->id }}"
                        onclick="showToast('🔔','We\'ll notify you when it\'s back!')">🔔 Notify Me</button>
              @else
                <button class="btn-add" id="btn-buy-{{ $product->id }}"
                        onclick="addToCart({{ $product->id }}, '{{ addslashes($product->model_name) }}')">🛒 Buy Now</button>
              @endif
            </div>
          </div>
        </article>
      @endforeach
    </div>
  @endif
</main>

@endsection

@section('extra_js')
<script>
// NOTE: addToCart(id, name) is defined in app.js and uses AJAX to save to DB.
// Do NOT redefine it here.
</script>
@endsection

