@include('admin.partials.errors')

@php
$contact = $contact ?? null;
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @if (isset($method))
    @method($method)
    @endif

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Información del Contacto</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Producto *</label>
                    <select name="product_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                        <option value="">Seleccionar producto</option>
                        @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id', $contact->product_id ?? '') == $product->id)>{{ $product->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Teléfono *</label>
                        <input type="text" name="phone" value="{{ old('phone', $contact->phone ?? '') }}" required placeholder="+51 999 999 999" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp ?? '') }}" placeholder="+51 999 999 999" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre de Contacto</label>
                    <input type="text" name="contact_name" value="{{ old('contact_name', $contact->contact_name ?? '') }}" placeholder="Ej: Juan Pérez" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <a href="{{ route('contacts.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Cancelar</a>
            <button type="submit" class="flex items-center gap-2 px-6 py-2.5 bg-[#1B4332] text-white rounded-lg text-sm font-semibold hover:bg-[#245a44] transition-colors">
                <span class="material-symbols-outlined text-[18px]">save</span>
                {{ $buttonText }}
            </button>
        </div>
    </div>
</form>
