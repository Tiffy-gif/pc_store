@extends('layouts.app')
@section('title', $product->name . ' — GearUp')

@section('content')

<!-- Back -->
<div class="page-back">
  <a href="{{ url()->previous() }}" class="back-link">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
    Back
  </a>
</div>

<!-- Product Images Gallery -->
<div class="detail-gallery" style="display: flex; flex-direction: row; gap: 15px; padding: 0 var(--container-pad) 20px;">
  @if($product->images->count() > 1)
  <div class="gallery-thumbs" style="display: flex; flex-direction: column; gap: 10px; width: 70px; flex-shrink: 0; padding: 0; overflow-y: auto; max-height: 400px; -ms-overflow-style: none; scrollbar-width: none;">
    @foreach($product->images->take(5) as $img)
    <button class="thumb-btn {{ $loop->first ? 'active' : '' }}" 
            onclick="switchImg('{{ $img->url }}', this)"
            style="width: 60px; height: 60px; padding: 2px; border: 2px solid var(--border); border-radius: 8px; background: var(--white); cursor: pointer; transition: border-color 0.2s; flex-shrink: 0; overflow: hidden;">
      <img src="{{ $img->url }}" alt="{{ $product->name }}" class="thumb-img" style="width: 100%; height: 100%; object-fit: contain;">
    </button>
    @endforeach
    <style>
      .gallery-thumbs::-webkit-scrollbar { display: none; }
      .thumb-btn.active { border-color: var(--black) !important; }
    </style>
  </div>
  @endif

  <div class="gallery-main" id="galleryMain" style="flex: 1; min-height: 350px; background: var(--white); border-radius: 16px; border: 1px solid var(--border); overflow: hidden; position: relative; display: flex; align-items: center; justify-content: center;">
    <img src="{{ $product->images->first()->url ?? $product->image_url }}" alt="{{ $product->name }}" class="gallery-img" id="mainImg" style="width: 100%; height: 100%; object-fit: contain; padding: 20px;">
    @if($product->is_best_seller)
      <span class="badge-best">Best Seller</span>
    @endif
    @if($product->sale_price)
      <span class="badge-sale badge-detail badge-detail-sale">{{ $product->discount_label }}</span>
    @endif
  </div>
</div>

<script>
function switchImg(url, btn) {
  document.getElementById('mainImg').src = url;
  document.querySelectorAll('.thumb-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}
</script>

<!-- Product Info -->
<div class="detail-info">
  <span class="product-category">{{ $product->category->name }}</span>
  <h1 class="detail-title">{{ $product->name }}</h1>
  <div class="detail-price-row">
    @if($product->sale_price && $product->sale_price < $product->price)
      <span class="detail-price">${{ number_format($product->sale_price, 2) }}</span>
      <span class="product-old-price">${{ number_format($product->price, 2) }}</span>
    @else
      <span class="detail-price">${{ number_format($product->price, 2) }}</span>
    @endif
  </div>

  <!-- Tags -->
  @if($product->tags->count() > 0)
  <div class="tag-row">
    @foreach($product->tags as $tag)
    <span class="product-tag">{{ $tag->name }}</span>
    @endforeach
  </div>
  @endif

  <!-- Description -->
  <div class="detail-desc-card">
    <h3 class="desc-title">Description</h3>
    <div class="desc-specs">
      @foreach($product->spec_lines as $spec)
      <div class="spec-row">
        <span class="spec-key">{{ $spec['key'] }}</span>
        <span class="spec-val">{{ $spec['value'] }}</span>
      </div>
      @endforeach
    </div>
  </div>

  <!-- Variants (e.g. with/without mic) -->
  @if($product->variants->count() > 0)
  <div class="variant-section">
    <h3 class="desc-title">Options</h3>
    <div class="variant-grid">
      @foreach($product->variants as $variant)
      <button class="variant-btn {{ $variant->is_default ? 'active' : '' }}" 
              onclick="selectVariant(this, {{ $variant->id }})">
        {{ $variant->name }}
      </button>
      @endforeach
    </div>
  </div>
  @endif


  <!-- Purchase Action -->
  <div style="margin-top: 30px;">
    <a href="https://t.me/nstore222" class="btn-primary" style="width: 100%; justify-content: center; height: 54px; font-size: 16px; border-radius: 12px; background: #000; color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px;">
      <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
      Purchase Now
    </a>
    <p style="text-align: center; font-size: 12px; color: #666; margin-top: 12px;">* Click to order directly via Telegram</p>
  </div>


</div>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<section class="section">
  <h2 class="section-title">Related Products</h2>
  <div class="product-scroll">
    @foreach($relatedProducts as $rel)
    <a href="{{ route('products.show', $rel) }}" class="product-card product-card-scroll">
      <div class="product-img-wrap">
        @if($rel->is_best_seller)<span class="badge-best">Best Seller</span>@endif
        @if($rel->is_new)<span class="badge-new">New</span>@endif
        <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="product-img" loading="lazy">
      </div>
      <div class="product-info">
        <span class="product-category">{{ $rel->category->name }}</span>
        <h3 class="product-name">{{ $rel->name }}</h3>
        <div class="product-price-row">
          @if($rel->sale_price && $rel->sale_price < $rel->price)
            <span class="product-price">${{ number_format($rel->sale_price, 2) }}</span>
            <span class="product-old-price">${{ number_format($rel->price, 2) }}</span>
          @else
            <span class="product-price">${{ number_format($rel->price, 2) }}</span>
          @endif
        </div>
      </div>
    </a>
    @endforeach
  </div>
</section>
@endif

@endsection
