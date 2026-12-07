# TIKETIN – Online Ticket Booking & Management System (CodeIgniter 4)

Struktur proyek ini dipecah sesuai **Bagian 7.3 PRD Aplikasi TIKETIN** dan mengadaptasi seluruh logika bisnis dari prototipe web ke dalam arsitektur **MVC + Service Layer CodeIgniter 4**.

## Struktur Direktori
- `app/Config/Routes.php` & `app/Config/Filters.php`: Definisi rute publik, customer, officer, organizer, admin, serta webhook payment gateway.
- `app/Controllers/`: Menangani HTTP request & response (`AuthController`, `HomeController`, `DashboardController`, `EventController`, `TicketController`, `BookingController`, `PaymentController`, `ETicketController`, `ValidationController`, `ReportController`).
- `app/Models/`: 13 Model relasional sesuai rancangan database PRD Bagian 8.
- `app/Services/`: Business logic layer (`BookingService`, `PaymentService`, `TicketService`, `QRCodeService`, `ReportService`).
- `app/Filters/`: Middleware `AuthFilter` dan `RoleFilter` (RBAC).
- `app/Views/`: Tampilan terpisah dengan Bootstrap 5 & design system `#123B72`, `#2563EB`, `#F59E0B`, `#F1F5F9`.
- `app/Database/Migrations/` & `app/Database/Seeds/`: Skema migrasi 13 tabel MySQL & data seeder awal.
- `public/`: Entrypoint `index.php`, folder `assets/css/`, `assets/js/`, dan `uploads/posters/`.

## Cara Menjalankan di Lokal
1. Instal dependency Composer di dalam folder proyek CI4:
   `composer install`
2. Sesuaikan konfigurasi database MySQL pada `.env` (`tiketin_db`).
3. Jalankan migrasi & seeder:
   `php spark migrate`
   `php spark db:seed DatabaseSeeder`
4. Jalankan server pengembangan:
   `php spark serve`
