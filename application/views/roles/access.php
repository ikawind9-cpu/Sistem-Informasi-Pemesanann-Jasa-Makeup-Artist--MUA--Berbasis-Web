<div class="card p-3">
  <h6>Hak Akses: <?= html_escape($role['role_name']); ?></h6>
  <table class="table align-items-center">
    <tr><th>Menu</th><th>URL</th><th>Status</th></tr>
    <?php foreach ($all_menus as $m): $boleh = has_access($role['id'], $m['id']); ?>
    <tr>
      <td><?= html_escape($m['title']); ?></td>
      <td>/<?= html_escape($m['url']); ?></td>
      <td>
        <a href="<?= base_url('roles/toggle/' . $role['id'] . '/' . $m['id']); ?>" class="btn btn-sm mb-0 <?= $boleh ? 'btn-success' : 'btn-outline-secondary'; ?>">
          <?= $boleh ? 'Diizinkan' : 'Diblokir'; ?>
        </a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
  <a href="<?= base_url('roles'); ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>