<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin']);

$pageTitle = 'Data Mahasiswa';

$keyword = trim($_GET['q'] ?? '');
if ($keyword !== '') {
    $stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim LIKE ? OR nama LIKE ? OR prodi LIKE ? ORDER BY nama ASC");
    $like = "%$keyword%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY nama ASC");
}
$data = $stmt->fetchAll();

// Ambil daftar NIM yang sudah punya akun login, untuk ditandai di tabel
$akunMap = $pdo->query("SELECT nim, username FROM users WHERE nim IS NOT NULL")->fetchAll(PDO::FETCH_KEY_PAIR);

require_once '../includes/header.php';
?>
<div class="card">
  <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
    <h5 class="mb-0"><i class="bi bi-people-fill me-1"></i>Data Mahasiswa</h5>
    <div class="d-flex gap-2">
      <form class="d-flex" method="GET">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari NIM/Nama/Prodi" value="<?= clean($keyword) ?>">
        <button class="btn btn-sm btn-outline-secondary ms-1"><i class="bi bi-search"></i></button>
      </form>
      <a href="tambah.php" class="btn btn-sm btn-brand"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead>
        <tr><th>NIM</th><th>Nama</th><th>JK</th><th>Prodi</th><th>Angkatan</th><th>No. HP</th><th>Akun Login</th><th class="text-end">Aksi</th></tr>
      </thead>
      <tbody>
        <?php if (empty($data)): ?>
          <tr><td colspan="8" class="text-center text-muted py-3">Data tidak ditemukan.</td></tr>
        <?php else: foreach ($data as $d): ?>
          <tr>
            <td><?= clean($d['nim']) ?></td>
            <td><?= clean($d['nama']) ?></td>
            <td><?= $d['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
            <td><?= clean($d['prodi']) ?></td>
            <td><?= clean($d['angkatan']) ?></td>
            <td><?= clean($d['no_hp']) ?></td>
            <td>
              <?php if (isset($akunMap[$d['nim']])): ?>
                <span class="badge bg-success"><?= clean($akunMap[$d['nim']]) ?></span>
              <?php else: ?>
                <span class="badge bg-danger">Belum ada</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <a href="akun.php?nim=<?= urlencode($d['nim']) ?>" class="btn btn-sm btn-outline-success" title="Kelola akun login"><i class="bi bi-key-fill"></i></a>
              <a href="edit.php?nim=<?= urlencode($d['nim']) ?>" class="btn btn-sm btn-outline-primary" title="Edit data"><i class="bi bi-pencil-square"></i></a>
              <a href="hapus.php?nim=<?= urlencode($d['nim']) ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Hapus data mahasiswa ini? Data KRS & akun login terkait juga akan terhapus.')"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
