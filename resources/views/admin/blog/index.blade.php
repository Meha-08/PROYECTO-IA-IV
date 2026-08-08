@extends('layouts.admin', ['sidebar_active' => 'blog'])

@section('title', 'Contrive - Blog')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Blog</h1>
@endsection

@section('header-right')
<form method="GET" action="{{ route('blog.index') }}" class="flex items-center gap-2">
    <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar artículo..." class="pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm w-48 focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
    </div>
    <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
        <option value="">Todos los estados</option>
        <option value="published" @selected(request('status') === 'published')>Publicados</option>
        <option value="draft" @selected(request('status') === 'draft')>Borradores</option>
    </select>
    <a href="{{ route('blog.create') }}" class="flex items-center gap-2 px-4 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Nuevo Artículo
    </a>
</form>
@endsection

@section('content')
@include('admin.partials.flash')

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-blue-600 text-xl">campaign</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs text-gray-500">Total Artículos</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-emerald-600 text-xl">public</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['published'] }}</p><p class="text-xs text-gray-500">Publicados</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-amber-600 text-xl">draft</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['drafts'] }}</p><p class="text-xs text-gray-500">Borradores</p></div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse ($posts as $post)
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden flex flex-col">
        <div class="h-40 bg-gray-100 overflow-hidden relative">
            @if ($post->image)
            <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
            @else
            <div class="w-full h-full flex items-center justify-center text-gray-300"><span class="material-symbols-outlined text-5xl">article</span></div>
            @endif
            <span class="absolute top-3 left-3 px-2.5 py-1 {{ $post->status === 'published' ? 'bg-emerald-500' : 'bg-amber-500' }} text-white text-xs font-bold rounded-full">{{ $post->status === 'published' ? 'Publicado' : 'Borrador' }}</span>
        </div>
        <div class="p-5 flex-1 flex flex-col">
            <h3 class="font-heading font-bold text-gray-900 leading-snug">{{ $post->title }}</h3>
            <p class="text-xs text-gray-400 mt-1.5">Por {{ $post->author->name ?? 'Admin' }} · {{ $post->created_at->format('d/m/Y') }}</p>
            <p class="text-sm text-gray-500 mt-3 line-clamp-2 flex-1">{{ $post->excerpt ?? $post->body }}</p>
            <div class="flex items-center gap-1 mt-4 pt-4 border-t border-gray-100">
                <a href="{{ route('blog.edit', $post) }}" title="Editar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                </a>
                <form method="POST" action="{{ route('blog.destroy', $post) }}" class="ml-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="confirmDelete(event, '¿Eliminar este artículo?')" title="Eliminar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-500 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="md:col-span-2 xl:col-span-3 bg-white rounded-xl border border-gray-200 py-16 text-center">
        <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">campaign</span>
        <p class="text-gray-500 text-lg font-heading">No hay artículos de blog</p>
        <p class="text-gray-400 text-sm mt-1">Crea tu primer artículo con el botón de arriba</p>
    </div>
    @endforelse
</div>

@if ($posts->hasPages())
<div class="mt-6">
    {{ $posts->links() }}
</div>
@endif
@endsection
