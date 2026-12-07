<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: sans-serif; color: #1E293B; }
    .box { border: 2px solid #123B72; border-radius: 12px; padding: 20px; }
    .header { background: #123B72; color: #FFF; padding: 15px; border-radius: 8px; }
  </style>
</head>
<body>
  <div class="box">
    <div class="header">
      <h2>TIKETIN – E-TICKET RESMI</h2>
      <p>Kode Booking: <?= esc($ticket['booking_code']) ?></p>
    </div>
    <h3><?= esc($ticket['event_name']) ?></h3>
    <p><strong>Peserta:</strong> <?= esc($ticket['attendee_name']) ?></p>
    <p><strong>Kategori Tiket:</strong> <?= esc($ticket['ticket_name']) ?></p>
    <p><strong>Jadwal & Lokasi:</strong> <?= esc($ticket['event_date']) ?> — <?= esc($ticket['venue']) ?></p>
    <p><strong>Kode Tiket:</strong> <?= esc($ticket['ticket_code']) ?></p>
    <p><strong>QR Token Validasi:</strong> <code><?= esc($ticket['qr_token']) ?></code></p>
    <p><strong>Status:</strong> <?= esc($ticket['status']) ?></p>
  </div>
</body>
</html>
