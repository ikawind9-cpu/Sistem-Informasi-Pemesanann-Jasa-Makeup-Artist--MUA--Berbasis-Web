<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
  <div class="sidenav-header">
    <a class="navbar-brand m-0" href="<?= base_url('admin/dashboard'); ?>">
      <span class="ms-1 font-weight-bold">Makeovera</span>
    </a>
  </div>
  <hr class="horizontal dark mt-0">
  <div class="collapse navbar-collapse w-auto">
    <ul class="navbar-nav">
      <?php foreach (get_user_menus() as $m): ?>
      <li class="nav-item">
        <a class="nav-link <?= strpos(uri_string(), $m['url']) === 0 ? 'active' : ''; ?>" href="<?= base_url($m['url']); ?>">
          <i class="<?= $m['icon']; ?> text-dark me-2"></i>
          <span class="nav-link-text ms-1"><?= html_escape($m['title']); ?></span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</aside>