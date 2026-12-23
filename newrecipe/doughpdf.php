<?php
include 'connection.php';
require_once('tcpdf/tcpdf.php');

$cdate = $_GET['date'];

class MYPDF extends TCPDF {
    private $logo1Path = 'images/1.png';
    private $logo2Path = 'images/rtnts.png';
    private $footerHTML = '';

    public function Header() {
        $this->SetFillColor(255, 255, 255);
        $this->Rect(0, 0, $this->getPageWidth(), 30, 'F');

        if (file_exists($this->logo1Path)) {
            $this->Image($this->logo1Path, 15, 7, 20, '', 'PNG');
        }
        if (file_exists($this->logo2Path)) {
            $this->Image($this->logo2Path, 255, 7, 30, '', 'PNG');
        }

        $this->SetFont('Century Gothic', 'B', 20); // safer built-in font
        $this->SetTextColor(0, 51, 102);
        $this->SetXY(12, 12);
        $this->Cell(0, 0, 'WEIGHT CHECK RECORD', 0, 1, 'C');

        $this->SetLineWidth(0.5);
        $this->SetDrawColor(0, 102, 204);
        $this->Line(15, 28, 280, 28);
    }

    public function Footer() {
        $this->SetY(-29);
        $this->SetFont('helvetica', '', 10);
        $this->SetTextColor(0, 0, 0);

        $this->SetLineWidth(0.2);
        $this->SetDrawColor(204, 204, 204);
        $this->Line(15, $this->GetY(), 280, $this->GetY());

        if (!empty($this->footerHTML)) {
            $this->SetY(-26);
            $this->writeHTML($this->footerHTML, true, false, true, false, '');
        } else {
            $this->Cell(0, 10, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'C');
        }
    }

    public function setFooterHTML($html) {
        $this->footerHTML = $html;
    }
}

// Create PDF
$pdf = new MYPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator('Your Company');
$pdf->SetAuthor('Record');
$pdf->SetTitle('Pack Weight');
$pdf->SetSubject('Pack Weight Check');
$pdf->SetKeywords('Pack, Weight');
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->SetMargins(15, 30, 15);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(20);
$pdf->SetAutoPageBreak(TRUE, 25);

// Fetch form control data
$f = mysqli_query($con, "SELECT * FROM `tblformcontrol` WHERE tabname='Dough'");
$f1 = mysqli_fetch_array($f);

$issuedate = date("d-m-Y", strtotime($f1['issuedate']));

// Footer HTML
$html = '
<style>
  th { font-weight: bold; padding: 6px; }
  .right { text-align: right; }
  .left { text-align: left; }
</style>

<table cellpadding="6" border="1" width="100%">
  <tr>
    <th>Issue date: ' . $issuedate . '</th>
    <th align="center">Version : ' . $f1['version'] . '</th>
    <th>Author: ' . $f1['author'] . '</th>
  </tr>
  <tr>
    <th>Reason for change: ' . $f1['reason'] . '</th>
    <th align="center">DOC REC No. :' . $f1['refno'] . '</th>
    <th>Authorised by: ' . $f1['authoriesby'] . '</th>
  </tr>
</table>
'; 

$pdf->setFooterHTML($html); 



$query = mysqli_query($con, "SELECT * FROM `tbldough` WHERE date ='$cdate' ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($query)) {
    // Get product name
    $sd2 = mysqli_query($con, "SELECT * FROM tblnewmarination WHERE batchcode='$row[product]'");
    $sd3 = mysqli_fetch_array($sd2);

    $sd = mysqli_query($con, "SELECT * FROM tblnewrecipe WHERE id='$sd3[name]'");
    $sd1 = mysqli_fetch_array($sd);

    // New page per tbldough record
    $pdf->AddPage();
    $pdf->SetY(40);
    $pdf->SetFont('century gothic', 'B', 14);

    // Heading
    $pdf->Cell(0, 10, 'Date: ' . date('d/m/Y', strtotime($row['date'])), 0, 1, 'L');
    $pdf->Cell(0, 10, 'Product Name: ' . $sd1['name'], 0, 1, 'L');
    $pdf->Cell(0, 10, 'Batch Code: ' . $row['product'], 0, 1, 'L');

    $pdf->Ln(5);

    // Table header
    $html = 'Note : Check Pack Weight Every 1 Hours. <br><br>
    <table border="1" cellpadding="5" style="text-align:center; width:100%; font-size:11px;">';
    $html .= '<tr style="font-weight:bold; white-space:nowrap;">
        <th width="6%">S.No.</th>
        <th width="10%">Time</th>
        <th width="10%">Pack 1</th>
        <th width="10%">Pack 2</th>
        <th width="10%">Pack 3</th>
        <th width="10%">Pack 4</th>
        <th width="10%">Pack 5</th>
        <th width="8%">Average</th>
        <th width="13%">Add By</th>
        <th width="13%">Sign</th>
    </tr>';

    $sno = 1;

    // Parent record average
    $average = round(($row['dough'] + $row['dough2'] + $row['dough3'] + $row['dough4'] + $row['dough5']) / 5, 2);

    // First row: tbldough entry
    $html .= '<tr>';
    $html .= '<td>' . $sno++ . '</td>';
    $html .= '<td>' . date('H:i a', strtotime($row['time'])) . '</td>';
    $html .= '<td>' . $row['dough'] . ' g</td>';
    $html .= '<td>' . $row['dough2'] . ' g</td>';
    $html .= '<td>' . $row['dough3'] . ' g</td>';
    $html .= '<td>' . $row['dough4'] . ' g</td>';
    $html .= '<td>' . $row['dough5'] . ' g</td>';
    $html .= '<td>' . $average . ' g</td>';
    $html .= '<td>' . $row['addby'] . '</td>';
    $html .= '<td><img src="newrecipe/sign/' . $row['sign'] . '.png" width="120" height="30"></td>';
    $html .= '</tr>';

    // Child records
    $sq = mysqli_query($con, "SELECT * FROM `dough1` WHERE sid = $row[id]");
    while ($data = mysqli_fetch_assoc($sq)) {
        $avgChild = round(($data['dough'] + $data['dough2'] + $data['dough3'] + $data['dough4'] + $data['dough5']) / 5, 2);

        $html .= '<tr>';
        $html .= '<td>' . $sno++ . '</td>';
        $html .= '<td>' . date('H:i a', strtotime($data['stime'])) . '</td>';
        $html .= '<td>' . $data['dough'] . ' g</td>';
        $html .= '<td>' . $data['dough2'] . ' g</td>';
        $html .= '<td>' . $data['dough3'] . ' g</td>';
        $html .= '<td>' . $data['dough4'] . ' g</td>';
        $html .= '<td>' . $data['dough5'] . ' g</td>';
        $html .= '<td>' . $avgChild . ' g</td>';
        $html .= '<td>' . $data['addby'] . '</td>';
        $html .= '<td><img src="newrecipe/sign/' . $data['sign'] . '.png" width="120" height="30"></td>';
        $html .= '</tr>';
    }

    $html .= '</table>';

    $pdf->writeHTML($html, true, false, true, false, '');
}

$pdf->Output($_SERVER['DOCUMENT_ROOT'] . "upl1/Pack_weight_.pdf", "F");
?>
<iframe src="upl1/Pack_weight_.pdf" frameborder="0" width="100%" height="600px"></iframe>
