@extends('layouts.app')
@section('title', 'Tags - GearUp')

@section('content')

<section class="section">
  <div class="section-header">
    <h1 class="section-title">Browse Tags</h1>
    <div style="display: flex; gap: 12px; align-items: center;">
      @auth
        @if(auth()->user()->is_admin)
          <button onclick="document.getElementById('addTagModal').style.display='flex'" style="background: #e8ff47; color: #000; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 14px;">+ Add Tag</button>
        @endif
      @endauth
      <a href="{{ route('products.index') }}" class="see-all">All products</a>
    </div>
  </div>

  <div class="cat-grid">
    @forelse($tags as $tag)
    <div class="cat-tile-wrap" style="position: relative;">
      @auth
        @if(auth()->user()->is_admin)
          <div style="position: absolute; top: 5px; right: 5px; z-index: 10; display: flex; gap: 4px;">
            <button onclick="openEditTagModal({{ $tag->id }}, '{{ addslashes($tag->name) }}')" 
                    style="background: rgba(255,255,255,0.9); color: #000; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
              ✎
            </button>
            <form action="{{ route('admin.tag.destroy', $tag) }}" method="POST" onsubmit="return confirm('Delete this tag?')">
              @csrf
              @method('DELETE')
              <button type="submit" style="background: rgba(255,71,71,0.9); color: #fff; border: none; width: 24px; height: 24px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: bold; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">&times;</button>
            </form>
          </div>
        @endif
      @endauth
      <a href="{{ route('tags.show', $tag) }}" class="cat-tile">
        <div class="cat-icon">
          <span>#</span>
        </div>
        <span class="cat-name">{{ $tag->name }}</span>
        <span class="product-category">{{ $tag->products_count }} products</span>
      </a>
    </div>
    @empty
    <div class="empty-state">
      <p>No tags available yet.</p>
    </div>
    @endforelse
  </div>
</section>

@auth
  @if(auth()->user()->is_admin)
    <!-- Add Tag Modal -->
    <div id="addTagModal" style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:3000; align-items:center; justify-content:center; padding: 20px;">
        <div style="background:#fff; width:100%; max-width: 400px; border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 18px; font-weight: 700;">Add New Tag</h2>
                <button onclick="document.getElementById('addTagModal').style.display='none'" style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
            </div>
            <form action="{{ route('admin.tag.store') }}" method="POST" style="padding: 20px;">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Tag Name</label>
                    <input type="text" name="name" required style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;" placeholder="e.g. RGB">
                </div>
                <button type="submit" class="btn-primary" style="width:100%; justify-content: center;">Save Tag</button>
            </form>
        </div>
    </div>

    <!-- Edit Tag Modal -->
    <div id="editTagModal" style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:3000; align-items:center; justify-content:center; padding: 20px;">
        <div style="background:#fff; width:100%; max-width: 400px; border-radius: 16px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 18px; font-weight: 700;">Edit Tag</h2>
                <button onclick="document.getElementById('editTagModal').style.display='none'" style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
            </div>
            <form id="editTagForm" action="" method="POST" style="padding: 20px;">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Tag Name</label>
                    <input type="text" name="name" id="editTagName" required style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                </div>
                <button type="submit" class="btn-primary" style="width:100%; justify-content: center;">Update Tag</button>
            </form>
        </div>
    </div>

    <script>
        function openEditTagModal(id, name) {
            const form = document.getElementById('editTagForm');
            form.action = `/admin/tag/${id}`;
            document.getElementById('editTagName').value = name;
            document.getElementById('editTagModal').style.display = 'flex';
        }
    </script>
  @endif
@endauth

@endsection
