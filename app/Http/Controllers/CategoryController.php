<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->paginate(12);
        $totalProducts = Product::count();

        return view('admin.categories.index', compact('categories', 'totalProducts'));
    }

    public function create()
    {
        $products = Product::orderBy('title')->get(['id', 'title']);
        return view('admin.categories.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categorias,name',
            'description' => 'nullable|string|max:255',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:productos,id',
        ]);

        $category = Category::create([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        if (!empty($validated['product_ids'])) {
            Product::whereIn('id', $validated['product_ids'])->update(['category' => $category->name]);
        }

        return redirect()->route('categories.index')->with('success', 'Categoría "' . $category->name . '" creada.');
    }

    public function edit(Category $category)
    {
        $products = Product::orderBy('title')->get(['id', 'title']);
        $assigned = Product::where('category', $category->name)->pluck('id')->all();
        return view('admin.categories.edit', compact('category', 'products', 'assigned'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categorias,name,' . $category->id,
            'description' => 'nullable|string|max:255',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:productos,id',
        ]);

        $oldName = $category->name;
        $category->update([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        Product::where('category', $oldName)->update(['category' => null]);

        if (!empty($validated['product_ids'])) {
            Product::whereIn('id', $validated['product_ids'])->update(['category' => $category->name]);
        }

        return redirect()->route('categories.index')->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Category $category)
    {
        Product::where('category', $category->name)->update(['category' => null]);
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Categoría eliminada correctamente.');
    }
}
