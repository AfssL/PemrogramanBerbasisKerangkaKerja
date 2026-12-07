<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h3 class="fw-bold text-tiketin-primary mb-3">Histori Pembayaran Gateway</h3>
  <div class="card border-0 shadow-sm rounded-4 p-3">
    <table class="table table-sm align-middle">
      <thead><tr><th>Referensi</th><th>Booking ID</th><th>Metode</th><th>Nominal</th><th>Status</th><th>Waktu Bayar</th></tr></thead>
      <tbody>
        <?php foreach ($payments as $p): ?>
          <tr>
            <td><code><?= esc($p['payment_reference']) ?></code></td>
            <td>#<?= esc($p['booking_id']) ?></td>
            <td><?= esc($p['payment_method']) ?></td>
            <td>Rp <?= number_format($p['amount'], 0, ',', '.') ?></td>
            <td><span class="badge bg-success"><?= esc($p['payment_status']) ?></span></td>
            <td><?= esc($p['paid_at'] ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
