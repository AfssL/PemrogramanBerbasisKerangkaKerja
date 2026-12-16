<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head">
  <h1>Event saya</h1>
  <a class="btn btn-primary" href="<?= site_url('events?time=upcoming') ?>">Cari event lain</a>
</div>
<div class="stats stats-3">
  <div><b><?= count($upcoming) ?></b>Akan datang</div>
  <div><b><?= count($history) ?></b>Sudah lewat</div>
  <div><b><?= $attended ?></b>Kali hadir</div>
</div>
<div class="tabs">
  <a class="<?= $tab === 'upcoming' ? 'active' : '' ?>" href="<?= site_url('my-events') ?>">Tiket aktif</a>
  <a class="<?= $tab === 'history' ? 'active' : '' ?>" href="<?= site_url('my-events?tab=history') ?>">Riwayat</a>
</div>
<?php $list = $tab === 'history' ? $history : $upcoming ?>
<?php foreach ($list as $r): ?>
  <article class="ticket">
    <div class="ticket-poster"><?= view('partials/poster', ['e' => $r]) ?></div>
    <div class="ticket-body">
      <h2><a href="<?= site_url('events/' . $r['id']) ?>"><?= esc($r['title']) ?></a></h2>
      <p class="mb-2"><?= esc($r['community']) ?></p>
      <p class="mb-3"><strong><?= tanggal($r['event_date']) ?> WIB</strong><br><?= esc($r['location']) ?></p>
      <div class="d-flex flex-wrap gap-2">
        <?php if ($tab === 'upcoming'): ?>
          <a class="btn btn-primary btn-sm" href="<?= site_url("my-events/{$r['ticket_id']}/ticket") ?>">Unduh tiket</a>
          <form method="post" action="<?= site_url("events/{$r['id']}/cancel") ?>" onsubmit="return confirm('Batalkan pendaftaran?')"><?= csrf_field() ?><button class="btn btn-outline-danger btn-sm">Batalkan</button></form>
        <?php else: ?>
          <a class="btn btn-outline-primary btn-sm" href="<?= site_url('events/' . $r['id']) ?>">Lihat event</a>
        <?php endif ?>
      </div>
    </div>
    <div class="ticket-stub">
      <span><?= $tab === 'upcoming' ? sisa_hari($r['event_date']) : ['hadir' => 'Hadir', 'absen' => 'Tidak hadir', 'terdaftar' => 'Belum dipresensi'][$r['attendance']] ?></span>
      <b><?= kode_tiket($r['ticket_id']) ?></b>
    </div>
  </article>
<?php endforeach ?>
<?php if (! $list): ?>
  <div class="empty">
    <h2><?= $tab === 'history' ? 'Belum ada riwayat' : 'Belum ada tiket aktif' ?></h2>
    <p>Pilih event yang menarik, daftar, dan tiketmu muncul di sini.</p>
    <a class="btn btn-primary" href="<?= site_url('events?time=upcoming') ?>">Lihat event mendatang</a>
  </div>
<?php endif ?>
<?= $this->endSection() ?>
