@extends('layouts.app')
@section('title', 'NTech Store — PC Accessories')

@section('content')

<!-- Hero Banner with Slider -->
<section class="hero-container" style="background: #000; overflow: hidden; position: relative;">
  @auth
    @if(auth()->user()->is_admin)
      <div style="position: absolute; top: 20px; left: 20px; z-index: 100;">
        <button onclick="openAddSliderModal()" class="btn-primary" style="background: #e8ff47; color: #000; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; box-shadow: 0 4px 15px rgba(232,255,71,0.3);">
          + Add New Slide
        </button>
      </div>
    @endif
  @endauth

  <style>
    /* Force the slider to be responsive based on image aspect ratio */
    #hero-slider .splide__slide {
      position: relative;
      width: 100%;
      /* Default aspect ratio for 1920x500 */
      aspect-ratio: 1920 / 500; 
      background: #000;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero-slide-image {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover; /* Ensures it fills the space perfectly */
      z-index: 1;
    }

    .hero-slide-content {
      position: relative;
      z-index: 2;
      width: 100%;
      height: 100%;
      background: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2));
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 0 20px;
    }

    /* Mobile adjustments */
    @media (max-width: 768px) {
      #hero-slider .splide__slide {
        aspect-ratio: 16 / 9; /* Taller on mobile to show more content */
      }
    }
  </style>

  <div id="hero-slider" class="splide" aria-label="Hero Images">
    <div class="splide__track">
      <ul class="splide__list">
        @forelse($sliders as $slider)
          <li class="splide__slide">
            <img src="{{ asset($slider->image_path) }}" class="hero-slide-image" alt="{{ $slider->title }}">
            <div class="hero-slide-content">
              @if(!$slider->is_active)
                <div style="background: rgba(255,0,0,0.8); color: #fff; padding: 4px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; margin-bottom: 10px;">INACTIVE</div>
              @endif
              @if($slider->tag)
                <div class="hero-tag">{{ $slider->tag }}</div>
              @endif
              @if($slider->title)
                <h1 class="hero-title" style="margin-bottom: 20px;">{{ $slider->title }}</h1>
              @endif
              @if($slider->subtitle)
                <p class="hero-sub" style="margin-bottom: 30px;">{{ $slider->subtitle }}</p>
              @endif
              @if($slider->link_url)
                <a href="{{ $slider->link_url }}" class="btn-primary">View Collection</a>
              @endif

              @auth
                @if(auth()->user()->is_admin)
                  <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <button onclick="openEditSliderModal({{ json_encode($slider) }})" class="btn-secondary" style="background: rgba(255,255,255,0.2); border: 1px solid #fff; color: #fff; padding: 5px 15px; border-radius: 5px; cursor: pointer;">Edit</button>
                    <form action="{{ route('admin.slider.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('Delete this slide?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn-secondary" style="background: rgba(255,50,50,0.5); border: 1px solid #ff3232; color: #fff; padding: 5px 15px; border-radius: 5px; cursor: pointer;">Delete</button>
                    </form>
                  </div>
                @endif
              @endauth
            </div>
          </li>
        @empty
          <li class="splide__slide">
            <div class="hero-slide-content" style="background: #111;">
              <div class="hero-tag">Welcome</div>
              <h1 class="hero-title" style="margin-bottom: 20px;">NTech PC Store</h1>
              <p class="hero-sub" style="margin-bottom: 30px;">Premium accessories for your setup</p>
              <a href="{{ route('products.index') }}" class="btn-primary">Shop Now</a>
            </div>
          </li>
        @endforelse
      </ul>
    </div>
    
    <!-- Custom Arrow Styling -->
    <style>
      .splide__arrow {
        background: rgba(232, 255, 71, 0.2);
        border: 1px solid rgba(232, 255, 71, 0.5);
        width: 3em; height: 3em;
        transition: all 0.3s;
        z-index: 10;
      }
      .splide__arrow:hover {
        background: rgba(232, 255, 71, 1);
      }
      .splide__arrow svg {
        fill: #fff;
        transition: all 0.3s;
      }
      .splide__arrow:hover svg {
        fill: #000;
      }
      .splide__pagination {
        z-index: 10;
      }
      .splide__pagination__page.is-active {
        background: #e8ff47;
      }
    </style>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    new Splide('#hero-slider', {
      type   : 'loop',
      autoplay: true,
      interval: 5000,
      pauseOnHover: true,
      arrows: true,
      pagination: true,
      // Removed fixed height to allow the image ratio to control size
      autoHeight: true,
      cover: true,
    }).mount();
  });
</script>


<!-- Best Sellers -->
<section class="section">
  <div class="section-header">
    <h2 class="section-title">Best Sellers</h2>
    <a href="{{ route('products.index') }}" class="see-all">See all →</a>
  </div>
  <div class="product-grid">
    @foreach($bestSellers as $product)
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
    @endforeach
  </div>
</section>


<!-- Category Tiles -->
<section class="section section-dark">
  <div class="section-header">
    <h2 class="section-title">Browse Categories</h2>
    @auth
      @if(auth()->user()->is_admin)
        <button onclick="document.getElementById('addCategoryModal').style.display='flex'" style="background: #e8ff47; color: #000; border: none; padding: 6px 14px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 13px;">+ New Category</button>
      @endif
    @endauth
  </div>
  <div class="cat-grid">
    @foreach($categories as $category)
    <div class="cat-tile-wrap" style="position: relative;">
      @auth
        @if(auth()->user()->is_admin)
          <div style="position: absolute; top: 5px; right: 5px; z-index: 10; display: flex; gap: 4px;">
            <button onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ $category->icon_url }}')" 
                    style="background: rgba(255,255,255,0.9); color: #000; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
              ✎
            </button>
            <form action="{{ route('admin.category.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?')">
              @csrf
              @method('DELETE')
              <button type="submit" style="background: rgba(255,71,71,0.9); color: #fff; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: bold; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">&times;</button>
            </form>
          </div>
        @endif
      @endauth
      <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="cat-tile">
        <div class="cat-icon">
          <img src="{{ $category->icon_url }}" alt="{{ $category->name }}">
        </div>
        <span class="cat-name">{{ $category->name }}</span>
      </a>
    </div>
    @endforeach
  </div>
</section>

<!-- Promotions Banner -->
@if($promotions->count() > 0)
<section class="promo-banner">
  <div class="promo-scroll">
    @foreach($promotions as $promo)
    <div class="promo-card">
      <span class="promo-label">{{ $promo->label }}</span>
      <h3 class="promo-title">{{ $promo->title }}</h3>
      <p class="promo-desc">{{ $promo->description }}</p>
      @if($promo->url)
        @php
          $url = $promo->url;
          if (str_starts_with($url, 'http://localhost') || str_starts_with($url, 'https://localhost')) {
              $url = parse_url($url, PHP_URL_PATH) . (parse_url($url, PHP_URL_QUERY) ? '?' . parse_url($url, PHP_URL_QUERY) : '');
          }
        @endphp
        <a href="{{ str_starts_with($url, 'http') ? $url : url($url) }}" class="btn-promo">View Offer</a>
      @endif
    </div>
    @endforeach
  </div>
</section>
@endif

<!-- New Arrivals -->
<section class="section">
  <div class="section-header">
    <h2 class="section-title">New Arrivals</h2>
    <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="see-all">See all →</a>
  </div>
  <div class="product-grid">
    @foreach($newArrivals as $product)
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
          @if($product->is_new)
            <span class="badge-new">New</span>
          @endif
          <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="product-img" loading="lazy">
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
    @endforeach
  </div>
</section>

@endsection
