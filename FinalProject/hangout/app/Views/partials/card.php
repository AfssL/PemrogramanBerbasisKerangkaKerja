<a class="ev" href="<?= site_url('events/' . $e['id']) ?>">
  <?= view('partials/poster', ['e' => $e]) ?>
  <h3><?= esc($e['title']) ?></h3>
  <p><?= tanggal($e['event_date']) ?><br><?= esc($e['location']) ?></p>
  <p class="ev-meta">
    <?php if (strtotime($e['event_date']) <= time()): ?>Sudah lewat
    <?php elseif ($e['participants'] >= $e['quota']): ?>Kuota penuh
    <?php else: ?>Sisa <?= $e['quota'] - $e['participants'] ?> kursi<?php endif ?>
  </p>
</a>
