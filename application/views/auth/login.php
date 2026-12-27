<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin - Makeovera</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #fdf2f5; }
    .card-login { max-width: 400px; border: 0; border-radius: 16px; }
    .brand { color: #d97a96; font-weight: 700; letter-spacing: 1px; }
    .btn-pink { background: #e8a0b4; border: 0; color: #fff; }
    .btn-pink:hover { background: #d97a96; color: #fff; }
  </style>
</head>
<body class="d-flex align-items-center vh-100">
  <div class="container">
    <div class="card card-login shadow-sm mx-auto p-4">
      <h3 class="text-center brand mb-1">Makeovera</h3>
      <p class="text-center text-muted small mb-4">Login Admin</p>

      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger py-2"><?= $this->session->flashdata('error'); ?></div>
      <?php endif; ?>

      <form method="post" action="<?= base_url('auth/proses'); ?>">
        <div class="mb-3">
                    <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-pink w-100">Masuk</button>
      </form>
    </div>
  </div>
</body>
</html>