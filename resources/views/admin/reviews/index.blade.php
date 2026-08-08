@extends('layouts.admin', ['sidebar_active' => 'resenas'])

@section('title', 'Contrive - Reseñas')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Reseñas</h1>
@endsection

@section('header-right')
<form method="GET" action="{{ route('reviews.index') }}" class="flex items-center gap-2">
    <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar reseña..." class="pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm w-48 focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
    </div>
    <select name="approved" onchange="this.form.submit()" class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
        <option value="">Todos los estados</option>
        <option value="1" @selected(request('approved') === '1')>Aprobadas</option>
        <option value="0" @selected(request('approved') === '0')>Pendientes</option>
    </select>
    <a href="{{ route('reviews.create') }}" class="flex items-center gap-2 px-4 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Nueva Reseña
    </a>
</form>
@endsection

@section('content')
@include('admin.partials.flash')

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-blue-600 text-xl">star</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs text-gray-500">Total Reseñas</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-emerald-600 text-xl">thumb_up</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['approved'] }}</p><p class="text-xs text-gray-500">Aprobadas</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-amber-600 text-xl">pending</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['pending'] }}</p><p class="text-xs text-gray-500">Pendientes</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-indigo-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-indigo-600 text-xl">grade</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['avg'] }} / 5</p><p class="text-xs text-gray-500">Calificación promedio</p></div>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-heading font-bold text-gray-900">Lista de Reseñas</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ $reviews->total() }} reseña(s)</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Producto</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Cliente</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Calificación</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Comentario</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Estado</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($reviews as $review)
                <tr class="hover:bg-gray-50 transition-colors" data-row>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $review->product->title ?? 'N/A' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $review->user->name ?? 'Anónimo' }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-0.5 text-amber-500">
                            @for ($i = 1; $i <= 5; $i++)
                            <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' {{ $i <= $review->rating ? 1 : 0 }}">{{ $i <= $review->rating ? 'star' : 'star_outline' }}</span>
                            @endfor
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-500 max-w-[260px] truncate">{{ $review->comment ?? '—' }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2.5 py-1 {{ $review->is_approved ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }} text-xs font-semibold rounded-full">{{ $review->is_approved ? 'Aprobada' : 'Pendiente' }}</span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('reviews.edit', $review) }}" title="Editar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <form method="POST" action="{{ route('reviews.destroy', $review) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="confirmDelete(event, '¿Eliminar esta reseña?')" title="Eliminar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">No hay reseñas registradas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($reviews->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $reviews->links() }}
    </div>
    @endif
</div>
@endsection
