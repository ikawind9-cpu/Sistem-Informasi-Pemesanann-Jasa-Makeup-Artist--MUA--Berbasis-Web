<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pembayaran - Makeovera</title>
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
<div class="container py-4">
  <div class="card mx-auto p-4">
    <h4 class="brand">Pembayaran</h4>
    <p class="mb-1">Kode booking: <?= html_escape($pesanan['kode_booking']); ?></p>
    <p>Total: Rp <?= number_format($pesanan['total_harga'], 0, ',', '.'); ?></p>

    <?php if ($this->session->flashdata('sukses')): ?>
      <div class="alert alert-success"><?= $this->session->flashdata('sukses'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <?php if ($pesanan['status'] == 'dikonfirmasi'): ?>
      <p class="mb-1">Transfer Bank BNI</p>
      <h5>1883543320</h5>
      <p>a.n. Windi Wulandari Ika</p>

      <?php if ($pesanan['bukti_bayar']): ?>
        <div class="alert alert-info">Bukti sudah dikirim. Kamu bisa kirim ulang kalau salah.</div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data" action="<?= base_url('bayar/simpan/' . $pesanan['kode_booking']); ?>">
        <label class="form-label">Upload bukti bayar (jpg/png, maksimal 2 MB)</label>
        <input type="file" name="bukti" class="form-control mb-3" accept=".jpg,.jpeg,.png" required>
        <button type="submit" class="btn btn-pink">Kirim Bukti</button>
      </form>
    <?php else: ?>
      <p>Status pesanan: <?= $pesanan['status']; ?></p>
    <?php endif; ?>

    <a href="<?= base_url(); ?>" class="btn btn-outline-secondary mt-3">Kembali ke Beranda</a>
  </div>
</div>
</body>
</html>