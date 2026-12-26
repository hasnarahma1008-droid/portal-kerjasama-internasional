# AGENTS.md — Panduan Kerja Agen AI (Project 29)

Dokumen ini menjadi acuan bagi Google Antigravity IDE, OpenCode, maupun asisten AI lain dalam membangun **Portal Kerja Sama dan Internasional (Project 29)**.

## Konteks Proyek
- **Nama Aplikasi**: Portal Kerja Sama dan Internasional (Kantor Urusan Internasional & Kerja Sama)
- **Mahasiswa**: Hasna Rahma (`C030325123`), No Absen **29**
- **Modul Khusus**: Daftar MoU (`agreements`) dan Program Pertukaran (`exchange_programs`)
- **Stack Wajib**: Laravel 13, Blade, Tailwind CSS v4, Alpine.js, MySQL (lokal), PostgreSQL (Supabase), Vercel

## Aturan Arsitektur & Kode
1. **Patuhi `docs/PRD.md`** sebagai sumber kebenaran utama untuk fitur, hak akses, nama tabel, dan rute.
2. **Keamanan & RBAC**:
   - Gunakan middleware `EnsureRole` (`role:admin`, `role:admin,editor`) di sisi server.
   - `admin`: semua modul termasuk `/admin/users`, `/admin/settings`, `/admin/study-programs`, `/admin/facilities`.
   - `editor`: hanya `/admin` (dashboard), `/admin/posts`, `/admin/agreements`, `/admin/exchange-programs`. Wajib mengembalikan HTTP `403` pada rute khusus admin.
3. **Database Lintas-Engine (MySQL & PostgreSQL)**:
   - Gunakan `string` (bukan `enum` spesifik MySQL) di migration agar migrasi ke PostgreSQL Supabase berjalan mulus tanpa error tipe enum.
   - Hindari query raw SQL yang bergantung pada syntax khusus MySQL (seperti `REGEXP`, `DATE_FORMAT`, atau `IFNULL`); gunakan Query Builder / Eloquent standar.
4. **Slug Unik & Validasi**:
   - Setiap resource publik (`agreements`, `exchange_programs`, `posts`, `study_programs`, `facilities`) wajib memakai slug unik otomatis dan validasi server-side Bahasa Indonesia.
5. **Unggahan Gambar / Berkas**:
   - Simpan file melalui `config('filesystems.media_disk', 'public')` menggunakan helper `App\Support\MediaUrl` agar mulus berpindah dari disk lokal `public` ke disk S3-compatible **Supabase Storage** di production.
   - Validasi tipe MIME dan ukuran maksimal file di server.
6. **Frontend & Responsivitas**:
   - Gunakan Blade layout + komponen reusable, Tailwind CSS, dan Alpine.js (menu mobile, modal konfirmasi hapus, filter ringan).
   - Pastikan tidak ada horizontal overflow pada lebar `360 px` maupun `1366 px`.
   - Gunakan palet visual sesuai hasil desain Google Stitch (`design/`): biru akademik dalam (`#0B2545`), biru aksen (`#1D4ED8`), aksen emas/amber hangat (`#D97706`), latar bersih (`#F8FAFC` / `#FFFFFF`), tipografi modern (`Plus Jakarta Sans` + `Inter`).
7. **Testing**:
   - Pertahankan minimal 5 Feature Test (`tests/Feature/`) dan pastikan selalu lulus via `php artisan test`.
   - Wajib ada test yang membuktikan role `editor` mendapat status `403` saat mengakses manajemen pengguna.
8. **Kerahasiaan**:
   - Jangan pernah commit `.env`, API key, token Supabase, atau kredensial nyata ke Git.
   - Perbarui `.env.example` jika menambah variabel lingkungan baru.

## Perintah Penting
- `php artisan migrate:fresh --seed` — Reset dan isi ulang database dengan data contoh.
- `php artisan test` — Jalankan suite pengujian otomatis.
- `npm run build` — Kompilasi asset Tailwind CSS & Alpine.js untuk produksi.
- `php artisan serve` — Jalankan server pengembangan lokal.
