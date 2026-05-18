<?php
// app/Http/Controllers/CartController.php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function sessionId(): string
    {
        return session()->getId();
    }

    public function index()
    {
        $items = CartItem::with(['product', 'variant'])
            ->where('session_id', $this->sessionId())
            ->get();

        $total = $items->sum(fn($item) =>
            ($item->product->sale_price ?: $item->product->price) * $item->quantity
        );

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'integer|min:1|max:99',
            'variant_id' => 'nullable|exists:product_variants,id',
        ]);

        $existing = CartItem::where('session_id', $this->sessionId())
            ->where('product_id', $request->product_id)
            ->where('product_variant_id', $request->variant_id)
            ->first();

        if ($existing) {
            $existing->increment('quantity', $request->quantity ?? 1);
        } else {
            CartItem::create([
                'session_id'         => $this->sessionId(),
                'product_id'         => $request->product_id,
                'product_variant_id' => $request->variant_id,
                'quantity'           => $request->quantity ?? 1,
            ]);
        }

        $count = CartItem::where('session_id', $this->sessionId())->sum('quantity');
        session(['cart_count' => $count]);

        return back()->with('success', 'Added to cart!');
    }

    public function update(Request $request, CartItem $item)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);
        $item->update(['quantity' => $request->quantity]);

        $count = CartItem::where('session_id', $this->sessionId())->sum('quantity');
        session(['cart_count' => $count]);

        return back();
    }

    public function remove(CartItem $item)
    {
        $item->delete();
        $count = CartItem::where('session_id', $this->sessionId())->sum('quantity');
        session(['cart_count' => $count]);
        return back()->with('success', 'Item removed.');
    }

    public function clear()
    {
        CartItem::where('session_id', $this->sessionId())->delete();
        session(['cart_count' => 0]);
        return back();
    }
}
