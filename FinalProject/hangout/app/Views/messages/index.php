<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1>Pesan masuk</h1></div>
<?php foreach ($messages as $m): ?>
  <article class="sheet mb-3">
    <div class="d-flex flex-wrap justify-content-between gap-2">
      <h2 class="h5 mb-1"><?php if (! $m['is_read']): ?><span class="count">Baru</span> <?php endif ?><?= esc($m['subject']) ?></h2>
      <small><?= tanggal($m['created_at']) ?></small>
    </div>
    <p class="mb-2">Dari <?= esc($m['name']) ?>, <a href="mailto:<?= esc($m['email'], 'attr') ?>"><?= esc($m['email']) ?></a></p>
    <p><?= nl2br(esc($m['body'])) ?></p>
    <div class="d-flex gap-2">
      <?php if (! $m['is_read']): ?><form method="post" action="<?= site_url("messages/{$m['id']}/read") ?>"><?= csrf_field() ?><button class="btn btn-sm btn-primary">Tandai dibaca</button></form><?php endif ?>
      <form method="post" action="<?= site_url("messages/{$m['id']}/delete") ?>" onsubmit="return confirm('Hapus pesan ini?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
    </div>
  </article>
<?php endforeach ?>
<?php if (! $messages): ?><div class="empty"><p class="mb-0">Belum ada pesan.</p></div><?php endif ?>
<?php if ($pager->getPageCount() > 1): ?><?= $pager->links('default', 'bootstrap') ?><?php endif ?>
<?= $this->endSection() ?>
