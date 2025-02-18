<?php
session_start();

// Cek apakah user login via Keycloak
if (isset($_SESSION["keycloak_login"]) && $_SESSION["keycloak_login"] === true) {
    // Hapus session
    session_destroy();

    // URL logout Keycloak
    $keycloak_logout_url = "http://localhost:8080/realms/test/protocol/openid-connect/logout";
    $redirect_after_logout = "http://localhost/project-management/templates/login.php";

    // Redirect ke Keycloak logout agar sesi Keycloak juga terhapus
    header("Location: " . $keycloak_logout_url . "?redirect_uri=" . urlencode($redirect_after_logout));
    exit;
}

// Logout biasa (manual login dengan email & password)
session_destroy();
header("Location: ../templates/login.php");
exit;
?>
