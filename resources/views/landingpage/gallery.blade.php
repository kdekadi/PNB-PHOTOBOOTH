<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri — PNB Photobooth</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f4f7fb] text-slate-900 min-h-screen flex flex-col">
    @include('landingpage.partials.navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-[#0a1e5e]">Galeri Foto PNB Photobooth</h1>
            <p class="text-sm text-slate-500">Koleksi hasil foto sesi yang diizinkan pengunjung untuk tampil di galeri.</p>
        </div>

        <div id="galleryList" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5"></div>

        <div class="flex items-center justify-between pt-4 border-t border-slate-200">
            <button id="btnPrevGallery" type="button"
                class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold disabled:opacity-40 cursor-pointer">
                Sebelumnya
            </button>
            <span id="galleryPageLabel" class="text-xs font-semibold text-slate-500">Halaman 1 dari 1</span>
            <button id="btnNextGallery" type="button"
                class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold disabled:opacity-40 cursor-pointer">
                Berikutnya
            </button>
        </div>
    </main>

    @include('landingpage.partials.footer')

    <script>
    (() => {
        const ORIGIN_BASE = window.location.origin;
        const API_BASE = `${ORIGIN_BASE}/api`;
        const STORAGE_BASE = `${ORIGIN_BASE}/storage`;

        let page = 1;
        let lastPage = 1;

        function apiFetch(url, options = {}) {
            const headers = {
                'Accept': 'application/json',
                'ngrok-skip-browser-warning': 'true',
                ...(options.headers || {}),
            };
            return fetch(url, { ...options, headers });
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function getItemId(item) {
            return item?.id_photo_results ?? item?.id ?? null;
        }

        function normalizeUrlToOrigin(raw) {
            if (!raw) return '';
            if (/^https?:\/\//i.test(raw)) {
                try {
                    const parsed = new URL(raw);
                    if (['127.0.0.1', 'localhost', '::1'].includes(parsed.hostname)) {
                        return `${ORIGIN_BASE}${parsed.pathname}${parsed.search}`;
                    }
                    return raw;
                } catch (_) {
                    return raw;
                }
            }
            return `${STORAGE_BASE}/${String(raw).replace(/^\/?(storage\/)?/, '')}`;
        }

        function resolveGalleryImage(item, preferThumb = false) {
            const id = getItemId(item);
            if (preferThumb && item?.thumb_url) return normalizeUrlToOrigin(item.thumb_url);
            if (item?.image_url) return normalizeUrlToOrigin(item.image_url);
            if (item?.url) return normalizeUrlToOrigin(item.url);
            if (item?.storage_path || item?.image_path) {
                return normalizeUrlToOrigin(item.storage_path || item.image_path);
            }
            if (!id) return '';
            return preferThumb
                ? `${API_BASE}/gallery/${encodeURIComponent(id)}/image?thumb=1`
                : `${API_BASE}/gallery/${encodeURIComponent(id)}/image`;
        }

        const GALLERY_CACHE_PREFIX = 'pnb_gallery_cache_v1:';
        const GALLERY_CACHE_TTL_MS = 180000;
        const GALLERY_FRESH_MS = 15000;

        function readGalleryCache(targetPage) {
            try {
                const raw = sessionStorage.getItem(`${GALLERY_CACHE_PREFIX}${targetPage}`);
                if (!raw) return null;
                const parsed = JSON.parse(raw);
                if (!parsed || !parsed.data || (Date.now() - Number(parsed.savedAt || 0)) > GALLERY_CACHE_TTL_MS) {
                    sessionStorage.removeItem(`${GALLERY_CACHE_PREFIX}${targetPage}`);
                    return null;
                }
                return parsed;
            } catch (_) {
                return null;
            }
        }

        function writeGalleryCache(targetPage, json) {
            try {
                sessionStorage.setItem(`${GALLERY_CACHE_PREFIX}${targetPage}`, JSON.stringify({
                    data: json,
                    savedAt: Date.now(),
                    sig: JSON.stringify(json),
                }));
            } catch (_) {}
        }

        function renderGalleryPayload(json) {
            const list = document.getElementById('galleryList');
            const meta = json.meta || json;
            page = Number(meta.current_page || json.current_page || 1);
            lastPage = Number(meta.last_page || json.last_page || 1);
            const items = Array.isArray(json.data) ? json.data : (Array.isArray(json) ? json : []);

            if (!items.length) {
                list.innerHTML = '<p class="col-span-full text-sm text-slate-400">Belum ada foto publik di galeri.</p>';
            } else {
                list.innerHTML = '';
                items.forEach((item) => {
                    const id = getItemId(item) ?? '-';
                    const imgSrc = resolveGalleryImage(item, true);
                    const frameLabel = item.frame_name || (item.id_frames ? `Frame #${item.id_frames}` : '-');
                    const bgLabel = item.background_name || (item.id_backgrounds ? `BG #${item.id_backgrounds}` : '-');
                    const dateLabel = item.created_at ? String(item.created_at).slice(0, 10) : '';

                    const card = document.createElement('article');
                    card.className = 'bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-2xs flex flex-col';
                    card.innerHTML = `
                        <div class="w-full h-64 p-2.5 bg-slate-100 overflow-hidden flex items-center justify-center">
                            ${imgSrc
                                ? `<img src="${escapeHtml(imgSrc)}" alt="Foto #${escapeHtml(id)}" loading="lazy" decoding="async" class="max-w-full max-h-full object-contain rounded-lg">`
                                : `<span class="text-xs text-slate-400">Gambar tidak tersedia</span>`
                            }
                        </div>
                        <div class="p-3.5 text-xs space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-900">Sesi #${escapeHtml(id)}</span>
                                ${dateLabel ? `<span class="text-[11px] text-slate-400">${escapeHtml(dateLabel)}</span>` : ''}
                            </div>
                            <div class="text-slate-500 truncate">
                                Frame: ${escapeHtml(frameLabel)} &bull; BG: ${escapeHtml(bgLabel)}
                            </div>
                        </div>
                    `;
                    list.appendChild(card);
                });
            }

            document.getElementById('galleryPageLabel').textContent = `Halaman ${page} dari ${lastPage}`;
            document.getElementById('btnPrevGallery').disabled = page <= 1;
            document.getElementById('btnNextGallery').disabled = page >= lastPage;
        }

        async function loadGallery(targetPage = 1) {
            const safePage = Math.max(1, targetPage);
            const params = new URLSearchParams({
                page: String(safePage),
                per_page: '12',
            });

            const list = document.getElementById('galleryList');
            const cached = readGalleryCache(safePage);

            if (cached) {
                renderGalleryPayload(cached.data);
                if ((Date.now() - Number(cached.savedAt || 0)) < GALLERY_FRESH_MS) {
                    return;
                }
            } else {
                list.innerHTML = '<p class="col-span-full text-sm text-slate-400">Memuat galeri...</p>';
            }

            try {
                const res = await apiFetch(`${API_BASE}/gallery?${params.toString()}`);
                const json = await res.json().catch(() => ({}));

                if (!res.ok) {
                    throw new Error(json.message || 'Gagal memuat galeri.');
                }

                const freshSig = JSON.stringify(json);
                if (!cached || cached.sig !== freshSig) {
                    renderGalleryPayload(json);
                }
                writeGalleryCache(safePage, json);
            } catch (e) {
                if (!cached) {
                    list.innerHTML = `<p class="col-span-full text-sm text-rose-600">${escapeHtml(e.message || 'Gagal memuat galeri.')}</p>`;
                }
            }
        }

        document.getElementById('btnPrevGallery').addEventListener('click', () => loadGallery(page - 1));
        document.getElementById('btnNextGallery').addEventListener('click', () => loadGallery(page + 1));

        loadGallery(1);
    })();
    </script>
</body>
</html>