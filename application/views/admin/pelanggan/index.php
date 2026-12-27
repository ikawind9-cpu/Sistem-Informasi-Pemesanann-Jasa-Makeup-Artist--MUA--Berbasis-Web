<div class="card p-3">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>No HP</th>
          <th>Email</th>
          <th>Alamat</th>
          <th>Jumlah Pesanan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$pelanggan): ?>
        <tr><td colspan="6" class="text-center text-muted">Belum ada pelanggan.</td></tr>
        <?php endif; ?>

        <?php $no = 1; foreach ($pelanggan as $p): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= html_escape($p['nama']); ?></td>
          <td><?= html_escape($p['no_hp']); ?></td>
          <td><?= $p['email'] ? html_escape($p['email']) : '-'; ?></td>
          <td><?= $p['alamat'] ? html_escape($p['alamat']) : '-'; ?></td>
          <td><?= $p['jumlah_pesanan']; ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>