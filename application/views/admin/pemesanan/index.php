<?php if ($this->session->flashdata('sukses')): ?>
  <div class="alert alert-success"><?= $this->session->flashdata('sukses'); ?></div>
<?php endif; ?>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Pelanggan</th>
          <th>Layanan</th>
          <th>Jadwal</th>
          <th>Lokasi</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$pemesanan): ?>
        <tr><td colspan="7" class="text-center text-muted">Belum ada pemesanan.</td></tr>
        <?php endif; ?>

        <?php foreach ($pemesanan as $p): ?>
        <tr>
          <td><?= html_escape($p['kode_booking']); ?></td>
          <td><?= html_escape($p['nama']); ?><br><small class="text-muted"><?= html_escape($p['no_hp']); ?></small></td>
          <td><?= html_escape($p['nama_layanan']); ?></td>
          <td><?= date('d-m-Y', strtotime($p['tanggal_acara'])); ?><br><small><?= substr($p['jam_acara'], 0, 5); ?></small></td>
          <td><?= html_escape($p['lokasi']); ?></td>
          <td>Rp <?= number_format($p['total_harga'], 0, ',', '.'); ?></td>
          <td>
            <?php if ($p['bukti_bayar']): ?>
              <a href="<?= base_url('uploads/bukti/' . $p['bukti_bayar']); ?>" target="_blank" class="d-block small mb-1">Lihat bukti bayar</a>
            <?php endif; ?>
            <form method="post" action="<?= base_url('admin/pemesanan/status/' . $p['id_pemesanan']); ?>">
              <select name="status" class="form-select form-select-sm" style="min-width: 140px;" onchange="this.form.submit()">
                <?php foreach (['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'] as $s): ?>
                <option value="<?= $s; ?>" <?= $p['status'] == $s ? 'selected' : ''; ?>><?= $s; ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>