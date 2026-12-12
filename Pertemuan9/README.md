
# **CodeIgniter 4 – Web Application Collection**
---

Kumpulan aplikasi berbasis web yang dikembangkan menggunakan framework CodeIgniter 4 dan MySQL dengan menerapkan arsitektur Model-View-Controller (MVC).

Repository ini terdiri dari tiga aplikasi dengan studi kasus yang berbeda, yaitu pengelolaan fasilitas kampus, sistem informasi akademik, dan toko online. Setiap aplikasi memiliki database, konfigurasi, antarmuka, dan pengaturan hak akses pengguna yang terpisah.

## **Project Overview**
---

| Project | Deskripsi |
|---|---|
| RuangKita ITS | Direktori dan sistem pengelolaan fasilitas kampus |
| Akademika | Sistem informasi dan administrasi akademik |
| MejaKerja | Toko online perlengkapan belajar dan aksesori meja kerja |

## **Tech Stack**
---

- **Framework:** CodeIgniter 4.7.6
- **Programming Language:** PHP 8.2
- **Database:** MySQL 8.0
- **Frontend:** HTML, CSS, JavaScript
- **Architecture:** Model-View-Controller (MVC)
- **Dependency Manager:** Composer
- **Development Environment:** XAMPP dan Visual Studio Code

## **Project Structure**
---

```text
codeigniter-web-applications/
├── ruangkita/
│   ├── app/
│   ├── public/
│   ├── writable/
│   ├── composer.json
│   └── spark
├── akademika/
│   ├── app/
│   ├── public/
│   ├── writable/
│   ├── composer.json
│   └── spark
├── mejakerja/
│   ├── app/
│   ├── public/
│   ├── writable/
│   ├── composer.json
│   └── spark
├── .gitignore
└── README.md
```

# **1. RuangKita ITS**
---

RuangKita ITS merupakan aplikasi direktori fasilitas kampus yang menyediakan informasi mengenai lokasi, kategori, kapasitas, fasilitas pendukung, dan status ketersediaan fasilitas di lingkungan Institut Teknologi Sepuluh Nopember.

Aplikasi memiliki halaman publik untuk mengakses informasi fasilitas dan portal petugas untuk melakukan pengelolaan data.

Antarmuka mengadaptasi identitas visual ITS dengan menggunakan font Work Sans, warna biru, putih, dan aksen kuning.

## **Features**
---

### Halaman Publik

- Katalog fasilitas kampus.
- Pencarian berdasarkan nama, lokasi, dan deskripsi fasilitas.
- Filter berdasarkan kategori dan status.
- Pagination.
- Detail fasilitas dan rekomendasi fasilitas terkait.
- Informasi kapasitas, jam operasional, dan ketentuan penggunaan.

### Portal Petugas

- Dashboard statistik fasilitas.
- Tambah, edit, dan hapus data fasilitas.
- Upload dan validasi foto.
- Pengelolaan status fasilitas.
- Autentikasi berbasis session.
- Pembagian hak akses administrator dan staff.

## **User Access**
---

| Fitur | Administrator | Staff |
|---|:---:|:---:|
| Melihat dashboard | Ya | Ya |
| Melihat data fasilitas | Ya | Ya |
| Menambahkan fasilitas | Ya | Ya |
| Mengedit fasilitas | Ya | Ya |
| Upload foto | Ya | Ya |
| Menghapus fasilitas | Ya | Tidak |
| Melihat daftar pengguna | Ya | Tidak |

## **Database**
---

| Tabel | Keterangan |
|---|---|
| users | Menyimpan akun dan hak akses pengguna |
| spaces | Menyimpan informasi fasilitas kampus |

Data fasilitas mengacu pada lingkungan kampus ITS, sedangkan kapasitas dan status ketersediaan menggunakan data simulasi.

# **2. Akademika**
---

Akademika merupakan sistem informasi akademik untuk mengintegrasikan pengelolaan data mahasiswa, dosen, mata kuliah, pengambilan KRS, dan hasil studi.

Aplikasi memiliki tiga jenis pengguna, yaitu administrator, dosen, dan mahasiswa.

## **Features**
---

### Administrator

- Dashboard statistik akademik.
- Pengelolaan data mahasiswa.
- Pengelolaan data dosen.
- Pengelolaan mata kuliah.
- Pengelolaan akun pengguna.
- Pengaturan kuota dan jadwal perkuliahan.

### Dosen

- Daftar mata kuliah yang diampu.
- Daftar mahasiswa peserta kelas.
- Input dan pembaruan nilai mahasiswa.
- Informasi mahasiswa perwalian.

### Mahasiswa

- Pengisian Kartu Rencana Studi (KRS).
- Pembatalan mata kuliah yang belum dinilai.
- Validasi kuota dan batas maksimal 24 SKS.
- Pemeriksaan jadwal perkuliahan.
- Kartu Hasil Studi (KHS).
- Perhitungan IP dan IPK.
- Transkrip akademik.
- Cetak dokumen akademik melalui browser.

## **Database**
---

| Tabel | Keterangan |
|---|---|
| users | Menyimpan akun dan role pengguna |
| people | Menyimpan profil mahasiswa dan dosen |
| courses | Menyimpan informasi mata kuliah |
| enrollments | Menyimpan pengambilan mata kuliah dan nilai |

Periode akademik dan data mahasiswa yang digunakan merupakan data simulasi.

# **3. MejaKerja**
---

MejaKerja merupakan aplikasi toko online yang menyediakan perlengkapan belajar dan aksesori meja kerja, seperti notebook, planner, desk mat, laptop stand, dan cable organizer.

Aplikasi mencakup proses pembelian produk mulai dari pencarian produk, pengelolaan keranjang, checkout, hingga pemantauan status pesanan.

## **Features**
---

### Pelanggan

- Katalog dan detail produk.
- Pencarian, filter kategori, dan pengurutan produk.
- Registrasi dan login.
- Keranjang belanja berbasis session.
- Validasi ketersediaan stok.
- Checkout.
- Riwayat pesanan.
- Pemantauan status pesanan.
- Pembatalan pesanan.

### Administrator

- Dashboard statistik toko.
- Tambah, edit, dan hapus produk.
- Pengelolaan kategori.
- Upload foto produk.
- Pengelolaan harga dan stok.
- Pengelolaan pesanan.
- Pembaruan status pesanan.
- Pengembalian stok ketika pesanan dibatalkan.

## **Order Status**
---

```text
Pending → Processing → Shipped → Completed
   │           │
   └───────────┴──→ Cancelled
```

Pelanggan dapat membatalkan pesanan yang masih berstatus pending, sedangkan administrator dapat membatalkan pesanan sebelum pengiriman.

Proses checkout dan perubahan stok menggunakan database transaction untuk menjaga konsistensi data.

Metode pembayaran menggunakan simulasi Cash on Delivery (COD) tanpa integrasi payment gateway.

## **Database**
---

| Tabel | Keterangan |
|---|---|
| users | Menyimpan akun administrator dan pelanggan |
| categories | Menyimpan kategori produk |
| products | Menyimpan informasi produk, harga, dan stok |
| orders | Menyimpan informasi pesanan |
| order_items | Menyimpan rincian produk dalam pesanan |

# **Installation & Setup**
---

## **Prerequisites**
---

Pastikan perangkat telah memiliki:

- PHP 8.2 atau versi yang kompatibel.
- Composer.
- MySQL Server.
- Git.

Ekstensi PHP `intl`, `mbstring`, `mysqli`, dan `fileinfo` harus diaktifkan.

## **1. Clone Repository**
---

```bash
git clone https://github.com/USERNAME/codeigniter-web-applications.git

cd codeigniter-web-applications
```

Ganti `USERNAME` dengan username pemilik repository.

## **2. Install Dependencies**
---

Jalankan Composer pada masing-masing folder aplikasi.

```bash
cd ruangkita
composer install
cd ..

cd akademika
composer install
cd ..

cd mejakerja
composer install
cd ..
```

## **3. Database Setup**
---

Jalankan MySQL Server, kemudian buat database untuk masing-masing aplikasi.

```sql
CREATE DATABASE IF NOT EXISTS ruangkita
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE DATABASE IF NOT EXISTS akademika
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE DATABASE IF NOT EXISTS mejakerja
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## **4. Environment Configuration**
---

Buat file `.env` pada masing-masing folder aplikasi menggunakan file konfigurasi contoh yang tersedia.

Contoh konfigurasi RuangKita ITS:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = 127.0.0.1
database.default.database = ruangkita
database.default.username = root
database.default.password = 'YOUR_PASSWORD'
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Sesuaikan nama database dan alamat aplikasi berdasarkan konfigurasi berikut.

| Project | Database | Base URL |
|---|---|---|
| RuangKita ITS | ruangkita | http://localhost:8080/ |
| Akademika | akademika | http://localhost:8081/ |
| MejaKerja | mejakerja | http://localhost:8082/ |

Sesuaikan username dan password database dengan konfigurasi MySQL pada perangkat masing-masing.

Pastikan folder `writable/cache`, `writable/logs`, `writable/session`, `writable/uploads`, dan `writable/debugbar` tersedia serta memiliki izin tulis. RuangKita juga menggunakan folder `writable/roomphotos`.

## **5. Migration & Seeder**
---

### RuangKita ITS

```bash
cd ruangkita

php spark migrate
php spark db:seed DatabaseSeeder
php spark db:seed ItsFacilitySeeder
```

### Akademika

```bash
cd akademika

php spark migrate
php spark db:seed DatabaseSeeder
```

### MejaKerja

```bash
cd mejakerja

php spark migrate
php spark db:seed DatabaseSeeder
```

Jalankan setiap perintah dari folder aplikasi yang sesuai. Seeder digunakan untuk mengisi database baru dengan akun demo dan data awal aplikasi.

## **6. Run Application**
---

Jalankan masing-masing aplikasi menggunakan terminal terpisah.

### RuangKita ITS

```bash
php spark serve --port 8080
```

### Akademika

```bash
php spark serve --port 8081
```

### MejaKerja

```bash
php spark serve --port 8082
```

| Project | URL |
|---|---|
| RuangKita ITS | http://localhost:8080 |
| Akademika | http://localhost:8081 |
| MejaKerja | http://localhost:8082 |

# **Demo Accounts**
---

## **RuangKita ITS**
---

| Role | Email | Password |
|---|---|---|
| Administrator | admin@ruangkita.test | RuangKita123! |
| Staff | staff@ruangkita.test | RuangKita123! |

## **Akademika**
---

| Role | Email | Password |
|---|---|---|
| Administrator | admin@akademika.test | Akademika123! |
| Dosen | dosen@akademika.test | Akademika123! |
| Mahasiswa | mahasiswa@akademika.test | Akademika123! |

## **MejaKerja**
---

| Role | Email | Password |
|---|---|---|
| Administrator | admin@mejakerja.test | MejaKerja123! |
| Customer | customer@mejakerja.test | MejaKerja123! |

Seluruh akun di atas merupakan akun demo untuk pengujian lokal dan tidak ditujukan untuk penggunaan production.

# **Implementation**
---

Konsep pengembangan yang diterapkan pada ketiga aplikasi meliputi:

- Model-View-Controller (MVC).
- Routing dan controller.
- Reusable view dan layout.
- Database migration dan seeder.
- Create, Read, Update, Delete (CRUD).
- Query Builder dan relasi database.
- Server-side input validation.
- File upload dan image validation.
- Password hashing dan verification.
- Session-based authentication.
- Role-based access control.
- Cross-Site Request Forgery (CSRF) protection.
- Database transaction.
- Responsive web design.

Informatics Engineering  
Institut Teknologi Sepuluh Nopember
