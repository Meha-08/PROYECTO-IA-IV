@include('admin.partials.errors')

@php
$coupon = $coupon ?? null;
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @if (isset($method))
    @method($method)
    @endif

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Información del Cupón</h3>
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Código *</label>
                        <input type="text" name="code" value="{{ old('code', $coupon->code ?? '') }}" required placeholder="Ej: DESCUENTO20" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent uppercase">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tipo *</label>
                        <select name="type" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                            <option value="percent" @selected(old('type', $coupon->type ?? '') === 'percent')>Porcentaje (%)</option>
                            <option value="fixed" @selected(old('type', $coupon->type ?? '') === 'fixed')>Monto fijo ($)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Valor *</label>
                        <input type="number" name="value" value="{{ old('value', $coupon->value ?? '') }}" required min="0" step="0.01" placeholder="0.00" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Pedido mínimo ($)</label>
                        <input type="number" name="min_amount" value="{{ old('min_amount', $coupon->min_amount ?? 0) }}" min="0" step="0.01" placeholder="0.00" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Fecha inicio</label>
                        <input type="date" name="starts_at" value="{{ old('starts_at', $coupon?->starts_at?->format('Y-m-d')) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Fecha expiración</label>
                        <input type="date" name="expires_at" value="{{ old('expires_at', $coupon?->expires_at?->format('Y-m-d')) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Usos máximos</label>
                    <input type="number" name="max_uses" value="{{ old('max_uses', $coupon->max_uses ?? '') }}" min="0" placeholder="Dejar vacío para ilimitado" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" id="isActive" @checked(old('is_active', $coupon->is_active ?? true)) class="w-4 h-4 text-accent rounded border-gray-300 focus:ring-accent">
                    <label for="isActive" class="text-sm font-semibold text-gray-700">Cupón activo</label>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <a href="{{ route('coupons.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Cancelar</a>
            <button type="submit" class="flex items-center gap-2 px-6 py-2.5 bg-[#1B4332] text-white rounded-lg text-sm font-semibold hover:bg-[#245a44] transition-colors">
                <span class="material-symbols-outlined text-[18px]">save</span>
                {{ $buttonText }}
            </button>
        </div>
    </div>
</form>
