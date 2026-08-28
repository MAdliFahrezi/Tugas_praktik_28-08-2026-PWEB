<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin']);

$pageTitle = 'Edit Mahasiswa';
$nimAsli = trim($_GET['nim'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
$stmt->execute([$nimAsli]);
$mhs = $stmt->fetch();

if (!$mhs) {
    setFlash('error', 'Data mahasiswa tidak ditemukan.');
    redirect('mahasiswa/index.php');
}

$error = '';
$form = $mhs;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nama','jenis_kelamin','prodi','angkatan','alamat','no_hp'] as $key) {
        $form[$key] = trim($_POST[$key] ?? '');
    }

    if ($form['nama'] === '' || $form['prodi'] === '') {
        $error = 'Nama dan Prodi wajib diisi.';
    } else {
        $stmt = $pdo->prepare("UPDATE mahasiswa SET nama=?, jenis_kelamin=?, prodi=?, angkatan=?, alamat=?, no_hp=? WHERE nim=?");
        $stmt->execute([$form['nama'], $form['jenis_kelamin'], $form['prodi'], $form['angkatan'], $form['alamat'], $form['no_hp'], $nimAsli]);
        setFlash('success', 'Data mahasiswa berhasil diperbarui.');
        redirect('mahasiswa/index.php');
    }
}

require_once '../includes/header.php';
?>
<div class="card">
  <div class="card-header bg-white fw-semibold"><i class="bi bi-pencil-square me-1"></i>Edit Mahasiswa - <?= clean($nimAsli) ?></div>
  <div class="card-body">
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= clean($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">NIM</label>
          <input type="text" class="form-control" value="<?= clean($nimAsli) ?>" disabled>
        </div>
        <div class="col-md-8">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="nama" class="form-control" value="<?= clean($form['nama']) ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Jenis Kelamin</label>
          <select name="jenis_kelamin" class="form-select">
            <option value="L" <?= $form['jenis_kelamin']==='L'?'selected':'' ?>>Laki-laki</option>
            <option value="P" <?= $form['jenis_kelamin']==='P'?'selected':'' ?>>Perempuan</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Program Studi</label>
          <input type="text" name="prodi" class="form-control" value="<?= clean($form['prodi']) ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Angkatan</label>
          <input type="text" name="angkatan" class="form-control" value="<?= clean($form['angkatan']) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">No. HP</label>
          <input type="text" name="no_hp" class="form-control" value="<?= clean($form['no_hp']) ?>">
        </div>
        <div class="col-md-12">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="2"><?= clean($form['alamat']) ?></textarea>
        </div>
      </div>
      <div class="mt-4">
        <button class="btn btn-brand"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
