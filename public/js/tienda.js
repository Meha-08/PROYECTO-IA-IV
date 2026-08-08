function toggleMobileMenu() {
    document.getElementById('mobileMenu').classList.toggle('open');
    document.body.style.overflow = document.getElementById('mobileMenu').classList.contains('open') ? 'hidden' : '';
}

// ===== CARRITO =====
function cartApi(method, path, body = null) {
    const opts = {
        method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
    };
    if (body) opts.body = JSON.stringify(body);
    return fetch('api/cart' + path, opts).then(r => r.json());
}

function fmtPrice(v) {
    const n = Number(String(v).replace(/,/g, '')) || 0;
    return '$' + n.toFixed(2);
}

async function loadCart() {
    try {
        const data = await cartApi('GET', '');
        renderCart(data);
    } catch (e) {
        console.error('Error cargando carrito', e);
    }
}

function renderCart(data) {
    const items = data.items || [];
    const count = data.count || 0;
    const total = data.total || '0.00';

    document.querySelectorAll('#cartCountBadge, #cartCountBadgeMobile').forEach(b => {
        b.textContent = count;
    });

    const label = document.getElementById('cartCountLabel');
    if (label) label.textContent = count === 1 ? '1 producto' : count + ' productos';

    const totalEl = document.getElementById('cartTotal');
    if (totalEl) totalEl.textContent = fmtPrice(total);

    const empty = document.getElementById('cartEmpty');
    const footer = document.getElementById('cartFooter');
    const list = document.getElementById('cartItems');

    if (items.length === 0) {
        if (empty) empty.classList.remove('hidden');
        if (footer) footer.classList.add('hidden');
        if (list) list.innerHTML = '';
        return;
    }

    if (empty) empty.classList.add('hidden');
    if (footer) footer.classList.remove('hidden');

    if (list) {
        list.innerHTML = items.map(item => {
            const p = item.product || {};
            const img = p.image || p.qr_image || '';
            return `
            <div class="flex gap-4 p-4 border border-outline-variant/60 rounded-lg bg-surface">
                <div class="w-20 h-20 rounded-lg bg-surface-container overflow-hidden flex-shrink-0 flex items-center justify-center">
                    ${img
                        ? `<img src="${img}" alt="${p.title || ''}" class="w-full h-full object-cover" onerror="this.style.display='none'">`
                        : '<span class="material-symbols-outlined text-outline-variant text-3xl">chair</span>'
                    }
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <p class="font-bold text-sm text-on-surface truncate">${p.title || 'Producto'}</p>
                        <button onclick="removeCartItem(${item.id})" class="text-slate-gray hover:text-red-500 transition-colors cursor-pointer" title="Quitar">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                        </button>
                    </div>
                    <p class="text-xs text-slate-gray mt-0.5">${fmtPrice(item.unit_price)}</p>
                    <div class="flex items-center justify-between mt-2">
                        <div class="flex items-center gap-1 border border-outline-variant rounded-full px-1 py-0.5">
                            <button onclick="changeQty(${item.id}, ${item.quantity - 1})" class="w-6 h-6 flex items-center justify-center rounded-full hover:bg-surface-container text-primary transition-colors cursor-pointer" ${item.quantity <= 1 ? 'disabled' : ''}>
                                <span class="material-symbols-outlined text-sm">remove</span>
                            </button>
                            <span class="text-sm font-bold text-on-surface w-5 text-center">${item.quantity}</span>
                            <button onclick="changeQty(${item.id}, ${item.quantity + 1})" class="w-6 h-6 flex items-center justify-center rounded-full hover:bg-surface-container text-primary transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-sm">add</span>
                            </button>
                        </div>
                        <p class="font-bold text-sm text-primary">${fmtPrice(item.total_price)}</p>
                    </div>
                </div>
            </div>`;
        }).join('');
    }
}

async function addToCart(productId, qty = 1) {
    try {
        const res = await cartApi('POST', '', { product_id: productId, quantity: qty });
        if (res.success) {
            await loadCart();
            showCartToast('Producto agregado al carrito');
        } else {
            showCartToast(res.message || 'No se pudo agregar el producto', true);
        }
    } catch (e) {
        showCartToast('Error al agregar el producto', true);
    }
}

async function changeQty(cartId, qty) {
    if (qty < 1) { removeCartItem(cartId); return; }
    const res = await cartApi('PATCH', '/' + cartId, { quantity: qty });
    if (res.success) await loadCart();
}

async function removeCartItem(cartId) {
    const res = await cartApi('DELETE', '/' + cartId);
    if (res.success) await loadCart();
}

function checkout() {
    showCartToast('El proceso de pago estará disponible próximamente', true);
}

function openCart() {
    document.getElementById('cartOverlay').classList.remove('hidden');
    document.getElementById('cartDrawer').classList.remove('translate-x-full');
    document.body.style.overflow = 'hidden';
}

function closeCart() {
    document.getElementById('cartOverlay').classList.add('hidden');
    document.getElementById('cartDrawer').classList.add('translate-x-full');
    document.body.style.overflow = '';
}

function showCartToast(msg, isError = false) {
    const toast = document.getElementById('cartToast');
    if (!toast) return;
    const icon = toast.querySelector('.material-symbols-outlined');
    const text = document.getElementById('cartToastMsg');
    text.textContent = msg;
    icon.textContent = isError ? 'error' : 'check_circle';
    toast.classList.remove('hidden');
    clearTimeout(showCartToast._t);
    showCartToast._t = setTimeout(() => toast.classList.add('hidden'), 2500);
}

document.addEventListener('DOMContentLoaded', loadCart);

// ===== NAVEGACIÓN =====
function goTo(id) {
    const el = document.getElementById(id);
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function scrollToCategory(catName) {
    document.getElementById('productos').scrollIntoView({ behavior: 'smooth', block: 'start' });
    setTimeout(() => {
        const btn = Array.from(document.querySelectorAll('.product-filter'))
            .find(b => b.dataset.filter === catName.trim());
        if (btn) btn.click();
    }, 400);
}

// ===== BÚSQUEDA =====
function openSearch() {
    document.getElementById('searchOverlay').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('searchInput').focus(), 150);
}

function closeSearch() {
    document.getElementById('searchOverlay').classList.add('hidden');
    document.body.style.overflow = '';
}

function buildSearchIndex() {
    return Array.from(document.querySelectorAll('.product-card')).map(card => ({
        id: card.dataset.productId,
        title: (card.querySelector('h3')?.textContent || '').trim(),
        category: card.dataset.category || '',
        img: card.querySelector('img')?.src || '',
        price: card.querySelector('.text-secondary.font-bold')?.textContent?.trim() || '',
    }));
}

function performSearch(query) {
    const resultsEl = document.getElementById('searchResults');
    const emptyEl = document.getElementById('searchEmpty');
    const q = (query || '').trim().toLowerCase();
    if (!q) {
        resultsEl.innerHTML = '';
        emptyEl.classList.add('hidden');
        return;
    }
    const matches = buildSearchIndex().filter(item =>
        item.title.toLowerCase().includes(q) || item.category.toLowerCase().includes(q)
    );
    emptyEl.classList.toggle('hidden', matches.length > 0);
    if (matches.length === 0) {
        resultsEl.innerHTML = '';
        return;
    }
    resultsEl.innerHTML = matches.map(item => `
        <div class="flex items-center gap-3 p-3 rounded-lg hover:bg-surface-container/70 cursor-pointer transition-colors" onclick="scrollToProduct(${item.id})">
            ${item.img
                ? `<div class="w-14 h-14 rounded-md bg-surface-container overflow-hidden flex-shrink-0"><img src="${item.img}" alt="${item.title}" class="w-full h-full object-cover"></div>`
                : '<div class="w-14 h-14 rounded-md bg-surface-container flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined text-outline-variant">chair</span></div>'
            }
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-on-surface truncate">${item.title}</p>
                <p class="text-xs text-slate-gray capitalize">${item.category} · ${item.price}</p>
            </div>
            <button onclick="event.stopPropagation(); addToCart(${item.id})" class="shrink-0 w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center hover:bg-secondary transition-colors cursor-pointer" title="Agregar al carrito">
                <span class="material-symbols-outlined text-lg">add_shopping_cart</span>
            </button>
        </div>`).join('');
}

function scrollToProduct(id) {
    closeSearch();
    document.querySelectorAll('.product-filter').forEach(b => {
        if (b.dataset.filter === 'todos') b.click();
    });
    setTimeout(() => {
        const card = document.querySelector(`.product-card[data-product-id="${id}"]`);
        if (card) {
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            card.classList.add('search-highlight');
            setTimeout(() => card.classList.remove('search-highlight'), 2500);
        }
    }, 150);
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        if (!document.getElementById('searchOverlay').classList.contains('hidden')) closeSearch();
        if (!document.getElementById('cartDrawer').classList.contains('translate-x-full')) closeCart();
        if (!document.getElementById('productDetailsOverlay').classList.contains('hidden')) closeProductDetails();
    }
});

// ===== DETALLES DE PRODUCTO =====
let pdCurrentId = null;

function summarizeText(text, max) {
    if (!text) return '';
    const clean = text.replace(/\s+/g, ' ').trim();
    if (clean.length <= max) return clean;
    const cut = clean.slice(0, max);
    const lastSpace = cut.lastIndexOf(' ');
    return (lastSpace > 0 ? cut.slice(0, lastSpace) : cut) + '…';
}

async function openProductDetails(id) {
    try {
        const res = await fetch('api/products/' + id);
        if (!res.ok) throw new Error('not ok');
        const p = await res.json();

        pdCurrentId = id;
        const img = p.image || p.qr_image || '';
        document.getElementById('pdImage').src = img;
        document.getElementById('pdImage').alt = p.title || 'Producto';
        document.getElementById('pdTitle').textContent = p.title || 'Producto';
        document.getElementById('pdCategory').textContent = p.category || 'Producto';

        const hasDiscount = p.discount_price && Number(p.discount_price) < Number(p.price);
        document.getElementById('pdPrice').textContent = fmtPrice(hasDiscount ? p.discount_price : p.price);
        document.getElementById('pdOldPrice').textContent = hasDiscount ? fmtPrice(p.price) : '';

        const full = p.description || '';
        const summary = summarizeText(full, 130);
        document.getElementById('pdDescription').textContent = summary;

        const qrWrap = document.getElementById('pdQrWrap');
        const qr = p.qr_image || '';
        if (qr) {
            document.getElementById('pdQrImage').src = qr;
            qrWrap.classList.remove('hidden');
            qrWrap.classList.add('flex');
        } else {
            qrWrap.classList.add('hidden');
            qrWrap.classList.remove('flex');
        }

        const overlay = document.getElementById('productDetailsOverlay');
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        document.body.style.overflow = 'hidden';
    } catch (e) {
        showCartToast('No se pudo cargar el producto', true);
    }
}

function closeProductDetails() {
    pdCurrentId = null;
    const overlay = document.getElementById('productDetailsOverlay');
    if (overlay) {
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.body.style.overflow = '';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('searchInput');
    if (input) input.addEventListener('input', e => performSearch(e.target.value));
});
