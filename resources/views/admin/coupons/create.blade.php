@extends('layouts.admin', ['sidebar_active' => 'cupones'])

@section('title', 'Contrive - Nuevo Cupón')

@section('header-left')
<a href="{{ route('coupons.index') }}" class="flex items-center gap-2 text-accent text-sm font-semibold hover:underline mb-1">
    <span class="material-symbols-outlined text-[16px]">arrow_back</span>Volver a Cupones
</a>
<h1 class="text-lg font-heading font-bold text-gray-900">Nuevo Cupón</h1>
@endsection

@section('content')
@include('admin.partials.flash')
@include('admin.coupons._form', [
    'action' => route('coupons.store'),
    'buttonText' => 'Crear Cupón',
    'coupon' => null,
])
@endsection
