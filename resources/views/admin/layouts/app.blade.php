<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - PNB Photobooth</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f8f7fc] text-slate-800 antialiased">
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 bg-slate-900/30 hidden lg:hidden"></div>

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside id="admin-sidebar"
            class="fixed inset-y-0 left-0 z-40 w-60 bg-white border-r border-slate-200 flex flex-col justify-between transform -translate-x-full transition-transform duration-200 ease-out lg:static lg:translate-x-0 shrink-0">
            <div class="flex flex-col flex-1 min-h-0">
                <!-- Brand -->
                <div class="h-14 px-5 border-b border-slate-100 flex items-center justify-between gap-2 shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                       <img
                src="{{ asset('images/logo-pnb-photobooth-sm.webp') }}"
                alt="PNB Photobooth"
                width="60"
                height="60"
                decoding="async"
            >
                        <span class="font-semibold text-sm text-slate-900 tracking-tight truncate">PNB Photobooth</span>
                    </a>

                    <button type="button" id="btn-close-sidebar" class="lg:hidden p-1 rounded-md text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="p-3 space-y-1 overflow-y-auto flex-1 text-sm">
                    @php
                        $navItems = [
                            ['route' => 'admin.dashboard', 'label' => 'Ringkasan', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                            ['route' => 'admin.frames', 'label' => 'Frame', 'icon' => 'M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1zm3 3v8h10V8H7z'],
                            ['route' => 'admin.backgrounds', 'label' => 'Background', 'icon' => 'M3 16l5-5 4 4 3-3 6 6M4 4h16a1 1 0 011 1v14a1 1 0 01-1 1H4a1 1 0 01-1-1V5a1 1 0 011-1z'],
                            ['route' => 'admin.categories', 'label' => 'Kategori', 'icon' => 'M7 7h10M7 12h10m-7 5h7M5 5h14v14H5V5z'],
                            ['route' => 'admin.gallery', 'label' => 'Galeri Foto', 'icon' => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zm9 3a3 3 0 100 6 3 3 0 000-6z'],
                            // ['route' => 'admin.qr', 'label' => 'Unduhan QR', 'icon' => 'M3 3h7v7H3V3zm11 0h7v7h-7V3zM3 14h7v7H3v-7zm11 4h3m4 0h0m-4-4v3m0 4v0'],
                        ];
                    @endphp

                    @foreach ($navItems as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition {{ $active ? 'bg-indigo-50 text-[#071f57]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="w-4 h-4 shrink-0 {{ $active ? 'text-[#071f57]' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- Footer -->
            <div class="p-3 border-t border-slate-100 shrink-0">
                <button type="button" data-admin-logout
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-slate-500 hover:text-rose-600 hover:bg-rose-50/70 transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-14 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4 sticky top-0 z-20">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="btn-open-sidebar"
                        class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="hidden items-center gap-2 text-xs sm:flex">
                        <span class="font-medium text-slate-400">Admin Studio</span>
                        <span class="text-slate-300">/</span>
                        <span class="font-medium text-slate-700">@yield('page-title', 'Dashboard')</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 shrink-0">
                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-slate-400 hover:bg-slate-50 hover:text-[#071f57] focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M11.25 3.75h5v5m-.5-4.5-7 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M15.25 10.75v3.5a2 2 0 0 1-2 2h-7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        Lihat Web Photobooth
                    </a>

                    <div id="profile-menu-wrap" class="relative border-l border-slate-200 pl-3 sm:pl-4">
                        <button type="button" id="profile-menu-trigger" aria-haspopup="menu" aria-expanded="false"
                            class="flex items-center gap-2 rounded-lg p-1.5 text-left transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                            <span class="hidden leading-tight sm:block">
                                <span id="admin-name" class="block max-w-28 truncate text-xs font-medium text-slate-900">Memuat...</span>
                                <span id="admin-email" class="block max-w-28 truncate text-[11px] text-slate-400">Admin</span>
                            </span>
                            <span id="admin-avatar" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#071f57] text-xs font-semibold text-white">AD</span>
                            <svg class="hidden h-3.5 w-3.5 text-slate-400 sm:block" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="m5.5 7.5 4.5 4 4.5-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        <div id="profile-menu" role="menu" aria-labelledby="profile-menu-trigger"
                            class="absolute right-0 top-full z-40 mt-2 hidden w-52 overflow-hidden rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg shadow-slate-900/10">
                            <button type="button" data-profile-action="view" role="menuitem" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-slate-700 transition hover:bg-[#f8f7fc] hover:text-[#071f57]">
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="6.25" r="2.75" stroke="currentColor" stroke-width="1.4"/><path d="M4.5 16.25c.6-2.3 2.5-3.5 5.5-3.5s4.9 1.2 5.5 3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                                Lihat profil
                            </button>
                            <button type="button" data-profile-action="edit" role="menuitem" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-slate-700 transition hover:bg-[#f8f7fc] hover:text-[#071f57]">
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m11.8 4.2 4 4M4 16l3.2-.7L16.3 6.2a1.5 1.5 0 0 0-2.1-2.1L5.1 13.2 4 16Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                Edit profil
                            </button>
                            <div class="my-1 border-t border-slate-100"></div>
                            <button type="button" data-admin-logout role="menuitem" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-rose-600 transition hover:bg-rose-50">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M8.25 4.25H5.5a1.5 1.5 0 0 0-1.5 1.5v8.5a1.5 1.5 0 0 0 1.5 1.5h2.75M11.5 13.5l3.5-3.5-3.5-3.5M15 10H7" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                Logout
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-6xl w-full mx-auto flex-1">
                <!-- Notification -->
                <div id="notif-box" class="hidden px-4 py-3 rounded-xl text-sm border flex items-center justify-between gap-3">
                    <span id="notif-text"></span>
                    <button type="button" id="notif-close" class="text-current opacity-60 hover:opacity-100 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Page Header -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="text-xl font-semibold tracking-tight text-slate-900">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-sm text-slate-500 mt-0.5">@yield('page-subtitle', '')</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @yield('page-actions')
                    </div>
                </div>

                @yield('content')
            </main>
        </div>
    </div>

    <div id="profile-view-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/40 p-4" role="dialog" aria-modal="true" aria-labelledby="profile-view-title">
        <div class="w-full max-w-sm overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 id="profile-view-title" class="text-base font-semibold text-slate-900">Profil admin</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Informasi akun yang sedang digunakan</p>
                </div>
                <button type="button" data-close-profile-modal class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup profil">✕</button>
            </div>
            <div class="space-y-4 p-5">
                <div class="flex items-center gap-3 rounded-xl bg-[#f8f7fc] p-4">
                    <span id="profile-view-avatar" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#071f57] text-sm font-semibold text-white">AD</span>
                    <div class="min-w-0">
                        <p id="profile-view-name" class="truncate text-sm font-semibold text-slate-900">Admin</p>
                        <p class="text-xs text-slate-500">Administrator</p>
                    </div>
                </div>
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Email</div>
                    <div id="profile-view-email" class="mt-1 break-all text-sm text-slate-700">-</div>
                </div>
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Nomor telepon</div>
                    <div id="profile-view-phone" class="mt-1 break-all text-sm text-slate-700">Belum ditambahkan</div>
                </div>
                <button type="button" data-close-profile-modal class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Tutup</button>
            </div>
        </div>
    </div>

    <div id="profile-edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/40 p-4" role="dialog" aria-modal="true" aria-labelledby="profile-edit-title">
        <div class="max-h-[90vh] w-full max-w-md overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 id="profile-edit-title" class="text-base font-semibold text-slate-900">Edit profil</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Perbarui nama, email, atau password akun</p>
                </div>
                <button type="button" data-close-profile-modal class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup edit profil">✕</button>
            </div>
            <form id="profile-edit-form" class="space-y-4 p-5">
                <div>
                    <label for="profile-edit-name" class="mb-1.5 block text-xs font-semibold text-slate-700">Nama</label>
                    <input id="profile-edit-name" name="name" type="text" required maxlength="120" autocomplete="name" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                </div>
                <div>
                    <label for="profile-edit-email" class="mb-1.5 block text-xs font-semibold text-slate-700">Email</label>
                    <input id="profile-edit-email" name="email" type="email" required maxlength="255" autocomplete="email" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                </div>
                <div>
                    <label for="profile-edit-phone" class="mb-1.5 block text-xs font-semibold text-slate-700">Nomor telepon <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="profile-edit-phone" name="phone" type="tel" maxlength="30" autocomplete="tel" placeholder="Contoh: 081234567890" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                </div>
                <div class="border-t border-slate-100 pt-4">
                    <h3 class="text-xs font-semibold text-slate-800">Ganti password <span class="font-normal text-slate-400">(opsional)</span></h3>
                    <p class="mt-1 text-[11px] text-slate-400">Kosongkan jika tidak ingin mengganti password.</p>
                </div>
                <div>
                    <label for="profile-current-password" class="mb-1.5 block text-xs font-semibold text-slate-700">Password saat ini</label>
                    <input id="profile-current-password" name="current_password" type="password" autocomplete="current-password" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="profile-new-password" class="mb-1.5 block text-xs font-semibold text-slate-700">Password baru</label>
                        <input id="profile-new-password" name="new_password" type="password" minlength="8" autocomplete="new-password" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                    </div>
                    <div>
                        <label for="profile-new-password-confirmation" class="mb-1.5 block text-xs font-semibold text-slate-700">Ulangi password</label>
                        <input id="profile-new-password-confirmation" name="new_password_confirmation" type="password" minlength="8" autocomplete="new-password" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                    </div>
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" data-close-profile-modal class="rounded-lg px-3.5 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100">Batal</button>
                    <button type="submit" id="profile-edit-submit" class="rounded-lg bg-[#071f57] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#102d68] disabled:opacity-60">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Image Lightbox Modal -->
    <div id="lightbox-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 p-4">
        <div class="bg-white rounded-xl shadow-lg max-w-xl w-full overflow-hidden border border-slate-200">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <div id="lightbox-title" class="font-medium text-sm text-slate-900 truncate">Pratinjau</div>
                    <div id="lightbox-subtitle" class="text-xs font-mono text-slate-400 truncate"></div>
                </div>
                <button type="button" id="lightbox-close" class="p-1 rounded-md text-slate-400 hover:text-slate-700 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4 bg-slate-50 flex items-center justify-center max-h-[70vh] overflow-auto">
                <img id="lightbox-img" src="" alt="Pratinjau" class="max-h-[60vh] max-w-full rounded-lg border border-slate-200 bg-white object-contain">
            </div>
        </div>
    </div>

    <script>
        window.AdminStudio = (() => {
            const API_BASE = @json(url('/api'));
            const STORAGE_BASE = @json(url('/storage'));
            const LOGIN_URL = @json(route('admin.login'));
            const TOKEN_KEY = 'pnb_admin_token';
            const EXPIRES_KEY = 'pnb_admin_expires_at';
            let currentAdminProfile = { name: 'Admin', email: 'Operator PNB' };

            const token = localStorage.getItem(TOKEN_KEY) || sessionStorage.getItem(TOKEN_KEY);
            if (!token) {
                window.location.href = LOGIN_URL;
            }

            const ENDPOINTS = {
                bootstrap: `${API_BASE}/admin/bootstrap`,
                categories: `${API_BASE}/admin/categories`,
                frames: `${API_BASE}/admin/frames`,
                backgrounds: `${API_BASE}/admin/backgrounds`,
                gallery: `${API_BASE}/gallery`,
                me: `${API_BASE}/admin/me`,
                logout: `${API_BASE}/admin/logout`,
            };

            const notifBox = document.getElementById('notif-box');
            const notifText = document.getElementById('notif-text');
            const notifClose = document.getElementById('notif-close');

            function clearAuth() {
                localStorage.removeItem(TOKEN_KEY);
                localStorage.removeItem(EXPIRES_KEY);
                sessionStorage.removeItem(TOKEN_KEY);
                sessionStorage.removeItem(EXPIRES_KEY);
            }

            function showNotif(message, isError = false) {
                notifText.textContent = message;
                notifBox.className = `px-4 py-3 rounded-xl text-sm border flex items-center justify-between gap-3 ${
                    isError
                        ? 'bg-rose-50 text-rose-700 border-rose-200'
                        : 'bg-emerald-50 text-emerald-700 border-emerald-200'
                }`;
                notifBox.classList.remove('hidden');
            }

            function hideNotif() {
                notifBox.classList.add('hidden');
            }

            notifClose.addEventListener('click', hideNotif);

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function unwrapList(json) {
                if (Array.isArray(json)) return json;
                if (Array.isArray(json?.data)) return json.data;
                return [];
            }

            function resolveAssetImage(item) {
                if (!item) return null;
                const raw = item.image_url || item.url || item.image_path || item.storage_path || item.image || null;
                if (!raw) return null;
                if (/^https?:\/\//i.test(raw)) return raw;
                return `${STORAGE_BASE}/${String(raw).replace(/^\/?(storage\/)?/, '')}`;
            }

            function resolveAssetThumb(item) {
                if (!item) return null;
                if (item.thumb_url) return item.thumb_url;
                return resolveAssetImage(item);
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

            function applyAdminProfile(json) {
                const admin = json?.data || {};
                const name = admin.name || 'Admin';
                const email = admin.email || 'Operator PNB';
                const phone = admin.phone || '';
                currentAdminProfile = { ...admin, name, email, phone };
                const initials = name
                    .split(' ')
                    .filter(Boolean)
                    .map((part) => part[0])
                    .join('')
                    .slice(0, 2)
                    .toUpperCase() || 'AD';

                document.getElementById('admin-name').textContent = name;
                document.getElementById('admin-email').textContent = email;
                document.getElementById('admin-avatar').textContent = initials;
                document.getElementById('profile-view-name').textContent = name;
                document.getElementById('profile-view-email').textContent = email;
                document.getElementById('profile-view-phone').textContent = phone || 'Belum ditambahkan';
                document.getElementById('profile-view-avatar').textContent = initials;
            }

            const profileMenuWrap = document.getElementById('profile-menu-wrap');
            const profileMenuTrigger = document.getElementById('profile-menu-trigger');
            const profileMenu = document.getElementById('profile-menu');
            const profileViewModal = document.getElementById('profile-view-modal');
            const profileEditModal = document.getElementById('profile-edit-modal');
            const profileEditForm = document.getElementById('profile-edit-form');
            const profileEditSubmit = document.getElementById('profile-edit-submit');

            function closeProfileMenu() {
                profileMenu.classList.add('hidden');
                profileMenuTrigger.setAttribute('aria-expanded', 'false');
            }

            function openProfileModal(modal) {
                closeProfileMenu();
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeProfileModal(modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            profileMenuTrigger.addEventListener('click', () => {
                const isOpen = !profileMenu.classList.contains('hidden');
                profileMenu.classList.toggle('hidden', isOpen);
                profileMenuTrigger.setAttribute('aria-expanded', String(!isOpen));
            });

            document.addEventListener('click', (event) => {
                if (!profileMenuWrap.contains(event.target)) closeProfileMenu();
            });

            document.querySelector('[data-profile-action="view"]').addEventListener('click', () => {
                applyAdminProfile({ data: currentAdminProfile });
                openProfileModal(profileViewModal);
            });

            document.querySelector('[data-profile-action="edit"]').addEventListener('click', () => {
                document.getElementById('profile-edit-name').value = currentAdminProfile.name;
                document.getElementById('profile-edit-email').value = currentAdminProfile.email;
                document.getElementById('profile-edit-phone').value = currentAdminProfile.phone;
                document.getElementById('profile-current-password').value = '';
                document.getElementById('profile-new-password').value = '';
                document.getElementById('profile-new-password-confirmation').value = '';
                openProfileModal(profileEditModal);
                document.getElementById('profile-edit-name').focus();
            });

            document.querySelectorAll('[data-close-profile-modal]').forEach((button) => {
                button.addEventListener('click', () => {
                    closeProfileModal(profileViewModal);
                    closeProfileModal(profileEditModal);
                });
            });

            [profileViewModal, profileEditModal].forEach((modal) => {
                modal.addEventListener('click', (event) => {
                    if (event.target === modal) closeProfileModal(modal);
                });
            });

            profileEditForm.addEventListener('submit', async (event) => {
                event.preventDefault();

                const payload = {
                    name: document.getElementById('profile-edit-name').value.trim(),
                    email: document.getElementById('profile-edit-email').value.trim(),
                    phone: document.getElementById('profile-edit-phone').value.trim(),
                };
                const currentPassword = document.getElementById('profile-current-password').value;
                const newPassword = document.getElementById('profile-new-password').value;
                const passwordConfirmation = document.getElementById('profile-new-password-confirmation').value;

                if (currentPassword || newPassword || passwordConfirmation) {
                    if (!currentPassword || !newPassword || !passwordConfirmation) {
                        showNotif('Isi password saat ini, password baru, dan konfirmasi untuk mengganti password.', true);
                        return;
                    }
                    if (newPassword.length < 8) {
                        showNotif('Password baru minimal 8 karakter.', true);
                        return;
                    }
                    if (newPassword !== passwordConfirmation) {
                        showNotif('Konfirmasi password baru tidak cocok.', true);
                        return;
                    }
                    payload.current_password = currentPassword;
                    payload.new_password = newPassword;
                    payload.new_password_confirmation = passwordConfirmation;
                }

                profileEditSubmit.disabled = true;
                profileEditSubmit.textContent = 'Menyimpan...';

                try {
                    const response = await apiFetch(ENDPOINTS.me, {
                        method: 'PATCH',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload),
                    });
                    if (!response) return;

                    const result = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        const firstError = result.errors ? Object.values(result.errors).flat()[0] : null;
                        showNotif(firstError || result.message || 'Profil gagal diperbarui.', true);
                        return;
                    }

                    applyAdminProfile(result);
                    window.AdminStudio.invalidateCache?.();
                    profileEditForm.reset();
                    closeProfileModal(profileEditModal);
                    showNotif('Profil berhasil diperbarui.');
                } catch (_) {
                    showNotif('Terjadi kendala jaringan saat menyimpan profil.', true);
                } finally {
                    profileEditSubmit.disabled = false;
                    profileEditSubmit.textContent = 'Simpan perubahan';
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeProfileMenu();
                    closeProfileModal(profileViewModal);
                    closeProfileModal(profileEditModal);
                }
            });

            const lightboxModal = document.getElementById('lightbox-modal');
            const lightboxImg = document.getElementById('lightbox-img');
            const lightboxTitle = document.getElementById('lightbox-title');
            const lightboxSubtitle = document.getElementById('lightbox-subtitle');

            function openLightbox(src, title = 'Pratinjau', subtitle = '') {
                if (!src) return;
                lightboxImg.src = src;
                lightboxTitle.textContent = title;
                lightboxSubtitle.textContent = subtitle;
                lightboxModal.classList.remove('hidden');
                lightboxModal.classList.add('flex');
            }

            function closeLightbox() {
                lightboxModal.classList.add('hidden');
                lightboxModal.classList.remove('flex');
                lightboxImg.src = '';
            }

            document.getElementById('lightbox-close').addEventListener('click', closeLightbox);
            lightboxModal.addEventListener('click', (e) => {
                if (e.target === lightboxModal) closeLightbox();
            });

            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }

            document.getElementById('btn-open-sidebar').addEventListener('click', openSidebar);
            document.getElementById('btn-close-sidebar').addEventListener('click', closeSidebar);
            backdrop.addEventListener('click', closeSidebar);

            return {
                API_BASE,
                STORAGE_BASE,
                ENDPOINTS,
                apiFetch,
                showNotif,
                hideNotif,
                escapeHtml,
                unwrapList,
                resolveAssetImage,
                resolveAssetThumb,
                openLightbox,
                clearAuth,
                applyAdminProfile,
                loginUrl: LOGIN_URL,
            };
        })();
    </script>

    <script>
        (() => {
            const PREFIX = 'pnb_admin_cache:';

            function readCache(key) {
                try {
                    const raw = sessionStorage.getItem(PREFIX + key);
                    if (!raw) return null;
                    const parsed = JSON.parse(raw);
                    if (!parsed || Date.now() > parsed.expiresAt) {
                        sessionStorage.removeItem(PREFIX + key);
                        return null;
                    }
                    return parsed;
                } catch (_) {
                    return null;
                }
            }

            function writeCache(key, data, ttlMs = 180000) {
                try {
                    sessionStorage.setItem(PREFIX + key, JSON.stringify({
                        data,
                        savedAt: Date.now(),
                        expiresAt: Date.now() + ttlMs,
                        sig: JSON.stringify(data),
                    }));
                } catch (_) {}
            }

            window.AdminStudio.invalidateCache = function (keyOrPrefix = '') {
                try {
                    const target = PREFIX + keyOrPrefix;
                    Object.keys(sessionStorage)
                        .filter((k) => k.startsWith(target))
                        .forEach((k) => sessionStorage.removeItem(k));
                } catch (_) {}
            };

            window.AdminStudio.cachedFetch = async function (url, options = {}) {
                const {
                    ttlMs = 180000,
                    freshMs = 20000,
                    forceRefresh = false,
                    onBackgroundUpdate = null,
                    ...fetchOpts
                } = options;

                const method = (fetchOpts.method || 'GET').toUpperCase();
                const cacheKey = `${method}:${url}`;
                const cachedEntry = !forceRefresh && method === 'GET' ? readCache(cacheKey) : null;

                const runRequest = async () => {
                    const res = await window.AdminStudio.apiFetch(url, {
                        ...fetchOpts,
                        headers: {
                            'Accept': 'application/json',
                            ...(fetchOpts.headers || {}),
                        },
                    });

                    if (!res || !res.ok) {
                        return { ok: false, status: res ? res.status : 0, data: null };
                    }

                    const data = await res.json().catch(() => null);
                    if (data !== null && method === 'GET') {
                        writeCache(cacheKey, data, ttlMs);
                    }
                    return { ok: true, status: res.status, data };
                };

                if (cachedEntry !== null) {
                    const ageMs = Date.now() - Number(cachedEntry.savedAt || 0);
                    if (ageMs >= freshMs && typeof onBackgroundUpdate === 'function') {
                        runRequest().then((fresh) => {
                            if (fresh.ok && fresh.data !== null && JSON.stringify(fresh.data) !== cachedEntry.sig) {
                                onBackgroundUpdate(fresh.data);
                            }
                        }).catch(() => {});
                    }
                    return { ok: true, status: 200, data: cachedEntry.data, fromCache: true };
                }

                return await runRequest();
            };

            @if (!request()->routeIs('admin.dashboard'))
            (async () => {
                const { ok, data } = await window.AdminStudio.cachedFetch(window.AdminStudio.ENDPOINTS.me, {
                    ttlMs: 300000,
                    freshMs: 60000,
                    onBackgroundUpdate: (fresh) => window.AdminStudio.applyAdminProfile(fresh),
                });
                if (ok && data) {
                    window.AdminStudio.applyAdminProfile(data);
                }
            })();
            @endif

            document.querySelectorAll('[data-admin-logout]').forEach((button) => {
                button.addEventListener('click', async () => {
                    await window.AdminStudio.apiFetch(window.AdminStudio.ENDPOINTS.logout, { method: 'POST' }).catch(() => {});
                    window.AdminStudio.invalidateCache();
                    window.AdminStudio.clearAuth();
                    window.location.href = window.AdminStudio.loginUrl;
                });
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
