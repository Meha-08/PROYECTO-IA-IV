@extends('layouts.admin', ['sidebar_active' => 'blog'])

@section('title', 'Contrive - Editar Artículo')

@section('header-left')
<a href="{{ route('blog.index') }}" class="flex items-center gap-2 text-accent text-sm font-semibold hover:underline mb-1">
    <span class="material-symbols-outlined text-[16px]">arrow_back</span>Volver al Blog
</a>
<h1 class="text-lg font-heading font-bold text-gray-900">Editar Artículo</h1>
@endsection

@section('content')
@include('admin.partials.flash')
@include('admin.blog._form', [
    'action' => route('blog.update', $post),
    'method' => 'PUT',
    'buttonText' => 'Guardar Cambios',
    'post' => $post,
])
@endsection
