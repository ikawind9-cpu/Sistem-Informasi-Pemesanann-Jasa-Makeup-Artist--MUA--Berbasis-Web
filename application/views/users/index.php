<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-light"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<div class="card p-3">
  <div><a href="<?= base_url('users/create'); ?>" class="btn btn-pink btn-sm">+ Tambah User</a></div>
  <div class="table-responsive">
    <table class="table align-items-center mb-0">
      <tr><th>Nama & Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><?= html_escape($u['name']); ?><br><small><?= html_escape($u['email']); ?></small></td>
        <td><?= html_escape($u['role_name']); ?></td>
        <td><?= $u['is_active'] ? 'Aktif' : 'Nonaktif'; ?></td>
        <td>
          <a href="<?= base_url('users/edit/' . $u['id']); ?>" class="btn btn-sm btn-warning mb-0">Edit</a>
          <?php if ($u['id'] != $this->session->userdata('user_id')): ?>
            <a href="<?= base_url('users/delete/' . $u['id']); ?>" class="btn btn-sm btn-danger mb-0" onclick="return confirm('Hapus user ini?')">Hapus</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>