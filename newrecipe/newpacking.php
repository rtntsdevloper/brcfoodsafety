<?php


$date = $_POST['d1'];

if ($date == "") {
	$date = date('Y-m-d');
} else {
	$date = $_POST['d1'];
}


?>
<?php

require('tcpdf/tcpdf.php');
ini_set('max_execution_time', 300);


// create new PDF document
class MYPDF extends TCPDF
{
	private $longTableFooter = '';


	public function Header()
	{
		$image_file = 'images/1.png';
		$image_file1 = 'images/rtnts.png';
		$this->Image($image_file, 5, 5, 25, '', 'PNG', '', 'T', false, 200, '', false, false, 0, false, false, false);
		$this->Image($image_file1, 245, 4, 39, '', 'PNG', '', 'T', false, 200, '', false, false, 0, false, false, false);
		$this->SetFont('centurygothic', '', 20);

		$this->SetXY(115, 0);
		$this->Write(20, 'Packaging Records', '', 0, '10', true, 0, false, false, 0);
	}

	public function Footer()
	{
		$this->SetY(-16);
		$this->SetFont('centurygothic', '', 8);
		$this->writeHTML($this->longTableFooter);
	
	}
	public function setLongTableFooter($html)
	{
		$this->longTableFooter = $html;
	}
}

$pdf = new MYPDF('P', 'mm', 'A4', true, 'UTF-8', false);

$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$pdf->SetMargins(PDF_MARGIN_LEFT, 35, PDF_MARGIN_RIGHT);

$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);


if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
	require_once(dirname(__FILE__) . '/lang/eng.php');
	$pdf->setLanguageArray($l);
}
$pdf->AddPage('L', 'A4');

// $footer = <<<EOD


// <table border="1" cellpadding="6" width="100%" >
//     <tr>
//         <td width="33%">Issue date: 12/09/2024</td>
//         <td width="34%">Ref No: 5.5.01 </td>
//         <td width="33%">Author : Usama Mustafa</td>
//     </tr>
//     <tr>
//         <td width="33%">Version No: 01</td>
//         <td width="34%">Reason for change: New Document</td>
//         <td width="33%">Authorised by: Paramvir Singh Deol</td>
//     </tr>

// </table>
// EOD;
// $pdf->setLongTableFooter($footer);



$pdf->SetFont('centurygothic', '', 8);

$tbl_header = '<style>
table {
   border-spacing: 0;
}
tr {
   padding: 3px 0;
}

th {
      background-color:#F0F0F0;
 border: 1px solid #000000;
   color: #000000;
   text-align: center;
}
td {
  
    border: 1px solid #000000;
   color: #000000;
   text-align: center;
}
</style>
<table id="gallerytab" width="800" cellspacing="0" cellpadding="4" border="0">
  ';

$tbl_footer = '</table>';
$pdf->SetXY(5, 30);

$tbl8 = '';
$tbl8 .= ' <tr>
										  <th width="70">Sno</th>
										   <th width="130">Date</th>
										   <th width="130">Batchcode</th>
                                            <th width="140">Product</th>

											<th width="100">Produced Pack</th>
										
											<th width="100">Top Film</th>
											<th width="100">Bottom Film</th>
											
											<th width="130">Packing Machines</th>
										
											<th width="100">Checks Carried Out By</th>
                                        </tr>
										';
										
$upit = mysqli_query($con, "select * from tblnewpacking where date(datetime)='$date' ORDER by date(datetime) DESC");
$i = 1;
while ($row1 = mysqli_fetch_array($upit)) {
	$sd2 = mysqli_query($con, "select * from tblnewmarination where batchcode='$row1[parentbatch]'");
	$sd3 = mysqli_fetch_array($sd2);

	$sd = mysqli_query($con, "select * from tblnewrecipe where id='$sd3[name]'");
	$sd1 = mysqli_fetch_array($sd);


	$tbl8 .= '
                                               <tr>
										   <td>' . $i . '</td>
										   <td>' . date('d-m-Y h:i A', strtotime($row1['datetime'])) . '</td>
										     <td>' . $row1['productbatch'] . '</td>
										 	 <td>' . $sd1['name'] . ' ('.$row1['packsize'].'g Pack)</td>
											 <td>' . $row1['packqty'] . ' Pack</td>
											 <td>' . $row1['packfilm'] . '</td>
											  <td>' . $row1['botfilm'] . '</td>
	
                                              <td>' . $row1['tray'] . '</td>


											 
										   <td>Tester</td>
                                          </tr>';
	$i++;
}

$pdf->writeHTML($tbl_header . $tbl8 . $tbl_footer, true, false, false, false, '');



$pdf->Output($_SERVER['DOCUMENT_ROOT'] . "upl1/PACKAGING RECORDS.pdf", "F");

// $pdf->Output("finemed/upl1/PACKAGING RECORDS.pdf", "F");
?>
<div class="main-content">
	<div class="breadcrumb">
		<h1 class="mr-2"><?php echo $headingname; ?></h1>
		<ul>
			<li><a href="">Traceability</a></li>
			<li>View Detail</li>
		</ul>
	</div>

	<form name="form1" method="post" action="admin?id=newpacking&id2=<?php echo $_GET['id2']; ?>">
		<div class="row">


			<div class="col-4" style="margin:10px">
				<label for="cc-exp" class="control-label mb-1" id="sd1">Select Date</label>
				<div class="input-group">

					<input type="date" name="d1" id="d1" class="form-control" required />
				</div>
			</div>



			<div class="col-2" style="margin:10px">
				<label for="cc-exp" class="control-label mb-1"></label>
				<div class="input-group">
					<button type="submit" class="btn btn-info" style="float:right" onclick="return cal();">
						<li class="fa fa-list"></li> Select & Go
					</button>
				</div>
			</div>

		</div>
	</form>
	</br></br>



	<div class="row mb-12">
		<div class="col-md-12 mb-12">
			<div class="card text-left">
				<div class="card-body">

					<a href="admin.php?id=newrecord"><button class="btn btn-success" style="float:right; margin-left:15px">Go Back</button></a>
					<a href="upl1/PACKAGING RECORDS.pdf" target="_blank"><button class="btn btn-primary" style="float:right; margin-left:15px">View Report</button></a>
					<a href="admin.php?id=newpacking1"><button class="btn btn-info" style="float:right; margin-left:15px">Add New</button></a>

					<h4 class="card-title mb-3">Packaging Records</h4>


					<div class="row">




						<div class="table-responsive" id="basket">
							<table class="display table table-striped table-bordered" id="zero_configuration_table" style="width:100%">
								<thead>
									<tr>
										<th></th>
										<th>Date</th>
										<th>Batch Code</th>
										<th>Product</th>
										<th>Gas Percentage</th>
										<th>Top Film</th>
										<th>Bottom Film</th>
										<th>Packing Machines </th>
										<th>Photo</th>

									</tr>
								</thead>
								<tbody>


									<?php

									$sql = mysqli_query($con, "select * from tblnewpacking where date(datetime)='$date' ORDER by date(datetime) DESC");
									$i = 0;
									while ($row = mysqli_fetch_array($sql)) {
										$i++;

										$sd2 = mysqli_query($con, "select * from tblnewmarination where batchcode='$row[parentbatch]'");
										$sd3 = mysqli_fetch_array($sd2);

										$sd = mysqli_query($con, "select * from tblnewrecipe where id='$sd3[name]'");
										$sd1 = mysqli_fetch_array($sd);

									?>
										<tr>
											<td><?php echo $i; ?></td>
											<td><?php echo date('d-m-Y h:i A', strtotime($row['datetime'])); ?></td>
											<td><?php echo $row['productbatch']; ?></td>
											<td><?php echo $sd1['name']; ?> (<?php echo $row['packsize'];?>g Pack)</td>
											<td><?php echo $row['gas']; ?>%</td>
											<td><?php echo $row['packfilm']; ?></td>
											<td><?php echo $row['botfilm']; ?></td>
											<td><?php echo $row['tray']; ?></td>
											<td><img src="newrecipe/img/<?php echo $row['img']; ?>" width="70" />

											</td>
										</tr>

									<?php
									}
									?>
								</tbody>
							</table>
						</div>
					</div>





				</div>
			</div>
		</div>
	</div>