# Naskah Video Simulasi YouTube (5–8 Menit) & Persiapan Tanya Jawab

**Nama**: Hasna Rahma (`C030325123`) — Project **29**  
**Topik**: Portal Kerja Sama dan Internasional (*Daftar MoU dan Program Pertukaran*)  
**Status Video YouTube**: `Unlisted` atau `Public`, durasi **5–8 menit**

---

## Timeline Rekaman Video (Target ~6 Menit 30 Detik)

### 00:00 – 00:45 | Pembukaan & Identitas Proyek
> "Assalamualaikum / Halo semuanya. Saya **Hasna Rahma**, NIM **C030325123**, nomor absen **29**, Program Studi Teknik Informatika Semester III. Pada video ini saya mendemonstrasikan proyek UAS Praktik Web yaitu **Portal Kerja Sama dan Internasional**, dengan modul khusus **Daftar MoU** dan **Program Pertukaran**, menggunakan stack **Laravel 13, Blade, Tailwind CSS, Alpine.js**, MySQL lokal, lalu **PostgreSQL Supabase** dan **Vercel** untuk versi online."

*(Tampilkan halaman Beranda `/` secara penuh.)*

### 00:45 – 01:30 | Alur Dokumen & Desain Google Stitch
- Tunjukkan `docs/PRD.md`, `AGENTS.md`, dan folder `docs/prompt-*.md`.
- Tunjukkan proyek **Google Stitch** & folder `design/` beserta `design/REVISION_LOG.md` (jelaskan 2 kali revisi yang dilakukan: *Revisi 1* pada kartu & legenda status Daftar MoU, *Revisi 2* pada kontras CTA Hero, statistik melayang, dan badge tenggat).

### 01:30 – 02:45 | Demo Halaman Publik & Modul Khusus
- Gulir **Beranda** (`/`): Hero + 4 statistik dinamis, Sambutan Pimpinan, Visi-Misi, MoU Terbaru, Program Pertukaran Terbuka, Berita, Pengumuman, Program Studi, Fasilitas, dan Footer.
- Buka **Daftar MoU** (`/mou`): demonstrasikan pencarian kata kunci, filter jenis (`MoU`/`MoA`/`IA`), status (`Aktif`/`Akan Berakhir`/`Berakhir`), negara (`Malaysia`), paginasi, lalu klik **Lihat Detail** (`/mou/{slug}`) dan tunjukkan program pertukaran terkait.
- Buka **Program Pertukaran** (`/pertukaran`): demonstrasikan filter `Inbound`/`Outbound`, status `Dibuka`, lalu buka halaman detail (`/pertukaran/{slug}`) dan klik tautan dokumen MoU dasarnya.
- Tunjukkan sekilas `/berita`, `/pengumuman`, `/profil`, `/program-studi`, `/fasilitas`, serta tampilan responsif mobile **360 px** (menu hamburger Alpine.js).

### 02:45 – 04:15 | Demo Login, RBAC (Admin vs Editor) & CRUD Admin
- Coba akses `/admin` tanpa login → diarahkan ke `/login`.
- Login sebagai **Editor** (`editor@kui.ac.id`):
  - Tunjukkan menu yang tersedia: Dashboard, Daftar MoU, Program Pertukaran, Berita & Pengumuman.
  - Tambah 1 data MoU contoh (tunjukkan validasi server jika kolom kosong, lalu simpan hingga muncul slug unik).
  - **Penting**: Akses langsung `/admin/users` → tunjukkan halaman **403 Akses Ditolak** (bukti RBAC server-side).
- Logout, lalu login sebagai **Admin** (`admin@kui.ac.id`):
  - Tunjukkan menu penuh: Program Studi, Fasilitas, Pengaturan Situs, dan Manajemen Pengguna.
  - Tunjukkan halaman `/admin/users` berhasil terbuka dan data MoU tadi dapat diedit/dihapus.

### 04:15 – 05:30 | Penjelasan Kode, Pengujian & Database
- Tunjukkan sebentar di IDE:
  - `routes/web.php` (pemisahan grup middleware `role:admin,editor` vs `role:admin`).
  - `app/Http/Middleware/EnsureRole.php` (`abort(403, ...)`).
  - `app/Support/SlugHelper.php` (slug unik otomatis).
  - `app/Support/MediaStorage.php` (pergantian mulus disk `public` ↔ `supabase`).
- Tunjukkan hasil **`php artisan test`** → **10 passed (64 assertions)**.
- Tunjukkan tabel di **Supabase Table Editor** (Data API nonaktif) dan bucket **Supabase Storage**.

### 05:30 – 06:30 | Demo Versi Online (Vercel) & Penutup
- Buka URL Vercel di browser, tunjukkan portal publik dan login admin berjalan online.
- Tutup dengan terima kasih dan ringkasan bahwa seluruh fitur wajib dan modul khusus Project 29 telah berjalan.

---

## Prediksi Pertanyaan Penguji & Jawaban Singkat

1. **Bagaimana mencegah `editor` membuka halaman manajemen pengguna?**
   > Melalui middleware server-side `EnsureRole` (`role:admin`) pada grup route `/admin/users`, `/admin/settings`, `/admin/study-programs`, dan `/admin/facilities` di `routes/web.php`. Jika role bukan `admin`, server memanggil `abort(403)`. Ini dibuktikan di `tests/Feature/PortalTest.php`.
2. **Kenapa migration tidak memakai tipe `enum`?**
   > Agar skema database kompatibel di **MySQL lokal** maupun **PostgreSQL Supabase** tanpa error perbedaan syntax `enum`. Validasi nilai dilakukan di server menggunakan `Rule::in([...])`.
3. **Bagaimana slug unik bekerja jika dua MoU memiliki judul sama?**
   > `App\Support\SlugHelper::unique()` mengubah judul dengan `Str::slug()`, mengecek keberadaan di tabel terkait, lalu menambahkan akhiran `-2`, `-3`, dst. sampai unik (mengabaikan ID sendiri saat update).
4. **Bagaimana perpindahan unggahan gambar ke Supabase Storage?**
   > `App\Support\MediaStorage` membaca `config('filesystems.media_disk')`. Di lokal memakai disk `public` (`storage/app/public`), sedangkan di Vercel/produksi cukup ubah `MEDIA_DISK=supabase` yang memakai driver S3-compatible Supabase Storage (`league/flysystem-aws-s3-v3`).
5. **Apa saja peran agen AI dan perbaikan apa yang kamu lakukan?**
   > Google Stitch digunakan untuk desain UI dengan 2 kali revisi (legenda status & bidang kerja sama pada kartu MoU; kontras CTA hero & badge tenggat pada beranda). Antigravity IDE/OpenCode membantu menyusun kode berdasarkan `docs/PRD.md` dan `AGENTS.md`, lalu setiap fitur diverifikasi menggunakan feature test (`php artisan test`).
