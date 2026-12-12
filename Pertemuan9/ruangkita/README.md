# **RuangKita**
---
Paket source code Latihan 1 PBKK untuk CodeIgniter 4.7.6. Tidak memuat vendor/framework; ekstrak isi ZIP ke project CI4 yang sudah diinstal.

## **Menjalankan aplikasi**
---
1. Ekstrak isi ZIP ke `D:\xamp\htdocs\ruangkita` dan izinkan penggantian file Routes.php dan Filters.php. Pastikan `spark`, `vendor` dan file asli lainnya tetap ada.
2. Buka `.env` di VS Code, ganti `ISI_PASSWORD_MYSQL` dengan password MySQL milikmu. Jangan bagikan file .env yang sudah berisi password.
3. Pastikan service MySQL80 berjalan dan database `ruangkita` sudah tersedia.
4. Dari PowerShell: `cd D:\xamp\htdocs\ruangkita`, lalu `php spark migrate`, `php spark db:seed DatabaseSeeder`, dan `php spark serve` (hentikan server lama dengan Ctrl+C jika port 8080 dipakai).
5. Buka http://localhost:8080/.

## **Akun demo**
---
- Admin: admin@ruangkita.test
- Staff: staff@ruangkita.test
- Password keduanya: RuangKita123!

Admin dapat melihat, menambah, mengedit dan menghapus ruang serta melihat daftar pengguna. Staff dapat melihat, menambah dan mengedit ruang. Foto opsional, disimpan pada writable/roomphotos. Katalog publik tidak memerlukan login. Data awal berisi enam ruang fiktif. Ganti password demo sebelum penggunaan di luar lingkungan lokal.

## **Pemeriksaan**
---
Sintaks PHP diperiksa secara lokal. Pengujian integrasi CI4 dan MySQL perlu dilakukan pada instalasi pengguna karena framework dan database tidak tersedia di lingkungan pembuatan paket.
