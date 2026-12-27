<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pesanan Terkirim - Makeovera</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #fdf2f5; }
    .brand { color: #d97a96; }
    .card { max-width: 450px; border: 0; border-radius: 16px; box-shadow: 0 2px 10px rgba(217,122,150,.12); }
    .btn-pink { background: #e8a0b4; border: 0; color: #fff; }
    .btn-pink:hover { background: #d97a96; color: #fff; }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="card mx-auto p-4 text-center">
    <h4 class="brand">Pesanan terkirim!</h4>
    <p>Kode booking kamu:</p>
    <h3><?= html_escape($this->session->flashdata('kode')); ?></h3>
    <p class="text-muted small">Simpan kode ini. Pesananmu menunggu konfirmasi admin.</p>
    <a href="<?= base_url(); ?>" class="btn btn-pink">Kembali ke Beranda</a>
  </div>
</div>
</body>
</html>