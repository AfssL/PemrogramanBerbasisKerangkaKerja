<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h3 class="fw-bold text-tiketin-primary mb-3">Kelola Acara & Kategori Tiket</h3>
  <div class="row g-4">
    <div class="col-md-5">
      <div class="card border-0 shadow-sm rounded-4 p-4">
        <h5 class="fw-bold mb-3">+ Tambah Acara Baru</h5>
        <form action="<?= base_url('organizer/events') ?>" method="post" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="small fw-semibold">Nama Acara</label><input type="text" name="event_name" class="form-control rounded-3" required></div>
          <div class="mb-2">
            <label class="small fw-semibold">Kategori</label>
            <select name="category_id" class="form-select rounded-3">
              <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>"><?= esc($c['category_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="row g-2 mb-2">
            <div class="col-6"><label class="small fw-semibold">Tanggal</label><input type="date" name="event_date" class="form-control rounded-3" required></div>
            <div class="col-3"><label class="small fw-semibold">Mulai</label><input type="time" name="start_time" value="09:00" class="form-control rounded-3" required></div>
            <div class="col-3"><label class="small fw-semibold">Selesai</label><input type="time" name="end_time" value="17:00" class="form-control rounded-3" required></div>
          </div>
          <div class="mb-2"><label class="small fw-semibold">Venue</label><input type="text" name="venue" class="form-control rounded-3" required></div>
          <div class="mb-2"><label class="small fw-semibold">Alamat</label><input type="text" name="address" class="form-control rounded-3"></div>
          <div class="row g-2 mb-2">
            <div class="col-6"><label class="small fw-semibold">Harga Tiket (Rp)</label><input type="number" name="ticket_price" value="100000" class="form-control rounded-3" required></div>
            <div class="col-6"><label class="small fw-semibold">Kuota Tiket</label><input type="number" name="ticket_quota" value="100" class="form-control rounded-3" required></div>
          </div>
          <div class="mb-3"><label class="small fw-semibold">Deskripsi</label><textarea name="description" class="form-control rounded-3" rows="2"></textarea></div>
          <button type="submit" class="btn bg-tiketin-secondary text-white w-100 rounded-3 fw-semibold">Simpan & Publikasikan</button>
        </form>
      </div>
    </div>
    <div class="col-md-7">
      <div class="card border-0 shadow-sm rounded-4 p-3">
        <h5 class="fw-bold mb-3">Daftar Acara Terdaftar</h5>
        <?php foreach ($events as $ev): ?>
          <div class="border-bottom py-2 d-flex justify-content-between align-items-center">
            <div>
              <strong><?= esc($ev['event_name']) ?></strong>
              <div class="small text-muted"><?= esc($ev['event_date']) ?> • <?= esc($ev['venue']) ?></div>
            </div>
            <span class="badge bg-success"><?= esc($ev['status']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
