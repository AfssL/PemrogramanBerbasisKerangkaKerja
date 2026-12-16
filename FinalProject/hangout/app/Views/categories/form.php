<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1><?= $category ? 'Edit kategori' : 'Tambah kategori' ?></h1></div>
<form class="sheet" method="post" action="<?= site_url('categories/save' . ($category ? '/' . $category['id'] : '')) ?>">
  <?= csrf_field() ?>
  <label class="form-label" for="name">Nama kategori</label>
  <input class="form-control mb-3" id="name" name="name" required value="<?= esc(old('name', $category['name'] ?? '')) ?>">
  <div><button class="btn btn-primary">Simpan</button> <a class="btn btn-link" href="<?= site_url('categories') ?>">Batal</a></div>
</form>
<?= $this->endSection() ?>
