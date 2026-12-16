<?php $pager->setSurroundCount(2) ?>
<nav aria-label="Halaman"><ul class="pagination">
  <?php foreach ($pager->links() as $link): ?>
    <li class="page-item <?= $link['active'] ? 'active' : '' ?>"><a class="page-link" href="<?= esc($link['uri'], 'attr') ?>"><?= esc($link['title']) ?></a></li>
  <?php endforeach ?>
</ul></nav>
