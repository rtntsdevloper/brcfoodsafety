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


<div class="container-fluid">
    <!-- Main Component -->
    <div class="filter-container">

        <!-- Text Header -->
        <div class="mb-3">
            <div class="filter-title">Supplier Risk Assessment</div>

        </div>

        <!-- Button Group -->
        <div class="d-flex flex-wrap align-items-center">


            <a href="admin.php?id=sup-risk" class="btn filter-btn btn-inactive">
                Raw Material / Primary packaging suppliers
            </a>

            <!-- Inactive Button: Secondary Packaging -->
            <a href="#" class="btn filter-btn btn-active">
                Service / Secondary packaging suppliers
            </a>

        </div>
    </div>
</div>




<div class="row mb-12 ">
    <div class="col-md-12 mb-12">
        <div class="card text-left" style="margin-top:4%;">
            <div class="card-body">
                <div class="row">

                    <div class="col-md-8">
                        <h3> Service / Secondary packaging suppliers</h3>
                    </div>
                    <div class="col-md-4">
                        <a href="admin.php?id=sup-mgmt"><button class="btn btn-success" style=" margin-left:15px;float:right;">Go
                                Back</button></a>

                    </div>
                    <div class="col-md-12">

                        <p>
                            <strong>Rules: 7-11 = Low | 12-16 = Medium | 17-21 = High .</strong>

                        </p>
                    </div>

                </div>


                <div class="row mb-12 my-5">

                    <div class="table-responsive">
                        <table class="display table table-striped table-bordered" id="zero_configuration_table"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Supplier</th>
                                    <th scope="col">Type</th>
                                    <?php
                                    $ques = mysqli_query($scon, "SELECT * FROM `supplier_risk` WHERE type='Pack' order by id asc ");
                                    $qux = 0;
                                    foreach ($ques as $qdata) {
                                        $qux++;
                                    ?>
                                        <th scope="col" title="<?= $qdata['question'] ?>">S<?= $qux ?></th>
                                    <?php
                                    }

                                    ?>


                                    <th scope="col">Total</th>
                                    <th scope="col">Risk level</th>
                                    <th scope="col">View</th>


                                </tr>
                            </thead>
                            <tbody>


                                <?php


                                $qux = mysqli_query($scon, "SELECT s1.* FROM assign_supplier AS s JOIN suppliers AS s1 ON s1.id = s.supid WHERE s.client = '$supcust' and s1.riskstatus ='Done' and s.status ='Active' and s1.suptype in ('Service supplier','Secondary packaging supplier') group by s.supid");
                                $ix = 0;
                                foreach ($qux as $riskd) {
                                    $ix++;

                                ?>
                                    <tr data-level="pending">
                                        <td><?= $ix ?></td>
                                        <td>

                                            <strong><?= $riskd['name'] ?></strong>

                                        </td>
                                        <td><?= $riskd['suptype'] ?></td>

                                        <?php
                                        $riskans = explode(';', $riskd['riskans']);
                                        foreach ($riskans as $riska) {
                                            if ($riska == '1') {
                                                $pills = '#D1FAE5';
                                                $pilld = 'Low';
                                            } elseif ($riska == '2') {
                                                $pills = '#FEF3C7';
                                                $pilld = 'Medium';
                                            } elseif ($riska == '3') {
                                                $pills = '#FEE2E2';
                                                $pilld = 'High';
                                            }


                                        ?>
                                            <td style="background-color: <?= $pills ?>;color:black;"><?= $pilld ?></td>
                                        <?php
                                        }




                                        if ($riskd['riskscore'] >= '4' && $riskd['riskscore'] <= '6') {
                                            $pilx = '#22C55E';
                                        } elseif ($riskd['riskscore'] >= '7' && $riskd['riskscore'] <= '9') {
                                            $pilx = '#F59E0B';
                                        } elseif ($riskd['riskscore'] >= '10') {
                                            $pilx = '#EF4444';
                                        }


                                        ?>


                                        <td style="background-color: <?= $pilx ?>;color:#e9ecef;"><?= $riskd['riskscore'] ?></td>

                                        <?php

                                        if ($riskd['risk'] == 'Low') {
                                            $pillc = '#22C55E';
                                        } elseif ($riskd['risk'] == 'Medium') {
                                            $pillc = '#F59E0B';
                                        } elseif ($riskd['risk'] == 'High') {
                                            $pillc = '#EF4444';
                                        }


                                        ?>
                                        <td style="background-color: <?= $pillc ?>;color:#e9ecef;"><?= $riskd['risk'] ?></td>

                                        <td ><a href="admin.php?id=sup-riskview&sid=<?= $riskd['id'] ?>&sp=sm" class="btn btn-outline-primary">View</a></td>
                                      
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
</div>