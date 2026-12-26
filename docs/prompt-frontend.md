# Prompt Frontend — Implementasi Halaman Publik (Tugas 8)

Prompt terstruktur yang digunakan untuk membangun halaman publik **Portal Kerja Sama dan Internasional (Project 29)** dengan Laravel 13, Blade, Tailwind CSS, dan Alpine.js mengacu pada `docs/PRD.md` dan hasil ekspor Google Stitch di folder `design/`.

---

## Prompt yang Digunakan

> Berdasarkan `docs/PRD.md`, `AGENTS.md`, dan referensi desain di folder `design/`, bangun seluruh halaman publik Portal Kerja Sama dan Internasional menggunakan Laravel 13 Blade, Tailwind CSS, dan Alpine.js:
>
> 1. Buat layout utama `resources/views/layouts/app.blade.php` dengan navbar responsif (hamburger Alpine.js pada mobile `360px`), tautan ke Beranda, Profil, Daftar MoU, Program Pertukaran, Berita, Pengumuman, Program Studi, Fasilitas, dan tombol Login Admin. Tambahkan footer institusi dinamis dari `site_settings`.
> 2. Gunakan palet warna konsisten dengan desain Stitch: deep navy `#0B2545`, royal blue `#1D4ED8`, amber `#D97706`, slate-50 `#F8FAFC`, tipografi Plus Jakarta Sans & Inter.
> 3. Bangun komponen Blade reusable untuk kartu MoU (`agreement-card`), kartu Program Pertukaran (`exchange-card`), kartu Berita (`post-card`), badge status (`status-badge`), dan empty state.
> 4. Bangun halaman publik lengkap:
>    - `/` — Beranda (hero + statistik dinamis, sambutan pimpinan, visi-misi, MoU terbaru, program pertukaran terbuka, berita & pengumuman, program studi, fasilitas).
>    - `/mou` dan `/mou/{slug}` — Katalog MoU dengan pencarian, filter jenis/status/negara, paginasi, dan halaman detail berisi program pertukaran terkait.
>    - `/pertukaran` dan `/pertukaran/{slug}` — Katalog program pertukaran dengan pencarian, filter arah/jenis/status, paginasi, dan detail persyaratan serta tautan MoU terkait.
>    - `/berita`, `/berita/{slug}`, `/pengumuman`, `/pengumuman/{slug}` — Publikasi dengan pencarian dan paginasi.
>    - `/profil` — Sambutan pimpinan lengkap serta visi dan misi.
>    - `/program-studi`, `/program-studi/{slug}` — Katalog & detail program studi.
>    - `/fasilitas` — Katalog fasilitas pendukung layanan internasional.
> 5. Pastikan tidak ada horizontal overflow pada lebar `360 px` maupun `1366 px`, dan semua teks antarmuka menggunakan Bahasa Indonesia yang baku dan jelas.
