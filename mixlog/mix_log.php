<?php
if (isset($_POST['btn'])) {
    $vdate = $_POST['d1'];
} else {
    $vdate = date('Y-m-d');
}

?>
<style>
    /* ---------- Page background ---------- */
    body {
        background: #f4f6fb;
    }

    /* ---------- Gradient page header ---------- */
    .pl-hero {
        background: linear-gradient(135deg, #3e5fc2ff 0%, #224abe 100%);
        color: #fff;
        border-radius: 12px;
        padding: 28px 30px;
        box-shadow: 0 8px 20px rgba(34, 74, 190, .25);
        position: relative;
        overflow: hidden;
    }

    .pl-hero::after {
        content: "";
        position: absolute;
        right: -40px;
        top: -40px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, .08);
        border-radius: 50%;
    }

    .pl-hero::before {
        content: "";
        position: absolute;
        right: 60px;
        bottom: -60px;
        width: 140px;
        height: 140px;
        background: rgba(255, 255, 255, .06);
        border-radius: 50%;
    }

    .pl-hero h4 {
        font-weight: 700;
        margin: 0;
        letter-spacing: .3px;
    }

    .pl-hero p {
        margin: 4px 0 0;
        opacity: .85;
        font-size: 14px;
    }

    /* ---------- Cards ---------- */
    .pl-card {
        background: #fff;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, .06);
        transition: box-shadow .25s ease;
    }

    .pl-card:hover {
        box-shadow: 0 8px 26px rgba(0, 0, 0, .10);
    }

    /* ---------- Filter card ---------- */
    .pl-filter label {
        font-size: 13px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 6px;
    }

    .pl-filter .form-control {
        height: 42px;
        border-radius: 8px;
        border: 1px solid #dfe3ea;
        font-size: 14px;
    }

    .pl-filter .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 .15rem rgba(78, 115, 223, .15);
    }

    .pl-filter .btn-go {
        height: 42px;
        border-radius: 8px;
        background: linear-gradient(135deg, #4e73df, #224abe);
        border: 0;
        color: #fff;
        font-weight: 600;
        font-size: 14px;
        padding: 0 22px;
        transition: transform .15s ease, box-shadow .2s ease;
    }

    .pl-filter .btn-go:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(34, 74, 190, .35);
        color: #fff;
    }

    /* ---------- Section header ---------- */
    .pl-title {
        font-size: 19px;
        font-weight: 700;
        margin: 0;
        color: #2c3e50;
    }

    .pl-sub {
        font-size: 13px;
        color: #8592a6;
        margin-top: 2px;
    }

    /* ---------- Top action buttons ---------- */
    .btn-add {
        background: linear-gradient(135deg, #f03e3e, #c92a2a);
        border: 0;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        border-radius: 8px;
        padding: 8px 16px;
        transition: transform .15s ease, box-shadow .2s ease;
    }

    .btn-add:hover {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(240, 62, 62, .35);
    }

    .btn-back {
        background: #fff;
        color: #28a745;
        border: 1px solid #28a745;
        font-size: 13px;
        font-weight: 600;
        border-radius: 8px;
        padding: 8px 16px;
        transition: all .2s ease;
    }

    .btn-back:hover {
        background: #28a745;
        color: #fff;
    }

    /* ---------- Table ---------- */
    #zero_configuration_table {
        border-collapse: separate;
        border-spacing: 0;
    }

    #zero_configuration_table thead th {
        background: #f8f9fc;
        color: #4e5c70;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        vertical-align: middle;
        border-bottom: 2px solid #e9ecf3 !important;
        padding: 14px 12px;
    }

    #zero_configuration_table tbody td {
        font-size: 13.5px;
        vertical-align: middle;
        padding: 14px 12px;
        color: #34495e;
        border-color: #eef1f6;
    }

    #zero_configuration_table tbody tr {
        transition: background .15s ease;
    }

    #zero_configuration_table tbody tr:hover {
        background: #f5f8ff;
    }

    /* ---------- Batch badge ---------- */
    .batch-badge {
        background: #e7f1ff;
        color: #0056b3;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        display: inline-block;
    }

    /* ---------- Action pills ---------- */
    .tag-view {
        display: inline-block;
        background: #eef2ff;
        color: #3b5bdb !important;
        font-size: 11.5px;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 20px;
        text-decoration: none;
        white-space: nowrap;
        transition: all .18s ease;
        border: 1px solid transparent;
    }

    .tag-view:hover {
        background: #3b5bdb;
        color: #fff !important;
        border-color: #3b5bdb;
        text-decoration: none;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(59, 91, 219, .3);
    }

    .tag-view.tag-green {
        background: #e6f7ee;
        color: #1e7e34 !important;
    }

    .tag-view.tag-green:hover {
        background: #1e7e34;
        color: #fff !important;
        box-shadow: 0 4px 10px rgba(30, 126, 52, .3);
    }

    .tag-view.tag-blue {
        background: #e7f1ff;
        color: #0056b3 !important;
    }

    .tag-view.tag-blue:hover {
        background: #0056b3;
        color: #fff !important;
        box-shadow: 0 4px 10px rgba(0, 86, 179, .3);
    }

    /* ---------- Empty state ---------- */
    .pl-empty {
        text-align: center;
        padding: 40px 20px;
        color: #9aa6b8;
    }

    .pl-empty i {
        font-size: 40px;
        color: #cbd5e1;
        margin-bottom: 12px;
    }
</style>

<div class="container-fluid py-4">

    <!-- ============ HERO HEADER ============ -->
    <div class="pl-hero mb-4 d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h4 class="text-white"><i class="fa fa-flask mr-2"></i> Mixing Log</h4>
            <p>Track and manage daily mixing batches in one place.</p>
        </div>
        <div class="d-flex mt-3 mt-sm-0">
            <a href="admin.php?id=mix_logadd" class="btn btn-sm btn-add mr-2">
                <i class="fa fa-plus mr-1"></i> Add New
            </a>
            <a href="javascript:history.back()" class="btn btn-sm btn-back">
                <i class="fa fa-arrow-left mr-1"></i> Go Back
            </a>
        </div>
    </div>

    <!-- ============ FILTER CARD ============ -->
    <div class="card pl-card mb-4">
        <div class="card-body pl-filter">
            <form name="form1" method="post">
                <div class="form-row align-items-end">
                    <div class="col-md-4 col-lg-3 mb-2 mb-md-0">
                        <label for="d1"><i class="fa fa-calendar mr-1 text-primary"></i> Select Date</label>
                        <input type="date" name="d1" id="d1"
                            value="<?= date('Y-m-d') ?>"
                            class="form-control" required>
                    </div>
                    <div class="col-md-3 col-lg-2 mb-2 mb-md-0">
                        <button type="submit" name="btn" class="btn btn-go btn-block">
                            <i class="fa fa-search mr-1"></i> Select &amp; Go
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ============ LOG TABLE CARD ============ -->
    <div class="card pl-card">
        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="pl-title">Batch List</h5>
                    <div class="pl-sub"><?= date('d F Y', strtotime($vdate)) ?> • All mixing log batches</div>
                </div>
                <span class="batch-badge mt-2 mt-sm-0">
                    <i class="fa fa-database mr-1"></i>
                    <?= mysqli_num_rows($mixq = mysqli_query($con, "SELECT id FROM `mixlog` WHERE date='$vdate'")) ?> Records
                </span>
            </div>

            <div class="table-responsive">
                <table id="zero_configuration_table"
                    class="table table-bordered table-hover align-middle mb-0"
                    style="width:100%;">
                    <thead>
                        <tr>
                            <th style="width:60px;">S No</th>
                            <th>Date</th>
                            <th>Mixing Batch</th>
                            <th>Product Name (Code)</th>
                            <th>Start Time</th>
                            <th style="width:80px;">Mixer No.</th>
                            <th style="width:130px;">End Time</th>
                            <th style="width:140px;">Action</th>
                            <th style="width:80px;">View</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $mixq = mysqli_query($con, "SELECT mx.pname, mx.pcode, m.*
                                                    FROM `mixlog` AS m
                                                    JOIN mixlg_product AS mx ON mx.id = m.prodid
                                                    WHERE date = '$vdate'");
                        $mn = 0;
                        foreach ($mixq as $mixdata) {
                            $mn++;
                        ?>
                            <tr>
                                <td class="font-weight-bold text-muted"><?= $mn ?></td>
                                <td><?= date('d F Y', strtotime($mixdata['date'])) ?></td>
                                <td><span class="batch-badge"><?= $mixdata['batch'] ?></span></td>
                                <td><?= $mixdata['pname'] ?> <span class="text-muted">(<?= $mixdata['pcode'] ?>)</span></td>
                                <td><?= date('h:i a', strtotime($mixdata['stime'])) ?></td>
                                <td><?= $mixdata['mixerno'] ?></td>
                                <td>
                                    <?php
                                    if (!empty($mixdata['etime'])) {
                                        echo  date('h:i a', strtotime($mixdata['etime']));
                                    } else {
                                    ?>
                                        <a href="admin.php?id=mix_logend&uid=<?= $mixdata['id'] ?>" class="tag-view tag-green"><i class="fa fa-clock-o mr-1"></i>Mark End</a>
                                    <?php
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    if ($mixdata['status'] =='Pending') {
                                        ?>
                                         <a href="admin.php?id=mix_logsub&uid=<?= $mixdata['id'] ?>" class="tag-view tag-blue"><i class="fa fa-plus mr-1"></i>Add Batch</a>
                                        <?php
                                    } else {
                                    ?>
                                     <a href="#" class="tag-view tag-green"><i class="fa fa-check-circle text-success"></i> Completed</a>
                                  <?php
                                    }

                                    ?>
                                
                                </td>
                                <td><a href="admin.php?id=mix_logview&mid=<?= $mixdata['id'] ?>" class="tag-view"><i class="fa fa-eye mr-1"></i>View</a></td>
                            </tr>
                        <?php } ?>

                        <?php if ($mn === 0): ?>
                            <tr>
                                <td colspan="9">
                                    <div class="pl-empty">
                                        <i class="fa fa-inbox d-block"></i>
                                        <strong>No records found</strong>
                                        <div class="small mt-1">Try selecting a different date.</div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>