<?php

$cdate = date("Y-m-d");

$cquer = mysqli_query($con, "SELECT prodid FROM `mixlog` WHERE date ='$cdate'");
$cqarr = [];
foreach ($cquer as $cdata) {
    $cqarr[] = $cdata['prodid'];
}

?>

<style>
    .product-card {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
    }

    .product-card .card-header {
        background: linear-gradient(135deg, #007bff, #0056b3);
        padding: 18px 24px;
    }

    .product-card label.field-label {
        font-weight: 600;
        font-size: 13px;
        color: #495057;
    }

    .product-card .form-control {
        border-radius: 8px;
        height: calc(2.4em + .75rem + 2px);
    }

    .product-card .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 .2rem rgba(0, 123, 255, .15);
    }

    .product-card .input-group-text {
        background: #e7f1ff;
        color: #007bff;
        border-radius: 8px 0 0 8px;
        border-color: #ced4da;
    }

    .product-card .input-group .form-control {
        border-radius: 0 8px 8px 0;
    }

    .step-title {
        font-weight: 700;
        color: #343a40;
        border-left: 4px solid #007bff;
        padding-left: 10px;
        margin-bottom: 14px;
    }

    .section-box {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 18px 18px 6px;
        margin-bottom: 22px;
    }

    .prod-info {
        display: none;
        background: #e7f1ff;
        color: #0056b3;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 14px;
        margin-bottom: 12px;
    }

    .prod-info .badge-code {
        background: #007bff;
        color: #fff;
        font-size: 12px;
        padding: 3px 10px;
        border-radius: 20px;
        margin-left: 8px;
    }
</style>

<div class="container-fluid py-4">
    <div class="card product-card shadow">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-0 text-white" style="font-size:26px; font-weight:700;"><i class="fa fa-flask mr-2"></i>Start Mixing Log</h5>
                    <small class="text-white-50" style="font-size:15px;">Choose a product, then set the date and start time</small>
                </div>
                <div class="col-md-4 text-right">
                    <a href="admin.php?id=mix_log" class="btn btn-success btn-sm"><i class="fa fa-arrow-left mr-1"></i> Go Back</a>
                </div>
            </div>
        </div>

        <div class="card-body p-4">
            <form method="post">

                <h6 class="step-title">1. Select Product <span class="text-danger">*</span></h6>
                <div class="section-box">
                    <div class="form-group">
                        <label class="field-label">Product</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-cube"></i></span></div>
                            <select name="product" id="productSelect" class="form-control" required>
                                <option value="">-- Select Product [ Product Code ] --</option>
                                <!-- one option per mixlg_product record -->
                                <?php
                                $prodid = mysqli_query($con, "SELECT `id`, `pname`, `pcode` FROM `mixlg_product` order by pname desc");
                                foreach ($prodid as $prodata) {
                                    $prodnid = $prodata['id'];

                                    if(in_array($prodnid,$cqarr)){
                                        continue;
                                    }
                                ?>
                                    <option value="<?= $prodata['id'] ?>"><?= $prodata['pname'] ?> [<?= $prodata['pcode'] ?>]</option>
                                <?php
                                }

                                ?>


                            </select>
                        </div>
                    </div>
                    <div class="prod-info" id="prodInfo">
                        <i class="fa fa-check-circle mr-1"></i> <span id="prodName"></span>
                        <span class="badge-code" id="prodCode"></span>
                    </div>
                </div>

                <h6 class="step-title">2. Date &amp; Start Time</h6>
                <div class="section-box">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="field-label">Date <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-calendar"></i></span></div>
                                <input type="date" name="sdate" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="field-label">Time <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-clock-o"></i></span></div>
                                <input type="time" name="stime" class="form-control" value="<?= date('H:i:s') ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="step-title">3. Mixer Detail</h6>
                <div class="section-box">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="field-label">Mixer Name <span class="text-danger">*</span></label>
                            <div class="input-group">

                                <input type="text" name="mixer_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="field-label">Mixer Number <span class="text-danger">*</span></label>
                            <div class="input-group">

                                <input type="text" name="mix_number" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-3 text-right">
                    <button type="submit" class="btn btn-primary px-5" name="sbmt"><i class="fa fa-save mr-1"></i> Save & Next</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php
if (isset($_POST['sbmt'])) {
    $product = $_POST['product'];
    $stime = $_POST['stime'];
    $sdate = $_POST['sdate'];
    $mixer_name = $_POST['mixer_name'];
    $mix_number = $_POST['mix_number'];
    $mixlog_date = $sdate . ' ' . $stime;
    $unqd = 'Mix' . date('dmY') . '-' . $product;

    $q = mysqli_query($con, "INSERT INTO `mixlog`(`prodid`, `stime`, `date`, `mixername`, `mixerno`, `addby`, `add_on`,`batch`) VALUES('$product','$stime','$sdate','$mixer_name','$mix_number','$user','$mixlog_date','$unqd')");

    if ($q) {
        echo "<script> window.location.href='admin.php?id=mix_logadd1&batch=" . $unqd . "';</script>";
    } else {
        echo "<script>alert('Record Not Added'); window.location.href='mix_logadd.php';</script>";
    }
}



?>