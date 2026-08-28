<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'config/database.php';
requireLogin();

$pageTitle = 'Dashboard';

if (isAdmin()) {
    $totalMahasiswa = $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
    $totalMatkul    = $pdo->query("SELECT COUNT(*) FROM mata_kuliah")->fetchColumn();
    $krsAktif       = $pdo->query("SELECT COUNT(*) FROM krs WHERE status = 'aktif'")->fetchColumn();
    $krsSelesai     = $pdo->query("SELECT COUNT(*) FROM krs WHERE status = 'selesai'")->fetchColumn();

    $stmt = $pdo->query("
        SELECT k.id, m.nama, m.nim, mk.nama_mk, k.semester, k.status, k.tanggal_ambil
        FROM krs k
        JOIN mahasiswa m ON m.nim = k.nim
        JOIN mata_kuliah mk ON mk.kode_mk = k.kode_mk
        ORDER BY k.id DESC LIMIT 8
    ");
    $recentKrs = $stmt->fetchAll();
} else {
    $nim = currentNim();
    $stmtM = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
    $stmtM->execute([$nim]);
    $mhs = $stmtM->fetch();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM krs WHERE nim = ? AND status='aktif'");
    $stmt->execute([$nim]);
    $krsAktifSaya = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM krs WHERE nim = ? AND status='selesai'");
    $stmt->execute([$nim]);
    $krsSelesaiSaya = $stmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT mk.nama_mk, mk.sks, k.semester, k.status, k.nilai
        FROM krs k JOIN mata_kuliah mk ON mk.kode_mk = k.kode_mk
        WHERE k.nim = ? ORDER BY k.id DESC
    ");
    $stmt->execute([$nim]);
    $krsSaya = $stmt->fetchAll();
}

require_once 'includes/header.php';
?>

<?php if (isAdmin()): ?>
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="card stat-card bg-brand1 p-3">
      <div class="d-flex justify-content-between align-items-center">
        <div><div class="small opacity-75">Total Mahasiswa</div><div class="fs-3 fw-bold"><?= $totalMahasiswa ?></div></div>
        <i class="bi bi-people-fill stat-icon"></i>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card stat-card bg-brand2 p-3">
      <div class="d-flex justify-content-between align-items-center">
        <div><div class="small opacity-75">Mata Kuliah</div><div class="fs-3 fw-bold"><?= $totalMatkul ?></div></div>
        <i class="bi bi-journal-bookmark-fill stat-icon"></i>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card stat-card bg-brand3 p-3">
      <div class="d-flex justify-content-between align-items-center">
        <div><div class="small opacity-75">KRS Aktif</div><div class="fs-3 fw-bold"><?= $krsAktif ?></div></div>
        <i class="bi bi-hourglass-split stat-icon"></i>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card stat-card bg-brand4 p-3">
      <div class="d-flex justify-content-between align-items-center">
        <div><div class="small opacity-75">KRS Selesai</div><div class="fs-3 fw-bold"><?= $krsSelesai ?></div></div>
        <i class="bi bi-check-circle-fill stat-icon"></i>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header bg-white fw-semibold"><i class="bi bi-clock-history me-1"></i>Transaksi KRS Terbaru</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead><tr><th>NIM</th><th>Nama</th><th>Mata Kuliah</th><th>Semester</th><th>Tanggal</th><th>Status</th></tr></thead>
      <tbody>
        <?php if (empty($recentKrs)): ?>
          <tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi KRS.</td></tr>
        <?php else: foreach ($recentKrs as $r): ?>
          <tr>
            <td><?= clean($r['nim']) ?></td>
            <td><?= clean($r['nama']) ?></td>
            <td><?= clean($r['nama_mk']) ?></td>
            <td><?= clean($r['semester']) ?></td>
            <td><?= clean($r['tanggal_ambil']) ?></td>
            <td><span class="badge badge-status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php else: ?>

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="card p-3">
      <h5 class="mb-3"><i class="bi bi-person-badge me-1"></i>Profil Saya</h5>
      <p class="mb-1"><strong>NIM</strong>: <?= clean($mhs['nim']) ?></p>
      <p class="mb-1"><strong>Nama</strong>: <?= clean($mhs['nama']) ?></p>
      <p class="mb-1"><strong>Prodi</strong>: <?= clean($mhs['prodi']) ?></p>
      <p class="mb-0"><strong>Angkatan</strong>: <?= clean($mhs['angkatan']) ?></p>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card stat-card bg-brand3 p-3 h-100">
      <div class="small opacity-75">KRS Aktif</div>
      <div class="fs-2 fw-bold"><?= $krsAktifSaya ?></div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card stat-card bg-brand4 p-3 h-100">
      <div class="small opacity-75">KRS Selesai</div>
      <div class="fs-2 fw-bold"><?= $krsSelesaiSaya ?></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
    <span><i class="bi bi-card-checklist me-1"></i>KRS Saya</span>
    <a href="krs/tambah.php" class="btn btn-sm btn-brand"><i class="bi bi-plus-lg me-1"></i>Ambil Mata Kuliah</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead><tr><th>Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Status</th><th>Nilai</th></tr></thead>
      <tbody>
        <?php if (empty($krsSaya)): ?>
          <tr><td colspan="5" class="text-center text-muted py-3">Belum ada mata kuliah yang diambil.</td></tr>
        <?php else: foreach ($krsSaya as $r): ?>
          <tr>
            <td><?= clean($r['nama_mk']) ?></td>
            <td><?= clean($r['sks']) ?></td>
            <td><?= clean($r['semester']) ?></td>
            <td><span class="badge badge-status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
            <td><?= $r['nilai'] ? clean($r['nilai']) : '-' ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
