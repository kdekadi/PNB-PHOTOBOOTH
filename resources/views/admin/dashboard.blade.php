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
    <!-- 4 Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.categories') }}" class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-5 transition">
            <div class="text-xs font-medium text-slate-500">Kategori</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span id="stat-categories" class="text-2xl font-semibold text-slate-900">0</span>
                <span class="text-xs text-slate-400">total</span>
            </div>
        </a>

        <a href="{{ route('admin.frames') }}" class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-5 transition">
            <div class="text-xs font-medium text-slate-500">Frame Aktif</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span id="stat-frames-active" class="text-2xl font-semibold text-slate-900">0</span>
                <span id="stat-frames-total" class="text-xs text-slate-400">/ 0 total</span>
            </div>
        </a>

        <a href="{{ route('admin.backgrounds') }}" class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-5 transition">
            <div class="text-xs font-medium text-slate-500">Background Aktif</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span id="stat-backgrounds-active" class="text-2xl font-semibold text-slate-900">0</span>
                <span id="stat-backgrounds-total" class="text-xs text-slate-400">/ 0 total</span>
            </div>
        </a>

        <a href="{{ route('admin.gallery') }}" class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-5 transition">
            <div class="text-xs font-medium text-slate-500">Galeri Publik</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span id="stat-gallery" class="text-2xl font-semibold text-slate-900">0</span>
                <span class="text-xs text-slate-400">foto</span>
            </div>
        </a>
    </div>

    <!-- Bottom Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-sm text-slate-900">Frame Terbaru</h2>
                <a href="{{ route('admin.frames') }}" class="text-xs font-medium text-blue-600 hover:underline">
                    Lihat semua →
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-2.5 px-5">Frame</th>
                            <th class="py-2.5 px-5">Kategori</th>
                            <th class="py-2.5 px-5">Layout</th>
                            <th class="py-2.5 px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody id="summary-frames-body" class="divide-y divide-slate-100">
                        <tr><td colspan="4" class="py-8 text-center text-slate-400">Memuat data...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-2.5 h-fit">
            <h2 class="font-semibold text-sm text-slate-900 mb-3">Navigasi CRUD</h2>

            <a href="{{ route('admin.frames') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm text-slate-700 transition">
                <span>Kelola Frame</span>
                <span class="text-slate-400">→</span>
            </a>

            <a href="{{ route('admin.backgrounds') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm text-slate-700 transition">
                <span>Kelola Background</span>
                <span class="text-slate-400">→</span>
            </a>

            <a href="{{ route('admin.categories') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm text-slate-700 transition">
                <span>Kelola Kategori</span>
                <span class="text-slate-400">→</span>
            </a>

            <a href="{{ route('admin.gallery') }}"
                class="flex items-center justify-between px-3.5 py-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-sm text-slate-700 transition">
                <span>Galeri Hasil Foto</span>
                <span class="text-slate-400">→</span>
            </a>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(() => {
    const {
        ENDPOINTS,
        apiFetch,
        escapeHtml,
        unwrapList,
        resolveAssetImage,
        resolveAssetThumb,
        openLightbox,
    } = window.AdminStudio;

    const LAYOUT_LABELS = {
        single: 'Single',
        strip_2: 'Strip 2',
        strip_3: 'Strip 3',
        grid_2x2: 'Grid 2x2',
        grid_3x2: 'Grid 3x2',
        grid_4x2: 'Grid 4x2',
    };

    const summaryState = {
        categories: null,
        frames: null,
        backgrounds: null,
        gallery_count: 0,
    };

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

        const tbody = document.getElementById('summary-frames-body');
        const latestFrames = [...frames].reverse().slice(0, 5);

        if (!latestFrames.length) {
            tbody.innerHTML = '<tr><td colspan="4" class="py-8 text-center text-slate-400">Belum ada data frame</td></tr>';
            return;
        }

        tbody.innerHTML = '';
        latestFrames.forEach((f) => {
            const active = Boolean(f.is_active);
            const imgUrl = resolveAssetImage(f);
            const thumbUrl = resolveAssetThumb(f);
            const safeName = escapeHtml(f.name || '-');
            const safeCat = escapeHtml(f.category_name || '-');
            const layoutLabel = LAYOUT_LABELS[f.layout] || f.layout || 'Single';

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-slate-50/70 transition';
            tr.innerHTML = `
                <td class="py-3 px-5">
                    <div class="flex items-center gap-3">
                        ${thumbUrl
                            ? `<button type="button" data-preview class="rounded-md overflow-hidden border border-slate-200 bg-slate-50 shrink-0 cursor-pointer">
                                   <img src="${escapeHtml(thumbUrl)}" alt="${safeName}" loading="lazy" decoding="async" class="w-9 h-9 object-cover">
                               </button>`
                            : `<div class="w-9 h-9 rounded-md bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 shrink-0">-</div>`
                        }
                        <span class="font-medium text-slate-900 truncate">${safeName}</span>
                    </div>
                </td>
                <td class="py-3 px-5 text-slate-600">${safeCat}</td>
                <td class="py-3 px-5 text-slate-600">${escapeHtml(layoutLabel)}</td>
                <td class="py-3 px-5">
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium ${active ? 'text-emerald-700' : 'text-slate-400'}">
                        <span class="w-1.5 h-1.5 rounded-full ${active ? 'bg-emerald-500' : 'bg-slate-300'}"></span>
                        ${active ? 'Aktif' : 'Nonaktif'}
                    </span>
                </td>
            `;

            const btn = tr.querySelector('[data-preview]');
            if (btn && imgUrl) {
                btn.addEventListener('click', () => openLightbox(imgUrl, f.name || 'Frame', f.storage_path || ''));
            }

            tbody.appendChild(tr);
        });
    }

    function applyBootstrap(data) {
        if (!data) return;
        summaryState.categories = data.categories || [];
        summaryState.frames = data.frames || [];
        summaryState.backgrounds = data.backgrounds || [];
        summaryState.gallery_count = data.gallery_count ?? 0;
        if (data.user && typeof window.AdminStudio.applyAdminProfile === 'function') {
            window.AdminStudio.applyAdminProfile({ data: data.user });
        }
        renderSummary();
    }

    async function loadSummary() {
        if (typeof window.AdminStudio.cachedFetch === 'function') {
            const res = await window.AdminStudio.cachedFetch(ENDPOINTS.bootstrap, {
                ttlMs: 180000,
                onBackgroundUpdate: (fresh) => applyBootstrap(fresh),
            });
            if (res.ok && res.data) {
                applyBootstrap(res.data);
            }
            return;
        }

        const res = await apiFetch(ENDPOINTS.bootstrap).catch(() => null);
        if (res && res.ok) {
            applyBootstrap(await res.json().catch(() => null));
        }
    }

    loadSummary();
})();
</script>
@endpush