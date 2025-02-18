<?php
require_once __DIR__ . "/../../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"];

    if ($action === "add") {
        $stmt = $pdo->prepare("INSERT INTO labels (name, color, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$_POST["name"], $_POST["color"]]);
    } elseif ($action === "update") {
        $stmt = $pdo->prepare("UPDATE labels SET name = ?, color = ? WHERE id = ?");
        $stmt->execute([$_POST["name"], $_POST["color"], $_POST["id"]]);
    } elseif ($action === "delete") {
        $stmt = $pdo->prepare("DELETE FROM labels WHERE id = ?");
        $stmt->execute([$_POST["id"]]);
    }
}
?>
