<?= $this->extend('layout/main') ?>

<?= $this->section('hero') ?>
<?php $next = $upcoming[0] ?? null ?>
<header class="hero">
  <div class="container">
    <div class="row align-items-end g-4 gx-lg-5">
      <div class="col-lg-8 hero-copy">
        <h1>Keluar kamar.<br>Ketemu orang.</h1>
        <p>Workshop, gathering, dan kompetisi dari komunitas kampus. Pilih satu, daftar, lalu datang.</p>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-light btn-lg" href="#jadwal">Lihat jadwal</a>
          <?php if (! session('user_id')): ?><a class="btn btn-outline-light btn-lg" href="<?= site_url('register') ?>">Buat akun</a><?php endif ?>
        </div>
      </div>
      <?php if ($next): ?>
      <div class="col-10 col-sm-7 col-lg-4">
        <a class="ev hero-poster" href="<?= site_url('events/' . $next['id']) ?>">
          <?= view('partials/poster', ['e' => $next]) ?>
          <h2>Berikutnya: <?= esc($next['title']) ?></h2>
        </a>
      </div>
      <?php endif ?>
    </div>
  </div>
</header>
<?php if ($upcoming): ?>
<div class="ticker" aria-hidden="true"><div>
  <?php for ($i = 0; $i < 2; $i++): foreach ($upcoming as $e): ?><span><?= esc($e['title']) ?>, <?= date('j', strtotime($e['event_date'])) . ' ' . bulan($e['event_date']) ?></span><?php endforeach; endfor ?>
</div></div>
<?php endif ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section id="jadwal" class="section">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h2 class="display-h mb-0">Jadwal terdekat</h2>
    <a class="btn btn-outline-primary" href="<?= site_url('events') ?>">Semua event</a>
  </div>
  <?php foreach ($upcoming as $e): ?>
    <a class="line" href="<?= site_url('events/' . $e['id']) ?>">
      <span class="line-date"><b><?= date('d', strtotime($e['event_date'])) ?></b><?= bulan($e['event_date']) ?></span>
      <span class="line-title"><?= esc($e['title']) ?><small><?= esc($e['community']) ?></small></span>
      <span class="line-meta"><span class="chip"><?= date('H:i', strtotime($e['event_date'])) ?> WIB</span><span class="line-place"><?= esc($e['location']) ?></span></span>
      <span class="line-go">Lihat detail</span>
    </a>
  <?php endforeach ?>
  <?php if (! $upcoming): ?><p>Belum ada event terjadwal. Cek lagi nanti.</p><?php endif ?>
</section>
<?= $this->endSection() ?>

<?= $this->section('after') ?>
<section class="container section pb-5">
  <h2 class="display-h">Cara ikut</h2>
  <ol class="steps">
    <li><h3>Buat akun</h3><p>Daftar pakai nama dan email. Gratis, tanpa verifikasi berlapis.</p></li>
    <li><h3>Pilih event</h3><p>Cari berdasarkan kategori atau komunitas, lalu amankan kursimu.</p></li>
    <li><h3>Datang dengan tiket</h3><p>Unduh tiket PDF dan tunjukkan kodenya saat presensi.</p></li>
  </ol>
</section>
<section class="band">
  <div class="container">
    <h2 class="display-h">Cari temanmu di sini</h2>
    <div class="bento">
      <?php foreach ($communities as $i => $c): ?>
        <a class="tile tile-<?= $i % 3 ?>" href="<?= site_url('communities/' . $c['id']) ?>"><h3><?= esc($c['name']) ?></h3><p><?= esc($c['description']) ?></p></a>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
