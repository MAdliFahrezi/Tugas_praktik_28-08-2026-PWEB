<?php

/** Simpan pesan sementara (sukses/error) untuk ditampilkan setelah redirect */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Ambil & hapus pesan flash */
function getFlash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/** Bersihkan input string dari whitespace & tag berbahaya */
function clean($value) {
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Redirect helper */
function redirect($path) {
    header('Location: ' . basePath() . $path);
    exit;
}
