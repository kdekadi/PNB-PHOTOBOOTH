<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan - PNB Photobooth Admin Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0">
        <div>
            <!-- Brand Header -->
            <div class="h-16 px-5 border-b border-slate-100 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-blue-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zm9 3a3 3 0 100 6 3 3 0 000-6z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="font-bold text-sm text-slate-900 truncate">PNB Photobooth</div>
                    <div class="text-xs text-slate-500 truncate">Admin Studio</div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="p-3 space-y-1 text-sm">
                <button type="button" data-nav="summary"
                    class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium bg-blue-50 text-blue-700 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Ringkasan</span>
                </button>

                <button type="button" data-nav="frames"
                    class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1zm3 3v8h10V8H7z"/>
                    </svg>
                    <span>Kelola Frame</span>
                </button>

                <button type="button" data-nav="backgrounds"
                    class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16l5-5 4 4 3-3 6 6M4 4h16a1 1 0 011 1v14a1 1 0 01-1 1H4a1 1 0 01-1-1V5a1 1 0 011-1z"/>
                    </svg>
                    <span>Kelola BG</span>
                </button>

                <button type="button" data-nav="categories"
                    class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10M7 12h10m-7 5h7M5 5h14v14H5V5z"/>
                    </svg>
                    <span>Kategori</span>
                </button>

                <button type="button" data-nav="gallery"
                    class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zm9 3a3 3 0 100 6 3 3 0 000-6z"/>
                    </svg>
                    <span>Hasil Foto</span>
                </button>

                <button type="button" data-nav="qr"
                    class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-slate-600 hover:bg-slate-50 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h7v7H3V3zm11 0h7v7h-7V3zM3 14h7v7H3v-7zm11 4h3m4 0h0m-4-4v3m0 4v0"/>
                    </svg>
                    <span>Unduhan QR</span>
                </button>
            </nav>
        </div>

        <!-- Logout Footer -->
        <div class="p-3 border-t border-slate-100">
            <button type="button" id="btn-logout"
                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                </svg>
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between gap-4">
            <div class="relative w-full max-w-md">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="search"
                    id="global-search"
                    placeholder="Cari frame, background, atau kategori..."
                    class="w-full bg-slate-50 border border-slate-200 rounded-lg pl-10 pr-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white"
                >
            </div>

            <div class="flex items-center gap-5 shrink-0">
                <a href="{{ url('/') }}" target="_blank"
                    class="text-xs font-medium text-slate-600 hover:text-blue-600 flex items-center gap-1">
                    <span>Lihat Web Photobooth</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/>
                    </svg>
                </a>

                <div class="flex items-center gap-3 pl-4 border-l border-slate-200">
                    <div class="text-right">
                        <div id="admin-name" class="text-xs font-semibold text-slate-900">Memuat...</div>
                        <div id="admin-email" class="text-[11px] text-slate-500">Politeknik Negeri Bali</div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center" id="admin-avatar">
                        AD
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Wrapper -->
        <main class="p-6 space-y-6 max-w-7xl w-full mx-auto">
            <!-- Notifikasi -->
            <div id="notif-box" class="hidden p-3.5 rounded-xl text-sm border"></div>

            <!-- Page Title Bar -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 id="page-title" class="text-2xl font-bold text-slate-900">Ringkasan</h1>
                    <p id="page-subtitle" class="text-sm text-slate-500">
                        Pantauan aset frame, background, kategori, dan hasil galeri PNB Photobooth
                    </p>
                </div>

                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-2 bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zm9 3a3 3 0 100 6 3 3 0 000-6z"/>
                    </svg>
                    <span>Kamera Bilik</span>
                </a>
            </div>

            <!-- VIEW 1: RINGKASAN -->
            <section id="view-summary" class="space-y-6">
                <!-- 4 Stat Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="text-xs font-medium text-slate-500">Kategori Aktif</div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span id="stat-categories" class="text-3xl font-bold text-slate-900">0</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 font-medium">katalog</span>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="text-xs font-medium text-slate-500">Frame Aktif</div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span id="stat-frames-active" class="text-3xl font-bold text-slate-900">0</span>
                            <span id="stat-frames-total" class="text-sm text-slate-400">/ 0</span>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="text-xs font-medium text-slate-500">Background Virtual</div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span id="stat-backgrounds-active" class="text-3xl font-bold text-slate-900">0</span>
                            <span class="text-xs text-slate-400">tema aktif</span>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="text-xs font-medium text-slate-500">Foto Galeri Publik</div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span id="stat-gallery" class="text-3xl font-bold text-slate-900">0</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-medium">tersedia</span>
                        </div>
                    </div>
                </div>

                <!-- Grid Bawah: Daftar Frame Terbaru + Akses Cepat -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                            <h2 class="font-semibold text-base text-slate-900">Daftar Frame Terbaru</h2>
                            <button type="button" data-jump="frames"
                                class="text-xs font-medium text-blue-600 hover:underline cursor-pointer">
                                Lihat Semua
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100">
                                    <tr>
                                        <th class="py-3 px-5">ID</th>
                                        <th class="py-3 px-5">Frame</th>
                                        <th class="py-3 px-5">Kategori</th>
                                        <th class="py-3 px-5">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="summary-frames-body" class="divide-y divide-slate-100">
                                    <tr><td colspan="4" class="py-6 text-center text-slate-400">Memuat data...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-3 h-fit">
                        <h2 class="font-semibold text-base text-slate-900 mb-2">Akses Cepat</h2>

                        <button type="button" data-jump="frames"
                            class="w-full flex items-center justify-between px-4 py-3 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-700 transition cursor-pointer">
                            <span>Tambah Frame Baru</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <button type="button" data-jump="backgrounds"
                            class="w-full flex items-center justify-between px-4 py-3 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-700 transition cursor-pointer">
                            <span>Kelola Background</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <button type="button" data-jump="gallery"
                            class="w-full flex items-center justify-between px-4 py-3 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-700 transition cursor-pointer">
                            <span>Lihat Galeri Hasil</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </section>

            <!-- VIEW 2: CRUD CATEGORIES / FRAMES / BACKGROUNDS -->
            <section id="view-crud" class="hidden space-y-6">
                <!-- Form Create / Update -->
                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <h2 id="crud-form-title" class="font-semibold text-base text-slate-900 mb-4">Tambah Data</h2>

                    <form id="crud-form" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-start">
                        <input type="hidden" id="edit-id">

                        <div class="md:col-span-2">
                            <label for="field-name" class="block text-xs font-medium text-slate-600 mb-1">Nama</label>
                            <input type="text" id="field-name" name="name" required
                                placeholder="Contoh: Strip 3 Foto PNB"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div id="wrap-type" class="hidden">
                            <label for="field-type" class="block text-xs font-medium text-slate-600 mb-1">Tipe Kategori</label>
                            <select id="field-type" name="type"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="frame">Frame</option>
                                <option value="background">Background</option>
                            </select>
                        </div>

                        <div id="wrap-category">
                            <label for="field-category" class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
                            <select id="field-category" name="id_categories"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">-- Pilih Kategori --</option>
                            </select>
                        </div>

                        <div id="wrap-layout" class="hidden">
                            <label for="field-layout" class="block text-xs font-medium text-slate-600 mb-1">Layout Frame</label>
                            <select id="field-layout" name="layout"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="single">Single</option>
                                <option value="strip_2">Strip 2</option>
                                <option value="strip_3">Strip 3</option>
                                <option value="grid_2x2">Grid 2x2</option>
                                <option value="polaroid">Polaroid</option>
                            </select>
                        </div>

                        <div id="wrap-image" class="md:col-span-2">
                            <label for="field-image" class="block text-xs font-medium text-slate-600 mb-1">Gambar (PNG/JPG/WEBP)</label>
                            <input type="file" id="field-image" name="image" accept="image/png,image/jpeg,image/webp"
                                class="w-full border border-slate-300 rounded-lg px-2 py-1.5 text-xs bg-slate-50">
                            <p id="field-image-hint" class="text-[11px] text-slate-400 mt-1">Wajib unggah file gambar (maks. 10 MB).</p>
                            <div id="image-preview-wrap" class="hidden mt-2 flex items-center gap-2.5 p-2 rounded-lg border border-slate-200 bg-slate-50">
                                <img id="image-preview-img" src="" alt="Pratinjau" class="w-12 h-12 rounded object-cover border border-slate-200 bg-white shrink-0">
                                <div class="min-w-0">
                                    <div class="text-[11px] font-medium text-slate-700">Pratinjau file</div>
                                    <div id="image-preview-path" class="text-[11px] font-mono text-slate-500 truncate"></div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2 md:pt-5">
                            <label id="wrap-active" class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                <input type="checkbox" id="field-active" name="is_active" checked class="rounded border-slate-300 text-blue-600">
                                <span>Aktif</span>
                            </label>

                            <div class="flex gap-2">
                                <button type="submit" id="btn-crud-submit"
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white rounded-lg text-sm font-medium cursor-pointer">
                                    Simpan
                                </button>
                                <button type="button" id="btn-crud-cancel"
                                    class="hidden px-3 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg text-sm cursor-pointer">
                                    Batal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Tabel Data CRUD -->
                <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 id="crud-table-title" class="font-semibold text-base text-slate-900">Daftar Data</h2>
                        <span id="crud-count-badge" class="text-xs text-slate-500">0 item</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead class="bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100">
                                <tr>
                                    <th class="py-3 px-5">ID</th>
                                    <th id="crud-th-img" class="py-3 px-5">Pratinjau</th>
                                    <th class="py-3 px-5">Nama</th>
                                    <th id="crud-th-type" class="py-3 px-5 hidden">Tipe</th>
                                    <th id="crud-th-cat" class="py-3 px-5">Kategori</th>
                                    <th id="crud-th-layout" class="py-3 px-5 hidden">Layout</th>
                                    <th id="crud-th-status" class="py-3 px-5">Status</th>
                                    <th class="py-3 px-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="crud-table-body" class="divide-y divide-slate-100">
                                <tr><td colspan="6" class="py-6 text-center text-slate-400">Memuat data...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- VIEW 3: HASIL FOTO (GALERI PUBLIK) -->
            <section id="view-gallery" class="hidden space-y-4">
                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <h2 class="font-semibold text-base text-slate-900 mb-4">Galeri Publik (<code>GET /api/gallery</code>)</h2>
                    <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <div class="text-sm text-slate-400 col-span-full py-6 text-center">Memuat galeri...</div>
                    </div>
                </div>
            </section>

            <!-- VIEW 4: UNDUHAN QR & RETENTION INFO -->
            <section id="view-qr" class="hidden space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="text-xs font-semibold uppercase text-blue-600">Masa Berlaku QR</div>
                        <div class="text-2xl font-bold mt-1">1 Jam</div>
                        <p class="text-xs text-slate-500 mt-1">Token QR yang melewati batas <code>expires_at</code> otomatis ditolak (410).</p>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="text-xs font-semibold uppercase text-emerald-600">File Penyimpanan Lokal</div>
                        <div class="text-2xl font-bold mt-1">2 Minggu</div>
                        <p class="text-xs text-slate-500 mt-1">File fisik dihapus oleh scheduler, riwayat database tetap disimpan.</p>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-xl p-5">
                        <div class="text-xs font-semibold uppercase text-amber-600">Backup Google Drive</div>
                        <div class="text-2xl font-bold mt-1">1 Bulan</div>
                        <p class="text-xs text-slate-500 mt-1">File di Google Drive dibersihkan setelah 1 bulan tanpa menghapus baris DB.</p>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-3">
                    <h2 class="font-semibold text-base text-slate-900">Cek Link Unduh QR (<code>GET /api/download/{token}</code>)</h2>
                    <div class="flex flex-wrap gap-2">
                        <input type="text" id="qr-token-input" placeholder="Masukkan token QR..."
                            class="flex-1 min-w-[240px] border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        <button type="button" id="btn-test-qr"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium cursor-pointer">
                            Buka Link Unduh
                        </button>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        const API_BASE = @json(url('/api'));
        const STORAGE_BASE = @json(url('/storage'));
        const LOGIN_URL = @json(route('admin.login'));

        const TOKEN_KEY = 'pnb_admin_token';
        const EXPIRES_KEY = 'pnb_admin_expires_at';

        const token = localStorage.getItem(TOKEN_KEY);
        if (!token) {
            window.location.href = LOGIN_URL;
        }

        const ENDPOINTS = {
            categories: `${API_BASE}/admin/categories`,
            frames: `${API_BASE}/admin/frames`,
            backgrounds: `${API_BASE}/admin/backgrounds`,
            gallery: `${API_BASE}/gallery`,
            me: `${API_BASE}/admin/me`,
            logout: `${API_BASE}/admin/logout`,
        };

        let currentNav = 'summary';
        let categoriesList = [];
        let framesList = [];
        let backgroundsList = [];
        let galleryList = [];
        let searchQuery = '';
        let currentPreviewObjectUrl = null;
        let editingItemImageUrl = null;
        let editingItemStoragePath = null;

        const LAYOUT_LABELS = {
            single: 'Single',
            strip_2: 'Strip 2',
            strip_3: 'Strip 3',
            grid_2x2: 'Grid 2x2',
            polaroid: 'Polaroid',
        };

        const TYPE_LABELS = {
            frame: 'Frame',
            background: 'Background',
        };

        const notifBox = document.getElementById('notif-box');
        const crudForm = document.getElementById('crud-form');
        const editIdEl = document.getElementById('edit-id');
        const nameEl = document.getElementById('field-name');
        const typeEl = document.getElementById('field-type');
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

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function clearAuth() {
            localStorage.removeItem(TOKEN_KEY);
            localStorage.removeItem(EXPIRES_KEY);
        }

        function showNotif(message, isError = false) {
            notifBox.textContent = message;
            notifBox.className = `p-3.5 rounded-xl text-sm border ${
                isError
                    ? 'bg-rose-50 text-rose-700 border-rose-200'
                    : 'bg-emerald-50 text-emerald-700 border-emerald-200'
            }`;
            notifBox.classList.remove('hidden');
        }

        async function apiFetch(url, options = {}) {
            const headers = {
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`,
                ...(options.headers || {}),
            };

            const res = await fetch(url, { ...options, headers });
            if (res.status === 401) {
                clearAuth();
                window.location.href = LOGIN_URL;
                return null;
            }
            return res;
        }

        function unwrapList(json) {
            if (Array.isArray(json)) return json;
            if (Array.isArray(json?.data)) return json.data;
            return [];
        }

        function getId(item, resource) {
            if (resource === 'categories') return item.id_categories ?? item.id;
            if (resource === 'frames') return item.id_frames ?? item.id;
            if (resource === 'backgrounds') return item.id_backgrounds ?? item.id;
            return item.id;
        }

        function getCategoryName(catId) {
            if (!catId) return '-';
            const found = categoriesList.find((c) => String(getId(c, 'categories')) === String(catId));
            return found ? (found.name ?? found.category_name ?? `#${catId}`) : `#${catId}`;
        }

        function resolveAssetImage(item) {
            const raw = item.image_url || item.url || item.image_path || item.storage_path || item.image || null;
            if (!raw) return null;
            if (/^https?:\/\//i.test(raw)) return raw;
            return `${STORAGE_BASE}/${String(raw).replace(/^\/?(storage\/)?/, '')}`;
        }

        async function loadAdminProfile() {
            const res = await apiFetch(ENDPOINTS.me);
            if (!res || !res.ok) return;
            const json = await res.json().catch(() => ({}));
            const admin = json.data || {};
            const name = admin.name || 'Admin';
            const email = admin.email || 'Operator PNB';

            document.getElementById('admin-name').textContent = name;
            document.getElementById('admin-email').textContent = email;
            document.getElementById('admin-avatar').textContent = name
                .split(' ')
                .map((s) => s[0])
                .join('')
                .slice(0, 2)
                .toUpperCase() || 'AD';
        }

        async function loadAllStatsAndData() {
            const [catRes, frameRes, bgRes, galRes] = await Promise.all([
                apiFetch(ENDPOINTS.categories),
                apiFetch(ENDPOINTS.frames),
                apiFetch(ENDPOINTS.backgrounds),
                fetch(ENDPOINTS.gallery, { headers: { 'Accept': 'application/json' } }).catch(() => null),
            ]);

            if (catRes && catRes.ok) categoriesList = unwrapList(await catRes.json());
            if (frameRes && frameRes.ok) framesList = unwrapList(await frameRes.json());
            if (bgRes && bgRes.ok) backgroundsList = unwrapList(await bgRes.json());
            if (galRes && galRes.ok) galleryList = unwrapList(await galRes.json());

            const activeFrames = framesList.filter((f) => Boolean(f.is_active)).length;
            const activeBgs = backgroundsList.filter((b) => Boolean(b.is_active)).length;

            document.getElementById('stat-categories').textContent = categoriesList.length;
            document.getElementById('stat-frames-active').textContent = activeFrames;
            document.getElementById('stat-frames-total').textContent = `/ ${framesList.length}`;
            document.getElementById('stat-backgrounds-active').textContent = activeBgs;
            document.getElementById('stat-gallery').textContent = galleryList.length;

            renderCategoryOptions();
            renderSummaryFrames();
            renderGallery();
            if (['categories', 'frames', 'backgrounds'].includes(currentNav)) {
                renderCrudTable();
            }
        }

        function renderCategoryOptions(selectedId = '') {
            const targetType = currentNav === 'frames'
                ? 'frame'
                : (currentNav === 'backgrounds' ? 'background' : null);

            const filteredCategories = targetType
                ? categoriesList.filter((c) => c.type === targetType)
                : categoriesList;

            catEl.innerHTML = '<option value="">-- Pilih Kategori --</option>';
            filteredCategories.forEach((c) => {
                const id = getId(c, 'categories');
                const label = c.name ?? c.category_name ?? `Kategori #${id}`;
                const opt = document.createElement('option');
                opt.value = id;
                opt.textContent = label;
                catEl.appendChild(opt);
            });

            catEl.value = selectedId !== null && selectedId !== undefined ? String(selectedId) : '';
        }

        function renderSummaryFrames() {
            const tbody = document.getElementById('summary-frames-body');
            const filtered = framesList.filter((f) =>
                (f.name || '').toLowerCase().includes(searchQuery.toLowerCase())
            ).slice(0, 5);

            if (!filtered.length) {
                tbody.innerHTML = '<tr><td colspan="4" class="py-6 text-center text-slate-400">Belum ada data frame</td></tr>';
                return;
            }

            tbody.innerHTML = filtered.map((f) => {
                const id = getId(f, 'frames');
                const active = Boolean(f.is_active);
                const imgUrl = resolveAssetImage(f);
                const safeName = escapeHtml(f.name ?? '-');
                const safeCategory = escapeHtml(f.category_name || getCategoryName(f.id_categories));
                return `
                    <tr>
                        <td class="py-3 px-5 font-mono text-xs text-slate-500">#${id}</td>
                        <td class="py-3 px-5">
                            <div class="flex items-center gap-3">
                                ${imgUrl ? `<img src="${escapeHtml(imgUrl)}" alt="${safeName}" class="w-9 h-9 rounded object-cover border border-slate-200 bg-slate-50 shrink-0">` : `<div class="w-9 h-9 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 shrink-0">IMG</div>`}
                                <span class="font-medium text-slate-900">${safeName}</span>
                            </div>
                        </td>
                        <td class="py-3 px-5 text-slate-600">${safeCategory}</td>
                        <td class="py-3 px-5">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium ${active ? 'text-emerald-700' : 'text-slate-400'}">
                                <span class="w-1.5 h-1.5 rounded-full ${active ? 'bg-emerald-500' : 'bg-slate-300'}"></span>
                                ${active ? 'Aktif' : 'Nonaktif'}
                            </span>
                        </td>
                    </tr>
                `;
            }).join('');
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

        function resetCrudForm() {
            editIdEl.value = '';
            nameEl.value = '';
            typeEl.value = 'frame';
            catEl.value = '';
            layoutEl.value = 'single';
            imgEl.value = '';
            activeEl.checked = true;
            editingItemImageUrl = null;
            editingItemStoragePath = null;
            hideImagePreview();
            imgHintEl.textContent = 'Wajib unggah file gambar (PNG/JPG/WEBP, maks. 10 MB).';
            btnSubmitEl.textContent = 'Simpan';
            btnCancelEl.classList.add('hidden');

            const placeholders = {
                categories: 'Contoh: Wisuda, Event Kampus',
                frames: 'Contoh: Strip 3 Foto PNB',
                backgrounds: 'Contoh: Kampus PNB Jimbaran',
            };
            nameEl.placeholder = placeholders[currentNav] || 'Masukkan nama...';

            const titles = {
                categories: 'Tambah Kategori',
                frames: 'Tambah Frame Baru',
                backgrounds: 'Tambah Background Baru',
            };
            document.getElementById('crud-form-title').textContent = titles[currentNav] || 'Tambah Data';
        }

        function configureCrudView() {
            const isCategory = currentNav === 'categories';
            const isFrame = currentNav === 'frames';

            document.getElementById('wrap-type').classList.toggle('hidden', !isCategory);
            document.getElementById('wrap-category').classList.toggle('hidden', isCategory);
            document.getElementById('wrap-layout').classList.toggle('hidden', !isFrame);
            document.getElementById('wrap-image').classList.toggle('hidden', isCategory);
            document.getElementById('wrap-active').classList.toggle('hidden', isCategory);

            document.getElementById('crud-th-img').classList.toggle('hidden', isCategory);
            document.getElementById('crud-th-type').classList.toggle('hidden', !isCategory);
            document.getElementById('crud-th-cat').classList.toggle('hidden', isCategory);
            document.getElementById('crud-th-layout').classList.toggle('hidden', !isFrame);
            document.getElementById('crud-th-status').classList.toggle('hidden', isCategory);

            const tableTitles = {
                categories: 'Daftar Kategori',
                frames: 'Daftar Frame',
                backgrounds: 'Daftar Background',
            };
            document.getElementById('crud-table-title').textContent = tableTitles[currentNav] || 'Daftar Data';
            renderCategoryOptions();
            resetCrudForm();
            renderCrudTable();
        }

        function getCurrentCollection() {
            if (currentNav === 'categories') return categoriesList;
            if (currentNav === 'frames') return framesList;
            if (currentNav === 'backgrounds') return backgroundsList;
            return [];
        }

        function renderCrudTable() {
            const tbody = document.getElementById('crud-table-body');
            const isCategory = currentNav === 'categories';
            const isFrame = currentNav === 'frames';
            const colCount = isCategory ? 4 : (isFrame ? 7 : 6);

            const rows = getCurrentCollection().filter((item) => {
                const label = (item.name ?? item.category_name ?? '').toLowerCase();
                return label.includes(searchQuery.toLowerCase());
            });

            document.getElementById('crud-count-badge').textContent = `${rows.length} item`;

            if (!rows.length) {
                tbody.innerHTML = `<tr><td colspan="${colCount}" class="py-6 text-center text-slate-400">Tidak ada data</td></tr>`;
                return;
            }

            tbody.innerHTML = '';
            rows.forEach((item) => {
                const id = getId(item, currentNav);
                const label = item.name ?? item.category_name ?? '-';
                const safeLabel = escapeHtml(label);
                const active = Boolean(item.is_active);
                const imgUrl = !isCategory ? resolveAssetImage(item) : null;
                const storagePath = !isCategory ? (item.storage_path ?? '') : '';
                const categoryText = !isCategory ? (item.category_name || getCategoryName(item.id_categories)) : '';
                const tr = document.createElement('tr');

                const typeBadge = item.type === 'background'
                    ? '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">Background</span>'
                    : '<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700">Frame</span>';

                const layoutLabel = LAYOUT_LABELS[item.layout] || item.layout || 'Single';

                tr.innerHTML = `
                    <td class="py-3 px-5 font-mono text-xs text-slate-500">#${id}</td>
                    ${isCategory ? '' : `
                        <td class="py-3 px-5">
                            ${imgUrl
                                ? `<img src="${escapeHtml(imgUrl)}" alt="${safeLabel}" class="w-11 h-11 rounded-lg object-cover border border-slate-200 bg-slate-50">`
                                : `<div class="w-11 h-11 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400">No Img</div>`
                            }
                        </td>
                    `}
                    <td class="py-3 px-5">
                        <div class="font-medium text-slate-900">${safeLabel}</div>
                        ${storagePath ? `<div class="text-[11px] font-mono text-slate-400 truncate max-w-xs" title="${escapeHtml(storagePath)}">${escapeHtml(storagePath)}</div>` : ''}
                    </td>
                    ${isCategory ? `<td class="py-3 px-5">${typeBadge}</td>` : ''}
                    ${isCategory ? '' : `<td class="py-3 px-5 text-slate-600">${escapeHtml(categoryText)}</td>`}
                    ${isFrame ? `<td class="py-3 px-5"><span class="inline-flex px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-medium">${escapeHtml(layoutLabel)}</span></td>` : ''}
                    ${isCategory ? '' : `
                        <td class="py-3 px-5">
                            <span class="text-xs font-medium ${active ? 'text-emerald-700' : 'text-slate-400'}">
                                ${active ? 'Aktif' : 'Nonaktif'}
                            </span>
                        </td>
                    `}
                    <td class="py-3 px-5 text-right space-x-2 whitespace-nowrap">
                        <button type="button" data-edit="${id}"
                            class="px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded text-xs cursor-pointer">
                            Edit
                        </button>
                        <button type="button" data-del="${id}"
                            class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded text-xs cursor-pointer">
                            Hapus
                        </button>
                    </td>
                `;

                tr.querySelector('[data-edit]').addEventListener('click', () => {
                    editIdEl.value = id;
                    nameEl.value = label;
                    imgEl.value = '';

                    if (isCategory) {
                        typeEl.value = item.type || 'frame';
                    } else {
                        renderCategoryOptions(item.id_categories ?? '');
                        if (isFrame) {
                            layoutEl.value = item.layout || 'single';
                        }
                        activeEl.checked = active;
                        editingItemImageUrl = imgUrl;
                        editingItemStoragePath = storagePath;
                        if (imgUrl) {
                            showImagePreview(imgUrl, storagePath);
                        } else {
                            hideImagePreview();
                        }
                        imgHintEl.textContent = 'Kosongkan jika tidak ingin mengganti gambar saat ini.';
                    }

                    btnSubmitEl.textContent = 'Perbarui';
                    btnCancelEl.classList.remove('hidden');
                    document.getElementById('crud-form-title').textContent = `Edit Data #${id}`;
                    crudForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                });

                tr.querySelector('[data-del]').addEventListener('click', async () => {
                    if (!confirm(`Hapus data "${label}" (#${id})?`)) return;
                    const res = await apiFetch(`${ENDPOINTS[currentNav]}/${id}`, { method: 'DELETE' });
                    if (!res) return;
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        showNotif(data.message || 'Gagal menghapus data', true);
                        return;
                    }
                    if (editIdEl.value === String(id)) {
                        resetCrudForm();
                    }
                    showNotif(data.message || 'Data berhasil dihapus');
                    await loadAllStatsAndData();
                });

                tbody.appendChild(tr);
            });
        }

        function renderGallery() {
            const grid = document.getElementById('gallery-grid');
            if (!galleryList.length) {
                grid.innerHTML = '<div class="text-sm text-slate-400 col-span-full py-6 text-center">Belum ada foto publik di galeri</div>';
                return;
            }

            grid.innerHTML = galleryList.map((item) => {
                const id = item.id_photo_results ?? item.id;
                const imgSrc = item.image_url || `${API_BASE}/gallery/${id}/image`;
                return `
                    <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                        <img src="${imgSrc}" alt="Hasil Foto #${id}" class="w-full h-44 object-cover bg-white">
                        <div class="p-3 text-xs text-slate-600 flex items-center justify-between">
                            <span class="font-mono">#${id}</span>
                            <span>${item.created_at ? String(item.created_at).slice(0, 10) : 'Publik'}</span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        imgEl.addEventListener('change', () => {
            const file = imgEl.files[0];
            if (file) {
                revokePreviewObjectUrl();
                currentPreviewObjectUrl = URL.createObjectURL(file);
                showImagePreview(currentPreviewObjectUrl, `File baru: ${file.name}`);
            } else if (editingItemImageUrl) {
                showImagePreview(editingItemImageUrl, editingItemStoragePath || '');
            } else {
                hideImagePreview();
            }
        });

        crudForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = editIdEl.value;
            const isCategory = currentNav === 'categories';
            const isFrame = currentNav === 'frames';
            const cleanName = nameEl.value.trim();

            if (!cleanName) {
                showNotif('Nama wajib diisi.', true);
                return;
            }

            let url = ENDPOINTS[currentNav];
            let options = {};

            if (isCategory) {
                const payload = {
                    name: cleanName,
                    type: typeEl.value,
                };
                if (id) url = `${url}/${id}`;
                options = {
                    method: id ? 'PUT' : 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                };
            } else {
                if (!id && !imgEl.files[0]) {
                    showNotif('File gambar wajib diunggah untuk data baru.', true);
                    return;
                }

                const fd = new FormData();
                fd.append('name', cleanName);
                fd.append('id_categories', catEl.value || '');
                if (isFrame) {
                    fd.append('layout', layoutEl.value || 'single');
                }
                fd.append('is_active', activeEl.checked ? '1' : '0');
                if (imgEl.files[0]) {
                    fd.append('image', imgEl.files[0]);
                }

                if (id) {
                    url = `${url}/${id}`;
                    fd.append('_method', 'PUT');
                }
                options = {
                    method: 'POST',
                    body: fd,
                };
            }

            btnSubmitEl.disabled = true;
            btnSubmitEl.textContent = 'Menyimpan...';

            try {
                const res = await apiFetch(url, options);
                if (!res) return;
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                    showNotif(firstErr || data.message || 'Gagal menyimpan data', true);
                    return;
                }

                showNotif(data.message || (id ? 'Data berhasil diperbarui' : 'Data berhasil ditambahkan'));
                resetCrudForm();
                await loadAllStatsAndData();
            } finally {
                btnSubmitEl.disabled = false;
                btnSubmitEl.textContent = editIdEl.value ? 'Perbarui' : 'Simpan';
            }
        });

        btnCancelEl.addEventListener('click', resetCrudForm);

        function setActiveNav(navKey) {
            currentNav = navKey;

            document.querySelectorAll('.nav-item').forEach((btn) => {
                const active = btn.dataset.nav === navKey;
                btn.className = active
                    ? 'nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium bg-blue-50 text-blue-700 cursor-pointer'
                    : 'nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-slate-600 hover:bg-slate-50 cursor-pointer';
            });

            document.getElementById('view-summary').classList.toggle('hidden', navKey !== 'summary');
            document.getElementById('view-crud').classList.toggle('hidden', !['categories', 'frames', 'backgrounds'].includes(navKey));
            document.getElementById('view-gallery').classList.toggle('hidden', navKey !== 'gallery');
            document.getElementById('view-qr').classList.toggle('hidden', navKey !== 'qr');

            const meta = {
                summary: ['Ringkasan', 'Pantauan aset frame, background, kategori, dan hasil galeri PNB Photobooth'],
                frames: ['Kelola Frame', 'Tambah, ubah, dan kelola status aktif frame photobooth'],
                backgrounds: ['Kelola Background', 'Tambah, ubah, dan kelola tema background virtual'],
                categories: ['Kategori', 'Kelola kategori frame dan background'],
                gallery: ['Hasil Foto', 'Foto pengunjung yang dibagikan ke galeri publik'],
                qr: ['Unduhan QR', 'Kebijakan retensi file dan uji akses tautan unduh QR'],
            };
            document.getElementById('page-title').textContent = meta[navKey]?.[0] || 'Dashboard';
            document.getElementById('page-subtitle').textContent = meta[navKey]?.[1] || '';

            if (['categories', 'frames', 'backgrounds'].includes(navKey)) {
                configureCrudView();
            } else if (navKey === 'gallery') {
                renderGallery();
            } else if (navKey === 'summary') {
                renderSummaryFrames();
            }
        }

        document.querySelectorAll('.nav-item').forEach((btn) => {
            btn.addEventListener('click', () => setActiveNav(btn.dataset.nav));
        });

        document.querySelectorAll('[data-jump]').forEach((btn) => {
            btn.addEventListener('click', () => setActiveNav(btn.dataset.jump));
        });

        document.getElementById('global-search').addEventListener('input', (e) => {
            searchQuery = e.target.value.trim();
            renderSummaryFrames();
            if (['categories', 'frames', 'backgrounds'].includes(currentNav)) {
                renderCrudTable();
            }
        });

        document.getElementById('btn-test-qr').addEventListener('click', () => {
            const t = document.getElementById('qr-token-input').value.trim();
            if (!t) return;
            window.open(`${API_BASE}/download/${encodeURIComponent(t)}`, '_blank');
        });

        document.getElementById('btn-logout').addEventListener('click', async () => {
            await apiFetch(ENDPOINTS.logout, { method: 'POST' }).catch(() => {});
            clearAuth();
            window.location.href = LOGIN_URL;
        });

        (async () => {
            await loadAdminProfile();
            await loadAllStatsAndData();
        })();
    </script>
</body>
</html>