@extends('layouts.admin', ['sidebar_active' => 'contactos'])

@section('title', 'Contrive - Contactos')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Contactos</h1>
@endsection

@section('header-right')
<form method="GET" action="{{ route('contacts.index') }}" class="flex items-center gap-2">
    <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar contacto o producto..." class="pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm w-56 focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
    </div>
    <a href="{{ route('contacts.create') }}" class="flex items-center gap-2 px-4 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors whitespace-nowrap">
        <span class="material-symbols-outlined text-[18px]">add</span>
        Nuevo Contacto
    </a>
</form>
@endsection

@section('content')
@include('admin.partials.flash')

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-blue-600 text-xl">contacts</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['total'] }}</p><p class="text-xs text-gray-500">Total Contactos</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-emerald-600 text-xl">chat</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['withWhatsapp'] }}</p><p class="text-xs text-gray-500">Con WhatsApp</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-indigo-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-indigo-600 text-xl">inventory_2</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900">{{ $stats['products'] }}</p><p class="text-xs text-gray-500">Productos con contacto</p></div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse ($contacts as $contact)
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-start justify-between gap-2">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-heading font-bold text-white bg-gradient-to-br from-[#1B4332] to-accentLight">C</div>
                <div>
                    <p class="font-heading font-bold text-gray-900 text-sm leading-tight">{{ $contact->product->title ?? 'Producto eliminado' }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $contact->contact_name ?? 'Sin nombre de contacto' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <a href="{{ route('contacts.edit', $contact) }}" title="Editar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                </a>
                <form method="POST" action="{{ route('contacts.destroy', $contact) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="confirmDelete(event, '¿Eliminar este contacto?')" title="Eliminar" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-500 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                </form>
            </div>
        </div>
        <div class="mt-4 space-y-2 text-sm">
            <div class="flex items-center gap-2 text-gray-600">
                <span class="material-symbols-outlined text-[16px] text-gray-400">call</span>
                {{ $contact->phone }}
            </div>
            @if ($contact->whatsapp)
            <div class="flex items-center gap-2 text-gray-600">
                <span class="material-symbols-outlined text-[16px] text-emerald-500">chat</span>
                {{ $contact->whatsapp }}
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->whatsapp) }}" target="_blank" class="ml-auto text-emerald-600 hover:underline text-xs font-semibold">Abrir</a>
            </div>
            @else
            <div class="flex items-center gap-2 text-gray-400">
                <span class="material-symbols-outlined text-[16px]">chat</span>
                Sin WhatsApp
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="md:col-span-2 xl:col-span-3 bg-white rounded-xl border border-gray-200 py-16 text-center">
        <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">contacts</span>
        <p class="text-gray-500 text-lg font-heading">No hay contactos registrados</p>
        <p class="text-gray-400 text-sm mt-1">Crea tu primer contacto con el botón de arriba</p>
    </div>
    @endforelse
</div>

@if ($contacts->hasPages())
<div class="mt-6">
    {{ $contacts->links() }}
</div>
@endif
@endsection
