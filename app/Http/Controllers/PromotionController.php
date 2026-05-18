<?php

namespace App\Http\Controllers;

use App\Models\Promotion;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::query()
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('promotions.index', compact('promotions'));
    }
}
