<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        $slidersQuery = Slider::query()->orderBy('order');
        
        if (!auth()->check() || !auth()->user()->is_admin) {
            $slidersQuery->where('is_active', true);
        }
        
        $sliders = $slidersQuery->get();

        $bestSellers = Product::with('category')
            ->where('is_active', true)
            ->where('is_best_seller', true)
            ->limit(4)
            ->get();

        $categories = Category::query()
            ->orderBy('name')
            ->get();

        $newArrivals = Product::with('category')
            ->where('is_active', true)
            ->where('is_new', true)
            ->limit(4)
            ->get();

        $promotions = Promotion::query()
            ->where('is_active', true)
            ->latest()
            ->limit(6)
            ->get();

        return view('home', compact(
            'sliders',
            'bestSellers',
            'categories',
            'newArrivals',
            'promotions'
        ));
    }
}
