<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1>Pengguna</h1></div>
<form class="d-flex gap-2 mb-4" method="get" action="<?= site_url('users') ?>">
  <input class="form-control" name="q" value="<?= esc($q) ?>" placeholder="Cari nama atau email"><button class="btn btn-primary">Cari</button>
</form>
<div class="table-responsive"><table class="table table-hover align-middle">
  <thead><tr><th>Nama</th><th>Email</th><th>Event diikuti</th><th>Role</th><th class="text-end">Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): $self = (int) $u['id'] === (int) session('user_id') ?>
    <tr>
      <td><?= esc($u['name']) ?></td><td><?= esc($u['email']) ?></td><td><?= $u['registrations'] ?></td>
      <td>
        <?php if ($self): ?><?= esc($u['role']) ?> (kamu)
        <?php else: ?>
          <form method="post" action="<?= site_url("users/{$u['id']}/role") ?>" class="d-flex gap-2">
            <?= csrf_field() ?>
            <select class="form-select form-select-sm w-auto" name="role" aria-label="Role">
              <?php foreach (['user', 'admin'] as $r): ?><option <?= $u['role'] === $r ? 'selected' : '' ?>><?= $r ?></option><?php endforeach ?>
            </select>
            <button class="btn btn-sm btn-primary">Simpan</button>
          </form>
        <?php endif ?>
      </td>
      <td class="text-end">
        <?php if (! $self): ?><form method="post" action="<?= site_url("users/{$u['id']}/delete") ?>" onsubmit="return confirm('Hapus pengguna ini beserta pendaftarannya?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form><?php endif ?>
      </td>
    </tr>
  <?php endforeach ?>
  <?php if (! $users): ?><tr><td colspan="5">Pengguna tidak ditemukan.</td></tr><?php endif ?>
  </tbody>
</table></div>
<?php if ($pager->getPageCount() > 1): ?><?= $pager->only(['q'])->links('default', 'bootstrap') ?><?php endif ?>
<?= $this->endSection() ?>
