<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri — PNB Photobooth</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-page-background flex min-h-screen flex-col overflow-x-hidden text-slate-900">
    @include('landingpage.partials.navbar')

    <main class="mx-auto w-full max-w-[1440px] flex-1 space-y-5 px-4 pb-8 sm:space-y-6 sm:px-6 sm:pb-10">
        <section class="px-1 pb-2 pt-10 text-center sm:pt-14 lg:pt-16">
            <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#92721d] sm:text-sm">PNB Photobooth</p>
            <h1 class="mt-3 text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold leading-none tracking-[-0.055em] text-[#10284d]">Galeri Momen</h1>
            <p class="mx-auto mt-4 max-w-3xl text-sm leading-relaxed text-slate-600 sm:text-lg">Lihat kembali hasil foto dari sesi photobooth yang sedang berlangsung.</p>
        </section>

        <div id="galleryList" class="grid grid-cols-2 gap-3 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3"></div>

        <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2 border-t border-slate-200 pt-4">
            <button id="btnPrevGallery" type="button"
                class="min-h-10 justify-self-start rounded-xl border border-slate-200 bg-white px-3 text-[11px] font-bold disabled:opacity-40 sm:px-4 sm:text-xs">
                Sebelumnya
            </button>
            <span id="galleryPageLabel" class="whitespace-nowrap text-[10px] font-semibold text-slate-500 sm:text-xs">Halaman 1 dari 1</span>
            <button id="btnNextGallery" type="button"
                class="min-h-10 justify-self-end rounded-xl border border-slate-200 bg-white px-3 text-[11px] font-bold disabled:opacity-40 sm:px-4 sm:text-xs">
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
                    card.className = 'flex min-w-0 flex-col rounded-2xl border border-slate-200 bg-white p-2.5 shadow-[0_12px_32px_rgba(15,23,42,0.06)] transition duration-200 hover:-translate-y-0.5 hover:shadow-md sm:rounded-[26px] sm:p-3.5';
                    card.innerHTML = `
                        <div class="flex aspect-[4/3] w-full items-center justify-center overflow-hidden rounded-xl bg-slate-100 p-2 sm:rounded-2xl sm:p-3">
                            ${imgSrc
                                ? `<img src="${escapeHtml(imgSrc)}" alt="Foto #${escapeHtml(id)}" loading="lazy" decoding="async" class="max-h-full max-w-full rounded-lg object-contain">`
                                : `<div class="flex h-full items-center justify-center text-xs text-slate-400">Gambar tidak tersedia</div>`
                            }
                        </div>
                        <div class="min-w-0 space-y-1 px-1 pb-1 pt-2 text-[10px] sm:pt-3 sm:text-sm">
                            <div class="flex min-w-0 flex-col gap-0.5 sm:flex-row sm:items-center sm:justify-between sm:gap-2">
                                <span class="truncate font-bold text-slate-900">Sesi #${escapeHtml(id)}</span>
                                ${dateLabel ? `<span class="text-[9px] text-slate-400 sm:text-[11px]">${escapeHtml(dateLabel)}</span>` : ''}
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
