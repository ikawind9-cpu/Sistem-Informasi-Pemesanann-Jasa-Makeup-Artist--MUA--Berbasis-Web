<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cek Status - Makeovera</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #fdf2f5; }
    .brand { color: #d97a96; }
    .card { max-width: 500px; border: 0; border-radius: 16px; box-shadow: 0 2px 10px rgba(217,122,150,.12); }
    .btn-pink { background: #e8a0b4; border: 0; color: #fff; }
    .btn-pink:hover { background: #d97a96; color: #fff; }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="card mx-auto p-4">
    <h4 class="brand text-center">Cek Status Pesanan</h4>

    <form method="get" action="<?= base_url('cek'); ?>" class="d-flex gap-2 my-3">
      <input type="text" name="kode" class="form-control" placeholder="Kode booking" value="<?= html_escape($kode); ?>" required>
      <button type="submit" class="btn btn-pink">Cek</button>
    </form>

    <?php if ($kode !== '' && !$pesanan): ?>
      <div class="alert alert-danger">Kode booking tidak ditemukan.</div>
    <?php endif; ?>

    <?php if ($pesanan): ?>
      <p class="mb-1">Layanan: <?= html_escape($pesanan['nama_layanan']); ?></p>
      <p class="mb-1">Tanggal: <?= date('d-m-Y', strtotime($pesanan['tanggal_acara'])); ?>, jam <?= substr($pesanan['jam_acara'], 0, 5); ?></p>
      <p class="mb-1">Total: Rp <?= number_format($pesanan['total_harga'], 0, ',', '.'); ?></p>
      <p>Status: <?= $pesanan['status']; ?></p>
            <?php if ($pesanan['status'] == 'dikonfirmasi'): ?>
        <p class="small text-muted">Pelunasan dilakukan setelah makeup selesai.</p>
        <a href="<?= base_url('bayar/index/' . $pesanan['kode_booking']); ?>" class="btn btn-pink mb-3">Bayar Pelunasan</a>
      <?php endif; ?>
    <?php endif; ?>

    <a href="<?= base_url(); ?>" class="btn btn-outline-secondary">Kembali ke Beranda</a>
  </div>
</div>
</body>
</html>