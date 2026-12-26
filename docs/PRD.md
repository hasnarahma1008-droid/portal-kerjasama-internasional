# PRD — Portal Kerja Sama dan Internasional (Project 29)

## 1. Informasi Proyek
- **Mata Kuliah**: Praktik Web (UAS Berbasis Project)
- **Program Studi**: Teknik Informatika — Semester III
- **Dosen Pengampu**: Arifin Noor Asyikin
- **Mahasiswa**: Hasna Rahma (`C030325123`)
- **Nomor Absen / Nomor Project**: 29
- **Institusi**: Kantor Urusan Internasional & Kerja Sama (Unit Kerja Sama dan Internasional)
- **Modul Khusus**: Daftar MoU dan Program Pertukaran (`agreements`, `exchange_programs`)
- **Stack Teknologi**: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL (Supabase), Vercel (deployment online), Supabase Storage (penyimpanan unggahan gambar/berkas).

---

## 2. Latar Belakang & Tujuan
Kantor Urusan Internasional & Kerja Sama membutuhkan portal web resmi yang informatif, kredibel, dan mudah dikelola untuk:
1. Mempublikasikan profil unit, sambutan pimpinan, visi-misi, program studi, fasilitas pendukung, berita, dan pengumuman.
2. Menyediakan katalog publik **Daftar MoU/MoA/IA** (`agreements`) yang dapat dicari serta difilter berdasarkan jenis dokumen, negara, dan status keberlakuan.
3. Menyediakan informasi **Program Pertukaran** (`exchange_programs`) bagi mahasiswa dan dosen (inbound/outbound, short course, joint degree) lengkap dengan jadwal, kuota, persyaratan, dan status pendaftaran.
4. Menyediakan panel admin terproteksi dengan pemisahan hak akses (**RBAC**: `admin` dan `editor`) untuk menjaga akurasi data serta keamanan manajemen pengguna.

---

## 3. Pengguna & Hak Akses (Role-Based Access Control)

| Peran | Deskripsi | Hak Akses |
|---|---|---|
| **Pengunjung (Publik)** | Mahasiswa, dosen, mitra industri/universitas, masyarakat umum | Melihat seluruh halaman publik, mencari & memfilter MoU, program pertukaran, berita, pengumuman, program studi, dan fasilitas (tanpa login). |
| **Editor** (`editor`) | Staf konten / humas KUI | Akses dashboard admin; **CRUD** pada `posts` (Berita & Pengumuman), `agreements` (Daftar MoU), dan `exchange_programs` (Program Pertukaran). **Ditolak (403 Forbidden)** pada manajemen `users`, `site_settings`, `study_programs`, dan `facilities`. |
| **Admin** (`admin`) | Administrator utama KUI | Akses penuh ke **semua modul**: `users`, `site_settings` (hero, sambutan, visi-misi, footer), `study_programs`, `facilities`, `posts`, `agreements`, dan `exchange_programs`. |

> **Catatan keamanan**: Setiap percobaan akses `editor` ke rute manajemen pengguna (`/admin/users*`), pengaturan situs (`/admin/settings*`), program studi (`/admin/study-programs*`), dan fasilitas (`/admin/facilities*`) wajib mengembalikan status HTTP **403 Forbidden** di sisi server (middleware `role:admin`), bukan sekadar menyembunyikan menu.

---

## 4. Fitur Publik (Frontend)
1. **Beranda (`/`)**:
   - **Hero section**: Judul utama, deskripsi singkat, CTA ke Daftar MoU dan Program Pertukaran, gambar kampus/kolaborasi global, serta ringkasan statistik dinamis (jumlah MoU aktif, negara mitra, program pertukaran terbuka, program studi).
   - **Sambutan Pimpinan**: Foto, nama, jabatan, kutipan/pesan sambutan Kepala Kantor Urusan Internasional & Kerja Sama.
   - **Visi & Misi**: Pernyataan visi dan daftar poin misi strategis.
   - **MoU Terbaru / Unggulan** (modul khusus): Kartu 3–4 MoU aktif terbaru dengan negara, jenis, masa berlaku, dan tautan detail.
   - **Program Pertukaran Terbuka** (modul khusus): Kartu program pertukaran berstatus `dibuka`/`segera` lengkap dengan tenggat dan kuota.
   - **Berita & Pengumuman Terbaru**: Ringkasan publikasi terbaru dengan navigasi ke halaman daftar lengkap.
   - **Program Studi**: Highlight program studi unggulan yang mendukung kolaborasi internasional.
   - **Fasilitas**: Ringkasan fasilitas layanan internasional & kampus.
   - **Footer**: Identitas institusi, alamat, email, telepon, jam layanan, tautan cepat, dan hak cipta.
2. **Daftar MoU (`/mou`) & Detail MoU (`/mou/{slug}`)**:
   - Pencarian kata kunci (judul, mitra, nomor dokumen, bidang kerja sama).
   - Filter berdasarkan `document_type` (`MoU`, `MoA`, `IA`), `status` (`aktif`, `akan_berakhir`, `berakhir`), dan `country`.
   - Paginasi server-side (9–12 data per halaman).
   - Halaman detail menampilkan ringkasan, metadata dokumen, tautan berkas/unduhan, dan program pertukaran terkait.
3. **Program Pertukaran (`/pertukaran`) & Detail Program (`/pertukaran/{slug}`)**:
   - Pencarian dan filter berdasarkan `direction` (`inbound`, `outbound`), `program_type`, dan `status` (`dibuka`, `segera`, `ditutup`).
   - Paginasi server-side.
   - Halaman detail menampilkan poster, mitra tujuan, negara, kuota, periode, batas pendaftaran, persyaratan, tautan panduan, serta MoU terkait.
4. **Berita (`/berita`) & Detail Berita (`/berita/{slug}`)**:
   - Daftar berita terpublikasi (`category = berita`, `status = published`) dengan pencarian dan paginasi.
5. **Pengumuman (`/pengumuman`) & Detail Pengumuman (`/pengumuman/{slug}`)**:
   - Daftar pengumuman terpublikasi (`category = pengumuman`, `status = published`) dengan pencarian dan paginasi.
6. **Profil: Visi & Misi (`/profil`)**:
   - Menampilkan sambutan lengkap, visi, misi, dan ringkasan peran KUI.
7. **Program Studi (`/program-studi`) & Detail (`/program-studi/{slug}`)**:
   - Daftar program studi lengkap dengan jenjang, akreditasi, koordinator, dan paginasi/pencarian.
8. **Fasilitas (`/fasilitas`)**:
   - Daftar fasilitas pendukung layanan kerja sama & mobilitas internasional.

---

## 5. Fitur Admin (Backend Panel `/admin`)
1. **Autentikasi (`/login`, `/logout`)**: Login berbasis session Laravel dengan validasi server, proteksi CSRF, dan pesan error ramah pengguna.
2. **Dashboard (`/admin`)**: Ringkasan statistik data (MoU aktif/akan berakhir, program dibuka, total berita & pengumuman, program studi, fasilitas) dan daftar pembaruan terakhir.
3. **Manajemen Daftar MoU (`/admin/agreements`)** — *Admin & Editor*:
   - Create, Read, Update, Delete dengan validasi server.
   - Unggah gambar logo/ilustrasi mitra (opsional) dan dokumen lampiran PDF/tautan eksternal.
   - Pembuatan slug unik otomatis.
   - Pencarian & filter status/jenis + paginasi.
4. **Manajemen Program Pertukaran (`/admin/exchange-programs`)** — *Admin & Editor*:
   - CRUD lengkap dengan relasi opsional ke `agreements`.
   - Unggah poster gambar (opsional), pengaturan kuota, periode, deadline, status, dan persyaratan.
   - Pembuatan slug unik otomatis + validasi server.
5. **Manajemen Berita & Pengumuman (`/admin/posts`)** — *Admin & Editor*:
   - CRUD berita (`berita`) dan pengumuman (`pengumuman`), status `draft` atau `published`.
   - Unggah gambar thumbnail, slug unik otomatis, dan pencatatan `author_id`.
6. **Manajemen Program Studi (`/admin/study-programs`)** — *Khusus Admin (403 untuk Editor)*:
   - CRUD program studi, urutan tampil, jenjang, akreditasi, koordinator, dan unggah gambar.
7. **Manajemen Fasilitas (`/admin/facilities`)** — *Khusus Admin (403 untuk Editor)*:
   - CRUD fasilitas, lokasi, kategori, kapasitas, deskripsi, dan unggah gambar.
8. **Pengaturan Situs (`/admin/settings`)** — *Khusus Admin (403 untuk Editor)*:
   - Mengelola konten hero, sambutan pimpinan (+ foto), visi, misi, informasi kontak, dan footer.
9. **Manajemen Pengguna (`/admin/users`)** — *Khusus Admin (403 untuk Editor)*:
   - CRUD akun `admin` dan `editor`, reset password opsional saat edit, pencegahan menghapus diri sendiri.

---

## 6. Rancangan Basis Data
Selain tabel bawaan Laravel (`users`, `sessions`, `cache`, `jobs`, `password_reset_tokens`), terdapat **6 tabel utama** (melebihi syarat minimal 4 tabel):

1. **`users`** (ditambah kolom `role`: `'admin' | 'editor'`, default `'editor'`)
2. **`agreements`** *(Modul Khusus — Daftar MoU)*
   - `id`, `document_number` (unique), `title`, `slug` (unique), `partner_name`, `country`, `scope` (`nasional`/`internasional`), `document_type` (`MoU`/`MoA`/`IA`), `focus_area`, `signed_date` (nullable), `start_date`, `end_date`, `status` (`aktif`/`akan_berakhir`/`berakhir`), `summary`, `document_url` (nullable), `image_path` (nullable), `created_by` (nullable FK `users.id`), `timestamps`
3. **`exchange_programs`** *(Modul Khusus — Program Pertukaran)*
   - `id`, `agreement_id` (nullable FK `agreements.id` nullOnDelete), `title`, `slug` (unique), `partner_university`, `country`, `direction` (`inbound`/`outbound`), `program_type` (`student_exchange`/`faculty_exchange`/`short_course`/`joint_degree`), `semester_period`, `quota` (integer), `deadline_date` (nullable), `status` (`dibuka`/`segera`/`ditutup`), `excerpt`, `description`, `requirements` (nullable), `registration_url` (nullable), `image_path` (nullable), `created_by` (nullable FK `users.id`), `timestamps`
4. **`posts`** *(Berita & Pengumuman)*
   - `id`, `author_id` (nullable FK `users.id`), `category` (`berita`/`pengumuman`), `title`, `slug` (unique), `excerpt`, `body`, `image_path` (nullable), `status` (`draft`/`published`), `published_at` (nullable), `is_featured` (boolean), `timestamps`
5. **`study_programs`** *(Program Studi)*
   - `id`, `code` (unique), `name`, `slug` (unique), `degree` (`D3`/`D4`/`S1`/`S2`), `accreditation`, `coordinator` (nullable), `excerpt`, `description`, `image_path` (nullable), `is_featured` (boolean), `sort_order` (integer), `timestamps`
6. **`facilities`** *(Fasilitas)*
   - `id`, `name`, `slug` (unique), `category`, `location`, `capacity` (nullable), `description`, `image_path` (nullable), `sort_order` (integer), `timestamps`
7. **`site_settings`** *(Pengaturan Portal: Hero, Sambutan, Visi-Misi, Footer)*
   - `id`, `key` (unique), `value` (text nullable), `group` (string), `timestamps`

---

## 7. Standar Teknis & Non-Fungsional
- **Responsif**: Tampilan rapi, tanpa horizontal overflow, mudah dibaca pada lebar `360 px` (mobile) dan `1366 px` (desktop).
- **Validasi Server-Side**: Seluruh form Create/Update menggunakan validasi Laravel (`$request->validate()` / FormRequest) dengan pesan error Bahasa Indonesia.
- **Slug Unik**: Helper `uniqueSlug()` menjamin keunikan slug pada `agreements`, `exchange_programs`, `posts`, `study_programs`, dan `facilities`.
- **Paginasi**: Semua daftar publik maupun tabel admin menggunakan `paginate()` Laravel dengan query string terjaga (`withQueryString()`).
- **Upload Berkas & Storage**: Abstraction `MediaStorage` mendukung disk lokal (`public`) saat development MySQL dan **Supabase Storage (S3-compatible)** saat production PostgreSQL/Vercel.
- **Pengujian Otomatis**: Minimal 5 feature test menggunakan `php artisan test`, termasuk pengujian otorisasi `editor` ditolak `403` pada manajemen pengguna.
- **Keamanan Repositori**: `.env`, API key, token Supabase, dan password tidak pernah diunggah ke GitHub.

---

## 8. Kriteria Selesai (Definition of Done)
- [ ] `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`, `docs/prompt-frontend.md`, `docs/prompt-backend.md` lengkap.
- [ ] Desain UI dibuat di Google Stitch, direvisi minimal 2 kali, dan diekspor ke `design/`.
- [ ] Proyek Laravel 13 berjalan dengan Blade, Tailwind CSS, Alpine.js, dan repositori Git terinisialisasi.
- [ ] Migration & Seeder mengisi data realistis untuk semua tabel (`users`, `agreements`, `exchange_programs`, `posts`, `study_programs`, `facilities`, `site_settings`).
- [ ] Seluruh halaman publik (beranda + modul khusus MoU & Pertukaran + berita + pengumuman + profil + program studi + fasilitas) berjalan dan responsif pada `360 px` dan `1366 px`.
- [ ] Login, logout, RBAC (`admin` & `editor`), serta CRUD admin berfungsi dengan validasi server & paginasi.
- [ ] `php artisan test` lulus ≥ 5 feature test termasuk uji `403` untuk `editor` pada `/admin/users`.
- [ ] Konfigurasi migrasi PostgreSQL (Supabase), Supabase Storage, dan Vercel siap pakai + terdokumentasi.
