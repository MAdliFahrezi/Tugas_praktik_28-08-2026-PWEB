<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? clean($pageTitle) . ' - ' : '' ?>SI Akademik Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= basePath() ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
  <div class="container-fluid px-3">
    <a class="navbar-brand fw-semibold" href="<?= basePath() ?>dashboard.php">
      <i class="bi bi-mortarboard-fill me-1"></i> SI Akademik Mahasiswa
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= basePath() ?>dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
        <?php if (isAdmin()): ?>
        <li class="nav-item"><a class="nav-link" href="<?= basePath() ?>mahasiswa/index.php"><i class="bi bi-people-fill me-1"></i>Data Mahasiswa</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= basePath() ?>matakuliah/index.php"><i class="bi bi-journal-bookmark-fill me-1"></i>Mata Kuliah</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="<?= basePath() ?>krs/index.php"><i class="bi bi-card-checklist me-1"></i>KRS</a></li>
      </ul>
      <span class="navbar-text text-white-50 me-3 small">
        <i class="bi bi-person-circle me-1"></i><?= clean($_SESSION['username'] ?? '') ?>
        <span class="badge bg-light text-dark ms-1"><?= clean(ucfirst($_SESSION['role'] ?? '')) ?></span>
      </span>
      <a href="<?= basePath() ?>logout.php" class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a>
    </div>
  </div>
</nav>
<div class="container-fluid py-4 px-3 px-md-4">
<?php $flash = getFlash(); if ($flash): ?>
  <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
    <?= clean($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
