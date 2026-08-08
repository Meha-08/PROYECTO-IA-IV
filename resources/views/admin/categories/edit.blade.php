@extends('layouts.admin', ['sidebar_active' => 'categorias'])

@section('title', 'Contrive - Editar Categoría')

@section('header-left')
<a href="{{ route('categories.index') }}" class="flex items-center gap-2 text-accent text-sm font-semibold hover:underline mb-1">
    <span class="material-symbols-outlined text-[16px]">arrow_back</span>Volver a Categorías
</a>
<h1 class="text-lg font-heading font-bold text-gray-900">Editar Categoría</h1>
@endsection

@section('content')
@include('admin.partials.flash')
@include('admin.categories._form', [
    'action' => route('categories.update', $category),
    'method' => 'PUT',
    'buttonText' => 'Guardar Cambios',
    'category' => $category,
    'assigned' => $assigned,
])
@endsection
