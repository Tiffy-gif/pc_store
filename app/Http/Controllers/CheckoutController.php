<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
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

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $items->sum(fn($item) => $item->product->price * $item->quantity);

        return view('cart.checkout', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
        ]);

        // In a real app, we would create an Order and OrderItems here.
        // For now, we just clear the cart.
        CartItem::where('session_id', $this->sessionId())->delete();
        session(['cart_count' => 0]);

        return redirect()->route('home')->with('success', 'Thank you for your purchase! Your order has been placed.');
    }
}
