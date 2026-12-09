<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PNB Photobooth</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 text-slate-900">
    <div class="w-full max-w-md bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-5">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Login Admin</h1>
            <p class="text-sm text-slate-500">PNB Photobooth Control Panel</p>
        </div>

        <div id="alert-box" class="hidden p-3 rounded-lg text-sm bg-rose-50 text-rose-700 border border-rose-200"></div>

        <form id="login-form" class="space-y-4" novalidate>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="email"
                    required
                    placeholder="admin@pnb-photobooth.local"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                    placeholder="••••••••"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <button
                type="submit"
                id="btn-login"
                class="w-full bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white font-medium py-2.5 rounded-lg text-sm transition cursor-pointer"
            >
                Masuk
            </button>
        </form>
    </div>

    <script>
        const LOGIN_URL = @json(url('/api/login'));
        const ME_URL = @json(url('/api/admin/me'));
        const DASHBOARD_URL = @json(route('admin.dashboard'));

        const TOKEN_KEY = 'pnb_admin_token';
        const EXPIRES_KEY = 'pnb_admin_expires_at';

        const alertBox = document.getElementById('alert-box');
        const loginForm = document.getElementById('login-form');
        const btnLogin = document.getElementById('btn-login');

        function showAlert(message) {
            alertBox.textContent = message;
            alertBox.classList.remove('hidden');
        }

        function hideAlert() {
            alertBox.textContent = '';
            alertBox.classList.add('hidden');
        }

        function clearAuthStorage() {
            localStorage.removeItem(TOKEN_KEY);
            localStorage.removeItem(EXPIRES_KEY);
        }

        function isTokenExpired(expiresAtString) {
            if (!expiresAtString) return false;
            const parsed = Date.parse(expiresAtString.replace(' ', 'T'));
            if (Number.isNaN(parsed)) return false;
            return parsed <= Date.now();
        }

        // Cek sesi aktif saat halaman login dibuka
        (async () => {
            const savedToken = localStorage.getItem(TOKEN_KEY);
            const savedExpiresAt = localStorage.getItem(EXPIRES_KEY);

            if (!savedToken) return;

            if (isTokenExpired(savedExpiresAt)) {
                clearAuthStorage();
                return;
            }

            try {
                const res = await fetch(ME_URL, {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${savedToken}`,
                    },
                });

                if (res.ok) {
                    window.location.href = DASHBOARD_URL;
                } else {
                    clearAuthStorage();
                }
            } catch (_) {
                // Biarkan form tetap bisa dipakai jika gagal verifikasi awal
            }
        })();

        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (!email || !password) {
                showAlert('Email dan password wajib diisi.');
                return;
            }

            btnLogin.disabled = true;
            btnLogin.textContent = 'Memproses...';

            try {
                const res = await fetch(LOGIN_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ email, password }),
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    const firstValidationError = data.errors
                        ? Object.values(data.errors).flat()[0]
                        : null;
                    throw new Error(firstValidationError || data.message || 'Email atau password salah.');
                }

                if (!data.token) {
                    throw new Error('Token tidak ditemukan pada respons login.');
                }

                localStorage.setItem(TOKEN_KEY, data.token);
                if (data.expires_at) {
                    localStorage.setItem(EXPIRES_KEY, data.expires_at);
                }

                window.location.href = DASHBOARD_URL;
            } catch (err) {
                showAlert(err.message || 'Terjadi kesalahan saat login.');
            } finally {
                btnLogin.disabled = false;
                btnLogin.textContent = 'Masuk';
            }
        });
    </script>
</body>
</html>