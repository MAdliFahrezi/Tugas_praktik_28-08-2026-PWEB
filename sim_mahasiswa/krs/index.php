<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireLogin();

$pageTitle = 'Data KRS';
$statusFilter = $_GET['status'] ?? '';

if (isAdmin()) {
    $sql = "SELECT k.*, m.nama, mk.nama_mk, mk.sks
            FROM krs k
            JOIN mahasiswa m ON m.nim = k.nim
            JOIN mata_kuliah mk ON mk.kode_mk = k.kode_mk";
    $params = [];
    if ($statusFilter === 'aktif' || $statusFilter === 'selesai') {
        $sql .= " WHERE k.status = ?";
        $params[] = $statusFilter;
    }
    $sql .= " ORDER BY k.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
} else {
    $sql = "SELECT k.*, m.nama, mk.nama_mk, mk.sks
            FROM krs k
            JOIN mahasiswa m ON m.nim = k.nim
            JOIN mata_kuliah mk ON mk.kode_mk = k.kode_mk
            WHERE k.nim = ?";
    $params = [currentNim()];
    if ($statusFilter === 'aktif' || $statusFilter === 'selesai') {
        $sql .= " AND k.status = ?";
        $params[] = $statusFilter;
    }
    $sql .= " ORDER BY k.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
}
$data = $stmt->fetchAll();

require_once '../includes/header.php';
?>
<div class="card">
  <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
    <h5 class="mb-0"><i class="bi bi-card-checklist me-1"></i>Data KRS <?= isAdmin() ? '(Semua Mahasiswa)' : 'Saya' ?></h5>
    <div class="d-flex gap-2">
      <form class="d-flex" method="GET">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">Semua Status</option>
          <option value="aktif" <?= $statusFilter==='aktif'?'selected':'' ?>>Aktif</option>
          <option value="selesai" <?= $statusFilter==='selesai'?'selected':'' ?>>Selesai</option>
        </select>
      </form>
      <?php if (!isAdmin()): ?>
        <a href="tambah.php" class="btn btn-sm btn-brand"><i class="bi bi-plus-lg me-1"></i>Ambil Mata Kuliah</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead>
        <tr>
          <?php if (isAdmin()): ?><th>NIM</th><th>Nama</th><?php endif; ?>
          <th>Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Tgl Ambil</th><th>Status</th><th>Nilai</th><th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($data)): ?>
          <tr><td colspan="9" class="text-center text-muted py-3">Tidak ada data.</td></tr>
        <?php else: foreach ($data as $d): ?>
          <tr>
            <?php if (isAdmin()): ?>
              <td><?= clean($d['nim']) ?></td>
              <td><?= clean($d['nama']) ?></td>
            <?php endif; ?>
            <td><?= clean($d['nama_mk']) ?></td>
            <td><?= clean($d['sks']) ?></td>
            <td><?= clean($d['semester']) ?></td>
            <td><?= clean($d['tanggal_ambil']) ?></td>
            <td><span class="badge badge-status-<?= $d['status'] ?>"><?= ucfirst($d['status']) ?></span></td>
            <td><?= $d['nilai'] ? clean($d['nilai']) : '-' ?></td>
            <td class="text-end">
              <?php if (isAdmin() && $d['status'] === 'aktif'): ?>
                <a href="nilai.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-check2-square"></i> Input Nilai</a>
              <?php endif; ?>
              <?php if ($d['status'] === 'aktif'): ?>
                <a href="hapus.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Batalkan pengambilan mata kuliah ini?')"><i class="bi bi-x-circle"></i></a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
