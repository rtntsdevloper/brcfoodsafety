<?php
$batchid = $_GET['uid'];

$batchquery = mysqli_query($con, "SELECT m.id,m.stime,m.date,mx.pname,m.prodid,mx.pcode FROM `mixlog` as m  join mixlg_product as mx on  mx.id = m.prodid   WHERE m.id='$batchid'");
$batchq = mysqli_fetch_array($batchquery);

$prodid = $batchq['prodid'];

$batchdate =  $batchq['date'];

?>

<style>
    .product-card {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .product-card .card-header {
        background: linear-gradient(135deg, #007bff, #0056b3);
        padding: 16px 22px;
    }

    .product-card .form-control {
        border-radius: 8px;
    }

    .product-card .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 .2rem rgba(0, 123, 255, .15);
    }

    .info-strip {
        background: #e7f1ff;
        color: #0056b3;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 14px;
    }

    .question-box {
        background: #fff8e6;
        border: 1px solid #ffe3a3;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 16px;
    }

    .question-box .q-text {
        font-weight: 700;
        color: #7a5b00;
        margin-bottom: 8px;
    }

    .ing-table {
        min-width: 640px;
        margin-bottom: 0;
    }

    .ing-table thead th {
        background: #343a40;
        color: #fff;
        font-size: 13px;
        text-transform: uppercase;
        border: 0;
    }

    .ing-table td {
        vertical-align: middle;
    }

    .dt-row {
        display: flex;
        min-width: 640px;
        border: 1px solid #dee2e6;
        border-top: 0;
        background: #fff;
    }

    .dt-cell {
        padding: .5rem .75rem;
        display: flex;
        align-items: center;
        border-left: 1px solid #dee2e6;
    }

    .dt-cell:first-child {
        border-left: 0;
    }

    .dt-cell input {
        width: 100%;
    }

    .dt-sn {
        width: 60px;
        flex: 0 0 60px;
        justify-content: space-between;
        font-size: 14px;
    }

    .dt-ing {
        flex: 1 1 auto;
    }

    .dt-qty {
        width: 150px;
        flex: 0 0 150px;
    }

    .dt-batch {
        width: 250px;
        flex: 0 0 250px;
    }

    .dt-sn .remove-extra {
        color: #dc3545;
        cursor: pointer;
        background: none;
        border: 0;
        padding: 0;
        font-size: 13px;
    }
</style>

<div class="container-fluid py-4">
    <div class="card product-card shadow">
        <div class="card-header">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="mb-0 text-white"><i class="fa fa-list-ul mr-2"></i>Mixing Log Ingredients</h5>
                </div>
                <div class="col-md-4 text-right">
                    <a href="admin.php?id=mix_log" class="btn btn-success btn-sm"><i class="fa fa-arrow-left mr-1"></i> Go Back</a>
                </div>
            </div>
        </div>
        <div class="card-body">

            <div class="info-strip mb-3">
                <strong>Product:</strong> <?= $batchq['pname'] ?> (<?= $batchq['pcode'] ?>) &nbsp;|&nbsp;
                <strong>Date:</strong> <?= date('d-m-Y', strtotime($batchdate)) ?> &nbsp;

            </div>

            <form method="Post">
                <div class="info-strip mb-3">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Time:</strong>
                            <input type="mtime" name="stime" class="form-control" value="<?= date('H:i:s') ?>" required>
                        </div>
                    </div>

                </div>


                <div class="table-responsive">
                    <table class="table table-bordered ing-table">
                        <thead>
                            <tr>
                                <th style="width:60px;">#</th>
                                <th>Ingredient</th>
                                <th style="width:150px;">Quantity</th>
                                <th style="width:250px;">Batch</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- one row per mixlg_product1 record -->

                            <?php

                            $prod = mysqli_query($con, "SELECT ingredient,id,quantity FROM `mixlg_product1` WHERE prodid ='$prodid'");
                            $sno = 0;
                            foreach ($prod as $proddata) {
                                $sno++;
                                $proding = $proddata['id'];
                                $batchdata = mysqli_query($con, "SELECT batch FROM `mixlg_daily` WHERE date ='$batchdate' and ingid ='$proding' and status='Active'");
                                $batchdata1 = mysqli_fetch_assoc($batchdata);

                            ?>
                                <tr>
                                    <td><?= $sno ?> <input type="hidden" name="ingid[]" value="<?= $proding ?>"></td>
                                    <td><?= $proddata['ingredient'] ?> <input type="hidden" name="ing[]" value="<?= $proddata['ingredient'] ?>"></td>
                                    <td> <?= $proddata['quantity'] ?>g <input type="hidden" name="qty[]" value="<?= $proddata['quantity'] ?>"></td>
                                    <td><input type="text" name="batch[]" class="form-control" placeholder="Enter batch" value="<?= $batchdata1['batch'] ?>" readonly></td>
                                </tr>

                            <?php
                            }


                            ?>


                        </tbody>
                    </table>


                </div>

                <div class="question-box mt-3">
                    <div class="q-text"><i class="fa fa-question-circle mr-1"></i> Is there any change in raw material from the previous batch?</div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="chgYes" name="raw_change" value="yes" class="custom-control-input" required>
                        <label class="custom-control-label" for="chgYes">Yes</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="chgNo" name="raw_change" value="no" class="custom-control-input">
                        <label class="custom-control-label" for="chgNo">No</label>
                    </div>
                </div>



                <div class="border-top pt-3 mt-3 text-right">
                    <button type="submit" class="btn btn-primary px-4" name="sbmt"><i class="fa fa-save mr-1"></i> Save Log</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['sbmt'])) {
    $stdate = date('Y-m-d H:i:s');


    $batchcheck = mysqli_query($con, "SELECT * FROM `mixlogsub` WHERE main='$batchid'");
    $batchnm = mysqli_num_rows($batchcheck);
    $batchnm1 = "Batch" . $batchnm + 1;
    $mtime = $_POST['stime'];
    $raw_change = $_POST['raw_change'];



    // batch sub table insert 
    $batch = mysqli_query($con, "INSERT INTO `mixlogsub`(`main`, `sdtime`, `batch`, `add_by`,`prodid`,`btime`,`additonal`) VALUES ('$batchid','$stdate','$batchnm1','$user','$prodid','$mtime','$raw_change')");

    $balid = mysqli_insert_id($con);

    //ingredient detail add 

    $ingid = $_POST['ingid'];

    foreach ($ingid as $ikey => $ivalue) {

        $ingname = $_POST['ing'][$ikey];
        $ingqty = $_POST['qty'][$ikey];
        $ingbatch = $_POST['batch'][$ikey];


        $batch1 = mysqli_query($con, "INSERT INTO `mixlogsub1`( `main`, `ingid`, `ingname`, `qty`, `batch`,`type`) VALUES ('$balid','$ivalue','$ingname','$ingqty',' $ingbatch','Main')");
    }

    if ($batch && $batch1) {


        if ($raw_change == 'yes') {

            echo "<script> window.location.href='admin.php?id=mix_logsub1&batch=" . $batchid . "&sub=" . $balid . "';</script>";
        } else {
            echo "<script> window.location.href='admin.php?id=mix_log';</script>";
        }
    }
}









?>