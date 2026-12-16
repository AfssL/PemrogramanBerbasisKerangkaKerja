<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1>Presensi cepat</h1></div>
<div class="row g-4 gx-lg-5">
  <div class="col-lg-7">
    <form method="get" action="<?= site_url('checkin') ?>" class="mb-3">
      <label class="form-label fw-bold" for="event">Event</label>
      <select class="form-select" id="event" name="event" onchange="this.form.submit()">
        <?php foreach ($events as $e): ?><option value="<?= $e['id'] ?>" <?= $eventId === (int) $e['id'] ? 'selected' : '' ?>><?= esc($e['title']) ?> (<?= tanggal($e['event_date']) ?>)</option><?php endforeach ?>
      </select>
    </form>
    <form method="post" action="<?= site_url('checkin') ?>" class="sheet">
      <?= csrf_field() ?>
      <input type="hidden" name="event" value="<?= $eventId ?>">
      <label class="form-label fw-bold" for="code">Kode tiket</label>
      <input class="form-control code-input" id="code" name="code" placeholder="HO-00012" required autofocus autocomplete="off" maxlength="14">
      <button class="btn btn-primary btn-lg w-100 mt-3">Tandai hadir</button>
    </form>
  </div>
  <div class="col-lg-5">
    <div class="stats stats-1"><div><b><?= count($present) ?> / <?= $total ?></b>peserta sudah hadir</div></div>
    <ul class="list-group list-group-flush">
      <?php foreach ($present as $p): ?><li class="list-group-item d-flex justify-content-between px-0"><span><?= esc($p['name']) ?></span><span class="text-secondary"><?= kode_tiket($p['id']) ?></span></li><?php endforeach ?>
    </ul>
    <?php if (! $present): ?><p>Belum ada yang hadir. Ketik kode dari tiket peserta.</p><?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>
