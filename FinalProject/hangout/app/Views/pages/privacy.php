<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1>Privasi</h1></div>
<div style="max-width:42rem">
  <h2 class="h4">Data yang disimpan</h2>
  <p>Nama, email, password dalam bentuk hash, daftar event yang kamu ikuti beserta status presensinya, dan pesan yang kamu kirim lewat halaman Kontak.</p>
  <h2 class="h4 mt-4">Siapa yang bisa melihat</h2>
  <p>Admin HANGOUT bisa melihat nama, email, pendaftaran, presensi, dan pesanmu untuk keperluan penyelenggaraan event.</p>
  <h2 class="h4 mt-4">Cookie</h2>
  <p>HANGOUT memakai cookie untuk menjaga sesi login dan melindungi formulir. Tidak ada cookie iklan atau pelacak.</p>
  <h2 class="h4 mt-4">Menghapus data</h2>
  <p>Kirim permintaan lewat halaman <a href="<?= site_url('contact') ?>">Kontak</a>.</p>
</div>
<?= $this->endSection() ?>
