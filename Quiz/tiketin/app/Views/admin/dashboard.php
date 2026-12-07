<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h3 class="fw-bold text-tiketin-primary mb-4"><?= esc($title) ?></h3>
  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card border-0 shadow-sm rounded-4 p-3"><small class="text-muted">Total Acara</small><h4 class="fw-bold text-tiketin-primary mb-0"><?= $stats['total_events'] ?></h4></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm rounded-4 p-3"><small class="text-muted">Tiket Terjual</small><h4 class="fw-bold text-tiketin-primary mb-0"><?= $stats['total_tickets'] ?></h4></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm rounded-4 p-3"><small class="text-muted">Pendapatan Paid</small><h4 class="fw-bold text-success mb-0">Rp <?= number_format($stats['total_revenue'], 0, ',', '.') ?></h4></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm rounded-4 p-3"><small class="text-muted">Check-in Gate</small><h4 class="fw-bold text-tiketin-secondary mb-0"><?= $stats['checked_in_count'] ?> / <?= $stats['total_etickets'] ?></h4></div></div>
  </div>
  <div class="card border-0 shadow-sm rounded-4 p-4">
    <h5 class="fw-bold mb-3">Log Aktivitas Sistem (NFR-015)</h5>
    <ul class="list-group list-group-flush small">
      <?php foreach ($logs as $l): ?>
        <li class="list-group-item"><strong>[<?= esc($l['activity']) ?>]</strong> <?= esc($l['description']) ?> <span class="text-muted float-end"><?= esc($l['created_at']) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
<?= $this->endSection() ?>
