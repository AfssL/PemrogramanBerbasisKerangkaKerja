# Hosting HANGOUT (alwaysdata, gratis)

Syarat aplikasi: PHP 8.2+ dengan ekstensi `intl` dan `mysqli`, MySQL/MariaDB, dan document root diarahkan ke folder `public`.
Alwaysdata dipilih karena gratis tanpa kartu kredit, punya SSH (untuk `spark migrate`), dan document root bisa diatur.
Catatan: paket gratis hanya untuk proyek non-komersial dan alamatnya berakhiran `.alwaysdata.net`.

## 1. Daftar dan buat database
1. Daftar di https://www.alwaysdata.com, pilih paket Free, catat nama akun (misal `hangoutku`).
2. Menu **Databases > MySQL > Add a database**: nama `hangoutku_hangout`. Lalu **Users > Add a user**, beri password, dan beri akses ke database itu.

## 2. Unggah file
Pakai FTP (FileZilla) atau SSH. Unggah isi folder `hangout` ke `~/www/hangout/` (jangan unggah file `.env` lokalmu).
Pastikan folder `writable` dan `public/uploads` bisa ditulis: `chmod -R 775 writable public/uploads`.

## 3. Arahkan situs ke folder public
Menu **Web > Sites** > edit situs bawaan:
- Type: **PHP**, versi **8.2 atau lebih baru**
- Root directory: `/hangout/public`
- Aktifkan HTTPS (paksa redirect)

## 4. Buat file .env di server
Salin `env.production.example` menjadi `.env` lalu isi nama akun dan password database. Via SSH:

    cd ~/www/hangout
    cp env.production.example .env
    nano .env

## 5. Isi database lewat SSH
    php -m | grep -i intl          # harus muncul "intl"
    php spark migrate
    php spark db:seed DemoSeeder   # opsional: data contoh
    php spark hangout:admin emailkamu@contoh.com "Nama Kamu"

Perintah terakhir membuat admin dan menanyakan password. Setelah itu login, lalu hapus akun demo lewat menu Pengguna
(atau jangan jalankan DemoSeeder sama sekali, supaya tidak ada akun dengan password publik).

## 6. Uji
Buka alamat situsmu. Cek: login, daftar event, unduh PDF, unggah poster, dan tombol "Pasang aplikasi" di footer.

## Kalau bermasalah
| Gejala | Penyebab | Solusi |
|---|---|---|
| Halaman 404 di semua URL | Root directory bukan `public` | Ulangi langkah 3 |
| `Class "Locale" not found` | Ekstensi intl tidak aktif | Pilih PHP versi lain di Web > Sites, atau hubungi support alwaysdata |
| Database connection error | `.env` salah | Cek host `mysql-AKUN.alwaysdata.net`, nama db, user |
| Gagal unggah poster | Folder tidak bisa ditulis | `chmod -R 775 public/uploads writable` |

## Alternatif
- **VPS (Oracle Cloud Always Free)**: lebih bebas tapi harus pasang Apache/Nginx, PHP, dan MariaDB sendiri.
- **Hosting gratis tanpa SSH (InfinityFree dan sejenisnya)**: tidak ada `spark migrate`, jadi database diisi lewat phpMyAdmin dengan mengimpor `hangout.sql`.
  Struktur folder `public` perlu disesuaikan, jadi lebih rumit dan tidak aku sarankan.
