<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('contacts')->active()->get();
        return view('admin.productos', compact('products'));
    }

    public function listado()
    {
        $products = Product::with('contacts')->get();
        return view('admin.listado', compact('products'));
    }

    public function apiIndex()
    {
        $products = Product::with('contacts')->get();
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'discount_start' => 'nullable|date',
            'discount_end' => 'nullable|date|after_or_equal:discount_start',
            'is_active' => 'boolean',
            'qr_image' => 'nullable|string|max:500',
            'image' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:100',
            'contacts' => 'required|array|min:1',
            'contacts.*.phone' => 'required|string|max:20',
            'contacts.*.whatsapp' => 'nullable|string|max:20',
            'contacts.*.contact_name' => 'nullable|string|max:100',
        ]);

        $product = Product::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'],
            'discount_start' => $validated['discount_start'],
            'discount_end' => $validated['discount_end'],
            'is_active' => $validated['is_active'] ?? true,
            'qr_image' => $validated['qr_image'],
            'image' => $validated['image'],
            'category' => $validated['category'],
        ]);

        foreach ($validated['contacts'] as $contact) {
            $product->contacts()->create($contact);
        }

        return response()->json(['success' => true, 'product' => $product->load('contacts')]);
    }

    public function show(Product $product)
    {
        $product->load('contacts');
        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'discount_start' => 'nullable|date',
            'discount_end' => 'nullable|date|after_or_equal:discount_start',
            'is_active' => 'boolean',
            'qr_image' => 'nullable|string|max:500',
            'image' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:100',
            'contacts' => 'required|array|min:1',
            'contacts.*.phone' => 'required|string|max:20',
            'contacts.*.whatsapp' => 'nullable|string|max:20',
            'contacts.*.contact_name' => 'nullable|string|max:100',
        ]);

        $product->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'],
            'discount_start' => $validated['discount_start'],
            'discount_end' => $validated['discount_end'],
            'is_active' => $validated['is_active'] ?? true,
            'qr_image' => $validated['qr_image'],
            'image' => $validated['image'],
            'category' => $validated['category'],
        ]);

        $product->contacts()->delete();
        foreach ($validated['contacts'] as $contact) {
            $product->contacts()->create($contact);
        }

        return response()->json(['success' => true, 'product' => $product->fresh('contacts')]);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['success' => true]);
    }

    public function toggle(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        return response()->json(['success' => true, 'is_active' => $product->is_active]);
    }
}
