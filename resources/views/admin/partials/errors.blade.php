@if ($errors->any())
<div class="mb-5 bg-red-50 border border-red-200 rounded-xl p-4">
    <div class="flex items-start gap-3">
        <span class="material-symbols-outlined text-red-500 text-xl mt-0.5">error</span>
        <div class="flex-1">
            <p class="text-sm font-bold text-red-700">Por favor corrige los siguientes errores:</p>
            <ul class="mt-1 space-y-1">
                @foreach ($errors->all() as $error)
                <li class="text-xs text-red-600">• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endif
