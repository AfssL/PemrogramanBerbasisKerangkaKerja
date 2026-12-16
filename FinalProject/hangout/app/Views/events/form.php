<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-head"><h1><?= $event ? 'Edit event' : 'Tambah event' ?></h1></div>
<form class="sheet" method="post" enctype="multipart/form-data" action="<?= site_url('events/save' . ($event ? '/' . $event['id'] : '')) ?>">
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-12"><label class="form-label" for="title">Judul</label>
      <input class="form-control" id="title" name="title" required value="<?= esc(old('title', $event['title'] ?? '')) ?>"></div>
    <?php foreach (['community_id' => ['Komunitas', $communities], 'category_id' => ['Kategori', $categories]] as $field => [$label, $options]): ?>
      <div class="col-md-6"><label class="form-label" for="<?= $field ?>"><?= $label ?></label>
        <select class="form-select" id="<?= $field ?>" name="<?= $field ?>" required>
          <option value="">Pilih...</option>
          <?php foreach ($options as $o): ?><option value="<?= $o['id'] ?>" <?= old($field, $event[$field] ?? '') == $o['id'] ? 'selected' : '' ?>><?= esc($o['name']) ?></option><?php endforeach ?>
        </select></div>
    <?php endforeach ?>
    <div class="col-md-5"><label class="form-label" for="location">Lokasi</label>
      <input class="form-control" id="location" name="location" required value="<?= esc(old('location', $event['location'] ?? '')) ?>"></div>
    <div class="col-md-4"><label class="form-label" for="event_date">Jadwal</label>
      <input class="form-control" type="datetime-local" id="event_date" name="event_date" required value="<?= esc(old('event_date', $event ? date('Y-m-d\TH:i', strtotime($event['event_date'])) : '')) ?>"></div>
    <div class="col-md-3"><label class="form-label" for="quota">Kuota</label>
      <input class="form-control" type="number" min="1" id="quota" name="quota" required value="<?= esc(old('quota', $event['quota'] ?? '')) ?>"></div>
    <div class="col-12"><label class="form-label" for="description">Deskripsi</label>
      <textarea class="form-control" id="description" name="description" rows="4" required><?= esc(old('description', $event['description'] ?? '')) ?></textarea></div>
    <div class="col-12"><label class="form-label" for="poster">Poster (opsional, JPG/PNG/WEBP maksimal 2 MB, rasio 4:5 paling pas)</label>
      <input class="form-control" type="file" id="poster" name="poster" accept="image/jpeg,image/png,image/webp">
      <?php if (! empty($event['poster'])): ?>
        <div class="form-check mt-2"><input class="form-check-input" type="checkbox" id="remove_poster" name="remove_poster" value="1"><label class="form-check-label" for="remove_poster">Hapus poster yang sekarang</label></div>
      <?php endif ?></div>
    <div class="col-12"><button class="btn btn-primary">Simpan</button> <a class="btn btn-link" href="<?= site_url('events') ?>">Batal</a></div>
  </div>
</form>
<?= $this->endSection() ?>
