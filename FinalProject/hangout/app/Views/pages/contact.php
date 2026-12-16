<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1>Kontak</h1></div>
<div class="row g-4 gx-lg-5">
  <div class="col-lg-5">
    <p class="fs-4">Mau mengajukan komunitas, bekerja sama, atau melaporkan kendala? Tulis pesanmu di sini.</p>
    <p>Pesan masuk ke admin HANGOUT. Cantumkan email yang aktif supaya bisa dibalas.</p>
  </div>
  <form class="col-lg-7" method="post" action="<?= site_url('contact') ?>">
    <div class="sheet row g-3 m-0">
      <?= csrf_field() ?>
      <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="col-md-6"><label class="form-label" for="name">Nama</label><input class="form-control" id="name" name="name" required maxlength="100" value="<?= esc(old('name', session('name') ?? '')) ?>"></div>
      <div class="col-md-6"><label class="form-label" for="email">Email</label><input class="form-control" type="email" id="email" name="email" required value="<?= esc(old('email')) ?>"></div>
      <div class="col-12"><label class="form-label" for="subject">Subjek</label><input class="form-control" id="subject" name="subject" required maxlength="150" value="<?= esc(old('subject')) ?>"></div>
      <div class="col-12"><label class="form-label" for="body">Pesan</label><textarea class="form-control" id="body" name="body" rows="5" required minlength="10" maxlength="3000"><?= esc(old('body')) ?></textarea></div>
      <div class="col-12"><button class="btn btn-primary">Kirim pesan</button></div>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
