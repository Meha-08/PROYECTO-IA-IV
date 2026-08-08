function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('-translate-x-full');
    document.getElementById('overlay').classList.toggle('hidden');
}

function filterTable() {
    const input = document.getElementById('tableSearch');
    const query = (input?.value || '').toLowerCase().trim();
    document.querySelectorAll('table tbody tr[data-row]').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
    });
}

let confirmForm = null;

function buildConfirmDialog() {
    if (document.getElementById('confirm-modal-overlay')) {
        return;
    }

    const overlay = document.createElement('div');
    overlay.id = 'confirm-modal-overlay';
    overlay.className = 'fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4';
    overlay.innerHTML = `
        <div class="bg-white rounded-2xl shadow-xl max-w-sm w-full p-6">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-red-500 text-xl">delete</span>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-gray-900 text-base m-0">¿Confirmar eliminación?</h3>
                    <p id="confirm-modal-message" class="text-sm text-gray-500 mt-1 m-0"></p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="confirm-modal-cancel" class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition-colors cursor-pointer">Cancelar</button>
                <button type="button" id="confirm-modal-ok" class="px-4 py-2 bg-red-500 text-white rounded-lg text-sm font-semibold hover:bg-red-600 transition-colors cursor-pointer">Eliminar</button>
            </div>
        </div>
    `;

    document.body.appendChild(overlay);

    document.getElementById('confirm-modal-cancel').addEventListener('click', closeConfirmDialog);
    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) {
            closeConfirmDialog();
        }
    });
    document.getElementById('confirm-modal-ok').addEventListener('click', () => {
        if (confirmForm) {
            confirmForm.submit();
        }
        closeConfirmDialog();
    });
}

function confirmDelete(event, message = '¿Estás seguro de eliminar este registro?') {
    event.preventDefault();
    buildConfirmDialog();
    confirmForm = event.currentTarget.closest('form');
    document.getElementById('confirm-modal-message').textContent = message;
    const overlay = document.getElementById('confirm-modal-overlay');
    overlay.classList.remove('hidden');
    overlay.classList.add('flex');
}

function closeConfirmDialog() {
    confirmForm = null;
    const overlay = document.getElementById('confirm-modal-overlay');
    if (overlay) {
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
    }
}
