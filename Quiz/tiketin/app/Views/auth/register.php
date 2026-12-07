<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm rounded-4 p-4">
        <h4 class="fw-bold text-tiketin-primary mb-1">Daftar Akun Baru</h4>
        <p class="text-muted small mb-4">Pilih peran Anda pada sistem TIKETIN.</p>
        <form action="<?= base_url('auth/register') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Pilih Peran (Role)</label>
            <select name="role_name" class="form-select rounded-3" required>
              <option value="customer">Customer (Pembeli & Pemesan Tiket)</option>
              <option value="organizer">Event Organizer (Penyelenggara Acara)</option>
              <option value="officer">Ticket Officer (Petugas Scan QR Gate)</option>
              <option value="admin">Super Admin (Pengelola Sistem)</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Lengkap / Instansi</label>
            <input type="text" name="name" class="form-control rounded-3" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Email</label>
              <input type="email" name="email" class="form-control rounded-3" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Nomor HP / WA</label>
              <input type="text" name="phone" class="form-control rounded-3" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Kata Sandi (Min. 6 Karakter)</label>
            <input type="password" name="password" class="form-control rounded-3" minlength="6" required>
          </div>
          <button type="submit" class="btn bg-tiketin-secondary text-white w-100 rounded-3 fw-semibold py-2">Daftar Akun</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
