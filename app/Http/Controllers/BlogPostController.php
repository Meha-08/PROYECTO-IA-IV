<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with('author');

        if (in_array($request->get('status'), ['draft', 'published'], true)) {
            $query->where('status', $request->get('status'));
        }

        if ($search = $request->get('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        $posts = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'total' => BlogPost::count(),
            'published' => BlogPost::where('status', 'published')->count(),
            'drafts' => BlogPost::where('status', 'draft')->count(),
        ];

        return view('admin.blog.index', compact('posts', 'stats'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_articulos,slug',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'image' => 'nullable|string|max:500',
            'status' => 'required|in:draft,published',
        ]);

        BlogPost::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? '' ?: Str::slug($validated['title']),
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'],
            'image' => $validated['image'] ?? null,
            'status' => $validated['status'],
            'author_id' => auth()->id(),
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        return redirect()->route('blog.index')->with('success', 'Artículo creado correctamente.');
    }

    public function edit(BlogPost $post)
    {
        return view('admin.blog.edit', compact('post'));
    }

    public function update(Request $request, BlogPost $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_articulos,slug,' . $post->id,
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'image' => 'nullable|string|max:500',
            'status' => 'required|in:draft,published',
        ]);

        $post->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?? '' ?: Str::slug($validated['title']),
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'],
            'image' => $validated['image'] ?? null,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? ($post->published_at ?? now()) : null,
        ]);

        return redirect()->route('blog.index')->with('success', 'Artículo actualizado correctamente.');
    }

    public function destroy(BlogPost $post)
    {
        $post->delete();

        return redirect()->route('blog.index')->with('success', 'Artículo eliminado correctamente.');
    }
}
