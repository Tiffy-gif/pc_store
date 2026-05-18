@extends('layouts.app')
@section('title', 'Promotions - GearUp')

@section('content')

<section class="section">
  <div class="section-header">
    <h1 class="section-title">Latest Promotions</h1>
    <div style="display: flex; gap: 12px; align-items: center;">
      @auth
        @if(auth()->user()->is_admin)
          <button onclick="document.getElementById('addPromoModal').style.display='flex'" style="background: #e8ff47; color: #000; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 14px;">+ Add Promotion</button>
        @endif
      @endauth
      <a href="{{ route('products.index') }}" class="see-all">Browse products</a>
    </div>
  </div>

  <div class="promo-scroll" style="display:grid; gap:1rem;">
    @forelse($promotions as $promo)
    <article class="promo-card" style="position: relative;">
      @auth
        @if(auth()->user()->is_admin)
          <div style="position: absolute; top: 15px; right: 15px; z-index: 10; display: flex; gap: 8px;">
            <button onclick="openEditPromoModal({{ json_encode($promo->only(['id', 'label', 'title', 'description', 'url'])) }})" 
                    style="background: rgba(255,255,255,0.9); color: #000; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
              ✎
            </button>
            <form action="{{ route('admin.promotion.destroy', $promo) }}" method="POST" onsubmit="return confirm('Delete this promotion?')">
              @csrf
              @method('DELETE')
              <button type="submit" style="background: rgba(255,71,71,0.9); color: #fff; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: bold; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">&times;</button>
            </form>
          </div>
        @endif
      @endauth
      <span class="promo-label">{{ $promo->label }}</span>
      <h2 class="promo-title">{{ $promo->title }}</h2>
      @if($promo->description)
        <p class="promo-desc">{{ $promo->description }}</p>
      @endif
      @if($promo->url)
        @php
          $url = $promo->url;
          if (str_starts_with($url, 'http://localhost') || str_starts_with($url, 'https://localhost')) {
              $url = parse_url($url, PHP_URL_PATH) . (parse_url($url, PHP_URL_QUERY) ? '?' . parse_url($url, PHP_URL_QUERY) : '');
          }
        @endphp
        <a href="{{ str_starts_with($url, 'http') ? $url : url($url) }}" class="btn-promo">Shop Deal</a>
      @endif
    </article>
    @empty
    <div class="empty-state">
      <p>No active promotions right now.</p>
    </div>
    @endforelse
  </div>
</section>

@auth
  @if(auth()->user()->is_admin)
    <!-- Add Promo Modal -->
    <div id="addPromoModal" style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:3000; align-items:center; justify-content:center; padding: 20px;">
        <div style="background:#fff; width:100%; max-width: 500px; border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 18px; font-weight: 700;">Add New Promotion</h2>
                <button onclick="document.getElementById('addPromoModal').style.display='none'" style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
            </div>
            <form action="{{ route('admin.promotion.store') }}" method="POST" style="padding: 20px;">
                @csrf
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Label (e.g. BUNDLE & SAVE)</label>
                    <input type="text" name="label" required style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Title</label>
                    <input type="text" name="title" required style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Description</label>
                    <textarea name="description" rows="3" style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;"></textarea>
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Link URL</label>
                    <input type="text" name="url" style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;" placeholder="/products">
                </div>
                <button type="submit" class="btn-primary" style="width:100%; justify-content: center;">Save Promotion</button>
            </form>
        </div>
    </div>

    <!-- Edit Promo Modal -->
    <div id="editPromoModal" style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:3000; align-items:center; justify-content:center; padding: 20px;">
        <div style="background:#fff; width:100%; max-width: 500px; border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 18px; font-weight: 700;">Edit Promotion</h2>
                <button onclick="document.getElementById('editPromoModal').style.display='none'" style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
            </div>
            <form id="editPromoForm" action="" method="POST" style="padding: 20px;">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Label</label>
                    <input type="text" name="label" id="editPromoLabel" required style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Title</label>
                    <input type="text" name="title" id="editPromoTitle" required style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Description</label>
                    <textarea name="description" id="editPromoDesc" rows="3" style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;"></textarea>
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Link URL</label>
                    <input type="text" name="url" id="editPromoUrl" style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                </div>
                <button type="submit" class="btn-primary" style="width:100%; justify-content: center;">Update Promotion</button>
            </form>
        </div>
    </div>

    <script>
        function openEditPromoModal(promo) {
            const form = document.getElementById('editPromoForm');
            form.action = `/admin/promotion/${promo.id}`;
            document.getElementById('editPromoLabel').value = promo.label;
            document.getElementById('editPromoTitle').value = promo.title;
            document.getElementById('editPromoDesc').value = promo.description || '';
            document.getElementById('editPromoUrl').value = promo.url || '';
            document.getElementById('editPromoModal').style.display = 'flex';
        }
    </script>
  @endif
@endauth

@endsection
