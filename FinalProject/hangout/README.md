# HANGOUT: Community & Event Organizer

CodeIgniter 4.7, PHP 8.2+, MySQL/MariaDB, Bootstrap 5, Dompdf.
Framework dan library sudah disertakan, jadi **tidak perlu Composer**.

## Cara menjalankan (XAMPP)
1. Pastikan PHP minimal 8.2, dan ekstensi `intl` aktif (di `php.ini`, hapus `;` pada `extension=intl`).
2. Nyalakan MySQL, lalu buat database `hangout`.
3. Buka terminal di folder proyek:

       copy env.example .env        (Linux/Mac: cp env.example .env)
       php spark migrate
       php spark db:seed DemoSeeder
       php spark serve

4. Buka http://localhost:8080

Alternatif tanpa migrate: import `hangout.sql` lewat phpMyAdmin.
Kalau MySQL memakai password, isi di `.env`.

## Update dari versi sebelumnya
Timpa folder lama, lalu jalankan `php spark migrate` (menambah kolom poster). Data lama tetap ada.

## Halaman tambahan
- Publik: event, komunitas (beserta daftar event-nya), Tentang, Kontak, Privasi
- User: Event Saya (tiket aktif, riwayat, unduh tiket PDF)
- Admin: Pesan masuk dari form Kontak, pendaftaran terbaru di dashboard
- Admin: Presensi cepat pakai kode tiket, kelola pengguna, ekspor peserta ke CSV

## Pasang sebagai aplikasi dan hosting
- Web ini adalah PWA: bisa dipasang di HP/laptop dari tombol "Pasang aplikasi" (footer), butuh HTTPS saat sudah online.
- Panduan hosting lengkap ada di `DEPLOY.md`. Buat admin baru di server: `php spark hangout:admin email nama`.

## Poster event
Admin bisa unggah poster (JPG/PNG/WEBP, maksimal 2 MB) di form event. Tanpa gambar, poster dibuat otomatis.
File unggahan tersimpan di `public/uploads/posters/`.

## Akun demo
| Role  | Email              | Password |
|-------|--------------------|----------|
| Admin | admin@hangout.test | admin123 |
| User  | budi@hangout.test  | user1234 |

Ganti password demo sebelum aplikasi di-hosting, dan set `CI_ENVIRONMENT = production`.

## Fitur
| Fitur | Admin | User |
|---|---|---|
| Event | CRUD | lihat, cari, filter, daftar, batal |
| Komunitas | CRUD | lihat, cari |
| Kategori | CRUD | - |
| Presensi | ubah | lihat status sendiri |
| Laporan PDF | daftar peserta, rekap event | - |
| Dashboard | statistik aplikasi | statistik pribadi |

## Peta kode (untuk presentasi)
- `app/Config/Routes.php`: daftar URL dan hak akses
- `app/Filters/`: cek login dan role
- `app/Controllers/`: alur tiap fitur
- `app/Models/`: akses database
- `app/Views/`: tampilan
- `app/Database/`: migration (struktur tabel) dan seeder

Login dibuat manual dengan session dan `password_hash`, bukan library Shield.
