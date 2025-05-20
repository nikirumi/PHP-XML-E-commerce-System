<?php
require __DIR__ . '/../vendor/setasign/fpdf/fpdf.php'; 

function truncateText($text, $maxLength = 20) {
    if (strlen($text) > $maxLength) {
        return substr($text, 0, $maxLength - 3) . '...';
    }
    return $text;
}

$usersXml = simplexml_load_file('../data/xml/users.xml');
if (!$usersXml) {
    die("Failed to load users XML.");
}

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'User List', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 10);

$widths = [
    'id' => 20,
    'fname' => 30,
    'mname' => 20,
    'lname' => 30,
    'email' => 55,
    'address' => 35,
];

// Header row
$pdf->Cell($widths['id'], 8, 'User ID', 1);
$pdf->Cell($widths['fname'], 8, 'First Name', 1);
$pdf->Cell($widths['mname'], 8, 'Middle Name', 1);
$pdf->Cell($widths['lname'], 8, 'Last Name', 1);
$pdf->Cell($widths['email'], 8, 'Email', 1);
$pdf->Cell($widths['address'], 8, 'Address', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);

foreach ($usersXml->user as $user) {
    $pdf->Cell($widths['id'], 7, truncateText((string)$user['id'], 10), 1);
    $pdf->Cell($widths['fname'], 7, truncateText((string)$user->fname, 20), 1);
    $pdf->Cell($widths['mname'], 7, truncateText((string)$user->mname, 15), 1);
    $pdf->Cell($widths['lname'], 7, truncateText((string)$user->lname, 20), 1);
    $pdf->Cell($widths['email'], 7, truncateText((string)$user->email, 30), 1);
    $pdf->Cell($widths['address'], 7, truncateText((string)$user->address, 20), 1);
    $pdf->Ln();
}

$pdf->Output('I', 'User_List.pdf');
exit;
