<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head">
  <h1>Halo, <?= esc(explode(' ', session('name'))[0]) ?></h1>
  <?php if (session('role') === 'admin'): ?>
    <div class="d-flex flex-wrap gap-2">
      <a class="btn btn-primary" href="<?= site_url('checkin') ?>">Presensi cepat</a>
      <a class="btn btn-outline-primary" href="<?= site_url('events/new') ?>">Tambah event</a>
      <a class="btn btn-outline-primary" href="<?= site_url('reports/events') ?>">Unduh rekap (PDF)</a>
    </div>
  <?php endif ?>
</div>
<div class="stats">
  <?php foreach ($stats as $label => $value): ?><div><b><?= esc($value) ?></b><?= esc($label) ?></div><?php endforeach ?>
</div>
<div class="row g-4 gx-lg-5">
  <div class="col-lg-7">
    <h2 class="h3 mb-3">Event mendatang</h2>
    <?php foreach ($upcoming as $e): ?>
      <a class="line" style="grid-template-columns:5rem 1fr" href="<?= site_url('events/' . $e['id']) ?>">
        <span class="line-date"><b><?= date('d', strtotime($e['event_date'])) ?></b><?= bulan($e['event_date']) ?></span>
        <span class="line-title fs-4"><?= esc($e['title']) ?><small><?= date('H:i', strtotime($e['event_date'])) ?> WIB, <?= esc($e['location']) ?></small></span>
      </a>
    <?php endforeach ?>
    <?php if (! $upcoming): ?><p>Belum ada event mendatang.</p><?php endif ?>
  </div>
  <div class="col-lg-5">
    <div class="sheet">
      <h2 class="h3">Event per kategori</h2>
      <?php $max = max([1, ...array_column($perCategory, 'total')]) ?>
      <?php foreach ($perCategory as $c): ?>
        <div class="d-flex justify-content-between fw-semibold mt-3 mb-1"><span><?= esc($c['name']) ?></span><span><?= esc($c['total']) ?></span></div>
        <div class="progress bg-white"><div class="progress-bar" style="width:<?= (int) round($c['total'] / $max * 100) ?>%"></div></div>
      <?php endforeach ?>
    </div>
  </div>
</div>
<?php if ($latest): ?>
<div class="mt-5">
  <h2 class="h3 mb-3">Pendaftaran terbaru</h2>
  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr><th>Peserta</th><th>Event</th><th>Waktu daftar</th></tr></thead>
    <tbody>
    <?php foreach ($latest as $r): ?>
      <tr><td><?= esc($r['name']) ?></td><td><a href="<?= site_url('events/' . $r['event_id']) ?>"><?= esc($r['title']) ?></a></td><td><?= tanggal($r['created_at']) ?></td></tr>
    <?php endforeach ?>
    </tbody>
  </table></div>
</div>
<?php endif ?>
<?= $this->endSection() ?>
