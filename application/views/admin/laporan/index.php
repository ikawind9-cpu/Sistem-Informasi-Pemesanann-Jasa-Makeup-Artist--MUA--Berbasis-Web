<style>
  @media print {
    .sidebar, .no-print { display: none !important; }
    .konten { margin-left: 0; }
  }
</style>

<div class="card p-3">
  <form method="get" action="<?= base_url('admin/laporan'); ?>" class="row g-2 mb-3 no-print">
    <div class="col-md-3">
      <label class="form-label small">Dari tanggal</label>
      <input type="date" name="dari" class="form-control" value="<?= html_escape($dari); ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label small">Sampai tanggal</label>
      <input type="date" name="sampai" class="form-control" value="<?= html_escape($sampai); ?>">
    </div>
    <div class="col-md-6 align-self-end">
      <button type="submit" class="btn btn-pink">Tampilkan</button>
      <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Cetak</button>
    </div>
  </form>

  <p>Periode: <?= date('d-m-Y', strtotime($dari)); ?> s/d <?= date('d-m-Y', strtotime($sampai)); ?></p>

  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Tanggal</th>
          <th>Pelanggan</th>
          <th>Layanan</th>
          <th>Status</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php $pendapatan = 0; ?>
        <?php if (!$laporan): ?>
        <tr><td colspan="6" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr>
        <?php endif; ?>

        <?php foreach ($laporan as $l): ?>
        <?php if ($l['status'] == 'selesai') { $pendapatan += $l['total_harga']; } ?>
        <tr>
          <td><?= html_escape($l['kode_booking']); ?></td>
          <td><?= date('d-m-Y', strtotime($l['tanggal_acara'])); ?></td>
          <td><?= html_escape($l['nama']); ?></td>
          <td><?= html_escape($l['nama_layanan']); ?></td>
          <td><?= $l['status']; ?></td>
          <td>Rp <?= number_format($l['total_harga'], 0, ',', '.'); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <p class="mb-0">Total pendapatan (status selesai): Rp <?= number_format($pendapatan, 0, ',', '.'); ?></p>
</div>