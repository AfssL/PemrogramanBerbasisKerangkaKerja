<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-tiketin-primary mb-0">Laporan Transaksi & Penjualan</h3>
    <a href="<?= base_url('admin/reports/export-csv') ?>" class="btn btn-success btn-sm rounded-3">Unduh CSV / Excel</a>
  </div>
  <div class="card border-0 shadow-sm rounded-4 p-3">
    <table class="table table-sm align-middle">
      <thead><tr><th>Kode Booking</th><th>Customer</th><th>Event</th><th>Total</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($bookings as $b): ?>
          <tr>
            <td><code><?= esc($b['booking_code']) ?></code></td>
            <td><?= esc($b['customer_name'] ?? '-') ?></td>
            <td><?= esc($b['event_name'] ?? '-') ?></td>
            <td>Rp <?= number_format($b['total_amount'], 0, ',', '.') ?></td>
            <td><span class="badge <?= $b['status'] === 'Paid' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= esc($b['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
