<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1>Tentang HANGOUT</h1></div>
<div class="row g-4 gx-lg-5">
  <div class="col-lg-5">
    <p class="fs-4">HANGOUT mengumpulkan event komunitas kampus di satu tempat, supaya mahasiswa gampang menemukan kegiatan dan panitia gampang mengelola pesertanya.</p>
    <a class="btn btn-primary" href="<?= site_url('contact') ?>">Hubungi kami</a>
    <div class="sheet mt-4">
      <h2 class="h5">Pasang di HP atau laptop</h2>
      <p class="mb-2"><strong>Android / Chrome / Edge:</strong> tekan tombol "Pasang aplikasi" di bagian bawah halaman, atau menu browser lalu "Instal aplikasi".</p>
      <p class="mb-0"><strong>iPhone (Safari):</strong> tekan ikon Bagikan, lalu "Tambah ke Layar Utama".</p>
    </div>
  </div>
  <div class="col-lg-7">
    <h2 class="h3 mb-3">Pertanyaan umum</h2>
    <div class="accordion accordion-flush" id="faq">
      <?php foreach ([
          'Bagaimana cara mendaftar event?' => 'Buat akun, login, buka halaman event, lalu tekan "Daftar event".',
          'Bisakah pendaftaran dibatalkan?' => 'Bisa, selama event belum dimulai. Buka menu Event Saya lalu tekan "Batalkan".',
          'Di mana tiket saya?'             => 'Di menu Event Saya. Unduh PDF-nya dan tunjukkan kode tiket saat presensi.',
          'Bagaimana kalau kuota penuh?'    => 'Pendaftaran ditutup. Kursi terbuka lagi kalau ada peserta yang membatalkan.',
          'Saya ingin membuat komunitas.'   => 'Kirim pengajuan lewat halaman Kontak. Admin yang akan menambahkannya.',
      ] as $q => $a): $i = ($i ?? 0) + 1 ?>
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q<?= $i ?>"><?= esc($q) ?></button></h3>
          <div id="q<?= $i ?>" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body"><?= esc($a) ?></div></div>
        </div>
      <?php endforeach ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
