<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1><?= $community ? 'Edit komunitas' : 'Tambah komunitas' ?></h1></div>
<form class="sheet" method="post" action="<?= site_url('communities/save' . ($community ? '/' . $community['id'] : '')) ?>">
  <?= csrf_field() ?>
  <label class="form-label" for="name">Nama</label>
  <input class="form-control mb-3" id="name" name="name" required value="<?= esc(old('name', $community['name'] ?? '')) ?>">
  <label class="form-label" for="description">Deskripsi</label>
  <textarea class="form-control mb-3" id="description" name="description" rows="4" required><?= esc(old('description', $community['description'] ?? '')) ?></textarea>
  <div><button class="btn btn-primary">Simpan</button> <a class="btn btn-link" href="<?= site_url('communities') ?>">Batal</a></div>
</form>
<?= $this->endSection() ?>
