@extends('admin.layouts.app')

@section('title', 'Kategori')
@section('page-title', 'Kategori')
@section('page-subtitle', 'Kelompok kategori untuk frame dan background photobooth.')

@section('page-actions')
    <button type="button" id="btn-open-create"
        class="inline-flex items-center gap-1.5 rounded-lg bg-[#071f57] px-3.5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#102d68] focus:outline-none focus:ring-2 focus:ring-blue-900/25 focus:ring-offset-2 cursor-pointer">
        <span>+ Tambah Kategori</span>
    </button>
@endsection

@section('content')
<!-- Table Card -->
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5 flex-1 min-w-[240px]">
            <div class="relative flex-1 min-w-[200px] max-w-xs">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="search" id="search-input" placeholder="Cari kategori..."
                    class="w-full rounded-lg border border-slate-200 bg-[#f8f7fc] py-2 pl-9 pr-3 text-sm focus:border-blue-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-900/15">
            </div>

            <div class="inline-flex rounded-lg bg-slate-100 p-0.5 text-xs font-medium">
                <button type="button" data-type-tab="" class="type-tab rounded-md bg-white px-2.5 py-1 text-[#071f57] shadow-sm cursor-pointer">Semua</button>
                <button type="button" data-type-tab="frame" class="type-tab px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 cursor-pointer">Frame</button>
                <button type="button" data-type-tab="background" class="type-tab px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 cursor-pointer">Background</button>
            </div>
        </div>

        <span id="count-badge" class="text-xs font-medium text-slate-400">0 item</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="border-b border-slate-100 bg-[#f8f7fc] text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="py-3 px-4 w-20">ID</th>
                    <th class="py-3 px-4">Nama Kategori</th>
                    <th class="py-3 px-4">Tipe</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="cat-table-body" class="divide-y divide-slate-100">
                <tr>
                    <td colspan="4" class="py-10 text-center text-slate-400">Memuat kategori...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Form Modal -->
<div id="cat-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4">
    <div class="bg-white rounded-xl border border-slate-200 shadow-lg w-full max-w-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
            <h2 id="cat-form-title" class="font-semibold text-base text-slate-900">Tambah Kategori</h2>
            <button type="button" id="btn-close-modal" class="p-1 rounded-md text-slate-400 hover:text-slate-600 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="category-form" class="p-5 space-y-4">
            <input type="hidden" id="edit-id">

            <div>
                <label for="field-name" class="block text-xs font-medium text-slate-700 mb-1.5">Nama Kategori</label>
                <input type="text" id="field-name" name="name" required placeholder="Contoh: Wisuda, Event Kampus"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
            </div>

            <div>
                <label for="field-type" class="block text-xs font-medium text-slate-700 mb-1.5">Tipe Kategori</label>
                <select id="field-type" name="type" required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                    <option value="frame">Frame</option>
                    <option value="background">Background</option>
                </select>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" id="btn-cancel"
                    class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btn-submit"
                    class="rounded-lg bg-[#071f57] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#102d68] disabled:opacity-60 cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const {
        ENDPOINTS,
        apiFetch,
        showNotif,
        escapeHtml,
        unwrapList,
    } = window.AdminStudio;

    let categoriesList = [];
    let activeTypeFilter = '';

    const modalEl = document.getElementById('cat-modal');
    const form = document.getElementById('category-form');
    const editIdEl = document.getElementById('edit-id');
    const formTitleEl = document.getElementById('cat-form-title');
    const nameEl = document.getElementById('field-name');
    const typeEl = document.getElementById('field-type');
    const btnSubmitEl = document.getElementById('btn-submit');
    const btnCancelEl = document.getElementById('btn-cancel');
    const btnCloseModalEl = document.getElementById('btn-close-modal');
    const btnOpenCreateEl = document.getElementById('btn-open-create');
    const searchEl = document.getElementById('search-input');

    function clearAdminCache() {
        if (typeof window.AdminStudio.invalidateCache === 'function') {
            window.AdminStudio.invalidateCache();
        }
        try {
            localStorage.removeItem('pnb_booth_bootstrap_v1');
        } catch (_) {}
    }

    function openModal() {
        modalEl.classList.remove('hidden');
        modalEl.classList.add('flex');
        setTimeout(() => nameEl.focus(), 50);
    }

    function closeModal() {
        modalEl.classList.add('hidden');
        modalEl.classList.remove('flex');
        resetForm();
    }

    function resetForm() {
        editIdEl.value = '';
        nameEl.value = '';
        typeEl.value = activeTypeFilter || 'frame';
        formTitleEl.textContent = 'Tambah Kategori';
        btnSubmitEl.textContent = 'Simpan';
    }

    function renderTable() {
        const tbody = document.getElementById('cat-table-body');
        const q = searchEl.value.trim().toLowerCase();

        const rows = categoriesList.filter((item) => {
            const matchType = !activeTypeFilter || item.type === activeTypeFilter;
            const matchName = (item.name || '').toLowerCase().includes(q);
            return matchType && matchName;
        });

        document.getElementById('count-badge').textContent = `${rows.length} item`;

        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="4" class="py-12 text-center text-slate-400">Belum ada kategori.</td></tr>';
            return;
        }

        tbody.innerHTML = '';
        rows.forEach((item) => {
            const id = item.id_categories;
            const typeLabel = item.type === 'background' ? 'Background' : 'Frame';

            const tr = document.createElement('tr');
            tr.className = 'transition hover:bg-[#f8f7fc]';
            tr.innerHTML = `
                <td class="py-3 px-4 font-mono text-xs text-slate-400">#${id}</td>
                <td class="py-3 px-4 font-medium text-slate-900">${escapeHtml(item.name)}</td>
                <td class="py-3 px-4 text-slate-600">${typeLabel}</td>
                <td class="py-3 px-4 text-right whitespace-nowrap space-x-3">
                    <button type="button" data-edit class="inline-flex items-center rounded-md border border-amber-500 bg-amber-500 px-2.5 py-1.5 text-xs font-semibold text-amber-950 transition hover:border-amber-600 hover:bg-amber-600 cursor-pointer">Edit</button>
                    <button type="button" data-del class="inline-flex items-center rounded-md border border-rose-600 bg-rose-600 px-2.5 py-1.5 text-xs font-semibold text-white transition hover:border-rose-700 hover:bg-rose-700 cursor-pointer">Hapus</button>
                </td>
            `;

            tr.querySelector('[data-edit]').addEventListener('click', () => {
                editIdEl.value = id;
                nameEl.value = item.name || '';
                typeEl.value = item.type || 'frame';
                formTitleEl.textContent = `Edit Kategori #${id}`;
                btnSubmitEl.textContent = 'Perbarui';
                openModal();
            });

            tr.querySelector('[data-del]').addEventListener('click', async () => {
                if (!confirm(`Hapus kategori "${item.name}"?`)) return;
                const res = await apiFetch(`${ENDPOINTS.categories}/${id}`, { method: 'DELETE' });
                if (!res) return;
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    showNotif(data.message || 'Gagal menghapus kategori', true);
                    return;
                }
                clearAdminCache();
                categoriesList = categoriesList.filter((row) => String(row.id_categories) !== String(id));
                renderTable();
                showNotif(data.message || 'Kategori berhasil dihapus');
            });

            tbody.appendChild(tr);
        });
    }

    async function loadCategories(forceRefresh = false) {
        if (typeof window.AdminStudio.cachedFetch === 'function') {
            const { ok, data } = await window.AdminStudio.cachedFetch(ENDPOINTS.categories, {
                ttlMs: 180000,
                forceRefresh,
                onBackgroundUpdate: (fresh) => {
                    categoriesList = unwrapList(fresh);
                    renderTable();
                },
            });
            if (ok && data) {
                categoriesList = unwrapList(data);
            }
            renderTable();
            return;
        }

        const res = await apiFetch(ENDPOINTS.categories);
        if (res && res.ok) {
            categoriesList = unwrapList(await res.json());
        }
        renderTable();
    }

    document.querySelectorAll('.type-tab').forEach((btn) => {
        btn.addEventListener('click', () => {
            activeTypeFilter = btn.dataset.typeTab || '';
            document.querySelectorAll('.type-tab').forEach((b) => {
                const active = b === btn;
                b.className = active
                    ? 'type-tab rounded-md bg-white px-2.5 py-1 text-[#071f57] shadow-sm cursor-pointer'
                    : 'type-tab px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 cursor-pointer';
            });
            renderTable();
        });
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = editIdEl.value;
        const cleanName = nameEl.value.trim();

        if (!cleanName) {
            showNotif('Nama kategori wajib diisi.', true);
            return;
        }

        btnSubmitEl.disabled = true;
        btnSubmitEl.textContent = 'Menyimpan...';

        try {
            const res = await apiFetch(id ? `${ENDPOINTS.categories}/${id}` : ENDPOINTS.categories, {
                method: id ? 'PUT' : 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    name: cleanName,
                    type: typeEl.value,
                }),
            });
            if (!res) return;
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                showNotif(firstErr || data.message || 'Gagal menyimpan kategori', true);
                return;
            }

            clearAdminCache();
            showNotif(data.message || (id ? 'Kategori berhasil diperbarui' : 'Kategori berhasil ditambahkan'));
            closeModal();
            await loadCategories(true);
        } finally {
            btnSubmitEl.disabled = false;
            btnSubmitEl.textContent = editIdEl.value ? 'Perbarui' : 'Simpan';
        }
    });

    btnOpenCreateEl.addEventListener('click', () => {
        resetForm();
        openModal();
    });

    btnCancelEl.addEventListener('click', closeModal);
    btnCloseModalEl.addEventListener('click', closeModal);
    modalEl.addEventListener('click', (e) => {
        if (e.target === modalEl) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modalEl.classList.contains('hidden')) closeModal();
    });

    searchEl.addEventListener('input', renderTable);

    loadCategories();
})();
</script>
@endpush
