<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang — PNB Photobooth</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc] text-slate-900 min-h-screen flex flex-col antialiased">

    @include('landingpage.partials.navbar')

    <main class="flex-1 max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-8 space-y-6">
        {{-- Banner Header --}}
        <section class="rounded-3xl bg-gradient-to-r from-[#eef3fc] via-[#e8effb] to-[#dce7f8] border border-blue-100 p-6 sm:p-10 space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#0a1e5e] text-white text-[10px] font-bold tracking-wider uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span>Tentang Aplikasi &amp; Studio</span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-black text-[#0a1e5e] tracking-tight">
                PNB Photobooth — Politeknik Negeri Bali
            </h1>

            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                Aplikasi photobooth berbasis web yang memadukan penghapusan latar belakang otomatis (AI), pemilihan frame dan virtual background, penyimpanan hasil terkelola dengan token sesi, dua opsi QR code (unduh langsung dari server dan tautan Google Drive), serta galeri publik berbasis persetujuan pengunjung.
            </p>

            <div class="flex flex-wrap gap-3 pt-1">
                <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl bg-[#0a1e5e] hover:bg-blue-950 text-white text-xs sm:text-sm font-bold transition">
                    Mulai Sesi Foto &rarr;
                </a>
                <a href="{{ route('gallery') }}" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs sm:text-sm font-bold transition">
                    Buka Galeri Foto
                </a>
            </div>
        </section>

        {{-- Fitur Utama --}}
        <section class="grid md:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 space-y-2">
                <span class="inline-block px-2.5 py-0.5 rounded bg-blue-50 text-[#0a1e5e] text-[10px] font-extrabold uppercase">01 &bull; AI Segmentasi</span>
                <h2 class="text-base font-bold text-slate-900">Hapus Latar Otomatis</h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Foto diproses melalui layanan segmentasi AI untuk menghasilkan potongan subjek berlatar transparan yang siap dipadukan dengan frame maupun virtual background.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 space-y-2">
                <span class="inline-block px-2.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-extrabold uppercase">02 &bull; Akses Cepat</span>
                <h2 class="text-base font-bold text-slate-900">2 QR Code Unduhan</h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Setelah hasil akhir disimpan, pengunjung mendapat QR code untuk mengunduh langsung dari server Laravel serta QR code tautan file di Google Drive selama masa berlaku sesi aktif.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 space-y-2">
                <span class="inline-block px-2.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase">03 &bull; Privasi Terjaga</span>
                <h2 class="text-base font-bold text-slate-900">Galeri dengan Opt-In</h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Foto pengunjung hanya muncul di galeri publik web apabila opsi persetujuan diaktifkan saat menyimpan hasil akhir, sehingga privasi sesi tetap terlindungi.
                </p>
            </div>
        </section>

        {{-- Panduan Singkat Penggunaan --}}
        <section class="bg-white rounded-2xl border border-slate-200/90 p-6 space-y-4">
            <h2 class="text-lg font-extrabold text-slate-900">Alur Penggunaan Booth</h2>
            <ol class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs sm:text-sm">
                <li class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1">
                    <div class="font-extrabold text-[#0a1e5e]">Langkah 1</div>
                    <div class="font-bold text-slate-800">Pilih Frame</div>
                    <p class="text-slate-500 text-xs">Tentukan tata letak dan jumlah slot foto yang diinginkan.</p>
                </li>
                <li class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1">
                    <div class="font-extrabold text-[#0a1e5e]">Langkah 2</div>
                    <div class="font-bold text-slate-800">Ambil Foto &amp; AI</div>
                    <p class="text-slate-500 text-xs">Atur jeda hitung mundur dan pilih virtual background sebelum memotret.</p>
                </li>
                <li class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1">
                    <div class="font-extrabold text-[#0a1e5e]">Langkah 3</div>
                    <div class="font-bold text-slate-800">Simpan Hasil</div>
                    <p class="text-slate-500 text-xs">Periksa komposisi akhir dan pilih apakah foto ingin tampil di galeri.</p>
                </li>
                <li class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1">
                    <div class="font-extrabold text-[#0a1e5e]">Langkah 4</div>
                    <div class="font-bold text-slate-800">Scan 2 QR Code</div>
                    <p class="text-slate-500 text-xs">Pindai QR unduh langsung atau QR Google Drive memakai HP.</p>
                </li>
            </ol>
        </section>
    </main>

    @include('landingpage.partials.footer')

</body>
</html>