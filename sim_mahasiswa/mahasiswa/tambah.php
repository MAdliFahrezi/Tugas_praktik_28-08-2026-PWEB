<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin']);

$pageTitle = 'Tambah Mahasiswa';
$error = '';
$form = ['nim'=>'','nama'=>'','jenis_kelamin'=>'L','prodi'=>'','angkatan'=>date('Y'),'alamat'=>'','no_hp'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $v) {
        $form[$key] = trim($_POST[$key] ?? '');
    }

    if ($form['nim'] === '' || $form['nama'] === '' || $form['prodi'] === '') {
        $error = 'NIM, Nama, dan Prodi wajib diisi.';
    } elseif (!preg_match('/^[0-9]{5,15}$/', $form['nim'])) {
        $error = 'NIM hanya boleh angka (5-15 digit).';
    } else {
        $cek = $pdo->prepare("SELECT COUNT(*) FROM mahasiswa WHERE nim = ?");
        $cek->execute([$form['nim']]);
        if ($cek->fetchColumn() > 0) {
            $error = 'NIM sudah terdaftar.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, jenis_kelamin, prodi, angkatan, alamat, no_hp) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$form['nim'], $form['nama'], $form['jenis_kelamin'], $form['prodi'], $form['angkatan'], $form['alamat'], $form['no_hp']]);

            // Otomatis buatkan akun login untuk mahasiswa ini.
            // Username = nama (ditambah angka di belakang kalau sudah dipakai orang lain).
            // Password awal = NIM, admin bisa ubah lewat menu "Kelola Akun".
            $usernameBaru = $form['nama'];
            $cekUser = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $suffix = 1;
            $usernameCoba = $usernameBaru;
            $cekUser->execute([$usernameCoba]);
            while ($cekUser->fetchColumn() > 0) {
                $suffix++;
                $usernameCoba = $usernameBaru . ' ' . $suffix;
                $cekUser->execute([$usernameCoba]);
            }
            $usernameBaru = $usernameCoba;

            $hashDefault = password_hash($form['nim'], PASSWORD_DEFAULT);
            $stmtUser = $pdo->prepare("INSERT INTO users (username, password, role, nim) VALUES (?, ?, 'mahasiswa', ?)");
            $stmtUser->execute([$usernameBaru, $hashDefault, $form['nim']]);

            setFlash('success', "Data mahasiswa berhasil ditambahkan. Akun login otomatis dibuat -> Username: \"$usernameBaru\", Password awal: \"{$form['nim']}\" (sarankan mahasiswa segera ganti lewat menu Kelola Akun).");
            redirect('mahasiswa/index.php');
        }
    }
}

require_once '../includes/header.php';
?>
<div class="card">
  <div class="card-header bg-white fw-semibold"><i class="bi bi-person-plus-fill me-1"></i>Tambah Mahasiswa</div>
  <div class="card-body">
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= clean($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">NIM</label>
          <input type="text" name="nim" class="form-control" value="<?= clean($form['nim']) ?>" required>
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
        <button class="btn btn-brand"><i class="bi bi-save me-1"></i>Simpan</button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
