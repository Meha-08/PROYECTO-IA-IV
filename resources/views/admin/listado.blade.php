@extends('layouts.admin', ['sidebar_active' => 'listado'])

@section('title', 'Contrive - Lista Productos')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Lista Productos</h1>
@endsection

@section('header-right')
<a href="{{ route('productos') }}" class="flex items-center gap-2 px-4 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors">
    <span class="material-symbols-outlined text-[18px]">add</span>
    Agregar Producto
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-heading font-bold text-gray-900">Lista Productos</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ $products->count() }} registro(s) en la base de datos</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">ID</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Producto</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Categoría</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Precio</th>
                    <th class="text-center px-5 py-3 text-xs font-semibold text-gray-500 uppercase">QR</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Contactos</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Estado</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Creado</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $p)
                @php
                $hasDiscount = $p->discount_price && $p->discount_price < $p->price
                    && (!$p->discount_start || $p->discount_start <= now())
                    && (!$p->discount_end || $p->discount_end >= now());
                @endphp
                <tr class="hover:bg-gray-50 transition-colors" data-id="{{ $p->id }}">
                    <td class="px-5 py-3 text-gray-400 font-mono">{{ $p->id }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center overflow-hidden flex-shrink-0">
                                @if($p->image)
                                <img src="{{ $p->image }}" alt="{{ $p->title }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                @else
                                <span class="material-symbols-outlined text-gray-300 text-lg">image_not_supported</span>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900 truncate max-w-[220px]">{{ $p->title }}</p>
                                <p class="text-xs text-gray-400 truncate max-w-[220px]">{{ $p->description }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        @if($p->category)
                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">{{ $p->category }}</span>
                        @else
                        <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        @if($hasDiscount)
                        <span class="text-accent font-bold">${{ number_format($p->discount_price, 2) }}</span>
                        <span class="text-gray-400 text-xs line-through ml-1">${{ number_format($p->price, 2) }}</span>
                        @else
                        <span class="text-gray-900 font-medium">${{ number_format($p->price, 2) }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-center">
                        @if($p->qr_image)
                        <a href="{{ $p->qr_image }}" target="_blank" title="Ver QR en tamaño completo" class="inline-block w-10 h-10 rounded-lg border border-gray-200 overflow-hidden hover:ring-2 hover:ring-accent/50 transition-all">
                            <img src="{{ $p->qr_image }}" alt="QR de {{ $p->title }}" class="w-full h-full object-cover">
                        </a>
                        @else
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-gray-100 text-gray-300" title="Sin QR">
                            <span class="material-symbols-outlined text-lg">qr_code_2</span>
                        </span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        @if($p->contacts->count() > 0)
                        @php $c = $p->contacts->first(); @endphp
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-emerald-600 text-[16px]">call</span>
                            </span>
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900 truncate">{{ $c->phone }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ $c->contact_name }}</p>
                            </div>
                        </div>
                        @if($p->contacts->count() > 1)
                        <span class="mt-1.5 inline-block px-2 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">+{{ $p->contacts->count() - 1 }} más</span>
                        @endif
                        @else
                        <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        @if($p->is_active)
                        <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">Activo</span>
                        @else
                        <span class="px-2.5 py-1 bg-red-100 text-red-600 text-xs font-semibold rounded-full">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <button onclick="toggleProduct({{ $p->id }}, this)" title="{{ $p->is_active ? 'Desactivar' : 'Activar' }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-amber-50 hover:text-amber-600 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">{{ $p->is_active ? 'toggle_on' : 'toggle_off' }}</span>
                            </button>
                            <a href="{{ route('productos') }}" title="Editar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <button onclick="deleteProduct({{ $p->id }}, this)" title="Eliminar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-500 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-5 py-12 text-center text-gray-400 text-sm">No hay productos registrados todavía.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
function api(method, path, body = null) {
    const opts = {
        method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
    };
    if (body) opts.body = JSON.stringify(body);
    return fetch(path, opts).then(res => res.json());
}

async function toggleProduct(id, btn) {
    const result = await api('PATCH', `api/products/${id}/toggle`);
    if (result.success) {
        location.reload();
    }
}

async function deleteProduct(id, btn) {
    if (!confirm('¿Estás seguro de eliminar este producto?')) return;
    const result = await api('DELETE', `api/products/${id}`);
    if (result.success) {
        const row = document.querySelector(`tr[data-id="${id}"]`);
        if (row) row.remove();
    }
}
</script>
@endsection
