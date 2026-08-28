<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin']);

$pageTitle = 'Mata Kuliah';

$keyword = trim($_GET['q'] ?? '');
if ($keyword !== '') {
    $stmt = $pdo->prepare("SELECT * FROM mata_kuliah WHERE kode_mk LIKE ? OR nama_mk LIKE ? ORDER BY kode_mk ASC");
    $like = "%$keyword%";
    $stmt->execute([$like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM mata_kuliah ORDER BY kode_mk ASC");
}
$data = $stmt->fetchAll();

// Hitung berapa yang sudah diambil (terpakai dari kuota) untuk masing-masing MK
$terpakai = $pdo->query("SELECT kode_mk, COUNT(*) AS jumlah FROM krs GROUP BY kode_mk")->fetchAll(PDO::FETCH_KEY_PAIR);

require_once '../includes/header.php';
?>
<div class="card">
  <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
    <h5 class="mb-0"><i class="bi bi-journal-bookmark-fill me-1"></i>Data Mata Kuliah</h5>
    <div class="d-flex gap-2">
      <form class="d-flex" method="GET">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari kode/nama MK" value="<?= clean($keyword) ?>">
        <button class="btn btn-sm btn-outline-secondary ms-1"><i class="bi bi-search"></i></button>
      </form>
      <a href="tambah.php" class="btn btn-sm btn-brand"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead>
        <tr><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Dosen Pengampu</th><th>Kuota Tersisa</th><th class="text-end">Aksi</th></tr>
      </thead>
      <tbody>
        <?php if (empty($data)): ?>
          <tr><td colspan="6" class="text-center text-muted py-3">Data tidak ditemukan.</td></tr>
        <?php else: foreach ($data as $d):
            $sisa = $d['kuota'] - ($terpakai[$d['kode_mk']] ?? 0);
        ?>
          <tr>
            <td><?= clean($d['kode_mk']) ?></td>
            <td><?= clean($d['nama_mk']) ?></td>
            <td><?= clean($d['sks']) ?></td>
            <td><?= clean($d['dosen_pengampu']) ?></td>
            <td>
              <span class="badge <?= $sisa > 0 ? 'bg-success' : 'bg-danger' ?>"><?= $sisa ?> / <?= $d['kuota'] ?></span>
            </td>
            <td class="text-end">
              <a href="edit.php?kode=<?= urlencode($d['kode_mk']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
              <a href="hapus.php?kode=<?= urlencode($d['kode_mk']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus mata kuliah ini?')"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
