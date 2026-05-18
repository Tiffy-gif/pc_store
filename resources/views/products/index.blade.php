@extends('layouts.app')
@section('title', 'Products - GearUp')

@section('content')

<section class="section" style="padding-top: 20px; padding-bottom: 0;">
  <!-- Filter/Sort Bar -->
  <div class="search-wrap" style="padding: 0;">
    <div class="filter-row" style="display: flex; justify-content: flex-end; align-items: center; width: 100%;">
      <form id="sort-form" action="{{ route('products.index') }}" method="GET">
        <!-- Preserve other filters -->
        @foreach(request()->except(['sort', 'page']) as $key => $value)
          <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach

        <select name="sort" class="sort-select" onchange="this.form.submit()">
          <option value="">Sort by</option>
          <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
          <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
          <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Arrival</option>
          <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
        </select>
      </form>
    </div>
  </div>

  <!-- Products Count -->
  <div class="result-count" style="padding: 10px 0 20px;">
    <span>{{ $products->total() }} products</span>
    
    @if(isset($category))
      <span class="filter-chip">
        {{ $category->name }}
        <a href="{{ route('products.index') }}" class="chip-remove">&times;</a>
      </span>
    @elseif(request('category'))
      <span class="filter-chip">
        {{ Str::title(str_replace('-', ' ', request('category'))) }}
        <a href="{{ route('products.index', request()->except('category')) }}" class="chip-remove">&times;</a>
      </span>
    @endif

    @if(isset($tag))
      <span class="filter-chip">
        #{{ $tag->name }}
        <a href="{{ route('products.index') }}" class="chip-remove">&times;</a>
      </span>
    @elseif(request('tag'))
      <span class="filter-chip">
        #{{ Str::title(str_replace('-', ' ', request('tag'))) }}
        <a href="{{ route('products.index', request()->except('tag')) }}" class="chip-remove">&times;</a>
      </span>
    @endif
  </div>

  <!-- Product Grid -->
  <div class="product-grid product-grid-full">
    @auth
      @if(auth()->user()->is_admin)
        <div class="product-card" onclick="document.getElementById('addProductModal').style.display='flex'" style="border: 2px dashed var(--border); background: transparent; cursor: pointer; align-items: center; justify-content: center; padding: 40px; text-align: center;">
          <div style="color: var(--text-light);">
            <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            <p style="margin-top: 10px; font-weight: 600;">Add New Product</p>
          </div>
        </div>
      @endif
    @endauth

    @forelse($products as $product)
    <div class="product-card-wrap" style="position: relative;">
      @auth
        @if(auth()->user()->is_admin)
          <div style="position: absolute; top: 8px; right: 8px; z-index: 10; display: flex; gap: 4px;">
            <button onclick="openEditProductModal({{ json_encode($product->only(['id', 'name', 'category_id', 'price', 'sale_price', 'description', 'image_url', 'is_best_seller', 'is_new'])) }})" 
                    style="background: rgba(255,255,255,0.9); color: #000; border: none; width: 28px; height: 28px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
              ✎
            </button>
            <form action="{{ route('admin.product.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
              @csrf
              @method('DELETE')
              <button type="submit" style="background: rgba(255,71,71,0.9); color: #fff; border: none; width: 28px; height: 28px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: bold; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">&times;</button>
            </form>
          </div>
        @endif
      @endauth
      <a href="{{ route('products.show', $product) }}" class="product-card">
          <div class="product-img-wrap">
          @if($product->is_best_seller)
              <span class="badge-best">Best Seller</span>
          @endif
          @if($product->is_new)
              <span class="badge-new">New</span>
          @endif
          @if($product->sale_price)
              <span class="badge-sale">{{ $product->discount_label }}</span>
          @endif
          <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-img" loading="lazy">
          </div>
          <div class="product-info">
          <span class="product-category">{{ $product->category->name }}</span>
          <h3 class="product-name">{{ $product->name }}</h3>
          <div class="product-price-row">
              @if($product->sale_price && $product->sale_price < $product->price)
                  <span class="product-price">${{ number_format($product->sale_price, 2) }}</span>
                  <span class="product-old-price">${{ number_format($product->price, 2) }}</span>
              @else
                  <span class="product-price">${{ number_format($product->price, 2) }}</span>
              @endif
          </div>
          </div>
      </a>
    </div>
    @empty
    <div class="empty-state">
      <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
      <p>No products found</p>
      <a href="{{ route('products.index') }}" class="btn-primary">Clear filters</a>
    </div>
    @endforelse
  </div>

  <!-- Pagination -->
  @if($products->hasPages())
  <div class="pagination" style="padding-left: 0; padding-right: 0;">
    @if($products->onFirstPage())
      <span class="page-btn disabled">&larr;</span>
    @else
      <a href="{{ $products->previousPageUrl() }}" class="page-btn">&larr;</a>
    @endif

    @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
      @if($page == $products->currentPage())
        <span class="page-btn active">{{ $page }}</span>
      @else
        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
      @endif
    @endforeach

    @if($products->hasMorePages())
      <a href="{{ $products->nextPageUrl() }}" class="page-btn">&rarr;</a>
    @else
      <span class="page-btn disabled">&rarr;</span>
    @endif
  </div>
  @endif
</section>

@endsection
