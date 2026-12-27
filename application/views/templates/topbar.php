<main class="main-content position-relative border-radius-lg">
  <nav class="navbar navbar-main px-0 mx-4 shadow-none">
    <div class="container-fluid py-1 px-3">
      <h6 class="font-weight-bolder text-white mb-0"><?= isset($title) ? $title : $judul; ?></h6>
      <div class="d-flex align-items-center">
        <a href="javascript:;" class="text-white d-xl-none me-3" id="iconNavbarSidenav"><i class="bi bi-list fs-4"></i></a>
        <span class="text-white text-sm me-3"><?= html_escape($this->session->userdata('name')); ?></span>
        <a href="<?= base_url('auth/logout'); ?>" class="btn btn-sm bg-gradient-danger mb-0">Logout</a>
      </div>
    </div>
  </nav>
  <div class="container-fluid py-4">