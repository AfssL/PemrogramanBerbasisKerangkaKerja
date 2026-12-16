<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head">
  <h1>Komunitas</h1>
  <?php if (session('role') === 'admin'): ?><a class="btn btn-primary" href="<?= site_url('communities/new') ?>">Tambah komunitas</a><?php endif ?>
</div>
<form class="d-flex gap-2 mb-4" method="get" action="<?= site_url('communities') ?>">
  <input class="form-control" name="q" value="<?= esc($q) ?>" placeholder="Cari nama komunitas"><button class="btn btn-primary">Cari</button>
</form>
<div class="com-grid">
  <?php foreach ($communities as $c): ?>
    <article class="com-card lift">
      <div class="emblem emblem-<?= $c['id'] % 3 ?>" aria-hidden="true"><span><?= esc(inisial($c['name'])) ?></span></div>
      <div class="com-card-body">
        <h2><a class="stretched-link" href="<?= site_url('communities/' . $c['id']) ?>"><?= esc($c['name']) ?></a></h2>
        <p><?= esc($c['description']) ?></p>
        <div class="d-flex justify-content-between align-items-center mt-auto">
          <span class="chip"><?= $c['events'] ?> event</span>
          <?php if (session('role') === 'admin'): ?>
            <div class="d-flex gap-1 position-relative z-2">
              <a class="btn btn-sm btn-outline-primary" href="<?= site_url("communities/{$c['id']}/edit") ?>">Edit</a>
              <form method="post" action="<?= site_url("communities/{$c['id']}/delete") ?>" onsubmit="return confirm('Hapus komunitas ini?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </div>
          <?php endif ?>
        </div>
      </div>
    </article>
  <?php endforeach ?>
</div>
<?php if (! $communities): ?><div class="empty"><p class="mb-0">Komunitas tidak ditemukan.</p></div><?php endif ?>
<?= $this->endSection() ?>
