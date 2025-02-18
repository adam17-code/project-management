<?php
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/database.php";
checkRole([1, 2, 3, 4]); // Akses semua role

// Ambil data invoice dari database
$stmt = $pdo->query("
    SELECT invoices.*, client_companies.name AS client_name 
    FROM invoices
    JOIN client_companies ON invoices.client_company_id = client_companies.id
    ORDER BY invoices.created_at DESC
");
$invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoices - Project Management</title>
    <link rel="icon" href="../../uploads/icon/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/invoices.css">
    <script src="../../assets/js/invoices.js" defer></script>
</head>
<body>

<?php include __DIR__ . "/../../includes/sidebar.php"; ?>

<main class="content">
    <h2>Invoices</h2>
    <button class="btn-add" onclick="openModal('addInvoiceModal')">+ Add Invoice</button>

    <div class="table-container">
        <?php if (!empty($invoices)): ?>
            <table class="invoices-table">
                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>Client</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $invoice): ?>
                        <tr>
                            <td><?= htmlspecialchars($invoice['number']) ?></td>
                            <td><?= htmlspecialchars($invoice['client_name']) ?></td>
                            <td>Rp <?= number_format($invoice['amount'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($invoice['status']) ?></td>
                            <td>
                                <button class="btn-edit" onclick="openEditModal(<?= $invoice['id'] ?>)">Edit</button>
                                <button class="btn-delete" onclick="deleteInvoice(<?= $invoice['id'] ?>)">Delete</button>
                                <button class="btn-download" onclick="downloadInvoice(<?= $invoice['id'] ?>)">Download PDF</button>

                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No invoices available.</p>
        <?php endif; ?>
    </div>
</main>


<!-- 📌 Modal Tambah Invoice -->
<div id="addInvoiceModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addInvoiceModal')">&times;</span>
        <h2>Add Invoice</h2>
        <form id="addInvoiceForm">
            <select name="client_company_id">
                <option value="">Select Client</option>
                <?php
                $clients = $pdo->query("SELECT id, name FROM client_companies")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($clients as $client) {
                    echo "<option value='{$client['id']}'>{$client['name']}</option>";
                }
                ?>
            </select>
            <select name="status">
                <option value="new">New</option>
                <option value="sent">Sent</option>
                <option value="paid">Paid</option>
                <option value="overdue">Overdue</option>
            </select>
            <input type="number" name="amount" placeholder="Total Amount" required>
            <input type="date" name="due_date">
            <textarea name="note" placeholder="Invoice Note"></textarea>
            <button type="submit">Add</button>
        </form>
    </div>
</div>

<script src="../../assets/js/invoices.js"></script>
<script src="../../assets/js/sidebar.js"></script>
</body>
</html>
