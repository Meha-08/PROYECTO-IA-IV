<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['product', 'user']);

        if (in_array($request->get('approved'), ['0', '1'], true)) {
            $query->where('is_approved', (bool) $request->get('approved'));
        }

        if ($search = $request->get('search')) {
            $query->whereHas('product', fn ($q) => $q->where('title', 'like', "%{$search}%"))
                ->orWhere('comment', 'like', "%{$search}%");
        }

        $reviews = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'total' => Review::count(),
            'approved' => Review::where('is_approved', true)->count(),
            'pending' => Review::where('is_approved', false)->count(),
            'avg' => round(Review::avg('rating') ?? 0, 1),
        ];

        return view('admin.reviews.index', compact('reviews', 'stats'));
    }

    public function create()
    {
        $products = Product::orderBy('title')->get(['id', 'title']);
        $users = User::orderBy('name')->get(['id', 'name']);
        return view('admin.reviews.create', compact('products', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:productos,id',
            'user_id' => 'nullable|exists:clientes,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'is_approved' => 'nullable|boolean',
        ]);

        Review::create([
            'product_id' => $validated['product_id'],
            'user_id' => $validated['user_id'] ?? null,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'is_approved' => $request->boolean('is_approved'),
        ]);

        return redirect()->route('reviews.index')->with('success', 'Reseña creada correctamente.');
    }

    public function edit(Review $review)
    {
        $products = Product::orderBy('title')->get(['id', 'title']);
        $users = User::orderBy('name')->get(['id', 'name']);
        return view('admin.reviews.edit', compact('review', 'products', 'users'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:productos,id',
            'user_id' => 'nullable|exists:clientes,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'is_approved' => 'nullable|boolean',
        ]);

        $review->update([
            'product_id' => $validated['product_id'],
            'user_id' => $validated['user_id'] ?? null,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'is_approved' => $request->boolean('is_approved'),
        ]);

        return redirect()->route('reviews.index')->with('success', 'Reseña actualizada correctamente.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('reviews.index')->with('success', 'Reseña eliminada correctamente.');
    }
}
