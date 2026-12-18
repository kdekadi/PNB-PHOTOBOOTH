<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Dashboard Admin - PNB Photobooth Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col items-center justify-center p-4">
    <div class="w-full max-w-sm">
        <!-- Login Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm px-7 py-8">
            <!-- Logo & Heading -->
            <div class="text-center justify-center mb-6">
                <img
                    src="{{ asset('images/logo-pnb-photobooth-sm.webp') }}"
                    alt="PNB Photobooth"
                    width="90"
                    height="90"
                    decoding="async"
                    class="mx-auto block mb-3"
                >
                {{-- <div class="text-[10px] font-bold tracking-wider uppercase text-blue-900 mb-2">
                    Politeknik Negeri Bali
                </div> --}}
                <h1 class="text-xl font-bold text-slate-900">Masuk ke Dashboard Admin</h1>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Kelola frame, background virtual, dan hasil<br>foto booth
                </p>
            </div>

            <!-- Alert Box -->
            <div id="alert-box" class="hidden mb-4 p-3 rounded-lg text-xs bg-rose-50 text-rose-700 border border-rose-200"></div>

            <!-- Form -->
            <form id="login-form" class="space-y-4" novalidate>
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Email atau Username
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            autocomplete="email"
                            required
                            placeholder="Masukan email"
                            class="w-full bg-white border border-slate-200 rounded-lg pl-10 pr-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-900/20 focus:border-blue-900 transition"
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            placeholder="Masukkan kata sandi"
                            class="w-full bg-white border border-slate-200 rounded-lg pl-10 pr-10 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-900/20 focus:border-blue-900 transition"
                        >
                        <button
                            type="button"
                            id="toggle-password"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer"
                        >
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between text-xs pt-0.5">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer select-none">
                        <input
                            type="checkbox"
                            id="remember-device"
                            checked
                            class="w-3.5 h-3.5 rounded border-slate-300 text-blue-900 focus:ring-blue-900"
                        >
                        <span>Ingat perangkat ini</span>
                    </label>

                    <button
                        type="button"
                        id="btn-forgot"
                        class="font-medium text-blue-700 hover:text-blue-900 hover:underline cursor-pointer"
                    >
                        Lupa kata sandi?
                    </button>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    id="btn-login"
                    class="w-full mt-2 bg-blue-900 hover:bg-blue-800 disabled:opacity-60 text-white font-semibold py-2.5 px-4 rounded-lg text-sm shadow-sm inline-flex items-center justify-center gap-2 transition cursor-pointer"
                >
                    <span id="btn-login-label">Masuk ke Dashboard</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>
        </div>

        <!-- Footer Outside Card -->
        <div class="mt-5 text-center space-y-2">
            <p class="text-[11px] text-slate-400">
                &copy; 2026 PNB Photobooth Studio &bull; Lab 4 Gedung TI
            </p>
            <div>
                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-700 hover:text-blue-900 hover:underline">
                    <span>&larr; Kembali ke Web Photobooth</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        const ORIGIN_BASE = window.location.origin;
        const LOGIN_URL = `${ORIGIN_BASE}/api/login`;
        const ME_URL = `${ORIGIN_BASE}/api/admin/me`;
        const DASHBOARD_URL = @json(route('admin.dashboard'));

        const TOKEN_KEY = 'pnb_admin_token';
        const EXPIRES_KEY = 'pnb_admin_expires_at';

        const alertBox = document.getElementById('alert-box');
        const loginForm = document.getElementById('login-form');
        const btnLogin = document.getElementById('btn-login');
        const btnLoginLabel = document.getElementById('btn-login-label');
        const passwordInput = document.getElementById('password');
        const togglePasswordBtn = document.getElementById('toggle-password');

        function apiFetch(url, options = {}) {
            const headers = {
                'Accept': 'application/json',
                'ngrok-skip-browser-warning': 'true',
                ...(options.headers || {}),
            };
            return fetch(url, { ...options, headers });
        }

        function showAlert(message, isInfo = false) {
            alertBox.textContent = message;
            alertBox.className = isInfo
                ? 'mb-4 p-3 rounded-lg text-xs bg-blue-50 text-blue-700 border border-blue-200'
                : 'mb-4 p-3 rounded-lg text-xs bg-rose-50 text-rose-700 border border-rose-200';
            alertBox.classList.remove('hidden');
        }

        function hideAlert() {
            alertBox.textContent = '';
            alertBox.classList.add('hidden');
        }

        function getStorage(remember) {
            return remember ? localStorage : sessionStorage;
        }

        function readStoredAuth() {
            const localToken = localStorage.getItem(TOKEN_KEY);
            if (localToken) {
                return {
                    token: localToken,
                    expiresAt: localStorage.getItem(EXPIRES_KEY),
                    storage: localStorage,
                };
            }
            const sessionToken = sessionStorage.getItem(TOKEN_KEY);
            if (sessionToken) {
                return {
                    token: sessionToken,
                    expiresAt: sessionStorage.getItem(EXPIRES_KEY),
                    storage: sessionStorage,
                };
            }
            return { token: null, expiresAt: null, storage: localStorage };
        }

        function clearStoredAuth() {
            localStorage.removeItem(TOKEN_KEY);
            localStorage.removeItem(EXPIRES_KEY);
            sessionStorage.removeItem(TOKEN_KEY);
            sessionStorage.removeItem(EXPIRES_KEY);
        }

        function isTokenExpired(expiresAtString) {
            if (!expiresAtString) return false;
            const parsed = Date.parse(expiresAtString.replace(' ', 'T'));
            if (Number.isNaN(parsed)) return false;
            return parsed <= Date.now();
        }

        togglePasswordBtn.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
        });

        document.getElementById('btn-forgot').addEventListener('click', () => {
            showAlert('Hubungi administrator Lab 4 Gedung TI untuk mereset kata sandi akun admin.', true);
        });

        (async () => {
            const { token, expiresAt } = readStoredAuth();
            if (!token) return;

            if (isTokenExpired(expiresAt)) {
                clearStoredAuth();
                return;
            }

            try {
                const res = await apiFetch(ME_URL, {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                    },
                });
                if (res.ok) {
                    window.location.href = DASHBOARD_URL;
                } else {
                    clearStoredAuth();
                }
            } catch (_) {}
        })();

        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();

            const email = document.getElementById('email').value.trim();
            const password = passwordInput.value;
            const remember = document.getElementById('remember-device').checked;

            if (!email || !password) {
                showAlert('Email dan kata sandi wajib diisi.');
                return;
            }

            btnLogin.disabled = true;
            btnLoginLabel.textContent = 'Memproses...';

            try {
                const res = await apiFetch(LOGIN_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ email, password }),
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                    throw new Error(firstErr || data.message || 'Email atau kata sandi salah.');
                }

                if (!data.token) {
                    throw new Error('Token tidak ditemukan pada respons login.');
                }

                clearStoredAuth();
                const targetStorage = getStorage(remember);
                targetStorage.setItem(TOKEN_KEY, data.token);
                if (data.expires_at) {
                    targetStorage.setItem(EXPIRES_KEY, data.expires_at);
                }

                window.location.href = DASHBOARD_URL;
            } catch (err) {
                showAlert(err.message || 'Terjadi kesalahan saat masuk.');
            } finally {
                btnLogin.disabled = false;
                btnLoginLabel.textContent = 'Masuk ke Dashboard';
            }
        });
    </script>
</body>
</html>