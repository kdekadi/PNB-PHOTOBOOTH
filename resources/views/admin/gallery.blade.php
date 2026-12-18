@extends('admin.layouts.app')

@section('title', 'Hasil Foto')
@section('page-title', 'Hasil Foto')
@section('page-subtitle', 'Foto pengunjung yang dibagikan ke galeri publik.')

@section('content')
<div class="bg-white border border-slate-200 rounded-xl p-5 space-y-4">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <span class="text-xs font-medium text-slate-500">Galeri Publik</span>
        <span id="gallery-count" class="text-xs font-medium text-slate-400">0 foto</span>
    </div>

    <div id="gallery-feedback" class="hidden rounded-lg px-3.5 py-2.5 text-xs font-medium"></div>

    <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <div class="text-sm text-slate-400 col-span-full py-10 text-center">Memuat galeri...</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const {
        API_BASE,
        ENDPOINTS,
        escapeHtml,
        unwrapList,
        openLightbox,
    } = window.AdminStudio;

    let currentTotalCount = 0;

    function clearAdminCache() {
        if (typeof window.AdminStudio.invalidateCache === 'function') {
            window.AdminStudio.invalidateCache();
        }
    }

    function getAuthToken() {
        if (window.AdminStudio?.getToken) {
            return window.AdminStudio.getToken();
        }
        return localStorage.getItem('pnb_admin_token')
            || localStorage.getItem('admin_token')
            || localStorage.getItem('auth_token')
            || localStorage.getItem('token')
            || null;
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || null;
    }

    function buildHeaders(includeJson = false) {
        const headers = {
            'Accept': 'application/json',
        };
        if (includeJson) {
            headers['Content-Type'] = 'application/json';
        }
        const token = getAuthToken();
        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }
        const csrf = getCsrfToken();
        if (csrf) {
            headers['X-CSRF-TOKEN'] = csrf;
        }
        return headers;
    }

    function showFeedback(message, type = 'success') {
        const box = document.getElementById('gallery-feedback');
        if (!box) return;
        box.textContent = message;
        box.className = type === 'error'
            ? 'rounded-lg px-3.5 py-2.5 text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200'
            : 'rounded-lg px-3.5 py-2.5 text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200';
        box.classList.remove('hidden');
    }

    function resolveDeleteUrls(id) {
        if (ENDPOINTS?.deletePhotoResult) {
            return [String(ENDPOINTS.deletePhotoResult).replace(':id', encodeURIComponent(id))];
        }
        if (ENDPOINTS?.galleryItem) {
            return [String(ENDPOINTS.galleryItem).replace(':id', encodeURIComponent(id))];
        }
        return [
            `${API_BASE}/admin/photo-results/${encodeURIComponent(id)}`,
            `${API_BASE}/photo-results/${encodeURIComponent(id)}`,
            `${API_BASE}/gallery/${encodeURIComponent(id)}`,
        ];
    }

    function renderGallery(json) {
        const grid = document.getElementById('gallery-grid');
        if (!json) {
            grid.innerHTML = '<div class="text-sm text-rose-500 col-span-full py-10 text-center">Gagal memuat galeri.</div>';
            return;
        }

        const items = unwrapList(json);
        currentTotalCount = Number(json.total ?? items.length);
        document.getElementById('gallery-count').textContent = `${currentTotalCount} foto`;

        if (!items.length) {
            grid.innerHTML = '<div class="text-sm text-slate-400 col-span-full py-12 text-center">Belum ada foto publik di galeri.</div>';
            return;
        }

        grid.innerHTML = '';
        items.forEach((item) => {
            const id = item.id_photo_results ?? item.id;
            const imgSrc = item.image_url || `${API_BASE}/gallery/${id}/image`;
            const thumbSrc = item.thumb_url || `${API_BASE}/gallery/${id}/image?thumb=1`;
            const frameName = item.frame_name || 'Tanpa Frame';
            const bgName = item.background_name || 'Tanpa Background';
            const dateStr = item.created_at ? String(item.created_at).slice(0, 10) : 'Publik';

            const card = document.createElement('div');
            card.setAttribute('data-photo-card', String(id));
            card.className = 'border border-slate-200 rounded-xl overflow-hidden bg-slate-50 flex flex-col justify-between';
            card.innerHTML = `
                <div>
                    <button type="button" data-zoom class="w-full h-56 p-2.5 flex items-center justify-center bg-slate-100 overflow-hidden cursor-pointer">
                        <img src="${escapeHtml(thumbSrc)}" alt="Hasil Foto #${id}" loading="lazy" decoding="async" class="max-w-full max-h-full object-contain rounded-lg">
                    </button>
                    <div class="p-3 space-y-1">
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span class="font-mono text-slate-700">#${id}</span>
                            <span>${escapeHtml(dateStr)}</span>
                        </div>
                        <div class="text-xs text-slate-500 truncate">${escapeHtml(frameName)} • ${escapeHtml(bgName)}</div>
                    </div>
                </div>
                <div class="px-3 pb-3 pt-1 flex items-center justify-end">
                    <button
                        type="button"
                        data-delete
                        class="w-full py-1.5 px-3 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 text-xs font-semibold transition cursor-pointer disabled:opacity-50"
                    >
                        Hapus
                    </button>
                </div>
            `;

            card.querySelector('[data-zoom]').addEventListener('click', () => {
                openLightbox(imgSrc, `Hasil Foto #${id}`, `${frameName} • ${bgName}`);
            });

            const deleteBtn = card.querySelector('[data-delete]');
            deleteBtn.addEventListener('click', () => {
                deletePhotoResult(id, deleteBtn, card);
            });

            grid.appendChild(card);
        });
    }

    async function deletePhotoResult(id, buttonEl, cardEl) {
        const confirmed = window.confirm(`Yakin ingin menghapus hasil foto #${id}? Data dan file terkait akan dihapus.`);
        if (!confirmed) return;

        const originalText = buttonEl.textContent;
        buttonEl.disabled = true;
        buttonEl.textContent = 'Menghapus...';

        const urls = resolveDeleteUrls(id);
        let lastError = 'Gagal menghapus hasil foto.';
        let deleted = false;

        for (const url of urls) {
            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: buildHeaders(true),
                    credentials: 'same-origin',
                });

                if (res.status === 404 && urls.length > 1) {
                    continue;
                }

                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    lastError = data.message || `Gagal menghapus hasil foto (HTTP ${res.status}).`;
                    break;
                }

                deleted = true;
                break;
            } catch (_) {
                lastError = 'Terjadi gangguan jaringan saat menghapus hasil foto.';
            }
        }

        if (!deleted) {
            buttonEl.disabled = false;
            buttonEl.textContent = originalText;
            showFeedback(lastError, 'error');
            return;
        }

        clearAdminCache();
        cardEl.remove();

        const grid = document.getElementById('gallery-grid');
        const remainingCards = grid.querySelectorAll('[data-photo-card]').length;
        currentTotalCount = Math.max(0, currentTotalCount - 1);
        document.getElementById('gallery-count').textContent = `${remainingCards > 0 ? currentTotalCount : 0} foto`;

        if (remainingCards === 0) {
            grid.innerHTML = '<div class="text-sm text-slate-400 col-span-full py-12 text-center">Belum ada foto publik di galeri.</div>';
        }

        showFeedback(`Hasil foto #${id} berhasil dihapus.`, 'success');
    }

    async function loadGallery() {
        if (typeof window.AdminStudio.cachedFetch === 'function') {
            const { ok, data } = await window.AdminStudio.cachedFetch(ENDPOINTS.gallery, {
                ttlMs: 180000,
                onBackgroundUpdate: (fresh) => {
                    renderGallery(fresh);
                },
            });
            renderGallery(ok ? data : null);
            return;
        }

        const res = await fetch(ENDPOINTS.gallery, {
            headers: buildHeaders(false),
            credentials: 'same-origin',
        }).catch(() => null);

        if (!res || !res.ok) {
            renderGallery(null);
            return;
        }

        const json = await res.json().catch(() => ({}));
        renderGallery(json);
    }

    loadGallery();
})();
</script>
@endpush