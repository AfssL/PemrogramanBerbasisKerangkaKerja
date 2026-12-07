<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h3 class="fw-bold text-tiketin-primary mb-3">Kelola Pengguna & Hak Akses (RBAC)</h3>
  <div class="card border-0 shadow-sm rounded-4 p-3">
    <table class="table align-middle">
      <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td>#<?= $u['id'] ?></td>
            <td><?= esc($u['name']) ?></td>
            <td><?= esc($u['email']) ?></td>
            <td><span class="badge bg-primary"><?= esc($u['role_name']) ?></span></td>
            <td><span class="badge <?= $u['status'] === 'Active' ? 'bg-success' : 'bg-danger' ?>"><?= esc($u['status']) ?></span></td>
            <td>
              <?php if ((int)$u['id'] !== (int)session()->get('user_id')): ?>
                <form action="<?= base_url('admin/users/' . $u['id'] . '/toggle') ?>" method="post">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-outline-secondary btn-sm rounded-3">Ubah Status</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
