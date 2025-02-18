<?php
session_start();
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/database.php";

checkRole([1]); // Hanya Admin yang bisa kelola user

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    // 🟢 Tambah User
    if ($action === "add") {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, avatar, phone, job_title, role_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $passwordHash = password_hash($_POST["password"], PASSWORD_BCRYPT);
        
        $stmt->execute([
            $_POST["name"],
            $_POST["email"],
            $passwordHash,
            $_POST["avatar"] ?? null,
            $_POST["phone"] ?? null,
            $_POST["job_title"] ?? null,
            $_POST["role_id"]
        ]);
        echo "User berhasil ditambahkan.";
    }

    // 🟡 Edit User
    if ($action === "update") {
        $sql = "UPDATE users SET name = ?, email = ?, avatar = ?, phone = ?, job_title = ?, role_id = ? WHERE id = ?";
        $params = [
            $_POST["name"],
            $_POST["email"],
            $_POST["avatar"] ?? null,
            $_POST["phone"] ?? null,
            $_POST["job_title"] ?? null,
            $_POST["role_id"],
            $_POST["id"]
        ];

        // Jika password diubah
        if (!empty($_POST["password"])) {
            $sql = "UPDATE users SET name = ?, email = ?, password = ?, avatar = ?, phone = ?, job_title = ?, role_id = ? WHERE id = ?";
            array_splice($params, 2, 0, password_hash($_POST["password"], PASSWORD_BCRYPT));
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        echo "User berhasil diperbarui.";
    }

    // 🔴 Hapus User
    if ($action === "delete") {
        $data = json_decode(file_get_contents("php://input"), true);
        if (isset($data["id"])) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$data["id"]]);
            echo "User berhasil dihapus.";
        } else {
            echo "Error: User ID tidak ditemukan.";
        }
    }
}

// 🟣 Ambil Data User
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["id"])) {
        $stmt = $pdo->prepare("SELECT id, name, email, avatar, phone, job_title, role_id FROM users WHERE id = ?");
        $stmt->execute([$_GET["id"]]);
        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    } else {
        $stmt = $pdo->query("SELECT users.id, users.name, users.email, users.avatar, users.phone, users.job_title, roles.name AS role 
                             FROM users 
                             LEFT JOIN roles ON users.role_id = roles.id 
                             ORDER BY users.created_at DESC");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}
?>
