@extends('layouts.admin', ['sidebar_active' => 'productos'])

@section('title', 'Contrive - Productos')

@section('header-left')
<h1 class="text-lg font-heading font-bold text-gray-900">Productos</h1>
@endsection

@section('header-right')
<div class="relative hidden sm:block">
    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
    <input type="text" id="searchInput" placeholder="Buscar productos..." oninput="filterProducts()" class="pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm w-52 focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
</div>
<button onclick="openModal()" class="flex items-center gap-2 px-4 py-2 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors">
    <span class="material-symbols-outlined text-[18px]">add</span>
    Agregar Producto
</button>
@endsection

@section('content')
{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-amber-600 text-xl">inventory_2</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900" id="totalProducts">0</p><p class="text-xs text-gray-500">Total Productos</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-emerald-600 text-xl">check_circle</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900" id="activeProducts">0</p><p class="text-xs text-gray-500">Activos</p></div>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-200 flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-blue-600 text-xl">attach_money</span></div>
        <div><p class="text-2xl font-heading font-bold text-gray-900" id="avgPrice">$0.00</p><p class="text-xs text-gray-500">Precio Promedio</p></div>
    </div>
</div>

{{-- Products Grid --}}
<div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5"></div>

{{-- Empty State --}}
<div id="emptyState" class="hidden text-center py-16">
    <span class="material-symbols-outlined text-6xl text-gray-300 mb-4">inventory_2</span>
    <p class="text-gray-500 text-lg font-heading">No se encontraron productos</p>
    <p class="text-gray-400 text-sm mt-1">Agrega tu primer producto con el botón de arriba</p>
</div>
@endsection

@section('content-bottom')
{{-- Product Modal --}}
<div id="productModal" class="fixed inset-0 z-50 hidden">
    <div class="modal-overlay absolute inset-0 bg-black/50" onclick="closeModal()"></div>
    <div class="modal-content absolute inset-4 sm:inset-8 lg:inset-16 bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
            <div>
                <h2 class="text-xl font-heading font-bold text-gray-900">Agregar Producto</h2>
                <p class="text-xs text-gray-400 mt-0.5">Completa los datos del nuevo producto</p>
            </div>
            <button onclick="closeModal()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors"><span class="material-symbols-outlined text-gray-500">close</span></button>
        </div>
        <div class="flex-1 overflow-y-auto p-6">
            <form id="productForm" onsubmit="return saveProduct(event)">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="space-y-5">
                        <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider">Información del Producto</h3>
                        <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre del Producto *</label><input type="text" id="pName" required placeholder="Ej: Sofá Moderno Mid-Century" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent"></div>
                        <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Descripción *</label><textarea id="pDesc" required rows="3" placeholder="Describe las características del producto..." class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent resize-none"></textarea></div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Precio ($) *</label><input type="number" id="pPrice" required min="0" step="0.01" placeholder="0.00" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent"></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Precio con Descuento ($)</label><input type="number" id="pDiscountPrice" min="0" step="0.01" placeholder="0.00" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Inicio Descuento</label><input type="date" id="pDiscountStart" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent"></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Fin Descuento</label><input type="date" id="pDiscountEnd" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent"></div>
                        </div>
                        <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Imagen (URL)</label><input type="text" id="pImage" placeholder="https://.../mueble.jpg" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent"></div>
                        <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Categoría</label><select id="pCategory" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent"><option value="">Sin categoría</option><option value="Sala de Estar">Sala de Estar</option><option value="Comedor">Comedor</option><option value="Dormitorio">Dormitorio</option><option value="Oficina">Oficina</option></select></div>
                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="pIsActive" checked class="w-4 h-4 text-accent rounded border-gray-300 focus:ring-accent">
                            <label for="pIsActive" class="text-sm font-semibold text-gray-700">Producto Activo</label>
                        </div>
                    </div>
                    <div class="space-y-5">
                        <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider">Contactos de Venta</h3>
                        <p class="text-xs text-gray-400">Números de celular asociados al producto para que los clientes se comuniquen</p>
                        <div id="contactsContainer" class="space-y-3"></div>
                        <button type="button" onclick="addContactRow()" class="flex items-center gap-2 px-3 py-2 text-accent text-sm font-semibold hover:bg-accent/10 rounded-lg transition-colors border border-dashed border-accent/30 w-full justify-center">
                            <span class="material-symbols-outlined text-[16px]">add</span>
                            Agregar Contacto
                        </button>

                        <h3 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mt-4">Código QR de Pago</h3>
                        <div>
                            <div id="qrImageZone" class="upload-zone border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer relative" onclick="document.getElementById('qrImageInput').click()" ondragover="handleDragOver(event, 'qrImageZone')" ondragleave="handleDragLeave(event, 'qrImageZone')" ondrop="handleDrop(event, 'qrImageZone', 'qrImageInput')">
                                <input type="file" id="qrImageInput" accept="image/*" class="hidden" onchange="previewImage(event, 'qrImagePreview', 'qrImageZone')">
                                <div id="qrImagePlaceholder"><span class="material-symbols-outlined text-4xl text-gray-300 mb-2">qr_code_2</span><p class="text-sm text-gray-500 font-semibold">Arrastra el QR o haz clic</p><p class="text-xs text-gray-400 mt-1">PNG, JPG, WEBP (Max. 5MB)</p></div>
                                <div id="qrImagePreview" class="hidden relative"><img src="" alt="QR Preview" class="w-full h-48 object-contain rounded-lg bg-gray-50"><button type="button" onclick="removeImage(event, 'qrImageInput', 'qrImagePreview', 'qrImageZone')" class="absolute top-2 right-2 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-colors"><span class="material-symbols-outlined text-sm">close</span></button></div>
                            </div>
                            <p class="text-xs text-gray-400 mt-1.5">El código QR se mostrará a los clientes para realizar el pago</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 bg-gray-50 -mx-6 -mb-6 mt-6">
                    <button type="button" onclick="closeModal()" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors">Cancelar</button>
                    <button type="submit" class="px-6 py-2.5 bg-accent text-white rounded-lg text-sm font-semibold hover:bg-accentLight transition-colors flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">save</span>Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Product Detail Modal --}}
<div id="productDetailModal" class="fixed inset-0 z-50 hidden">
    <div class="modal-overlay absolute inset-0 bg-black/50" onclick="closeDetailModal()"></div>
    <div class="modal-content absolute inset-4 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 bg-[#1B4332] rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-[#d4a853] text-lg">inventory_2</span>
                </span>
                <div>
                    <h2 class="text-lg font-heading font-bold text-gray-900">Detalles del Producto</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Información completa y código QR</p>
                </div>
            </div>
            <button onclick="closeDetailModal()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors cursor-pointer"><span class="material-symbols-outlined text-gray-500">close</span></button>
        </div>
        <div class="flex-1 overflow-y-auto p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h3 id="ddTitle" class="text-xl font-heading font-bold text-gray-900 leading-tight"></h3>
                    <div class="flex items-center gap-3">
                        <span id="ddPrice" class="text-accent font-bold font-heading text-lg"></span>
                        <span id="ddStatus" class="px-2.5 py-1 rounded-full text-xs font-semibold"></span>
                    </div>
                    <p id="ddDescription" class="text-sm text-gray-500 leading-relaxed"></p>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#B08D57] text-[18px]">category</span>
                        <span id="ddCategory" class="text-sm font-semibold text-gray-700"></span>
                    </div>
                    <div class="rounded-xl bg-gray-50 border border-gray-200 overflow-hidden aspect-square flex items-center justify-center">
                        <img id="ddImage" src="" alt="Producto" class="w-full h-full object-contain hidden">
                        <div id="ddNoImage" class="flex flex-col items-center justify-center text-gray-300 p-6">
                            <span class="material-symbols-outlined text-5xl">image_not_supported</span>
                            <p class="text-xs mt-1">Sin imagen</p>
                        </div>
                    </div>
                </div>
                <div class="space-y-5">
                    <div>
                        <h4 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#1B4332] text-lg">qr_code_2</span>
                            Código QR de Pago
                        </h4>
                        <div id="ddQrBox" class="hidden rounded-xl border-2 border-dashed border-[#B08D57]/40 bg-[#FDF8F0] p-4 flex items-center justify-center">
                            <img id="ddQrImage" src="" alt="QR de pago" class="w-40 h-40 object-contain rounded-lg">
                        </div>
                        <div id="ddQrEmpty" class="rounded-xl border-2 border-dashed border-gray-300 p-6 flex flex-col items-center justify-center text-gray-300">
                            <span class="material-symbols-outlined text-4xl mb-2">qr_code_2</span>
                            <p class="text-xs text-gray-400 font-semibold">Este producto no tiene QR de pago</p>
                        </div>
                    </div>
                    <div id="ddContactsWrap" class="hidden">
                        <h4 class="font-heading font-bold text-gray-900 text-sm uppercase tracking-wider mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#1B4332] text-lg">support_agent</span>
                            Contactos de Venta
                        </h4>
                        <ul id="ddContacts" class="space-y-2"></ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex items-center justify-end px-6 py-4 border-t border-gray-200 bg-gray-50">
            <button onclick="closeDetailModal()" class="px-5 py-2.5 bg-[#1B4332] text-white rounded-lg text-sm font-semibold hover:bg-[#245a44] transition-colors cursor-pointer flex items-center gap-2">
                <span class="material-symbols-outlined text-[16px]">close</span>
                Cerrar
            </button>
        </div>
    </div>
</div>

{{-- Toast Notification --}}
<div id="toast" class="fixed bottom-6 right-6 z-50 hidden">
    <div class="flex items-center gap-3 px-5 py-3 bg-emerald-600 text-white rounded-xl shadow-lg">
        <span class="material-symbols-outlined text-xl">check_circle</span>
        <span id="toastMsg" class="text-sm font-semibold">Producto guardado correctamente</span>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/productos.js') }}"></script>
@endsection
