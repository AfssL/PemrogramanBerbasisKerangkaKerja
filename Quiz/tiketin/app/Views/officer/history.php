<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h3 class="fw-bold text-tiketin-primary mb-3">Riwayat Kehadiran Peserta</h3>
  <div class="card border-0 shadow-sm rounded-4 p-3">
    <table class="table table-sm align-middle">
      <thead><tr><th>Kode Tiket</th><th>Peserta</th><th>Waktu Check-in</th><th>Petugas</th></tr></thead>
      <tbody>
        <?php foreach ($checkins as $c): ?>
          <tr>
            <td><code><?= esc($c['ticket_code']) ?></code></td>
            <td><?= esc($c['attendee_name']) ?></td>
            <td><?= esc($c['checkin_time']) ?></td>
            <td><?= esc($c['officer_name']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
