<?php 
// Cek apakah sesi sudah dimulai sebelum memanggil session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/database.php";

// Definisikan BASE_URL agar path selalu benar
define("BASE_URL", "/project-management");

// Proses login manual (email & password)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = md5($_POST["password"]); // Hash dengan MD5

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND password = :password");
    $stmt->execute(["email" => $email, "password" => $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role_id"];

        header("Location: " . BASE_URL . "/modules/dashboard");
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Staedtler</title>
    <link rel="icon" href="../../uploads/icon/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/login.css">
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>

        <!-- Form Login Manual -->
        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" required>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <button type="submit">Login</button>
        </form>

        <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>

        <hr>

        <!-- Login dengan Keycloak -->
        <a href="<?php echo BASE_URL; ?>/modules/login-keycloak.php" class="btn-login">Login dengan Keycloak</a>
    </div>
</body>
</html>
