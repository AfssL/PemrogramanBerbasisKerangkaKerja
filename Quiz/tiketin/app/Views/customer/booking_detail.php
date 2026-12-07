<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <div class="card border-0 shadow-sm rounded-4 p-4 col-lg-7 mx-auto">
    <h4 class="fw-bold text-tiketin-primary">Tagihan Pembayaran #<?= esc($booking['booking_code']) ?></h4>
    <p class="small text-muted">Selesaikan pembayaran sebelum: <strong data-expired-at="<?= esc($booking['expired_at']) ?>"><?= esc($booking['expired_at']) ?></strong></p>
    <ul class="list-group list-group-flush mb-3">
      <li class="list-group-item d-flex justify-content-between"><span>Subtotal</span><strong>Rp <?= number_format($booking['subtotal'], 0, ',', '.') ?></strong></li>
      <li class="list-group-item d-flex justify-content-between"><span>Biaya Admin</span><strong>Rp <?= number_format($booking['admin_fee'], 0, ',', '.') ?></strong></li>
      <li class="list-group-item d-flex justify-content-between fs-5 text-tiketin-primary"><span>Total Tagihan</span><strong>Rp <?= number_format($booking['total_amount'], 0, ',', '.') ?></strong></li>
    </ul>
    <?php if ($booking['status'] === 'Pending'): ?>
      <form action="<?= base_url('customer/payments') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="booking_code" value="<?= esc($booking['booking_code']) ?>">
        <button type="submit" class="btn btn-success w-100 rounded-3 py-2 fw-semibold">Bayar & Verifikasi Otomatis Sekarang</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
