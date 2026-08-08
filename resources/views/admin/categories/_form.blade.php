@include('admin.partials.errors')

<form method="POST" action="{{ $action }}">
    @csrf
    @if (isset($method))
    @method($method)
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Información de la Categoría</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre *</label>
                        <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required placeholder="Ej: Sala de Estar" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Descripción</label>
                        <textarea name="description" rows="4" placeholder="Describe esta categoría..." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent resize-none">{{ old('description', $category->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-2">Asignar Productos</h3>
                <p class="text-xs text-gray-400 mb-4">Selecciona los productos que pertenecen a esta categoría</p>
                <div class="max-h-80 overflow-y-auto border border-gray-200 rounded-lg divide-y divide-gray-100">
                    @forelse ($products as $product)
                    <label class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 transition-colors cursor-pointer">
                        <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" @checked(in_array($product->id, $assigned ?? [])) class="w-4 h-4 text-accent rounded border-gray-300 focus:ring-accent">
                        <span class="text-sm font-medium text-gray-700">{{ $product->title }}</span>
                    </label>
                    @empty
                    <p class="px-4 py-6 text-center text-gray-400 text-sm">No hay productos disponibles.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-3">
        <a href="{{ route('categories.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Cancelar</a>
        <button type="submit" class="flex items-center gap-2 px-6 py-2.5 bg-[#1B4332] text-white rounded-lg text-sm font-semibold hover:bg-[#245a44] transition-colors">
            <span class="material-symbols-outlined text-[18px]">save</span>
            {{ $buttonText }}
        </button>
    </div>
</form>
