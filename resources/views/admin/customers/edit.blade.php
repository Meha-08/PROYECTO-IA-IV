@extends('layouts.admin', ['sidebar_active' => 'clientes'])

@section('title', 'Contrive - Editar Usuario')

@section('header-left')
<a href="{{ route('customers.index') }}" class="flex items-center gap-2 text-accent text-sm font-semibold hover:underline mb-1">
    <span class="material-symbols-outlined text-[16px]">arrow_back</span>Volver a Usuarios
</a>
<h1 class="text-lg font-heading font-bold text-gray-900">Editar Usuario</h1>
@endsection

@section('content')
@include('admin.partials.flash')
@include('admin.customers._form', [
    'action' => route('customers.update', $customer),
    'method' => 'PUT',
    'buttonText' => 'Guardar Cambios',
    'customer' => $customer,
])
@endsection
