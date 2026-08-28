<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';
requireRole(['admin']);

$nim = trim($_GET['nim'] ?? '');

if ($nim !== '') {
    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE nim = ?");
    $stmt->execute([$nim]);
    setFlash('success', 'Data mahasiswa berhasil dihapus.');
}

redirect('mahasiswa/index.php');
