<?= $this->extend('layout/main') ?>
<?= $this->section('hero') ?>
<header class="com-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= site_url('communities') ?>">Komunitas</a> / <span><?= esc($community['name']) ?></span></nav>
    <div class="com-hero-grid">
      <div class="emblem emblem-<?= $community['id'] % 3 ?>" aria-hidden="true"><span><?= esc(inisial($community['name'])) ?></span></div>
      <div>
        <h1><?= esc($community['name']) ?></h1>
        <p><?= esc($community['description']) ?></p>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-light" href="#agenda">Lihat agenda</a>
          <?php if (session('role') === 'admin'): ?>
            <a class="btn btn-outline-light" href="<?= site_url("communities/{$community['id']}/edit") ?>">Edit komunitas</a>
          <?php else: ?>
            <a class="btn btn-outline-light" href="<?= site_url('contact') ?>">Hubungi admin</a>
          <?php endif ?>
        </div>
      </div>
    </div>
    <dl class="com-facts">
      <div><dt>Event mendatang</dt><dd><?= count($upcoming) ?></dd></div>
      <div><dt>Total event</dt><dd><?= $total ?></dd></div>
      <div><dt>Total pendaftaran</dt><dd><?= $joined ?></dd></div>
    </dl>
  </div>
</header>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="pt-5" id="agenda">
  <h2 class="section-h">Agenda mendatang</h2>
  <?php foreach ($upcoming as $e): ?>
    <article class="agenda lift">
      <div class="agenda-poster"><?= view('partials/poster', ['e' => $e]) ?></div>
      <div class="agenda-body">
        <h3><a class="stretched-link" href="<?= site_url('events/' . $e['id']) ?>"><?= esc($e['title']) ?></a></h3>
        <p><?= esc($e['description']) ?></p>
        <ul class="agenda-facts">
          <li><?= tanggal($e['event_date']) ?> WIB</li>
          <li><?= esc($e['location']) ?></li>
          <li><?= $e['participants'] >= $e['quota'] ? 'Kuota penuh' : 'Sisa ' . ($e['quota'] - $e['participants']) . ' kursi' ?></li>
        </ul>
      </div>
      <span class="line-go">Lihat detail</span>
    </article>
  <?php endforeach ?>
  <?php if (! $upcoming): ?><div class="empty"><p class="mb-0">Komunitas ini belum menjadwalkan event baru.</p></div><?php endif ?>
</section>

<?php if ($past): ?>
<section class="pt-5">
  <h2 class="section-h">Sudah terlaksana</h2>
  <?php foreach ($past as $e): ?>
    <a class="line" href="<?= site_url('events/' . $e['id']) ?>">
      <span class="line-date"><b><?= date('d', strtotime($e['event_date'])) ?></b><?= bulan($e['event_date']) ?></span>
      <span class="line-title"><?= esc($e['title']) ?><small><?= esc($e['category']) ?></small></span>
      <span class="line-meta"><span class="line-place"><?= esc($e['location']) ?></span></span>
      <span class="line-go">Lihat detail</span>
    </a>
  <?php endforeach ?>
</section>
<?php endif ?>

<?php if ($others): ?>
<section class="pt-5">
  <h2 class="section-h">Komunitas lain</h2>
  <div class="others">
    <?php foreach ($others as $o): ?>
      <a class="other lift" href="<?= site_url('communities/' . $o['id']) ?>">
        <span class="emblem emblem-<?= $o['id'] % 3 ?>" aria-hidden="true"><span><?= esc(inisial($o['name'])) ?></span></span>
        <strong><?= esc($o['name']) ?></strong>
      </a>
    <?php endforeach ?>
  </div>
</section>
<?php endif ?>
<?= $this->endSection() ?>
