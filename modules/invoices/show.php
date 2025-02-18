<?php
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/database.php";
checkRole([1, 2, 3, 4]); // Semua role bisa mengakses

// Ambil ID invoice dari parameter URL
$invoice_id = $_GET["id"] ?? null;

if (!$invoice_id) {
    die("Error: Invoice ID tidak ditemukan.");
}

// Ambil detail invoice dari database
$stmt = $pdo->prepare("
    SELECT invoices.*, client_companies.name AS client_name 
    FROM invoices
    JOIN client_companies ON invoices.client_company_id = client_companies.id
    WHERE invoices.id = ?
");
$stmt->execute([$invoice_id]);
$invoice = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$invoice) {
    die("Error: Invoice tidak ditemukan.");
}

// Ambil daftar item dalam invoice
$stmt = $pdo->prepare("
    SELECT * FROM invoice_items WHERE invoice_id = ?
");
$stmt->execute([$invoice_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?= htmlspecialchars($invoice['number']) ?></title>
    <link rel="icon" href="../../uploads/icon/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/css/sidebar.css">
    <link rel="stylesheet" href="../../assets/css/invoices.css">
</head>
<body>

<?php include __DIR__ . "/../../includes/sidebar.php"; ?>

<main class="content">
    <h2>Invoice #<?= htmlspecialchars($invoice["number"]) ?></h2>
    <p><strong>Client:</strong> <?= htmlspecialchars($invoice["client_name"]) ?></p>
    <p><strong>Status:</strong> <span class="<?= strtolower($invoice['status']) ?>"><?= ucfirst($invoice["status"]) ?></span></p>
    <p><strong>Due Date:</strong> <?= htmlspecialchars($invoice["due_date"]) ?></p>
    <p><strong>Note:</strong> <?= nl2br(htmlspecialchars($invoice["note"])) ?></p>

    <!-- 📌 Daftar Item dalam Invoice -->
    <section>
        <h3>Invoice Items</h3>
        <table class="invoice-items">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item["description"]) ?></td>
                        <td><?= $item["quantity"] ?></td>
                        <td>Rp <?= number_format($item["unit_price"], 2, ',', '.') ?></td>
                        <td>Rp <?= number_format($item["subtotal"], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><strong>Total Amount:</strong> Rp <?= number_format($invoice["amount"], 2, ',', '.') ?></p>
    </section>

    <!-- 📌 Aksi Invoice -->
    <section class="invoice-actions">
        <a href="generate_pdf.php?id=<?= $invoice_id ?>" class="btn-download">Download PDF</a>
        <a href="edit.php?id=<?= $invoice_id ?>" class="btn-edit">Edit Invoice</a>
    </section>
</main>

</body>
</html>
