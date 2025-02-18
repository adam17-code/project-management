<?php
session_start();
require_once __DIR__ . "/../config/keycloak.php";

$auth_url = KEYCLOAK_BASE_URL . "/realms/" . KEYCLOAK_REALM . "/protocol/openid-connect/auth?" .
    http_build_query([
        "client_id" => KEYCLOAK_CLIENT_ID,
        "redirect_uri" => KEYCLOAK_REDIRECT_URI,
        "response_type" => "code",
        "scope" => "openid profile email"
    ]);

header("Location: " . $auth_url);
exit;
?>
