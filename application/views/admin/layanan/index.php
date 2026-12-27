<?php if ($this->session->flashdata('sukses')): ?>
  <div class="alert alert-success"><?= $this->session->flashdata('sukses'); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
<?php endif; ?>

<div class="card p-3">
  <div class="mb-3">
    <a href="<?= base_url('admin/layanan/tambah'); ?>" class="btn btn-pink">
      <i class="bi bi-plus-lg me-1"></i>Tambah Layanan
    </a>
  </div>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Layanan</th>
          <th>Harga</th>
          <th>Durasi</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($layanan as $l): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= html_escape($l['nama_layanan']); ?></td>
          <td>Rp <?= number_format($l['harga'], 0, ',', '.'); ?></td>
          <td><?= $l['durasi_menit']; ?> menit</td>
          <td><?= $l['status']; ?></td>
          <td class="text-nowrap">
            <a href="<?= base_url('admin/layanan/edit/' . $l['id_layanan']); ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form method="post" action="<?= base_url('admin/layanan/hapus/' . $l['id_layanan']); ?>" class="d-inline" onsubmit="return confirm('Hapus layanan ini?');">
              <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>