<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="auth-wrap">
<div class="auth-side" aria-hidden="true"><p>Kursimu<br>menunggu.</p></div>
<div class="auth-form">
  <h1 class="mb-4">Buat akun</h1>
  <form method="post" action="<?= site_url('register') ?>">
    <?= csrf_field() ?>
    <label class="form-label" for="name">Nama</label>
    <input class="form-control mb-3" id="name" name="name" value="<?= esc(old('name')) ?>" required minlength="3" maxlength="100">
    <label class="form-label" for="email">Email</label>
    <input class="form-control mb-3" type="email" id="email" name="email" value="<?= esc(old('email')) ?>" required>
    <label class="form-label" for="password">Password (minimal 8 karakter)</label>
    <input class="form-control mb-3" type="password" id="password" name="password" required minlength="8">
    <label class="form-label" for="password_confirm">Ulangi password</label>
    <input class="form-control mb-3" type="password" id="password_confirm" name="password_confirm" required minlength="8">
    <button class="btn btn-primary w-100">Daftar</button>
  </form>
  <p class="mt-3 mb-0 text-center">Sudah punya akun? <a href="<?= site_url('login') ?>">Login</a></p>
</div>
</div>
<?= $this->endSection() ?>
