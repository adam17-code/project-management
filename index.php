<?php
session_start();

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: modules/dashboard");
    exit;
}

// Tampilkan halaman login
include "templates/login.php";
?>
