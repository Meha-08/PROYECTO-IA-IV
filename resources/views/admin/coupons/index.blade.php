@extends('layouts.admin', ['sidebar_active' => 'cupones'])

@section('title', 'Contrive - Cupones')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Cupones</h1>
@endsection

@section('header-right')
<form method="GET" action="{{ route('coupons.index') }}" class="flex items-center gap-2">
    <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar cupón..." class="pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm w-48 focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
    </div>
    <a href="{{ route('coupons.create') }}" class="flex items-center gap-2 px-4 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Nuevo Cupón
    </a>
</form>
@endsection

@section('content')
@include('admin.partials.flash')

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-blue-600 text-xl">local_offer</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs text-gray-500">Total Cupones</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-emerald-600 text-xl">check_circle</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['active'] }}</p><p class="text-xs text-gray-500">Activos</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-indigo-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-indigo-600 text-xl">confirmation_number</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['used'] }}</p><p class="text-xs text-gray-500">Usos registrados</p></div>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-heading font-bold text-gray-900">Lista de Cupones</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ $coupons->total() }} cupón(es)</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Código</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Descuento</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Pedido mínimo</th>
                    <th class="text-center px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Usos</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Vigencia</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Estado</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($coupons as $coupon)
                @php
                $active = $coupon->is_active
                    && (!$coupon->starts_at || $coupon->starts_at <= now())
                    && (!$coupon->expires_at || $coupon->expires_at >= now());
                @endphp
                <tr class="hover:bg-gray-50 transition-colors" data-row>
                    <td class="px-5 py-3">
                        <span class="px-2.5 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-md font-mono">{{ $coupon->code }}</span>
                    </td>
                    <td class="px-5 py-3 font-semibold text-gray-900">
                        @if ($coupon->type === 'percent')
                        {{ number_format($coupon->value, 0) }}%
                        @else
                        ${{ number_format($coupon->value, 2) }}
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $coupon->min_amount > 0 ? '$' . number_format($coupon->min_amount, 2) : 'Sin mínimo' }}</td>
                    <td class="px-5 py-3 text-center text-gray-600">{{ $coupon->uses_count }}@if ($coupon->max_uses) / {{ $coupon->max_uses }}@endif</td>
                    <td class="px-5 py-3 text-xs text-gray-500">
                        @if ($coupon->starts_at && $coupon->expires_at)
                        {{ $coupon->starts_at->format('d/m/Y') }} - {{ $coupon->expires_at->format('d/m/Y') }}
                        @elseif ($coupon->expires_at)
                        Hasta {{ $coupon->expires_at->format('d/m/Y') }}
                        @else
                        Sin vencimiento
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <span class="px-2.5 py-1 {{ $active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }} text-xs font-semibold rounded-full">{{ $active ? 'Válido' : 'Inactivo' }}</span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('coupons.edit', $coupon) }}" title="Editar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <form method="POST" action="{{ route('coupons.destroy', $coupon) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="confirmDelete(event, '¿Eliminar este cupón?')" title="Eliminar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-gray-400 text-sm">No hay cupones registrados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($coupons->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $coupons->links() }}
    </div>
    @endif
</div>
@endsection
