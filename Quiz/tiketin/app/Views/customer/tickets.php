<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h3 class="fw-bold text-tiketin-primary mb-3">E-Ticket & QR Code Saya</h3>
  <div class="row g-4">
    <?php foreach ($tickets as $tk): ?>
      <div class="col-md-6">
        <div class="ticket-card shadow-sm">
          <div class="bg-tiketin-primary text-white p-4 d-flex justify-content-between">
            <div>
              <small class="text-warning fw-bold">E-TICKET RESMI</small>
              <h5 class="fw-bold mb-0"><?= esc($tk['event_name']) ?></h5>
              <small><?= esc($tk['event_date']) ?> • <?= esc($tk['venue']) ?></small>
            </div>
            <span class="badge <?= $tk['status'] === 'Valid' ? 'bg-success' : 'bg-secondary' ?> align-self-start"><?= esc($tk['status']) ?></span>
          </div>
          <div class="ticket-divider"></div>
          <div class="p-4">
            <div class="small text-muted">Nama Peserta</div>
            <div class="fw-bold mb-2"><?= esc($tk['attendee_name']) ?></div>
            <div class="small text-muted">Kategori & QR Token</div>
            <div class="fw-semibold text-tiketin-secondary"><?= esc($tk['ticket_name']) ?> • <code><?= esc($tk['qr_token']) ?></code></div>
            <div class="mt-3">
              <a href="<?= base_url('customer/tickets/' . $tk['ticket_code'] . '/pdf') ?>" class="btn btn-outline-primary btn-sm rounded-3">
                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?= $this->endSection() ?>
