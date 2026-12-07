<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <div class="card border-0 shadow-sm rounded-4 p-4 col-lg-7 mx-auto">
    <h4 class="fw-bold text-tiketin-primary mb-3">Profil Pengguna</h4>
    <form action="<?= base_url('customer/profile') ?>" method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Nama Lengkap</label>
        <input type="text" name="name" value="<?= esc($user['name']) ?>" class="form-control rounded-3" required>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Email</label>
        <input type="email" value="<?= esc($user['email']) ?>" class="form-control rounded-3" disabled>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Nomor HP</label>
        <input type="text" name="phone" value="<?= esc($user['phone']) ?>" class="form-control rounded-3" required>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Kata Sandi Baru (Opsional)</label>
        <input type="password" name="password" class="form-control rounded-3" placeholder="Kosongkan jika tidak diubah">
      </div>
      <button type="submit" class="btn bg-tiketin-secondary text-white rounded-3 px-4">Simpan Perubahan</button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
