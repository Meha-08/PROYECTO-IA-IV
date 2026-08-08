@extends('layouts.admin', ['sidebar_active' => 'pedidos'])

@section('title', 'Contrive - Nuevo Pedido')

@section('header-left')
<a href="{{ route('orders.index') }}" class="flex items-center gap-2 text-accent text-sm font-semibold hover:underline mb-1">
    <span class="material-symbols-outlined text-[16px]">arrow_back</span>Volver a Pedidos
</a>
<h1 class="text-lg font-heading font-bold text-gray-900">Nuevo Pedido</h1>
@endsection

@section('content')
@include('admin.partials.flash')
@include('admin.partials.errors')

<form method="POST" action="{{ route('orders.store') }}">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Datos del Cliente</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre *</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Nombre del cliente" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Teléfono *</label>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="+591 70000000" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Dirección</label>
                        <textarea name="customer_address" rows="3" placeholder="Dirección de entrega..." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent resize-none">{{ old('customer_address') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Estado *</label>
                        <select name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                            <option value="pending" @selected(old('status') === 'pending')>Pendiente</option>
                            <option value="processing" @selected(old('status') === 'processing')>En Proceso</option>
                            <option value="completed" @selected(old('status') === 'completed')>Completado</option>
                            <option value="cancelled" @selected(old('status') === 'cancelled')>Cancelado</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-heading font-bold text-gray-900">Productos del Pedido</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Selecciona productos y cantidades</p>
                    </div>
                    <button type="button" onclick="addOrderRow()" class="flex items-center gap-2 px-3 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors">
                        <span class="material-symbols-outlined text-[16px]">add</span>
                        Agregar Producto
                    </button>
                </div>
                <div class="p-6 space-y-4" id="orderRows"></div>
                <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-6 bg-gray-50">
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase">Total</p>
                        <p id="orderTotal" class="text-2xl font-heading font-bold text-gray-900">$0.00</p>
                    </div>
                    <button type="submit" class="flex items-center gap-2 px-6 py-3 bg-[#1B4332] text-white rounded-lg text-sm font-semibold hover:bg-[#245a44] transition-colors">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Crear Pedido
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
@php
$productsJson = $products->map(fn ($p) => [
    'id' => $p->id,
    'title' => $p->title,
    'price' => (float) ($p->discount_price ?? $p->price),
])->values();
@endphp
<script>
const products = @json($productsJson);

let orderRowCount = 0;

function addOrderRow(selectedId = null) {
    const wrap = document.getElementById('orderRows');
    const idx = orderRowCount++;
    const options = products.map(p =>
        `<option value="${p.id}" data-price="${p.price}" ${String(p.id) === String(selectedId) ? 'selected' : ''}>${p.title}</option>`
    ).join('');

    const row = document.createElement('div');
    row.className = 'flex items-end gap-3 p-3 border border-gray-200 rounded-lg bg-gray-50/50';
    row.dataset.row = idx;
    row.innerHTML = `
        <div class="flex-1">
            <label class="block text-xs font-semibold text-gray-500 mb-1">Producto</label>
            <select name="items[${idx}][product_id]" onchange="updateRowPrice(${idx})" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                ${options}
            </select>
        </div>
        <div class="w-24">
            <label class="block text-xs font-semibold text-gray-500 mb-1">Precio</label>
            <input type="text" value="$0.00" readonly class="w-full px-3 py-2.5 bg-gray-100 border border-gray-200 rounded-lg text-sm text-gray-600 font-medium">
        </div>
        <div class="w-24">
            <label class="block text-xs font-semibold text-gray-500 mb-1">Cantidad</label>
            <input type="number" name="items[${idx}][quantity]" value="1" min="1" max="99" onchange="updateOrderTotal()" class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
        </div>
        <button type="button" onclick="removeOrderRow(this)" class="w-9 h-[42px] flex items-center justify-center rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
            <span class="material-symbols-outlined">close</span>
        </button>
    `;
    wrap.appendChild(row);
    updateRowPrice(idx);
    updateOrderTotal();
}

function updateRowPrice(idx) {
    const row = document.querySelector(`#orderRows [data-row="${idx}"]`);
    if (!row) return;
    const select = row.querySelector('select');
    const price = parseFloat(select.selectedOptions[0].dataset.price) || 0;
    row.querySelector('input[type="text"]').value = '$' + price.toFixed(2);
    updateOrderTotal();
}

function removeOrderRow(btn) {
    btn.closest('[data-row]').remove();
    updateOrderTotal();
}

function updateOrderTotal() {
    let total = 0;
    document.querySelectorAll('#orderRows [data-row]').forEach(row => {
        const price = parseFloat(row.querySelector('select').selectedOptions[0].dataset.price) || 0;
        const qty = parseInt(row.querySelector('input[type="number"]').value) || 0;
        total += price * qty;
    });
    document.getElementById('orderTotal').textContent = '$' + total.toFixed(2);
}

addOrderRow();
</script>
@endsection
