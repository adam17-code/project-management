<?php
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/fpdf/fpdf.php"; // Pastikan fpdf.php ada di folder yang benar

$invoice_id = $_GET["id"] ?? null;

if (!$invoice_id) {
    die("Error: Invoice ID tidak ditemukan.");
}

// Ambil data invoice dari database
$stmt = $pdo->prepare("SELECT * FROM invoices WHERE id = ?");
$stmt->execute([$invoice_id]);
$invoice = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$invoice) {
    die("Error: Invoice tidak ditemukan.");
}

// Buat folder `pdfs/` jika belum ada
$pdf_folder = __DIR__ . "/pdfs/";
if (!file_exists($pdf_folder)) {
    mkdir($pdf_folder, 0777, true);
}

// Buat PDF menggunakan FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(40, 10, utf8_decode("Invoice: " . $invoice['number']));

$pdf->Ln(10);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, utf8_decode("Client: " . $invoice['client_company_id']));
$pdf->Ln(10);
$pdf->Cell(40, 10, utf8_decode("Amount: Rp " . number_format($invoice['amount'], 0, ',', '.')));
$pdf->Ln(10);
$pdf->Cell(40, 10, utf8_decode("Due Date: " . $invoice['due_date']));
$pdf->Ln(10);
$pdf->Cell(40, 10, utf8_decode("Status: " . $invoice['status']));

// Simpan ke folder `pdfs/`
$pdf_filename = $pdf_folder . "invoice_" . preg_replace('/[^a-zA-Z0-9_-]/', '', $invoice['number']) . ".pdf";
$pdf->Output($pdf_filename, 'F'); // 'F' = Save file

// Redirect untuk mendownload file
header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=" . basename($pdf_filename));
readfile($pdf_filename);
exit;
?>
