# Catatan pemulihan setelah pull

Tanggal: 22 Desember 2026

## Kondisi awal

Setelah pull GitHub untuk menyiapkan unggah Google Drive, implementasi lokal integrasi layanan AI v2 tertimpa. Riwayat Git lokal masih menyimpan snapshot perubahan tersebut pada `stash@{0}` (WIP dari `0939c54 optimisasi query`). Branch yang sedang digunakan adalah `main` pada commit `34113f6 buat backup ke gdrive`.

## Perbaikan yang dipulihkan

- Endpoint Laravel meneruskan foto ke FastAPI AI v2 melalui `POST /process`, mengambil waktu dari header `X-Processing-Time`, dan mencoba ulang dua kali jika koneksi gagal.
- Ditambahkan `GET /api/health/ai` dengan timeout 3 detik dan batas 30 permintaan per menit.
- Halaman photobooth menampilkan status koneksi, memperbaruinya saat jaringan berubah dan setiap 30 detik, serta menyediakan tombol untuk mengulang pemrosesan AI yang gagal.
- `.env.example` dan README menjelaskan konfigurasi `AI_SERVICE_URL` serta kontrak endpoint layanan AI.

## Verifikasi dan konfigurasi

PHP 8.4.13, Composer 2.8.11, dan Laravel Boost 2.11.1 tersedia di lingkungan. Perintah `php artisan boost:install --no-interaction` dijalankan; panduan `AGENTS.md` tidak berubah. Git tidak dapat mengubah indeks repo (`.git/index.lock: Permission denied`), sehingga perubahan dipulihkan langsung ke file kerja. Snapshot stash asli tetap dipertahankan.

Pastikan layanan AI v2 berjalan dan nilai `AI_SERVICE_URL` pada `.env` mengarah ke host yang dapat dijangkau Laravel. Pemeriksaan otomatis dan uji end-to-end belum dijalankan.

## Perbaikan QR unduhan dan status Google Drive

Tangkapan layar menunjukkan QR server mengarah ke `127.0.0.1`, yang tidak bisa dipakai ponsel untuk mengakses komputer server, serta QR Drive kosong. URL QR server sekarang memakai `PHOTOBOOTH_PUBLIC_URL`; isi nilai ini dengan alamat host Laravel yang dapat dijangkau ponsel, misalnya alamat IP LAN komputer dan port server. Respons penyimpanan juga menyertakan pesan status Google Drive: konfigurasi belum lengkap atau upload gagal. Lengkapi `GOOGLE_DRIVE_FOLDER_ID`, `GOOGLE_OAUTH_CLIENT_ID`, `GOOGLE_OAUTH_CLIENT_SECRET`, dan `GOOGLE_OAUTH_REFRESH_TOKEN` sesuai kredensial milik proyek.

File yang diubah untuk tindak lanjut ini: `config/app.php`, `app/Http/Controllers/Api/PhotoController.php`, `resources/views/landingpage/booth.blade.php`, `.env.example`, dan `README.md`. Nilai `.env` lokal tidak diubah. Setelah mengubah environment, jalankan `php artisan config:clear` bila config cache aktif. Diff whitespace diperiksa; tes end-to-end belum dijalankan.

## Pemisahan peningkatan kualitas dan GFPGAN

Tanggal: 24 Desember 2026

- Panel hapus background dipisahkan dari panel kualitas foto. Panel kualitas memuat peningkatan resolusi di browser dan tombol perbaikan wajah GFPGAN.
- Slider kekuatan GFPGAN bernilai 10–100%, langkah 5%, dengan nilai awal 40% agar penghalusan wajah bisa dibuat lebih ringan.
- Laravel menyediakan `POST /api/photos/enhance-face` dan meneruskan foto ke `POST /enhance-face` pada layanan di `AI_SERVICE_URL` (contoh lokal: `http://localhost:8001`).
- Kontrak yang saat ini diasumsikan: layanan menerima multipart field `file` dan angka `strength` antara 0 dan 1, lalu mengembalikan gambar hasil. Sesuaikan proxy Laravel jika kontrak FastAPI berbeda.
- Perubahan terkait berada di `routes/api.php`, `app/Http/Controllers/Api/PhotoController.php`, dan `resources/views/landingpage/booth.blade.php`. Diff whitespace diperiksa; tes dan panggilan ke layanan AI belum dijalankan.
