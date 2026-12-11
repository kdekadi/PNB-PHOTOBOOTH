@extends('admin.layouts.app')

@section('title', 'Unduhan QR')
@section('page-title', 'Unduhan QR')
@section('page-subtitle', 'Kebijakan retensi file dan uji tautan unduh QR.')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="text-xs font-medium text-slate-500">Masa Berlaku QR</div>
        <div class="text-xl font-semibold text-slate-900 mt-1">24 Jam</div>
        <p class="text-xs text-slate-500 mt-1">Token QR melewati <code class="bg-slate-100 px-1 rounded">expires_at</code> ditolak (410).</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="text-xs font-medium text-slate-500">Penyimpanan Lokal</div>
        <div class="text-xl font-semibold text-slate-900 mt-1">2 Minggu</div>
        <p class="text-xs text-slate-500 mt-1">File fisik dibersihkan scheduler, riwayat database tetap disimpan.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="text-xs font-medium text-slate-500">Backup Google Drive</div>
        <div class="text-xl font-semibold text-slate-900 mt-1">1 Bulan</div>
        <p class="text-xs text-slate-500 mt-1">File di Google Drive dibersihkan setelah 1 bulan tanpa menghapus DB.</p>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-5 space-y-3">
    <h2 class="font-semibold text-sm text-slate-900">Uji Link Unduh QR (<code class="text-xs font-mono bg-slate-100 px-1.5 py-0.5 rounded">GET /api/download/{token}</code>)</h2>
    <div class="flex flex-wrap gap-2">
        <input type="text" id="qr-token-input" placeholder="Masukkan token QR..."
            class="flex-1 min-w-[240px] border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
        <button type="button" id="btn-test-qr"
            class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-sm font-medium transition cursor-pointer">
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
