<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin']);

$pageTitle = 'Kelola Akun Mahasiswa';
$nim = trim($_GET['nim'] ?? '');

$stmtM = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
$stmtM->execute([$nim]);
$mhs = $stmtM->fetch();

if (!$mhs) {
    setFlash('error', 'Data mahasiswa tidak ditemukan.');
    redirect('mahasiswa/index.php');
}

// Cek apakah mahasiswa ini sudah punya akun login
$stmtU = $pdo->prepare("SELECT * FROM users WHERE nim = ?");
$stmtU->execute([$nim]);
$akun = $stmtU->fetch();

$error = '';
$usernameInput = $akun['username'] ?? $mhs['nama'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($usernameInput === '') {
        $error = 'Username wajib diisi.';
    } elseif (!$akun && $password === '') {
        $error = 'Password wajib diisi untuk membuat akun baru.';
    } elseif ($password !== '' && strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        // Pastikan username tidak dipakai akun lain.
        // Pakai null-safe operator (<=>) karena akun admin punya nim = NULL,
        // dan perbandingan "nim <> ?" biasa akan salah/skip saat nim NULL.
        $cek = $pdo->prepare("SELECT id FROM users WHERE username = ? AND NOT (nim <=> ?)");
        $cek->execute([$usernameInput, $nim]);
        if ($cek->fetch()) {
            $error = 'Username sudah dipakai akun lain. Gunakan username lain (contoh: tambahkan inisial/angka).';
        } else {
            if ($akun) {
                // Update akun yang sudah ada
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET username = ?, password = ? WHERE nim = ?");
                    $stmt->execute([$usernameInput, $hash, $nim]);
                    setFlash('success', "Akun berhasil diperbarui. Username: $usernameInput (password baru sudah aktif).");
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE nim = ?");
                    $stmt->execute([$usernameInput, $nim]);
                    setFlash('success', "Username berhasil diperbarui menjadi: $usernameInput.");
                }
            } else {
                // Buat akun baru
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role, nim) VALUES (?, ?, 'mahasiswa', ?)");
                $stmt->execute([$usernameInput, $hash, $nim]);
                setFlash('success', "Akun login berhasil dibuat. Username: $usernameInput");
            }
            redirect('mahasiswa/index.php');
        }
    }
}

require_once '../includes/header.php';
?>
<div class="card" style="max-width:560px;">
  <div class="card-header bg-white fw-semibold">
    <i class="bi bi-key-fill me-1"></i>
    <?= $akun ? 'Reset Password / Ubah Username' : 'Buat Akun Login' ?> - <?= clean($mhs['nama']) ?>
  </div>
  <div class="card-body">
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= clean($error) ?></div><?php endif; ?>
    <p class="mb-1"><strong>NIM</strong>: <?= clean($mhs['nim']) ?></p>
    <p class="mb-3"><strong>Status Akun</strong>:
      <?php if ($akun): ?>
        <span class="badge bg-success">Sudah punya akun (username: <?= clean($akun['username']) ?>)</span>
      <?php else: ?>
        <span class="badge bg-danger">Belum punya akun login</span>
      <?php endif; ?>
    </p>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" value="<?= clean($usernameInput) ?>" required>
        <div class="form-text">Mahasiswa login memakai username ini (bukan NIM).</div>
      </div>
      <div class="mb-3">
        <label class="form-label">Password <?= $akun ? 'Baru' : '' ?></label>
        <input type="text" name="password" class="form-control" placeholder="<?= $akun ? 'Kosongkan jika tidak ingin mengubah password' : 'Wajib diisi (minimal 6 karakter)' ?>">
        <div class="form-text">Ditampilkan sebagai teks biasa supaya bisa langsung dicatat/diberikan ke mahasiswa.</div>
      </div>
      <button class="btn btn-brand"><i class="bi bi-save me-1"></i><?= $akun ? 'Simpan Perubahan' : 'Buat Akun' ?></button>
      <a href="index.php" class="btn btn-outline-secondary">Batal</a>
    </form>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
