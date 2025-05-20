<?php
require __DIR__ . '/../vendor/setasign/fpdf/fpdf.php';

class PDF extends FPDF
{
    
    function Header()
    {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'Product List',0,1,'C');
        $this->Ln(5);

        $this->SetFont('Arial','B',12);
        $this->SetFillColor(200, 200, 200);
        $this->Cell(15,10,'ID',1,0,'C', true);
        $this->Cell(60,10,'Name',1,0,'C', true);
        $this->Cell(80,10,'Description',1,0,'C', true);
        $this->Cell(25,10,'Price',1,1,'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }

    public function getPageBreakTrigger()
    {
        return $this->PageBreakTrigger;
    }

    function NbLines($w, $txt)
    {
        $cw = &$this->CurrentFont['cw'];
        if ($w == 0)
            $w = $this->w - $this->rMargin - $this->x;
        $wmax = ($w - 2*$this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', $txt);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb-1] == "\n")
            $nb--;
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if ($c == ' ')
                $sep = $i;
            $l += $cw[$c];
            if ($l > $wmax) {
                if ($sep == -1) {
                    if ($i == $j)
                        $i++;
                } else
                    $i = $sep + 1;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else
                $i++;
        }
        return $nl;
    }
}

$xmlFile = '../data/xml/products.xml'; 
if (!file_exists($xmlFile)) {
    die('XML file not found.');
}

$productsXml = simplexml_load_file($xmlFile);
if ($productsXml === false) {
    die('Failed to load XML.');
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',11);

foreach ($productsXml->product as $product) {
    
    $id = (string) $product->id;
    $name = (string) $product->name;
    $description = (string) $product->description;
    $price = number_format((float)$product->price, 2);

    $cellWidthDesc = 80;
    $lineHeight = 6;

    $descLines = $pdf->NbLines($cellWidthDesc, $description);
    $rowHeight = $lineHeight * max(1, $descLines);

    if ($pdf->GetY() + $rowHeight > $pdf->getPageBreakTrigger()) {
        $pdf->AddPage();
    }

    // ID
    $pdf->Cell(15, $rowHeight, $id, 1);

    // Name
    $pdf->Cell(60, $rowHeight, $name, 1);

    // Description
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->MultiCell($cellWidthDesc, $lineHeight, $description, 1);

    $pdf->SetXY($x + $cellWidthDesc, $y);
    $pdf->Cell(25, $rowHeight, 'Php '.$price, 1, 1, 'R');
}

$pdf->Output('I', 'product_list.pdf');
