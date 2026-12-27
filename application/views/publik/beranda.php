<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Makeovera - Jasa Makeup MUA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #fdf2f5; }
    .brand, .harga { color: #d97a96; }
    .hero { background: #fff; padding: 70px 0; }
    .card { border: 0; border-radius: 16px; box-shadow: 0 2px 10px rgba(217,122,150,.12); }
    .btn-pink { background: #e8a0b4; border: 0; color: #fff; }
    .btn-pink:hover { background: #d97a96; color: #fff; }
  </style>
</head>
<body>

<nav class="navbar bg-white border-bottom">
  <div class="container">
    <span class="navbar-brand brand">Makeovera</span>
        <div>
      <a href="<?= base_url('cek'); ?>" class="btn btn-sm btn-outline-secondary me-2">Cek Status</a>
      <a href="#layanan" class="btn btn-sm btn-pink">Lihat Layanan</a>
    </div>
  </div>
</nav>

<div class="hero text-center">
  <div class="container">
    <h1 class="brand">Tampil Cantik di Hari Spesialmu</h1>
    <p class="text-muted">Jasa makeup untuk wisuda, pesta, lamaran, prewedding, dan pengantin.</p>
    <a href="#layanan" class="btn btn-pink">Pilih Layanan</a>
  </div>
</div>

<div class="container py-5" id="layanan">
  <h3 class="text-center mb-4">Layanan Kami</h3>
  <div class="row g-3">
    <?php foreach ($layanan as $l): ?>
    <div class="col-md-4">
      <div class="card h-100 p-3">
                <?php if ($l['foto']): ?>
          <img src="<?= base_url('uploads/layanan/' . $l['foto']); ?>" alt="<?= html_escape($l['nama_layanan']); ?>" class="rounded mb-3 w-100" style="height: 220px; object-fit: cover;">
        <?php endif; ?>
        <h5><?= html_escape($l['nama_layanan']); ?></h5>
        <p class="text-muted small"><?= html_escape($l['deskripsi']); ?></p>
        <p class="harga mb-1">Rp <?= number_format($l['harga'], 0, ',', '.'); ?></p>
        <p class="small">Durasi <?= $l['durasi_menit']; ?> menit</p>
        <a href="<?= base_url('booking/index/' . $l['id_layanan']); ?>" class="btn btn-pink mt-auto">Pesan Sekarang</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<footer class="text-center text-muted small py-4">Makeovera</footer>

</body>
</html>