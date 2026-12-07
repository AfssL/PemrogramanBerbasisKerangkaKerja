<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="hero-gradient text-white py-5 mb-5">
  <div class="container py-3">
    <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill">Platform Tiket Event Terpercaya</span>
    <h1 class="display-5 fw-bold font-display">Temukan, Pesan, dan Nikmati Berbagai Event Favoritmu</h1>
    <p class="lead text-light opacity-75 col-lg-8">Konser, seminar, workshop, festival, dan olahraga — 100% online di TIKETIN dengan E-Ticket QR Code terenkripsi.</p>
  </div>
</section>

<div class="container">
  <form method="get" action="<?= base_url('events') ?>" class="row g-2 mb-4">
    <div class="col-md-6">
      <input type="text" name="q" value="<?= esc($searchQuery) ?>" class="form-control rounded-3" placeholder="Cari nama event atau lokasi...">
    </div>
    <div class="col-md-4">
      <select name="category" class="form-select rounded-3">
        <option value="Semua Event">Semua Kategori</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= esc($cat['category_name']) ?>" <?= $selectedCategory === $cat['category_name'] ? 'selected' : '' ?>>
            <?= esc($cat['category_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn bg-tiketin-secondary text-white rounded-3 fw-semibold">Cari Event</button>
    </div>
  </form>

  <div class="row g-4">
    <?php foreach ($events as $ev): ?>
      <?php
        $minPrice = !empty($ev['tickets']) ? min(array_column($ev['tickets'], 'price')) : 0;
        $avail = 0;
        foreach ($ev['tickets'] as $t) {
            $avail += max(0, $t['quota'] - $t['reserved_qty'] - $t['sold_qty']);
        }
      ?>
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
          <div class="bg-tiketin-primary text-white p-4">
            <span class="badge bg-tiketin-secondary mb-2"><?= esc($ev['category_name'] ?? 'Event') ?></span>
            <h5 class="fw-bold mb-1"><?= esc($ev['event_name']) ?></h5>
            <small class="text-warning">Sisa <?= $avail ?> tiket</small>
          </div>
          <div class="card-body d-flex flex-column justify-content-between">
            <div class="small text-muted mb-3">
              <div><i class="bi bi-calendar3 text-primary me-1"></i> <?= esc($ev['event_date']) ?> • <?= esc(substr($ev['start_time'], 0, 5)) ?> WIB</div>
              <div><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= esc($ev['venue']) ?></div>
            </div>
            <div class="d-flex justify-content-between align-items-center border-top pt-3">
              <div>
                <small class="text-muted d-block">Mulai dari</small>
                <strong class="text-tiketin-primary">Rp <?= number_format($minPrice, 0, ',', '.') ?></strong>
              </div>
              <a href="<?= base_url('events/' . $ev['slug']) ?>" class="btn bg-tiketin-secondary text-white btn-sm rounded-3 px-3">Beli Tiket</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?= $this->endSection() ?>
