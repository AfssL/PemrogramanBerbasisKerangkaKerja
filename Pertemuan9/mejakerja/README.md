# **MejaKerja — Latihan 2B**
---
Toko perlengkapan belajar dengan CI4 dan MySQL. Paket overlay, tidak termasuk framework/vendor.

**Instalasi**
---
1. Buat project baru: `composer create-project codeigniter4/appstarter mejakerja` dari D:\xamp\htdocs.
2. Ekstrak isi ZIP ke folder mejakerja, Replace jika diperlukan. Jangan ke RuangKita/Akademika.
3. Buat database `mejakerja`: `CREATE DATABASE IF NOT EXISTS mejakerja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`.
4. Salin env.example menjadi .env, isi password MySQL sendiri.
5. `php spark migrate`, `php spark db:seed DatabaseSeeder`, `php spark serve --port 8082`.
6. Buka http://localhost:8082.

**Akun demo**
---
- admin@mejakerja.test
- customer@mejakerja.test
- Password: MejaKerja123!

**Fitur**
---
Katalog, pencarian, filter, urut harga, detail, keranjang session, registrasi, login, checkout COD simulasi, riwayat, pembatalan sebelum diproses, admin CRUD produk/kategori, upload foto, status pesanan, stok dikurangi saat checkout dan dikembalikan saat pembatalan. Tidak menggunakan payment gateway atau transfer nyata. Ilustrasi SVG orisinal, bukan foto produk asli. Uji langsung di CI4 dan MySQL lokal.
