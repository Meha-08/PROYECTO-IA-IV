@extends('layouts.admin', ['sidebar_active' => 'pedidos'])

@section('title', 'Contrive - Pedidos')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Pedidos</h1>
@endsection

@section('header-right')
<form method="GET" action="{{ route('orders.index') }}" class="flex items-center gap-2">
    <div class="relative hidden sm:block">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar pedido o cliente..." class="pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm w-56 focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
    </div>
    <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
        <option value="">Todos los estados</option>
        @foreach ($statusLabels as $key => $label)
        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <a href="{{ route('orders.create') }}" class="flex items-center gap-2 px-4 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Nuevo Pedido
    </a>
</form>
@endsection

@section('content')
@include('admin.partials.flash')

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-blue-600 text-xl">receipt_long</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs text-gray-500">Total Pedidos</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-amber-600 text-xl">pending_actions</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['pending'] }}</p><p class="text-xs text-gray-500">Pendientes</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-emerald-600 text-xl">check_circle</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['completed'] }}</p><p class="text-xs text-gray-500">Completados</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-indigo-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-indigo-600 text-xl">payments</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">${{ number_format($stats['revenue'], 2) }}</p><p class="text-xs text-gray-500">Ingresos</p></div>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-heading font-bold text-gray-900">Lista de Pedidos</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ $orders->total() }} registro(s)</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Pedido</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Cliente</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Artículos</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Estado</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Fecha</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                <tr class="hover:bg-gray-50 transition-colors" data-row>
                    <td class="px-5 py-3"><a href="{{ route('orders.show', $order) }}" class="font-mono font-semibold text-accent hover:underline">{{ $order->order_number }}</a></td>
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-900">{{ $order->customer_name }}</p>
                        <p class="text-xs text-gray-400">{{ $order->customer_phone }}</p>
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $order->items_count }}</td>
                    <td class="px-5 py-3 font-bold text-gray-900">${{ number_format($order->total_price, 2) }}</td>
                    <td class="px-5 py-3">
                        @php
                        $badge = match ($order->status) {
                            'pending' => 'bg-amber-100 text-amber-700',
                            'processing' => 'bg-blue-100 text-blue-700',
                            'completed' => 'bg-emerald-100 text-emerald-700',
                            'cancelled' => 'bg-red-100 text-red-600',
                            default => 'bg-gray-100 text-gray-600',
                        };
                        @endphp
                        <span class="px-2.5 py-1 {{ $badge }} text-xs font-semibold rounded-full">{{ $statusLabels[$order->status] ?? $order->status }}</span>
                    </td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('orders.show', $order) }}" title="Ver detalle" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                            </a>
                            <form method="POST" action="{{ route('orders.destroy', $order) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="confirmDelete(event, '¿Eliminar este pedido?')" title="Eliminar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-gray-400 text-sm">No hay pedidos registrados todavía.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($orders->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
