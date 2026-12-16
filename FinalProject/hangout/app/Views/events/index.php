<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head">
  <h1>Semua event</h1>
  <?php if (session('role') === 'admin'): ?><a class="btn btn-primary" href="<?= site_url('events/new') ?>">Tambah event</a><?php endif ?>
</div>
<form class="row g-2 mb-5" method="get" action="<?= site_url('events') ?>">
  <div class="col-md-5"><input class="form-control" name="q" value="<?= esc($q) ?>" placeholder="Cari judul, lokasi, atau komunitas"></div>
  <div class="col-6 col-md-3">
    <select class="form-select" name="category" aria-label="Kategori">
      <option value="">Semua kategori</option>
      <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $category === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach ?>
    </select>
  </div>
  <div class="col-6 col-md-2">
    <select class="form-select" name="time" aria-label="Waktu">
      <option value="">Semua waktu</option>
      <option value="upcoming" <?= $time === 'upcoming' ? 'selected' : '' ?>>Mendatang</option>
      <option value="past" <?= $time === 'past' ? 'selected' : '' ?>>Sudah lewat</option>
    </select>
  </div>
  <div class="col-md-2"><button class="btn btn-primary w-100">Cari</button></div>
</form>
<div class="ev-grid">
  <?php foreach ($events as $e): ?><?= view('partials/card', ['e' => $e]) ?><?php endforeach ?>
</div>
<?php if (! $events): ?><p>Tidak ada event yang cocok. Coba kata kunci atau filter lain.</p><?php endif ?>
<div class="mt-4"><?php if ($pager->getPageCount() > 1): ?><?= $pager->only(['q', 'category', 'time'])->links('default', 'bootstrap') ?><?php endif ?></div>
<?= $this->endSection() ?>
