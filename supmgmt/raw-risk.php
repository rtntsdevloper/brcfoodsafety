<style>
    /* Custom Styles to match the image exactly */
    .filter-container {
        /* The specific gradient background */
        background: linear-gradient(90deg, #f8f9fa 0%, #eef4f9 100%);
        border: 1px solid #e9ecef;
        border-radius: 15px;
        /* Rounded corners for the whole box */
        padding: 1.5rem;
    }

    .filter-title {
        font-weight: 700;
        color: #212529;
        margin-bottom: 0.2rem;
        font-size: 1.1rem;
    }

    .filter-subtitle {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 1.2rem;
    }

    /* Button Styling */
    .filter-btn {
        border-radius: 50rem;
        /* Pill shape */
        font-size: 0.9rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        display: inline-flex;
        align-items: center;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
        /* For mobile wrapping */
        transition: all 0.2s;
    }

    .filter-btn i {
        margin-right: 8px;
        font-size: 0.9em;
    }

    /* Active State (Blue Button) */
    .btn-active {
        background-color: #3b6dbf;
        border-color: #3b6dbf;
        color: #fff;
    }

    /* Inactive State (White Buttons) */
    .btn-inactive {
        background-color: #fff;
        border: 1px solid #ced4da;
        color: #212529;
    }

    .btn-inactive:hover {
        background-color: #f8f9fa;
        border-color: #b1b7bd;
        text-decoration: none;
    }
</style>
<div class="main-content">
    <div class="breadcrumb ">
        <!-- <h1 class="mr-2"><?php echo $headingname; ?></h1> -->
        <ul>
            <li><a href="">Home</a></li>
            <li>Material Management</li>
        </ul>
    </div>
    <div class="container-fluid filter-container">
        <!-- Main Component -->


        <!-- Text Header -->
        <div class="mb-3">
            <div class="filter-title">Material Assessment</div>

        </div>

        <!-- Button Group -->
        <div class="d-flex flex-wrap align-items-center">


            <a href="admin.php?id=raw-risk" class="btn filter-btn btn-active">
                Risk Assessment
            </a>
            <a href="admin.php?id=raw-vulner" class="btn filter-btn btn-inactive">
                Vulnerbility Assessment
            </a>

            <!-- Inactive Button: Secondary Packaging -->


        </div>

    </div>

    <div class="row mb-12 my-3">
        <div class="col-md-12 mb-12">
            <div class="card text-left">
                <div class="card-body">

                    <a href="admin.php?id=raw-mgmt"><button class="btn btn-success"
                            style="float:right; margin-left:15px">Go Back</button></a>




                    <h4 class="card-title mb-3">Risk Assessment</h4>
                    <h5><strong>Risk Level:</strong> Low = 9-15, Medium = 16-21, High = 22-27 (based on 9 questions scored as Low=1, Medium=2, High=3).</h5>
                    <!-- <p>List of staff</p> -->

                    <div class="table-responsive mt-3">

                        <table class="display table table-striped table-bordered" id="zero_configuration_table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Material</th>
                                    <th>Supplier</th>
                                    <th>Category</th>
                                    <?php
                                    $riskpart = mysqli_query($scon, "SELECT * FROM `rawrisk` WHERE flow !='Yes' and type ='Risk'");
                                    $rs = 0;
                                    foreach ($riskpart as $riskdata) {
                                        $rs++;
                                    ?>

                                        <th title="<?= $riskdata['name'] ?>">R<?= $rs ?></th>


                                    <?php
                                    }

                                    ?>
                                    <th title="Vulnerbility">R<?= $rs + 1 ?></th>
                                    <th>Overall Score</th>
                                    <th>Overall Risk</th>

                                    <th>Date Assesed </th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                $riskdet = mysqli_query($scon, "SELECT DISTINCT r.id,r.supid, r.pname, r.category ,a.id as riskid ,a.completedon,a.score as ovscore
                        FROM rawmaterial AS r
                        JOIN assign_rawm AS s ON s.rawmaterial = r.id
                        JOIN `raw-assesment` AS a
                            ON a.pid = r.id
                            AND a.cstatus = 'done'
                            AND a.type = 'Risk' and s.client ='$supcust'
                        ORDER BY r.pname ASC;");
                                $rt = 0;


                                foreach ($riskdet as $riskview) {
                                    $rt++;
                                    $aid = $riskview['riskid'];
                                    $pid = $riskview['id'];
                                    $supnid = $riskview['supid'];

                                    $supm = mysqli_query($scon, "SELECT name FROM `suppliers` WHERE id = '$supnid'");
                                    $supm1 = mysqli_fetch_array($supm);
                                    $supname = $supm1['name'];

                                    $mnv = mysqli_query($scon, "SELECT r.score,r1.id FROM `raw-assesment` as r join `raw-assesment1` as r1 on r.id = r1.main WHERE r.pid = '$pid'AND r.status = 'Active'AND r.type = 'Vulner'
                                    ORDER BY id DESC;");
                                    $mnv1 = mysqli_fetch_array($mnv);

                                    $mnvid = $mnv1['id'];
                                    $mnvscore = $mnv1['score'];

                                ?>

                                    <tr data-level="high">
                                        <td><?= $rt ?></td>
                                        <td><?= $riskview['pname'] ?>powder</strong></td>
                                        <td> <?= $supname ?></td>
                                        <td><?= $riskview['category'] ?></td>
                                        <?php
                                        $totalscore = 0;
                                        $subrisk  = mysqli_query($scon, "SELECT riskscore,id FROM `raw-assesment1` WHERE main ='$aid'");
                                        foreach ($subrisk as $subdata) {

                                            $riskcore = $subdata['riskscore'];
                                            $rkid = $subdata['id'];

                                            if ($subdata['riskscore'] == 'High') {
                                                $pills = '#FEE2E2';
                                                $totalscore += 3;
                                            } else if ($subdata['riskscore'] == 'Medium') {
                                                $pills = '#FEF3C7';
                                                $totalscore += 2;
                                            } else if ($subdata['riskscore'] == 'Low') {
                                                $pills = '#D1FAE5';
                                                $totalscore += 1;
                                            }
                                        ?>


                                            <td style="background-color:<?= $pills ?>;">
                                                <a href="admin.php?id=risk-detail-view&rkid=<?= $rkid ?>"> <?= $subdata['riskscore'] ?></a>

                                            </td>
                                        <?php
                                        }

                                        ?>



                                        <?php

                                        if ($mnvscore == 'High') {
                                            $pills = '#FEE2E2';
                                            $totalscore += 3;
                                        } else if ($mnvscore == 'Medium') {
                                            $pills = '#FEF3C7';
                                            $totalscore += 2;
                                        } else if ($mnvscore == 'Low') {
                                            $pills = '#D1FAE5';
                                            $totalscore += 1;
                                        } ?>
                                        <td style="background-color:<?= $pills ?>;">
                                            <a href="admin.php?id=risk-detail-view&rkid=<?= $mnvid ?>"> <?= $mnvscore ?></a>
                                        </td>
                                        <?php


                                        if ($totalscore >= 22) {
                                            $piclass = '#EF4444';
                                            $ovs = 'High';
                                        } elseif ($totalscore >= 16  && $totalscore <= 21) {
                                            $piclass = '#F59E0B';
                                            $ovs = 'Medium';
                                        } elseif ($totalscore <= 15) {
                                            $piclass = '#22C55E';
                                            $ovs = 'Low';
                                        }

                                        ?>
                                        <td class="text-center" style="background-color:<?= $piclass ?>;color:#fff;"> <strong><?= $totalscore ?></strong></td>

                                        <td style="background-color:<?= $piclass ?>;color:#fff;"> <?= $ovs ?> </td>

                                        <td><?= date('d, F Y', strtotime($riskview['completedon'])) ?></td>

                                        <td>
                                            <a href="admin.php?id=raw-risk1&pid=<?= $riskview['id'] ?>" class="btn btn-outline-success">View</a>
                                        </td>

                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    </section>


                </div>
            </div>
        </div>
    </div>
</div>