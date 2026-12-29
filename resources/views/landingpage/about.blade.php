<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Penggunaan — PNB Photobooth</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-page-background flex min-h-screen flex-col overflow-x-hidden text-slate-900 antialiased">
    @include('landingpage.partials.navbar')

    <main class="mx-auto w-full max-w-[1200px] flex-1 space-y-6 px-4 py-7 sm:space-y-8 sm:px-6 sm:py-10">
        <section class="px-1 py-5 text-center sm:py-8">
            <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#92721d] sm:text-sm">PNB Photobooth</p>
            <h1 class="mt-3 text-[clamp(2rem,5vw,3.75rem)] font-extrabold leading-tight tracking-[-0.045em] text-[#10284d]">Panduan Penggunaan</h1>
            <p class="mx-auto mt-3 max-w-3xl text-sm leading-relaxed text-slate-600 sm:text-base">
                Ikuti langkah berikut untuk memilih layout, mengambil foto, mengatur hasil, lalu mengunduhnya melalui QR Code.
            </p>
            <div class="mt-5 flex flex-col justify-center gap-2 sm:flex-row sm:gap-3">
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#071f57] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#102f70] focus:outline-none focus:ring-2 focus:ring-blue-900/30">
                    Mulai sesi foto <span class="ml-2" aria-hidden="true">&rarr;</span>
                </a>
                <a href="{{ route('gallery') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 bg-white/90 px-5 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    Lihat galeri
                </a>
            </div>
        </section>

        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white/90 p-4 shadow-sm sm:space-y-5 sm:rounded-3xl sm:p-6 lg:p-7">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#a17d1d]">Alur sesi</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-[#10284d] sm:text-2xl">Cara menggunakan photobooth</h2>
            </div>

            <ol class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <li class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-extrabold text-[#071f57]">01</span>
                    <h3 class="mt-3 text-sm font-bold text-slate-900 sm:text-base">Mulai dan pilih layout</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">Buka Beranda, tekan tombol kamera <strong>Mulai</strong>, lalu pilih layout Single, Strip, atau Grid sesuai jumlah foto yang diinginkan.</p>
                </li>
                <li class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-sm font-extrabold text-amber-800">02</span>
                    <h3 class="mt-3 text-sm font-bold text-slate-900 sm:text-base">Izinkan kamera dan ambil foto</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">Izinkan akses kamera pada browser. Pilih kamera jika tersedia, atur hitung mundur, lalu ambil foto untuk mengisi semua slot layout. Kamu dapat mengambil ulang foto pada slot yang diperlukan.</p>
                </li>
                <li class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sm font-extrabold text-sky-800">03</span>
                    <h3 class="mt-3 text-sm font-bold text-slate-900 sm:text-base">Atur frame dan background</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">Pilih frame yang cocok dengan layout. Background studio atau gambar dari galeri dapat dipakai; fitur hapus latar AI tersedia untuk memisahkan subjek sebelum hasil dirangkai.</p>
                </li>
                <li class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-50 text-sm font-extrabold text-violet-800">04</span>
                    <h3 class="mt-3 text-sm font-bold text-slate-900 sm:text-base">Periksa dan simpan hasil</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">Periksa preview akhir. Jika setuju hasilnya tampil di Galeri Momen, centang pilihan publikasi galeri; jika tidak, biarkan tetap tidak dicentang. Tekan <strong>Simpan Hasil &amp; Buat 2 QR</strong>.</p>
                </li>
                <li class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-sm font-extrabold text-emerald-800">05</span>
                    <h3 class="mt-3 text-sm font-bold text-slate-900 sm:text-base">Pindai QR untuk mengunduh</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">Pindai QR Unduh Langsung untuk mengambil file dari server, atau QR Google Drive jika backup berhasil. Simpan salinan ke perangkat sebelum masa akses berakhir.</p>
                </li>
            </ol>
        </section>

        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white/90 p-4 shadow-sm sm:space-y-5 sm:rounded-3xl sm:p-6 lg:p-7">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#a17d1d]">Penyimpanan dan akses</p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-[#10284d] sm:text-2xl">Berapa lama foto tersedia?</h2>
            </div>

            <div class="grid gap-3 md:grid-cols-3 sm:gap-4">
                <article class="rounded-2xl border border-blue-100 bg-blue-50/70 p-4 sm:p-5">
                    <h3 class="text-sm font-bold text-[#071f57] sm:text-base">Unduh langsung</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-700 sm:text-sm">QR unduh langsung menggunakan token yang berlaku selama <strong>24 jam</strong>. Setelah token kedaluwarsa, tautan server tidak bisa dipakai lagi.</p>
                </article>
                <article class="rounded-2xl border border-amber-100 bg-amber-50/70 p-4 sm:p-5">
                    <h3 class="text-sm font-bold text-amber-900 sm:text-base">File di server</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-700 sm:text-sm">File lokal dijadwalkan untuk dihapus setelah berusia <strong>2 minggu</strong>. Riwayat sesi tetap tersimpan, tetapi file yang sudah dihapus tidak dapat diunduh dari server.</p>
                </article>
                <article class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4 sm:p-5">
                    <h3 class="text-sm font-bold text-emerald-900 sm:text-base">Backup Google Drive</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-700 sm:text-sm">Jika upload Drive berhasil, salinan disimpan di folder tanggal dan dijadwalkan dihapus setelah berusia <strong>1 bulan</strong>. Folder tanggalnya tidak ikut dihapus.</p>
                </article>
            </div>

            <p class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs leading-relaxed text-slate-600 sm:text-sm">
                Penghapusan terjadwal memerlukan scheduler server yang aktif. Jika backup Drive gagal atau scheduler berhenti, file Drive mungkin belum tersimpan atau penghapusannya tertunda.
            </p>
        </section>

        <section class="grid gap-3 md:grid-cols-2 sm:gap-4">
            <article class="rounded-2xl border border-slate-200 bg-white/90 p-4 shadow-sm sm:rounded-3xl sm:p-6">
                <h2 class="text-base font-extrabold text-[#10284d] sm:text-lg">Privasi Galeri</h2>
                <p class="mt-2 text-xs leading-relaxed text-slate-600 sm:text-sm">Foto tidak ditampilkan di Galeri Momen kecuali pilihan publikasi galeri dicentang saat menyimpan hasil. Foto yang tidak dibagikan tetap dapat diakses melalui tautan unduhan selama masa berlakunya.</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white/90 p-4 shadow-sm sm:rounded-3xl sm:p-6">
                <h2 class="text-base font-extrabold text-[#10284d] sm:text-lg">Agar sesi berjalan lancar</h2>
                <ul class="mt-2 list-inside list-disc space-y-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                    <li>Gunakan browser yang mengizinkan akses kamera dan pilih kamera yang benar.</li>
                    <li>Pastikan pencahayaan cukup dan koneksi internet stabil, terutama untuk fitur AI.</li>
                    <li>Unduh atau simpan foto sebelum QR server kedaluwarsa dan file dibersihkan otomatis.</li>
                </ul>
            </article>
        </section>

    </main>

    @include('landingpage.partials.footer')
</body>
</html>
