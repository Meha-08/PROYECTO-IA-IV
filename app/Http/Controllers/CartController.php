<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $sessionId = $request->session()->getId();

        $items = Cart::with('product')
            ->where('session_id', $sessionId)
            ->get();

        $total = $items->sum('total_price');

        return response()->json([
            'items' => $items,
            'total' => number_format($total, 2),
            'count' => $items->sum('quantity'),
        ]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:productos,id',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if (!$product->is_active) {
            return response()->json(['error' => 'Producto no disponible'], 422);
        }

        $sessionId = $request->session()->getId();

        $existingItem = Cart::where('session_id', $sessionId)
            ->where('product_id', $product->id)
            ->first();

        if ($existingItem) {
            $existingItem->quantity += $validated['quantity'];
            $existingItem->total_price = $existingItem->unit_price * $existingItem->quantity;
            $existingItem->save();
        } else {
            Cart::create([
                'session_id' => $sessionId,
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'unit_price' => $product->discount_price ?? $product->price,
                'total_price' => ($product->discount_price ?? $product->price) * $validated['quantity'],
            ]);
        }

        $count = Cart::where('session_id', $sessionId)->sum('quantity');
        return response()->json(['success' => true, 'count' => $count]);
    }

    public function update(Request $request, Cart $cart)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart->quantity = $validated['quantity'];
        $cart->total_price = $cart->unit_price * $cart->quantity;
        $cart->save();

        $sessionId = $request->session()->getId();
        $total = Cart::where('session_id', $sessionId)->sum('total_price');
        $count = Cart::where('session_id', $sessionId)->sum('quantity');

        return response()->json(['success' => true, 'total' => number_format($total, 2), 'count' => $count]);
    }

    public function remove(Request $request, Cart $cart)
    {
        $cart->delete();

        $sessionId = $request->session()->getId();
        $total = Cart::where('session_id', $sessionId)->sum('total_price');
        $count = Cart::where('session_id', $sessionId)->sum('quantity');

        return response()->json(['success' => true, 'total' => number_format($total, 2), 'count' => $count]);
    }

    public function clear(Request $request)
    {
        $sessionId = $request->session()->getId();
        Cart::where('session_id', $sessionId)->delete();

        return response()->json(['success' => true, 'count' => 0]);
    }
}
