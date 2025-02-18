<?php
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/database.php";
checkRole([1, 2]); // Hanya admin bisa akses

// Ambil daftar labels
$stmt = $pdo->query("SELECT id, name, color, created_at FROM labels ORDER BY id ASC");
$labels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Labels</title>
    <link rel="icon" href="../../uploads/icon/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/labels.css">
</head>
<body>

<?php include __DIR__ . "/../../includes/sidebar.php"; ?>

<main class="content">
    <h2>Labels</h2>
    <table class="crud-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Label Name</th>
                <th>Color</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($labels as $label): ?>
            <tr data-id="<?= $label['id'] ?>">
                <td><?= $label['id'] ?></td>
                <td class="editable" contenteditable="false"><?= htmlspecialchars($label['name']) ?></td>
                <td>
                    <input type="color" class="label-color" value="<?= htmlspecialchars($label['color']) ?>">
                </td>
                <td>
                    <button class="btn-edit">🖊️</button>
                    <button class="btn-delete">❌</button>
                </td>
            </tr>
            <?php endforeach; ?>
            <!-- Row untuk menambahkan data baru -->
            <tr>
                <td>+</td>
                <td contenteditable="true" class="new-label"></td>
                <td><input type="color" class="new-color" value="#000000"></td>
                <td><button class="btn-save">✅</button></td>
            </tr>
        </tbody>
    </table>
</main>

<script src="../../assets/js/labels.js"></script>
<script src="../../assets/js/sidebar.js"></script>
</body>
</html>
