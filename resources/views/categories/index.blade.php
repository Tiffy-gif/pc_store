@extends('layouts.app')
@section('title', 'Categories - GearUp')

@section('content')

<section class="section">
  <div class="section-header">
    <h1 class="section-title">Shop by Category</h1>
    <div style="display: flex; gap: 12px; align-items: center;">
      @auth
        @if(auth()->user()->is_admin)
          <button onclick="document.getElementById('addCategoryModal').style.display='flex'" style="background: #e8ff47; color: #000; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 14px;">+ Add Category</button>
        @endif
      @endauth
      <a href="{{ route('products.index') }}" class="see-all">All products</a>
    </div>
  </div>

  <div class="cat-grid">
    @forelse($categories as $category)
    <div class="cat-tile-wrap" style="position: relative;">
      @auth
        @if(auth()->user()->is_admin)
          <div style="position: absolute; top: 5px; right: 5px; z-index: 10; display: flex; gap: 4px;">
            <button onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ $category->icon_url }}')" 
                    style="background: rgba(255,255,255,0.9); color: #000; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
              ✎
            </button>
            <form action="{{ route('admin.category.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category and all its products?')">
              @csrf
              @method('DELETE')
              <button type="submit" style="background: rgba(255,71,71,0.9); color: #fff; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: bold; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">&times;</button>
            </form>
          </div>
        @endif
      @endauth
      <a href="{{ route('categories.show', $category) }}" class="cat-tile">
        <div class="cat-icon">
          @if($category->icon_url)
            <img src="{{ $category->icon_url }}" alt="{{ $category->name }}">
          @else
            <span>{{ strtoupper(substr($category->name, 0, 1)) }}</span>
          @endif
        </div>
        <span class="cat-name">{{ $category->name }}</span>
        <span class="product-category">{{ $category->products_count }} products</span>
      </a>
    </div>
    @empty
    <div class="empty-state">
      <p>No categories available yet.</p>
    </div>
    @endforelse
  </div>
</section>

@endsection
