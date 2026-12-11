<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PNB Photobooth — Politeknik Negeri Bali</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f4f7fb] text-slate-900 min-h-screen flex flex-col overflow-x-hidden">
    {{-- Navbar --}}
    @include('landingpage.partials.navbar')

    {{-- Stepper Bar --}}
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 py-2.5 sm:py-3 flex items-center justify-between gap-2">
            <div class="flex items-center gap-1 sm:gap-3 text-[11px] sm:text-sm min-w-0">
                <button type="button" onclick="showStep(1)" id="stepBadge1" class="flex items-center gap-1 sm:gap-2 font-bold text-[#0a1e5e] cursor-pointer shrink-0">
                    <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-[#0a1e5e] text-white flex items-center justify-center text-[10px] sm:text-xs">1</span>
                    <span>Frame</span>
                </button>
                <span class="w-3 sm:w-8 h-[2px] bg-slate-200 shrink-0"></span>
                <button type="button" onclick="showStep(2)" id="stepBadge2" class="flex items-center gap-1 sm:gap-2 font-medium text-slate-400 cursor-pointer shrink-0">
                    <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] sm:text-xs">2</span>
                    <span>Kamera</span>
                </button>
                <span class="w-3 sm:w-8 h-[2px] bg-slate-200 shrink-0"></span>
                <button type="button" onclick="showStep(3)" id="stepBadge3" class="flex items-center gap-1 sm:gap-2 font-medium text-slate-400 cursor-pointer shrink-0">
                    <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] sm:text-xs">3</span>
                    <span>Hasil</span>
                </button>
            </div>

            <div id="activePresetPill" class="inline-flex items-center gap-1 sm:gap-1.5 px-2 sm:px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-[10px] sm:text-[11px] font-semibold text-amber-800 shrink-0 max-w-[125px] sm:max-w-none">
                <span class="hidden sm:inline">Preset Aktif:</span>
                <span id="presetNameLabel" class="truncate">Strip 3 foto</span>
            </div>
        </div>
    </div>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6 space-y-6">
        {{-- ================= STEP 1: FRAME ================= --}}
        <section id="step1Section" class="space-y-6">
            {{-- Hero Card --}}
            <div class="rounded-2xl bg-gradient-to-r from-[#eef3fb] via-[#e9effa] to-[#dfe8f7] border border-slate-200/80 p-6 md:p-10 grid md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8 space-y-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0a1e5e] text-white text-[11px] font-bold tracking-wide uppercase">
                        Studio Resmi Politeknik Negeri Bali
                    </span>
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-[#0a1e5e] leading-[1.12]">
                        Abadikan momenmu dalam hitungan detik
                    </h1>
                    <p class="text-sm sm:text-base text-slate-600 max-w-2xl">
                        Pilih frame favoritmu, selesaikan semua foto di kamera, lalu pilih fitur AI opsional yang kamu inginkan sebelum lanjut ke hasil dan 2 QR Code.
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1 text-xs font-semibold text-slate-700">
                        <span class="px-3 py-1.5 rounded-full bg-white border border-slate-200 shadow-2xs">Banyak pilihan frame</span>
                        <span class="px-3 py-1.5 rounded-full bg-white border border-slate-200 shadow-2xs">Hapus BG &amp; Peningkatan Resolusi AI</span>
                        <span class="px-3 py-1.5 rounded-full bg-white border border-slate-200 shadow-2xs">Unduh instan &amp; 2 QR Code</span>
                    </div>
                </div>

                <div class="md:col-span-4 flex justify-center">
                    <div class="w-44 bg-white rounded-2xl border-2 border-amber-400 p-3 shadow-md rotate-2 space-y-2.5">
                        <div class="h-16 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-xs text-slate-400 font-semibold">#01</div>
                        <div class="h-16 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-xs text-slate-400 font-semibold">#02</div>
                        <div class="h-16 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-xs text-slate-400 font-semibold">#03</div>
                        <div class="pt-1 text-center">
                            <div class="text-[10px] font-extrabold text-[#0a1e5e]">PNB PHOTOBOOTH</div>
                            <div class="text-[9px] text-slate-400">JIMBARAN • BALI</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pilih Frame --}}
            <div class="space-y-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Pilih frame</h2>
                    <p class="text-sm text-slate-500">Frame menentukan jumlah, tata letak, dan proporsi foto yang akan diambil di studio.</p>
                </div>

                <div class="flex flex-wrap gap-2" id="frameCategoryTabs">
                    <button type="button" data-cat="SEMUA" class="cat-btn px-3.5 py-1.5 rounded-md text-xs font-bold bg-[#0a1e5e] text-white cursor-pointer">
                        SEMUA
                    </button>
                </div>

                <div id="framesGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="text-xs text-slate-400 col-span-full py-8 text-center bg-white rounded-2xl border border-slate-200">
                        Memuat frame dari server...
                    </div>
                </div>
            </div>

            {{-- Bottom Selected Frame Bar --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-2xs">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-xs font-bold text-[#0a1e5e]">
                        <span id="selectedFrameSlotsBadge">3x</span>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            Frame Terpilih: <span id="selectedFrameTitle" class="text-[#0a1e5e]">-</span>
                        </div>
                        <div id="selectedFrameDesc" class="text-xs text-slate-500">
                            Pilih frame untuk memulai sesi foto
                        </div>
                    </div>
                </div>

                <button type="button" id="btnNextToStep2" onclick="showStep(2)" disabled
                    class="px-5 py-2.5 rounded-xl bg-[#0a1e5e] hover:bg-blue-950 disabled:opacity-40 text-white text-sm font-bold inline-flex items-center justify-center gap-2 cursor-pointer">
                    <span>Lanjut Ambil Foto</span>
                    <span>&rarr;</span>
                </button>
            </div>
        </section>

        {{-- ================= STEP 2: KAMERA & FITUR AI SETELAH SEMUA FOTO SELESAI ================= --}}
        <section id="step2Section" class="hidden space-y-6">
            <div class="grid lg:grid-cols-12 gap-6 items-start">
                {{-- Kolom Kiri: Kamera & Tombol Jepret --}}
                <div class="lg:col-span-7 space-y-4">
                    <div class="relative bg-black rounded-2xl overflow-hidden aspect-[4/3] border border-slate-800 flex items-center justify-center">
                        <video id="webcamVideo" autoplay playsinline muted class="w-full h-full object-cover hidden"></video>
                        <canvas id="cameraPreviewCanvas" class="w-full h-full object-contain"></canvas>

                        <div id="countdownOverlay" class="hidden absolute inset-0 bg-black/50 flex items-center justify-center">
                            <span id="countdownNumber" class="text-7xl font-extrabold text-amber-400 drop-shadow">3</span>
                        </div>

                        <div class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-slate-900/80 text-white text-xs font-medium flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span id="cameraStatusText">Selesaikan semua slot foto terlebih dahulu</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button id="btnStartAutoCapture" type="button" class="flex-1 py-3.5 px-5 rounded-xl bg-[#0a1e5e] hover:bg-blue-950 disabled:opacity-50 text-white font-bold text-sm flex items-center justify-center gap-2 cursor-pointer">
                            <span>&#9654;</span>
                            <span>Mulai foto otomatis</span>
                        </button>

                        <label class="py-3.5 px-4 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold text-xs sm:text-sm cursor-pointer flex items-center justify-center">
                            <span>Pilih File Foto</span>
                            <input id="fallbackFileInput" type="file" accept="image/jpeg,image/png,image/webp" multiple class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Kolom Kanan: Waktu Jepret, Kamera, Slot Foto, lalu Fitur AI --}}
                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 space-y-5">
                    {{-- Waktu Jepret --}}
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-slate-900">Waktu jepret</span>
                            <span class="text-xs text-slate-400">Jeda hitung mundur</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button" data-delay="1" class="delay-btn py-2 rounded-lg text-xs font-bold border border-slate-200 bg-slate-50 text-slate-700 cursor-pointer">1 detik</button>
                            <button type="button" data-delay="3" class="delay-btn py-2 rounded-lg text-xs font-bold border border-[#0a1e5e] bg-[#0a1e5e] text-white cursor-pointer">3 detik</button>
                            <button type="button" data-delay="5" class="delay-btn py-2 rounded-lg text-xs font-bold border border-slate-200 bg-slate-50 text-slate-700 cursor-pointer">5 detik</button>
                        </div>
                    </div>

                    {{-- Kamera --}}
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-slate-900">Kamera</span>
                            <span id="cameraBadge" class="text-xs font-semibold text-emerald-600">&bull; Aktif</span>
                        </div>
                        <select id="cameraSelect" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm font-medium text-slate-800">
                            <option value="">Kamera Default / Webcam</option>
                        </select>
                    </div>

                    {{-- Preview Foto (Slot) --}}
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-slate-900">Preview Foto</span>
                            <span id="slotCounterText" class="text-xs font-semibold text-slate-500">0/3 Terisi</span>
                        </div>
                        <div id="photoSlotsContainer" class="grid grid-cols-3 gap-2"></div>
                        <input id="singleSlotFileInput" type="file" accept="image/jpeg,image/png,image/webp" class="hidden">
                        <div class="flex items-center justify-between gap-2">
                            <p id="slotInstructionText" class="text-[11px] text-slate-400">
                                Lengkapi semua slot foto dulu sebelum memilih fitur AI.
                            </p>
                            <button type="button" id="btnResetSlots" class="text-[11px] font-bold text-rose-600 hover:underline shrink-0 cursor-pointer">
                                Ulangi Foto
                            </button>
                        </div>
                    </div>

                    {{-- TAHAP SETELAH SEMUA FOTO SELESAI: PILIHAN FITUR AI (OPSIONAL) --}}
                    <div id="aiFeaturesLockedNotice" class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-300 text-center space-y-1">
                        <div class="text-xs font-bold text-slate-700">Fitur AI Belum Dibuka</div>
                        <p class="text-[11px] text-slate-400">
                            Selesaikan seluruh slot foto terlebih dahulu untuk membuka tombol <strong>Hapus BG</strong> dan <strong>Peningkatan Resolusi</strong> (opsional).
                        </p>
                    </div>

                    <div id="aiFeaturesUnlockedBox" class="hidden space-y-4 pt-3 border-t border-slate-200">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-slate-900">Fitur AI (Opsional)</span>
                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">Semua Foto Siap</span>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button" id="btnChooseRemoveBg"
                                class="py-2.5 px-3 rounded-xl border-2 border-[#0a1e5e] bg-[#0a1e5e] text-white text-xs font-bold text-center transition cursor-pointer">
                                Hapus BG
                            </button>

                            <button type="button" id="btnTriggerEnhance"
                                class="py-2.5 px-3 rounded-xl border border-amber-400 bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold text-center transition cursor-pointer">
                                Peningkatan Resolusi
                            </button>
                        </div>

                        <div id="aiStatusBanner" class="hidden p-2.5 rounded-lg text-xs bg-blue-50 text-blue-800 border border-blue-200"></div>

                        <div id="removeBgPanel" class="hidden space-y-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900">Pilih Background / Upload Galeri</span>
                                <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">AI Segmentasi</span>
                            </div>

                            <div id="virtualBgGrid" class="grid grid-cols-3 gap-2"></div>

                            <div class="space-y-1.5 pt-1">
                                <label class="w-full py-2 px-3 rounded-lg bg-white hover:bg-blue-50 border border-dashed border-[#0a1e5e]/50 text-[#0a1e5e] text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer transition">
                                    <span>Upload dari Galeri Perangkat</span>
                                    <input id="galleryBgFileInput" type="file" accept="image/jpeg,image/png,image/webp" class="hidden">
                                </label>
                                <div id="selectedGalleryBgName" class="text-[11px] text-slate-500 truncate">
                                    Belum ada file galeri dipilih
                                </div>
                            </div>

                            <button type="button" id="btnProcessRemoveBg"
                                class="w-full py-2.5 px-4 rounded-xl bg-[#0a1e5e] hover:bg-blue-950 disabled:opacity-50 text-white text-xs font-bold transition cursor-pointer">
                                Proses Hapus BG Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Step 2 --}}
            <div class="flex items-center justify-between pt-2">
                <button type="button" onclick="showStep(1)" class="px-5 py-2.5 rounded-xl bg-[#0a1e5e] hover:bg-blue-950 text-white text-sm font-bold cursor-pointer">
                    &larr; Ganti frame
                </button>
                <button type="button" id="btnGoToStep3" onclick="showStep(3)" disabled class="px-5 py-2.5 rounded-xl bg-[#0a1e5e] hover:bg-blue-950 disabled:opacity-40 text-white text-sm font-bold cursor-pointer">
                    Lanjut ke hasil &rarr;
                </button>
            </div>
        </section>

        {{-- ================= STEP 3: HASIL & 2 QR CODE ================= --}}
        <section id="step3Section" class="hidden space-y-6">
            <div class="grid lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900">3. Hasil Akhir &amp; Publikasi Galeri</h2>

                    <div class="bg-slate-100 rounded-xl border border-slate-200 p-3 flex items-center justify-center">
                        <canvas id="finalCanvas" width="600" height="1200"
                            style="max-height: 400px; width: auto; max-width: 100%;"
                            class="rounded-lg shadow-2xs"></canvas>
                    </div>

                    <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input id="shareToGalleryCheckbox" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-[#0a1e5e]">
                        <span>Tampilkan hasil foto ini di galeri web PNB Photobooth</span>
                    </label>

                    <div class="flex flex-wrap gap-3">
                        <button id="btnSubmitFinal" type="button" class="px-5 py-2.5 rounded-xl bg-[#0a1e5e] hover:bg-blue-950 disabled:opacity-50 text-white text-sm font-bold cursor-pointer">
                            Simpan Hasil &amp; Buat 2 QR
                        </button>
                        <button type="button" onclick="showStep(2)" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold cursor-pointer">
                            Kembali ke Kamera
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
                    <h3 class="text-lg font-bold text-slate-900">QR Code Unduhan</h3>
                    <p class="text-xs text-slate-500">Pindai salah satu QR Code di bawah ini menggunakan kamera smartphone Anda.</p>

                    <div id="qrPanelEmpty" class="p-6 rounded-xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-slate-400">
                        Klik <strong>Simpan Hasil &amp; Buat 2 QR</strong> untuk menghasilkan QR unduh langsung dan QR Google Drive.
                    </div>

                    <div id="qrPanelResult" class="hidden space-y-4">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                            <div class="text-xs font-bold text-emerald-700">1. QR Unduh Langsung (Server)</div>
                            <div id="qrDirectBox" class="bg-white p-2.5 rounded-lg inline-block border border-slate-200"></div>
                            <div id="qrDirectUrl" class="text-[11px] text-slate-600 break-all"></div>
                        </div>

                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                            <div class="text-xs font-bold text-[#0a1e5e]">2. QR Google Drive</div>
                            <div id="qrDriveBox" class="bg-white p-2.5 rounded-lg inline-block border border-slate-200"></div>
                            <div id="qrDriveUrl" class="text-[11px] text-slate-600 break-all"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    @include('landingpage.partials.footer')

    <script>
        const ORIGIN_BASE = window.location.origin;
        const API_BASE = `${ORIGIN_BASE}/api`;
        const STORAGE_BASE = `${ORIGIN_BASE}/storage`;

        function apiFetch(url, options = {}) {
            const headers = {
                'Accept': 'application/json',
                'ngrok-skip-browser-warning': 'true',
                ...(options.headers || {}),
            };
            return fetch(url, { ...options, headers });
        }

        async function fetchJsonWithTimeout(url, timeoutMs = 15000, retries = 1) {
            for (let attempt = 0; attempt <= retries; attempt++) {
                const controller = new AbortController();
                const timer = setTimeout(() => controller.abort(), timeoutMs);
                try {
                    const res = await apiFetch(url, { signal: controller.signal });
                    if (!res.ok) {
                        if (attempt < retries && [408, 429, 502, 503, 504].includes(res.status)) {
                            await new Promise((r) => setTimeout(r, 500));
                            continue;
                        }
                        return null;
                    }
                    return await res.json().catch(() => null);
                } catch (_) {
                    if (attempt < retries) {
                        await new Promise((r) => setTimeout(r, 500));
                        continue;
                    }
                    return null;
                } finally {
                    clearTimeout(timer);
                }
            }
            return null;
        }

        const BG_SWATCHES = [
            'bg-gradient-to-b from-[#0a1e5e] via-blue-700 to-amber-400 text-white',
            'bg-gradient-to-b from-[#0a1e5e] to-emerald-600 text-white',
            'bg-gradient-to-b from-[#0a1e5e] to-amber-400 text-white',
            'bg-gradient-to-b from-slate-900 to-blue-800 text-white',
            'bg-emerald-600 text-white',
        ];

        let categoriesList = [];
        let framesList = [];
        let backgroundsList = [{ id: null, name: 'Nonaktif / Asli', badge: 'Raw', isRaw: true }];

        let selectedCategory = 'SEMUA';
        let selectedFrame = null;
        let selectedBgId = null;
        let uploadedGalleryBgFile = null;
        let countdownSeconds = 3;
        let targetUploadSlotIndex = 0;

        let rawCapturedBlobs = [];
        let workingPhotoBlobs = [];
        let activePhotoToken = null;
        let webcamStream = null;

        function unwrapList(json) {
            if (Array.isArray(json)) return json;
            if (Array.isArray(json?.data)) return json.data;
            return [];
        }

        function resolveAssetUrl(item) {
            if (!item) return null;
            const raw = item.image_url || item.url || item.storage_path || item.image_path || item.image || null;
            if (!raw) return null;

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

        function getFrameId(f) {
            return f?.id_frames ?? f?.id ?? null;
        }

        function getCategoryId(c) {
            return c?.id_categories ?? c?.id ?? null;
        }

        function getBackgroundId(b) {
            return b?.id_backgrounds ?? b?.id ?? null;
        }

        function detectSlots(frame) {
            const layout = String(frame?.layout || '').toLowerCase();
            if (layout.includes('2x2') || layout.includes('4')) return 4;
            if (layout.includes('2') || layout.includes('duo')) return 2;
            if (layout.includes('single') || layout.includes('polaroid') || layout.includes('1')) return 1;
            return 3;
        }

        function countFilledSlots() {
            const total = detectSlots(selectedFrame);
            let filled = 0;
            for (let i = 0; i < total; i++) {
                if (rawCapturedBlobs[i]) filled++;
            }
            return filled;
        }

        function allSlotsCompleted() {
            const total = detectSlots(selectedFrame);
            return total > 0 && countFilledSlots() >= total;
        }

        function getFirstEmptySlotIndex() {
            const total = detectSlots(selectedFrame);
            for (let i = 0; i < total; i++) {
                if (!rawCapturedBlobs[i]) return i;
            }
            return 0;
        }

        function extractPhotoToken(res, json) {
            const headerToken = res?.headers?.get('X-Photo-Token') || res?.headers?.get('x-photo-token');
            if (headerToken) return String(headerToken).trim();

            if (!json || typeof json !== 'object') return null;
            return (
                json.token ||
                json.photo_token ||
                json.data?.token ||
                json.data?.photo_token ||
                null
            );
        }

        function setAiBanner(msg, type = 'info') {
            const box = document.getElementById('aiStatusBanner');
            box.textContent = msg;
            box.className = type === 'error'
                ? 'p-2.5 rounded-lg text-xs bg-rose-50 text-rose-700 border border-rose-200'
                : 'p-2.5 rounded-lg text-xs bg-blue-50 text-blue-800 border border-blue-200';
            box.classList.remove('hidden');
        }

        function syncAiPanelVisibility() {
            const completed = allSlotsCompleted();
            document.getElementById('aiFeaturesLockedNotice').classList.toggle('hidden', completed);
            document.getElementById('aiFeaturesUnlockedBox').classList.toggle('hidden', !completed);
            document.getElementById('btnGoToStep3').disabled = !completed;

            if (!completed) {
                document.getElementById('removeBgPanel').classList.add('hidden');
            }
        }

        function showStep(step) {
            if (step === 2 && !selectedFrame) {
                alert('Silakan pilih frame terlebih dahulu.');
                return;
            }
            if (step === 3 && !allSlotsCompleted()) {
                alert('Selesaikan seluruh slot foto terlebih dahulu sebelum lanjut ke hasil.');
                return;
            }

            document.getElementById('step1Section').classList.toggle('hidden', step !== 1);
            document.getElementById('step2Section').classList.toggle('hidden', step !== 2);
            document.getElementById('step3Section').classList.toggle('hidden', step !== 3);

            [1, 2, 3].forEach((n) => {
                const badge = document.getElementById(`stepBadge${n}`);
                const circle = badge.querySelector('span:first-child');
                if (n === step) {
                    badge.className = 'flex items-center gap-1 sm:gap-2 font-bold text-[#0a1e5e] cursor-pointer shrink-0';
                    circle.className = 'w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-[#0a1e5e] text-white flex items-center justify-center text-[10px] sm:text-xs';
                } else {
                    badge.className = 'flex items-center gap-1 sm:gap-2 font-medium text-slate-400 cursor-pointer shrink-0';
                    circle.className = 'w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] sm:text-xs';
                }
            });

            if (step === 2) {
                initWebcam();
                renderSlots();
            } else {
                stopWebcam();
            }

            if (step === 3) {
                drawFinalCanvas();
            }
        }

        function renderCategoryTabs() {
            const tabs = document.getElementById('frameCategoryTabs');
            tabs.innerHTML = '';

            const allBtn = document.createElement('button');
            allBtn.type = 'button';
            allBtn.dataset.cat = 'SEMUA';
            allBtn.textContent = 'SEMUA';
            allBtn.className = selectedCategory === 'SEMUA'
                ? 'cat-btn px-3.5 py-1.5 rounded-md text-xs font-bold bg-[#0a1e5e] text-white cursor-pointer'
                : 'cat-btn px-3.5 py-1.5 rounded-md text-xs font-bold bg-slate-200 text-slate-700 hover:bg-slate-300 cursor-pointer';
            allBtn.addEventListener('click', () => {
                selectedCategory = 'SEMUA';
                renderCategoryTabs();
                renderFrames();
            });
            tabs.appendChild(allBtn);

            categoriesList.forEach((cat) => {
                const cid = String(getCategoryId(cat));
                const cname = String(cat.name ?? cat.category_name ?? `KATEGORI ${cid}`).toUpperCase();
                const active = selectedCategory === cid;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.dataset.cat = cid;
                btn.textContent = cname;
                btn.className = active
                    ? 'cat-btn px-3.5 py-1.5 rounded-md text-xs font-bold bg-[#0a1e5e] text-white cursor-pointer'
                    : 'cat-btn px-3.5 py-1.5 rounded-md text-xs font-bold bg-slate-200 text-slate-700 hover:bg-slate-300 cursor-pointer';
                btn.addEventListener('click', () => {
                    selectedCategory = cid;
                    renderCategoryTabs();
                    renderFrames();
                });
                tabs.appendChild(btn);
            });
        }

        function renderFrames() {
            const grid = document.getElementById('framesGrid');
            const filtered = selectedCategory === 'SEMUA'
                ? framesList
                : framesList.filter((f) => String(f.id_categories ?? f.category_id ?? '') === selectedCategory);

            if (!filtered.length) {
                grid.innerHTML = '<div class="text-xs text-slate-400 col-span-full py-8 text-center bg-white rounded-2xl border border-slate-200">Belum ada frame aktif pada kategori ini.</div>';
                return;
            }

            grid.innerHTML = '';
            filtered.forEach((frame) => {
                const fid = getFrameId(frame);
                const slots = detectSlots(frame);
                const isSelected = selectedFrame && String(getFrameId(selectedFrame)) === String(fid);
                const imgUrl = resolveAssetUrl(frame);
                const badgeText = (frame.category_name || frame.layout || 'FRAME').toUpperCase();

                const card = document.createElement('button');
                card.type = 'button';
                card.onclick = () => selectFrame(fid);
                card.className = `text-left rounded-2xl p-4 bg-white transition border-2 flex flex-col justify-between gap-4 cursor-pointer ${
                    isSelected ? 'border-[#0a1e5e] ring-2 ring-[#0a1e5e]/15' : 'border-slate-200 hover:border-slate-300'
                }`;

                card.innerHTML = `
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase bg-[#0a1e5e] text-white">${badgeText}</span>
                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold ${
                                isSelected ? 'bg-[#0a1e5e] text-white' : 'border border-slate-300 text-transparent'
                            }">&#10003;</span>
                        </div>
                        <div class="h-36 rounded-xl bg-slate-100 border border-slate-200/70 flex items-center justify-center overflow-hidden">
                            ${imgUrl
                                ? `<img src="${imgUrl}" alt="${frame.name || 'Frame'}" class="w-full h-full object-contain">`
                                : `<span class="text-xs font-semibold text-slate-500">${frame.name || `Frame #${fid}`}</span>`
                            }
                        </div>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 truncate">${frame.name || `Frame #${fid}`}</div>
                        <div class="text-xs text-slate-500 mt-0.5">${slots} foto &bull; ${frame.layout || 'Format studio'}</div>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        function resetSessionPhotos() {
            rawCapturedBlobs = [];
            workingPhotoBlobs = [];
            activePhotoToken = null;
            uploadedGalleryBgFile = null;
            document.getElementById('selectedGalleryBgName').textContent = 'Belum ada file galeri dipilih';
            document.getElementById('aiStatusBanner').classList.add('hidden');
            renderSlots();
            syncAiPanelVisibility();
        }

        function selectFrame(id) {
            const found = framesList.find((f) => String(getFrameId(f)) === String(id));
            if (!found) return;
            selectedFrame = found;

            const slots = detectSlots(found);
            const name = found.name || `Frame #${getFrameId(found)}`;

            document.getElementById('selectedFrameTitle').textContent = name;
            document.getElementById('selectedFrameDesc').textContent = `${slots}x pengambilan foto • Durasi sesi estimasi: 2 menit`;
            document.getElementById('selectedFrameSlotsBadge').textContent = `${slots}x`;
            document.getElementById('presetNameLabel').textContent = name;
            document.getElementById('activePresetPill').classList.remove('hidden');
            document.getElementById('btnNextToStep2').disabled = false;

            resetSessionPhotos();
            renderFrames();
        }

        function renderVirtualBg() {
            const container = document.getElementById('virtualBgGrid');
            container.innerHTML = '';

            backgroundsList.forEach((bg, idx) => {
                const bid = getBackgroundId(bg);
                const active = !uploadedGalleryBgFile && selectedBgId === bid;
                const imgUrl = resolveAssetUrl(bg);
                const swatch = bg.isRaw
                    ? 'bg-slate-100 text-slate-600'
                    : BG_SWATCHES[idx % BG_SWATCHES.length];

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.onclick = () => {
                    uploadedGalleryBgFile = null;
                    document.getElementById('galleryBgFileInput').value = '';
                    document.getElementById('selectedGalleryBgName').textContent = 'Belum ada file galeri dipilih';
                    selectedBgId = bid;
                    renderVirtualBg();
                };
                btn.className = `rounded-xl p-1.5 border text-center transition cursor-pointer ${
                    active ? 'border-amber-500 ring-2 ring-amber-400/40 bg-amber-50/40' : 'border-slate-200 bg-white hover:border-slate-300'
                }`;
                btn.innerHTML = `
                    <div class="h-12 rounded-lg ${swatch} flex items-center justify-center text-[10px] font-bold relative overflow-hidden">
                        ${imgUrl ? `<img src="${imgUrl}" alt="${bg.name || 'BG'}" class="w-full h-full object-cover">` : `<span>${bg.badge || (bg.name || 'BG').slice(0, 8)}</span>`}
                        ${active ? '<span class="absolute top-1 right-1 w-4 h-4 rounded-full bg-amber-400 text-slate-950 text-[10px] flex items-center justify-center">&#10003;</span>' : ''}
                    </div>
                    <div class="text-[11px] font-semibold text-slate-700 mt-1 truncate">${bg.name || `BG #${bid}`}</div>
                `;
                container.appendChild(btn);
            });
        }

        function renderSlots() {
            const container = document.getElementById('photoSlotsContainer');
            const total = detectSlots(selectedFrame);
            const hasWorking = workingPhotoBlobs.length === total;
            const displayBlobs = hasWorking ? workingPhotoBlobs : rawCapturedBlobs;

            container.innerHTML = '';

            for (let i = 0; i < total; i++) {
                const blob = displayBlobs[i];
                const box = document.createElement('button');
                box.type = 'button';
                box.title = `Upload foto untuk Slot ${i + 1}`;
                box.className = 'group relative h-20 rounded-xl bg-slate-50 hover:bg-blue-50/60 border border-slate-200 hover:border-[#0a1e5e]/50 flex flex-col items-center justify-center overflow-hidden text-center cursor-pointer transition';

                box.addEventListener('click', () => {
                    targetUploadSlotIndex = i;
                    document.getElementById('singleSlotFileInput').click();
                });

                if (blob) {
                    const url = URL.createObjectURL(blob);
                    box.innerHTML = `
                        <img src="${url}" alt="Slot ${i + 1}" class="w-full h-full object-cover">
                        <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-slate-900/75 text-white text-[9px] font-bold">Slot ${i + 1}</span>
                    `;
                } else {
                    box.innerHTML = `<span class="text-sm font-bold text-slate-600">${i + 1}</span><span class="text-[10px] text-slate-400">SLOT ${i + 1}</span>`;
                }
                container.appendChild(box);
            }

            const filled = countFilledSlots();
            document.getElementById('slotCounterText').textContent = `${filled}/${total} Terisi`;

            const instr = document.getElementById('slotInstructionText');
            if (allSlotsCompleted()) {
                instr.textContent = 'Semua foto selesai diambil. Fitur AI bersifat opsional sebelum lanjut ke hasil.';
                instr.className = 'text-[11px] text-emerald-700 font-medium';
            } else {
                instr.textContent = `Ambil ${total - filled} foto lagi hingga semua slot terisi.`;
                instr.className = 'text-[11px] text-slate-400';
            }

            syncAiPanelVisibility();
        }

        async function initWebcam() {
            const video = document.getElementById('webcamVideo');
            const statusText = document.getElementById('cameraStatusText');
            try {
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    statusText.textContent = 'Webcam tidak tersedia — gunakan Pilih File Foto';
                    return;
                }
                const deviceId = document.getElementById('cameraSelect').value;
                const constraints = {
                    video: deviceId ? { deviceId: { exact: deviceId } } : true,
                    audio: false,
                };
                webcamStream = await navigator.mediaDevices.getUserMedia(constraints);
                video.srcObject = webcamStream;
                video.classList.remove('hidden');
                document.getElementById('cameraPreviewCanvas').classList.add('hidden');
                statusText.textContent = allSlotsCompleted() ? 'Semua slot foto selesai' : 'Kamera aktif';

                const devices = await navigator.mediaDevices.enumerateDevices();
                const select = document.getElementById('cameraSelect');
                const currentVal = select.value;
                const cams = devices.filter((d) => d.kind === 'videoinput');
                if (cams.length > 0 && select.options.length <= 1) {
                    select.innerHTML = '';
                    cams.forEach((cam, idx) => {
                        const opt = document.createElement('option');
                        opt.value = cam.deviceId;
                        opt.textContent = cam.label || `Kamera ${idx + 1}`;
                        select.appendChild(opt);
                    });
                    if (currentVal) select.value = currentVal;
                }
            } catch (e) {
                statusText.textContent = 'Izin kamera belum aktif — gunakan Pilih File Foto';
            }
        }

        function stopWebcam() {
            if (webcamStream) {
                webcamStream.getTracks().forEach((t) => t.stop());
                webcamStream = null;
            }
        }

        function sleep(ms) {
            return new Promise((r) => setTimeout(r, ms));
        }

        async function runCountdown(sec) {
            const overlay = document.getElementById('countdownOverlay');
            const numEl = document.getElementById('countdownNumber');
            overlay.classList.remove('hidden');
            for (let i = sec; i >= 1; i--) {
                numEl.textContent = String(i);
                await sleep(1000);
            }
            overlay.classList.add('hidden');
        }

        function loadImageFromSource(src) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => resolve(img);
                img.onerror = reject;
                img.src = src;
            });
        }

        function drawImageCover(ctx, img, x, y, w, h) {
            const imgW = img.naturalWidth || img.width || 1;
            const imgH = img.naturalHeight || img.height || 1;
            const imgRatio = imgW / imgH;
            const boxRatio = w / h;

            let sx = 0;
            let sy = 0;
            let sw = imgW;
            let sh = imgH;

            if (imgRatio > boxRatio) {
                sh = imgH;
                sw = imgH * boxRatio;
                sx = (imgW - sw) / 2;
            } else {
                sw = imgW;
                sh = imgW / boxRatio;
                sy = (imgH - sh) / 2;
            }

            ctx.save();
            ctx.beginPath();
            ctx.rect(x, y, w, h);
            ctx.clip();
            ctx.drawImage(img, sx, sy, sw, sh, x, y, w, h);
            ctx.restore();
        }

        function detectFrameSlotsAccurate(frameImg, expectedCount) {
            const w = frameImg.naturalWidth || 600;
            const h = frameImg.naturalHeight || 1200;

            try {
                const probe = document.createElement('canvas');
                const scale = Math.min(1, 360 / w);
                const pw = Math.max(10, Math.round(w * scale));
                const ph = Math.max(10, Math.round(h * scale));
                probe.width = pw;
                probe.height = ph;

                const pctx = probe.getContext('2d', { willReadFrequently: true });
                pctx.drawImage(frameImg, 0, 0, pw, ph);
                const { data } = pctx.getImageData(0, 0, pw, ph);

                const isTransparent = (x, y) => {
                    if (x < 0 || y < 0 || x >= pw || y >= ph) return false;
                    return data[(y * pw + x) * 4 + 3] < 80;
                };

                const midX0 = Math.round(pw * 0.38);
                const midX1 = Math.round(pw * 0.62);
                const midWidth = Math.max(1, midX1 - midX0 + 1);

                let contentTop = 0;
                for (let y = 0; y < ph; y++) {
                    let opaque = 0;
                    for (let x = midX0; x <= midX1; x++) if (!isTransparent(x, y)) opaque++;
                    if (opaque / midWidth > 0.5) { contentTop = y; break; }
                }

                let contentBottom = ph - 1;
                for (let y = ph - 1; y >= 0; y--) {
                    let opaque = 0;
                    for (let x = midX0; x <= midX1; x++) if (!isTransparent(x, y)) opaque++;
                    if (opaque / midWidth > 0.5) { contentBottom = y; break; }
                }

                const bands = [];
                let inBand = false;
                let bandStart = 0;

                for (let y = contentTop; y <= contentBottom; y++) {
                    let trans = 0;
                    for (let x = midX0; x <= midX1; x++) if (isTransparent(x, y)) trans++;
                    const open = (trans / midWidth) > 0.6;

                    if (open && !inBand) {
                        inBand = true;
                        bandStart = y;
                    } else if (!open && inBand) {
                        inBand = false;
                        if (y - bandStart >= ph * 0.05) {
                            bands.push({ y0: bandStart, y1: y - 1 });
                        }
                    }
                }
                if (inBand && (contentBottom - bandStart) >= ph * 0.05) {
                    bands.push({ y0: bandStart, y1: contentBottom });
                }

                if (bands.length > 0) {
                    const centerX = Math.round(pw * 0.5);
                    const rects = [];

                    for (const b of bands) {
                        const midY = Math.round((b.y0 + b.y1) / 2);

                        let leftEdge = centerX;
                        while (leftEdge > 0 && isTransparent(leftEdge - 1, midY)) leftEdge--;

                        let rightEdge = centerX;
                        while (rightEdge < pw - 1 && isTransparent(rightEdge + 1, midY)) rightEdge++;

                        let splitX = -1;
                        for (let x = leftEdge + 4; x <= rightEdge - 4; x++) {
                            if (!isTransparent(x, midY)) {
                                splitX = x;
                                break;
                            }
                        }

                        const bleed = 2;
                        if (splitX !== -1) {
                            let leftEnd = splitX - 1;
                            let rightStart = splitX + 1;
                            while (rightStart < pw - 1 && !isTransparent(rightStart, midY)) rightStart++;
                            let rightEnd = rightStart;
                            while (rightEnd < pw - 1 && isTransparent(rightEnd + 1, midY)) rightEnd++;

                            rects.push({
                                x: Math.max(0, leftEdge / scale - bleed),
                                y: Math.max(0, b.y0 / scale - bleed),
                                w: Math.max(20, (leftEnd - leftEdge) / scale + bleed * 2),
                                h: Math.max(20, (b.y1 - b.y0) / scale + bleed * 2),
                            });
                            rects.push({
                                x: Math.max(0, rightStart / scale - bleed),
                                y: Math.max(0, b.y0 / scale - bleed),
                                w: Math.max(20, (rightEnd - rightStart) / scale + bleed * 2),
                                h: Math.max(20, (b.y1 - b.y0) / scale + bleed * 2),
                            });
                        } else {
                            rects.push({
                                x: Math.max(0, leftEdge / scale - bleed),
                                y: Math.max(0, b.y0 / scale - bleed),
                                w: Math.max(20, (rightEdge - leftEdge) / scale + bleed * 2),
                                h: Math.max(20, (b.y1 - b.y0) / scale + bleed * 2),
                            });
                        }
                    }

                    if (rects.length > 0) return rects;
                }
            } catch (_) {}

            const count = Math.max(1, expectedCount || 3);
            const slotX = w * 0.21;
            const slotW = w * 0.58;
            const topStart = h * 0.195;
            const bottomEnd = h * 0.785;
            const areaH = Math.max(60, bottomEnd - topStart);
            const gap = count > 1 ? Math.min(24, areaH * 0.035) : 0;
            const slotH = (areaH - gap * (count - 1)) / count;

            return Array.from({ length: count }, (_, i) => ({
                x: slotX,
                y: topStart + i * (slotH + gap),
                w: slotW,
                h: slotH,
            }));
        }

        async function compositeSegmentedWithBackground(transparentPngBlob) {
            const fgUrl = URL.createObjectURL(transparentPngBlob);
            try {
                const fgImg = await loadImageFromSource(fgUrl);
                const w = fgImg.naturalWidth || 1080;
                const h = fgImg.naturalHeight || 720;

                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');

                if (uploadedGalleryBgFile) {
                    const bgUrl = URL.createObjectURL(uploadedGalleryBgFile);
                    try {
                        const bgImg = await loadImageFromSource(bgUrl);
                        drawImageCover(ctx, bgImg, 0, 0, w, h);
                    } finally {
                        URL.revokeObjectURL(bgUrl);
                    }
                } else if (selectedBgId !== null && selectedBgId !== undefined) {
                    const bgObj = backgroundsList.find((b) => String(getBackgroundId(b)) === String(selectedBgId));
                    const bgImgUrl = resolveAssetUrl(bgObj);
                    if (bgImgUrl) {
                        const bgImg = await loadImageFromSource(bgImgUrl);
                        drawImageCover(ctx, bgImg, 0, 0, w, h);
                    }
                }

                drawImageCover(ctx, fgImg, 0, 0, w, h);
                return await new Promise((r) => canvas.toBlob(r, 'image/png', 0.96));
            } finally {
                URL.revokeObjectURL(fgUrl);
            }
        }

        async function requestSegmentSession(photoBlob, { skipAi = false } = {}) {
            const segFd = new FormData();
            segFd.append('photo', photoBlob, 'capture.png');
            segFd.append('skip_ai', skipAi ? '1' : '0');

            if (selectedFrame && getFrameId(selectedFrame)) {
                segFd.append('id_frames', String(getFrameId(selectedFrame)));
            }
            if (!uploadedGalleryBgFile && selectedBgId !== null && selectedBgId !== undefined) {
                segFd.append('id_backgrounds', String(selectedBgId));
            }

            const segRes = await apiFetch(`${API_BASE}/photos/segment`, {
                method: 'POST',
                body: segFd,
            });

            const contentType = segRes.headers.get('content-type') || '';
            let segJson = null;
            let segBlob = null;

            if (contentType.includes('application/json')) {
                segJson = await segRes.json().catch(() => null);
            } else {
                segBlob = await segRes.blob().catch(() => null);
            }

            if (!segRes.ok) {
                throw new Error(segJson?.message || `Pemrosesan AI gagal (HTTP ${segRes.status}).`);
            }

            const token = extractPhotoToken(segRes, segJson);
            if (token) {
                activePhotoToken = token;
            }

            return { token, blob: segBlob, json: segJson };
        }

        document.getElementById('btnStartAutoCapture').addEventListener('click', async () => {
            const video = document.getElementById('webcamVideo');
            const statusText = document.getElementById('cameraStatusText');
            const btn = document.getElementById('btnStartAutoCapture');
            const totalSlots = detectSlots(selectedFrame);

            if (!webcamStream || video.classList.contains('hidden')) {
                alert('Kamera belum aktif. Silakan izinkan kamera atau klik "Pilih File Foto".');
                return;
            }

            btn.disabled = true;
            rawCapturedBlobs = [];
            workingPhotoBlobs = [];
            activePhotoToken = null;
            renderSlots();

            try {
                for (let i = 0; i < totalSlots; i++) {
                    statusText.textContent = `Menyiapkan pose ${i + 1} dari ${totalSlots}...`;
                    await runCountdown(countdownSeconds);

                    const snapCanvas = document.createElement('canvas');
                    snapCanvas.width = video.videoWidth || 1280;
                    snapCanvas.height = video.videoHeight || 720;
                    snapCanvas.getContext('2d').drawImage(video, 0, 0, snapCanvas.width, snapCanvas.height);

                    const rawBlob = await new Promise((r) => snapCanvas.toBlob(r, 'image/jpeg', 0.92));
                    rawCapturedBlobs[i] = rawBlob;
                    workingPhotoBlobs = [...rawCapturedBlobs];
                    renderSlots();
                }
                statusText.textContent = 'Semua foto selesai — pilih fitur AI (opsional) atau lanjut ke hasil';
            } catch (err) {
                statusText.textContent = 'Terjadi kendala saat mengambil foto';
                alert(err.message);
            } finally {
                btn.disabled = false;
            }
        });

        document.getElementById('fallbackFileInput').addEventListener('change', (e) => {
            const files = Array.from(e.target.files || []);
            if (!files.length) return;
            const totalSlots = detectSlots(selectedFrame);

            if (allSlotsCompleted() && files.length === totalSlots) {
                rawCapturedBlobs = files.slice(0, totalSlots);
            } else {
                let cursor = getFirstEmptySlotIndex();
                for (const file of files) {
                    if (cursor >= totalSlots) cursor = 0;
                    rawCapturedBlobs[cursor] = file;
                    cursor++;
                }
            }

            workingPhotoBlobs = [];
            activePhotoToken = null;
            renderSlots();

            document.getElementById('cameraStatusText').textContent = allSlotsCompleted()
                ? 'Semua foto selesai — pilih fitur AI (opsional) atau lanjut ke hasil'
                : `Terisi ${countFilledSlots()} dari ${totalSlots} slot`;
            e.target.value = '';
        });

        document.getElementById('singleSlotFileInput').addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const totalSlots = detectSlots(selectedFrame);
            const idx = Math.min(Math.max(0, targetUploadSlotIndex), totalSlots - 1);

            rawCapturedBlobs[idx] = file;
            workingPhotoBlobs = [];
            activePhotoToken = null;
            renderSlots();

            document.getElementById('cameraStatusText').textContent = allSlotsCompleted()
                ? 'Semua foto selesai — pilih fitur AI (opsional) atau lanjut ke hasil'
                : `Slot ${idx + 1} diperbarui (${countFilledSlots()}/${totalSlots} terisi)`;
            e.target.value = '';
        });

        document.getElementById('btnResetSlots').addEventListener('click', () => {
            resetSessionPhotos();
            document.getElementById('cameraStatusText').textContent = 'Slot foto direset — silakan ambil foto ulang';
        });

        document.getElementById('btnChooseRemoveBg').addEventListener('click', () => {
            if (!allSlotsCompleted()) return;
            const panel = document.getElementById('removeBgPanel');
            panel.classList.toggle('hidden');
            if (!panel.classList.contains('hidden')) {
                renderVirtualBg();
                setAiBanner('Pilih background atau upload dari galeri, lalu tekan "Proses Hapus BG Sekarang".');
            }
        });

        document.getElementById('galleryBgFileInput').addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;
            uploadedGalleryBgFile = file;
            selectedBgId = null;
            document.getElementById('selectedGalleryBgName').textContent = `Galeri: ${file.name}`;
            renderVirtualBg();
        });

        document.getElementById('btnProcessRemoveBg').addEventListener('click', async () => {
            if (!allSlotsCompleted()) return;
            const btn = document.getElementById('btnProcessRemoveBg');
            btn.disabled = true;
            btn.textContent = 'Memproses Hapus BG...';
            setAiBanner('Mengirim foto ke layanan AI u2net & menggabungkan background...');

            try {
                const processed = [];
                for (let i = 0; i < rawCapturedBlobs.length; i++) {
                    const { blob, token } = await requestSegmentSession(rawCapturedBlobs[i], { skipAi: false });
                    if (token) activePhotoToken = token;

                    if (blob) {
                        const composited = await compositeSegmentedWithBackground(blob);
                        processed.push(composited || blob);
                    } else {
                        processed.push(rawCapturedBlobs[i]);
                    }
                }

                workingPhotoBlobs = processed;
                renderSlots();
                setAiBanner('Hapus BG & background selesai diterapkan pada semua foto.');
            } catch (err) {
                setAiBanner(err.message, 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Proses Hapus BG Sekarang';
            }
        });

        document.getElementById('btnTriggerEnhance').addEventListener('click', async () => {
            if (!allSlotsCompleted()) return;
            const sourceList = workingPhotoBlobs.length === rawCapturedBlobs.length ? workingPhotoBlobs : rawCapturedBlobs;
            const btn = document.getElementById('btnTriggerEnhance');
            btn.disabled = true;
            btn.textContent = 'Meningkatkan Resolusi...';
            setAiBanner('Sedang memproses peningkatan resolusi & ketajaman foto...');

            try {
                const enhanced = [];
                for (let i = 0; i < sourceList.length; i++) {
                    const imgUrl = URL.createObjectURL(sourceList[i]);
                    const img = await new Promise((resolve, reject) => {
                        const el = new Image();
                        el.onload = () => resolve(el);
                        el.onerror = reject;
                        el.src = imgUrl;
                    });

                    const upCanvas = document.createElement('canvas');
                    upCanvas.width = Math.min(2400, (img.naturalWidth || 1080) * 1.5);
                    upCanvas.height = Math.min(2400, (img.naturalHeight || 1080) * 1.5);
                    const uctx = upCanvas.getContext('2d');
                    uctx.imageSmoothingEnabled = true;
                    uctx.imageSmoothingQuality = 'high';
                    uctx.filter = 'contrast(1.06) saturate(1.05)';
                    uctx.drawImage(img, 0, 0, upCanvas.width, upCanvas.height);
                    URL.revokeObjectURL(imgUrl);

                    const blob = await new Promise((r) => upCanvas.toBlob(r, 'image/png', 0.98));
                    enhanced.push(blob);
                }

                workingPhotoBlobs = enhanced;
                renderSlots();
                setAiBanner('Peningkatan resolusi selesai diterapkan.');
            } catch (err) {
                setAiBanner(err.message || 'Gagal meningkatkan resolusi.', 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Peningkatan Resolusi';
            }
        });

        async function drawFinalCanvas() {
            const canvas = document.getElementById('finalCanvas');
            const ctx = canvas.getContext('2d');

            const photosToDraw = workingPhotoBlobs.length ? workingPhotoBlobs : rawCapturedBlobs;
            const totalSlots = detectSlots(selectedFrame);
            const frameUrl = resolveAssetUrl(selectedFrame);

            let frameImg = null;
            if (frameUrl) {
                try {
                    frameImg = await loadImageFromSource(frameUrl);
                } catch (_) {
                    frameImg = null;
                }
            }

            const targetW = 600;
            if (frameImg && frameImg.naturalWidth && frameImg.naturalHeight) {
                const scaleRatio = targetW / frameImg.naturalWidth;
                canvas.width = targetW;
                canvas.height = Math.max(300, Math.round(frameImg.naturalHeight * scaleRatio));

                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                const rawSlots = detectFrameSlotsAccurate(frameImg, totalSlots);
                const slotsRect = rawSlots.map((r) => ({
                    x: r.x * scaleRatio,
                    y: r.y * scaleRatio,
                    w: r.w * scaleRatio,
                    h: r.h * scaleRatio,
                }));

                for (let i = 0; i < Math.min(photosToDraw.length, slotsRect.length); i++) {
                    const blob = photosToDraw[i];
                    if (!blob) continue;
                    const rect = slotsRect[i];
                    const url = URL.createObjectURL(blob);
                    try {
                        const img = await loadImageFromSource(url);
                        drawImageCover(ctx, img, rect.x, rect.y, rect.w, rect.h);
                    } finally {
                        URL.revokeObjectURL(url);
                    }
                }

                ctx.drawImage(frameImg, 0, 0, canvas.width, canvas.height);
                return;
            }

            canvas.width = targetW;
            canvas.height = totalSlots === 3 ? 1200 : 800;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
        }

        function renderQr(containerId, url) {
            const el = document.getElementById(containerId);
            el.innerHTML = '';
            if (!url) {
                el.innerHTML = '<span class="text-xs text-slate-400">Belum tersedia</span>';
                return;
            }
            const img = document.createElement('img');
            img.src = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=' + encodeURIComponent(url);
            img.alt = 'QR Code';
            img.className = 'w-32 h-32';
            el.appendChild(img);
        }

        document.getElementById('btnSubmitFinal').addEventListener('click', async () => {
            if (!allSlotsCompleted()) {
                alert('Selesaikan seluruh slot foto terlebih dahulu.');
                return;
            }

            const btn = document.getElementById('btnSubmitFinal');
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            try {
                const firstPhoto = rawCapturedBlobs.find(Boolean);
                if (!activePhotoToken && firstPhoto) {
                    const { token } = await requestSegmentSession(firstPhoto, { skipAi: true });
                    activePhotoToken = token;
                }

                if (!activePhotoToken) {
                    throw new Error('Gagal membuat token sesi foto.');
                }

                const canvas = document.getElementById('finalCanvas');
                const finalBlob = await new Promise((r) => canvas.toBlob(r, 'image/png', 0.95));
                const shareGallery = document.getElementById('shareToGalleryCheckbox').checked;

                const fd = new FormData();
                fd.append('photo', finalBlob, 'final.png');
                fd.append('share_to_gallery', shareGallery ? '1' : '0');

                const res = await apiFetch(`${API_BASE}/photos/${encodeURIComponent(activePhotoToken)}/final`, {
                    method: 'POST',
                    body: fd,
                });

                const json = await res.json().catch(() => ({}));
                if (!res.ok) {
                    throw new Error(json.message || 'Gagal menyimpan hasil akhir');
                }

                document.getElementById('qrPanelEmpty').classList.add('hidden');
                document.getElementById('qrPanelResult').classList.remove('hidden');

                renderQr('qrDirectBox', json.download_url);
                document.getElementById('qrDirectUrl').textContent = json.download_url || '-';

                renderQr('qrDriveBox', json.gdrive_url);
                document.getElementById('qrDriveUrl').textContent = json.gdrive_url || 'Belum tersedia di Google Drive';
            } catch (err) {
                alert(err.message);
            } finally {
                btn.disabled = false;
                btn.textContent = 'Simpan Hasil & Buat 2 QR';
            }
        });

        document.querySelectorAll('.delay-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                countdownSeconds = Number(btn.dataset.delay);
                document.querySelectorAll('.delay-btn').forEach((b) => {
                    const active = Number(b.dataset.delay) === countdownSeconds;
                    b.className = active
                        ? 'delay-btn py-2 rounded-lg text-xs font-bold border border-[#0a1e5e] bg-[#0a1e5e] text-white cursor-pointer'
                        : 'delay-btn py-2 rounded-lg text-xs font-bold border border-slate-200 bg-slate-50 text-slate-700 cursor-pointer';
                });
            });
        });

        (async () => {
            const grid = document.getElementById('framesGrid');

            try {
                const [catJson, frameJson, bgJson] = await Promise.all([
                    fetchJsonWithTimeout(`${API_BASE}/categories`),
                    fetchJsonWithTimeout(`${API_BASE}/frames`),
                    fetchJsonWithTimeout(`${API_BASE}/backgrounds`),
                ]);

                categoriesList = catJson ? unwrapList(catJson) : [];
                framesList = frameJson ? unwrapList(frameJson) : [];
                const fetchedBgs = bgJson ? unwrapList(bgJson) : [];

                backgroundsList = [
                    { id: null, name: 'Nonaktif / Asli', badge: 'Raw', isRaw: true },
                    ...fetchedBgs,
                ];

                if (fetchedBgs.length > 0) {
                    selectedBgId = getBackgroundId(fetchedBgs[0]);
                }

                renderCategoryTabs();

                if (!frameJson) {
                    if (grid) {
                        grid.innerHTML = '<div class="text-xs text-rose-600 col-span-full py-8 text-center bg-white rounded-2xl border border-rose-200">Gagal mengambil data frame dari server.</div>';
                    }
                } else if (framesList.length > 0) {
                    selectFrame(getFrameId(framesList[0]));
                } else {
                    renderFrames();
                }

                renderVirtualBg();
                syncAiPanelVisibility();
            } catch (_) {
                if (grid) {
                    grid.innerHTML = '<div class="text-xs text-rose-600 col-span-full py-8 text-center bg-white rounded-2xl border border-rose-200">Terjadi kesalahan saat memuat frame.</div>';
                }
            }
        })();
    </script>
</body>
</html>
