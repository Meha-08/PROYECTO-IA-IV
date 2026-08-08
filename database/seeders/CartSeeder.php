<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    public function run(): void
    {
        $sessionId = session()->getId() ?: 'test_session_' . uniqid();

        $products = Product::active()->take(3)->get();

        foreach ($products as $index => $product) {
            $quantity = $index + 1;
            Cart::create([
                'session_id' => $sessionId,
                'user_id' => null,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->discount_price ?? $product->price,
                'total_price' => ($product->discount_price ?? $product->price) * $quantity,
            ]);
        }
    }
}
