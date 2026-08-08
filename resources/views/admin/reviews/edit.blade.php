@extends('layouts.admin', ['sidebar_active' => 'resenas'])

@section('title', 'Contrive - Editar Reseña')

@section('header-left')
<a href="{{ route('reviews.index') }}" class="flex items-center gap-2 text-accent text-sm font-semibold hover:underline mb-1">
    <span class="material-symbols-outlined text-[16px]">arrow_back</span>Volver a Reseñas
</a>
<h1 class="text-lg font-heading font-bold text-gray-900">Editar Reseña</h1>
@endsection

@section('content')
@include('admin.partials.flash')
@include('admin.reviews._form', [
    'action' => route('reviews.update', $review),
    'method' => 'PUT',
    'buttonText' => 'Guardar Cambios',
    'review' => $review,
])
@endsection
