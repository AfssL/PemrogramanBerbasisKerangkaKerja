
# **ShopEase — E-Commerce Web Application**
---

ShopEase merupakan aplikasi e-commerce berbasis web yang menyediakan berbagai perlengkapan lifestyle dan kebutuhan sehari-hari. Aplikasi dikembangkan menggunakan CodeIgniter 4 dan MySQL dengan menerapkan arsitektur Model-View-Controller (MVC).

ShopEase mencakup proses belanja mulai dari pencarian produk, pengelolaan keranjang, checkout, verifikasi pembayaran, hingga pengiriman dan konfirmasi penerimaan pesanan.

Aplikasi memiliki tiga role pengguna, yaitu Customer, Administrator, dan Operator, dengan hak akses sesuai tanggung jawab masing-masing.

## **Tech Stack**
---

- **Framework:** CodeIgniter 4.7.6
- **Programming Language:** PHP 8.2
- **Database:** MySQL 8.0
- **Frontend:** HTML, CSS, JavaScript
- **Architecture:** Model-View-Controller (MVC)
- **Dependency Manager:** Composer
- **Development Environment:** XAMPP dan Visual Studio Code

## **Features**
---

### **Public Access**

- Halaman beranda, About, dan Contact.
- Katalog dan detail produk.
- Pencarian produk berdasarkan nama dan deskripsi.
- Filter berdasarkan kategori.
- Pengurutan berdasarkan harga.
- Pagination.
- Rekomendasi produk terkait.
- Registrasi dan login.

### **Customer**

- Keranjang belanja berbasis database.
- Penambahan, perubahan jumlah, dan penghapusan produk dari keranjang.
- Validasi ketersediaan stok.
- Pengelolaan alamat pengiriman.
- Checkout dan perhitungan ongkos kirim.
- Upload bukti pembayaran.
- Upload ulang bukti pembayaran yang ditolak.
- Riwayat dan detail pesanan.
- Pembatalan pesanan sebelum pembayaran dikirim.
- Informasi kurir dan nomor resi.
- Konfirmasi penerimaan pesanan.

### **Administrator**

- Dashboard statistik penjualan dan pesanan.
- Pengelolaan produk dan kategori.
- Upload gambar produk.
- Pengelolaan harga, stok, dan status produk.
- Verifikasi dan penolakan bukti pembayaran.
- Pengelolaan pesanan.
- Laporan penjualan berdasarkan periode.
- Export laporan dalam format CSV.
- Pengelolaan pesan masuk dari halaman Contact.

### **Operator**

- Dashboard operasional.
- Daftar pesanan siap dikirim.
- Pengelolaan pengiriman pesanan.
- Input kurir dan nomor resi.
- Pembaruan status pengiriman.
- Penyelesaian pesanan.

## **User Access**
---

| Fitur | Customer | Administrator | Operator |
|---|:---:|:---:|:---:|
| Katalog produk | Ya | Ya | Ya |
| Keranjang belanja | Ya | Tidak | Tidak |
| Checkout | Ya | Tidak | Tidak |
| Upload bukti pembayaran | Ya | Tidak | Tidak |
| Riwayat pesanan pribadi | Ya | Tidak | Tidak |
| Dashboard operasional | Tidak | Ya | Ya |
| Pengelolaan produk | Tidak | Ya | Tidak |
| Pengelolaan kategori | Tidak | Ya | Tidak |
| Verifikasi pembayaran | Tidak | Ya | Tidak |
| Pengelolaan pengiriman | Tidak | Ya | Ya |
| Laporan penjualan | Tidak | Ya | Tidak |
| Pesan masuk | Tidak | Ya | Tidak |

## **Order Workflow**
---

```text
Customer memilih produk
          |
          v
    Shopping Cart
          |
          v
       Checkout
          |
          v
   Pending Payment
          |
          v
 Upload Payment Proof
          |
          v
 Waiting Verification
          |
          v
      Processing
          |
          v
       Shipped
          |
          v
      Completed
```

Apabila bukti pembayaran ditolak, pesanan kembali ke status Pending Payment sehingga customer dapat mengunggah ulang bukti pembayaran.

Pembatalan pesanan dilakukan sesuai status yang diizinkan dan stok produk dikembalikan secara otomatis.

## **Project Structure**
---

```text
shopease-ecommerce/
├── app/
│   ├── Config/
│   │   ├── Routes.php
│   │   └── Filters.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── Pages.php
│   │   ├── Catalog.php
│   │   ├── Auth.php
│   │   ├── Cart.php
│   │   ├── Checkout.php
│   │   ├── Orders.php
│   │   └── Panel/
│   │       ├── Dashboard.php
│   │       ├── Inventory.php
│   │       ├── Payments.php
│   │       └── Fulfillment.php
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── ProductModel.php
│   │   ├── CartModel.php
│   │   └── OrderModel.php
│   ├── Services/
│   │   └── OrderFlow.php
│   ├── Filters/
│   │   └── RoleFilter.php
│   ├── Helpers/
│   │   └── shop_helper.php
│   ├── Views/
│   │   ├── layouts/
│   │   ├── partials/
│   │   ├── shop/
│   │   ├── auth/
│   │   ├── customer/
│   │   ├── panel/
│   │   └── errors/
│   └── Database/
│       ├── Migrations/
│       └── Seeds/
├── public/
│   └── assets/
│       ├── products/
│       ├── shop.css
│       └── shop.js
├── writable/
├── tests/
├── .gitignore
├── env.example
├── composer.json
├── composer.lock
├── spark
└── README.md
```

## **Database Structure**
---

Database ShopEase terdiri dari sepuluh tabel.

| Tabel | Keterangan |
|---|---|
| users | Menyimpan akun dan role pengguna |
| categories | Menyimpan kategori produk |
| products | Menyimpan informasi produk, harga, dan stok |
| addresses | Menyimpan alamat pengiriman pelanggan |
| carts | Menyimpan keranjang belanja |
| orders | Menyimpan informasi pesanan |
| order_items | Menyimpan rincian produk dalam pesanan |
| payments | Menyimpan informasi dan bukti pembayaran |
| shipments | Menyimpan informasi pengiriman |
| messages | Menyimpan pesan dari halaman Contact |

Database menggunakan InnoDB untuk mendukung foreign key dan database transaction.

## **MVC Implementation**
---

### **Routing**

Routing didefinisikan pada `app/Config/Routes.php` dengan menerapkan:

- Explicit routing.
- Named routes.
- Route grouping.
- GET dan POST request.
- Dynamic URL menggunakan `(:num)` dan `(:segment)`.
- Pembatasan akses berdasarkan role.
- Custom halaman 403 dan 404.

### **Controller**

Controller dipisahkan berdasarkan tanggung jawab masing-masing, seperti katalog, autentikasi, keranjang, checkout, pembayaran, dan pengiriman.

Controller menerima request, melakukan validasi, mengambil data melalui model atau service, kemudian meneruskan data kepada view.

### **Model**

Model digunakan untuk mengelola interaksi dengan database, termasuk data pengguna, produk, keranjang, dan pesanan.

### **View**

View menggunakan dua layout utama, yaitu layout toko dan layout panel operasional.

Komponen yang digunakan berulang dipisahkan menjadi partial view untuk mengurangi duplikasi kode dan menjaga konsistensi antarmuka.

### **Service**

`OrderFlow.php` menangani logika checkout, verifikasi pembayaran, pembatalan, pengiriman, dan perubahan status pesanan menggunakan database transaction.

## **User Interface**
---

ShopEase menggunakan konsep Pastel Lifestyle Store dengan pendekatan editorial dan minimalis.

Palet warna yang digunakan:

| Warna | Hex Code |
|---|---|
| Lilac | `#E5DEF4` |
| Butter Yellow | `#F5E9B7` |
| Powder Blue | `#DBE9F3` |
| Dusty Pink | `#F3DCE3` |
| Sage Green | `#DBE9DB` |
| Paper | `#FFFDFA` |
| Ink | `#282739` |

Antarmuka menggunakan custom CSS, ilustrasi produk SVG lokal, reusable components, dan responsive layout.

Tampilan toko berfokus pada pengalaman belanja, sedangkan panel administrator dan operator berfokus pada pengelolaan data dan efisiensi operasional.

## **Security & Validation**
---

- Password hashing dan verification.
- Session-based authentication.
- Session regeneration setelah login.
- Role-based access control.
- Cross-Site Request Forgery (CSRF) protection.
- Server-side input validation.
- Output escaping.
- Pemeriksaan kepemilikan keranjang dan pesanan.
- Validasi tipe dan ukuran file upload.
- Penyimpanan bukti pembayaran di luar direktori public.
- Database transaction dan row locking.
- Validasi stok dan perubahan status pesanan.

Harga produk dihitung berdasarkan data dari database. Proses checkout menggunakan transaksi untuk menjaga konsistensi pesanan dan stok produk.

## **Installation & Setup**
---

### **1. Prerequisites**

Pastikan perangkat telah memiliki:

- PHP 8.2 atau versi yang kompatibel.
- Composer.
- MySQL Server.
- Git.

Aktifkan ekstensi PHP `intl`, `mbstring`, `mysqli`, dan `fileinfo`.

### **2. Clone Repository**

```bash
git clone https://github.com/USERNAME/shopease-ecommerce.git

cd shopease-ecommerce
```

### **3. Install Dependencies**

```bash
composer install
```

### **4. Create Database**

Jalankan MySQL Server, kemudian buat database berikut.

```sql
CREATE DATABASE IF NOT EXISTS shopease
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

### **5. Environment Configuration**

Salin file `env.example` menjadi `.env`.

```powershell
Copy-Item env.example .env
```

Sesuaikan konfigurasi pada file `.env`.

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8083/'
app.indexPage = ''

database.default.hostname = 127.0.0.1
database.default.database = shopease
database.default.username = root
database.default.password = 'YOUR_MYSQL_PASSWORD'
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Sesuaikan username dan password dengan konfigurasi MySQL pada perangkat masing-masing.

Pastikan direktori `writable` memiliki izin tulis.

### **6. Migration & Seeder**

```bash
php spark migrate

php spark db:seed DatabaseSeeder
```

Seeder menyediakan data awal berupa:

- 4 kategori produk.
- 12 produk.
- 4 akun pengguna.
- Data alamat pengiriman.
- 4 contoh pesanan dengan status berbeda.
- Contoh bukti pembayaran.

Seeder sebaiknya dijalankan pada database baru.

### **7. Run Application**

```bash
php spark serve --port 8083
```

Akses aplikasi melalui:

http://localhost:8083/

## **Demo Accounts**
---

| Role | Email | Password |
|---|---|---|
| Administrator | admin@shopease.test | ShopEase123! |
| Operator | operator@shopease.test | ShopEase123! |
| Customer | customer@shopease.test | ShopEase123! |
| Customer | nara@shopease.test | ShopEase123! |

Seluruh akun merupakan akun demo untuk pengujian aplikasi secara lokal.

## **Application Testing**
---

Pengujian alur transaksi dapat dilakukan melalui tahapan berikut.

1. Login sebagai customer.
2. Pilih produk dan tambahkan ke keranjang.
3. Lakukan checkout dan pilih alamat pengiriman.
4. Upload bukti pembayaran.
5. Login sebagai administrator dan lakukan verifikasi pembayaran.
6. Login sebagai operator dan masukkan informasi pengiriman.
7. Login kembali sebagai customer dan konfirmasi penerimaan pesanan.
8. Login sebagai administrator untuk melihat laporan penjualan.

Contoh bukti pembayaran tersedia pada:

```text
app/Database/Seeds/assets/demo-receipt.png
```

Daftar routing aplikasi dapat diperiksa menggunakan perintah:

```bash
php spark routes
```

## **Notes**
---

- Pembayaran menggunakan simulasi transfer bank manual tanpa integrasi payment gateway.
- Informasi pengiriman dikelola secara manual tanpa integrasi API kurir.
- Seluruh data pengguna, produk, dan transaksi awal merupakan data simulasi.
- Ilustrasi produk menggunakan aset SVG lokal.
- File `.env`, dependency Composer, dan data runtime tidak disertakan dalam repository.
