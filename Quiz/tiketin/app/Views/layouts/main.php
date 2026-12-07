<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'TIKETIN – Online Ticket Booking') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/tiketin.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top no-print">
  <div class="container">
    <a class="navbar-brand fw-bold font-display text-tiketin-primary fs-4" href="<?= base_url('/') ?>">
      <i class="bi bi-ticket-perforated-fill text-warning me-1"></i>TIKET<span class="text-tiketin-secondary">IN</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#tiketinNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="tiketinNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('events') ?>">Eksplorasi Event</a></li>
        <?php if (session()->get('isLoggedIn')): ?>
          <?php $role = session()->get('role_name'); ?>
          <?php if ($role === 'customer'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('customer/bookings') ?>">Pesanan Saya</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('customer/tickets') ?>">Tiket Saya</a></li>
          <?php elseif ($role === 'officer'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('officer/checkin') ?>">Pemindai QR Gate</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('officer/history') ?>">Riwayat Check-in</a></li>
          <?php elseif ($role === 'organizer'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('organizer/dashboard') ?>">Dashboard Organizer</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('organizer/events') ?>">Kelola Event</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('officer/checkin') ?>">Validasi QR</a></li>
          <?php elseif ($role === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/dashboard') ?>">Dashboard Admin</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/users') ?>">Pengguna</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/events') ?>">Kelola Event</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/reports') ?>">Laporan</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <?php if (! session()->get('isLoggedIn')): ?>
          <a href="<?= base_url('login') ?>" class="btn btn-outline-primary btn-sm rounded-3 px-3">Masuk</a>
          <a href="<?= base_url('register') ?>" class="btn bg-tiketin-secondary text-white btn-sm rounded-3 px-3">Daftar Akun</a>
        <?php else: ?>
          <a href="<?= base_url('customer/profile') ?>" class="btn btn-light btn-sm rounded-3">
            <i class="bi bi-person-circle me-1"></i><?= esc(session()->get('name')) ?> (<?= esc(strtoupper(session()->get('role_name'))) ?>)
          </a>
          <form action="<?= base_url('logout') ?>" method="post" class="d-inline">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">Keluar</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<main class="flex-grow-1">
  <div class="container mt-3">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success rounded-3"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger rounded-3"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
  </div>
  <?= $this->renderSection('content') ?>
</main>

<footer class="bg-white border-top py-4 mt-5 no-print">
  <div class="container d-flex flex-wrap justify-content-between text-muted small">
    <span>© 2026 TIKETIN – Online Ticket Booking & Management System (CodeIgniter 4)</span>
    <span>Navy #123B72 • Royal Blue #2563EB • Amber #F59E0B</span>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/tiketin.js') ?>"></script>
</body>
</html>
