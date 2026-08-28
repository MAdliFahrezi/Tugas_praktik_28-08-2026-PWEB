<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin', 'mahasiswa']);

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM krs WHERE id = ?");
$stmt->execute([$id]);
$krs = $stmt->fetch();

if (!$krs) {
    setFlash('error', 'Data KRS tidak ditemukan.');
    redirect('krs/index.php');
}

// Mahasiswa hanya boleh membatalkan KRS miliknya sendiri
if (!isAdmin() && $krs['nim'] !== currentNim()) {
    setFlash('error', 'Anda tidak berhak membatalkan data ini.');
    redirect('krs/index.php');
}

if ($krs['status'] !== 'aktif') {
    setFlash('error', 'KRS yang sudah selesai tidak bisa dibatalkan.');
    redirect('krs/index.php');
}

$stmt = $pdo->prepare("DELETE FROM krs WHERE id = ?");
$stmt->execute([$id]);
setFlash('success', 'Pengambilan mata kuliah berhasil dibatalkan. Kuota otomatis kembali tersedia.');
redirect('krs/index.php');
