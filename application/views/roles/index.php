<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-light"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<div class="row">
  <div class="col-md-4 mb-3">
    <div class="card p-3">
      <h6><?= $edit_role ? 'Ubah Role' : 'Tambah Role'; ?></h6>
      <form method="post" action="<?= base_url($edit_role ? 'roles/update/' . $edit_role['id'] : 'roles/store'); ?>">
        <input type="text" name="role_name" class="form-control mb-2" placeholder="Nama role" required value="<?= $edit_role ? html_escape($edit_role['role_name']) : ''; ?>">
        <button type="submit" class="btn btn-pink btn-sm">Simpan</button>
        <?php if ($edit_role): ?><a href="<?= base_url('roles'); ?>" class="btn btn-outline-secondary btn-sm">Batal</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card p-3">
      <table class="table align-items-center mb-0">
        <tr><th>Nama Role</th><th>Aksi</th></tr>
        <?php foreach ($roles as $r): ?>
        <tr>
          <td><?= html_escape($r['role_name']); ?></td>
          <td>
            <a href="<?= base_url('roles/access/' . $r['id']); ?>" class="btn btn-sm btn-info mb-0">Hak Akses</a>
            <a href="<?= base_url('roles/index/' . $r['id']); ?>" class="btn btn-sm btn-warning mb-0">Edit</a>
            <?php if ($r['id'] != 1): ?>
              <a href="<?= base_url('roles/delete/' . $r['id']); ?>" class="btn btn-sm btn-danger mb-0" onclick="return confirm('Hapus role ini?')">Hapus</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>