@extends('admin.layouts.app')

@section('title', 'Unduhan QR')
@section('page-title', 'Unduhan QR')
@section('page-subtitle', 'Kebijakan retensi file dan uji tautan unduh QR.')

@section('content')
<div class="grid grid-cols-1 gap-4 md:grid-cols-3">
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Masa Berlaku QR</div>
        <div class="text-xl font-semibold text-slate-900 mt-1">24 Jam</div>
        <p class="text-xs text-slate-500 mt-1">Token QR melewati <code class="bg-slate-100 px-1 rounded">expires_at</code> ditolak (410).</p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Penyimpanan Lokal</div>
        <div class="text-xl font-semibold text-slate-900 mt-1">2 Minggu</div>
        <p class="text-xs text-slate-500 mt-1">File fisik dibersihkan scheduler, riwayat database tetap disimpan.</p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Backup Google Drive</div>
        <div class="text-xl font-semibold text-slate-900 mt-1">1 Bulan</div>
        <p class="text-xs text-slate-500 mt-1">File di Google Drive dibersihkan setelah 1 bulan tanpa menghapus DB.</p>
    </div>
</div>

<div class="space-y-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
    <h2 class="font-semibold text-sm text-slate-900">Uji Link Unduh QR (<code class="text-xs font-mono bg-slate-100 px-1.5 py-0.5 rounded">GET /api/download/{token}</code>)</h2>
    <div class="flex flex-wrap gap-2">
        <input type="text" id="qr-token-input" placeholder="Masukkan token QR..."
            class="min-w-[240px] flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900/15">
        <button type="button" id="btn-test-qr"
            class="rounded-lg bg-[#071f57] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#102d68] cursor-pointer">
            Buka Link Unduh
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const { API_BASE } = window.AdminStudio;
    document.getElementById('btn-test-qr').addEventListener('click', () => {
        const t = document.getElementById('qr-token-input').value.trim();
        if (!t) return;
        window.open(`${API_BASE}/download/${encodeURIComponent(t)}`, '_blank');
    });
})();
</script>
@endpush
