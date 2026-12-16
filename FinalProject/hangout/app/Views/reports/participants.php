<?= view('reports/style') ?>
<h1>Daftar Peserta: <?= esc($event['title']) ?></h1>
<div><?= esc($event['community']) ?> | <?= tanggal($event['event_date']) ?> | <?= esc($event['location']) ?></div>
<table>
  <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Presensi</th></tr></thead>
  <tbody>
  <?php foreach ($participants as $i => $p): ?>
    <tr><td><?= $i + 1 ?></td><td><?= esc($p['name']) ?></td><td><?= esc($p['email']) ?></td><td><?= esc($p['attendance']) ?></td></tr>
  <?php endforeach ?>
  <?php if (! $participants): ?><tr><td colspan="4">Belum ada peserta.</td></tr><?php endif ?>
  </tbody>
</table>
<p>Total: <?= count($participants) ?> peserta. Dicetak <?= tanggal(date('Y-m-d H:i:s')) ?>.</p>
