<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>HANGOUT, event komunitas kampus</title>
  <meta name="theme-color" content="#000000">
  <link rel="manifest" href="<?= base_url('manifest.webmanifest') ?>">
  <link rel="icon" type="image/png" href="<?= base_url('assets/icons/icon-192.png') ?>">
  <link rel="apple-touch-icon" href="<?= base_url('assets/icons/apple-touch-icon.png') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>?v=10">
</head>
<body>
<?php $path = trim(uri_string(), '/'); $active = static fn (string $p) => str_starts_with($path, $p) ? 'active' : '' ?>
<nav class="navbar navbar-expand-xl navbar-dark">
  <div class="container">
    <a class="navbar-brand brand" href="<?= site_url('/') ?>">HANGOUT</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto">
        <?php if (session('user_id')): ?><li class="nav-item"><a class="nav-link <?= $active('dashboard') ?>" href="<?= site_url('dashboard') ?>">Dashboard</a></li><?php endif ?>
        <li class="nav-item"><a class="nav-link <?= $active('events') ?>" href="<?= site_url('events') ?>">Event</a></li>
        <li class="nav-item"><a class="nav-link <?= $active('communities') ?>" href="<?= site_url('communities') ?>">Komunitas</a></li>
        <?php if (session('role') === 'admin'): ?>
          <li class="nav-item"><a class="nav-link <?= $active('categories') ?>" href="<?= site_url('categories') ?>">Kategori</a></li>
          <li class="nav-item"><a class="nav-link <?= $active('users') ?>" href="<?= site_url('users') ?>">Pengguna</a></li>
          <li class="nav-item"><a class="nav-link <?= $active('checkin') ?>" href="<?= site_url('checkin') ?>">Presensi</a></li>
          <?php $unread = db_connect()->table('messages')->where('is_read', 0)->countAllResults() ?>
          <li class="nav-item"><a class="nav-link <?= $active('messages') ?>" href="<?= site_url('messages') ?>">Pesan<?php if ($unread): ?> <span class="count"><?= $unread ?></span><?php endif ?></a></li>
        <?php elseif (session('user_id')): ?>
          <li class="nav-item"><a class="nav-link <?= $active('my-events') ?>" href="<?= site_url('my-events') ?>">Event Saya</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link <?= $active('about') ?>" href="<?= site_url('about') ?>">Tentang</a></li>
        <?php endif ?>
      </ul>
      <?php if (session('user_id')): ?>
      <form method="post" action="<?= site_url('logout') ?>" class="d-flex align-items-center gap-3 py-2">
        <?= csrf_field() ?>
        <span class="who"><?= esc(session('name')) ?></span>
        <button class="btn btn-sm btn-outline-light">Logout</button>
      </form>
      <?php else: ?>
      <div class="d-flex gap-2 py-2">
        <a class="btn btn-sm btn-outline-light" href="<?= site_url('login') ?>">Login</a>
        <a class="btn btn-sm btn-light" href="<?= site_url('register') ?>">Daftar</a>
      </div>
      <?php endif ?>
    </div>
  </div>
</nav>
<?= $this->renderSection('hero') ?>
<main class="container">
  <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $color): ?>
    <?php if (session()->getFlashdata($key)): ?>
      <div class="alert alert-<?= $color ?> mt-4" role="alert"><?= esc(session()->getFlashdata($key)) ?></div>
    <?php endif ?>
  <?php endforeach ?>
  <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger mt-4" role="alert"><ul class="mb-0">
      <?php foreach (session()->getFlashdata('errors') as $message): ?><li><?= esc($message) ?></li><?php endforeach ?>
    </ul></div>
  <?php endif ?>
  <?= $this->renderSection('content') ?>
</main>
<?= $this->renderSection('after') ?>
<footer class="foot">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <a class="brand foot-brand" href="<?= site_url('/') ?>">HANGOUT</a>
        <p class="mt-2 mb-0">Tempat menemukan event dan komunitas kampus, dari workshop sampai turnamen.</p>
      </div>
      <nav class="col-4 col-lg" aria-label="Jelajahi">
        <h2>Jelajahi</h2>
        <a href="<?= site_url('events') ?>">Event</a>
        <a href="<?= site_url('communities') ?>">Komunitas</a>
        <a href="<?= site_url('events?time=upcoming') ?>">Event mendatang</a>
      </nav>
      <nav class="col-4 col-lg" aria-label="Akun">
        <h2>Akun</h2>
        <?php if (session('user_id')): ?>
          <a href="<?= site_url('dashboard') ?>">Dashboard</a>
          <?php if (session('role') === 'user'): ?><a href="<?= site_url('my-events') ?>">Event Saya</a><?php endif ?>
        <?php else: ?>
          <a href="<?= site_url('login') ?>">Login</a>
          <a href="<?= site_url('register') ?>">Daftar</a>
        <?php endif ?>
      </nav>
      <nav class="col-4 col-lg" aria-label="Informasi">
        <h2>Informasi</h2>
        <a href="<?= site_url('about') ?>">Tentang kami</a>
        <a href="<?= site_url('contact') ?>">Kontak</a>
        <a href="<?= site_url('privacy') ?>">Privasi</a>
        <button type="button" id="install" class="install" hidden>Pasang aplikasi</button>
      </nav>
    </div>
    <p class="foot-legal">&copy; <?= date('Y') ?> HANGOUT</p>
  </div>
</footer>
<script src="<?= base_url('assets/bootstrap.bundle.min.js') ?>"></script>
<script>
if ('serviceWorker' in navigator) { addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {})); }
let installEvent = null;
const installBtn = document.getElementById('install');
addEventListener('beforeinstallprompt', e => { e.preventDefault(); installEvent = e; installBtn.hidden = false; });
installBtn.addEventListener('click', async () => { if (!installEvent) return; installEvent.prompt(); await installEvent.userChoice; installEvent = null; installBtn.hidden = true; });
addEventListener('appinstalled', () => { installBtn.hidden = true; });
</script>
</body>
</html>
