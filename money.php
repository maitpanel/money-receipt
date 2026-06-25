<?php
// ========================================
// MAITPANEL MONEY RECEIPT PDF GENERATOR
// ========================================
// Include TCPDF library
require_once __DIR__ . '/includes/tcpdf/tcpdf.php';

// Get form data or set defaults
$fromName = isset($_POST['fromName']) ? $_POST['fromName'] : 'Enter Name';
$amount = isset($_POST['amount']) ? $_POST['amount'] : '0';
$amountWords = isset($_POST['amountWords']) ? $_POST['amountWords'] : '';
$purpose = isset($_POST['purpose']) ? $_POST['purpose'] : '';
$invoiceNo = isset($_POST['invoiceNo']) ? $_POST['invoiceNo'] : '';
$date = isset($_POST['date']) ? $_POST['date'] : date('Y-m-d');
$paymentMethod = isset($_POST['paymentMethod']) ? $_POST['paymentMethod'] : 'Cash';
$chequeNo = isset($_POST['chequeNo']) ? $_POST['chequeNo'] : '';
$bankName = isset($_POST['bankName']) ? $_POST['bankName'] : '';
$bankBranch = isset($_POST['bankBranch']) ? $_POST['bankBranch'] : '';
$comments = isset($_POST['comments']) ? $_POST['comments'] : '';
$paymentType = isset($_POST['paymentType']) ? $_POST['paymentType'] : 'Full payment';

// Handle number to words conversion
function numberToWords($num) {
    $ones = array(
        0 => 'Zero', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
        10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
        14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen',
        18 => 'Eighteen', 19 => 'Nineteen'
    );
    
    $tens = array(
        0 => '', 1 => 'Ten', 2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty',
        5 => 'Fifty', 6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety'
    );
    
    if ($num == 0) return 'Zero';
    
    $num = str_replace(',', '', $num);
    if (!is_numeric($num)) return '';
    
    $num = (int)$num;
    if ($num < 0) return 'Negative ' . numberToWords(abs($num));
    
    if ($num < 20) return isset($ones[$num]) ? $ones[$num] : '';
    if ($num < 100) return $tens[intval($num / 10)] . (($num % 10 != 0) ? ' ' . $ones[$num % 10] : '');
    if ($num < 1000) return $ones[intval($num / 100)] . ' Hundred' . (($num % 100 != 0) ? ' ' . numberToWords($num % 100) : '');
    
    return '';
}

// Create PDF
class MYPDF extends TCPDF {
    public function Header() {}
    public function Footer() {}
}

// Initialize PDF
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_PAGE_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(TRUE, 10);
$pdf->AddPage();

// Set colors
$darkBlue = array(26, 62, 80);      // #1a3e50
$lightBlue = array(0, 184, 232);    // #00b8e8
$goldColor = array(255, 193, 7);    // #ffc107
$textColor = array(44, 62, 80);     // #2c3e50

// ========== PAGE 1: GIVER COPY ==========

// Header Section
$pdf->SetFillColor(26, 62, 80);
$pdf->Rect(0, 10, 210, 25, 'F');

// Logo area (text based)
$pdf->SetFont('Helvetica', 'B', 20);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetXY(15, 14);
$pdf->Cell(80, 20, 'Maitpanel', 0, 0, 'L');

// Company details
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(15, 24);
$pdf->SetTextColor(200, 200, 200);
$pdf->Cell(80, 4, 'Professional Web Development & Digital Solutions', 0, 0, 'L');

// Title
$pdf->SetFont('Helvetica', 'B', 18);
$pdf->SetTextColor(100, 100, 100);
$pdf->SetXY(110, 14);
$pdf->Cell(85, 10, 'Money Receipt', 0, 0, 'R');

// Copy type
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(26, 62, 80);
$pdf->SetXY(110, 27);
$pdf->Cell(85, 5, 'Giver Copy', 0, 0, 'R');

// Gold decorative line
$pdf->SetDrawColor(255, 193, 7);
$pdf->SetLineWidth(2);
$pdf->Line(10, 36, 200, 36);

// Contact info
$pdf->SetFont('Helvetica', '', 8);
$pdf->SetTextColor(100, 100, 100);
$pdf->SetXY(10, 38);
$pdf->Cell(190, 3, 'Address: Kallayanpur, Mirpur, Dhaka-1216 | Phone: +880 1981-345665 | Email: info@maitpanel.com', 0, 1, 'C');

// ===== FORM SECTION =====
$startY = 43;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor($textColor[0], $textColor[1], $textColor[2]);

// From
$pdf->SetXY(10, $startY);
$pdf->Cell(30, 6, 'From: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(42, $startY);
$pdf->Cell(155, 6, $fromName, 'B', 0, 'L');

// Amount
$startY += 8;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(30, 6, 'Amount: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(42, $startY);
$pdf->Cell(70, 6, $amount . ' ৳', 'B', 0, 'L');

$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(115, $startY);
$pdf->Cell(22, 6, 'In Word: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(137, $startY);
$pdf->Cell(58, 6, numberToWords(intval($amount)), 'B', 0, 'L');

// Purpose
$startY += 8;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(30, 6, 'Purpose: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(42, $startY);
$pdf->Cell(70, 6, $purpose, 'B', 0, 'L');

$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(115, $startY);
$pdf->Cell(22, 6, 'Invoice #: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(137, $startY);
$pdf->Cell(58, 6, $invoiceNo, 'B', 0, 'L');

// Date
$startY += 8;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(30, 6, 'Date: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(42, $startY);
$pdf->Cell(155, 6, $date, 'B', 0, 'L');

// Payment Method
$startY += 8;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(32, 5, 'Payment Method: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);

if ($paymentMethod == 'Cheque' || $paymentMethod == 'DD') {
    $paymentText = "by $paymentMethod No: $chequeNo";
    if ($bankName) $paymentText .= ", Bank: $bankName";
    if ($bankBranch) $paymentText .= ", Branch: $bankBranch";
} else {
    $paymentText = "In $paymentMethod";
}

$pdf->SetXY(42, $startY);
$pdf->Cell(155, 5, $paymentText, 'B', 0, 'L');

// Comments
$startY += 7;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(30, 5, 'Comments: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 8);
$pdf->SetXY(42, $startY);
$pdf->MultiCell(155, 5, $comments, 'B', 'L');

// Payment Type
$startY += 18;
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(10, $startY);

$checkY = $startY;
foreach (['Full payment', 'Partial payment', 'Advance payment', 'Payment after delivery'] as $type) {
    $checked = ($paymentType == $type) ? '☑' : '☐';
    $pdf->SetXY(10, $checkY);
    $pdf->Cell(10, 5, $checked, 0, 0, 'L');
    $pdf->SetXY(20, $checkY);
    $pdf->Cell(60, 5, $type, 0, 0, 'L');
    $checkY += 6;
}

// Signature Section
$startY = $checkY + 5;
$pdf->SetFont('Helvetica', 'B', 11);
$pdf->SetTextColor(100, 100, 100);
$pdf->SetXY(10, $startY);
$pdf->Cell(190, 8, 'Received with thanks', 0, 1, 'C');

$startY += 10;
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(60, 4, 'Paid by Signature:', 0, 0, 'L');
$pdf->SetXY(75, $startY);
$pdf->Cell(55, 4, '', 'B', 0, 'C');
$pdf->SetXY(132, $startY);
$pdf->Cell(58, 4, 'For Maitpanel', 0, 0, 'R');

$pdf->SetXY(132, $startY + 5);
$pdf->Cell(58, 4, 'Authorized Signature', 0, 0, 'R');

// Gold footer line
$pdf->SetDrawColor(255, 193, 7);
$pdf->SetLineWidth(2);
$pdf->Line(10, $startY + 12, 200, $startY + 12);

// ========== PAGE 2: TAKER COPY ==========
$pdf->AddPage();

// Header Section (repeat)
$pdf->SetFillColor(26, 62, 80);
$pdf->Rect(0, 10, 210, 25, 'F');

$pdf->SetFont('Helvetica', 'B', 20);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetXY(15, 14);
$pdf->Cell(80, 20, 'Maitpanel', 0, 0, 'L');

$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(15, 24);
$pdf->SetTextColor(200, 200, 200);
$pdf->Cell(80, 4, 'Professional Web Development & Digital Solutions', 0, 0, 'L');

$pdf->SetFont('Helvetica', 'B', 18);
$pdf->SetTextColor(100, 100, 100);
$pdf->SetXY(110, 14);
$pdf->Cell(85, 10, 'Money Receipt', 0, 0, 'R');

$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(26, 62, 80);
$pdf->SetXY(110, 27);
$pdf->Cell(85, 5, 'Taker Copy', 0, 0, 'R');

// Gold line
$pdf->SetDrawColor(255, 193, 7);
$pdf->SetLineWidth(2);
$pdf->Line(10, 36, 200, 36);

// Contact
$pdf->SetFont('Helvetica', '', 8);
$pdf->SetTextColor(100, 100, 100);
$pdf->SetXY(10, 38);
$pdf->Cell(190, 3, 'Address: Kallayanpur, Mirpur, Dhaka-1216 | Phone: +880 1981-345665 | Email: info@maitpanel.com', 0, 1, 'C');

// ===== FORM SECTION (REPEAT) =====
$startY = 43;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor($textColor[0], $textColor[1], $textColor[2]);

$pdf->SetXY(10, $startY);
$pdf->Cell(30, 6, 'From: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(42, $startY);
$pdf->Cell(155, 6, $fromName, 'B', 0, 'L');

$startY += 8;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(30, 6, 'Amount: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(42, $startY);
$pdf->Cell(70, 6, $amount . ' ৳', 'B', 0, 'L');

$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(115, $startY);
$pdf->Cell(22, 6, 'In Word: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(137, $startY);
$pdf->Cell(58, 6, numberToWords(intval($amount)), 'B', 0, 'L');

$startY += 8;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(30, 6, 'Purpose: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(42, $startY);
$pdf->Cell(70, 6, $purpose, 'B', 0, 'L');

$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(115, $startY);
$pdf->Cell(22, 6, 'Invoice #: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(137, $startY);
$pdf->Cell(58, 6, $invoiceNo, 'B', 0, 'L');

$startY += 8;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(30, 6, 'Date: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(42, $startY);
$pdf->Cell(155, 6, $date, 'B', 0, 'L');

$startY += 8;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(32, 5, 'Payment Method: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(42, $startY);
$pdf->Cell(155, 5, $paymentText, 'B', 0, 'L');

$startY += 7;
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(30, 5, 'Comments: ', 0, 0, 'L');
$pdf->SetFont('Helvetica', '', 8);
$pdf->SetXY(42, $startY);
$pdf->MultiCell(155, 5, $comments, 'B', 'L');

$startY += 18;
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(10, $startY);

$checkY = $startY;
foreach (['Full payment', 'Partial payment', 'Advance payment', 'Payment after delivery'] as $type) {
    $checked = ($paymentType == $type) ? '☑' : '☐';
    $pdf->SetXY(10, $checkY);
    $pdf->Cell(10, 5, $checked, 0, 0, 'L');
    $pdf->SetXY(20, $checkY);
    $pdf->Cell(60, 5, $type, 0, 0, 'L');
    $checkY += 6;
}

$startY = $checkY + 5;
$pdf->SetFont('Helvetica', 'B', 11);
$pdf->SetTextColor(100, 100, 100);
$pdf->SetXY(10, $startY);
$pdf->Cell(190, 8, 'Received with thanks', 0, 1, 'C');

$startY += 10;
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetXY(10, $startY);
$pdf->Cell(60, 4, 'Paid by Signature:', 0, 0, 'L');
$pdf->SetXY(75, $startY);
$pdf->Cell(55, 4, '', 'B', 0, 'C');
$pdf->SetXY(132, $startY);
$pdf->Cell(58, 4, 'For Maitpanel', 0, 0, 'R');

$pdf->SetXY(132, $startY + 5);
$pdf->Cell(58, 4, 'Authorized Signature', 0, 0, 'R');

$pdf->SetDrawColor(255, 193, 7);
$pdf->SetLineWidth(2);
$pdf->Line(10, $startY + 12, 200, $startY + 12);

// Output PDF
$filename = 'Maitpanel_Money_Receipt_' . date('Ymd_His') . '.pdf';
$pdf->Output($filename, 'D');
?>
