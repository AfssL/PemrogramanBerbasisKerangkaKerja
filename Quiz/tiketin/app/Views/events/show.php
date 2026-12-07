<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="hero-gradient text-white p-4 p-md-5">
      <h2 class="fw-bold font-display"><?= esc($event['event_name']) ?></h2>
      <p class="mb-0 small"><i class="bi bi-calendar3 me-1"></i> <?= esc($event['event_date']) ?> • <i class="bi bi-geo-alt-fill ms-2 me-1"></i> <?= esc($event['venue']) ?></p>
    </div>
    <div class="card-body p-4">
      <p class="text-muted"><?= esc($event['description']) ?></p>
      <hr>
      <h5 class="fw-bold text-tiketin-primary mb-3">Pesan Tiket (FR-027 s.d. FR-032)</h5>
      <form action="<?= base_url('customer/bookings') ?>" method="post" class="row g-3">
        <?= csrf_field() ?>
        <input type="hidden" name="event_id" value="<?= esc($event['id']) ?>">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Pilih Kategori Tiket</label>
          <select name="ticket_category_id" id="ticket-category-select" class="form-select rounded-3" required>
            <?php foreach ($tickets as $t): ?>
              <?php $rem = max(0, $t['quota'] - $t['reserved_qty'] - $t['sold_qty']); ?>
              <option value="<?= $t['id'] ?>" <?= $rem <= 0 ? 'disabled' : '' ?>>
                <?= esc($t['ticket_name']) ?> — Rp <?= number_format($t['price'], 0, ',', '.') ?> (Sisa: <?= $rem ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Jumlah Tiket</label>
          <input type="number" name="quantity" id="ticket-qty" value="1" min="1" max="5" class="form-control rounded-3" required>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-semibold">Metode Pembayaran</label>
          <select name="payment_method" class="form-select rounded-3">
            <option value="QRIS">QRIS Instan</option>
            <option value="Virtual Account">Virtual Account</option>
            <option value="E-Wallet">E-Wallet</option>
            <option value="Transfer Bank">Transfer Bank</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Nama Peserta E-Ticket</label>
          <input type="text" name="attendee_name" value="<?= esc(session()->get('name') ?? '') ?>" class="form-control rounded-3" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Email Pengiriman E-Ticket</label>
          <input type="email" name="attendee_email" value="<?= esc(session()->get('email') ?? '') ?>" class="form-control rounded-3" required>
        </div>
        <div class="col-12">
          <button type="submit" class="btn bg-tiketin-secondary text-white rounded-3 px-4 py-2 fw-semibold">Buat Booking & Reservasi Stok →</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
