<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-light"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<div class="row">
  <div class="col-md-5 mb-3">
    <div class="card p-3">
      <h6><?= html_escape($user['name']); ?></h6>
      <p class="mb-1">Email: <?= html_escape($user['email']); ?></p>
      <p class="mb-0">Role: <?= html_escape($user['role_name']); ?></p>
    </div>
  </div>
  <div class="col-md-7">
    <div class="card p-3">
      <h6>Ganti Password</h6>
      <form method="post" action="<?= base_url('profile/password'); ?>">
        <input type="password" name="lama" class="form-control mb-2" placeholder="Password lama" required>
        <input type="password" name="baru" class="form-control mb-3" placeholder="Password baru (minimal 6 karakter)" minlength="6" required>
        <button type="submit" class="btn btn-pink btn-sm">Simpan</button>
      </form>
    </div>
  </div>
</div>