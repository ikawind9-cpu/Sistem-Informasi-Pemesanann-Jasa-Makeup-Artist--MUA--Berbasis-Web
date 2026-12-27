<div class="row g-3">
  <div class="col-6 col-lg-4">
    <div class="card p-3">
      <span class="text-muted small"><i class="bi bi-calendar-check me-1"></i>Total Pemesanan</span>
      <h2 class="mb-0"><?= $total; ?></h2>
    </div>
  </div>
  <div class="col-6 col-lg-4">
    <div class="card p-3">
      <span class="text-muted small"><i class="bi bi-hourglass-split me-1"></i>Menunggu</span>
      <h2 class="mb-0 text-warning"><?= $menunggu; ?></h2>
    </div>
  </div>
  <div class="col-6 col-lg-4">
    <div class="card p-3">
      <span class="text-muted small"><i class="bi bi-check-circle me-1"></i>Dikonfirmasi</span>
      <h2 class="mb-0 text-primary"><?= $konfirmasi; ?></h2>
    </div>
  </div>
  <div class="col-6 col-lg-4">
    <div class="card p-3">
      <span class="text-muted small"><i class="bi bi-stars me-1"></i>Selesai</span>
      <h2 class="mb-0 text-success"><?= $selesai; ?></h2>
    </div>
  </div>
  <div class="col-6 col-lg-4">
    <div class="card p-3">
      <span class="text-muted small"><i class="bi bi-brush me-1"></i>Jumlah Layanan</span>
      <h2 class="mb-0"><?= $layanan; ?></h2>
    </div>
  </div>
</div>