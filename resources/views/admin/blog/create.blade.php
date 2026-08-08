@extends('layouts.admin', ['sidebar_active' => 'blog'])

@section('title', 'Contrive - Nuevo Artículo')

@section('header-left')
<a href="{{ route('blog.index') }}" class="flex items-center gap-2 text-accent text-sm font-semibold hover:underline mb-1">
    <span class="material-symbols-outlined text-[16px]">arrow_back</span>Volver al Blog
</a>
<h1 class="text-lg font-heading font-bold text-gray-900">Nuevo Artículo</h1>
@endsection

@section('content')
@include('admin.partials.flash')
@include('admin.blog._form', [
    'action' => route('blog.store'),
    'buttonText' => 'Crear Artículo',
    'post' => null,
])
@endsection
