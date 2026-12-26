# Portal Kerja Sama dan Internasional (Project 29)

Proyek Ujian Akhir Semester **Praktik Web (Teknik Informatika — Semester III)**  
Dosen Pengampu: **Arifin Noor Asyikin**  
Mahasiswa: **Hasna Rahma** (`C030325123`) — Nomor Absen / Project **29**

## Modul Khusus Project 29
- **Daftar MoU / MoA / IA** (`agreements`) — pencarian, filter jenis/status/negara, paginasi, slug unik, halaman detail & tautan lampiran.
- **Program Pertukaran Internasional** (`exchange_programs`) — inbound/outbound, skema (`student_exchange`, `faculty_exchange`, `short_course`, `joint_degree`), kuota, tenggat, persyaratan, dan relasi ke dokumen MoU dasar.

## Fitur Dasar Portal
- Hero dengan statistik dinamis
- Sambutan pimpinan
- Visi & misi (halaman `/profil`)
- Berita (`/berita`) & Pengumuman (`/pengumuman`)
- Program studi (`/program-studi`) & Fasilitas (`/fasilitas`)
- Footer institusi dinamis dari `site_settings`
- Panel Admin & RBAC (`/admin`) dengan peran `admin` (akses penuh) dan `editor` (hanya `posts`, `agreements`, `exchange_programs`; ditolak `403` pada manajemen pengguna, pengaturan situs, program studi, dan fasilitas)

## Stack Teknologi
- **Backend**: Laravel 13 (`v13.49.0`), PHP 8.3+
- **Frontend**: Blade, Tailwind CSS v4, Alpine.js, Vite
- **Database**: MySQL (lokal) & PostgreSQL (Supabase untuk produksi)
- **Storage**: Disk lokal `public` (development) & Supabase Storage S3-compatible (production)
- **Deployment**: Vercel (`api/index.php`, `vercel.json`)

## Menjalankan Secara Lokal
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# Atur DB_CONNECTION=mysql di .env (atau sqlite untuk uji cepat)
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan test
php artisan serve
```

## Akun Uji Lokal (Seed)
> Ganti kata sandi sebelum digunakan di produksi dan kirim terpisah saat pengumpulan.
- **Admin**: `admin@kui.ac.id` / `AdminKUI2026!`
- **Editor**: `editor@kui.ac.id` / `EditorKUI2026!`

## Dokumentasi & Bukti Proyek
- [docs/PRD.md](docs/PRD.md) — Product Requirements Document
- [AGENTS.md](AGENTS.md) — Panduan agen AI
- [docs/prompt-desain.md](docs/prompt-desain.md) — Prompt Google Stitch
- [docs/prompt-frontend.md](docs/prompt-frontend.md) — Prompt implementasi frontend
- [docs/prompt-backend.md](docs/prompt-backend.md) — Prompt implementasi backend
- [design/REVISION_LOG.md](design/REVISION_LOG.md) — Log 2x revisi & ekspor HTML dari Google Stitch
- [docs/PANDUAN_DEPLOY_DAN_PENGUMPULAN.md](docs/PANDUAN_DEPLOY_DAN_PENGUMPULAN.md) — Panduan migrasi Supabase, deploy Vercel, & checklist pengumpulan
