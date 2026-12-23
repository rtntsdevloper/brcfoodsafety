<?php
$mid = $_GET['mid'];

require('tcpdf/tcpdf.php');


// ============================================================
// CUSTOM PDF CLASS — Header (2 logos + heading) + Footer (table)
// ============================================================
class MYPDF extends TCPDF
{
    private $footerData;
    private $reportTitle;

    public function __construct($orientation, $unit, $format, $unicode, $encoding, $footerData)
    {
        parent::__construct($orientation, $unit, $format, $unicode, $encoding);
        $this->footerData  = $footerData;
    }

    // ---------- HEADER: Left logo | Centered heading | Right logo ----------
    public function Header()
    {
        $image_file  = 'images/1.png';       // ← your left logo
        $image_file1 = 'images/rtnts.png';   // ← your right logo

        $this->Image($image_file,  15,  5, 20, '', 'png', '', 'T', false, 200, '', false, false, 0, false, false, false);
        $this->Image($image_file1, 240, 5, 28, '', 'png', '', 'T', false, 200, '', false, false, 0, false, false, false);

        $this->SetFont('courier', 'B', 20);
        $this->SetXY(55, 8);
        $this->Cell(180, 5, "Mixing Log", 0, 0, 'C');

        // Divider line under header
        $this->SetDrawColor(78, 115, 223);
        $this->SetLineWidth(0.5);
        $this->Line(15, 27, 282, 27);
    }

    // ---------- FOOTER: table with issue/author/version/reason ----------
    public function Footer()
    {
        $this->SetY(-25);
        $this->SetFont('courier', '', 9);

        $footerContent = '
        <table border="0.1" cellpadding="4">
            <tr>
                <td width="33%">Issue date: ' . htmlspecialchars($this->footerData['issuedate']) . '</td>
                <td width="33%" style="text-align:center;" rowspan="2">Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages() . '</td>
                <td width="33%">Author: ' . htmlspecialchars($this->footerData['author']) . '</td>
            </tr>
            <tr>
                <td width="33%">Version: ' . htmlspecialchars($this->footerData['version']) . '</td>
                <td width="33%">Authorised by: ' . htmlspecialchars($this->footerData['authorisedby']) . '</td>
            </tr>
            <tr>
                <td width="33%">Reason for Change: ' . htmlspecialchars($this->footerData['reason']) . '</td>
                <td width="66%" colspan="2">Print on: ' . date('d/m/Y H:i') . '</td>
            </tr>
        </table>';

        $this->writeHTML($footerContent, true, false, true, false, '');
    }
}


$batchquery = mysqli_query($con, "SELECT m.id, m.stime, m.date, mx.pname, m.prodid, mx.pcode 
                                  FROM `mixlog` AS m 
                                  JOIN mixlg_product AS mx ON mx.id = m.prodid 
                                  WHERE m.id = '$mid'");
$batchq = mysqli_fetch_array($batchquery);


$subq  = mysqli_query($con, "SELECT * FROM `mixlogsub` WHERE main = '$mid'");
$subq1 = mysqli_num_rows($subq);

// ---------- Footer data (from tblformcontrol) ----------
$qsp  = mysqli_query($con, "SELECT * FROM `tblformcontrol` WHERE id='2'");
$qsp1 = mysqli_fetch_array($qsp);

$footerData = [
    'issuedate'   => $qsp1['issuedate'],
    'author'      => $qsp1['author'],
    'authorisedby' => $qsp1['authoriesby'],
    'version'     => $qsp1['version'],
    'refno'       => $qsp1['refno'],
    'reason'      => $qsp1['reason']
];


// ============================================================
// CREATE PDF — Landscape A4, custom header/footer
// ============================================================
$pdf = new MYPDF('L', 'mm', 'A4', true, 'UTF-8', $footerData);

$pdf->SetCreator('Mixing Log System');
$pdf->SetTitle('Batch History - ' . $batchq['pname']);

// Enable header/footer (we override them in the class)
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(true);

// Margins: top 40mm (clear header), bottom 30mm (clear footer)
$pdf->SetMargins(15, 40, 15);
$pdf->SetHeaderMargin(5);
$pdf->SetFooterMargin(25);
$pdf->SetAutoPageBreak(true, 30);

$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);


// ============================================================
// PAGE 1 — Product summary
// ============================================================
$pdf->AddPage();
$pdf->SetFont('centurygothic', '', 15);
$headerHtml = '
<style>
    .info-box { background-color: #f0f4ff; border: 1px solid #c5d3f0; padding: 10px; margin-bottom: 12px; }
    .info-label { font-size: 10px; color: #888888; }
    .info-value { font-size: 14px; font-weight: bold; color: #2e3a59; }
    .sub { color: #666666; font-size: 11px; margin-bottom: 10px; }
</style>

<div class="sub" ><strong style="font-size: 12px;">Date:</strong> ' . date('d F Y', strtotime($batchq['date'])) . '</div>

<div class="info-box">
    <table border="0" cellpadding="4">
        <tr>
            <td width="50%"><span class="info-label">Product</span><br><span class="info-value">' . htmlspecialchars($batchq['pname']) . '</span></td>
            <td width="25%"><span class="info-label">Product Code</span><br><span class="info-value">' . htmlspecialchars($batchq['pcode']) . '</span></td>
            <td width="25%"><span class="info-label">Total Batches</span><br><span class="info-value">' . $subq1 . '</span></td>
        </tr>
    </table>
</div>
';

$pdf->writeHTML($headerHtml, true, false, true, false, '');


// ============================================================
// BATCH LOOP — each batch on a new page (except first, which
// shares page 1 with the summary)
// ============================================================
$batchIndex = 0;

foreach ($subq as $subdata) {
    $subid = $subdata['id'];
    $batchIndex++;

    // First batch continues on page 1; others get a new page
    if ($batchIndex > 1) {
        $pdf->AddPage();
    }

    $html = '
    <style>
        .batch-title { color: #224abe; font-size: 16px; font-weight: bold; margin-bottom: 2px; }
        .batch-sub { color: #666666; font-size: 11px; margin-bottom: 8px; }
        .batch-head { background-color: #eef2fd; border-left: 3px solid #4e73df; padding: 6px 10px; font-size: 12px; margin-bottom: 8px; }
        .batch-head b { color: #224abe; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th { background-color: #eaecf4; color: #5a5c69; padding: 6px; border: 1px solid #d0d5e0; text-align: left; }
        td { padding: 6px; border: 1px solid #e0e4ee; }
        .qty { text-align: right; font-weight: bold; }
        .total-row { background-color: #eef2fd; font-weight: bold; color: #224abe; }
        .total-row td { border-top: 2px solid #c5d3f0; }
    </style>

    <div class="batch-title"> #' . htmlspecialchars($subdata['batch']) . '</div>
    <div class="batch-sub"> Batch ' . $batchIndex . ' of ' . $subq1 . ' &nbsp;|&nbsp; ' . htmlspecialchars($batchq['pname']) . ' (' . htmlspecialchars($batchq['pcode']) . ')</div>

    <div class="batch-head">
        Time: <b>' . date('h:i a', strtotime($subdata['btime'])) . '</b>
        &nbsp;|&nbsp; Date: <b>' . date('d M Y', strtotime($batchq['date'])) . '</b>
    </div>

    <table cellpadding="4">
        <thead>
            <tr>
                <th width="6%">#</th>
                <th width="44%">Ingredient</th>
                <th width="20%">Batch Code</th>
                <th width="15%" class="qty">Quantity</th>
                <th width="15%">Type</th>
            </tr>
        </thead>
        <tbody>';

    $snx = 0;

    if ($subdata['additonal'] == 'yes') {
        $subatch = mysqli_query($con, "SELECT ingid, ingname, batch, qty, type FROM `mixlogsub1` WHERE main = '$subid'");
        foreach ($subatch as $subbdata) {
            $snx++;
            $ingid = $subbdata['ingid'];
            if ($subbdata['type'] == 'Main') {
                $rt = mysqli_query($con, "SELECT qty FROM `mixlogsub1` WHERE ingid = '$ingid' AND main = '$subid' AND type = 'Addition'");
                $rtqty = 0;
                if ($rt && mysqli_num_rows($rt) > 0) {
                    $rt1 = mysqli_fetch_assoc($rt);
                    $rtqty = (float)$rt1['qty'];
                }
                $mqty = (float)$subbdata['qty'] - $rtqty;
            } else {
                $mqty = $subbdata['qty'];
            }
            $html .= '<tr>
                <td width="6%">' . $snx . '</td>
                <td width="44%"><b>' . htmlspecialchars($subbdata['ingname']) . '</b></td>
                <td width="20%">' . htmlspecialchars($subbdata['batch']) . '</td>
                <td class="qty" width="15%">' . $mqty . 'g</td>
                <td width="15%">' . htmlspecialchars($subbdata['type']) . '</td>
            </tr>';
        }
    } else {
        $subatch = mysqli_query($con, "SELECT ingname, batch, qty, type FROM `mixlogsub1` WHERE main = '$subid'");
        foreach ($subatch as $subbdata) {
            $snx++;
            $html .= '<tr>
                <td width="6%">' . $snx . '</td>
                <td width="44%"><b>' . htmlspecialchars($subbdata['ingname']) . '</b></td>
                <td width="20%">' . htmlspecialchars($subbdata['batch']) . '</td>
                <td class="qty" width="15%">' . $subbdata['qty'] . 'g</td>
                <td width="15%">' . htmlspecialchars($subbdata['type']) . '</td>
            </tr>';
        }
    }

    $html .= '
            <tr class="total-row">
                <td></td>
                <td colspan="2">Batch Total</td>
                <td class="qty">80.50g</td>
                <td></td>
            </tr>
        </tbody>
    </table>';

    $pdf->writeHTML($html, true, false, true, false, '');
}



$filenm = "Mixing_log-" . $mid . ".pdf";
// ---------- Stream inline (browser shows in iframe) ----------
$pdf->Output($_SERVER['DOCUMENT_ROOT'] . "finemed/mixlog/pdf/" . $filenm . "", "F");



?>



<style>
    /* ===================== DESIGN TOKENS ===================== */
    :root {
        --brand: #6366f1;
        --brand-soft: #eef2ff;
        --brand-deep: #4338ca;
        --ink: #1e293b;
        --ink-soft: #64748b;
        --ink-mute: #94a3b8;
        --line: #e2e8f0;
        --line-soft: #f1f5f9;
        --bg-page: #f8fafc;
    }

    /* ===================== PAGE WRAPPER ===================== */
    .pdf-wrap {
        background: var(--bg-page);
        padding: 24px;
        border-radius: 16px;
        font-family: -apple-system, "Segoe UI", Roboto, sans-serif;
        color: var(--ink);
    }

    /* ===================== HERO HEADER ===================== */
    .pdf-hero {
        background: linear-gradient(135deg, #a5b4fc 0%, #818cf8 50%, #6366f1 100%);
        border-radius: 16px;
        padding: 22px 28px;
        color: #fff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -10px rgba(99, 102, 241, .45);
        margin-bottom: 20px;
    }

    .pdf-hero::before {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .12);
        top: -80px;
        right: -40px;
    }

    .pdf-hero::after {
        content: "";
        position: absolute;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        bottom: -50px;
        right: 140px;
    }

    .pdf-hero .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(255, 255, 255, .2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-right: 14px;
    }

    .pdf-hero h5 {
        margin: 0;
        font-weight: 700;
        font-size: 18px;
        letter-spacing: -.2px;
    }

    .pdf-hero p {
        margin: 3px 0 0;
        font-size: 13px;
        opacity: .9;
    }

    .pdf-hero .btn-hero {
        background: #fff;
        color: var(--brand-deep);
        border: 0;
        font-weight: 600;
        font-size: 13px;
        padding: 8px 16px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
        transition: all .2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .pdf-hero .btn-hero:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .18);
        color: var(--brand-deep);
        text-decoration: none;
    }

    .pdf-hero .btn-hero-ghost {
        background: rgba(255, 255, 255, .18);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .35);
        font-weight: 600;
        font-size: 13px;
        padding: 8px 16px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all .2s ease;
    }

    .pdf-hero .btn-hero-ghost:hover {
        background: rgba(255, 255, 255, .3);
        color: #fff;
        text-decoration: none;
    }

    /* ===================== PDF FRAME CARD ===================== */
    .pdf-frame-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid var(--line);
        overflow: hidden;
        box-shadow: 0 4px 20px -8px rgba(15, 23, 42, .10);
        transition: box-shadow .25s ease;
    }

    .pdf-frame-card:hover {
        box-shadow: 0 12px 32px -16px rgba(15, 23, 42, .18);
    }

    /* ===================== BROWSER-LIKE TOOLBAR ===================== */
    .pdf-toolbar {
        background: #fafbfc;
        border-bottom: 1px solid var(--line);
        padding: 12px 18px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .pdf-toolbar .dots {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .pdf-toolbar .dots span {
        display: inline-block;
        width: 11px;
        height: 11px;
        border-radius: 50%;
    }

    .pdf-toolbar .dots span:nth-child(1) {
        background: #ef4444;
    }

    .pdf-toolbar .dots span:nth-child(2) {
        background: #f59e0b;
    }

    .pdf-toolbar .dots span:nth-child(3) {
        background: #10b981;
    }

    .pdf-toolbar .file-name {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink-soft);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex: 1;
        justify-content: center;
    }

    .pdf-toolbar .file-name .fa {
        color: #ef4444;
        font-size: 15px;
    }

    .pdf-toolbar .actions {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .pdf-toolbar .actions a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ink-soft);
        background: #fff;
        border: 1px solid var(--line);
        padding: 6px 12px;
        border-radius: 8px;
        text-decoration: none;
        transition: all .18s ease;
    }

    .pdf-toolbar .actions a:hover {
        background: var(--brand-soft);
        border-color: #c7d2fe;
        color: var(--brand-deep);
        text-decoration: none;
    }

    /* ===================== IFRAME ===================== */
    .pdf-iframe {
        width: 100%;
        height: 82vh;
        min-height: 500px;
        border: 0;
        display: block;
        background: #eef2f6;
    }

    /* ===================== MOBILE FALLBACK ===================== */
    .pdf-fallback {
        display: none;
        padding: 50px 24px;
        text-align: center;
    }

    .pdf-fallback .fa {
        font-size: 56px;
        color: #cbd5e1;
        margin-bottom: 14px;
        display: block;
    }

    .pdf-fallback p {
        color: var(--ink-soft);
        font-size: 14px;
        margin-bottom: 18px;
    }

    .pdf-fallback a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #818cf8, #6366f1);
        color: #fff !important;
        font-weight: 600;
        font-size: 14px;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
        box-shadow: 0 6px 16px -6px rgba(99, 102, 241, .55);
        transition: all .2s ease;
    }

    .pdf-fallback a:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px -8px rgba(99, 102, 241, .65);
        color: #fff !important;
        text-decoration: none;
    }

    /* ===================== RESPONSIVE ===================== */
    @media (max-width: 767px) {
        .pdf-wrap {
            padding: 16px;
        }

        .pdf-hero {
            padding: 18px 20px;
        }

        .pdf-hero h5 {
            font-size: 16px;
        }

        .pdf-hero .icon-box {
            width: 42px;
            height: 42px;
            font-size: 18px;
        }

        .pdf-toolbar {
            padding: 10px 14px;
        }

        .pdf-toolbar .file-name {
            justify-content: flex-start;
            font-size: 12.5px;
        }

        .pdf-iframe {
            height: 70vh;
        }
    }

    /* Hide iframe on very small screens — show fallback */
    @media (max-width: 480px) {
        .pdf-iframe {
            display: none;
        }

        .pdf-fallback {
            display: block;
        }
    }
</style>


<!-- ===================== PAGE WRAPPER ===================== -->
<div class="pdf-wrap">

    <!-- ===================== HERO HEADER ===================== -->
    <div class="pdf-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-center position-relative" style="z-index:2;">

            <div class="d-flex align-items-center mb-3 mb-md-0">
                <div class="icon-box"><i class="fa fa-file-pdf-o"></i></div>
                <div>
                    <h5>Boxing Records</h5>
                    <p>Boxing Records document preview</p>
                </div>
            </div>

            <div class="d-flex">
                <a href="admin.php?id=mix_log" class="btn btn-hero mr-2"><i class="fa fa-arrow-left mr-1"></i> Go Back</a>

            </div>

        </div>
    </div>


    <!-- ===================== PDF FRAME CARD ===================== -->
    <div class="pdf-frame-card">

        <!-- TOOLBAR -->
        <div class="pdf-toolbar">
            <div class="dots">
                <span></span><span></span><span></span>
            </div>



            <div class="actions">
                <a href="mixlog/pdf/<?= $filenm  ?>" download>
                    <i class="fa fa-download"></i> Download
                </a>
                <a href="mixlog/pdf/<?= $filenm  ?>" target="_blank">
                    <i class="fa fa-external-link"></i> Open
                </a>
            </div>
        </div>

        <!-- IFRAME -->
        <iframe
            class="pdf-iframe"
            src="mixlog/pdf/<?= $filenm  ?>"
            title="Boxing Records PDF"
            frameborder="0">
        </iframe>

        <!-- MOBILE FALLBACK -->
        <div class="pdf-fallback">
            <i class="fa fa-file-pdf-o"></i>
            <p>Your device can't preview this PDF here.</p>
            <a href="mixlog/pdf/<?= $filenm  ?>" target="_blank">
                <i class="fa fa-external-link"></i> Open PDF
            </a>
        </div>

    </div>

</div>