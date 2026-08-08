@extends('layouts.admin', ['sidebar_active' => 'configuracion'])

@section('title', 'Contrive - Configuración')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Configuración de la Tienda</h1>
@endsection

@section('content')
@include('admin.partials.flash')
@include('admin.partials.errors')

<form method="POST" action="{{ route('settings.update') }}">
    @csrf

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Información General</h3>
            <div class="space-y-4">
                @foreach ($fields as $key => $field)
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ $field['label'] }}</label>
                    <input type="{{ $field['type'] }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                </div>
                @endforeach
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <button type="submit" class="flex items-center gap-2 px-6 py-2.5 bg-[#1B4332] text-white rounded-lg text-sm font-semibold hover:bg-[#245a44] transition-colors">
                <span class="material-symbols-outlined text-[18px]">save</span>
                Guardar Configuración
            </button>
        </div>
    </div>
</form>
@endsection
