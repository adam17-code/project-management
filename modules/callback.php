<?php
session_start();
require_once "../config/keycloak.php";
require_once "../config/database.php";

if (!isset($_GET["code"])) {
    die("Login gagal.");
}

$code = $_GET["code"];
$token_url = KEYCLOAK_BASE_URL . "/realms/" . KEYCLOAK_REALM . "/protocol/openid-connect/token";
$data = [
    "grant_type" => "authorization_code",
    "client_id" => KEYCLOAK_CLIENT_ID,
    "client_secret" => KEYCLOAK_CLIENT_SECRET,
    "redirect_uri" => KEYCLOAK_REDIRECT_URI,
    "code" => $code
];

$options = [
    "http" => [
        "header" => "Content-Type: application/x-www-form-urlencoded",
        "method" => "POST",
        "content" => http_build_query($data),
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($token_url, false, $context);
$token_data = json_decode($response, true);

if (!isset($token_data["id_token"])) {
    die("Gagal mendapatkan token.");
}

$user_info = json_decode(base64_decode(explode(".", $token_data["id_token"])[1]), true);

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(["email" => $user_info["email"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, keycloak_id) VALUES (:name, :email, :keycloak_id)");
    $stmt->execute([
        "name" => $user_info["name"],
        "email" => $user_info["email"],
        "keycloak_id" => $user_info["sub"]
    ]);

    $user_id = $pdo->lastInsertId();
    $role_id = 4;
    $pdo->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)")
        ->execute(["user_id" => $user_id, "role_id" => $role_id]);
} else {
    $user_id = $user["id"];
}

$_SESSION["user_id"] = $user_id;
$_SESSION["role"] = $user["role_id"];

header("Location: ../modules/dashboard");
exit;
?>
