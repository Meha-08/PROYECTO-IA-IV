@extends('layouts.admin', ['sidebar_active' => 'pedidos'])

@section('title', 'Contrive - ' . $order->order_number)

@section('header-left')
<a href="{{ route('orders.index') }}" class="flex items-center gap-2 text-accent text-sm font-semibold hover:underline mb-1">
    <span class="material-symbols-outlined text-[16px]">arrow_back</span>Volver a Pedidos
</a>
<h1 class="text-lg font-heading font-bold text-gray-900">Pedido {{ $order->order_number }}</h1>
@endsection

@section('content')
@include('admin.partials.flash')
@include('admin.partials.errors')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-heading font-bold text-gray-900">Artículos del Pedido</h3>
                <span class="text-xs text-gray-400">{{ $order->items->count() }} artículo(s)</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Producto</th>
                            <th class="text-center px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Cantidad</th>
                            <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Precio</th>
                            <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($order->items as $item)
                        <tr>
                            <td class="px-5 py-3 font-medium text-gray-900">{{ $item->product_title }}</td>
                            <td class="px-5 py-3 text-center text-gray-600">{{ $item->quantity }}</td>
                            <td class="px-5 py-3 text-right text-gray-600">${{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-5 py-3 text-right font-semibold text-gray-900">${{ number_format($item->total_price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-5 py-3 text-right text-gray-500 font-semibold">Subtotal</td>
                            <td class="px-5 py-3 text-right text-gray-700">${{ number_format($order->subtotal, 2) }}</td>
                        </tr>
                        @if ((float) $order->discount > 0)
                        <tr>
                            <td colspan="3" class="px-5 py-3 text-right text-gray-500 font-semibold">Descuento</td>
                            <td class="px-5 py-3 text-right text-red-600">-${{ number_format($order->discount, 2) }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="3" class="px-5 py-3 text-right font-bold text-gray-900">Total</td>
                            <td class="px-5 py-3 text-right font-bold text-accent text-base">${{ number_format($order->total_price, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Actualizar Pedido</h3>
            <form method="POST" action="{{ route('orders.update', $order) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre *</label>
                    <input type="text" name="customer_name" value="{{ $order->customer_name }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Teléfono *</label>
                    <input type="text" name="customer_phone" value="{{ $order->customer_phone }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Dirección</label>
                    <input type="text" name="customer_address" value="{{ $order->customer_address }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Estado *</label>
                    <select name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                        @foreach ($statusLabels as $key => $label)
                        <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-5 py-2.5 bg-[#1B4332] text-white rounded-lg text-sm font-semibold hover:bg-[#245a44] transition-colors">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Información</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Número</dt><dd class="font-mono font-semibold text-gray-900">{{ $order->order_number }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Fecha</dt><dd class="text-gray-900">{{ $order->created_at->format('d/m/Y H:i') }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Cliente</dt><dd class="text-gray-900">{{ $order->customer_name }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Teléfono</dt><dd class="text-gray-900">{{ $order->customer_phone }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Dirección</dt><dd class="text-gray-900 text-right max-w-[180px]">{{ $order->customer_address ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Estado</dt><dd class="text-gray-900 font-semibold">{{ $statusLabels[$order->status] ?? $order->status }}</dd></div>
            </dl>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-3">Zona de Peligro</h3>
            <form method="POST" action="{{ route('orders.destroy', $order) }}">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="confirmDelete(event, '¿Eliminar este pedido permanentemente?')" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-red-50 text-red-600 border border-red-200 rounded-lg text-sm font-semibold hover:bg-red-100 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                    Eliminar Pedido
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
