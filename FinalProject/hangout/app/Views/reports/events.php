<?= view('reports/style') ?>
<h1>Rekap Event HANGOUT</h1>
<div>Dicetak <?= tanggal(date('Y-m-d H:i:s')) ?></div>
<table>
  <thead><tr><th>No</th><th>Event</th><th>Komunitas</th><th>Kategori</th><th>Jadwal</th><th>Peserta</th></tr></thead>
  <tbody>
  <?php foreach ($events as $i => $e): ?>
    <tr><td><?= $i + 1 ?></td><td><?= esc($e['title']) ?></td><td><?= esc($e['community']) ?></td><td><?= esc($e['category']) ?></td><td><?= tanggal($e['event_date']) ?></td><td><?= $e['participants'] ?>/<?= $e['quota'] ?></td></tr>
  <?php endforeach ?>
  </tbody>
</table>
