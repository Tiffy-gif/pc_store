<?php
// app/Http/Controllers/ProductController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'tags'])
            ->where('is_active', true);

        // Category filter
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) =>
                $q->where('slug', $request->category)
            );
        }

        // Tag filter
        if ($request->filled('tag')) {
            $query->whereHas('tags', fn($q) =>
                $q->where('slug', $request->tag)
            );
        }

        // Search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('category', fn($q) =>
                      $q->where('name', 'like', "%{$search}%")
                  )
            );
        }

        // Sort
        match($request->sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest'     => $query->latest(),
            'popular'    => $query->orderBy('sales_count', 'desc'),
            default      => $query->orderBy('is_best_seller', 'desc')->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'tags', 'images', 'variants']);

        $relatedProducts = Product::with(['category'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(6)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function tagIndex()
    {
        $tags = Tag::withCount('products')->orderBy('products_count', 'desc')->get();
        return view('tags.index', compact('tags'));
    }

    public function byTag(Tag $tag)
    {
        $products = $tag->products()
            ->with(['category'])
            ->where('is_active', true)
            ->paginate(12);

        return view('products.index', compact('products', 'tag'));
    }
}
