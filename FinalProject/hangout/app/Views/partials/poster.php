<?php /* Poster event: pakai gambar unggahan, kalau tidak ada dibuat otomatis. */ ?>
<?php if (! empty($e['poster'])): ?>
  <div class="poster"><img src="<?= base_url('uploads/posters/' . esc($e['poster'], 'url')) ?>" alt="Poster <?= esc($e['title'], 'attr') ?>"></div>
<?php else: ?>
  <div class="poster art art-<?= $e['id'] % 4 ?>" aria-hidden="true">
    <span class="art-cat"><?= esc($e['category']) ?></span>
    <span class="art-day"><?= date('d', strtotime($e['event_date'])) ?></span>
    <span class="art-month"><?= bulan($e['event_date']) ?> <?= date('Y', strtotime($e['event_date'])) ?></span>
  </div>
<?php endif ?>
