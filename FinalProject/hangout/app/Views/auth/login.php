<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="auth-wrap">
<div class="auth-side" aria-hidden="true"><p>Minggu ini<br>ada apa?</p></div>
<div class="auth-form">
  <h1 class="mb-4">Masuk</h1>
  <form method="post" action="<?= site_url('login') ?>">
    <?= csrf_field() ?>
    <label class="form-label" for="email">Email</label>
    <input class="form-control mb-3" type="email" id="email" name="email" value="<?= esc(old('email')) ?>" required>
    <label class="form-label" for="password">Password</label>
    <input class="form-control mb-3" type="password" id="password" name="password" required>
    <button class="btn btn-primary w-100">Login</button>
  </form>
  <p class="mt-3 mb-0 text-center">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a></p>
</div>
</div>
<?= $this->endSection() ?>
