@extends('layouts.admin', ['sidebar_active' => 'categorias'])

@section('title', 'Contrive - Categorías')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Categorías</h1>
@endsection

@section('header-right')
<a href="{{ route('categories.create') }}" class="flex items-center gap-2 px-4 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors">
    <span class="material-symbols-outlined text-[18px]">add</span>
    Nueva Categoría
</a>
@endsection

@section('content')
@include('admin.partials.flash')

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-blue-600 text-xl">category</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $categories->total() }}</p><p class="text-xs text-gray-500">Categorías</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-emerald-600 text-xl">inventory_2</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $totalProducts }}</p><p class="text-xs text-gray-500">Productos en el catálogo</p></div>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-heading font-bold text-gray-900">Lista de Categorías</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ $categories->total() }} categoría(s)</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">ID</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Nombre</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Descripción</th>
                    <th class="text-center px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Productos</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($categories as $category)
                <tr class="hover:bg-gray-50 transition-colors" data-row>
                    <td class="px-5 py-3 text-gray-400 font-mono">{{ $category->id }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">{{ $category->name }}</span>
                    </td>
                    <td class="px-5 py-3 text-gray-500 max-w-[300px] truncate">{{ $category->description ?? '—' }}</td>
                    <td class="px-5 py-3 text-center">
                        <span class="font-bold text-gray-900">{{ $category->products_count }}</span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('categories.edit', $category) }}" title="Editar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="confirmDelete(event, '¿Eliminar esta categoría? Los productos quedarán sin categoría.')" title="Eliminar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-gray-400 text-sm">No hay categorías registradas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($categories->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection
