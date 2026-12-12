# **RuangKita ITS — Pembaruan v2**
---
Paket pembaruan untuk instalasi RuangKita v1 yang sudah berjalan dengan CodeIgniter 4.7.6. Tidak memuat .env, vendor, routes, filter, atau migration awal; tidak perlu Composer install ulang.

## **Instalasi**
---
1. Hentikan server dengan Ctrl+C pada terminal yang menjalankan spark serve.
2. Cadangkan folder proyek dan database bila ada data penting.
3. Ekstrak ZIP. Salin folder app dan public dari hasil ekstrak ke D:\xamp\htdocs\ruangkita; gabungkan folder dan ganti file yang diminta. Jangan hapus folder existing. Password .env tetap.
4. Jalankan PowerShell:

```powershell
cd D:\xamp\htdocs\ruangkita
php spark migrate
php spark db:seed ItsFacilitySeeder
php spark serve
```

Buka http://localhost:8080/ dan tekan Ctrl+F5. Akun login tetap sama seperti versi pertama. Seeder menambah 12 fasilitas ITS dan melewati nama yang sudah ada; data lama tidak dihapus. Jika ingin menghapus data dummy lama, gunakan dashboard admin secara selektif.

## **Pemeriksaan**
---
- Katalog: pencarian, kategori, status, pagination, halaman detail, fasilitas terkait.
- Panel: login admin/staff, angka statistik, tambah/edit fasilitas, unggah foto, hapus oleh admin saja.
- Cek tampilan pada desktop dan ponsel.
- PHP lint berhasil untuk semua file PHP dalam paket. Belum diuji end-to-end pada CI4/MySQL lokal pengguna.

## **Sumber dan batasan data**
---
Nama fasilitas mengacu pada situs ITS yang ditautkan pada halaman detail. Kapasitas, status, ketentuan penggunaan dan sebagian fasilitas pendukung adalah contoh, bukan informasi operasional yang terverifikasi. Jam operasional perlu dikonfirmasi ke pengelola. Ilustrasi SVG adalah visual konseptual kategori, bukan foto atau penggambaran akurat lokasi ITS. Proyek independen, bukan layanan resmi ITS. Tidak ada laporan tugas dalam paket ini.
