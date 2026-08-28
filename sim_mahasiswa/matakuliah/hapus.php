<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin']);

$kode = trim($_GET['kode'] ?? '');

if ($kode !== '') {
    $stmt = $pdo->prepare("DELETE FROM mata_kuliah WHERE kode_mk = ?");
    $stmt->execute([$kode]);
    setFlash('success', 'Mata kuliah berhasil dihapus.');
}

redirect('matakuliah/index.php');
