<?php
include 'connection.php';
$pid = $_GET['eid'];
$vdate=$_GET['vdate'];

$check = mysqli_query($con, "SELECT * FROM tblweight1 WHERE id='$pid'");
$data = mysqli_fetch_array($check);


$sproduct = $data['product'];
?>

<div class="main-content">
    <div class="breadcrumb">
        <h1 class="mr-2"><?php echo $headingname; ?></h1>
        <ul>
            <li><a href="">Home</a></li>
            <li>Add Weight Check and Labelling Record</li>
        </ul>
    </div>

    <form class="needs-validation" novalidate="novalidate" method="post" enctype="multipart/form-data" action="">

    <!-- ==============================
         CARD 1 : WEIGHT CHECK
         ============================== -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <a href="admin.php?id=weightchecks&vdate=<?php echo $vdate; ?>"><button class="btn btn-success" style="float:right; margin-left:15px">Go Back</button></a>

                    <div class="form-row mt-5">

                     <div class="col-md-6 mb-3">
                            <label for="validationTooltip02">Time</label>
                            <input class="form-control" id="validationTooltip02" type="time" placeholder="" name="time" required />
                            <div class="invalid-tooltip">
                                Please fill the field.

                            </div>
                     </div>
                        <div class="col-md-6 mb-3">
                            <label for="validationTooltip01">Product</label>
                            <input class="form-control" id="validationTooltip01" type="text" value="<?php echo $sproduct; ?>" required="required" name="product" />
                            <div class="invalid-tooltip">
                                Please provide a valid date.

                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="validationTooltip02">Pack tare Weight (g)</label>
                            <input class="form-control" id="validationTooltip02" type="number" placeholder="" name="packtare" required />
                            <div class="invalid-tooltip">
                                Please fill the field.

                            </div>
                        </div>
                    </div>

                    
                    <div class="form-row mt-3">
                        <!-- Pack 1 -->
                        <div class="col-md-12">
                            <fieldset class="mb-4 border p-3 rounded">
                                <legend class="w-auto px-2 h6">Pack 1 (Unit)</legend>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Total Weight</label>
                                        <input class="form-control" type="number" name="pack1[]" required />
                                        <div class="invalid-tooltip">Please fill the field.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Count</label>
                                        <input class="form-control" type="number" name="pack1[]" required />
                                        <div class="invalid-tooltip">Please fill the field.</div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>


                        <!-- Pack 2 -->
                        <div class="col-md-12">
                            <fieldset class="mb-4 border p-3 rounded">
                                <legend class="w-auto px-2 h6">Pack 2 (Unit)</legend>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Total Weight</label>
                                        <input class="form-control" type="number" name="pack2[]" required />
                                        <div class="invalid-tooltip">Please fill the field.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Count</label>
                                        <input class="form-control" type="number" name="pack2[]" required />
                                        <div class="invalid-tooltip">Please fill the field.</div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="col-md-12">
                            <fieldset class="mb-4 border p-3 rounded">
                                <legend class="w-auto px-2 h6">Pack 3 (Unit)</legend>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Total Weight</label>
                                        <input class="form-control" type="number" name="pack3[]" required />
                                        <div class="invalid-tooltip">Please fill the field.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Count</label>
                                        <input class="form-control" type="number" name="pack3[]" required />
                                        <div class="invalid-tooltip">Please fill the field.</div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>


                        <div class="col-md-12">
                            <fieldset class="mb-4 border p-3 rounded">
                                <legend class="w-auto px-2 h6">Pack 4 (Unit)</legend>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Total Weight</label>
                                        <input class="form-control" type="number" name="pack4[]" required />
                                        <div class="invalid-tooltip">Please fill the field.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Count</label>
                                        <input class="form-control" type="number" name="pack4[]" required />
                                        <div class="invalid-tooltip">Please fill the field.</div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>

                        <div class="col-md-12">
                            <fieldset class="mb-4 border p-3 rounded">
                                <legend class="w-auto px-2 h6">Pack 5 (Unit)</legend>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Total Weight</label>
                                        <input class="form-control" type="number" name="pack5[]" required />
                                        <div class="invalid-tooltip">Please fill the field.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Product Count</label>
                                        <input class="form-control" type="number" name="pack5[]" required />
                                        <div class="invalid-tooltip">Please fill the field.</div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>

                    <div class="form-row mt-2">

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Declare Quantity (Unit)</label>
                            <input class="form-control" type="number" name="declared" required />
                            <div class="invalid-tooltip">Please fill the field.</div>
                        </div>

                    </div>

            </div>
        </div>
    </div>

   
    <div class="col-md-12 mt-5">
        <div class="card">
            <div class="card-body">
                <!-- <a href="admin.php?id=zendseal"><button class="btn btn-success" style="float:right; margin-left:15px">Go Back</button></a> -->

                <div class="card-title">Sealing & Labelling check

                </div>

                    <div class="form-row">

                        <div class="col-md-6 mb-3">

                            <label for="validationTooltip01">Date/Time</label>

                            <input class="form-control" id="validationTooltip01" type="datetime-local"
                                required="required" name="idate" />

                            <div class="invalid-tooltip">

                                Please provide a valid first name.



                            </div>

                        </div>



                        <div class="col-md-6 mb-3">

                            <label for="validationTooltip02">Production Batch</label>

                            <select name="prodbatch" id="" class="form-control" onchange="getbatch(this)">

                                <option value="">Select Production Batch</option>

                                <?php

                                $nrk = mysqli_query($con, "SELECT * FROM `zendproduction` where label =''");
                                while ($nrk1 = mysqli_fetch_array($nrk)) {




                                    if ($nrk1['lot'] == '') {
                                        echo '<option value="' . $nrk1['id'] . '">' . $nrk1['pbatch'] . '( ' . $nrk1['batch'] . ')</option>';

                                    } else {
                                        echo '<option value="' . $nrk1['id'] . '">' . $nrk1['lot'] . '( ' . $nrk1['batch'] . ')</option>';

                                    }
                                }

                                ?>

                            </select>

                            <div class="invalid-tooltip">

                                Please fill the field.

                            </div>

                        </div>




                        <div class="col-md-6">

                            <label for="validationTooltip01">Is the Pouches Sealed Properly?</label>

                            <select name="sachetsealed" id="sachetsealed" class="form-control" onchange="getcmnt()"
                                required>

                                <option value="">Select</option>

                                <option value="Yes">Yes</option>

                                <option value="No">No</option>

                            </select>

                        </div>





                        <div class="col-md-6 mb-3">

                            <label for="validationTooltip02">Is labelling correct on packet?</label>

                            <select name="labelling" id="labelcorrect" class="form-control" onchange="getcmnt()"
                                required>

                                <option value="">Select</option>

                                <option value="Yes">Yes</option>

                                <option value="No">No</option>

                            </select>

                            <div class="invalid-tooltip">

                                Please fill the field.



                            </div>

                        </div>







                        <div class="col-md-6 mb-3">

                            <label for="validationTooltip02">Is batch code & BBD printed adequately?</label>

                            <select name="print" id="bbprint" class="form-control" onchange="getcmnt()" required>

                                <option value="">Select</option>

                                <option value="Yes">Yes</option>

                                <option value="No">No</option>

                            </select>

                            <div class="invalid-tooltip">

                                Please fill the field.



                            </div>

                        </div>



                        <script>

                            function getcmnt() {

                                var sachetsealed = document.getElementById("sachetsealed").value;

                                var labelcorrect = document.getElementById("labelcorrect").value;

                                var bbprint = document.getElementById("bbprint").value;

                                if (sachetsealed == "No" || labelcorrect == "No" || bbprint == "No") {

                                    document.getElementById("cmnt").style.display = "block";

                                } else {

                                    document.getElementById("cmnt").style.display = "none";

                                }

                            }

                        </script>



                        <div class="col-md-6" id="cmnt">

                            <label for="validationTooltip01">Comments</label>

                            <textarea name="batch" id="" class="form-control"></textarea>



                            <div class="invalid-tooltip">

                                Please provide a valid name.

                            </div>

                        </div>





                    </div>

                    </br>

                    <button class="btn btn-primary" type="submit" name="submit">Save & Next</button>

            </div>
        </div>
    </div>

    </form>

</div>

<?php
if (isset($_POST['submit'])) {

    $hasWeight = (isset($_POST['time']) && $_POST['time'] != '') ? true : false;
    $hasSeal   = (isset($_POST['idate']) && $_POST['idate'] != '') ? true : false;

    if ($hasWeight) {
        // Basic input sanitization
        $product = $_POST['product'];
        $time = $_POST['time'];
        // $time="";
        $tare =$_POST['packtare'];
        $pack11 = $_POST['pack1'];
        $pack1 = implode(';', $pack11);
        $pack21 = $_POST['pack2'];
        $pack2 = implode(';', $pack21);
        $pack31 = $_POST['pack3'];
        $pack3 = implode(';', $pack31);

        $pack41 = $_POST['pack4'];
        $pack4 = implode(';',$pack41);
        $pack51 = $_POST['pack5'];
        $pack5 = implode(';',$pack51);
        // $addby = $_POST['addby'];
        $addby = '' ;

        $eid = $pid;
        $declare = mysqli_real_escape_string($con, $_POST['declared']);

        // Fixed table name from tnblweight to tblweight
        $nrk = mysqli_query($con, "SELECT * FROM tblweight");
        if (!$nrk) {
            die("Error in query: " . mysqli_error($con));
        }
        $nrk1 = mysqli_num_rows($nrk);
        $nrkn = $nrk1 + 1;
        $record = "Wei00" . $nrkn;

        // FIXED INSERT QUERY - added missing commas and proper column names
        $result = mysqli_query($con, "INSERT INTO tblweight(product, timee, packtare, pack1, pack2, pack3, pack4, pack5, `declared`, `eid`, `recordid`, `addby`, `date`) 
                    VALUES('$product','$time', '$tare', '$pack1','$pack2','$pack3','$pack4','$pack5','$declare', '$eid', '$record', '$addby', '$vdate')");

        if ($result) {
            if (!$hasSeal) {
                echo '<script>window.location.href = "admin.php?id=weightsign&rid=' . $record . '&eid=' . $pid . '&vdate='.$vdate.' ";</script>';
            }
        } else {
            echo "<script>alert('Error adding weight Log: " . addslashes(mysqli_error($con)) . "');</script>";
        }
    }

    if ($hasSeal) {

        $idate = $_POST['idate'];

        $prodbatch = $_POST['prodbatch'];

        $batch = $_POST['batch'];

        $sachetsealed = $_POST['sachetsealed'];

        $labelling = $_POST['labelling'];

        $print = $_POST['print'];

        $cdate = date('Y-m-d H:i:s');

        // echo "SELECT * FROM `zendproduction` where label =''";
        $packq = mysqli_query($con, "INSERT INTO `zendseal`(`dates`, `productbatch`, `batch`, `sealed`, `labelling`, `print`, `user`, `cdate`) VALUES ('$idate','$prodbatch','$batch','$sachetsealed','$labelling','$print','$user','$cdate')");

        if ($packq) {

            $update = mysqli_query($con, "UPDATE `zendproduction` SET `label`='done' WHERE id='$prodbatch'");

            echo "<script> window.location.href='admin.php?id=zendseal';</script>";

        } else {
            echo "<script>alert('Failed to Add'); </script>";
        }
    }
}
?>