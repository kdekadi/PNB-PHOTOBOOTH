@extends('admin.layouts.app')

@section('title', 'Ringkasan')
@section('page-title', 'Ringkasan Studio')
@section('page-subtitle', 'Pantauan cepat aset frame, background, kategori, dan galeri.')

{{-- @section('page-actions')
    <a href="{{ route('admin.frames') }}"
        class="inline-flex items-center bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium px-3.5 py-2 rounded-lg transition">
        Kelola Frame
    </a>
    <a href="{{ route('admin.backgrounds') }}"
        class="inline-flex items-center bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-medium px-3.5 py-2 rounded-lg transition">
        Kelola Background
    </a>
@endsection --}}

@section('content')
    <section class="relative overflow-hidden rounded-2xl border border-[#071f57] bg-[#071f57] px-5 py-5 text-white shadow-sm sm:px-7 sm:py-6">
        <div class="absolute -right-10 -top-16 h-44 w-44 rounded-full border border-white/10 bg-white/[0.03] blur-2xl" aria-hidden="true"></div>
        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 id="dashboard-welcome-title" class="text-lg font-semibold tracking-tight text-white">Selamat datang, Admin!</h2>
                <p class="mt-1 text-sm text-blue-100/80">Pantau koleksi dan kelola konten photobooth dengan mudah.</p>
            </div>
            <a href="{{ route('admin.frames') }}" class="inline-flex w-fit items-center gap-2 rounded-lg bg-white px-3.5 py-2.5 text-xs font-semibold text-blue-950 shadow-sm transition hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-blue-900">
                Kelola frame <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </section>

    @php
        $googleDriveFolderId = config('filesystems.disks.google.folder');
        $googleDriveBackupUrl = filled($googleDriveFolderId)
            ? 'https://drive.google.com/drive/folders/' . rawurlencode($googleDriveFolderId)
            : 'https://drive.google.com/drive/my-drive';
    @endphp
    <section class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-5">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700" aria-hidden="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                    <path d="m8.2 4.5 4.1 0 7.2 12.4h-4.2L8.2 4.5Z" fill="#16A34A"/>
                    <path d="M8.2 4.5 2 15.2l2.1 3.7 6.2-10.7-2.1-3.7Z" fill="#FACC15"/>
                    <path d="M4.1 18.9h12.4l2.1-3.7H6.2l-2.1 3.7Z" fill="#2563EB"/>
                </svg>
            </span>
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Backup Google Drive</h2>
                <p class="mt-0.5 text-xs text-slate-500">Buka folder foto cadangan yang tersusun per hari.</p>
            </div>
        </div>
        <a href="{{ $googleDriveBackupUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex w-fit items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 hover:text-[#071f57] focus:outline-none focus:ring-2 focus:ring-blue-900/20">
            {{ filled($googleDriveFolderId) ? 'Buka folder backup' : 'Buka Google Drive' }}
            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M11 4h5v5m-.5-4.5L9 11m4.5-1V15a1 1 0 0 1-1 1h-7a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </section>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('admin.categories') }}" class="group relative rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-violet-200 hover:shadow-md">
            <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-lg bg-violet-50 text-violet-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="4" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.5"/></svg></span>
            <div class="text-xs font-medium text-slate-500">Kategori</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span id="stat-categories" class="text-2xl font-semibold text-slate-900">0</span>
                <span class="text-xs text-slate-400">total</span>
            </div>
        </a>

        <a href="{{ route('admin.frames') }}" class="group relative rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-orange-200 hover:shadow-md">
            <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-lg bg-orange-50 text-orange-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="5" width="16" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M8 9h8M8 12h5M8 15h7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
            <div class="text-xs font-medium text-slate-500">Frame Aktif</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span id="stat-frames-active" class="text-2xl font-semibold text-slate-900">0</span>
                <span id="stat-frames-total" class="text-xs text-slate-400">/ 0 total</span>
            </div>
        </a>

        <a href="{{ route('admin.backgrounds') }}" class="group relative rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-md">
            <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="3" stroke="currentColor" stroke-width="1.5"/><circle cx="9" cy="9" r="1.5" stroke="currentColor" stroke-width="1.5"/><path d="m5 16 4-4 3 3 2-2 5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div class="text-xs font-medium text-slate-500">Background Aktif</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span id="stat-backgrounds-active" class="text-2xl font-semibold text-slate-900">0</span>
                <span id="stat-backgrounds-total" class="text-xs text-slate-400">/ 0 total</span>
            </div>
        </a>

        <a href="{{ route('admin.gallery') }}" class="group relative rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-teal-200 hover:shadow-md">
            <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-lg bg-teal-50 text-teal-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="5" width="16" height="14" rx="2.5" stroke="currentColor" stroke-width="1.5"/><circle cx="9" cy="10" r="1.5" stroke="currentColor" stroke-width="1.5"/><path d="m5 16 4-4 3 3 2-2 5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div class="text-xs font-medium text-slate-500">Galeri Publik</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span id="stat-gallery" class="text-2xl font-semibold text-slate-900">0</span>
                <span class="text-xs text-slate-400">foto</span>
            </div>
        </a>

        <div class="relative rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="5" width="16" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="9" cy="10" r="1.5" stroke="currentColor" stroke-width="1.5"/><path d="M14 9h3M14 12h3M7 16h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
            <div class="text-xs font-medium text-slate-500">Total foto dihasilkan</div>
            <div class="mt-2 flex items-baseline gap-2"><span id="stat-photo-total" class="text-2xl font-semibold tracking-tight text-slate-900">0</span><span class="text-xs text-slate-400">foto</span></div>
            <p class="mt-1 text-[11px] text-slate-400">Foto yang tercatat di booth</p>
        </div>

        <div class="relative rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.5"/><rect x="14" y="4" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.5"/><rect x="4" y="14" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.5"/><path d="M14 14h2v2h-2zm4 0h2v2h-2zm-4 4h2v2h-2zm4 2v-2h2" fill="currentColor"/></svg></span>
            <div class="text-xs font-medium text-slate-500">Total unduhan QR</div>
            <div class="mt-2 flex items-baseline gap-2"><span id="stat-qr-download-total" class="text-2xl font-semibold tracking-tight text-slate-900">0</span><span class="text-xs text-slate-400">unduhan</span></div>
            <p class="mt-1 text-[11px] text-slate-400">Foto diunduh melalui QR</p>
        </div>

        <div class="relative rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 2.7 5.47 6.03.88-4.36 4.25 1.03 6.01L12 16.77l-5.4 2.84 1.03-6.01L3.27 9.35l6.03-.88L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></span>
            <div class="text-xs font-medium text-slate-500">Frame favorit</div>
            <div id="stat-favorite-frame-name" class="mt-2 truncate text-lg font-semibold tracking-tight text-slate-900">Belum ada</div>
            <p class="mt-1 text-[11px] text-slate-400"><span id="stat-favorite-frame-uses">0</span>x dipakai</p>
        </div>

        <div class="relative rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <span class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-lg bg-cyan-50 text-cyan-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.75" y="4.75" width="16.5" height="14.5" rx="2.25" stroke="currentColor" stroke-width="1.5"/><circle cx="8.5" cy="9" r="1.25" stroke="currentColor" stroke-width="1.5"/><path d="m5 16 4-4 3 3 2-2 5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <div class="text-xs font-medium text-slate-500">Background favorit</div>
            <div id="stat-favorite-background-name" class="mt-2 truncate text-lg font-semibold tracking-tight text-slate-900">Belum ada</div>
            <p class="mt-1 text-[11px] text-slate-400"><span id="stat-favorite-background-uses">0</span>x dipakai</p>
        </div>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Kunjungan per Bulan</h2>
                <p class="mt-0.5 text-xs text-slate-400">Jumlah kunjungan web sepanjang tahun <span id="monthly-visits-year-label">{{ now('Asia/Makassar')->year }}</span></p>
            </div>
            <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                <label for="monthly-visits-year" class="sr-only">Pilih tahun kunjungan</label>
                <select id="monthly-visits-year" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
                    <option value="{{ now('Asia/Makassar')->year }}">{{ now('Asia/Makassar')->year }}</option>
                </select>
                <button type="button" id="btn-download-monthly-visits" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 hover:text-[#071f57] disabled:opacity-60">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 3.75v8.5m0 0 3.25-3.25M10 12.25 6.75 9M4.5 13.5v2a1 1 0 0 0 1 1h9a1 1 0 0 0 1-1v-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Excel
                </button>
                <div class="flex shrink-0 items-baseline gap-1.5 whitespace-nowrap border-l border-slate-200 pl-3 sm:ml-1">
                    <div id="monthly-visits-total" class="text-xl font-semibold leading-none tracking-tight text-slate-900">0</div>
                    <div class="text-xs text-slate-400">Total Kunjungan di Tahun Ini</div>
                </div>
            </div>
        </div>
        <div class="relative h-64 w-full sm:h-72">
            <canvas id="monthly-visits-chart" role="img" aria-label="Grafik kunjungan web per bulan selama 12 bulan terakhir"></canvas>
        </div>
    </section>


@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(() => {
    const {
        API_BASE,
        ENDPOINTS,
        apiFetch,
        showNotif,
        unwrapList,
    } = window.AdminStudio;

    const summaryState = {
        categories: null,
        frames: null,
        backgrounds: null,
        gallery_count: 0,
        monthly_visits: [],
        selected_visit_year: null,
        available_visit_years: [],
        photo_total: 0,
        qr_download_total: 0,
        favorite_frame: null,
        favorite_background: null,
    };

    let monthlyVisitsChart = null;

    function renderMonthlyVisits(visits) {
        const items = Array.isArray(visits) ? visits : [];
        const monthFormatter = new Intl.DateTimeFormat('id-ID', { month: 'short' });
        const labels = items.map(({ month }) => {
            const [year, monthNumber] = String(month || '').split('-').map(Number);
            return year && monthNumber ? monthFormatter.format(new Date(year, monthNumber - 1, 1)) : '-';
        });
        const values = items.map(({ total }) => Number(total) || 0);
        const lastIndex = values.length - 1;
        const historicalMax = Math.max(0, ...values.slice(0, lastIndex));
        const colors = values.map((value, index) => {
            if (index === lastIndex) return '#001b52';
            if (value === historicalMax && historicalMax > 0) return '#1e3976';
            return '#dce2ff';
        });
        const total = values.reduce((sum, value) => sum + value, 0);
        const totalEl = document.getElementById('monthly-visits-total');
        totalEl.textContent = new Intl.NumberFormat('id-ID').format(total);

        if (!window.Chart) return;

        const canvas = document.getElementById('monthly-visits-chart');
        const chartData = {
            labels,
            datasets: [{
                label: 'Kunjungan',
                data: values,
                backgroundColor: colors,
                hoverBackgroundColor: colors.map((color, index) => index === lastIndex ? '#102d68' : '#c6d0fa'),
                borderRadius: 5,
                borderSkipped: false,
                maxBarThickness: 38,
            }],
        };

        if (monthlyVisitsChart) {
            monthlyVisitsChart.data = chartData;
            monthlyVisitsChart.update();
            return;
        }

        monthlyVisitsChart = new Chart(canvas, {
            type: 'bar',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        displayColors: false,
                        callbacks: {
                            title: (items) => items[0]?.label || '',
                            label: (item) => `${new Intl.NumberFormat('id-ID').format(item.raw)} kunjungan`,
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: '#64748b', maxRotation: 0, minRotation: 0, autoSkip: false, font: { size: 10 } },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#94a3b8', padding: 8 },
                        grid: { color: 'rgba(148, 163, 184, 0.16)' },
                        border: { display: false },
                    },
                },
            },
        });
    }

    function renderSummary() {
        const categories = summaryState.categories ? unwrapList(summaryState.categories) : [];
        const frames = summaryState.frames ? unwrapList(summaryState.frames) : [];
        const backgrounds = summaryState.backgrounds ? unwrapList(summaryState.backgrounds) : [];
        const galleryCount = summaryState.gallery_count ?? 0;

        const activeFrames = frames.filter((f) => Boolean(f.is_active)).length;
        const activeBgs = backgrounds.filter((b) => Boolean(b.is_active)).length;

        document.getElementById('stat-categories').textContent = categories.length;
        document.getElementById('stat-frames-active').textContent = activeFrames;
        document.getElementById('stat-frames-total').textContent = `/ ${frames.length} total`;
        document.getElementById('stat-backgrounds-active').textContent = activeBgs;
        document.getElementById('stat-backgrounds-total').textContent = `/ ${backgrounds.length} total`;
        document.getElementById('stat-gallery').textContent = galleryCount;
        document.getElementById('stat-photo-total').textContent = new Intl.NumberFormat('id-ID').format(summaryState.photo_total);
        document.getElementById('stat-qr-download-total').textContent = new Intl.NumberFormat('id-ID').format(summaryState.qr_download_total);
        document.getElementById('stat-favorite-frame-name').textContent = summaryState.favorite_frame?.name || 'Belum ada';
        document.getElementById('stat-favorite-frame-uses').textContent = new Intl.NumberFormat('id-ID').format(summaryState.favorite_frame?.total_used ?? 0);
        document.getElementById('stat-favorite-background-name').textContent = summaryState.favorite_background?.name || 'Belum ada';
        document.getElementById('stat-favorite-background-uses').textContent = new Intl.NumberFormat('id-ID').format(summaryState.favorite_background?.total_used ?? 0);
    }

    function applyBootstrap(data) {
        if (!data) return;
        summaryState.categories = data.categories || [];
        summaryState.frames = data.frames || [];
        summaryState.backgrounds = data.backgrounds || [];
        summaryState.gallery_count = data.gallery_count ?? 0;
        summaryState.monthly_visits = data.monthly_visits || [];
        summaryState.selected_visit_year = Number(data.selected_visit_year);
        summaryState.available_visit_years = data.available_visit_years || [];
        summaryState.photo_total = data.photo_total ?? 0;
        summaryState.qr_download_total = data.qr_download_total ?? 0;
        summaryState.favorite_frame = data.favorite_frame || null;
        summaryState.favorite_background = data.favorite_background || null;
        const yearSelect = document.getElementById('monthly-visits-year');
        yearSelect.innerHTML = summaryState.available_visit_years
            .map((year) => `<option value="${Number(year)}">${Number(year)}</option>`)
            .join('');
        yearSelect.value = String(summaryState.selected_visit_year);
        document.getElementById('monthly-visits-year-label').textContent = summaryState.selected_visit_year;
        renderMonthlyVisits(summaryState.monthly_visits);
        if (data.user?.name) {
            document.getElementById('dashboard-welcome-title').textContent = `Selamat datang, ${data.user.name}!`;
        }
        if (data.user && typeof window.AdminStudio.applyAdminProfile === 'function') {
            window.AdminStudio.applyAdminProfile({ data: data.user });
        }
        renderSummary();
    }

    async function loadSummary(year) {
        const url = `${ENDPOINTS.bootstrap}?year=${encodeURIComponent(year)}`;
        if (typeof window.AdminStudio.cachedFetch === 'function') {
            const res = await window.AdminStudio.cachedFetch(url, {
                ttlMs: 180000,
                forceRefresh: true,
                onBackgroundUpdate: (fresh) => applyBootstrap(fresh),
            });
            if (res.ok && res.data) {
                applyBootstrap(res.data);
            }
            return;
        }

        const res = await apiFetch(url).catch(() => null);
        if (res && res.ok) {
            applyBootstrap(await res.json().catch(() => null));
        }
    }

    document.getElementById('monthly-visits-year').addEventListener('change', (event) => {
        loadSummary(Number(event.target.value));
    });

    document.getElementById('btn-download-monthly-visits').addEventListener('click', async (event) => {
        const button = event.currentTarget;
        const year = Number(document.getElementById('monthly-visits-year').value);
        button.disabled = true;

        try {
            const response = await apiFetch(`${API_BASE}/admin/visits/export?year=${encodeURIComponent(year)}`);
            if (!response) return;
            if (!response.ok) {
                const result = await response.json().catch(() => ({}));
                showNotif(result.message || 'Laporan kunjungan gagal diunduh.', true);
                return;
            }

            const fileUrl = URL.createObjectURL(await response.blob());
            const link = document.createElement('a');
            link.href = fileUrl;
            link.download = `kunjungan-web-${year}.csv`;
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(fileUrl);
        } catch (_) {
            showNotif('Terjadi kendala saat mengunduh laporan kunjungan.', true);
        } finally {
            button.disabled = false;
        }
    });

    loadSummary(Number(document.getElementById('monthly-visits-year').value));
})();
</script>
@endpush
