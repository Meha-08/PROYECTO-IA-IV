@extends('layouts.admin', ['sidebar_active' => 'resumen'])

@section('title', 'Contrive - Panel de Administración')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Resumen</h1>
@endsection

@section('content')
{{-- Welcome --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-heading font-bold text-gray-900">{{ $greeting }}, {{ auth()->user()->name }}</h2>
        <p class="text-sm text-gray-500 mt-1">Aquí está el resumen de tu tienda hoy.</p>
    </div>
    <div class="flex items-center gap-2 mt-3 sm:mt-0 bg-white px-3 py-2 rounded-lg border border-gray-200">
        <span class="material-symbols-outlined text-gray-400 text-sm">calendar_today</span>
        <span class="text-xs text-gray-600 font-semibold">{{ $dateFormatted }}</span>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="stat-card bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-5 border border-amber-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-amber-500 rounded-xl flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-white text-xl">inventory_2</span></div>
            <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2 py-1 rounded-full">{{ $activeProducts }} activos</span>
        </div>
        <p class="text-2xl font-heading font-bold text-gray-900">{{ $totalProducts }}</p>
        <p class="text-xs text-amber-700 mt-1 font-medium">Total Productos</p>
        <div class="mt-3 h-2 bg-amber-200 rounded-full overflow-hidden">
            <div class="h-full bg-amber-500 rounded-full" style="width:{{ $totalProducts > 0 ? ($activeProducts / $totalProducts * 100) : 0 }}%"></div>
        </div>
    </div>
    <div class="stat-card bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-5 border border-blue-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-blue-500 rounded-xl flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-white text-xl">local_offer</span></div>
            <span class="text-xs font-bold text-amber-700 bg-amber-100 px-2 py-1 rounded-full">{{ $productsWithDiscount }} con descuento</span>
        </div>
        <p class="text-2xl font-heading font-bold text-gray-900">${{ number_format($avgPrice, 2) }}</p>
        <p class="text-xs text-blue-700 mt-1 font-medium">Precio Promedio</p>
        <div class="mt-3 h-2 bg-blue-200 rounded-full overflow-hidden">
            <div class="h-full bg-blue-500 rounded-full" style="width:{{ min($avgPrice / 20, 100) }}%"></div>
        </div>
    </div>
    <div class="stat-card bg-gradient-to-br from-emerald-50 to-green-50 rounded-xl p-5 border border-emerald-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-emerald-500 rounded-xl flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-white text-xl">shopping_cart</span></div>
        </div>
        <p class="text-2xl font-heading font-bold text-gray-900">{{ $totalCartItems }}</p>
        <p class="text-xs text-emerald-700 mt-1 font-medium">Items en Carrito</p>
        <div class="mt-3 h-2 bg-emerald-200 rounded-full overflow-hidden">
            <div class="h-full bg-emerald-500 rounded-full" style="width:{{ min($totalCartItems * 10, 100) }}%"></div>
        </div>
    </div>
    <div class="stat-card bg-gradient-to-br from-rose-50 to-pink-50 rounded-xl p-5 border border-rose-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-rose-500 rounded-xl flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-white text-xl">notifications</span></div>
            @if($notificationStats['pending'] > 0)
            <span class="text-xs font-bold text-red-700 bg-red-100 px-2 py-1 rounded-full">{{ $notificationStats['pending'] }} pendientes</span>
            @endif
        </div>
        <p class="text-2xl font-heading font-bold text-gray-900">{{ $notificationStats['pending'] + $notificationStats['sent'] + $notificationStats['read'] }}</p>
        <p class="text-xs text-rose-700 mt-1 font-medium">Notificaciones</p>
        <div class="mt-3 h-2 bg-rose-200 rounded-full overflow-hidden">
            <div class="h-full bg-rose-500 rounded-full" style="width:{{ ($notificationStats['pending'] + $notificationStats['sent'] + $notificationStats['read']) > 0 ? (($notificationStats['sent'] + $notificationStats['read']) / ($notificationStats['pending'] + $notificationStats['sent'] + $notificationStats['read']) * 100) : 0 }}%"></div>
        </div>
    </div>
</div>

{{-- Tables Row --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Notificaciones Recientes --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-heading font-bold text-gray-900">Notificaciones Recientes</h3>
                <p class="text-xs text-gray-400 mt-0.5">Últimas consultas de clientes</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Producto</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Mensaje</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentNotifications as $notif)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $notif->product->title ?? 'N/A' }}</td>
                        <td class="px-5 py-3 text-gray-500 truncate max-w-[200px]">{{ $notif->message ?? 'Sin mensaje' }}</td>
                        <td class="px-5 py-3">
                            @if($notif->status === 'pending')
                                <span class="px-2.5 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full">Pendiente</span>
                            @elseif($notif->status === 'sent')
                                <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">Enviado</span>
                            @else
                                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">Leído</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-gray-400 text-sm">No hay notificaciones aún</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Productos Recientes --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-heading font-bold text-gray-900">Productos Recientes</h3>
                <p class="text-xs text-gray-400 mt-0.5">Últimos productos agregados</p>
            </div>
            <a href="{{ route('productos') }}" class="text-xs font-semibold text-accent hover:underline">Ver todos</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Producto</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Precio</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($topProducts as $prod)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $prod->title }}</td>
                        <td class="px-5 py-3">
                            @if($prod->discount_price)
                                <span class="text-accent font-bold">${{ number_format($prod->discount_price, 2) }}</span>
                                <span class="text-gray-400 text-xs line-through ml-1">${{ number_format($prod->price, 2) }}</span>
                            @else
                                <span class="text-accent font-bold">${{ number_format($prod->price, 2) }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            @if($prod->is_active)
                                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">Activo</span>
                            @else
                                <span class="px-2.5 py-1 bg-red-100 text-red-600 text-xs font-semibold rounded-full">Inactivo</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-gray-400 text-sm">No hay productos aún</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
