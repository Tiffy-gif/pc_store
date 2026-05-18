<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->withCount([
                'products' => fn ($query) => $query->where('is_active', true),
            ])
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->orderByDesc('is_best_seller')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $view = view('products.index', [
            'products' => $products,
            'category' => $category
        ])->render();

        return response($view)->header('Content-Type', 'text/html');
    }
}
