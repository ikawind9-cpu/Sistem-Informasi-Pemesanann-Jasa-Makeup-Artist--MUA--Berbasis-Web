<div class="card p-4" style="max-width: 600px;">
    <form method="post" enctype="multipart/form-data" action="<?= base_url('admin/layanan/simpan'); ?>">
    <input type="hidden" name="id_layanan" value="<?= $layanan ? $layanan['id_layanan'] : ''; ?>">

    <div class="mb-3">
      <label class="form-label">Nama Layanan</label>
      <input type="text" name="nama_layanan" class="form-control" maxlength="100" required
             value="<?= $layanan ? html_escape($layanan['nama_layanan']) : ''; ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control" rows="3"><?= $layanan ? html_escape($layanan['deskripsi']) : ''; ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Harga (Rp)</label>
      <input type="number" name="harga" class="form-control" min="0" required
             value="<?= $layanan ? $layanan['harga'] : ''; ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Durasi (menit)</label>
      <input type="number" name="durasi_menit" class="form-control" min="1" required
             value="<?= $layanan ? $layanan['durasi_menit'] : '60'; ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="aktif">aktif</option>
        <option value="nonaktif" <?= $layanan && $layanan['status'] == 'nonaktif' ? 'selected' : ''; ?>>nonaktif</option>
      </select>
    </div>

        <div class="mb-3">
      <label class="form-label">Foto (jpg, png, webp, maksimal 2 MB)</label>
      <?php if ($layanan && $layanan['foto']): ?>
        <div class="mb-2">
          <img src="<?= base_url('uploads/layanan/' . $layanan['foto']); ?>" width="120" class="rounded">
        </div>
      <?php endif; ?>
      <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>

    <button type="submit" class="btn btn-pink">Simpan</button>
    <a href="<?= base_url('admin/layanan'); ?>" class="btn btn-outline-secondary">Batal</a>
  </form>
</div>