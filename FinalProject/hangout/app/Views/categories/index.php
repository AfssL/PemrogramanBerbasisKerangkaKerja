<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head">
  <h1>Kategori</h1>
  <a class="btn btn-primary" href="<?= site_url('categories/new') ?>">Tambah kategori</a>
</div>
<div><table class="table align-middle mb-0">
  <thead><tr><th>Nama</th><th>Event</th><th class="text-end">Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($categories as $c): ?>
    <tr><td><?= esc($c['name']) ?></td><td><?= $c['events'] ?></td>
      <td><div class="d-flex justify-content-end gap-1">
        <a class="btn btn-sm btn-outline-primary" href="<?= site_url("categories/{$c['id']}/edit") ?>">Edit</a>
        <form method="post" action="<?= site_url("categories/{$c['id']}/delete") ?>" onsubmit="return confirm('Hapus kategori ini?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
      </div></td></tr>
  <?php endforeach ?>
  </tbody>
</table></div>
<?= $this->endSection() ?>
