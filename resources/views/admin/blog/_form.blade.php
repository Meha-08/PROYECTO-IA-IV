@include('admin.partials.errors')

@php
$post = $post ?? null;
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @if (isset($method))
    @method($method)
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Contenido del Artículo</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Título *</label>
                        <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}" required placeholder="Título del artículo" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Slug (URL)</label>
                        <input type="text" name="slug" value="{{ old('slug', $post->slug ?? '') }}" placeholder="Se genera automáticamente si se deja vacío" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Extracto</label>
                        <textarea name="excerpt" rows="3" placeholder="Resumen breve del artículo..." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent resize-none">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Contenido *</label>
                        <textarea name="body" rows="12" required placeholder="Escribe el contenido del artículo..." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">{{ old('body', $post->body ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Publicación</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Estado *</label>
                        <select name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                            <option value="draft" @selected(old('status', $post->status ?? '') === 'draft')>Borrador</option>
                            <option value="published" @selected(old('status', $post->status ?? '') === 'published')>Publicado</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Imagen (URL)</label>
                        <input type="text" name="image" value="{{ old('image', $post->image ?? '') }}" placeholder="https://.../imagen.jpg" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                    @if ($post?->published_at)
                    <div class="rounded-lg bg-gray-50 border border-gray-200 p-3">
                        <p class="text-xs text-gray-400 font-semibold">Publicado el</p>
                        <p class="text-sm font-semibold text-gray-700">{{ $post->published_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-3">
        <a href="{{ route('blog.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Cancelar</a>
        <button type="submit" class="flex items-center gap-2 px-6 py-2.5 bg-[#1B4332] text-white rounded-lg text-sm font-semibold hover:bg-[#245a44] transition-colors">
            <span class="material-symbols-outlined text-[18px]">save</span>
            {{ $buttonText }}
        </button>
    </div>
</form>
