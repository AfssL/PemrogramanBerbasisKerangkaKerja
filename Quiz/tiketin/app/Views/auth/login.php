<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card border-0 shadow-sm rounded-4 p-4">
        <h4 class="fw-bold text-tiketin-primary mb-1">Masuk ke TIKETIN</h4>
        <p class="text-muted small mb-4">Gunakan akun terdaftar sesuai peran Anda (RBAC).</p>
        <form action="<?= base_url('auth/login') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Alamat Email</label>
            <input type="email" name="email" class="form-control rounded-3" required placeholder="budi@email.com">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Kata Sandi</label>
            <input type="password" name="password" class="form-control rounded-3" required placeholder="password123">
          </div>
          <button type="submit" class="btn bg-tiketin-secondary text-white w-100 rounded-3 fw-semibold py-2">Masuk</button>
        </form>
        <div class="mt-3 text-center small">
          Belum punya akun? <a href="<?= base_url('register') ?>" class="text-tiketin-secondary fw-semibold">Daftar Sekarang</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
