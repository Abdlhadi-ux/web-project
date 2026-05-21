<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard — Levitas Gaming</title>
  <meta name="robots" content="noindex, nofollow"/>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}"/>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}"/>
</head>
<body class="admin-body">

{{-- ── Top Nav ── --}}
<nav class="admin-nav" id="admin-navbar">
  <a href="{{ route('home') }}" class="nav-logo">LEVITAS<span>GAMING</span></a>
  <div class="admin-nav-right">
    <span class="admin-who">👤 {{ auth()->user()->username }}</span>
    <span class="role-chip">⚡ ADMIN</span>
    <a href="{{ route('products.index') }}" class="btn-outline-sm" id="link-store">View Store</a>
    <form method="POST" action="{{ route('logout') }}" style="display:inline">
      @csrf
      <button type="submit" class="btn-outline-sm danger" id="link-logout">Sign Out</button>
    </form>
  </div>
</nav>

<div class="admin-wrap">

  {{-- ── Page Heading + KPIs ── --}}
  <div class="admin-page-header">
    <div>
      <p class="section-label">Control Panel</p>
      <h1 class="section-title">Admin Dashboard</h1>
    </div>
    <div class="kpi-row">
      <div class="kpi" id="kpi-total">
        <span class="kpi-val">{{ $products->count() }}</span>
        <span class="kpi-lbl">Products</span>
      </div>
      <div class="kpi kpi-warn" id="kpi-low">
        <span class="kpi-val">{{ $products->filter(fn($p) => $p->stock_quantity <= 5)->count() }}</span>
        <span class="kpi-lbl">Low Stock</span>
      </div>
    </div>
  </div>

  {{-- ── Flash Messages ── --}}
  @if(session('success'))
    <div class="flash flash--success" id="flash-msg" role="alert">
      ✅ {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="flash flash--error" id="flash-msg-err" role="alert">
      ⚠️ {{ session('error') }}
    </div>
  @endif

  {{-- ════════════════ SECTION 1 — ADD PRODUCT ════════════════ --}}
  <section class="admin-section" id="section-add">
    <button class="section-toggle" id="toggle-add" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" aria-controls="add-form-body">
      <span>➕ Add New Product</span>
      <span class="toggle-icon">{{ $errors->any() ? '▾' : '▸' }}</span>
    </button>

    <div class="section-body" id="add-form-body" style="{{ $errors->any() ? '' : 'display:none' }}">

      @if($errors->any())
        <div class="flash flash--error" role="alert" id="add-errors">
          <strong>Please fix the following:</strong>
          <ul>
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('admin.products.store') }}"
            enctype="multipart/form-data" id="add-product-form" novalidate>
        @csrf

        <div class="form-grid">

          {{-- Model Name --}}
          <div class="form-group span-2" id="grp-model">
            <label class="form-label" for="model_name">Model Name <span class="req">*</span></label>
            <input type="text" id="model_name" name="model_name" class="form-input"
                   placeholder="e.g. TITAN X Pro" maxlength="100" required
                   value="{{ old('model_name') }}"/>
          </div>

          {{-- Category --}}
          <div class="form-group" id="grp-category">
            <label class="form-label" for="category_id">Category <span class="req">*</span></label>
            <select id="category_id" name="category_id" class="form-input" required>
              @foreach($categories as $cid => $cname)
                <option value="{{ $cid }}" {{ old('category_id', 3) == $cid ? 'selected' : '' }}>{{ $cname }}</option>
              @endforeach
            </select>
          </div>

          {{-- Stock --}}
          <div class="form-group" id="grp-stock">
            <label class="form-label" for="stock_quantity">Stock Qty</label>
            <input type="number" id="stock_quantity" name="stock_quantity" class="form-input"
                   min="0" max="9999" placeholder="0" value="{{ old('stock_quantity', 0) }}"/>
          </div>

          {{-- CPU --}}
          <div class="form-group" id="grp-cpu">
            <label class="form-label" for="cpu">CPU <span class="req">*</span></label>
            <input type="text" id="cpu" name="cpu" class="form-input"
                   placeholder="e.g. AMD Ryzen 9 9950X" maxlength="100" required
                   value="{{ old('cpu') }}"/>
          </div>

          {{-- GPU --}}
          <div class="form-group" id="grp-gpu">
            <label class="form-label" for="gpu">GPU <span class="req">*</span></label>
            <input type="text" id="gpu" name="gpu" class="form-input"
                   placeholder="e.g. NVIDIA GeForce RTX 5090" maxlength="100" required
                   value="{{ old('gpu') }}"/>
          </div>

          {{-- RAM --}}
          <div class="form-group" id="grp-ram">
            <label class="form-label" for="ram">RAM</label>
            <input type="text" id="ram" name="ram" class="form-input"
                   placeholder="e.g. 32GB DDR5-6000" maxlength="60"
                   value="{{ old('ram') }}"/>
          </div>

          {{-- Storage --}}
          <div class="form-group" id="grp-storage">
            <label class="form-label" for="storage">Storage</label>
            <input type="text" id="storage" name="storage" class="form-input"
                   placeholder="e.g. 2TB NVMe SSD" maxlength="100"
                   value="{{ old('storage') }}"/>
          </div>

          {{-- Price --}}
          <div class="form-group" id="grp-price">
            <label class="form-label" for="price">Price ($) <span class="req">*</span></label>
            <div class="input-prefix-wrap">
              <span class="input-prefix">$</span>
              <input type="number" id="price" name="price" class="form-input has-prefix"
                     placeholder="1999.99" min="0.01" step="0.01" required
                     value="{{ old('price') }}"/>
            </div>
          </div>

          {{-- Old Price --}}
          <div class="form-group" id="grp-old-price">
            <label class="form-label" for="old_price">Old Price ($) <span class="optional">optional</span></label>
            <div class="input-prefix-wrap">
              <span class="input-prefix">$</span>
              <input type="number" id="old_price" name="old_price" class="form-input has-prefix"
                     placeholder="2499.99" min="0.01" step="0.01"
                     value="{{ old('old_price') }}"/>
            </div>
          </div>

          {{-- Image Upload --}}
          <div class="form-group span-2" id="grp-image">
            <label class="form-label" for="image">Product Image <span class="optional">JPG / PNG / WebP — max 5 MB</span></label>
            <div class="upload-zone" id="upload-zone">
              <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                     class="upload-input" aria-describedby="upload-preview"/>
              <div class="upload-placeholder" id="upload-placeholder">
                <span class="upload-icon">🖼️</span>
                <span>Drag & drop or <strong>click to browse</strong></span>
                <span class="upload-sub">Recommended: 800 × 600 px</span>
              </div>
              <img id="upload-preview" src="" alt="Preview" class="upload-preview" hidden/>
            </div>
          </div>

          {{-- Featured --}}
          <div class="form-group span-2" id="grp-featured">
            <label class="checkbox-row" for="is_featured">
              <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}/>
              <span class="checkbox-custom"></span>
              Mark as <strong>Featured</strong> on the homepage
            </label>
          </div>

        </div>{{-- /.form-grid --}}

        <div class="form-actions">
          <button type="reset"  class="btn-secondary" id="btn-reset">Clear</button>
          <button type="submit" class="btn-submit"    id="btn-add">⚡ Add Product</button>
        </div>
      </form>
    </div>{{-- /.section-body --}}
  </section>

  {{-- ════════════════ SECTION 2 — PRODUCTS TABLE ════════════════ --}}
  <section class="admin-section" id="section-products">
    <div class="section-toggle-static">
      <span>📋 All Products ({{ $products->count() }})</span>
      <input type="search" id="table-search" class="table-search" placeholder="Filter table…" aria-label="Filter products"/>
    </div>

    <div class="tbl-wrap">
      <table id="products-table" aria-label="Products list">
        <thead>
          <tr>
            <th>ID</th><th>Image</th><th>Model</th><th>Category</th>
            <th>GPU</th><th>CPU</th><th>Price</th><th>Stock</th><th>Action</th>
          </tr>
        </thead>
        <tbody id="table-body">
          @forelse($products as $product)
            <tr class="product-row" data-name="{{ strtolower($product->model_name) }}">
              <td class="td-id">{{ $product->id }}</td>
              <td class="td-img">
                @if($product->image_url)
                  <img src="{{ asset($product->image_url) }}" alt="{{ $product->model_name }}" class="thumb" loading="lazy"/>
                @else
                  <span class="no-img">—</span>
                @endif
              </td>
              <td class="td-name"><strong>{{ $product->model_name }}</strong></td>
              <td><span class="chip">{{ $product->category->name ?? '—' }}</span></td>
              <td class="td-muted">{{ $product->gpu }}</td>
              <td class="td-muted">{{ $product->cpu }}</td>
              <td class="td-price">${{ number_format($product->price, 2) }}</td>
              <td class="{{ $product->stock_quantity <= 5 ? 'td-low' : '' }}">{{ $product->stock_quantity }}</td>
              <td>
                <form method="POST"
                      action="{{ route('admin.products.destroy', $product->id) }}"
                      class="delete-form"
                      id="delete-form-{{ $product->id }}"
                      onsubmit="return confirmDelete('{{ addslashes($product->model_name) }}')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-delete"
                          id="btn-delete-{{ $product->id }}"
                          aria-label="Delete {{ $product->model_name }}">🗑 Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="9" class="tbl-empty">No products yet. Add your first build above!</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

</div>{{-- /.admin-wrap --}}

<script>
function confirmDelete(name) {
  return confirm('Are you sure you want to delete "' + name + '"?\nThis action cannot be undone.');
}

const toggle = document.getElementById('toggle-add');
const body   = document.getElementById('add-form-body');
toggle.addEventListener('click', () => {
  const open = body.style.display !== 'none';
  body.style.display = open ? 'none' : 'block';
  toggle.setAttribute('aria-expanded', String(!open));
  toggle.querySelector('.toggle-icon').textContent = open ? '▸' : '▾';
});

document.getElementById('table-search').addEventListener('input', function () {
  const q = this.value.toLowerCase();
  document.querySelectorAll('.product-row').forEach(row => {
    row.style.display = row.dataset.name.includes(q) ? '' : 'none';
  });
});

const fileInput   = document.getElementById('image');
const preview     = document.getElementById('upload-preview');
const placeholder = document.getElementById('upload-placeholder');
const zone        = document.getElementById('upload-zone');

fileInput.addEventListener('change', function () {
  const file = this.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    preview.src = e.target.result;
    preview.hidden = false;
    placeholder.style.display = 'none';
  };
  reader.readAsDataURL(file);
});

zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('drag-over'); });
zone.addEventListener('dragleave', ()  => zone.classList.remove('drag-over'));
zone.addEventListener('drop', e => {
  e.preventDefault();
  zone.classList.remove('drag-over');
  fileInput.files = e.dataTransfer.files;
  fileInput.dispatchEvent(new Event('change'));
});
</script>
</body>
</html>

