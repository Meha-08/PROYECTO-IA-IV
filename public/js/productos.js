let products = [];
let currentCategory = 'todos';
let editingId = null;

const API_BASE = 'api';

async function api(method, path, body = null) {
    const opts = {
        method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
    };
    if (body) opts.body = JSON.stringify(body);
    const res = await fetch(`${API_BASE}${path}`, opts);
    return res.json();
}

async function init() {
    const data = await api('GET', '/products');
    products = data;
    renderProducts();
    updateStats();
}

function renderProducts() {
    const grid = document.getElementById('productsGrid');
    const empty = document.getElementById('emptyState');
    const search = document.getElementById('searchInput')?.value?.toLowerCase() || '';

    let filtered = products.filter(p => {
        const matchSearch = p.title.toLowerCase().includes(search) || p.description.toLowerCase().includes(search);
        return matchSearch;
    });

    if (filtered.length === 0) {
        grid.innerHTML = '';
        empty.classList.remove('hidden');
        return;
    }

    empty.classList.add('hidden');
    grid.innerHTML = filtered.map(p => {
        const hasDiscount = p.discount_price && parseFloat(p.discount_price) < parseFloat(p.price);
        const activeClass = p.is_active ? '' : 'opacity-50';
        const contactCount = p.contacts ? p.contacts.length : 0;

        return `
        <div class="product-card bg-white rounded-xl border border-gray-200 overflow-hidden ${activeClass}" data-id="${p.id}">
            <div class="relative bg-gray-50 aspect-square p-4 flex items-center justify-center">
                ${p.image || p.qr_image
                    ? `<img src="${p.image || p.qr_image}" alt="${p.title}" class="w-full h-full object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">`
                    : '<div class="flex flex-col items-center justify-center text-gray-300"><span class="material-symbols-outlined text-5xl">image_not_supported</span><p class="text-xs mt-1">Sin imagen</p></div>'
                }
                <div class="hidden flex-col items-center justify-center text-gray-300">
                    <span class="material-symbols-outlined text-5xl">image_not_supported</span>
                    <p class="text-xs mt-1">Sin imagen</p>
                </div>
                <div class="absolute top-3 right-3 flex gap-1.5">
                    <button onclick="editProduct(${p.id})" class="w-8 h-8 bg-white/90 hover:bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center shadow-sm transition-colors" title="Editar">
                        <span class="material-symbols-outlined text-[16px]">edit</span>
                    </button>
                    <button onclick="toggleProduct(${p.id})" class="w-8 h-8 bg-white/90 hover:bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center shadow-sm transition-colors" title="${p.is_active ? 'Desactivar' : 'Activar'}">
                        <span class="material-symbols-outlined text-[16px]">${p.is_active ? 'toggle_on' : 'toggle_off'}</span>
                    </button>
                    <button onclick="deleteProduct(${p.id})" class="w-8 h-8 bg-white/90 hover:bg-red-50 text-red-500 rounded-lg flex items-center justify-center shadow-sm transition-colors" title="Eliminar">
                        <span class="material-symbols-outlined text-[16px]">delete</span>
                    </button>
                </div>
                ${hasDiscount ? '<div class="absolute top-3 left-3 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">SALE</div>' : ''}
                ${contactCount > 0 ? `<div class="absolute bottom-3 left-3 bg-emerald-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">${contactCount} contacto${contactCount > 1 ? 's' : ''}</div>` : ''}
            </div>
            <div class="p-4">
                <div class="flex items-center gap-2 mb-1">
                    <h3 class="font-heading font-bold text-gray-900 text-sm truncate">${p.title}</h3>
                    ${p.category ? `<span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-blue-100 text-blue-700">${p.category}</span>` : ''}
                    ${p.is_active
                        ? '<span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700">Activo</span>'
                        : '<span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-red-100 text-red-600">Inactivo</span>'
                    }
                </div>
                <p class="text-xs text-gray-400 mb-2 truncate">${p.description}</p>
                <div class="flex items-center justify-between">
                    <div class="flex gap-2 items-center">
                        <span class="text-accent font-bold font-heading text-sm">$${hasDiscount ? parseFloat(p.discount_price).toFixed(2) : parseFloat(p.price).toFixed(2)}</span>
                        ${hasDiscount ? `<span class="text-gray-400 text-xs line-through">$${parseFloat(p.price).toFixed(2)}</span>` : ''}
                    </div>
                </div>
                <button onclick="showDetails(${p.id})" class="mt-3 w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-[#1B4332] text-white rounded-lg text-xs font-semibold hover:bg-[#245a44] transition-colors" title="Ver detalles y QR">
                    <span class="material-symbols-outlined text-[15px]">visibility</span>
                    Más detalles
                </button>
            </div>
        </div>`;
    }).join('');
}

function updateStats() {
    document.getElementById('totalProducts').textContent = products.length;
    document.getElementById('activeProducts').textContent = products.filter(p => p.is_active).length;
    if (products.length > 0) {
        const avg = products.reduce((s, p) => s + parseFloat(p.price), 0) / products.length;
        document.getElementById('avgPrice').textContent = '$' + avg.toFixed(2);
    }
}

function filterProducts() {
    renderProducts();
}

async function openModal() {
    editingId = null;
    document.getElementById('productForm').reset();
    resetImagePreview('qrImageInput', 'qrImagePreview', 'qrImageZone', 'qrImagePlaceholder');
    document.getElementById('productModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    await loadContactsForm([]);
}

function closeModal() {
    document.getElementById('productModal').classList.add('hidden');
    document.body.style.overflow = '';
    editingId = null;
}

function resetImagePreview(inputId, previewId, zoneId, placeholderId) {
    document.getElementById(inputId).value = '';
    const preview = document.getElementById(previewId);
    if (preview) {
        preview.classList.add('hidden');
        const img = preview.querySelector('img');
        if (img) img.src = '';
    }
    const placeholder = document.getElementById(placeholderId);
    if (placeholder) placeholder.style.display = '';
}

function removeImage(e, inputId, previewId, zoneId) {
    e.stopPropagation();
    const placeholderId = inputId.replace('Input', 'Placeholder');
    resetImagePreview(inputId, previewId, zoneId, placeholderId);
}

function handleDragOver(e, zoneId) {
    e.preventDefault();
    document.getElementById(zoneId).classList.add('dragover');
}

function handleDragLeave(e, zoneId) {
    document.getElementById(zoneId).classList.remove('dragover');
}

function handleDrop(e, zoneId, inputId) {
    e.preventDefault();
    document.getElementById(zoneId).classList.remove('dragover');
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        const input = document.getElementById(inputId);
        input.files = files;
        input.dispatchEvent(new Event('change'));
    }
}

function previewImage(e, previewId, zoneId) {
    const file = e.target.files[0];
    if (!file) return;
    if (file.size > 5 * 1024 * 1024) {
        alert('La imagen no puede superar 5MB');
        return;
    }
    const reader = new FileReader();
    reader.onload = function(ev) {
        const preview = document.getElementById(previewId);
        const zone = document.getElementById(zoneId);
        preview.querySelector('img').src = ev.target.result;
        const placeholder = zone.querySelector('[id$="Placeholder"]');
        if (placeholder) placeholder.style.display = 'none';
        preview.classList.remove('hidden');
    };
    reader.readAsDataURL(file);
}

function loadContactsForm(contacts = []) {
    const container = document.getElementById('contactsContainer');
    if (!container) return;
    if (contacts.length === 0) contacts = [{ phone: '', whatsapp: '', contact_name: '' }];

    container.innerHTML = contacts.map((c, i) => `
        <div class="contact-row flex gap-3 items-start" data-index="${i}">
            <div class="flex-1 grid grid-cols-3 gap-2">
                <input type="text" name="contacts[${i}][phone]" value="${c.phone || ''}" placeholder="Celular *" required class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                <input type="text" name="contacts[${i}][whatsapp]" value="${c.whatsapp || ''}" placeholder="WhatsApp" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
                <input type="text" name="contacts[${i}][contact_name]" value="${c.contact_name || ''}" placeholder="Nombre" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
            </div>
            <button type="button" onclick="removeContactRow(this)" class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors mt-0.5">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>
    `).join('');
}

function addContactRow() {
    const container = document.getElementById('contactsContainer');
    const i = container.children.length;
    const div = document.createElement('div');
    div.className = 'contact-row flex gap-3 items-start';
    div.dataset.index = i;
    div.innerHTML = `
        <div class="flex-1 grid grid-cols-3 gap-2">
            <input type="text" name="contacts[${i}][phone]" placeholder="Celular *" required class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
            <input type="text" name="contacts[${i}][whatsapp]" placeholder="WhatsApp" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
            <input type="text" name="contacts[${i}][contact_name]" placeholder="Nombre" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent/30 focus:border-accent">
        </div>
        <button type="button" onclick="removeContactRow(this)" class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors mt-0.5">
            <span class="material-symbols-outlined text-lg">close</span>
        </button>
    `;
    container.appendChild(div);
}

function removeContactRow(btn) {
    const container = document.getElementById('contactsContainer');
    if (container.children.length > 1) {
        btn.closest('.contact-row').remove();
    }
}

function collectContacts() {
    const rows = document.querySelectorAll('#contactsContainer .contact-row');
    const contacts = [];
    rows.forEach(row => {
        const phone = row.querySelector('[name*="phone"]').value.trim();
        const whatsapp = row.querySelector('[name*="whatsapp"]').value.trim();
        const contact_name = row.querySelector('[name*="contact_name"]').value.trim();
        if (phone) contacts.push({ phone, whatsapp: whatsapp || null, contact_name: contact_name || null });
    });
    return contacts;
}

async function saveProduct(e) {
    e.preventDefault();

    const title = document.getElementById('pName').value.trim();
    const description = document.getElementById('pDesc').value.trim();
    const price = parseFloat(document.getElementById('pPrice').value);
    const discount_price = parseFloat(document.getElementById('pDiscountPrice').value) || null;
    const discount_start = document.getElementById('pDiscountStart').value || null;
    const discount_end = document.getElementById('pDiscountEnd').value || null;
    const is_active = document.getElementById('pIsActive').checked;
    const image = document.getElementById('pImage').value.trim() || null;
    const category = document.getElementById('pCategory').value || null;
    const qr_preview = document.getElementById('qrImagePreview');
    let qr_image = (!qr_preview.classList.contains('hidden')) ? qr_preview.querySelector('img').src : null;
    if (editingId && !qr_image) {
        const existing = products.find(pr => pr.id === editingId);
        if (existing && existing.qr_image) qr_image = existing.qr_image;
    }
    const contacts = collectContacts();

    if (contacts.length === 0) {
        alert('Agrega al menos un contacto');
        return;
    }

    const payload = {
        title, description, price, discount_price, discount_start, discount_end, is_active,
        image, category,
        qr_image: qr_image && qr_image.startsWith('data:') ? null : qr_image,
        contacts,
    };

    if (editingId) {
        const result = await api('PUT', `/products/${editingId}`, payload);
        if (result.success) {
            const idx = products.findIndex(p => p.id === editingId);
            if (idx !== -1) products[idx] = result.product;
        }
    } else {
        const result = await api('POST', '/products', payload);
        if (result.success) {
            products.unshift(result.product);
        }
    }

    renderProducts();
    updateStats();
    closeModal();
    showToast(editingId ? 'Producto actualizado correctamente' : 'Producto guardado correctamente');
}

async function editProduct(id) {
    const p = products.find(pr => pr.id === id);
    if (!p) return;

    editingId = id;
    document.getElementById('pName').value = p.title;
    document.getElementById('pDesc').value = p.description;
    document.getElementById('pPrice').value = p.price;
    document.getElementById('pDiscountPrice').value = p.discount_price || '';
    document.getElementById('pDiscountStart').value = p.discount_start ? p.discount_start.split('T')[0] : '';
    document.getElementById('pDiscountEnd').value = p.discount_end ? p.discount_end.split('T')[0] : '';
    document.getElementById('pIsActive').checked = p.is_active;
    document.getElementById('pImage').value = p.image || '';
    document.getElementById('pCategory').value = p.category || '';

    if (p.qr_image && !p.qr_image.startsWith('data:')) {
        const preview = document.getElementById('qrImagePreview');
        preview.querySelector('img').src = p.qr_image;
        document.getElementById('qrImagePlaceholder').style.display = 'none';
        preview.classList.remove('hidden');
    }

    await loadContactsForm(p.contacts || []);

    document.getElementById('productModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

async function toggleProduct(id) {
    const result = await api('PATCH', `/products/${id}/toggle`);
    if (result.success) {
        const p = products.find(pr => pr.id === id);
        if (p) p.is_active = result.is_active;
        renderProducts();
        updateStats();
        showToast(result.is_active ? 'Producto activado' : 'Producto desactivado');
    }
}

async function deleteProduct(id) {
    if (!confirm('¿Estás seguro de eliminar este producto?')) return;
    const result = await api('DELETE', `/products/${id}`);
    if (result.success) {
        products = products.filter(p => p.id !== id);
        renderProducts();
        updateStats();
        showToast('Producto eliminado');
    }
}

function showToast(msg) {
    const toast = document.getElementById('toast');
    document.getElementById('toastMsg').textContent = msg;
    toast.classList.remove('hidden');
    setTimeout(() => toast.classList.add('hidden'), 3000);
}

function showDetails(id) {
    const p = products.find(pr => pr.id === id);
    if (!p) return;

    const hasDiscount = p.discount_price && parseFloat(p.discount_price) < parseFloat(p.price);

    document.getElementById('ddTitle').textContent = p.title;
    document.getElementById('ddPrice').innerHTML = hasDiscount
        ? `$${parseFloat(p.discount_price).toFixed(2)} <span class="text-gray-400 text-xs line-through">$${parseFloat(p.price).toFixed(2)}</span>`
        : `$${parseFloat(p.price).toFixed(2)}`;
    document.getElementById('ddDescription').textContent = p.description || 'Sin descripción';
    document.getElementById('ddCategory').textContent = p.category || 'Sin categoría';

    const status = document.getElementById('ddStatus');
    status.textContent = p.is_active ? 'Activo' : 'Inactivo';
    status.className = 'px-2.5 py-1 rounded-full text-xs font-semibold ' + (p.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600');

    const image = document.getElementById('ddImage');
    image.src = p.image || p.qr_image || '';
    image.classList.toggle('hidden', !(p.image || p.qr_image));

    const noImage = document.getElementById('ddNoImage');
    noImage.classList.toggle('hidden', !!(p.image || p.qr_image));

    const qrBox = document.getElementById('ddQrBox');
    const qrEmpty = document.getElementById('ddQrEmpty');
    const qrImg = document.getElementById('ddQrImage');
    if (p.qr_image) {
        qrImg.src = p.qr_image;
        qrBox.classList.remove('hidden');
        qrEmpty.classList.add('hidden');
    } else {
        qrBox.classList.add('hidden');
        qrEmpty.classList.remove('hidden');
    }

    const contacts = document.getElementById('ddContacts');
    const contactsWrap = document.getElementById('ddContactsWrap');
    if (p.contacts && p.contacts.length > 0) {
        contactsWrap.classList.remove('hidden');
        contacts.innerHTML = p.contacts.map(c =>
            `<li class="flex items-center gap-2 text-sm text-gray-600">
                <span class="material-symbols-outlined text-[#B08D57] text-[18px]">phone_iphone</span>
                <span>${c.phone || ''}${c.contact_name ? ' — ' + c.contact_name : ''}</span>
                ${c.whatsapp ? `<a href="https://wa.me/${c.whatsapp.replace(/\D/g, '')}" target="_blank" class="ml-1 inline-flex items-center gap-0.5 text-emerald-600 hover:text-emerald-800 text-xs font-semibold">WhatsApp</a>` : ''}
            </li>`
        ).join('');
    } else {
        contactsWrap.classList.add('hidden');
    }

    document.getElementById('productDetailModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeDetailModal() {
    document.getElementById('productDetailModal').classList.add('hidden');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') { closeModal(); closeDetailModal(); }
});

init();
