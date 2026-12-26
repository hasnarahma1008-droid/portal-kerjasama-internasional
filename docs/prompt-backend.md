# Prompt Backend — Migration, Auth, RBAC, CRUD Admin & Test (Tugas 9)

Prompt terstruktur yang digunakan untuk membangun backend **Portal Kerja Sama dan Internasional (Project 29)** menggunakan Laravel 13, MySQL (lokal), kompatibilitas PostgreSQL (Supabase), dan Supabase Storage.

---

## Prompt yang Digunakan

> Berdasarkan `docs/PRD.md` dan `AGENTS.md`, bangun seluruh layer backend Portal Kerja Sama dan Internasional dengan Laravel 13:
>
> 1. **Migrations & Models** (kompatibel MySQL & PostgreSQL, tanpa `enum` spesifik engine):
>    - Tambahkan kolom `role` (`admin` / `editor`) pada tabel `users`.
>    - Buat migration & model `agreements` (Daftar MoU), `exchange_programs` (Program Pertukaran, FK nullable ke `agreements`), `posts` (Berita & Pengumuman), `study_programs`, `facilities`, dan `site_settings`.
>    - Terapkan slug unik otomatis melalui trait/helper `SlugHelper`.
> 2. **Seeder (`DatabaseSeeder`)**:
>    - Seed 1 akun `admin` dan 1 akun `editor` (kredensial contoh untuk pengujian lokal; password wajib diubah saat produksi).
>    - Seed pengaturan situs (`site_settings`), 6 program studi, 6 fasilitas, 8 berita/pengumuman, 10 MoU realistis (domestik & internasional dengan status bervariasi), dan 6 program pertukaran.
> 3. **Autentikasi & RBAC**:
>    - Bangun login/logout berbasis session dengan proteksi CSRF dan validasi server-side.
>    - Buat middleware `EnsureRole` yang mengembalikan HTTP `403` jika role tidak sesuai.
>    - Terapkan `role:admin,editor` pada dashboard, `/admin/agreements`, `/admin/exchange-programs`, dan `/admin/posts`.
>    - Terapkan `role:admin` pada `/admin/users`, `/admin/settings`, `/admin/study-programs`, dan `/admin/facilities`.
> 4. **CRUD Admin & Upload Media**:
>    - Buat controller dan Blade views admin lengkap untuk seluruh modul dengan pencarian, filter, paginasi, validasi Bahasa Indonesia, pesan flash, dan konfirmasi hapus via Alpine.js.
>    - Buat helper penyimpanan media yang menggunakan disk `config('filesystems.media_disk', 'public')` sehingga bisa langsung memakai disk `supabase` (S3-compatible) saat deploy ke Vercel + Supabase.
> 5. **Feature Tests (`php artisan test`)**:
>    - Tulis minimal 5 feature test mencakup: akses halaman publik & filter MoU/pertukaran, slug unik/detail publik, autentikasi admin/editor, CRUD MoU oleh editor/admin + validasi server, serta bukti bahwa `editor` ditolak `403` saat mengakses manajemen pengguna dan pengaturan situs.
