<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4 gx-lg-5 pt-5 mb-5">
  <div class="col-md-5 col-lg-4"><?= view('partials/poster', ['e' => $event]) ?></div>
  <div class="col-md-7 col-lg-8">
  <h1 class="detail-title"><?= esc($event['title']) ?></h1>
  <p class="fs-5"><?= nl2br(esc($event['description'])) ?></p>
  <dl class="facts">
    <div><dt>Jadwal</dt><dd><?= tanggal($event['event_date']) ?> WIB</dd></div>
    <div><dt>Lokasi</dt><dd><?= esc($event['location']) ?></dd></div>
    <div><dt>Penyelenggara</dt><dd><a href="<?= site_url('communities/' . $event['community_id']) ?>"><?= esc($event['community']) ?></a></dd></div>
    <div><dt>Kursi terisi</dt><dd><?= $event['participants'] ?> dari <?= $event['quota'] ?></dd></div>
  </dl>

  <div class="d-flex flex-wrap gap-2">
  <?php if (session('role') === 'admin'): ?>
    <a class="btn btn-outline-primary" href="<?= site_url("events/{$event['id']}/edit") ?>">Edit</a>
    <a class="btn btn-outline-dark" href="<?= site_url("events/{$event['id']}/pdf") ?>">PDF daftar peserta</a>
    <a class="btn btn-outline-dark" href="<?= site_url("events/{$event['id']}/csv") ?>">Ekspor ke Excel (CSV)</a>
    <a class="btn btn-primary" href="<?= site_url('checkin?event=' . $event['id']) ?>">Buka presensi cepat</a>
    <form method="post" action="<?= site_url("events/{$event['id']}/delete") ?>" onsubmit="return confirm('Hapus event ini beserta data pesertanya?')">
      <?= csrf_field() ?><button class="btn btn-outline-danger">Hapus</button>
    </form>
  <?php elseif ($started): ?>
    <span class="text-secondary">Pendaftaran sudah ditutup.<?= $mine ? ' Presensimu: ' . esc($mine['attendance']) . '.' : '' ?></span>
  <?php elseif (! session('user_id')): ?>
    <a class="btn btn-primary" href="<?= site_url('login?event=' . $event['id']) ?>">Login untuk daftar</a>
  <?php elseif ($mine): ?>
    <form method="post" action="<?= site_url("events/{$event['id']}/cancel") ?>" onsubmit="return confirm('Batalkan pendaftaran?')">
      <?= csrf_field() ?><button class="btn btn-outline-danger">Batalkan pendaftaran</button>
    </form>
  <?php elseif ($event['participants'] >= $event['quota']): ?>
    <button class="btn btn-secondary" disabled>Kuota penuh</button>
  <?php else: ?>
    <form method="post" action="<?= site_url("events/{$event['id']}/join") ?>">
      <?= csrf_field() ?><button class="btn btn-primary">Daftar event</button>
    </form>
  <?php endif ?>
  </div>
  </div>
</div>

<?php if (session('role') === 'admin'): ?>
<div class="sheet">
  <h2 class="h5 fw-bold">Peserta &amp; presensi</h2>
  <div class="table-responsive"><table class="table align-middle">
    <thead><tr><th>Kode tiket</th><th>Nama</th><th>Email</th><th>Presensi</th></tr></thead>
    <tbody>
    <?php foreach ($participants as $p): ?>
      <tr>
        <td><?= kode_tiket($p['id']) ?></td>
        <td><?= esc($p['name']) ?></td>
        <td><?= esc($p['email']) ?></td>
        <td>
          <form method="post" action="<?= site_url("registrations/{$p['id']}/attendance") ?>" class="d-flex gap-2">
            <?= csrf_field() ?>
            <select class="form-select form-select-sm w-auto" name="attendance" aria-label="Presensi">
              <?php foreach (['terdaftar', 'hadir', 'absen'] as $s): ?><option <?= $p['attendance'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?>
            </select>
            <button class="btn btn-sm btn-primary">Simpan</button>
          </form>
        </td>
      </tr>
    <?php endforeach ?>
    <?php if (! $participants): ?><tr><td colspan="4" class="text-secondary">Belum ada peserta.</td></tr><?php endif ?>
    </tbody>
  </table></div>
</div>
<?php endif ?>
<?= $this->endSection() ?>
