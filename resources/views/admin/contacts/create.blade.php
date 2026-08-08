@extends('layouts.admin', ['sidebar_active' => 'contactos'])

@section('title', 'Contrive - Nuevo Contacto')

@section('header-left')
<a href="{{ route('contacts.index') }}" class="flex items-center gap-2 text-accent text-sm font-semibold hover:underline mb-1">
    <span class="material-symbols-outlined text-[16px]">arrow_back</span>Volver a Contactos
</a>
<h1 class="text-lg font-heading font-bold text-gray-900">Nuevo Contacto</h1>
@endsection

@section('content')
@include('admin.partials.flash')
@include('admin.contacts._form', [
    'action' => route('contacts.store'),
    'buttonText' => 'Crear Contacto',
    'contact' => null,
])
@endsection
