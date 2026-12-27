<div class="card p-3 col-md-8">
  <?= validation_errors('<div class="alert alert-light">', '</div>'); ?>
  <form method="post" action="<?= base_url($user ? 'users/update/' . $user['id'] : 'users/store'); ?>">
    <label>Nama</label>
    <input type="text" name="name" class="form-control mb-2" required value="<?= $user ? html_escape($user['name']) : ''; ?>">
    <label>Email</label>
    <input type="email" name="email" class="form-control mb-2" required value="<?= $user ? html_escape($user['email']) : ''; ?>">
    <label>Password <?= $user ? '(kosongkan jika tidak diubah)' : ''; ?></label>
    <input type="password" name="password" class="form-control mb-2" autocomplete="new-password" <?= $user ? '' : 'required'; ?>>
    <label>Role</label>
    <select name="role_id" class="form-control mb-2">
      <?php foreach ($roles as $r): ?>
        <option value="<?= $r['id']; ?>" <?= $user && $user['role_id'] == $r['id'] ? 'selected' : ''; ?>><?= html_escape($r['role_name']); ?></option>
      <?php endforeach; ?>
    </select>
    <label>Status</label>
    <select name="is_active" class="form-control mb-3">
      <option value="1">Aktif</option>
      <option value="0" <?= $user && !$user['is_active'] ? 'selected' : ''; ?>>Nonaktif</option>
    </select>
    <button type="submit" class="btn btn-pink btn-sm">Simpan</button>
    <a href="<?= base_url('users'); ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
  </form>
</div>