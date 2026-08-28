<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin', 'mahasiswa']);

$pageTitle = 'Ambil Mata Kuliah';
$error = '';

// Daftar mahasiswa (khusus admin boleh pilih siapa saja, mahasiswa otomatis dirinya sendiri)
if (isAdmin()) {
    $daftarMahasiswa = $pdo->query("SELECT nim, nama FROM mahasiswa ORDER BY nama")->fetchAll();
} else {
    $daftarMahasiswa = [];
}

// Mata kuliah yang masih ada kuota tersisa
$terpakai = $pdo->query("SELECT kode_mk, COUNT(*) AS jumlah FROM krs GROUP BY kode_mk")->fetchAll(PDO::FETCH_KEY_PAIR);
$semuaMk = $pdo->query("SELECT * FROM mata_kuliah ORDER BY nama_mk")->fetchAll();
$mkTersedia = array_filter($semuaMk, function ($mk) use ($terpakai) {
    $sisa = $mk['kuota'] - ($terpakai[$mk['kode_mk']] ?? 0);
    return $sisa > 0;
});

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = isAdmin() ? trim($_POST['nim'] ?? '') : currentNim();
    $kodeMk = trim($_POST['kode_mk'] ?? '');
    $semester = trim($_POST['semester'] ?? '');

    if ($nim === '' || $kodeMk === '' || $semester === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        // Cek kuota mata kuliah masih tersedia (validasi ulang di server, anti race condition sederhana)
        $stmtMk = $pdo->prepare("SELECT kuota FROM mata_kuliah WHERE kode_mk = ?");
        $stmtMk->execute([$kodeMk]);
        $mk = $stmtMk->fetch();

        $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM krs WHERE kode_mk = ?");
        $stmtCount->execute([$kodeMk]);
        $jumlahTerpakai = $stmtCount->fetchColumn();

        if (!$mk) {
            $error = 'Mata kuliah tidak ditemukan.';
        } elseif ($jumlahTerpakai >= $mk['kuota']) {
            $error = 'Kuota mata kuliah sudah penuh.';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO krs (nim, kode_mk, semester, tanggal_ambil, status) VALUES (?,?,?,CURDATE(),'aktif')");
                $stmt->execute([$nim, $kodeMk, $semester]);
                setFlash('success', 'Mata kuliah berhasil diambil. Kuota otomatis berkurang.');
                redirect('krs/index.php');
            } catch (PDOException $e) {
                // Duplicate entry (unique constraint nim+kode_mk+semester)
                $error = 'Mata kuliah ini sudah pernah diambil pada semester tersebut.';
            }
        }
    }
}

require_once '../includes/header.php';
?>
<div class="card">
  <div class="card-header bg-white fw-semibold"><i class="bi bi-journal-plus me-1"></i>Ambil Mata Kuliah (Transaksi KRS)</div>
  <div class="card-body">
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= clean($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="row g-3">
        <?php if (isAdmin()): ?>
        <div class="col-md-6">
          <label class="form-label">Mahasiswa</label>
          <select name="nim" class="form-select" required>
            <option value="">-- Pilih Mahasiswa --</option>
            <?php foreach ($daftarMahasiswa as $m): ?>
              <option value="<?= clean($m['nim']) ?>"><?= clean($m['nim']) ?> - <?= clean($m['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>
        <div class="col-md-6">
          <label class="form-label">Mata Kuliah</label>
          <select name="kode_mk" class="form-select" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            <?php foreach ($mkTersedia as $mk):
              $sisa = $mk['kuota'] - ($terpakai[$mk['kode_mk']] ?? 0);
            ?>
              <option value="<?= clean($mk['kode_mk']) ?>"><?= clean($mk['nama_mk']) ?> (<?= $mk['sks'] ?> SKS - sisa <?= $sisa ?> kursi)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Semester</label>
          <input type="text" name="semester" class="form-control" placeholder="Contoh: Ganjil 2025/2026" required>
        </div>
      </div>
      <div class="mt-4">
        <button class="btn btn-brand"><i class="bi bi-save me-1"></i>Simpan KRS</button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
    <?php if (empty($mkTersedia)): ?>
      <div class="alert alert-warning mt-3 mb-0">Semua mata kuliah sedang penuh kuotanya.</div>
    <?php endif; ?>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
