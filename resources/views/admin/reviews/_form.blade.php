@include('admin.partials.errors')

@php
$review = $review ?? null;
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @if (isset($method))
    @method($method)
    @endif

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-4">Información de la Reseña</h3>
            <div class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Producto *</label>
                        <select name="product_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                            <option value="">Seleccionar producto</option>
                            @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(old('product_id', $review->product_id ?? '') == $product->id)>{{ $product->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Cliente</label>
                        <select name="user_id" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                            <option value="">Anónimo</option>
                            @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $review->user_id ?? '') == $user->id)>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Calificación *</label>
                    <div class="flex items-center gap-2">
                        @for ($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer">
                            <input type="radio" name="rating" value="{{ $i }}" @checked(old('rating', $review->rating ?? 5) == $i) class="peer sr-only">
                            <span class="material-symbols-outlined text-3xl text-gray-300 peer-checked:text-amber-500" style="font-variation-settings: 'FILL' 1">star</span>
                        </label>
                        @endfor
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Comentario</label>
                    <textarea name="comment" rows="4" placeholder="Opinión del cliente..." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent resize-none">{{ old('comment', $review->comment ?? '') }}</textarea>
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_approved" value="1" id="isApproved" @checked(old('is_approved', $review->is_approved ?? true)) class="w-4 h-4 text-accent rounded border-gray-300 focus:ring-accent">
                    <label for="isApproved" class="text-sm font-semibold text-gray-700">Reseña aprobada</label>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <a href="{{ route('reviews.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Cancelar</a>
            <button type="submit" class="flex items-center gap-2 px-6 py-2.5 bg-[#1B4332] text-white rounded-lg text-sm font-semibold hover:bg-[#245a44] transition-colors">
                <span class="material-symbols-outlined text-[18px]">save</span>
                {{ $buttonText }}
            </button>
        </div>
    </div>
</form>
