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

    async function loadGallery() {
        const res = await fetch(ENDPOINTS.gallery, { headers: { 'Accept': 'application/json' } }).catch(() => null);
        const grid = document.getElementById('gallery-grid');

        if (!res || !res.ok) {
            grid.innerHTML = '<div class="text-sm text-rose-500 col-span-full py-10 text-center">Gagal memuat galeri.</div>';
            return;
        }

        const json = await res.json().catch(() => ({}));
        const items = unwrapList(json);
        document.getElementById('gallery-count').textContent = `${json.total ?? items.length} foto`;

        if (!items.length) {
            grid.innerHTML = '<div class="text-sm text-slate-400 col-span-full py-12 text-center">Belum ada foto publik di galeri.</div>';
            return;
        }

        grid.innerHTML = '';
        items.forEach((item) => {
            const id = item.id_photo_results ?? item.id;
            const imgSrc = item.image_url || `${API_BASE}/gallery/${id}/image`;
            const frameName = item.frame_name || 'Tanpa Frame';
            const bgName = item.background_name || 'Tanpa Background';
            const dateStr = item.created_at ? String(item.created_at).slice(0, 10) : 'Publik';

            const card = document.createElement('div');
            card.className = 'border border-slate-200 rounded-xl overflow-hidden bg-slate-50';
            card.innerHTML = `
                <button type="button" data-zoom class="w-full block overflow-hidden bg-white cursor-pointer">
                    <img src="${escapeHtml(imgSrc)}" alt="Hasil Foto #${id}" class="w-full h-44 object-cover">
                </button>
                <div class="p-3 space-y-1">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span class="font-mono text-slate-700">#${id}</span>
                        <span>${escapeHtml(dateStr)}</span>
                    </div>
                    <div class="text-xs text-slate-500 truncate">${escapeHtml(frameName)} • ${escapeHtml(bgName)}</div>
                </div>
            `;

            card.querySelector('[data-zoom]').addEventListener('click', () => {
                openLightbox(imgSrc, `Hasil Foto #${id}`, `${frameName} • ${bgName}`);
            });

            grid.appendChild(card);
        });
    }

    loadGallery();
})();
</script>
@endpush
