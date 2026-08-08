@extends('layouts.admin', ['sidebar_active' => 'reportes'])

@section('title', 'Contrive - Reportes')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Reportes</h1>
@endsection

@section('header-right')
<form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-2">
    <label class="text-sm text-gray-500 font-semibold">Mostrar</label>
    <select name="months" onchange="this.form.submit()" class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
        @foreach ([3, 6, 12] as $m)
        <option value="{{ $m }}" @selected($months == $m)>{{ $m }} meses</option>
        @endforeach
    </select>
</form>
@endsection

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase">Ingresos Totales</p>
            <div class="w-9 h-9 bg-emerald-100 rounded-lg flex items-center justify-center"><span class="material-symbols-outlined text-emerald-600 text-lg">payments</span></div>
        </div>
        <p class="text-2xl font-heading font-bold text-gray-900">S/ {{ number_format($stats['revenue'], 2) }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase">Pedidos</p>
            <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center"><span class="material-symbols-outlined text-blue-600 text-lg">receipt_long</span></div>
        </div>
        <p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['orders'] }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase">Ticket Promedio</p>
            <div class="w-9 h-9 bg-amber-100 rounded-lg flex items-center justify-center"><span class="material-symbols-outlined text-amber-600 text-lg">receipt</span></div>
        </div>
        <p class="text-2xl font-heading font-bold text-gray-900">S/ {{ number_format($stats['avgOrder'], 2) }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-gray-400 uppercase">Calificación</p>
            <div class="w-9 h-9 bg-indigo-100 rounded-lg flex items-center justify-center"><span class="material-symbols-outlined text-indigo-600 text-lg">star</span></div>
        </div>
        <p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['avgRating'] }} <span class="text-sm font-semibold text-gray-400">/ 5</span></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-heading font-bold text-gray-900 mb-6">Ventas Mensuales</h3>
        <div class="flex items-end justify-between gap-2 h-48">
            @foreach ($labels as $index => $label)
            <div class="flex-1 flex flex-col items-center gap-2 h-full">
                <span class="text-[10px] font-bold text-gray-500">{{ $values[$index] > 0 ? 'S/ ' . number_format($values[$index], 0) : '' }}</span>
                <div class="w-full bg-accent/10 rounded-lg overflow-hidden flex-1 flex items-end">
                    <div class="w-full bg-gradient-to-t from-[#1B4332] to-accentLight rounded-lg transition-all" style="height: {{ max(4, ($values[$index] / $maxValue) * 100) }}%"></div>
                </div>
                <span class="text-[10px] text-gray-400 font-semibold">{{ $label }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-heading font-bold text-gray-900 mb-4">Pedidos por Estado</h3>
        <div class="space-y-3">
            @php
                $totalOrders = $ordersByStatus->sum('count') ?: 1;
                $statusLabels = [
                    'pending' => ['Pendiente', '#f59e0b'],
                    'processing' => ['Procesando', '#3b82f6'],
                    'shipped' => ['Enviado', '#8b5cf6'],
                    'delivered' => ['Entregado', '#10b981'],
                    'cancelled' => ['Cancelado', '#ef4444'],
                ];
            @endphp
            @forelse ($ordersByStatus as $status)
            @php $info = $statusLabels[$status->status] ?? [ucfirst($status->status), '#6b7280']; @endphp
            <div>
                <div class="flex items-center justify-between text-sm mb-1">
                    <span class="font-semibold text-gray-700">{{ $info[0] }}</span>
                    <span class="text-gray-500 font-semibold">{{ $status->count }} pedidos</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full" style="width: {{ ($status->count / $totalOrders) * 100 }}%; background-color: {{ $info[1] }}"></div>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400">Sin datos de pedidos.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-heading font-bold text-gray-900">Productos Más Vendidos</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">#</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Producto</th>
                        <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Unidades</th>
                        <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Ventas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($topProducts as $index => $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-3">
                            <span class="w-7 h-7 inline-flex items-center justify-center rounded-full {{ $index < 3 ? 'bg-[#1B4332] text-white' : 'bg-gray-100 text-gray-500' }} text-xs font-bold">{{ $index + 1 }}</span>
                        </td>
                        <td class="px-6 py-3 font-medium text-gray-900 max-w-[240px] truncate">{{ $item->product_title }}</td>
                        <td class="px-6 py-3 text-right font-semibold text-gray-700">{{ $item->total_qty }}</td>
                        <td class="px-6 py-3 text-right font-bold text-accent">S/ {{ number_format($item->total_sales, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400">Sin ventas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-heading font-bold text-gray-900 mb-4">Resumen General</h3>
        <div class="space-y-4">
            @foreach ([
                ['Productos', $stats['products'], 'inventory_2', 'bg-emerald-100 text-emerald-600'],
                ['Clientes', $stats['customers'], 'group', 'bg-blue-100 text-blue-600'],
                ['Reseñas', $stats['reviews'], 'star', 'bg-amber-100 text-amber-600'],
                ['Usos de cupones', $stats['couponUses'], 'confirmation_number', 'bg-indigo-100 text-indigo-600'],
                ['Artículos publicados', $stats['publishedPosts'], 'campaign', 'bg-pink-100 text-pink-600'],
            ] as $row)
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 {{ $row[3] }} rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-lg">{{ $row[2] }}</span></div>
                <div class="flex-1">
                    <p class="text-2xl font-heading font-bold text-gray-900 leading-none">{{ $row[1] }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $row[0] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
