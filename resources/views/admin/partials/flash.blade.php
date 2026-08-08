@if (session('success'))
<div class="mb-5 bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-center gap-3">
    <span class="material-symbols-outlined text-emerald-600 text-xl">check_circle</span>
    <p class="text-sm font-semibold text-emerald-700">{{ session('success') }}</p>
</div>
@endif

@if (session('error'))
<div class="mb-5 bg-red-50 border border-red-200 rounded-xl p-4 flex items-center gap-3">
    <span class="material-symbols-outlined text-red-600 text-xl">error</span>
    <p class="text-sm font-semibold text-red-700">{{ session('error') }}</p>
</div>
@endif
