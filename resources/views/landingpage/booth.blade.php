<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PNB Photobooth — Politeknik Negeri Bali</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* baru */
        @keyframes emblemFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }

        .animate-emblem-float {
            animation: emblemFloat 5s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-camera-pulse,
            .animate-emblem-float {
                animation: none;
            }
        }
        /* --- */

        @keyframes cameraPulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.55);
            }
            50% {
                transform: scale(1.04);
                box-shadow: 0 0 0 12px rgba(251, 191, 36, 0);
            }
        }

        @keyframes cameraFloat {
            0%, 100% { transform: translateY(0px) rotate(-1deg); }
            50% { transform: translateY(-6px) rotate(1.5deg); }
        }

        .animate-camera-pulse {
            animation: cameraPulse 2.2s infinite ease-in-out;
        }

        .animate-camera-float {
            animation: cameraFloat 3.4s infinite ease-in-out;
        }
    </style>
</head>
<body class="public-page-background flex min-h-screen flex-col overflow-x-hidden text-slate-900">
    {{-- Navbar --}}
    @include('landingpage.partials.navbar')

    {{-- Stepper Bar --}}
    <div id="boothStepper" class="hidden border-b border-slate-200 bg-white">
        <div class="mx-auto flex w-full max-w-[1440px] items-center justify-between gap-2 px-4 py-2.5 sm:px-8 sm:py-3 lg:px-12">
            <div class="flex w-full items-center justify-between gap-2 sm:gap-3 md:gap-4 text-[11px] sm:text-xs md:text-sm min-w-0 overflow-x-auto">
                <button type="button" onclick="showStep(1)" id="stepBadge1" class="flex items-center gap-1 font-bold text-[#071f57] cursor-pointer shrink-0">
                    <span class="w-5 h-5 rounded-full bg-[#071f57] text-white flex items-center justify-center text-[10px]">1</span>
                    <span>Beranda</span>
                </button>
                <span class="w-3 sm:w-5 md:w-6 h-[2px] bg-slate-200 shrink-0"></span>
                <button type="button" onclick="showStep(2)" id="stepBadge2" class="flex items-center gap-1 font-medium text-slate-400 cursor-pointer shrink-0">
                    <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px]">2</span>
                    <span>Layout</span>
                </button>
                <span class="w-3 sm:w-5 md:w-6 h-[2px] bg-slate-200 shrink-0"></span>
                <button type="button" onclick="showStep(3)" id="stepBadge3" class="flex items-center gap-1 font-medium text-slate-400 cursor-pointer shrink-0">
                    <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px]">3</span>
                    <span>Ambil Foto</span>
                </button>
                <span class="w-3 sm:w-5 md:w-6 h-[2px] bg-slate-200 shrink-0"></span>
                <button type="button" onclick="showStep(4)" id="stepBadge4" class="flex items-center gap-1 font-medium text-slate-400 cursor-pointer shrink-0">
                    <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px]">4</span>
                    <span>Frame &amp; BG</span>
                </button>
                <span class="w-3 sm:w-5 md:w-6 h-[2px] bg-slate-200 shrink-0"></span>
                <button type="button" onclick="showStep(5)" id="stepBadge5" class="flex items-center gap-1 font-medium text-slate-400 cursor-pointer shrink-0">
                    <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px]">5</span>
                    <span>Hasil &amp; QR</span>
                </button>
            </div>

        </div>
    </div>

    <main class="relative flex w-full flex-1 flex-col">
        <div id="networkStatusSection" class="hidden w-full px-4 pt-5 sm:px-6">
            <div id="networkStatusBanner" role="status" aria-live="polite" class="mx-auto max-w-7xl rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-700">
                Memeriksa koneksi layanan AI...
            </div>
        </div>

{{-- ================= STEP 1: BERANDA ================= --}}
<section id="step1Section" class="relative isolate flex min-h-[calc(100vh-72px)] flex-1 items-center justify-center overflow-hidden px-4 py-10 sm:min-h-[calc(100vh-84px)] sm:px-8">
    <div class="pointer-events-none absolute left-[11%] top-[16%] h-3 w-3 rounded-full bg-sky-500/50"></div>
    <div class="pointer-events-none absolute left-[4.5%] top-[25%] h-1.5 w-1.5 rounded-full bg-sky-500/45"></div>
    <div class="pointer-events-none absolute right-[9%] top-[22%] h-3 w-3 rounded-full bg-amber-300/65"></div>
    <div class="pointer-events-none absolute bottom-[12%] right-[11%] h-3 w-3 rounded-full bg-sky-500/50"></div>
    <div class="pointer-events-none absolute bottom-[19%] left-[3%] h-2 w-2 rounded-full bg-amber-300/65"></div>

    <div class="relative z-10 mx-auto flex w-full max-w-4xl flex-col items-center text-center">
        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#92721d] sm:text-sm sm:tracking-[0.24em]">Studio Foto Digital · Politeknik Negeri Bali</p>
        <h1 class="mt-4 text-[2.35rem] font-extrabold leading-[1.05] tracking-[-0.045em] text-[#10284d] sm:mt-5 sm:text-6xl lg:text-[4.5rem]">
            Abadikan momenmu
            <span class="mt-1 block font-serif text-[2.05rem] font-medium italic tracking-[-0.035em] text-[#b28a24] sm:mt-2 sm:text-6xl lg:text-[4.4rem]">dalam hitungan detik</span>
        </h1>
        <div class="animate-camera-float relative mt-4 w-[min(74vw,330px)] sm:mt-7 sm:w-[min(46vw,430px)]">
            <svg viewBox="0 0 460 300" role="img" aria-label="Ilustrasi kamera PNB Photobooth" class="block h-auto w-full select-none drop-shadow-[0_24px_22px_rgba(10,30,65,0.18)]">
                <defs>
                    <linearGradient id="cameraBody" x1="45" y1="70" x2="415" y2="280" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#102c68"/>
                        <stop offset=".55" stop-color="#071b49"/>
                        <stop offset="1" stop-color="#061438"/>
                    </linearGradient>
                    <linearGradient id="cameraGold" x1="150" y1="55" x2="310" y2="245" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#ffe985"/>
                        <stop offset=".48" stop-color="#d4a82c"/>
                        <stop offset="1" stop-color="#f9d85a"/>
                    </linearGradient>
                </defs>
                <path d="M57 105h69l29-39h121l31 39h61c21 0 38 17 38 38v94c0 20-16 36-36 36H82c-21 0-38-17-38-38v-94c0-20 13-36 30-36Z" fill="url(#cameraBody)" stroke="#d6ac37" stroke-width="4" stroke-linejoin="round"/>
                <path d="m166 103 24-34h113l27 34H166Z" fill="#071638" stroke="url(#cameraGold)" stroke-width="3" stroke-linejoin="round"/>
                <path d="M188 61h83" stroke="#f2ce55" stroke-width="8" stroke-linecap="round"/>
                <rect x="79" y="82" width="54" height="17" rx="8.5" fill="#e5bd42"/>
                <rect x="86" y="86" width="41" height="9" rx="4.5" fill="#f7d867"/>
                <rect x="346" y="84" width="45" height="18" rx="3" fill="#071638" stroke="#d6ac37" stroke-width="2"/>
                <path d="M354 87v12m8-12v12m8-12v12m8-12v12m8-12v12" stroke="#e7c34e" stroke-width="2"/>
                <path d="M47 128c18 2 34 17 34 37v47c0 17-13 31-30 32l-7-3V128Z" fill="#07132e" stroke="#bf982d" stroke-width="2"/>
                <circle cx="230" cy="178" r="91" fill="#061438" stroke="url(#cameraGold)" stroke-width="6"/>
                <circle cx="230" cy="178" r="77" fill="#0b214f" stroke="#e6c348" stroke-width="3"/>
                <circle cx="230" cy="178" r="68" fill="none" stroke="#f7df80" stroke-width="2" stroke-dasharray="4 5"/>
                <circle cx="230" cy="178" r="55" fill="#102653" stroke="#d2a82d" stroke-width="4"/>
                <circle cx="230" cy="178" r="43" fill="#08183d" stroke="#e5bd42" stroke-width="2"/>
                <circle cx="115" cy="126" r="6" fill="#f6d863"/>
                <circle cx="374" cy="134" r="6" fill="#f6d863"/>
                <rect x="344" y="173" width="12" height="31" rx="6" fill="#d5ad3b"/>
                <text x="335" y="249" fill="#f6d863" font-family="Arial, sans-serif" font-size="12" font-weight="700" letter-spacing="2">PNB</text>
            </svg>
            <button type="button" onclick="showStep(2)" aria-label="Mulai photobooth" class="animate-camera-pulse absolute left-1/2 top-[59.3%] flex h-[70px] w-[70px] -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border-[5px] border-[#e5bd42] bg-gradient-to-b from-[#ffe893] to-[#e7b936] text-sm font-extrabold text-[#10284d] shadow-[inset_0_-6px_8px_rgba(154,108,0,0.2),0_5px_8px_rgba(0,0,0,0.28)] transition hover:scale-105 focus:outline-none focus:ring-4 focus:ring-amber-300/70 sm:h-[92px] sm:w-[92px] sm:text-lg">Mulai</button>
        </div>
    </div>
</section>

     

        {{-- ================= STEP 2: PEMILIHAN LAYOUT ================= --}}
        <section id="step2Section" class="hidden w-full max-w-7xl space-y-6 self-center px-4 py-6 sm:px-6">
            <div class="space-y-1">
                <h2 class="text-2xl font-bold text-slate-900">Pilih Layout Foto</h2>
                <p class="text-sm text-slate-500">Pilih layout terlebih dahulu (Single, Strip 2, 3, 2x2, 2x3, atau 2x4) sebelum masuk ke kamera.</p>
            </div>

            <div id="layoutCardsGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4"></div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-xs font-extrabold text-amber-800">
                        <span id="selectedLayoutSlotsBadge">3x</span>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            Layout Terpilih: <span id="selectedLayoutTitle" class="text-[#071f57]">Strip 3</span>
                        </div>
                        <div id="selectedLayoutDesc" class="text-xs text-slate-500">
                            3 slot foto strip klasik photobooth
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="showStep(1)"
                        class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold cursor-pointer">
                        &larr; Beranda
                    </button>
                    <button type="button" onclick="goToPhotoPageFromLayout()"
                        class="px-5 py-2.5 rounded-xl bg-[#071f57] hover:bg-blue-950 text-white text-sm font-bold inline-flex items-center gap-2 cursor-pointer">
                        <span>Lanjut Ambil Foto</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </div>
        </section>

        {{-- ================= STEP 3: AMBIL FOTO & PREVIEW DI SEBELAHNYA ================= --}}
        <section id="step3Section" class="hidden w-full max-w-7xl space-y-6 self-center px-4 py-6 sm:px-6">
            <div class="grid lg:grid-cols-12 gap-6 items-start">
                {{-- Kiri: Kamera & Kontrol Jepret --}}
                <div class="lg:col-span-6 space-y-4">
                    <div class="relative bg-black rounded-2xl overflow-hidden aspect-[4/3] lg:aspect-[16/10] border border-slate-800 flex items-center justify-center">
                        <video id="webcamVideo" autoplay playsinline muted class="w-full h-full object-cover hidden"></video>
                        <canvas id="cameraPreviewCanvas" class="w-full h-full object-contain"></canvas>

                        <div id="countdownOverlay" class="hidden absolute inset-0 bg-black/55 flex items-center justify-center">
                            <span id="countdownNumber" class="text-7xl font-extrabold text-amber-400 drop-shadow">3</span>
                        </div>

                        <div class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-slate-900/85 text-white text-xs font-medium flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span id="cameraStatusText">Siap mengambil foto</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-white rounded-2xl border border-slate-200 p-4">
                        <div class="space-y-1.5">
                            <span class="text-xs font-bold text-slate-900">Waktu Jepret</span>
                            <div class="grid grid-cols-3 gap-1.5">
                                <button type="button" data-delay="1" class="delay-btn py-2 rounded-lg text-xs font-bold border border-slate-200 bg-slate-50 text-slate-700 cursor-pointer">1d</button>
                                <button type="button" data-delay="3" class="delay-btn py-2 rounded-lg text-xs font-bold border border-[#071f57] bg-[#071f57] text-white cursor-pointer">3d</button>
                                <button type="button" data-delay="5" class="delay-btn py-2 rounded-lg text-xs font-bold border border-slate-200 bg-slate-50 text-slate-700 cursor-pointer">5d</button>
                            </div>
                        </div>

                        <div class="sm:col-span-2 space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900">Kamera</span>
                                <span id="cameraBadge" class="text-[11px] font-semibold text-emerald-600">&bull; Aktif</span>
                            </div>
                            <select id="cameraSelect" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50 text-xs font-medium text-slate-800">
                                <option value="">Kamera Default / Webcam</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button id="btnStartAutoCapture" type="button"
                            class="flex-1 py-3.5 px-5 rounded-xl bg-[#071f57] hover:bg-blue-950 disabled:opacity-50 text-white font-bold text-sm flex items-center justify-center gap-2 cursor-pointer">
                            <span>Mulai Foto Otomatis</span>
                        </button>

                        <label class="py-3.5 px-4 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold text-xs sm:text-sm cursor-pointer flex items-center justify-center">
                            <span>Pilih File Foto</span>
                            <input id="fallbackFileInput" type="file" accept="image/jpeg,image/png,image/webp" multiple class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Kanan: Preview Foto di Sebelah Kamera (Klik untuk Lihat Full) --}}
                <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Preview Foto</h2>
                            <p class="text-xs text-slate-500">Klik foto untuk melihat ukuran penuh, atau ganti file pada slot tertentu.</p>
                        </div>
                        <span id="slotCounterText" class="text-xs font-bold text-[#071f57] shrink-0">0/3 Terisi</span>
                    </div>

                    <div id="photoSlotsContainer" class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-[420px] overflow-y-auto pr-1"></div>
                    <input id="singleSlotFileInput" type="file" accept="image/jpeg,image/png,image/webp" class="hidden">

                    <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                        <button type="button" id="btnResetSlots" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">
                            Ulangi Semua Foto
                        </button>
                        <span class="text-[11px] text-slate-400">Klik gambar untuk full view</span>
                    </div>
                </div>
            </div>

            {{-- Footer Step 3 --}}
            <div class="flex items-center justify-between pt-2">
                <button type="button" onclick="showStep(2)" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-sm font-bold cursor-pointer">
                    &larr; Ganti Layout
                </button>
                <button type="button" id="btnGoToStep4" onclick="showStep(4)" disabled class="px-5 py-2.5 rounded-xl bg-[#071f57] hover:bg-blue-950 disabled:opacity-40 text-white text-sm font-bold cursor-pointer">
                    Lanjut Pilih Frame &amp; BG &rarr;
                </button>
            </div>
        </section>

        {{-- ================= STEP 4: PEMILIHAN FRAME, BACKGROUND & AI ================= --}}
        <section id="step4Section" class="hidden w-full max-w-7xl space-y-6 self-center px-4 py-6 sm:px-6">
            <div class="grid lg:grid-cols-12 gap-6 items-start">
                {{-- Kiri: Ringkasan Preview Foto (Klik untuk Full) --}}
                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Foto Terambil</h2>
                            <p class="text-xs text-slate-500">Klik foto untuk melihat tampilan penuh.</p>
                        </div>
                        <button type="button" onclick="showStep(3)" class="text-xs font-bold text-[#071f57] hover:underline cursor-pointer">
                            + Ambil / Ganti Foto
                        </button>
                    </div>

                    <div id="step4PhotoPreviewList" class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-[420px] overflow-y-auto pr-1"></div>
                </div>

                {{-- Kanan: Pilih Frame (Sesuai Layout), Background & Fitur AI Opsional --}}
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 space-y-5">
                    {{-- Pilih Frame --}}
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Pilih Frame</h3>
                                <p id="frameLayoutFilterInfo" class="text-[11px] text-slate-500">Menampilkan frame untuk layout Strip 3</p>
                            </div>
                            <span id="selectedFrameLabel" class="text-xs font-semibold text-[#071f57] truncate max-w-[180px]">-</span>
                        </div>

                        <div class="flex flex-wrap gap-1.5" id="frameCategoryTabs">
                            <button type="button" data-cat="SEMUA" class="cat-btn px-2.5 py-1 rounded-md text-[11px] font-bold bg-[#071f57] text-white cursor-pointer">
                                SEMUA
                            </button>
                        </div>

                        <div id="framesGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5 max-h-56 overflow-y-auto pr-1">
                            <div class="text-xs text-slate-400 col-span-full py-6 text-center bg-slate-50 rounded-xl border border-slate-200">
                                Memuat frame...
                            </div>
                        </div>
                    </div>

                    {{-- Pilih Background --}}
                    <div class="space-y-3 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-bold text-slate-900">Pilih Background</h3>
                            <span class="text-xs text-slate-400">Studio / Galeri</span>
                        </div>

                        <div id="backgroundCategoryTabs" class="flex flex-wrap gap-1.5"></div>
                        <div id="virtualBgGrid" class="grid grid-cols-3 sm:grid-cols-4 gap-2"></div>

                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2">
                                <label class="flex-1 py-2.5 px-3 rounded-xl bg-slate-50 hover:bg-blue-50 border border-dashed border-slate-300 text-[#071f57] text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer transition">
                                    <span>Upload Background dari Galeri</span>
                                    <input id="galleryBgFileInput" type="file" accept="image/jpeg,image/png,image/webp" class="hidden">
                                </label>
                                <button type="button" id="btnClearGalleryBg" class="hidden py-2.5 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer">
                                    Hapus
                                </button>
                            </div>
                            <div id="selectedGalleryBgName" class="text-[11px] text-slate-500 truncate">
                                Belum ada file galeri dipilih
                            </div>
                            <div id="galleryBgPreview" class="hidden overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2">
                                <img id="galleryBgPreviewImage" alt="Pratinjau background galeri" class="mx-auto max-h-40 w-full rounded-lg object-contain">
                                <p class="pt-2 text-center text-[11px] text-slate-500">Pratinjau background pilihan. Jalankan AI untuk menerapkannya pada foto.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Fitur AI Opsional --}}
                    <div id="aiFeaturesLockedNotice" class="p-3.5 rounded-xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-slate-500">
                        Lengkapi semua slot foto di tahap sebelumnya untuk memakai fitur AI opsional.
                    </div>

                    <div id="aiFeaturesUnlockedBox" class="hidden space-y-3 pt-4 border-t border-slate-200">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-slate-900">Fitur AI (Opsional)</span>
                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">Siap Dipakai</span>
                        </div>

                        <div class="rounded-xl border border-blue-100 bg-blue-50/50 p-3 space-y-2.5">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Hapus latar belakang</p>
                                <p class="text-[11px] text-slate-500">Pisahkan subjek dan terapkan background pilihan.</p>
                            </div>
                            <button type="button" id="btnProcessRemoveBg"
                                class="w-full py-2.5 px-3 rounded-xl bg-[#071f57] hover:bg-blue-950 disabled:opacity-50 text-white text-xs font-bold transition cursor-pointer">
                                Terapkan Hapus BG &amp; Background
                            </button>
                        </div>

                        <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-3 space-y-2.5">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Kualitas foto &amp; wajah</p>
                                <p class="text-[11px] text-slate-500">Jalankan terpisah dari penghapusan background.</p>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <button type="button" id="btnTriggerEnhance"
                                    class="py-2.5 px-3 rounded-xl bg-amber-400 hover:bg-amber-300 disabled:opacity-50 text-slate-950 text-xs font-bold transition cursor-pointer">
                                    Peningkatan Resolusi
                                </button>
                                <button type="button" id="btnEnhanceFace"
                                    class="py-2.5 px-3 rounded-xl bg-violet-600 hover:bg-violet-700 disabled:opacity-50 text-white text-xs font-bold transition cursor-pointer">
                                    Perbaiki Wajah (GFPGAN)
                                </button>
                            </div>
                            <label for="faceEnhanceStrength" class="block text-[11px] font-semibold text-slate-700">
                                Kekuatan penghalusan wajah: <span id="faceEnhanceStrengthValue">40%</span>
                            </label>
                            <input id="faceEnhanceStrength" type="range" min="0.10" max="1.00" step="0.05" value="0.40"
                                class="w-full accent-violet-600 cursor-pointer">
                            <div class="flex justify-between text-[10px] text-slate-500"><span>Lebih natural</span><span>Lebih kuat</span></div>
                        </div>

                        <div id="aiStatusBanner" class="hidden p-2.5 rounded-lg text-xs bg-blue-50 text-blue-800 border border-blue-200"></div>
                        <button type="button" id="btnRetryAiProcessing"
                            class="hidden py-2 px-3 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-800 border border-rose-200 text-xs font-bold cursor-pointer">
                            Ulangi Proses AI
                        </button>
                    </div>
                </div>
            </div>

            {{-- Footer Step 4 --}}
            <div class="flex items-center justify-between pt-2">
                <button type="button" onclick="showStep(3)" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-sm font-bold cursor-pointer">
                    &larr; Kembali ke Ambil Foto
                </button>
                <button type="button" id="btnGoToStep5" onclick="showStep(5)" disabled class="px-5 py-2.5 rounded-xl bg-[#071f57] hover:bg-blue-950 disabled:opacity-40 text-white text-sm font-bold cursor-pointer">
                    Lihat Hasil &amp; QR &rarr;
                </button>
            </div>
        </section>

        {{-- ================= STEP 5: HASIL FOTO & QR CODE ================= --}}
        <section id="step5Section" class="hidden w-full max-w-7xl space-y-6 self-center px-4 py-6 sm:px-6">
            <div class="grid lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900">Hasil Akhir &amp; Publikasi Galeri</h2>

                    <div class="bg-slate-100 rounded-xl border border-slate-200 p-3 flex items-center justify-center">
                        <canvas id="finalCanvas" width="600" height="1200"
                            style="max-height: 420px; width: auto; max-width: 100%;"
                            class="rounded-lg shadow-2xs"></canvas>
                    </div>

                    <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input id="shareToGalleryCheckbox" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-[#071f57]">
                        <span>Tampilkan hasil foto ini di galeri web PNB Photobooth</span>
                    </label>

                    <div class="flex flex-wrap gap-3">
                        <button id="btnSubmitFinal" type="button" class="px-5 py-2.5 rounded-xl bg-[#071f57] hover:bg-blue-950 disabled:opacity-50 text-white text-sm font-bold cursor-pointer">
                            Simpan Hasil &amp; Buat QR Unduhan
                        </button>
                        <button type="button" onclick="showStep(4)" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold cursor-pointer">
                            Kembali ke Frame &amp; BG
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
                    <h3 class="text-lg font-bold text-slate-900">QR Code Unduhan</h3>
                    <p class="text-xs text-slate-500">Pindai QR Code ini menggunakan kamera smartphone untuk mengunduh hasil foto.</p>

                    <div id="qrPanelEmpty" class="p-6 rounded-xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-slate-400">
                        Klik <strong>Simpan Hasil &amp; Buat QR Unduhan</strong> untuk membuat satu QR unduh langsung. Salinan foto tetap dicadangkan ke Google Drive.
                    </div>

                    <div id="qrPanelResult" class="hidden space-y-4">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                            <div class="text-xs font-bold text-emerald-700">QR Unduh Langsung</div>
                            <div id="qrDirectBox" class="bg-white p-2.5 rounded-lg inline-block border border-slate-200"></div>
                            <div id="qrDirectUrl" class="text-[11px] text-slate-600 break-all"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" id="btnFinishPhotoSession" class="rounded-xl bg-[#071f57] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-950">
                                Selesai
                            </button>
                            <button type="button" id="btnRetakePhotos" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                Ulang foto
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Modal Preview Foto Penuh (Saat Diklik) --}}
    <div id="photoLightboxModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4">
        <div class="bg-white rounded-2xl max-w-3xl w-full overflow-hidden border border-slate-200 shadow-2xl">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <span id="lightboxPhotoTitle" class="text-sm font-bold text-slate-900 truncate">Preview Foto</span>
                    <button type="button" id="btnReplaceFromLightbox"
                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">
                        Ulangi Foto Slot Ini
                    </button>
                </div>
                <button type="button" onclick="closePhotoLightbox()" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-900 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4 bg-slate-900 flex items-center justify-center max-h-[78vh] overflow-auto">
                <img id="lightboxPhotoImg" src="" alt="Preview Penuh" class="max-h-[72vh] max-w-full rounded-lg object-contain">
            </div>
        </div>
    </div>

    {{-- Footer --}}
    @include('landingpage.partials.footer')

    <script>
        const ORIGIN_BASE = window.location.origin;
        const API_BASE = `${ORIGIN_BASE}/api`;
        const STORAGE_BASE = `${ORIGIN_BASE}/storage`;
        const INLINE_BOOTSTRAP = @json($bootstrapData ?? null);
        const BOOTH_CACHE_KEY = 'pnb_booth_bootstrap_v1';
        const BOOTH_CACHE_TTL_MS = 300000;
        const BOOTH_FRESH_MS = 15000;

        const LAYOUT_OPTIONS = [
            { key: 'single', label: 'Single', slots: 1, cols: 1, rows: 1, desc: '1 foto penuh dengan bingkai utama' },
            { key: 'strip_2', label: 'Strip 2', slots: 2, cols: 1, rows: 2, desc: '2 foto tersusun vertikal' },
            { key: 'strip_3', label: 'Strip 3', slots: 3, cols: 1, rows: 3, desc: '3 foto strip klasik photobooth' },
            { key: 'grid_2x2', label: 'Grid 4 (2x2)', slots: 4, cols: 2, rows: 2, desc: '4 foto susunan grid 2x2' },
            { key: 'grid_3x2', label: 'Grid 6 (2x3)', slots: 6, cols: 2, rows: 3, desc: '6 foto susunan grid 2x3' },
            { key: 'grid_4x2', label: 'Grid 8 (2x4)', slots: 8, cols: 2, rows: 4, desc: '8 foto susunan grid 2x4' },
        ];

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
            'bg-gradient-to-b from-[#071f57] via-blue-700 to-amber-400 text-white',
            'bg-gradient-to-b from-[#071f57] to-emerald-600 text-white',
            'bg-gradient-to-b from-[#071f57] to-amber-400 text-white',
            'bg-gradient-to-b from-slate-900 to-blue-800 text-white',
            'bg-emerald-600 text-white',
        ];

        let categoriesList = [];
        let framesList = [];
        let backgroundsList = [{ id: null, name: 'Nonaktif / Asli', badge: 'Raw', isRaw: true }];

        let selectedLayout = LAYOUT_OPTIONS[2]; // strip_3
        let selectedCategory = 'SEMUA';
        let selectedBackgroundCategory = 'SEMUA';
        let selectedFrame = null;
        let selectedBgId = null;
        let uploadedGalleryBgFile = null;
        let galleryBgPreviewUrl = null;
        let countdownSeconds = 3;
        let targetUploadSlotIndex = 0;
        let isRetakingSingleSlot = false;
        let lightboxSlotIndex = null;
        let lightboxUrl = null;

        let rawCapturedBlobs = [];
        let segmentedTransparentBlobs = [];
        let workingPhotoBlobs = [];
        let activePhotoToken = null;
        let webcamStream = null;

        function unwrapList(json) {
            if (Array.isArray(json)) return json;
            if (Array.isArray(json?.data)) return json.data;
            return [];
        }

        function resolveAssetUrl(item, preferThumb = false) {
            if (!item) return null;
            const raw = preferThumb
                ? (item.thumb_url || item.image_url || item.url || item.storage_path || item.image_path || item.image || null)
                : (item.image_url || item.url || item.storage_path || item.image_path || item.image || null);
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

        const preloadedAssetUrls = new Set();
        function preloadFullAsset(item) {
            const url = resolveAssetUrl(item, false);
            if (!url || preloadedAssetUrls.has(url)) return;
            preloadedAssetUrls.add(url);
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.src = url;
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

        function normalizeLayoutKey(rawLayout) {
            const val = String(rawLayout || '').trim().toLowerCase();
            if (val === '1' || val === 'single') return 'single';
            if (val === '2' || val === 'strip_2' || val === 'strip2' || val === 'duo') return 'strip_2';
            if (val === '3' || val === 'strip_3' || val === 'strip3') return 'strip_3';
            if (val === '4' || val === 'strip_4' || val === 'strip4' || val === 'grid_2x2') return 'grid_2x2';
            if (val === '6' || val === 'strip_6' || val === 'strip6' || val === 'grid_3x2' || val === 'grid_3x3') return 'grid_3x2';
            if (val === '8' || val === 'strip_8' || val === 'strip8' || val === 'grid_4x2' || val === 'grid_4x4') return 'grid_4x2';
            return val;
        }

        function getFramesForActiveLayout() {
            const targetKey = normalizeLayoutKey(selectedLayout?.key);
            return framesList.filter((f) => normalizeLayoutKey(f.layout) === targetKey);
        }

        function getActiveSlotCount() {
            return selectedLayout?.slots || 3;
        }

        function countFilledSlots() {
            const total = getActiveSlotCount();
            let filled = 0;
            for (let i = 0; i < total; i++) {
                if (rawCapturedBlobs[i]) filled++;
            }
            return filled;
        }

        function allSlotsCompleted() {
            const total = getActiveSlotCount();
            return total > 0 && countFilledSlots() >= total;
        }

        function getFirstEmptySlotIndex() {
            const total = getActiveSlotCount();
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

        async function checkAiConnectionStatus() {
            const box = document.getElementById('networkStatusBanner');
            if (!navigator.onLine) {
                box.textContent = 'Koneksi jaringan terputus. Periksa jaringan; proses AI dapat dicoba kembali setelah koneksi pulih.';
                box.className = 'p-3 rounded-xl border text-sm bg-rose-50 text-rose-700 border-rose-200';
                document.getElementById('networkStatusSection').classList.toggle('hidden', document.getElementById('boothStepper').classList.contains('hidden'));
                return false;
            }

            const controller = new AbortController();
            const timer = setTimeout(() => controller.abort(), 5000);
            try {
                const response = await apiFetch(`${API_BASE}/health/ai`, { signal: controller.signal });
                if (!response.ok) throw new Error('Layanan AI tidak tersedia');

                box.textContent = 'Koneksi jaringan dan layanan AI tersedia.';
                box.className = 'p-3 rounded-xl border text-sm bg-emerald-50 text-emerald-800 border-emerald-200';
                document.getElementById('networkStatusSection').classList.add('hidden');
                return true;
            } catch (_) {
                box.textContent = 'Layanan AI belum dapat dijangkau. Periksa koneksi atau server AI; aplikasi akan memeriksa ulang otomatis.';
                box.className = 'p-3 rounded-xl border text-sm bg-amber-50 text-amber-800 border-amber-200';
                document.getElementById('networkStatusSection').classList.toggle('hidden', document.getElementById('boothStepper').classList.contains('hidden'));
                return false;
            } finally {
                clearTimeout(timer);
            }
        }

        window.addEventListener('online', checkAiConnectionStatus);
        window.addEventListener('offline', checkAiConnectionStatus);
        checkAiConnectionStatus();
        setInterval(checkAiConnectionStatus, 30000);

        function syncAiPanelVisibility() {
            const completed = allSlotsCompleted();
            document.getElementById('aiFeaturesLockedNotice').classList.toggle('hidden', completed);
            document.getElementById('aiFeaturesUnlockedBox').classList.toggle('hidden', !completed);
            document.getElementById('btnGoToStep4').disabled = !completed;
            document.getElementById('btnGoToStep5').disabled = !completed;
        }

        function openPhotoLightbox(blob, slotIndex) {
            if (!blob) return;
            closePhotoLightbox();
            lightboxSlotIndex = slotIndex;
            lightboxUrl = URL.createObjectURL(blob);

            document.getElementById('lightboxPhotoImg').src = lightboxUrl;
            document.getElementById('lightboxPhotoTitle').textContent = `Preview Foto — Slot ${slotIndex + 1}`;

            const modal = document.getElementById('photoLightboxModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closePhotoLightbox() {
            const modal = document.getElementById('photoLightboxModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.getElementById('lightboxPhotoImg').src = '';
            if (lightboxUrl) {
                URL.revokeObjectURL(lightboxUrl);
                lightboxUrl = null;
            }
            lightboxSlotIndex = null;
        }

        document.getElementById('btnReplaceFromLightbox').addEventListener('click', () => {
            if (lightboxSlotIndex === null) return;
            const slotIndex = lightboxSlotIndex;
            closePhotoLightbox();
            retakePhotoSlot(slotIndex);
        });

        document.getElementById('photoLightboxModal').addEventListener('click', (e) => {
            if (e.target.id === 'photoLightboxModal') {
                closePhotoLightbox();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closePhotoLightbox();
            }
        });

        function renderLayoutPreviewMini(opt) {
            const count = opt.slots || 1;
            const cols = opt.cols || 1;

            if (count === 1) {
                return `<div class="w-14 h-20 rounded-md bg-slate-200 border border-slate-300 flex items-center justify-center text-xs font-bold text-slate-600">1</div>`;
            }
            if (cols === 1) {
                return `<div class="w-12 h-24 flex flex-col gap-1">
                    ${Array.from({ length: count }, () => `<div class="flex-1 rounded bg-slate-200 border border-slate-300"></div>`).join('')}
                </div>`;
            }
            const gridColsClass = cols === 2 ? 'grid-cols-2 w-16' : cols === 3 ? 'grid-cols-3 w-24' : 'grid-cols-4 w-28';
            return `<div class="${gridColsClass} h-20 grid gap-1">
                ${Array.from({ length: count }, () => `<div class="rounded bg-slate-200 border border-slate-300"></div>`).join('')}
            </div>`;
        }

        function renderLayoutCards() {
            const container = document.getElementById('layoutCardsGrid');
            container.innerHTML = '';

            LAYOUT_OPTIONS.forEach((opt) => {
                const isSelected = selectedLayout?.key === opt.key;
                const card = document.createElement('button');
                card.type = 'button';
                card.onclick = () => selectLayout(opt.key);
                card.className = `text-left rounded-2xl p-4 bg-white transition border-2 flex flex-col justify-between gap-4 cursor-pointer ${
                    isSelected ? 'border-[#071f57] ring-2 ring-[#071f57]/15' : 'border-slate-200 hover:border-slate-300'
                }`;

                card.innerHTML = `
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase bg-[#071f57] text-white">${opt.slots} Foto</span>
                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold ${
                                isSelected ? 'bg-[#071f57] text-white' : 'border border-slate-300 text-transparent'
                            }">&#10003;</span>
                        </div>
                        <div class="h-28 rounded-xl bg-slate-50 border border-slate-200/80 p-2.5 flex items-center justify-center">
                            ${renderLayoutPreviewMini(opt)}
                        </div>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900">${opt.label}</div>
                        <div class="text-xs text-slate-500 mt-0.5">${opt.desc}</div>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        function resetSessionPhotos() {
            rawCapturedBlobs = [];
            segmentedTransparentBlobs = [];
            workingPhotoBlobs = [];
            activePhotoToken = null;
            document.getElementById('aiStatusBanner').classList.add('hidden');
            renderSlots();
            renderStep4PreviewList();
            syncAiPanelVisibility();
        }

        function syncSelectedFrameToLayout() {
            const layoutFrames = getFramesForActiveLayout();
            if (!layoutFrames.length) {
                selectedFrame = null;
                document.getElementById('selectedFrameLabel').textContent = 'Tidak ada frame untuk layout ini';
                return;
            }

            const stillValid = selectedFrame && layoutFrames.some(
                (f) => String(getFrameId(f)) === String(getFrameId(selectedFrame))
            );

            if (!stillValid) {
                selectedFrame = layoutFrames[0];
            }

            document.getElementById('selectedFrameLabel').textContent =
                selectedFrame.name || `Frame #${getFrameId(selectedFrame)}`;
        }

        function selectLayout(layoutKey) {
            const found = LAYOUT_OPTIONS.find((l) => l.key === layoutKey) || LAYOUT_OPTIONS[2];
            selectedLayout = found;

            document.getElementById('selectedLayoutTitle').textContent = found.label;
            document.getElementById('selectedLayoutDesc').textContent = found.desc;
            document.getElementById('selectedLayoutSlotsBadge').textContent = `${found.slots}x`;
            document.getElementById('frameLayoutFilterInfo').textContent = `Menampilkan frame untuk layout ${found.label}`;

            syncSelectedFrameToLayout();
            resetSessionPhotos();
            renderLayoutCards();
            renderFrames();
        }

        function goToPhotoPageFromLayout() {
            if (!selectedLayout) {
                selectLayout('strip_3');
            }
            showStep(3);
        }

        async function showStep(step) {
            if (step === 4 && !allSlotsCompleted()) {
                alert('Selesaikan seluruh slot foto terlebih dahulu sebelum memilih frame dan background.');
                return;
            }
            if (step === 5 && !allSlotsCompleted()) {
                alert('Selesaikan seluruh slot foto terlebih dahulu sebelum melihat hasil akhir.');
                return;
            }

            document.getElementById('boothStepper').classList.toggle('hidden', step === 1);
            document.getElementById('main-navbar').classList.toggle('hidden', step !== 1);
            const aiConnectionIsAvailable = document.getElementById('networkStatusBanner').classList.contains('bg-emerald-50');
            document.getElementById('networkStatusSection').classList.toggle('hidden', step === 1 || aiConnectionIsAvailable);

            [1, 2, 3, 4, 5].forEach((n) => {
                document.getElementById(`step${n}Section`).classList.toggle('hidden', step !== n);

                const badge = document.getElementById(`stepBadge${n}`);
                const circle = badge.querySelector('span:first-child');
                if (n === step) {
                    badge.className = 'flex items-center gap-1 font-bold text-[#071f57] cursor-pointer shrink-0';
                    circle.className = 'w-5 h-5 rounded-full bg-[#071f57] text-white flex items-center justify-center text-[10px]';
                } else {
                    badge.className = 'flex items-center gap-1 font-medium text-slate-400 cursor-pointer shrink-0';
                    circle.className = 'w-5 h-5 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[10px]';
                }
            });

            if (step === 3) {
                initWebcam();
                renderSlots();
            } else {
                stopWebcam();
            }

            if (step === 4) {
                syncSelectedFrameToLayout();
                renderStep4PreviewList();
                renderFrames();
                renderVirtualBg();
                preloadFullAsset(selectedFrame);
            }

            if (step === 5) {
                // Jika user upload background galeri atau memilih background studio tetapi belum klik AI, otomatis terapkan dulu
                const hasCustomBackground = Boolean(uploadedGalleryBgFile) || (selectedBgId !== null && selectedBgId !== undefined);
                if (hasCustomBackground && segmentedTransparentBlobs.length !== rawCapturedBlobs.length) {
                    await applyAiBackgroundToAllPhotos({ silentSuccess: true });
                }
                await drawFinalCanvas();
            }
        }

        function renderCategoryTabs() {
            const tabs = document.getElementById('frameCategoryTabs');
            tabs.innerHTML = '';
            const frameCategories = categoriesList.filter((category) => String(category.type || '').toLowerCase() === 'frame');

            if (selectedCategory !== 'SEMUA' && !frameCategories.some((category) => String(getCategoryId(category)) === selectedCategory)) {
                selectedCategory = 'SEMUA';
            }

            const allBtn = document.createElement('button');
            allBtn.type = 'button';
            allBtn.dataset.cat = 'SEMUA';
            allBtn.textContent = 'SEMUA';
            allBtn.className = selectedCategory === 'SEMUA'
                ? 'cat-btn px-2.5 py-1 rounded-md text-[11px] font-bold bg-[#071f57] text-white cursor-pointer'
                : 'cat-btn px-2.5 py-1 rounded-md text-[11px] font-bold bg-slate-200 text-slate-700 hover:bg-slate-300 cursor-pointer';
            allBtn.addEventListener('click', () => {
                selectedCategory = 'SEMUA';
                renderCategoryTabs();
                renderFrames();
            });
            tabs.appendChild(allBtn);

            frameCategories.forEach((cat) => {
                const cid = String(getCategoryId(cat));
                const cname = String(cat.name ?? cat.category_name ?? `KATEGORI ${cid}`).toUpperCase();
                const active = selectedCategory === cid;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.dataset.cat = cid;
                btn.textContent = cname;
                btn.className = active
                    ? 'cat-btn px-2.5 py-1 rounded-md text-[11px] font-bold bg-[#071f57] text-white cursor-pointer'
                    : 'cat-btn px-2.5 py-1 rounded-md text-[11px] font-bold bg-slate-200 text-slate-700 hover:bg-slate-300 cursor-pointer';
                btn.addEventListener('click', () => {
                    selectedCategory = cid;
                    renderCategoryTabs();
                    renderFrames();
                });
                tabs.appendChild(btn);
            });
        }

        function renderBackgroundCategoryTabs() {
            const tabs = document.getElementById('backgroundCategoryTabs');
            const backgroundCategories = categoriesList.filter((category) => String(category.type || '').toLowerCase() === 'background');
            tabs.innerHTML = '';

            if (selectedBackgroundCategory !== 'SEMUA' && !backgroundCategories.some((category) => String(getCategoryId(category)) === selectedBackgroundCategory)) {
                selectedBackgroundCategory = 'SEMUA';
            }

            const allButton = document.createElement('button');
            allButton.type = 'button';
            allButton.textContent = 'SEMUA';
            allButton.className = selectedBackgroundCategory === 'SEMUA'
                ? 'px-2.5 py-1 rounded-md text-[11px] font-bold bg-[#071f57] text-white cursor-pointer'
                : 'px-2.5 py-1 rounded-md text-[11px] font-bold bg-slate-200 text-slate-700 hover:bg-slate-300 cursor-pointer';
            allButton.addEventListener('click', () => {
                selectedBackgroundCategory = 'SEMUA';
                renderBackgroundCategoryTabs();
                renderVirtualBg();
            });
            tabs.appendChild(allButton);

            backgroundCategories.forEach((category) => {
                const categoryId = String(getCategoryId(category));
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = String(category.name ?? `KATEGORI ${categoryId}`).toUpperCase();
                button.className = selectedBackgroundCategory === categoryId
                    ? 'px-2.5 py-1 rounded-md text-[11px] font-bold bg-[#071f57] text-white cursor-pointer'
                    : 'px-2.5 py-1 rounded-md text-[11px] font-bold bg-slate-200 text-slate-700 hover:bg-slate-300 cursor-pointer';
                button.addEventListener('click', () => {
                    selectedBackgroundCategory = categoryId;
                    renderBackgroundCategoryTabs();
                    renderVirtualBg();
                });
                tabs.appendChild(button);
            });
        }

        function renderFrames() {
            const grid = document.getElementById('framesGrid');
            const layoutMatched = getFramesForActiveLayout();
            const filtered = selectedCategory === 'SEMUA'
                ? layoutMatched
                : layoutMatched.filter((f) => String(f.id_categories ?? f.category_id ?? '') === selectedCategory);

            if (!filtered.length) {
                grid.innerHTML = `<div class="text-xs text-slate-400 col-span-full py-6 text-center bg-slate-50 rounded-xl border border-slate-200">Belum ada frame untuk layout ${selectedLayout?.label || ''}.</div>`;
                return;
            }

            grid.innerHTML = '';
            filtered.forEach((frame) => {
                const fid = getFrameId(frame);
                const isSelected = selectedFrame && String(getFrameId(selectedFrame)) === String(fid);
                const imgUrl = resolveAssetUrl(frame, true);

                const card = document.createElement('button');
                card.type = 'button';
                card.onclick = () => selectFrame(fid);
                card.className = `text-left rounded-xl p-2 bg-white transition border-2 flex flex-col justify-between gap-1.5 cursor-pointer ${
                    isSelected ? 'border-[#071f57] ring-2 ring-[#071f57]/15' : 'border-slate-200 hover:border-slate-300'
                }`;

                card.innerHTML = `
                    <div class="h-20 rounded-lg bg-slate-100 flex items-center justify-center overflow-hidden">
                        ${imgUrl
                            ? `<img src="${imgUrl}" alt="${frame.name || 'Frame'}" loading="lazy" decoding="async" class="w-full h-full object-contain">`
                            : `<span class="text-[10px] font-semibold text-slate-500">${frame.name || `Frame #${fid}`}</span>`
                        }
                    </div>
                    <div class="font-bold text-[11px] text-slate-900 truncate">${frame.name || `Frame #${fid}`}</div>
                `;
                grid.appendChild(card);
            });
        }

        function selectFrame(id) {
            const layoutMatched = getFramesForActiveLayout();
            const found = layoutMatched.find((f) => String(getFrameId(f)) === String(id));
            if (!found) return;
            selectedFrame = found;
            preloadFullAsset(found);
            document.getElementById('selectedFrameLabel').textContent = found.name || `Frame #${getFrameId(found)}`;
            renderFrames();
        }

        async function recomposeExistingSegmentedPhotos() {
            if (segmentedTransparentBlobs.length !== rawCapturedBlobs.length) return;
            const recomposed = [];
            for (let i = 0; i < segmentedTransparentBlobs.length; i++) {
                const comp = await compositeSegmentedWithBackground(segmentedTransparentBlobs[i]);
                recomposed.push(comp || segmentedTransparentBlobs[i]);
            }
            workingPhotoBlobs = recomposed;
            renderSlots();
        }

        function renderVirtualBg() {
            const container = document.getElementById('virtualBgGrid');
            container.innerHTML = '';
            const visibleBackgrounds = backgroundsList.filter((background) => (
                background.isRaw
                || selectedBackgroundCategory === 'SEMUA'
                || String(background.id_categories ?? background.category_id ?? '') === selectedBackgroundCategory
            ));

            visibleBackgrounds.forEach((bg, idx) => {
                const bid = getBackgroundId(bg);
                const active = !uploadedGalleryBgFile && selectedBgId === bid;
                const imgUrl = resolveAssetUrl(bg, true);
                const swatch = bg.isRaw
                    ? 'bg-slate-100 text-slate-600'
                    : BG_SWATCHES[idx % BG_SWATCHES.length];

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.onclick = async () => {
                    uploadedGalleryBgFile = null;
                    document.getElementById('galleryBgFileInput').value = '';
                    document.getElementById('btnClearGalleryBg').classList.add('hidden');
                    document.getElementById('selectedGalleryBgName').textContent = 'Belum ada file galeri dipilih';
                    clearGalleryBgPreview();
                    selectedBgId = bid;
                    preloadFullAsset(bg);
                    renderVirtualBg();

                    if (bid === null) {
                        workingPhotoBlobs = [...rawCapturedBlobs];
                        renderSlots();
                    } else if (segmentedTransparentBlobs.length === rawCapturedBlobs.length) {
                        await recomposeExistingSegmentedPhotos();
                    }
                };
                btn.className = `rounded-xl p-1.5 border text-center transition cursor-pointer ${
                    active ? 'border-amber-500 ring-2 ring-amber-400/40 bg-amber-50/40' : 'border-slate-200 bg-white hover:border-slate-300'
                }`;
                btn.innerHTML = `
                    <div class="h-12 rounded-lg ${swatch} flex items-center justify-center text-[10px] font-bold relative overflow-hidden">
                        ${imgUrl ? `<img src="${imgUrl}" alt="${bg.name || 'BG'}" loading="lazy" decoding="async" class="w-full h-full object-cover">` : `<span>${bg.badge || (bg.name || 'BG').slice(0, 8)}</span>`}
                        ${active ? '<span class="absolute top-1 right-1 w-4 h-4 rounded-full bg-amber-400 text-slate-950 text-[10px] flex items-center justify-center">&#10003;</span>' : ''}
                    </div>
                    <div class="text-[11px] font-semibold text-slate-700 mt-1 truncate">${bg.name || `BG #${bid}`}</div>
                `;
                container.appendChild(btn);
            });
        }

        function showGalleryBgPreview(file) {
            clearGalleryBgPreview();
            galleryBgPreviewUrl = URL.createObjectURL(file);
            document.getElementById('galleryBgPreviewImage').src = galleryBgPreviewUrl;
            document.getElementById('galleryBgPreview').classList.remove('hidden');
        }

        function clearGalleryBgPreview() {
            if (galleryBgPreviewUrl) {
                URL.revokeObjectURL(galleryBgPreviewUrl);
                galleryBgPreviewUrl = null;
            }

            document.getElementById('galleryBgPreviewImage').removeAttribute('src');
            document.getElementById('galleryBgPreview').classList.add('hidden');
        }

        function getActiveDisplayBlobs() {
            const total = getActiveSlotCount();
            return workingPhotoBlobs.length === total ? workingPhotoBlobs : rawCapturedBlobs;
        }

        function renderSlots() {
            const container = document.getElementById('photoSlotsContainer');
            const total = getActiveSlotCount();
            const displayBlobs = getActiveDisplayBlobs();

            container.innerHTML = '';

            for (let i = 0; i < total; i++) {
                const blob = displayBlobs[i];
                const wrapper = document.createElement('div');
                wrapper.className = 'group relative aspect-[4/3] rounded-xl bg-slate-50 border border-slate-200 overflow-hidden flex flex-col items-center justify-center';

                if (blob) {
                    const url = URL.createObjectURL(blob);
                    wrapper.innerHTML = `
                        <button type="button" data-full class="w-full h-full block cursor-pointer" title="Klik untuk melihat ukuran penuh">
                            <img src="${url}" alt="Preview Foto ${i + 1}" class="w-full h-full object-cover">
                        </button>
                        <span class="pointer-events-none absolute top-1.5 left-1.5 px-2 py-0.5 rounded bg-slate-900/80 text-white text-[10px] font-bold">Foto ${i + 1}</span>
                        <button type="button" data-replace class="absolute bottom-1.5 right-1.5 px-2 py-0.5 rounded bg-white/95 hover:bg-white text-slate-800 border border-slate-200 text-[10px] font-bold cursor-pointer">
                            Ulangi
                        </button>
                    `;
                    wrapper.querySelector('[data-full]').addEventListener('click', () => {
                        openPhotoLightbox(blob, i);
                    });
                    wrapper.querySelector('[data-replace]').addEventListener('click', (e) => {
                        e.stopPropagation();
                        retakePhotoSlot(i);
                    });
                } else {
                    const emptyBtn = document.createElement('button');
                    emptyBtn.type = 'button';
                    emptyBtn.className = 'w-full h-full flex flex-col items-center justify-center hover:bg-blue-50/60 transition cursor-pointer';
                    emptyBtn.innerHTML = `<span class="text-base font-extrabold text-slate-600">${i + 1}</span><span class="text-[10px] font-semibold text-slate-400">SLOT ${i + 1}</span>`;
                    emptyBtn.addEventListener('click', () => {
                        targetUploadSlotIndex = i;
                        document.getElementById('singleSlotFileInput').click();
                    });
                    wrapper.appendChild(emptyBtn);
                }

                container.appendChild(wrapper);
            }

            const filled = countFilledSlots();
            document.getElementById('slotCounterText').textContent = `${filled}/${total} Terisi`;
            renderStep4PreviewList();
            syncAiPanelVisibility();
        }

        async function retakePhotoSlot(slotIndex) {
            if (isRetakingSingleSlot) return;

            const video = document.getElementById('webcamVideo');
            if (!webcamStream || video.classList.contains('hidden')) {
                targetUploadSlotIndex = slotIndex;
                document.getElementById('singleSlotFileInput').click();
                return;
            }

            isRetakingSingleSlot = true;
            const statusText = document.getElementById('cameraStatusText');
            const startCaptureButton = document.getElementById('btnStartAutoCapture');
            startCaptureButton.disabled = true;

            try {
                statusText.textContent = `Menyiapkan ulang foto ${slotIndex + 1}...`;
                await runCountdown(countdownSeconds);

                const snapCanvas = document.createElement('canvas');
                snapCanvas.width = video.videoWidth || 1280;
                snapCanvas.height = video.videoHeight || 720;
                snapCanvas.getContext('2d').drawImage(video, 0, 0, snapCanvas.width, snapCanvas.height);

                const rawBlob = await new Promise((resolve) => snapCanvas.toBlob(resolve, 'image/jpeg', 0.92));
                if (!rawBlob) {
                    throw new Error('Foto ulang gagal diambil. Coba lagi.');
                }

                rawCapturedBlobs[slotIndex] = rawBlob;
                segmentedTransparentBlobs = [];
                workingPhotoBlobs = [];
                activePhotoToken = null;
                renderSlots();
                statusText.textContent = allSlotsCompleted()
                    ? 'Semua foto selesai — lanjut ke pilih Frame & Background'
                    : `Foto ${slotIndex + 1} berhasil diulang (${countFilledSlots()}/${getActiveSlotCount()} terisi)`;
            } catch (error) {
                statusText.textContent = error.message || 'Foto ulang gagal diambil.';
                alert(statusText.textContent);
            } finally {
                isRetakingSingleSlot = false;
                startCaptureButton.disabled = false;
            }
        }

        function renderStep4PreviewList() {
            const container = document.getElementById('step4PhotoPreviewList');
            if (!container) return;
            const total = getActiveSlotCount();
            const displayBlobs = getActiveDisplayBlobs();

            container.innerHTML = '';
            for (let i = 0; i < total; i++) {
                const blob = displayBlobs[i];
                const box = document.createElement('div');
                box.className = 'relative aspect-[4/3] rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center';

                if (blob) {
                    const url = URL.createObjectURL(blob);
                    box.innerHTML = `
                        <button type="button" class="w-full h-full block cursor-pointer" title="Klik untuk melihat ukuran penuh">
                            <img src="${url}" alt="Foto ${i + 1}" class="w-full h-full object-cover">
                        </button>
                        <span class="pointer-events-none absolute top-1.5 left-1.5 px-2 py-0.5 rounded bg-slate-900/80 text-white text-[10px] font-bold">Foto ${i + 1}</span>
                    `;
                    box.querySelector('button').addEventListener('click', () => openPhotoLightbox(blob, i));
                } else {
                    box.innerHTML = `<span class="text-xs text-slate-400">Kosong</span>`;
                }
                container.appendChild(box);
            }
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
            } catch (_) {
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

        /**
         * Deteksi otomatis kotak lubang transparan (alpha < 30) di dalam PNG frame
         * sehingga ukuran & posisi foto selalu pas dengan lubang bingkai.
         */
        function detectFrameSlotsAccurate(frameImg, expectedCount) {
            const origW = frameImg.naturalWidth || 600;
            const origH = frameImg.naturalHeight || 1200;
            const count = Math.max(1, expectedCount || 3);

            try {
                const maxScan = 360;
                const scale = Math.min(1, maxScan / Math.max(origW, origH));
                const sw = Math.max(20, Math.round(origW * scale));
                const sh = Math.max(20, Math.round(origH * scale));

                const scanCanvas = document.createElement('canvas');
                scanCanvas.width = sw;
                scanCanvas.height = sh;
                const sctx = scanCanvas.getContext('2d', { willReadFrequently: true });
                sctx.drawImage(frameImg, 0, 0, sw, sh);

                const data = sctx.getImageData(0, 0, sw, sh).data;
                const totalPx = sw * sh;
                const isTransparent = new Uint8Array(totalPx);
                for (let i = 0; i < totalPx; i++) {
                    if (data[i * 4 + 3] < 35) {
                        isTransparent[i] = 1;
                    }
                }

                // Tandai area transparan yang menyentuh pinggir luar kanvas (bukan lubang foto di dalam frame)
                const outside = new Uint8Array(totalPx);
                const queue = new Int32Array(totalPx);
                let qHead = 0;
                let qTail = 0;

                const pushOutside = (idx) => {
                    if (isTransparent[idx] && !outside[idx]) {
                        outside[idx] = 1;
                        queue[qTail++] = idx;
                    }
                };

                for (let x = 0; x < sw; x++) {
                    pushOutside(x);
                    pushOutside((sh - 1) * sw + x);
                }
                for (let y = 0; y < sh; y++) {
                    pushOutside(y * sw);
                    pushOutside(y * sw + (sw - 1));
                }

                while (qHead < qTail) {
                    const idx = queue[qHead++];
                    const x = idx % sw;
                    const y = (idx - x) / sw;
                    if (x > 0) pushOutside(idx - 1);
                    if (x + 1 < sw) pushOutside(idx + 1);
                    if (y > 0) pushOutside(idx - sw);
                    if (y + 1 < sh) pushOutside(idx + sw);
                }

                // Cari komponen lubang transparan di bagian dalam bingkai
                const visited = new Uint8Array(totalPx);
                const holes = [];

                for (let i = 0; i < totalPx; i++) {
                    if (!isTransparent[i] || outside[i] || visited[i]) continue;

                    qHead = 0;
                    qTail = 0;
                    visited[i] = 1;
                    queue[qTail++] = i;

                    let minX = sw, maxX = 0, minY = sh, maxY = 0;
                    let area = 0;

                    while (qHead < qTail) {
                        const idx = queue[qHead++];
                        const x = idx % sw;
                        const y = (idx - x) / sw;
                        area++;

                        if (x < minX) minX = x;
                        if (x > maxX) maxX = x;
                        if (y < minY) minY = y;
                        if (y > maxY) maxY = y;

                        const neighbors = [
                            x > 0 ? idx - 1 : -1,
                            x + 1 < sw ? idx + 1 : -1,
                            y > 0 ? idx - sw : -1,
                            y + 1 < sh ? idx + sw : -1,
                        ];
                        for (const n of neighbors) {
                            if (n >= 0 && isTransparent[n] && !outside[n] && !visited[n]) {
                                visited[n] = 1;
                                queue[qTail++] = n;
                            }
                        }
                    }

                    const bw = maxX - minX + 1;
                    const bh = maxY - minY + 1;
                    // Abaikan lubang kecil dekorasi (< 1.2% luas frame)
                    if (area >= totalPx * 0.012 && bw >= sw * 0.12 && bh >= sh * 0.06) {
                        const pad = 2 / scale; // sedikit overlap 2px agar tidak ada celah putih tipis
                        holes.push({
                            x: Math.max(0, minX / scale - pad),
                            y: Math.max(0, minY / scale - pad),
                            w: Math.min(origW, bw / scale + pad * 2),
                            h: Math.min(origH, bh / scale + pad * 2),
                            area,
                        });
                    }
                }

                if (holes.length >= count) {
                    // Ambil kandidat lubang terbesar sejumlah slot, lalu urutkan baris (atas->bawah) & kolom (kiri->kanan)
                    const topHoles = holes
                        .sort((a, b) => b.area - a.area)
                        .slice(0, count);

                    const rowTolerance = origH * 0.06;
                    topHoles.sort((a, b) => {
                        if (Math.abs(a.y - b.y) > rowTolerance) {
                            return a.y - b.y;
                        }
                        return a.x - b.x;
                    });

                    return topHoles;
                }
            } catch (_) {
                // Jika gambar terkena CORS tainting, lanjutkan ke fallback grid proporsional
            }

            // Fallback proporsional jika PNG tidak memiliki lubang alpha
            const cols = selectedLayout?.cols || 1;
            const rows = selectedLayout?.rows || count;
            const marginX = origW * 0.12;
            const topStart = origH * 0.14;
            const bottomEnd = origH * 0.85;
            const areaW = Math.max(80, origW - marginX * 2);
            const areaH = Math.max(80, bottomEnd - topStart);

            const gapX = cols > 1 ? Math.min(18, areaW * 0.03) : 0;
            const gapY = rows > 1 ? Math.min(18, areaH * 0.03) : 0;

            const cellW = (areaW - gapX * (cols - 1)) / cols;
            const cellH = (areaH - gapY * (rows - 1)) / rows;

            const rects = [];
            for (let r = 0; r < rows; r++) {
                for (let c = 0; c < cols; c++) {
                    if (rects.length >= count) break;
                    rects.push({
                        x: marginX + c * (cellW + gapX),
                        y: topStart + r * (cellH + gapY),
                        w: cellW,
                        h: cellH,
                    });
                }
            }
            return rects;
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

        function resolveSegmentedUrlFromJson(json) {
            if (!json || typeof json !== 'object') return null;
            const candidate =
                json.segmented_url ||
                json.segmented_image_url ||
                json.image_url ||
                json.url ||
                json.data?.segmented_url ||
                json.data?.segmented_image_url ||
                json.data?.image_url ||
                json.data?.url ||
                null;

            if (!candidate) return null;
            if (/^https?:\/\//i.test(candidate)) {
                try {
                    const parsed = new URL(candidate);
                    if (['127.0.0.1', 'localhost', '::1'].includes(parsed.hostname)) {
                        return `${ORIGIN_BASE}${parsed.pathname}${parsed.search}`;
                    }
                } catch (_) {}
                return candidate;
            }
            return `${STORAGE_BASE}/${String(candidate).replace(/^\/?(storage\/)?/, '')}`;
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

            // Jika server mengembalikan JSON berisi URL PNG transparan, ambil blob-nya
            if (!segBlob && segJson && !skipAi) {
                const segUrl = resolveSegmentedUrlFromJson(segJson);
                if (segUrl) {
                    const imgRes = await apiFetch(segUrl).catch(() => null);
                    if (imgRes && imgRes.ok) {
                        segBlob = await imgRes.blob().catch(() => null);
                    }
                }
            }

            return { token, blob: segBlob, json: segJson };
        }

        async function applyAiBackgroundToAllPhotos({ silentSuccess = false } = {}) {
            if (!allSlotsCompleted()) return;
            const btn = document.getElementById('btnProcessRemoveBg');
            const retryBtn = document.getElementById('btnRetryAiProcessing');
            retryBtn.classList.add('hidden');
            btn.disabled = true;
            btn.textContent = 'Memproses...';
            setAiBanner('Memisahkan subjek foto & menggabungkan dengan background pilihan...');

            try {
                const transparentList = [];
                const processed = [];

                for (let i = 0; i < rawCapturedBlobs.length; i++) {
                    const { blob, token } = await requestSegmentSession(rawCapturedBlobs[i], { skipAi: false });
                    if (token) activePhotoToken = token;

                    if (blob) {
                        transparentList.push(blob);
                        const composited = await compositeSegmentedWithBackground(blob);
                        processed.push(composited || blob);
                    } else {
                        transparentList.push(rawCapturedBlobs[i]);
                        processed.push(rawCapturedBlobs[i]);
                    }
                }

                segmentedTransparentBlobs = transparentList;
                workingPhotoBlobs = processed;
                renderSlots();

                if (!silentSuccess) {
                    setAiBanner('Hapus BG & background selesai diterapkan pada preview foto.');
                }
                retryBtn.classList.add('hidden');
            } catch (err) {
                setAiBanner(err.message, 'error');
                retryBtn.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Terapkan Hapus BG & Background';
            }
        }

        document.getElementById('btnStartAutoCapture').addEventListener('click', async () => {
            const video = document.getElementById('webcamVideo');
            const statusText = document.getElementById('cameraStatusText');
            const btn = document.getElementById('btnStartAutoCapture');
            const totalSlots = getActiveSlotCount();

            if (!webcamStream || video.classList.contains('hidden')) {
                alert('Kamera belum aktif. Silakan izinkan kamera atau klik "Pilih File Foto".');
                return;
            }

            btn.disabled = true;
            rawCapturedBlobs = [];
            segmentedTransparentBlobs = [];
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
                statusText.textContent = 'Semua foto selesai — lanjut ke pilih Frame & Background';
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
            const totalSlots = getActiveSlotCount();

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

            segmentedTransparentBlobs = [];
            workingPhotoBlobs = [];
            activePhotoToken = null;
            renderSlots();

            document.getElementById('cameraStatusText').textContent = allSlotsCompleted()
                ? 'Semua foto selesai — lanjut ke pilih Frame & Background'
                : `Terisi ${countFilledSlots()} dari ${totalSlots} slot`;
            e.target.value = '';
        });

        document.getElementById('singleSlotFileInput').addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const totalSlots = getActiveSlotCount();
            const idx = Math.min(Math.max(0, targetUploadSlotIndex), totalSlots - 1);

            rawCapturedBlobs[idx] = file;
            segmentedTransparentBlobs = [];
            workingPhotoBlobs = [];
            activePhotoToken = null;
            renderSlots();

            document.getElementById('cameraStatusText').textContent = allSlotsCompleted()
                ? 'Semua foto selesai — lanjut ke pilih Frame & Background'
                : `Slot ${idx + 1} diperbarui (${countFilledSlots()}/${totalSlots} terisi)`;
            e.target.value = '';
        });

        document.getElementById('btnResetSlots').addEventListener('click', () => {
            resetSessionPhotos();
            document.getElementById('cameraStatusText').textContent = 'Slot foto direset — silakan ambil foto ulang';
        });

        document.getElementById('galleryBgFileInput').addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file) return;
            uploadedGalleryBgFile = file;
            selectedBgId = null;
            document.getElementById('selectedGalleryBgName').textContent = `Galeri: ${file.name}`;
            document.getElementById('btnClearGalleryBg').classList.remove('hidden');
            showGalleryBgPreview(file);
            renderVirtualBg();

            if (allSlotsCompleted()) {
                if (segmentedTransparentBlobs.length === rawCapturedBlobs.length) {
                    await recomposeExistingSegmentedPhotos();
                    setAiBanner(`Background galeri "${file.name}" diterapkan.`);
                }
            }
        });

        document.getElementById('btnClearGalleryBg').addEventListener('click', () => {
            uploadedGalleryBgFile = null;
            document.getElementById('galleryBgFileInput').value = '';
            document.getElementById('selectedGalleryBgName').textContent = 'Belum ada file galeri dipilih';
            document.getElementById('btnClearGalleryBg').classList.add('hidden');
            clearGalleryBgPreview();
            renderVirtualBg();
        });

        document.getElementById('btnProcessRemoveBg').addEventListener('click', () => {
            applyAiBackgroundToAllPhotos({ silentSuccess: false });
        });

        document.getElementById('btnRetryAiProcessing').addEventListener('click', () => {
            applyAiBackgroundToAllPhotos({ silentSuccess: false });
        });

        document.getElementById('btnTriggerEnhance').addEventListener('click', async () => {
            if (!allSlotsCompleted()) return;
            const sourceList = workingPhotoBlobs.length === rawCapturedBlobs.length ? workingPhotoBlobs : rawCapturedBlobs;
            const btn = document.getElementById('btnTriggerEnhance');
            btn.disabled = true;
            btn.textContent = 'Memproses...';
            setAiBanner('Sedang meningkatkan resolusi & ketajaman foto...');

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

        const faceEnhanceStrength = document.getElementById('faceEnhanceStrength');
        faceEnhanceStrength.addEventListener('input', () => {
            document.getElementById('faceEnhanceStrengthValue').textContent = `${Math.round(Number(faceEnhanceStrength.value) * 100)}%`;
        });

        document.getElementById('btnEnhanceFace').addEventListener('click', async () => {
            if (!allSlotsCompleted()) return;
            const sourceList = workingPhotoBlobs.length === rawCapturedBlobs.length ? workingPhotoBlobs : rawCapturedBlobs;
            const btn = document.getElementById('btnEnhanceFace');
            btn.disabled = true;
            btn.textContent = 'Memperbaiki wajah...';
            setAiBanner('Menghaluskan wajah dengan GFPGAN...');

            try {
                const enhanced = [];
                for (const photo of sourceList) {
                    const form = new FormData();
                    form.append('photo', photo, 'photo.png');
                    form.append('strength', faceEnhanceStrength.value);

                    const response = await apiFetch(`${API_BASE}/photos/enhance-face`, {
                        method: 'POST',
                        body: form,
                    });
                    const contentType = response.headers.get('content-type') || '';
                    if (!response.ok) {
                        const error = contentType.includes('application/json')
                            ? await response.json().catch(() => null)
                            : null;
                        throw new Error(error?.message || `Perbaikan wajah gagal (HTTP ${response.status}).`);
                    }
                    enhanced.push(await response.blob());
                }

                workingPhotoBlobs = enhanced;
                renderSlots();
                setAiBanner(`Perbaikan wajah selesai dengan kekuatan ${Math.round(Number(faceEnhanceStrength.value) * 100)}%.`);
            } catch (err) {
                setAiBanner(err.message || 'Gagal memperbaiki wajah.', 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Perbaiki Wajah (GFPGAN)';
            }
        });

        async function drawFinalCanvas() {
            const canvas = document.getElementById('finalCanvas');
            const ctx = canvas.getContext('2d');

            const photosToDraw = getActiveDisplayBlobs();
            const totalSlots = getActiveSlotCount();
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
            canvas.height = totalSlots > 4 ? 1400 : 1200;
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

        function resetFinalResultPanel() {
            document.getElementById('qrPanelEmpty').classList.remove('hidden');
            document.getElementById('qrPanelResult').classList.add('hidden');
            document.getElementById('qrDirectBox').innerHTML = '';
            document.getElementById('qrDirectUrl').textContent = '';
            document.getElementById('shareToGalleryCheckbox').checked = false;
        }

        document.getElementById('btnFinishPhotoSession').addEventListener('click', () => {
            resetSessionPhotos();
            resetFinalResultPanel();
            showStep(1);
        });

        document.getElementById('btnRetakePhotos').addEventListener('click', () => {
            resetSessionPhotos();
            resetFinalResultPanel();
            document.getElementById('cameraStatusText').textContent = 'Silakan ambil foto ulang.';
            showStep(3);
        });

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

            } catch (err) {
                alert(err.message);
            } finally {
                btn.disabled = false;
                btn.textContent = 'Simpan Hasil & Buat QR Unduhan';
            }
        });

        document.querySelectorAll('.delay-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                countdownSeconds = Number(btn.dataset.delay);
                document.querySelectorAll('.delay-btn').forEach((b) => {
                    const active = Number(b.dataset.delay) === countdownSeconds;
                    b.className = active
                        ? 'delay-btn py-2 rounded-lg text-xs font-bold border border-[#071f57] bg-[#071f57] text-white cursor-pointer'
                        : 'delay-btn py-2 rounded-lg text-xs font-bold border border-slate-200 bg-slate-50 text-slate-700 cursor-pointer';
                });
            });
        });

        function readBoothCache() {
            try {
                const raw = localStorage.getItem(BOOTH_CACHE_KEY);
                if (!raw) return null;
                const parsed = JSON.parse(raw);
                if (!parsed || !parsed.data || (Date.now() - Number(parsed.savedAt || 0)) > BOOTH_CACHE_TTL_MS) {
                    localStorage.removeItem(BOOTH_CACHE_KEY);
                    return null;
                }
                return parsed;
            } catch (_) {
                return null;
            }
        }

        function writeBoothCache(payload) {
            try {
                localStorage.setItem(BOOTH_CACHE_KEY, JSON.stringify({
                    data: payload,
                    savedAt: Date.now(),
                    sig: JSON.stringify(payload),
                }));
            } catch (_) {}
        }

        function applyBoothCatalog(payload) {
            if (!payload || typeof payload !== 'object') return;
            categoriesList = Array.isArray(payload.categories) ? payload.categories : unwrapList(payload.categories);
            framesList = Array.isArray(payload.frames) ? payload.frames : unwrapList(payload.frames);
            const fetchedBgs = Array.isArray(payload.backgrounds) ? payload.backgrounds : unwrapList(payload.backgrounds);

            backgroundsList = [
                { id: null, name: 'Nonaktif / Asli', badge: 'Raw', isRaw: true },
                ...fetchedBgs,
            ];

            renderCategoryTabs();
            renderBackgroundCategoryTabs();
            syncSelectedFrameToLayout();
            renderFrames();
            renderVirtualBg();
            syncAiPanelVisibility();
        }

        (async () => {
            renderLayoutCards();
            selectLayout('strip_3');
            showStep(1);

            if (INLINE_BOOTSTRAP && typeof INLINE_BOOTSTRAP === 'object') {
                applyBoothCatalog(INLINE_BOOTSTRAP);
                writeBoothCache(INLINE_BOOTSTRAP);
                return;
            }

            const cached = readBoothCache();
            if (cached) {
                applyBoothCatalog(cached.data);
                if ((Date.now() - Number(cached.savedAt || 0)) < BOOTH_FRESH_MS) {
                    return;
                }
            }

            try {
                const bootstrapPayload = await fetchJsonWithTimeout(`${API_BASE}/booth/bootstrap`);
                if (bootstrapPayload) {
                    const freshSig = JSON.stringify(bootstrapPayload);
                    if (!cached || cached.sig !== freshSig) {
                        applyBoothCatalog(bootstrapPayload);
                    }
                    writeBoothCache(bootstrapPayload);
                } else if (!cached) {
                    renderFrames();
                }
            } catch (_) {
                if (!cached) {
                    renderFrames();
                }
            }
        })();
    </script>
</body>
</html>
