# Log Revisi Desain Google Stitch — Project 29

- **Proyek Stitch**: `Portal Kerja Sama dan Internasional (Project 29)`
- **Project ID**: `projects/3499394226551177406`
- **Design System ID**: `assets/26e2c2c7d9fa43c38707da7809251bde`
- **Palette**: Primary Deep Navy `#0B2545`, Secondary Royal Blue `#1D4ED8`, Accent Amber `#D97706`, Surface Slate-50 `#F8FAFC`
- **Tipografi**: `Plus Jakarta Sans` (heading) & `Inter` (body)

## Daftar Layar yang Dihasilkan
| No | Layar | Screen ID | Device | File Ekspor |
|---|---|---|---|---|
| 1 | Beranda Portal (revisi final) | `7003914154914c3cbda2611aba61ecee` (awal: `979a45c4e8274f68bcb7a6010aabde9b`) | Desktop 1366px | `design/beranda-desktop.html` |
| 2 | Daftar MoU & Perjanjian (revisi final) | `647dd7e4fe4f44cab1fd72db99a5cd91` (awal: `e794114a4059435a94c0639b909ff015`) | Desktop 1366px | `design/daftar-mou.html` |
| 3 | Program Pertukaran Internasional | `3e76548ae9934bdeb05d65d6a702efa7` | Desktop 1366px | `design/program-pertukaran.html` |
| 4 | Beranda Portal Mobile | `63d2512c0497492d8f8876e0fbe6c836` | Mobile 360px | `design/beranda-mobile.html` |
| 5 | Panel Admin Dashboard | `f24cbe98d393475693df8f0875e1b2bd` | Desktop 1366px | `design/admin-dashboard.html` |

## Riwayat Revisi (Minimal 2 Kali)

### Revisi 1 — Katalog Daftar MoU (`e794114a4059435a94c0639b909ff015` → `647dd7e4fe4f44cab1fd72db99a5cd91`)
- **Perubahan**:
  - Menambahkan legenda status kode warna yang jelas (`Aktif` hijau emerald, `Akan Berakhir` amber, `Berakhir` rose/slate) di atas grid kartu MoU.
  - Menampilkan tag bidang kerja sama (*focus area*) seperti *Riset Bersama*, *Pertukaran Mahasiswa*, dan *Magang Internasional*.
  - Menambahkan ikon tautan dokumen di samping aksi **Lihat Detail**.
  - Mengubah nomor dokumen menjadi tipografi *tabular monospace* agar mudah dipindai secara cepat.
  - Mempertajam kontras border kartu terhadap latar `slate-50`.
- **Alasan**: Meningkatkan keterbacaan katalog perjanjian dan memudahkan pengguna membedakan status masa berlaku MoU secara instan.

### Revisi 2 — Beranda Desktop (`979a45c4e8274f68bcb7a6010aabde9b` → `7003914154914c3cbda2611aba61ecee`)
- **Perubahan**:
  - Mempertajam kontras tombol CTA utama (**Jelajahi Daftar MoU** — solid amber `#D97706`) dan tombol sekunder outline di atas overlay hero navy.
  - Menambahkan pemisah vertikal dan padding seimbang pada bar 4 statistik melayang (MoU Aktif, Negara Mitra, Program Pertukaran, Program Studi).
  - Menonjolkan badge `Akan Berakhir` dan penanda tenggat pendaftaran (*deadline*) pada kartu pratinjau MoU dan Program Pertukaran.
- **Alasan**: Memperkuat hierarki visual, aksesibilitas kontras warna, serta kejelasan informasi batas waktu bagi mahasiswa dan mitra.

## Catatan Bukti Manual
Untuk pengumpulan akhir PDF laporan, buka proyek Stitch **`Portal Kerja Sama dan Internasional (Project 29)`** (`projects/3499394226551177406`) di web Google Stitch untuk mengambil tangkapan layar halaman proyek & API Key (dengan API Key disamarkan).
