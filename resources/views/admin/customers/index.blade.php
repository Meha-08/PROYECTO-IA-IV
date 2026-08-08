@extends('layouts.admin', ['sidebar_active' => 'clientes'])

@section('title', 'Contrive - Usuarios')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Usuarios</h1>
@endsection

@section('header-right')
<form method="GET" action="{{ route('customers.index') }}" class="flex items-center gap-2">
    <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar usuario..." class="pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm w-52 focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
    </div>
    <a href="{{ route('customers.create') }}" class="flex items-center gap-2 px-4 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]">person_add</span>
        Nuevo Usuario
    </a>
</form>
@endsection

@section('content')
@include('admin.partials.flash')

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-blue-600 text-xl">people</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs text-gray-500">Total Usuarios</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-emerald-600 text-xl">person_add</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['newThisMonth'] }}</p><p class="text-xs text-gray-500">Nuevos este mes</p></div>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-heading font-bold text-gray-900">Lista de Usuarios</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ $customers->total() }} usuario(s)</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">ID</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Usuario</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Correo</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Estado</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Registrado</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($customers as $customer)
                <tr class="hover:bg-gray-50 transition-colors" data-row>
                    <td class="px-5 py-3 text-gray-400 font-mono">{{ $customer->id }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            @php $initials = collect(explode(' ', $customer->name))->take(2)->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))->join(''); @endphp
                            <div class="w-9 h-9 rounded-full bg-accent flex items-center justify-center text-white font-bold text-xs flex-shrink-0">{{ $initials }}</div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $customer->name }}</p>
                                @if ($customer->id === auth()->id())
                                <p class="text-xs text-accent font-semibold">Tú</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $customer->email }}</td>
                    <td class="px-5 py-3">
                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold {{ $customer->estado === 'inactivo' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">{{ ucfirst($customer->estado ?? 'activo') }}</span>
                    </td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $customer->created_at->format('d/m/Y') }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('customers.edit', $customer) }}" title="Editar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            @if ($customer->id !== auth()->id())
                            <form method="POST" action="{{ route('customers.destroy', $customer) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="confirmDelete(event, '¿Eliminar este usuario?')" title="Eliminar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">No hay usuarios registrados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($customers->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $customers->links() }}
    </div>
    @endif
</div>
@endsection
