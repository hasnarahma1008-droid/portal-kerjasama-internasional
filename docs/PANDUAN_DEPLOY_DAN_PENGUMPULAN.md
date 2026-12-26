# Panduan Deploy, Migrasi Supabase, & Bukti Pengumpulan UAS (Project 29)

**Mahasiswa**: Hasna Rahma (`C030325123`) — No. Absen **29**  
**Topik**: Portal Kerja Sama dan Internasional (*Daftar MoU dan Program Pertukaran*)

Dokumen ini merangkum langkah-langkah akhir yang memerlukan akun pribadi mahasiswa (Google Stitch, OpenCode, Supabase, GitHub, Vercel, dan YouTube).

---

## 1. Menjalankan Proyek Secara Lokal (MySQL Laragon / XAMPP)

1. Nyalakan **MySQL** di Laragon atau XAMPP.
2. Buat database kosong bernama `portal_kui`.
3. Perbarui `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portal_kui
   DB_USERNAME=root
   DB_PASSWORD=
   MEDIA_DISK=public
   ```
4. Jalankan perintah berikut:
   ```powershell
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm run build
   php artisan test
   php artisan serve
   ```
5. Akun uji lokal (wajib ganti password saat produksi / kirim terpisah ke dosen):
   - **Admin**: `admin@kui.ac.id` / `AdminKUI2026!`
   - **Editor**: `editor@kui.ac.id` / `EditorKUI2026!`

---

## 2. Migrasi ke PostgreSQL Supabase & Supabase Storage (Tugas 10 & 11)

1. Buat akun & proyek baru di [Supabase](https://supabase.com).
2. **Nonaktifkan Data API** sesuai ketentuan soal (*Project Settings → API → Data API → Disabled*) dan ambil tangkapan layar dashboard.
3. Buat **Storage Bucket** publik bernama `kui-media` (*Storage → New bucket → Public*).
4. Buat **S3 Access Key** di *Storage → Settings → S3 Access Keys*.
5. Adapter S3 (`league/flysystem-aws-s3-v3`) sudah terpasang. Jika perlu memasang ulang:
   ```powershell
   composer require league/flysystem-aws-s3-v3
   ```
6. Sementara arahkan `.env` lokal ke **PostgreSQL Supabase** (Session Pooler port `5432` untuk migrate):
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=postgres.<PROJECT_REF>
   DB_PASSWORD=<PASSWORD_DB_ANDA>
   DB_SSLMODE=require
   ```
7. Jalankan migrasi & seed:
   ```powershell
   php artisan migrate --seed
   ```
8. Ambil tangkapan layar output `php artisan migrate --seed` dan halaman **Table Editor** Supabase yang menampilkan `users`, `agreements`, `exchange_programs`, `posts`, `study_programs`, `facilities`, `site_settings`.

---

## 3. Push ke GitHub & Deploy ke Vercel (Tugas 12)

> **PENTING**: Pastikan `.env`, API key, dan password **tidak pernah** diunggah ke GitHub. Berkas `.gitignore` sudah mengecualikan `.env`.

1. Buat repositori publik baru di GitHub, lalu hubungkan dan push:
   ```powershell
   git remote add origin https://github.com/<USERNAME>/portal-kerjasama-internasional.git
   git push -u origin main
   ```
2. Build asset terlebih dahulu (`npm run build`) dan pastikan folder `public/build` ter-commit atau di-build saat deploy.
3. Buka [Vercel](https://vercel.com) → **Add New Project** → impor repositori GitHub.
4. Konfigurasi **Environment Variables** di Vercel:
   - `APP_NAME`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY=<isi dari .env>`, `APP_URL=https://<nama-proyek>.vercel.app`
   - `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT=6543` (Transaction Pooler), `DB_DATABASE=postgres`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`
   - `SESSION_DRIVER=cookie`, `CACHE_STORE=array`, `LOG_CHANNEL=stderr`
   - `MEDIA_DISK=supabase`, `SUPABASE_S3_KEY`, `SUPABASE_S3_SECRET`, `SUPABASE_S3_REGION`, `SUPABASE_S3_BUCKET=kui-media`, `SUPABASE_S3_ENDPOINT`, `SUPABASE_PUBLIC_URL`
5. Setelah deploy selesai, uji semua halaman publik (`/`, `/mou`, `/pertukaran`, `/berita`, `/pengumuman`, `/profil`, `/program-studi`, `/fasilitas`) serta login admin (`/login` → `/admin`).

---

## 4. Checklist 12 Bukti Wajib & Laporan Akhir

| No | Tugas | Bukti yang Sudah Ada / Perlu Diambil |
|---|---|---|
| 1 | PRD Portal | `docs/PRD.md` |
| 2 | AGENTS.md & prompt desain | `AGENTS.md`, `docs/prompt-desain.md` |
| 3 | Akun Google Stitch | Screenshot halaman proyek Stitch (`Portal Kerja Sama dan Internasional (Project 29)`) |
| 4 | Eksekusi & revisi 2x di Stitch | Screenshot layar di Stitch + `design/REVISION_LOG.md` |
| 5 | API key Stitch | Screenshot API Key (disamarkan!) |
| 6 | MCP Stitch & ekspor `design/` | Proyek `projects/3499394226551177406` + 5 HTML di `design/` |
| 7 | OpenCode & Laravel 13 + Git | `docs/opencode-version.txt` (`1.19.6`) + screenshot + repo Git |
| 8 | Prompt frontend & halaman publik | `docs/prompt-frontend.md` + screenshot desktop (`1366px`) & mobile (`360px`) |
| 9 | Prompt backend, CRUD & test | `docs/prompt-backend.md` + `docs/output-test.txt` (`10 passed, 64 assertions`) |
| 10 | Akun & proyek Supabase | Screenshot dashboard dengan Data API nonaktif |
| 11 | Migrasi PostgreSQL & Storage | `league/flysystem-aws-s3-v3` + `.env.supabase.example` + screenshot Table Editor & `migrate --seed` |
| 12 | Deploy Vercel | `api/index.php`, `vercel.json`, `.vercelignore` + URL Vercel, tautan GitHub, akun admin uji |

**Berkas Laporan & Pendukung**:
- `libraries.txt` — daftar pustaka & versi dependensi
- `docs/LAPORAN_UAS_WEB_Hasna_Rahma_C030325123.html` — buka di browser → **Print → Save as PDF** menjadi `Laporan_UAS_WEB_Hasna_Rahma_C030325123.pdf`
- `docs/SKRIP_VIDEO_DEMO_5_8_MENIT.md` — naskah demo YouTube (5–8 menit) & prediksi tanya jawab penguji
- Video simulasi YouTube (durasi 5–8 menit, `unlisted` atau `public`)
