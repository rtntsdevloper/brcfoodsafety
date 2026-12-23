<?php
$mid = $_GET['mid'];

$batchquery = mysqli_query($con, "SELECT m.id,m.stime,m.date,mx.pname,m.prodid,mx.pcode ,m.status FROM `mixlog` as m  join mixlg_product as mx on  mx.id = m.prodid   WHERE m.id='$mid'");
$batchq = mysqli_fetch_array($batchquery);

$prodid = $batchq['prodid'];

$batchdate =  $batchq['date'];


$subq = mysqli_query($con, "SELECT * FROM `mixlogsub` WHERE main='$mid'");
$subq1 = mysqli_num_rows($subq);

?>


<style>
    /* ---- Theme: #4e73df -> #224abe ---- */
    .bh-hero {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        border-radius: 10px;
    }

    .bh-icon {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #fff;
        background: linear-gradient(135deg, #4e73df, #224abe);
        flex-shrink: 0;
    }

    .bh-card {
        border: 1px solid #e3e6f0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(34, 74, 190, .06);
    }

    /* ---- Product detail ---- */
    .bh-label {
        color: #858796;
        font-size: 13px;
        margin-bottom: 2px;
    }

    .bh-value {
        font-size: 18px;
        font-weight: 700;
        color: #2e3a59;
    }

    .bh-stat {
        background: #f8f9fc;
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        padding: 8px 18px;
        text-align: center;
    }

    /* ---- Batch header ---- */
    .bh-card .card-header {
        background: #f8f9fc !important;
        border-bottom: 1px solid #e3e6f0;
        border-left: 4px solid #4e73df;
        padding: 14px 20px;
        align-items: center;
    }

    .bh-card .card-header>b {
        font-size: 16px;
        color: #224abe;
    }

    .bh-card .card-header .text-muted b {
        background: #fff;
        border: 1px solid #e3e6f0;
        border-radius: 4px;
        padding: 2px 8px;
    }

    /* ---- Ingredient table ---- */
    .bh-table th {
        background: #eaecf4;
        font-size: 13px;
        color: #5a5c69;
        font-weight: 600;
        border-top: 0;
        border-bottom: 0;
        padding: 10px 16px;
    }

    .bh-table td {
        padding: 10px 16px;
        border-top: 1px solid #eef0f6;
        vertical-align: middle;
    }

    .bh-table tbody tr:hover {
        background: #f5f7ff;
    }

    .bh-table tbody td:nth-child(2) {
        font-weight: 600;
        color: #2e3a59;
    }

    .bh-table tbody td:nth-child(3),
    .bh-table tbody td:first-child {
        color: #858796;
    }

    .bh-table .qty {
        text-align: right;
        font-variant-numeric: tabular-nums;
        font-weight: 600;
    }

    .bh-table tfoot tr {
        background: #eef2fd !important;
        color: #224abe;
    }

    .bh-table tfoot td {
        border-top: 2px solid #d4ddf7;
    }

    @media (max-width:767px) {
        .bh-card .card-header .text-muted {
            margin-top: 6px;
        }
    }

    /* ---- Hero text + buttons ---- */
    .bh-hero {
        padding: 28px 32px !important;
        box-shadow: 0 6px 18px rgba(34, 74, 190, .25);
    }

    .bh-hero-title {
        font-size: 28px;
        font-weight: 700;
        line-height: 1.2;
        margin: 0 0 6px;
        color: #fff;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .15);
    }

    .bh-hero-title .fa {
        background: rgba(255, 255, 255, .18);
        width: 44px;
        height: 44px;
        line-height: 44px;
        text-align: center;
        border-radius: 10px;
        margin-right: 12px;
        font-size: 22px;
    }

    .bh-hero-sub {
        font-size: 16px;
        color: #e8edff;
        margin: 0;
        padding-left: 56px;
    }

    .bh-btn {
        font-size: 15px;
        font-weight: 700;
        padding: 10px 22px;
        border-radius: 8px;
    }

    .bh-btn-add {
        background: #fff;
        color: #224abe;
        border: 2px solid #fff;
        box-shadow: 0 3px 10px rgba(0, 0, 0, .18);
    }

    .bh-btn-add:hover {
        background: #eef2fd;
        color: #1a3a9a;
        border-color: #eef2fd;
    }

    .bh-btn-back {
        background: rgba(255, 255, 255, .15);
        color: #fff;
        border: 2px solid rgba(255, 255, 255, .85);
    }

    .bh-btn-back:hover {
        background: #fff;
        color: #224abe;
    }

    .bh-btn:focus {
        box-shadow: 0 0 0 3px rgba(255, 255, 255, .5);
    }

    @media (max-width:767px) {
        .bh-hero-sub {
            padding-left: 0;
            margin-top: 4px;
        }

        .bh-hero-title {
            font-size: 24px;
        }
    }
</style>


<div class="bh-hero text-white mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div class="mb-3 mb-md-0">
            <h4 class="bh-hero-title"><i class="fa fa-history"></i>Batch History</h4>
            <p class="bh-hero-sub">All completed batches for this product.</p>
        </div>
        <div class="d-flex">
            <a href="admin.php?id=mix_log" class="btn bh-btn bh-btn-back mr-2"><i class="fa fa-arrow-left mr-1"></i> Go Back</a>
            <a href="admin.php?id=mix_logview1&mid=<?= $mid ?>" class="btn bh-btn bh-btn-add"><i class="fa fa-file mr-1"></i> View Report</a>
        </div>
    </div>
</div>

<!-- ===== PRODUCT DETAIL ===== -->
<div class="card bh-card mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center mb-3 mb-md-0">
            <div class="bh-icon mr-3"><i class="fa fa-cube"></i></div>
            <div>
                <div class="bh-value" style="font-size:20px;"><?= $batchq['pname'] ?></div>
                <div class="bh-label mb-0">Product Code: <b class="text-dark"><?= $batchq['pcode'] ?></b></div>
            </div>
        </div>
        <div class="d-flex">
            <div class="bh-stat mr-2">
                <div class="bh-value"><?= $subq1 ?></div>
                <div class="bh-label mb-0">Batches</div>
            </div>
            <div class="bh-stat mr-2">
                <div class="bh-value text-primary">160.50</div>
                <div class="bh-label mb-0">Total Qty</div>
            </div>
            <div class="bh-stat mr-2">
                <div class="bh-value text-primary">
                    <?php

                    if ($batchq['status'] == 'Pending') {
                        echo " In Progress";
                    } else {
                        ?>

                        <span class="text-success"> <i class="fa fa-check"></i></span>
                        echo $batchq['status'];

                        <?php
                    }


                    ?>
                   </div>
                <div class="bh-label mb-0">Status</div>
            </div>
        </div>
    </div>
</div>


<?php
foreach ($subq as $subdata) {

    $subid = $subdata['id'];
?>


    <!-- ===== BATCH 12301 ===== -->
    <div class="card bh-card mb-3">
        <div class="card-header bg-light d-flex flex-wrap justify-content-between">
            <b>#<?= $subdata['batch'] ?></b>
            <span class="text-muted" style="font-size:14px;">
                Time: <b class="text-dark"><?= date('h:i a', strtotime($subdata['btime'])) ?></b>

            </span>
        </div>
        <div class="table-responsive">
            <table class="table bh-table mb-0">
                <thead>
                    <tr>
                        <th style="width:50px;">#</th>
                        <th>Ingredient</th>
                        <th>Batch Code</th>
                        <th class="qty">Quantity</th>
                        <th>Type</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    $snx = 0;
                    $totalqty = 0;
                    if ($subdata['additonal'] == 'yes') {
                        $subatch = mysqli_query($con, "SELECT ingid,ingname,batch,qty,type FROM `mixlogsub1` WHERE main='$subid'");
                        foreach ($subatch as $subbdata) {
                            $snx++;
                            $ingid = $subbdata['ingid'];

                            if ($subbdata['type'] == 'Main') {
                                $rt = mysqli_query($con, "SELECT qty FROM `mixlogsub1` WHERE ingid ='$ingid' and main ='$subid' and type='Addition'");
                                $rtqty = 0;

                                if ($rt && mysqli_num_rows($rt) > 0) {
                                    $rt1 = mysqli_fetch_assoc($rt);
                                    $rtqty = (float)$rt1['qty'];
                                }

                                $mqty = (float)$subbdata['qty'] - $rtqty;
                            } else {

                                $mqty = $subbdata['qty'];
                            }
                            $totalqty  += $mqty;
                    ?>


                            <tr>
                                <td><?= $snx ?></td>
                                <td><?= $subbdata['ingname'] ?></td>
                                <td><?= $subbdata['batch'] ?></td>
                                <td class="qty"><?= $mqty ?>g</td>
                                <td><?= $subbdata['type'] ?></td>

                            </tr>
                        <?php
                        }
                    } else {


                        $subatch = mysqli_query($con, "SELECT ingname,batch,qty,type FROM `mixlogsub1` WHERE main='$subid'");
                        foreach ($subatch as $subbdata) {
                            $snx++;
                        ?>


                            <tr>
                                <td><?= $snx ?></td>
                                <td><?= $subbdata['ingname'] ?></td>
                                <td><?= $subbdata['batch'] ?></td>
                                <td class="qty"><?= $subbdata['qty'] ?>g</td>
                                <td><?= $subbdata['type'] ?></td>

                            </tr>
                    <?php
                            $totalqty  += $subbdata['qty'];
                        }
                    }
                    ?>

                </tbody>
                <tfoot>
                    <tr class="bg-light font-weight-bold">
                        <td></td>
                        <td colspan="2">Batch Total</td>
                        <td class="qty"><?= $totalqty / 1000 ?> kg</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
<?php
}


?>