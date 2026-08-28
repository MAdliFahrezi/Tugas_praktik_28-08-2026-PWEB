<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin']);

$pageTitle = 'Input Nilai';
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT k.*, m.nama, mk.nama_mk, mk.sks
    FROM krs k
    JOIN mahasiswa m ON m.nim = k.nim
    JOIN mata_kuliah mk ON mk.kode_mk = k.kode_mk
    WHERE k.id = ?
");
$stmt->execute([$id]);
$krs = $stmt->fetch();

if (!$krs) {
    setFlash('error', 'Data KRS tidak ditemukan.');
    redirect('krs/index.php');
}
if ($krs['status'] === 'selesai') {
    setFlash('error', 'KRS ini sudah dinilai sebelumnya.');
    redirect('krs/index.php');
}

$error = '';
$nilaiValid = ['A','AB','B','BC','C','D','E'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = trim($_POST['nilai'] ?? '');
    if (!in_array($nilai, $nilaiValid, true)) {
        $error = 'Nilai tidak valid.';
    } else {
        $stmt = $pdo->prepare("UPDATE krs SET nilai = ?, status = 'selesai' WHERE id = ?");
        $stmt->execute([$nilai, $id]);
        setFlash('success', 'Nilai berhasil disimpan. Transaksi KRS ditutup.');
        redirect('krs/index.php');
    }
}

require_once '../includes/header.php';
?>
<div class="card" style="max-width:520px;">
  <div class="card-header bg-white fw-semibold"><i class="bi bi-check2-square me-1"></i>Input Nilai (Penyelesaian Transaksi)</div>
  <div class="card-body">
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= clean($error) ?></div><?php endif; ?>
    <p class="mb-1"><strong>NIM</strong>: <?= clean($krs['nim']) ?></p>
    <p class="mb-1"><strong>Nama</strong>: <?= clean($krs['nama']) ?></p>
    <p class="mb-1"><strong>Mata Kuliah</strong>: <?= clean($krs['nama_mk']) ?> (<?= $krs['sks'] ?> SKS)</p>
    <p class="mb-3"><strong>Semester</strong>: <?= clean($krs['semester']) ?></p>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nilai Akhir</label>
        <select name="nilai" class="form-select" required>
          <option value="">-- Pilih Nilai --</option>
          <?php foreach ($nilaiValid as $n): ?>
            <option value="<?= $n ?>"><?= $n ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn btn-brand"><i class="bi bi-save me-1"></i>Simpan Nilai</button>
      <a href="index.php" class="btn btn-outline-secondary">Batal</a>
    </form>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
