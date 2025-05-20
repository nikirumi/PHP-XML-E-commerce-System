<?php
require __DIR__ . '/../vendor/autoload.php';

//use FPDF;

$transactionId = $_POST['id'] ?? null;
$xmlFile = '../data/xml/transactions.xml';

if (!$transactionId) {
    die("Transaction ID not provided.");
}

if (!file_exists($xmlFile)) {
    die("Transactions XML not found.");
}


$xml = simplexml_load_file($xmlFile);
$transaction = null;

foreach ($xml->transaction as $txn) {
    if ((string)$txn['id'] === $transactionId) {
        $transaction = $txn;
        break;
    }
}

if (!$transaction) {
    die("Transaction not found.");
}

$pdf = new \FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Transaction Receipt', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Transaction ID: ' . $transactionId, 0, 1);
$pdf->Cell(0, 10, 'Username: ' . $transaction->username, 0, 1);
$pdf->Cell(0, 10, 'Address: ' . $transaction->address, 0, 1);
$pdf->Cell(0, 10, 'Method: ' . $transaction->method, 0, 1);
$pdf->Cell(0, 10, 'Date/Time: ' . $transaction->datetime, 0, 1);
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 10, 'Product ID', 1);
$pdf->Cell(40, 10, 'Quantity', 1);
$pdf->Cell(40, 10, 'Price', 1);
$pdf->Cell(60, 10, 'Subtotal', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 12);
foreach ($transaction->product as $product) {
    $id = $product->id;
    $qty = $product->quantity;
    $price = $product->price;
    $subtotal = number_format((float)$qty * (float)$price, 2);
    
    $pdf->Cell(40, 10, $id, 1);
    $pdf->Cell(40, 10, $qty, 1);
    $pdf->Cell(40, 10, $price, 1);
    $pdf->Cell(60, 10, $subtotal, 1);
    $pdf->Ln();
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Total: PHP ' . $transaction->total, 0, 1, 'R');

$pdf->Output('I', "Transaction_{$transactionId}.pdf");
exit;
?>
