<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin']);

$pageTitle = 'Tambah Mata Kuliah';
$error = '';
$form = ['kode_mk'=>'','nama_mk'=>'','sks'=>3,'kuota'=>40,'dosen_pengampu'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $v) {
        $form[$key] = trim($_POST[$key] ?? '');
    }

    if ($form['kode_mk'] === '' || $form['nama_mk'] === '' || $form['dosen_pengampu'] === '') {
        $error = 'Kode MK, Nama MK, dan Dosen Pengampu wajib diisi.';
    } elseif (!is_numeric($form['sks']) || !is_numeric($form['kuota']) || $form['sks'] <= 0 || $form['kuota'] <= 0) {
        $error = 'SKS dan Kuota harus berupa angka positif.';
    } else {
        $cek = $pdo->prepare("SELECT COUNT(*) FROM mata_kuliah WHERE kode_mk = ?");
        $cek->execute([$form['kode_mk']]);
        if ($cek->fetchColumn() > 0) {
            $error = 'Kode Mata Kuliah sudah dipakai.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, kuota, dosen_pengampu) VALUES (?,?,?,?,?)");
            $stmt->execute([$form['kode_mk'], $form['nama_mk'], $form['sks'], $form['kuota'], $form['dosen_pengampu']]);
            setFlash('success', 'Mata kuliah berhasil ditambahkan.');
            redirect('matakuliah/index.php');
        }
    }
}

require_once '../includes/header.php';
?>
<div class="card">
  <div class="card-header bg-white fw-semibold"><i class="bi bi-journal-plus me-1"></i>Tambah Mata Kuliah</div>
  <div class="card-body">
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= clean($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Kode MK</label>
          <input type="text" name="kode_mk" class="form-control" value="<?= clean($form['kode_mk']) ?>" required>
        </div>
        <div class="col-md-8">
          <label class="form-label">Nama Mata Kuliah</label>
          <input type="text" name="nama_mk" class="form-control" value="<?= clean($form['nama_mk']) ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">SKS</label>
          <input type="number" name="sks" class="form-control" value="<?= clean($form['sks']) ?>" min="1" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Kuota</label>
          <input type="number" name="kuota" class="form-control" value="<?= clean($form['kuota']) ?>" min="1" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Dosen Pengampu</label>
          <input type="text" name="dosen_pengampu" class="form-control" value="<?= clean($form['dosen_pengampu']) ?>" required>
        </div>
      </div>
      <div class="mt-4">
        <button class="btn btn-brand"><i class="bi bi-save me-1"></i>Simpan</button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
