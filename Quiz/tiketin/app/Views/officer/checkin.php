<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h3 class="fw-bold text-tiketin-primary mb-3">Konsol Validasi QR Code Gate (Ticket Officer)</h3>
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm rounded-4 p-4">
        <form action="<?= base_url('officer/checkin/scan') ?>" method="post">
          <?= csrf_field() ?>
          <label class="form-label small fw-semibold">Masukkan / Scan QR Token atau Kode Tiket</label>
          <input type="text" name="qr_token" class="form-control form-control-lg font-monospace mb-3" placeholder="QR-XXXXXXXXXXXX" required autofocus>
          <button type="submit" class="btn bg-tiketin-secondary text-white w-100 rounded-3 fw-semibold">Validasi & Check-in</button>
        </form>
      </div>
    </div>
    <div class="col-md-6">
      <?php if (!empty($validationResult)): ?>
        <div class="alert <?= $validationResult['success'] ? 'alert-success' : 'alert-danger' ?> rounded-4 p-4">
          <h5 class="fw-bold"><?= $validationResult['success'] ? 'CHECK-IN BERHASIL (VALID)' : esc($validationResult['reason']) ?></h5>
          <p class="mb-0 small"><?= $validationResult['success'] ? 'Peserta: ' . esc($validationResult['ticket']['attendee_name']) : esc($validationResult['detail']) ?></p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
