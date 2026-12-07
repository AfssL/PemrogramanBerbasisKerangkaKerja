<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h3 class="fw-bold text-tiketin-primary mb-3">Riwayat Pemesanan & Pembayaran</h3>
  <?php foreach ($bookings as $b): ?>
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
          <span class="badge bg-primary mb-1"><?= esc($b['booking_code']) ?></span>
          <h5 class="fw-bold mb-1"><?= esc($b['event_name']) ?></h5>
          <small class="text-muted">Total: <strong>Rp <?= number_format($b['total_amount'], 0, ',', '.') ?></strong> • Status: <strong><?= esc($b['status']) ?></strong></small>
        </div>
        <div>
          <?php if ($b['status'] === 'Pending'): ?>
            <div class="small text-warning fw-bold mb-2">Batas Bayar: <span data-expired-at="<?= esc($b['expired_at']) ?>">15:00</span></div>
            <form action="<?= base_url('customer/payments') ?>" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="booking_code" value="<?= esc($b['booking_code']) ?>">
              <button type="submit" class="btn btn-success btn-sm rounded-3">Konfirmasi Bayar (Simulasi Gateway)</button>
            </form>
          <?php elseif ($b['status'] === 'Paid'): ?>
            <a href="<?= base_url('customer/tickets') ?>" class="btn bg-tiketin-secondary text-white btn-sm rounded-3">Lihat E-Ticket</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
