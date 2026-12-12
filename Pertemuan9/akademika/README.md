# **Akademika — Latihan 2A**
---
Paket overlay CodeIgniter 4.7 untuk sistem akademik. Tidak termasuk framework/vendor. Data fiktif; bukan portal resmi ITS.

**Instalasi**
---
1. Buat project CI4 baru di D:\xamp\htdocs: `composer create-project codeigniter4/appstarter akademika`.
2. Salin isi ZIP ke folder akademika, pilih Replace. Jangan salin ke RuangKita.
3. Buat database `akademika` di MySQL 8: `CREATE DATABASE IF NOT EXISTS akademika CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`.
4. Salin env.example menjadi .env, isi password MySQL sendiri.
5. Jalankan `php spark migrate`, `php spark db:seed DatabaseSeeder`, `php spark serve --port 8081`.
6. Buka http://localhost:8081.

**Akun demo**
---
- admin@akademika.test
- dosen@akademika.test
- mahasiswa@akademika.test
- Password semua akun: Akademika123!

**Fitur**
---
CRUD akun mahasiswa/dosen dan mata kuliah, perwalian, input nilai oleh dosen pengampu, KRS dengan batas 24 SKS dan kuota, KHS/IP, transkrip/IPK, cetak. Periode tetap untuk demo. Konflik jadwal diperiksa berdasarkan hari dan slot identik (bukan irisan jam). Tidak ada integrasi autentikasi resmi ITS. Uji fungsi pada CI4 dan MySQL lokal sebelum mengumpulkan.
