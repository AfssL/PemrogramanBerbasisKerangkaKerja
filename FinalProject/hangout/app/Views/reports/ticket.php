<?= view('reports/style') ?>
<div style="border:2px solid #000; padding:24px;">
  <div style="font-size:12px; font-weight:bold;">HANGOUT | E-Tiket</div>
  <h1 style="font-size:26px; margin:14px 0 4px;"><?= esc($t['title']) ?></h1>
  <div><?= esc($t['community']) ?></div>
  <table>
    <tr><th>Nama peserta</th><td><?= esc($t['name']) ?></td></tr>
    <tr><th>Jadwal</th><td><?= tanggal($t['event_date']) ?> WIB</td></tr>
    <tr><th>Lokasi</th><td><?= esc($t['location']) ?></td></tr>
  </table>
  <div style="font-size:30px; font-weight:bold; margin-top:20px; letter-spacing:3px;"><?= kode_tiket($t['id']) ?></div>
  <div>Tunjukkan kode ini kepada panitia saat presensi.</div>
</div>
