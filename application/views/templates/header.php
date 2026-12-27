<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($title) ? $title : $judul; ?> - Makeovera Admin</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="<?= base_url('assets/css/nucleo-icons.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/nucleo-svg.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/argon-dashboard.css'); ?>" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #fdf2f5 !important; }
    .latar-pink { background: #e8a0b4; }
    .btn-pink { background: #e8a0b4; color: #fff; }
    .btn-pink:hover { background: #d97a96; color: #fff; }
    .navbar-vertical .navbar-collapse { height: auto !important; max-height: calc(100vh - 120px); overflow-y: auto; }
    @media print {
      .sidenav, .navbar-main, .latar-pink, .no-print { display: none !important; }
      .main-content { margin-left: 0 !important; }
    }
  </style>
</head>
<body class="g-sidenav-show">
<div class="min-height-300 latar-pink position-absolute w-100"></div>