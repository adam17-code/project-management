<?php
session_start();
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/database.php";

checkRole([1, 2, 3, 4]); // Semua role bisa mengakses

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

      // 🟢 Tambah Invoice
    if ($action === "add") {
        // 🛠 Generate Nomor Invoice Otomatis
        $yearMonth = date("Ym"); // Format: 202402 (Februari 2024)
        $stmt = $pdo->query("SELECT COUNT(*) FROM invoices WHERE number LIKE 'INV-$yearMonth%'");
        $count = $stmt->fetchColumn() + 1;
        $invoice_number = "INV-$yearMonth" . str_pad($count, 3, "0", STR_PAD_LEFT); // Format: INV-202402001

        // Simpan ke database
        $stmt = $pdo->prepare("INSERT INTO invoices (client_company_id, created_by_user_id, number, status, type, note, amount, amount_with_tax, due_date) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST["client_company_id"],
            $_SESSION["user_id"],
            $invoice_number, // ✅ Nomor invoice otomatis
            $_POST["status"],
            $_POST["type"],
            $_POST["note"],
            $_POST["amount"],
            $_POST["amount_with_tax"],
            $_POST["due_date"]
        ]);

        echo "Invoice berhasil ditambahkan dengan nomor: $invoice_number";
    }

    // 🟡 Edit Invoice
    if ($action === "update") {
        $stmt = $pdo->prepare("UPDATE invoices SET client_company_id = ?, number = ?, status = ?, type = ?, note = ?, amount = ?, amount_with_tax = ?, due_date = ? WHERE id = ?");
        $stmt->execute([
            $_POST["client_company_id"],
            $_POST["number"],
            $_POST["status"],
            $_POST["type"],
            $_POST["note"],
            $_POST["amount"],
            $_POST["amount_with_tax"],
            $_POST["due_date"],
            $_POST["id"]
        ]);
        echo "Invoice berhasil diperbarui";
    }

    // 🔴 Hapus Invoice
    if ($action === "delete") {
        $stmt = $pdo->prepare("DELETE FROM invoices WHERE id = ?");
        $stmt->execute([$_POST["id"]]);
        echo "Invoice berhasil dihapus";
    }
}

// 🟣 Ambil Data Invoice
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["id"])) {
        $stmt = $pdo->prepare("SELECT * FROM invoices WHERE id = ?");
        $stmt->execute([$_GET["id"]]);
        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    } else {
        $stmt = $pdo->query("SELECT * FROM invoices");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}
?>
