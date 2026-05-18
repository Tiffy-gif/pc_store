<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>@yield('title', 'NTechStore — PC Accessories') </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    <!-- Top Nav -->
    <nav class="nav">
        <div class="nav-content">
            <div class="nav-left">
                <a href="{{ route('home') }}" class="nav-logo">NTechStore</a>
            </div>

            {{-- Topbar --}}
            <div class="nav-center">
                <div class="topbar-menu d-none d-md-flex">
                    <a href="{{ route('products.index') }}"
                        class="topbar-item {{ request()->routeIs('products.*') && !request('category') && !request('tag') ? 'active' : '' }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" />
                            <rect x="14" y="3" width="7" height="7" />
                            <rect x="14" y="14" width="7" height="7" />
                            <rect x="3" y="14" width="7" height="7" />
                        </svg>
                        Products
                    </a>
                    <div class="dropdown">
                        <a href="{{ route('categories.index') }}"
                            class="topbar-item {{ request()->routeIs('categories.*') || request('category') ? 'active' : '' }}">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                                <line x1="12" y1="22.08" x2="12" y2="12" />
                            </svg>
                            Categories
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" class="chevron">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </a>
                        <div class="dropdown-menu">
                            @foreach (\App\Models\Category::all() as $cat)
                                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="dropdown-item">
                                    <span class="dot"></span>
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="dropdown">
                        <a href="{{ route('tags.index') }}"
                            class="topbar-item {{ request()->routeIs('tags.*') || request('tag') ? 'active' : '' }}">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="m12 2 3.5 3.5L22 12l-10 10L2 12l6.5-6.5z" />
                                <circle cx="12" cy="12" r="2" />
                            </svg>
                            Tags
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" class="chevron">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </a>
                        <div class="dropdown-menu">
                            @foreach (\App\Models\Tag::limit(10)->get() as $tag)
                                <a href="{{ route('products.index', ['tag' => $tag->slug]) }}" class="dropdown-item">
                                    <span class="dot"></span>
                                    {{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <a href="{{ route('promotions.index') }}"
                        class="topbar-item {{ request()->routeIs('promotions.*') ? 'active' : '' }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <polygon
                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                        </svg>
                        Promotions
                    </a>
                </div>
            </div>

            <div class="nav-right nav-actions">
                @auth
                    @if (auth()->user()->is_admin)
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="nav-icon" title="Logout Admin" style="color: #ff4747;">
                                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                                </svg>
                            </button>
                        </form>
                    @endif
                @endauth

                <button class="nav-icon" id="searchToggle" aria-label="Search">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>

                <button class="nav-icon" id="menuToggle" aria-label="Menu">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <line x1="3" y1="12" x2="21" y2="12" />
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <line x1="3" y1="18" x2="21" y2="18" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Search Overlay -->
    <div class="search-overlay" id="searchOverlay">
        <div class="search-container">
            <form action="{{ route('products.index') }}" method="GET" class="search-form">
                <input type="text" name="q" id="searchOverlayInput" placeholder="Search products..."
                    class="search-input" autofocus>
                <button type="button" class="search-close" id="searchOverlayClose">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Full-Screen Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="menu-header">
            <span class="nav-logo">NTechStore</span>
            <button class="menu-close" id="menuClose">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
        <div class="menu-content">
            <a href="{{ route('home') }}"
                class="menu-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('products.index') }}"
                class="menu-link {{ request()->routeIs('products.*') && !request('category') && !request('tag') ? 'active' : '' }}">All
                Products</a>
            <a href="{{ route('categories.index') }}"
                class="menu-link {{ request()->routeIs('categories.*') || request('category') ? 'active' : '' }}">Categories</a>
            <a href="{{ route('tags.index') }}"
                class="menu-link {{ request()->routeIs('tags.*') || request('tag') ? 'active' : '' }}">Tags</a>
            <a href="{{ route('promotions.index') }}"
                class="menu-link {{ request()->routeIs('promotions.*') ? 'active' : '' }}">Promotions</a>

            <div class="menu-divider"></div>
            <span class="menu-label">Popular Categories</span>
            @foreach (\App\Models\Category::limit(4)->get() as $cat)
                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="menu-sub-link">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!--   -->
    <div class="category-tabs">
        <div class="tabs-scroll">
            <a href="{{ route('products.index') }}"
                class="tab {{ request()->routeIs('home') || !request('category') ? 'active' : '' }}">All</a>
            @foreach (\App\Models\Category::all() as $cat)
                <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
                    class="tab {{ request('category') == $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
    </div>

    <!-- Page Content -->
    <main class="main">
        @if (session('success'))
            <div id="status-toast"
                style="position: fixed; top: 80px; right: 20px; background: #388e3c; color: #fff; padding: 12px 24px; border-radius: 8px; z-index: 3000; box-shadow: 0 4px 12px rgba(0,0,0,0.2); font-weight: 600; animation: slideIn 0.3s ease;">
                {{ session('success') }}
            </div>
            <script>
                setTimeout(() => document.getElementById('status-toast').remove(), 3000);
            </script>
        @endif

        @if ($errors->any())
            <div id="error-toast"
                style="position: fixed; top: 80px; right: 20px; background: #d32f2f; color: #fff; padding: 12px 24px; border-radius: 8px; z-index: 3000; box-shadow: 0 4px 12px rgba(0,0,0,0.2); font-weight: 600; animation: slideIn 0.3s ease;">
                <ul style="margin: 0; padding: 0; list-style: none;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <script>
                setTimeout(() => document.getElementById('error-toast').remove(), 5000);
            </script>
        @endif
        @yield('content')
    </main>

    <style>
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>

    <!-- Bottom Nav -->
    <nav class="bottom-nav">
        @guest
            <a href="{{ route('login') }}"
                style="position: absolute; left: 10px; top: -20px; opacity: 0.1; font-size: 10px; color: #000; text-decoration: none;">Admin</a>
        @endguest
        <a href="{{ route('home') }}" class="bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                <polyline points="9 22 9 12 15 12 15 22" />
            </svg>
            <span>Home</span>
        </a>
        <a href="{{ route('products.index') }}"
            class="bottom-nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <rect x="2" y="3" width="7" height="7" />
                <rect x="15" y="3" width="7" height="7" />
                <rect x="15" y="14" width="7" height="7" />
                <rect x="2" y="14" width="7" height="7" />
            </svg>
            <span>Products</span>
        </a>
        <a href="{{ route('categories.index') }}"
            class="bottom-nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path d="M4 6h16M4 12h8M4 18h4" />
            </svg>
            <span>Categories</span>
        </a>
    </nav>

    <!-- Floating Chat Button -->
    <a href="https://t.me/nstore222" class="floating-chat">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
        <span>Chat</span>
    </a>

    <style>
        .floating-chat {
            position: fixed;
            bottom: calc(var(--bottom-h) + 20px);
            right: 20px;
            background: #000;
            color: #fff;
            padding: 10px 18px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 90;
            transition: transform 0.2s;
        }

        .floating-chat:active {
            transform: scale(0.95);
        }

        @media (min-width: 768px) {
            .floating-chat {
                bottom: 30px;
            }
        }
    </style>

    <!-- Image Picker Modal -->
    <div id="imagePickerModal"
        style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:4000; align-items:center; justify-content:center; padding: 20px;">
        <div style="background:#fff; width:100%; max-width: 600px; border-radius: 16px; overflow: hidden;">
            <div
                style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 18px; font-weight: 700;">Select from Gallery</h2>
                <button onclick="document.getElementById('imagePickerModal').style.display='none'"
                    style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
            </div>
            <div id="galleryGrid"
                style="padding: 20px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; max-height: 400px; overflow-y: auto;">
            </div>
        </div>
    </div>

    @auth
        @if (auth()->user()->is_admin)
            <!-- Add Category Modal -->
            <div id="addCategoryModal"
                style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:3000; align-items:center; justify-content:center; padding: 20px;">
                <div style="background:#fff; width:100%; max-width: 400px; border-radius: 16px; overflow: hidden;">
                    <div
                        style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h2 style="font-size: 18px; font-weight: 700;">Add New Category</h2>
                        <button onclick="document.getElementById('addCategoryModal').style.display='none'"
                            style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
                    </div>
                    <form action="{{ route('admin.category.store') }}" method="POST" enctype="multipart/form-data"
                        style="padding: 20px;">
                        @csrf
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Category
                                Name</label>
                            <input type="text" name="name" required
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 1:
                                Icon URL</label>
                            <div style="display: flex; gap: 8px;">
                                <input type="text" name="icon_url" id="addCatIcon" placeholder="https://..."
                                    style="flex: 1; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                                <button type="button" onclick="openImagePicker('addCatIcon')"
                                    style="padding: 0 15px; background: #f0f0f0; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 12px; font-weight: 600;">Gallery</button>
                            </div>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 2:
                                Upload Local File</label>
                            <input type="file" name="image" accept="image/*"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px; font-size: 13px;">
                            <p style="font-size: 10px; color: #666; margin-top: 4px;">* File upload will override the URL
                                if both are used.</p>
                        </div>
                        <button type="submit" class="btn-primary" style="width:100%; justify-content: center;">Save
                            Category</button>
                    </form>
                </div>
            </div>

            <!-- Edit Category Modal -->
            <div id="editCategoryModal"
                style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:3000; align-items:center; justify-content:center; padding: 20px;">
                <div style="background:#fff; width:100%; max-width: 400px; border-radius: 16px; overflow: hidden;">
                    <div
                        style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h2 style="font-size: 18px; font-weight: 700;">Edit Category</h2>
                        <button onclick="document.getElementById('editCategoryModal').style.display='none'"
                            style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
                    </div>
                    <form id="editCategoryForm" action="" method="POST" enctype="multipart/form-data"
                        style="padding: 20px;">
                        @csrf
                        @method('PUT')
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Category
                                Name</label>
                            <input type="text" name="name" id="editCatName" required
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 1:
                                Icon URL</label>
                            <div style="display: flex; gap: 8px;">
                                <input type="text" name="icon_url" id="editCatIcon" placeholder="https://..."
                                    style="flex: 1; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                                <button type="button" onclick="openImagePicker('editCatIcon')"
                                    style="padding: 0 15px; background: #f0f0f0; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 12px; font-weight: 600;">Gallery</button>
                            </div>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 2:
                                Change Icon (Upload)</label>
                            <input type="file" name="image" accept="image/*"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px; font-size: 13px;">
                        </div>
                        <button type="submit" class="btn-primary" style="width:100%; justify-content: center;">Update
                            Category</button>
                    </form>
                </div>
            </div>

            <!-- Add Product Modal -->
            <div id="addProductModal"
                style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:3000; align-items:center; justify-content:center; padding: 20px;">
                <div style="background:#fff; width:100%; max-width: 500px; border-radius: 16px; overflow: hidden;">
                    <div
                        style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h2 style="font-size: 18px; font-weight: 700;">Add New Product</h2>
                        <button onclick="document.getElementById('addProductModal').style.display='none'"
                            style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
                    </div>
                    <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data"
                        style="padding: 20px; max-height: 80vh; overflow-y: auto;">
                        @csrf
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Product
                                Name</label>
                            <input type="text" name="name" required
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label
                                style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Category</label>
                            <select name="category_id" required
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                                @foreach (\App\Models\Category::all() as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                            <div style="flex:1;">
                                <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Price
                                    ($)</label>
                                <input type="number" step="0.01" name="price" required
                                    style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                            </div>
                            <div style="flex:1;">
                                <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Sale
                                    Price ($)</label>
                                <input type="number" step="0.01" name="sale_price"
                                    style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                            </div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 1:
                                Product Image URL</label>
                            <div style="display: flex; gap: 8px;">
                                <input type="text" name="image_url" id="addProdImage" placeholder="https://..."
                                    style="flex: 1; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                                <button type="button" onclick="openImagePicker('addProdImage')"
                                    style="padding: 0 15px; background: #f0f0f0; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 12px; font-weight: 600;">Gallery</button>
                            </div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 2:
                                Upload Local File</label>
                            <input type="file" name="image" accept="image/*"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                            <p style="font-size: 10px; color: #666; margin-top: 4px;">* File upload will override the URL if both are used.</p>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label
                                style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Description</label>
                            <textarea name="description" rows="4" required
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;"></textarea>
                        </div>
                        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                            <label
                                style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; font-weight: 600;">
                                <input type="checkbox" name="is_best_seller" value="1"> Best Seller
                            </label>
                            <label
                                style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; font-weight: 600;">
                                <input type="checkbox" name="is_new" value="1"> New Arrival
                            </label>
                        </div>
                        <button type="submit" class="btn-primary" style="width:100%; justify-content: center;">Save
                            Product</button>
                    </form>
                </div>
            </div>

            <!-- Edit Product Modal -->
            <div id="editProductModal"
                style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:3000; align-items:center; justify-content:center; padding: 20px;">
                <div style="background:#fff; width:100%; max-width: 500px; border-radius: 16px; overflow: hidden;">
                    <div
                        style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h2 style="font-size: 18px; font-weight: 700;">Edit Product</h2>
                        <button onclick="document.getElementById('editProductModal').style.display='none'"
                            style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
                    </div>
                    <form id="editProductForm" action="" method="POST" enctype="multipart/form-data"
                        style="padding: 20px; max-height: 80vh; overflow-y: auto;">
                        @csrf
                        @method('PUT')
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Product
                                Name</label>
                            <input type="text" name="name" id="editProdName" required
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label
                                style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Category</label>
                            <select name="category_id" id="editProdCat" required
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                                @foreach (\App\Models\Category::all() as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                            <div style="flex:1;">
                                <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Price
                                    ($)</label>
                                <input type="number" step="0.01" name="price" id="editProdPrice" required
                                    style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                            </div>
                            <div style="flex:1;">
                                <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Sale
                                    Price ($)</label>
                                <input type="number" step="0.01" name="sale_price" id="editProdSale"
                                    style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                            </div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 1:
                                Product Image URL</label>
                            <div style="display: flex; gap: 8px;">
                                <input type="text" name="image_url" id="editProdImage" placeholder="https://..."
                                    style="flex: 1; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                                <button type="button" onclick="openImagePicker('editProdImage')"
                                    style="padding: 0 15px; background: #f0f0f0; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 12px; font-weight: 600;">Gallery</button>
                            </div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 2:
                                Change Image (Upload)</label>
                            <input type="file" name="image" accept="image/*"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label
                                style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Description</label>
                            <textarea name="description" id="editProdDesc" rows="4" required
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;"></textarea>
                        </div>
                        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                            <label
                                style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; font-weight: 600;">
                                <input type="checkbox" name="is_best_seller" id="editProdBest" value="1"> Best
                                Seller
                            </label>
                            <label
                                style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; font-weight: 600;">
                                <input type="checkbox" name="is_new" id="editProdNew" value="1"> New Arrival
                            </label>
                        </div>
                        <button type="submit" class="btn-primary" style="width:100%; justify-content: center;">Update
                            Product</button>
                    </form>
                </div>
            </div>

            <!-- Add Slider Modal -->
            <div id="addSliderModal"
                style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:3000; align-items:center; justify-content:center; padding: 20px;">
                <div style="background:#fff; width:100%; max-width: 500px; border-radius: 16px; overflow: hidden;">
                    <div
                        style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h2 style="font-size: 18px; font-weight: 700;">Add New Slider</h2>
                        <button onclick="document.getElementById('addSliderModal').style.display='none'"
                            style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
                    </div>
                    <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data"
                        style="padding: 20px; max-height: 80vh; overflow-y: auto;">
                        @csrf
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Title</label>
                            <input type="text" name="title"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Subtitle</label>
                            <input type="text" name="subtitle"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Tag</label>
                            <input type="text" name="tag" placeholder="e.g. New Arrivals"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Link URL</label>
                            <input type="text" name="link_url" placeholder="/products?category=..."
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Order</label>
                            <input type="number" name="order" value="0"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 1: Slider Image URL</label>
                            <div style="display: flex; gap: 8px;">
                                <input type="text" name="image_url" id="addSliderImage" placeholder="https://..."
                                    style="flex: 1; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                                <button type="button" onclick="openImagePicker('addSliderImage')"
                                    style="padding: 0 15px; background: #f0f0f0; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 12px; font-weight: 600;">Gallery</button>
                            </div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 2: Upload Local File</label>
                            <input type="file" name="image" accept="image/*"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <button type="submit" class="btn-primary" style="width:100%; justify-content: center;">Save Slider</button>
                    </form>
                </div>
            </div>

            <!-- Edit Slider Modal -->
            <div id="editSliderModal"
                style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:3000; align-items:center; justify-content:center; padding: 20px;">
                <div style="background:#fff; width:100%; max-width: 500px; border-radius: 16px; overflow: hidden;">
                    <div
                        style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                        <h2 style="font-size: 18px; font-weight: 700;">Edit Slider</h2>
                        <button onclick="document.getElementById('editSliderModal').style.display='none'"
                            style="background:none; border:none; cursor:pointer; font-size: 24px;">&times;</button>
                    </div>
                    <form id="editSliderForm" action="" method="POST" enctype="multipart/form-data"
                        style="padding: 20px; max-height: 80vh; overflow-y: auto;">
                        @csrf
                        @method('PUT')
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Title</label>
                            <input type="text" name="title" id="editSliderTitle"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Subtitle</label>
                            <input type="text" name="subtitle" id="editSliderSubtitle"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Tag</label>
                            <input type="text" name="tag" id="editSliderTag"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Link URL</label>
                            <input type="text" name="link_url" id="editSliderLink"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Order</label>
                            <input type="number" name="order" id="editSliderOrder"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 1: Slider Image URL</label>
                            <div style="display: flex; gap: 8px;">
                                <input type="text" name="image_url" id="editSliderImage" placeholder="https://..."
                                    style="flex: 1; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                                <button type="button" onclick="openImagePicker('editSliderImage')"
                                    style="padding: 0 15px; background: #f0f0f0; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 12px; font-weight: 600;">Gallery</button>
                            </div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label style="display:block; font-size: 12px; font-weight:600; margin-bottom: 5px;">Option 2: Change Image (Upload)</label>
                            <input type="file" name="image" accept="image/*"
                                style="width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; font-weight: 600;">
                                <input type="checkbox" name="is_active" id="editSliderActive" value="1"> Is Active
                            </label>
                        </div>
                        <button type="submit" class="btn-primary" style="width:100%; justify-content: center;">Update Slider</button>
                    </form>
                </div>
            </div>

            <script>
                function openAddSliderModal() {
                    document.getElementById('addSliderModal').style.display = 'flex';
                }

                function openEditSliderModal(slider) {
                    const form = document.getElementById('editSliderForm');
                    form.action = `/admin/slider/${slider.id}`;
                    document.getElementById('editSliderTitle').value = slider.title;
                    document.getElementById('editSliderSubtitle').value = slider.subtitle || '';
                    document.getElementById('editSliderTag').value = slider.tag || '';
                    document.getElementById('editSliderLink').value = slider.link_url || '';
                    document.getElementById('editSliderOrder').value = slider.order;
                    document.getElementById('editSliderImage').value = slider.image_path || '';
                    document.getElementById('editSliderActive').checked = slider.is_active == 1;
                    document.getElementById('editSliderModal').style.display = 'flex';
                }

                function openEditCategoryModal(id, name, icon) {
                    const form = document.getElementById('editCategoryForm');
                    form.action = `/admin/category/${id}`;
                    document.getElementById('editCatName').value = name;
                    document.getElementById('editCatIcon').value = icon || '';
                    document.getElementById('editCategoryModal').style.display = 'flex';
                }

                function openEditProductModal(product) {
                    const form = document.getElementById('editProductForm');
                    form.action = `/admin/product/${product.id}`;
                    document.getElementById('editProdName').value = product.name;
                    document.getElementById('editProdCat').value = product.category_id;
                    document.getElementById('editProdPrice').value = product.price;
                    document.getElementById('editProdSale').value = product.sale_price || '';
                    document.getElementById('editProdImage').value = product.image_url || '';
                    document.getElementById('editProdDesc').value = product.description;
                    document.getElementById('editProdBest').checked = product.is_best_seller == 1;
                    document.getElementById('editProdNew').checked = product.is_new == 1;
                    document.getElementById('editProductModal').style.display = 'flex';
                }
            </script>
        @endif
    @endauth

    <script>
        let currentImageInput = null;

        function openImagePicker(inputId) {
            currentImageInput = document.getElementById(inputId);
            const grid = document.getElementById('galleryGrid');
            grid.innerHTML = '<p>Loading images...</p>';
            document.getElementById('imagePickerModal').style.display = 'flex';

            fetch('{{ route('admin.images.index') }}')
                .then(res => res.json())
                .then(images => {
                    grid.innerHTML = '';
                    images.forEach(img => {
                        const div = document.createElement('div');
                        div.style.cursor = 'pointer';
                        div.style.border = '2px solid #eee';
                        div.style.borderRadius = '8px';
                        div.style.overflow = 'hidden';
                        div.innerHTML =
                        `<img src="/${img}" style="width:100%; height:80px; object-fit:cover;">`;
                        div.onclick = () => {
                            currentImageInput.value = img;
                            document.getElementById('imagePickerModal').style.display = 'none';
                        };
                        grid.appendChild(div);
                    });
                });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>
