<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Pastikan user sudah login, kalau belum lempar ke halaman login */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . basePath() . 'index.php');
        exit;
    }
}

/**
 * Pastikan role user sesuai yang diizinkan.
 * Contoh: requireRole(['admin']);
 */
function requireRole(array $roles) {
    requireLogin();
    if (!in_array($_SESSION['role'], $roles, true)) {
        header('Location: ' . basePath() . 'dashboard.php?error=akses');
        exit;
    }
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function currentNim() {
    return $_SESSION['nim'] ?? null;
}

/** Path relatif ke root project, dipakai supaya link tetap benar dari sub-folder */
function basePath() {
    return '/sim_mahasiswa/';
}
