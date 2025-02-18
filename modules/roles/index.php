<?php
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/database.php";
checkRole([1, 2]); // Misalnya hanya admin bisa akses

// Ambil daftar roles
$stmt = $pdo->query("SELECT * FROM roles ORDER BY id ASC");
$roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Roles</title>
    <link rel="icon" href="../../uploads/icon/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/tables.css">
</head>
<body>

<?php include __DIR__ . "/../../includes/sidebar.php"; ?>

<main class="content">
    <h2>User Roles</h2>
    <table class="crud-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Role Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($roles as $role): ?>
            <tr data-id="<?= $role['id'] ?>">
                <td><?= $role['id'] ?></td>
                <td class="editable" contenteditable="false"><?= htmlspecialchars($role['name']) ?></td>
                <td>
                    <button class="btn-edit">🖊️</button>
                    <button class="btn-delete">❌</button>
                </td>
            </tr>
            <?php endforeach; ?>
            <!-- Row untuk menambahkan data baru -->
            <tr>
                <td>+</td>
                <td contenteditable="true" class="new-role"></td>
                <td><button class="btn-save">✅</button></td>
            </tr>
        </tbody>
    </table>
</main>

<script src="../../assets/js/roles.js"></script>
<script src="../../assets/js/sidebar.js"></script>
</body>
</html>
