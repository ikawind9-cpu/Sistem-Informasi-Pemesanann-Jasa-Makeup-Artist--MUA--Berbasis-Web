<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Booking - Makeovera</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #fdf2f5; }
    .brand { color: #d97a96; }
    .card { max-width: 600px; border: 0; border-radius: 16px; box-shadow: 0 2px 10px rgba(217,122,150,.12); }
    .btn-pink { background: #e8a0b4; border: 0; color: #fff; }
    .btn-pink:hover { background: #d97a96; color: #fff; }
  </style>
</head>
<body>
<div class="container py-4">
  <div class="card mx-auto p-4">
    <h4 class="brand">Booking <?= html_escape($layanan['nama_layanan']); ?></h4>
    <p class="text-muted">Rp <?= number_format($layanan['harga'], 0, ',', '.'); ?></p>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('booking/simpan'); ?>">
      <input type="hidden" name="id_layanan" value="<?= $layanan['id_layanan']; ?>">

      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" maxlength="100" required>
      </div>
      <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="tel" name="no_hp" class="form-control" pattern="[0-9]+" maxlength="20" placeholder="08xxxxxxxxxx" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email (boleh kosong)</label>
        <input type="email" name="email" class="form-control" maxlength="100">
      </div>
      <div class="row">
        <div class="col-6 mb-3">
          <label class="form-label">Tanggal acara</label>
          <input type="date" name="tanggal_acara" class="form-control" min="<?= date('Y-m-d'); ?>" required>
        </div>
        <div class="col-6 mb-3">
          <label class="form-label">Jam</label>
          <input type="time" name="jam_acara" class="form-control" required>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <textarea name="lokasi" class="form-control" rows="2" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Catatan</label>
        <textarea name="catatan" class="form-control" rows="2"></textarea>
      </div>

      <button type="submit" class="btn btn-pink">Kirim Pesanan</button>
      <a href="<?= base_url(); ?>" class="btn btn-outline-secondary">Kembali</a>
    </form>
  </div>
</div>
</body>
</html>