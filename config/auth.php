<?php
session_start();

function checkAuth() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: ../modules/login.php");
        exit;
    }
}

function checkRole($allowed_roles) {
    checkAuth(); // Pastikan user sudah login sebelum cek role

    if (!in_array($_SESSION["role"], $allowed_roles)) {
        echo "⚠️ Akses ditolak! Anda tidak memiliki izin untuk mengakses halaman ini.";
        exit;
    }
}
?>
