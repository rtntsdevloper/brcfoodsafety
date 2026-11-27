<?php

if (isset($_GET['sid'])) {
    $sid = $_GET['sid'];
} else {
    $sid = 0;
}
if ($sid == 1) {
    $suptname = "Raw Material Supplier";
} else if ($sid == 2) {
    $suptname = "Service Supplier";
} else if ($sid == 3) {
    $suptname = "Primary Packaging Supplier";
} else if ($sid == 4) {
    $suptname = "Secondary Packaging Supplier";
}
?>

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
            <li>Raw supplier Management</li>
        </ul>
    </div>
   <div class="container-fluid filter-container">
        <!-- Main Component -->


        <!-- Text Header -->
        <div class="mb-3">
            <div class="filter-title">Supplier Management</div>

        </div>

        <!-- Button Group -->
        <div class="d-flex flex-wrap align-items-center">

            <a href="admin.php?id=sup-mgmt" class="btn filter-btn btn-inactive">
                All suppliers
            </a>
            <a href="admin.php?id=sup-mgmt1&sid=1" class="btn filter-btn <?= $sid == 1 ? "btn-active" : 'btn-inactive' ?>">
                Raw Material suppliers
            </a>
            <a href="admin.php?id=sup-mgmt1&sid=2" class="btn filter-btn <?= $sid == 2 ? "btn-active" : 'btn-inactive' ?>">
                Service suppliers
            </a>
            <a href="admin.php?id=sup-mgmt1&sid=3" class="btn filter-btn <?= $sid == 3 ? "btn-active" : 'btn-inactive' ?>">
                Primary packaging suppliers
            </a>
            <a href="admin.php?id=sup-mgmt1&sid=4" class="btn filter-btn <?= $sid == 4 ? "btn-active" : 'btn-inactive' ?>">
                Secondary packaging suppliers
            </a>

            <!-- Inactive Button: Secondary Packaging -->



        </div>
    </div>

    <div class="row mb-12 ">
        <div class="col-md-12 mb-12">
            <div class="card text-left" style="margin-top:4%;">
                <div class="card-body">
                    <h3><?= $suptname ?>s</h3>
                    <div class="row pr-4 mb-1">
                        <div class="col-md-12" style="display: flex; justify-content: right;">

                            <a href="admin.php?id=sup-risk"><button class="btn btn-warning ml-3">Supplier Risk</button></a>

                            <a href="admin.php?id=1"><button class="btn btn-success" style=" margin-left:15px">Go
                                    Back</button></a>
                        </div>
                    </div>

                    <h4 class="card-title mb-3"></h4>
                    <div class="table-responsive" id="basket">
                        <table class="table table-striped table-bordered" id="zero_configuration_table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Supplier Name</th>
                                    <th>Category</th>
                                    <th>Address</th>
                                    <th>Basis of Approval </th>
                                    <th>Type of Supplier </th>
                                    <th>Risk Assesment </th>
                                    <th>View</th>


                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include 'supcon.php';
                                $sql = mysqli_query($scon, "SELECT s1.*
                                    FROM assign_supplier AS s
                                    JOIN suppliers AS s1 ON s1.id = s.supid
                                    WHERE s.client = '$supcust' and suptype='$suptname'and s.status ='Active' group by s.supid");
                                $i = 0;
                                while ($row = mysqli_fetch_array($sql)) {
                                    $i++;
                                    $id = $row['id'];

                                    $sqla = mysqli_query($scon, "SELECT * FROM `suppliers1` where supid='$id' ");
                                    $sqldata = mysqli_fetch_array($sqla);
                                ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $row['name'] ?></td>
                                        <td><?php
                                            if ($row['category'] == 'Manufacturar') {
                                                echo "Manufacturer";
                                            } else {
                                                echo $row['category'];
                                            }

                                            ?></td>
                                        <td><?php echo $row['address'] ?> </td>

                                        <td><?php

                                            if ($sqldata['approval'] == 'BRCGS Certification') {
                                                echo "BRCGS Certification or any GFSI Benchmark Certificationi";
                                                if (isset($sqldata['expdate']) && $sqldata['expdate'] != '0000-00-00') {
                                                    if ($sqldata['expdate'] > date('Y-m-d')) {
                                                        $ccl = 'text-success';
                                                        $at = "Expiring on";
                                                    } else {
                                                        $ccl = 'text-danger';
                                                        $at = "Expired On";
                                                    }
                                            ?>
                                                    <br>
                                                    <span class="<?php echo $ccl ?>"><?php echo $at ?> : <?php echo $sqldata['expdate'] ?></span>
                                            <?php
                                                }
                                            } else {
                                                echo $sqldata['approval'];
                                            }

                                            ?>
                                        </td>
                                        <td><?php echo $row['suptype'] ?></td>


                                        <td>
                                            <?php


                                            if ($row['risk'] == 'Low') {
                                                echo "<span class='text-success fs-2'>Low Risk</span>";
                                            } elseif ($row['risk'] == 'Medium') {
                                                echo "<span class='text-warning fs-2'>Medium Risk</span>";
                                            } elseif ($row['risk'] == 'High') {
                                                echo "<span class='text-danger fs-2'>High Risk</span>";
                                            } else {
                                                echo "<span class='text-dark fs-2'>-</span>";
                                            }


                                            ?>


                                        </td>

                                        <td> <a href="admin?id=sup-mgmtview&view=<?php echo $row['id'] ?>&sid=<?php echo $sid ?>"><button
                                                    class="btn btn-success">view</button></a></td>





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