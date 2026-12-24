@php
    $isFrame = $assetType === 'frames';
    $singular = $isFrame ? 'Frame' : 'Background';
    $categoryType = $isFrame ? 'frame' : 'background';
    $idKey = $isFrame ? 'id_frames' : 'id_backgrounds';
    $placeholder = $isFrame ? 'Contoh: Strip 3 Foto PNB' : 'Contoh: Gedung Utama PNB';
@endphp

<!-- Table Card -->
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <!-- Filter Toolbar -->
    <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5 flex-1 min-w-[240px]">
            <div class="relative flex-1 min-w-[200px] max-w-xs">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="search" id="search-input" placeholder="Cari {{ strtolower($singular) }}..."
                    class="w-full rounded-lg border border-slate-200 bg-[#f8f7fc] py-2 pl-9 pr-3 text-sm focus:border-blue-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-900/15">
            </div>

            <select id="filter-category"
                class="rounded-lg border border-slate-200 bg-[#f8f7fc] px-3 py-2 text-sm text-slate-700 focus:border-blue-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                <option value="">Semua Kategori</option>
            </select>

            @if ($isFrame)
                <select id="filter-layout"
                    class="rounded-lg border border-slate-200 bg-[#f8f7fc] px-3 py-2 text-sm text-slate-700 focus:border-blue-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                    {{-- <option value="">Semua Layout</option> --}}
                    <option value="single">Single</option>
                    <option value="strip_2">Strip 2</option>
                    <option value="strip_3">Strip 3</option>
                    <option value="grid_2x2">Grid 2x2</option>
                    <option value="grid_3x2">Grid 3x2</option>
                    <option value="grid_4x2">Grid 4x2</option>
                </select>
            @endif
        </div>

        <span id="crud-count-badge" class="text-xs font-medium text-slate-400">0 item</span>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="border-b border-slate-100 bg-[#f8f7fc] text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="py-3 px-4 w-16">Gambar</th>
                    <th class="py-3 px-4">Nama & Path Storage</th>
                    <th class="py-3 px-4">Kategori</th>
                    @if ($isFrame)
                        <th class="py-3 px-4">Layout</th>
                    @endif
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="crud-table-body" class="divide-y divide-slate-100">
                <tr>
                    <td colspan="{{ $isFrame ? 6 : 5 }}" class="py-10 text-center text-slate-400">Memuat data...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Form Modal -->
<div id="crud-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4">
    <div class="bg-white rounded-xl border border-slate-200 shadow-lg w-full max-w-md overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
            <h2 id="crud-form-title" class="font-semibold text-base text-slate-900">Tambah {{ $singular }}</h2>
            <button type="button" id="btn-close-modal" class="p-1 rounded-md text-slate-400 hover:text-slate-600 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="crud-form" class="p-5 space-y-4">
            <input type="hidden" id="edit-id">

            <div>
                <label for="field-name" class="block text-xs font-medium text-slate-700 mb-1.5">Nama {{ $singular }}</label>
                <input type="text" id="field-name" name="name" required placeholder="{{ $placeholder }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
            </div>

            <div class="{{ $isFrame ? 'grid grid-cols-2 gap-3' : '' }}">
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="field-category" class="block text-xs font-medium text-slate-700">Kategori</label>
                        <a href="{{ route('admin.categories') }}" class="text-[11px] text-blue-600 hover:underline">Kelola</a>
                    </div>
                    <select id="field-category" name="id_categories"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                        {{-- <option value="">Tanpa Kategori</option> --}}
                    </select>
                </div>

                @if ($isFrame)
                    <div>
                        <label for="field-layout" class="block text-xs font-medium text-slate-700 mb-1.5">Layout</label>
                        <select id="field-layout" name="layout"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                            <option value="single">Single</option>
                            <option value="strip_2">Strip 2</option>
                            <option value="strip_3">Strip 3</option>
                            <option value="grid_2x2">Grid 2x2</option>
                            <option value="grid_3x2">Grid 3x2</option>
                            <option value="grid_4x2">Grid 4x2</option>
                        </select>
                    </div>
                @endif
            </div>

            <div>
                <label for="field-image" class="block text-xs font-medium text-slate-700 mb-1.5">File Gambar (PNG/JPG/WEBP)</label>
                <input type="file" id="field-image" name="image" accept="image/png,image/jpeg,image/webp"
                    class="w-full rounded-lg border border-slate-300 bg-[#f8f7fc] px-2.5 py-1.5 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-[#071f57] file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-white hover:file:bg-[#102d68] cursor-pointer">
                <p id="field-image-hint" class="text-[11px] text-slate-400 mt-1">Maks. 10 MB. Disimpan ke Laravel storage.</p>

                <div id="image-preview-wrap" class="hidden mt-2.5 p-2 rounded-lg border border-slate-200 bg-[#f8f7fc] flex items-center gap-3">
                    <img id="image-preview-img" src="" alt="Pratinjau" class="w-11 h-11 rounded object-cover border border-slate-200 bg-white shrink-0">
                    <div id="image-preview-path" class="text-[11px] font-mono text-slate-500 truncate"></div>
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                <input type="checkbox" id="field-active" name="is_active" checked
                    class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span>Aktifkan di photobooth</span>
            </label>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" id="btn-crud-cancel"
                    class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btn-crud-submit"
                    class="rounded-lg bg-[#071f57] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#102d68] disabled:opacity-60 cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const {
        ENDPOINTS,
        apiFetch,
        showNotif,
        escapeHtml,
        unwrapList,
        resolveAssetImage,
        resolveAssetThumb,
        openLightbox,
    } = window.AdminStudio;

    const IS_FRAME = @json($isFrame);
    const SINGULAR = @json($singular);
    const CATEGORY_TYPE = @json($categoryType);
    const ID_KEY = @json($idKey);
    const ASSET_ENDPOINT = IS_FRAME ? ENDPOINTS.frames : ENDPOINTS.backgrounds;
    const CATEGORY_URL = `${ENDPOINTS.categories}?type=${encodeURIComponent(CATEGORY_TYPE)}`;

    const LAYOUT_LABELS = {
        single: 'Single',
        strip_2: 'Strip 2',
        strip_3: 'Strip 3',
        grid_2x2: 'Grid 2x2',
        grid_3x2: 'Grid 3x2',
        grid_4x2: 'Grid 4x2',
    };

    let categoriesList = [];
    let itemsList = [];
    let currentPreviewObjectUrl = null;
    let editingItemImageUrl = null;
    let editingItemStoragePath = null;

    const modalEl = document.getElementById('crud-modal');
    const form = document.getElementById('crud-form');
    const editIdEl = document.getElementById('edit-id');
    const formTitleEl = document.getElementById('crud-form-title');
    const nameEl = document.getElementById('field-name');
    const catEl = document.getElementById('field-category');
    const layoutEl = document.getElementById('field-layout');
    const imgEl = document.getElementById('field-image');
    const imgHintEl = document.getElementById('field-image-hint');
    const previewWrapEl = document.getElementById('image-preview-wrap');
    const previewImgEl = document.getElementById('image-preview-img');
    const previewPathEl = document.getElementById('image-preview-path');
    const activeEl = document.getElementById('field-active');
    const btnSubmitEl = document.getElementById('btn-crud-submit');
    const btnCancelEl = document.getElementById('btn-crud-cancel');
    const btnCloseModalEl = document.getElementById('btn-close-modal');
    const btnOpenCreateEl = document.getElementById('btn-open-create');
    const searchEl = document.getElementById('search-input');
    const filterCatEl = document.getElementById('filter-category');
    const filterLayoutEl = document.getElementById('filter-layout');

    function clearAdminCache() {
        if (typeof window.AdminStudio.invalidateCache === 'function') {
            window.AdminStudio.invalidateCache();
        }
        try {
            localStorage.removeItem('pnb_booth_bootstrap_v1');
        } catch (_) {}
    }

    async function fetchEndpointCached(url, { forceRefresh = false, onBackgroundUpdate = null } = {}) {
        if (typeof window.AdminStudio.cachedFetch === 'function') {
            const res = await window.AdminStudio.cachedFetch(url, {
                ttlMs: 180000,
                forceRefresh,
                onBackgroundUpdate,
            });
            return res.ok ? res.data : null;
        }
        const res = await apiFetch(url).catch(() => null);
        return res && res.ok ? await res.json().catch(() => null) : null;
    }

    function revokePreviewObjectUrl() {
        if (currentPreviewObjectUrl) {
            URL.revokeObjectURL(currentPreviewObjectUrl);
            currentPreviewObjectUrl = null;
        }
    }

    function showImagePreview(url, pathText = '') {
        if (!url) {
            hideImagePreview();
            return;
        }
        previewImgEl.src = url;
        previewPathEl.textContent = pathText || '';
        previewWrapEl.classList.remove('hidden');
    }

    function hideImagePreview() {
        revokePreviewObjectUrl();
        previewImgEl.src = '';
        previewPathEl.textContent = '';
        previewWrapEl.classList.add('hidden');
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

    function renderCategoryDropdowns(selectedFormId = '') {
        const filtered = categoriesList.filter((c) => c.type === CATEGORY_TYPE);
        const currentFilterVal = filterCatEl.value;

        catEl.innerHTML = '<option value="">Tanpa Kategori</option>';
        filterCatEl.innerHTML = '<option value="">Semua Kategori</option>';

        filtered.forEach((c) => {
            const opt1 = document.createElement('option');
            opt1.value = c.id_categories;
            opt1.textContent = c.name;
            catEl.appendChild(opt1);

            const opt2 = document.createElement('option');
            opt2.value = c.id_categories;
            opt2.textContent = c.name;
            filterCatEl.appendChild(opt2);
        });

        catEl.value = selectedFormId ? String(selectedFormId) : '';
        filterCatEl.value = currentFilterVal;
    }

    function getCategoryName(item) {
        if (item.category_name) return item.category_name;
        if (!item.id_categories) return '-';
        const found = categoriesList.find((c) => String(c.id_categories) === String(item.id_categories));
        return found ? found.name : `#${item.id_categories}`;
    }

    function resetForm() {
        editIdEl.value = '';
        nameEl.value = '';
        catEl.value = '';
        if (layoutEl) layoutEl.value = 'single';
        imgEl.value = '';
        activeEl.checked = true;
        editingItemImageUrl = null;
        editingItemStoragePath = null;
        hideImagePreview();

        formTitleEl.textContent = `Tambah ${SINGULAR}`;
        imgHintEl.textContent = 'Maks. 10 MB. Disimpan ke Laravel storage.';
        btnSubmitEl.textContent = 'Simpan';
    }

    imgEl.addEventListener('change', () => {
        const file = imgEl.files[0];
        if (!file) {
            if (editingItemImageUrl) {
                showImagePreview(editingItemImageUrl, editingItemStoragePath || '');
            } else {
                hideImagePreview();
            }
            return;
        }
        revokePreviewObjectUrl();
        currentPreviewObjectUrl = URL.createObjectURL(file);
        showImagePreview(currentPreviewObjectUrl, file.name);
    });

    function renderTable() {
        const tbody = document.getElementById('crud-table-body');
        const colCount = IS_FRAME ? 6 : 5;
        const query = searchEl.value.trim().toLowerCase();
        const catFilter = filterCatEl.value;
        const layoutFilter = filterLayoutEl ? filterLayoutEl.value : '';

        const filtered = itemsList.filter((item) => {
            const matchName = (item.name || '').toLowerCase().includes(query)
                || (item.storage_path || '').toLowerCase().includes(query);
            const matchCat = !catFilter || String(item.id_categories ?? '') === String(catFilter);
            const matchLayout = !IS_FRAME || !layoutFilter || (item.layout || 'single') === layoutFilter;
            return matchName && matchCat && matchLayout;
        });

        document.getElementById('crud-count-badge').textContent = `${filtered.length} item`;

        if (!filtered.length) {
            tbody.innerHTML = `<tr><td colspan="${colCount}" class="py-12 text-center text-slate-400">Belum ada data ${escapeHtml(SINGULAR.toLowerCase())}.</td></tr>`;
            return;
        }

        tbody.innerHTML = '';
        filtered.forEach((item) => {
            const id = item[ID_KEY] ?? item.id;
            const active = Boolean(item.is_active);
            const imgUrl = resolveAssetImage(item);
            const thumbUrl = resolveAssetThumb(item);
            const storagePath = item.storage_path || '';
            const safeName = escapeHtml(item.name || '-');
            const safePath = escapeHtml(storagePath);
            const safeCat = escapeHtml(getCategoryName(item));
            const layoutLabel = LAYOUT_LABELS[item.layout] || item.layout || 'Single';

            const tr = document.createElement('tr');
            tr.className = 'transition hover:bg-[#f8f7fc]';

            tr.innerHTML = `
                <td class="py-3 px-4">
                    ${thumbUrl
                        ? `<button type="button" data-preview class="block rounded-lg overflow-hidden border border-slate-200 bg-[#f8f7fc] cursor-pointer">
                               <img src="${escapeHtml(thumbUrl)}" alt="${safeName}" loading="lazy" decoding="async" class="w-10 h-10 object-cover">
                           </button>`
                        : `<div class="w-10 h-10 rounded-lg border border-slate-200 bg-[#f8f7fc] flex items-center justify-center text-[10px] text-slate-400">-</div>`
                    }
                </td>
                <td class="py-3 px-4">
                    <div class="font-medium text-slate-900">${safeName}</div>
                    <div class="text-[11px] font-mono text-slate-400 truncate max-w-xs" title="${safePath}">${safePath || '-'}</div>
                </td>
                <td class="py-3 px-4 text-slate-600">${safeCat}</td>
                ${IS_FRAME ? `<td class="py-3 px-4 text-slate-600">${escapeHtml(layoutLabel)}</td>` : ''}
                <td class="py-3 px-4">
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium ${active ? 'text-emerald-700' : 'text-slate-400'}">
                        <span class="w-1.5 h-1.5 rounded-full ${active ? 'bg-emerald-500' : 'bg-slate-300'}"></span>
                        ${active ? 'Aktif' : 'Nonaktif'}
                    </span>
                </td>
                <td class="py-3 px-4 text-right whitespace-nowrap space-x-3">
                    <button type="button" data-edit class="inline-flex items-center rounded-md border border-amber-500 bg-amber-500 px-2.5 py-1.5 text-xs font-semibold text-amber-950 transition hover:border-amber-600 hover:bg-amber-600 cursor-pointer">Edit</button>
                    <button type="button" data-del class="inline-flex items-center rounded-md border border-rose-600 bg-rose-600 px-2.5 py-1.5 text-xs font-semibold text-white transition hover:border-rose-700 hover:bg-rose-700 cursor-pointer">Hapus</button>
                </td>
            `;

            const previewBtn = tr.querySelector('[data-preview]');
            if (previewBtn && imgUrl) {
                previewBtn.addEventListener('click', () => {
                    openLightbox(imgUrl, item.name || SINGULAR, storagePath);
                });
            }

            tr.querySelector('[data-edit]').addEventListener('click', () => {
                editIdEl.value = id;
                nameEl.value = item.name || '';
                renderCategoryDropdowns(item.id_categories ?? '');
                if (layoutEl) layoutEl.value = item.layout || 'single';
                activeEl.checked = active;
                imgEl.value = '';
                editingItemImageUrl = imgUrl;
                editingItemStoragePath = storagePath;

                if (imgUrl) {
                    showImagePreview(imgUrl, storagePath);
                } else {
                    hideImagePreview();
                }

                formTitleEl.textContent = `Edit ${SINGULAR} #${id}`;
                imgHintEl.textContent = 'Kosongkan jika tidak ingin mengganti gambar.';
                btnSubmitEl.textContent = 'Perbarui';
                openModal();
            });

            tr.querySelector('[data-del]').addEventListener('click', async () => {
                if (!confirm(`Hapus ${SINGULAR.toLowerCase()} "${item.name}"?`)) return;

                const res = await apiFetch(`${ASSET_ENDPOINT}/${id}`, { method: 'DELETE' });
                if (!res) return;
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    showNotif(data.message || `Gagal menghapus ${SINGULAR.toLowerCase()}`, true);
                    return;
                }

                clearAdminCache();
                itemsList = itemsList.filter((row) => String(row[ID_KEY] ?? row.id) !== String(id));
                renderTable();
                showNotif(data.message || `${SINGULAR} berhasil dihapus`);
            });

            tbody.appendChild(tr);
        });
    }

    async function loadData(forceRefresh = false) {
        const [catJson, itemsJson] = await Promise.all([
            fetchEndpointCached(CATEGORY_URL, {
                forceRefresh,
                onBackgroundUpdate: (fresh) => {
                    categoriesList = unwrapList(fresh);
                    renderCategoryDropdowns(catEl.value);
                    renderTable();
                },
            }),
            fetchEndpointCached(ASSET_ENDPOINT, {
                forceRefresh,
                onBackgroundUpdate: (fresh) => {
                    itemsList = unwrapList(fresh);
                    renderTable();
                },
            }),
        ]);

        if (catJson) {
            categoriesList = unwrapList(catJson);
        }
        if (itemsJson) {
            itemsList = unwrapList(itemsJson);
        }

        renderCategoryDropdowns(catEl.value);
        renderTable();
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = editIdEl.value;
        const cleanName = nameEl.value.trim();

        if (!cleanName) {
            showNotif(`Nama ${SINGULAR.toLowerCase()} wajib diisi.`, true);
            return;
        }

        if (!id && !imgEl.files[0]) {
            showNotif(`File gambar ${SINGULAR.toLowerCase()} wajib diunggah.`, true);
            return;
        }

        const fd = new FormData();
        fd.append('name', cleanName);
        fd.append('id_categories', catEl.value || '');
        if (IS_FRAME && layoutEl) {
            fd.append('layout', layoutEl.value || 'single');
        }
        fd.append('is_active', activeEl.checked ? '1' : '0');
        if (imgEl.files[0]) {
            fd.append('image', imgEl.files[0]);
        }

        let url = ASSET_ENDPOINT;
        if (id) {
            url = `${ASSET_ENDPOINT}/${id}`;
            fd.append('_method', 'PUT');
        }

        btnSubmitEl.disabled = true;
        btnSubmitEl.textContent = 'Menyimpan...';

        try {
            const res = await apiFetch(url, {
                method: 'POST',
                body: fd,
            });
            if (!res) return;
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                showNotif(firstErr || data.message || `Gagal menyimpan ${SINGULAR.toLowerCase()}`, true);
                return;
            }

            clearAdminCache();
            showNotif(data.message || (id ? `${SINGULAR} berhasil diperbarui` : `${SINGULAR} berhasil ditambahkan`));
            closeModal();
            await loadData(true);
        } finally {
            btnSubmitEl.disabled = false;
            btnSubmitEl.textContent = editIdEl.value ? 'Perbarui' : 'Simpan';
        }
    });

    if (btnOpenCreateEl) {
        btnOpenCreateEl.addEventListener('click', () => {
            resetForm();
            renderCategoryDropdowns('');
            openModal();
        });
    }

    btnCancelEl.addEventListener('click', closeModal);
    btnCloseModalEl.addEventListener('click', closeModal);
    modalEl.addEventListener('click', (e) => {
        if (e.target === modalEl) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modalEl.classList.contains('hidden')) closeModal();
    });

    searchEl.addEventListener('input', renderTable);
    filterCatEl.addEventListener('change', renderTable);
    if (filterLayoutEl) filterLayoutEl.addEventListener('change', renderTable);

    loadData();
})();
</script>
@endpush
