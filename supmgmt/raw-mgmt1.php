<?php
$sid = $_GET['sid'];

if ($sid == '1') {
    $sname = 'Raw Material';
} elseif ($sid == '2') {
    $sname = 'Primary Packaging';
} elseif ($sid == '3') {
    $sname = 'Secondary Packaging';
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
            <li>Material Management</li>
        </ul>
    </div>
    <div class="container-fluid filter-container">
        <!-- Main Component -->


        <!-- Text Header -->
        <div class="mb-3">
            <div class="filter-title">Supplier Management</div>

        </div>
        <div class="d-flex flex-wrap align-items-center">

            <a href="admin.php?id=raw-mgmt" class="btn filter-btn btn-inactive">
                All Materials
            </a>
            <a href="admin.php?id=raw-mgmt1&sid=1" class="btn filter-btn <?php if ($sid == '1') {
                                                                                echo 'btn-active';
                                                                            } else {
                                                                                echo ' btn-inactive';
                                                                            } ?>">
                Raw Materials
            </a>

            <a href="admin.php?id=raw-mgmt1&sid=2" class="btn filter-btn <?php if ($sid == '2') {
                                                                                echo 'btn-active';
                                                                            } else {
                                                                                echo 'btn-inactive';
                                                                            } ?>">
                Primary packaging materials
            </a>
            <a href="admin.php?id=raw-mgmt1&sid=3" class="btn filter-btn <?php if ($sid == '3') {
                                                                                echo 'btn-active';
                                                                            } else {
                                                                                echo 'btn-inactive';
                                                                            } ?>">
                Secondary packaging materials
            </a>

            <!-- Inactive Button: Secondary Packaging -->


        </div>

    </div>
    <div class="row mb-12 my-5">
        <div class="col-md-12 mb-12">
            <div class="card text-left">
                <div class="card-body">

                    <a href="admin.php?id=1"><button class="btn btn-success"
                            style="float:right; margin-left:15px">Go Back</button></a>



                    <a href="admin.php?id=raw-risk"><button class="btn btn-danger mb-3 "
                            style="float:right">Material Risk Assesment</button></a>
                    <h4 class="card-title mb-3">All Materials</h4>
                    <!-- <p>List of staff</p> -->

                    <div class="table-responsive">
                        <table class="display table table-striped table-bordered" id="zero_configuration_table"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th>Sr. no</th>
                                    <th>Product code</th>
                                    <th>Product name</th>
                                    <th>Supplier Name</th>
                                    <th>Category</th>
                                    <th>Storage Condition</th>
                                    <th>Vulnerability Assessment</th>
                                    <th>Risk Assessment</th>
                                    <th>View specs</th>
                                    <th>View Detail</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = mysqli_query($scon, "SELECT r.* FROM assign_supplier AS s JOIN rawmaterial AS r ON r.id = s.rawmaterial WHERE s.client = '$supcust' and s.status ='Active' ");



                                $i = 0;
                                // while (($y = mysqli_fetch_array($sql))&&(($z = mysqli_fetch_array($sql2))))  {
                                while ($y = mysqli_fetch_array($sql)) {
                                    $i++;
                                    $rawid = $y['id'];

                                ?>
                                    <tr>
                                        <th scope="row"><?php echo $i; ?></th>
                                        <!-- <td ></td> -->
                                        <td><?php

                                            echo $y['pcode']; ?></td>
                                        <td><?php

                                            echo $y['pname']; ?></td>

                                        <td>
                                            <?php
                                            $supid = $y['supid'];
                                            $supl = mysqli_query($con, "SELECT * FROM tblrawsupplier WHERE supid=$supid");
                                            $row1 = mysqli_fetch_array($supl);
                                            echo $row1['supname'];
                                            ?>
                                        </td>
                                        <td><?php echo $y['chiller']; ?></td>
                                        <td><?php echo $y['chiller']; ?></td>
                                        <td><?php





                                            if ($y['vulner'] == 'Pending') {
                                                echo "<h4><span class='badge badge-secondary'>Pending </span></h4>";
                                            } else {

                                                if ($y['vulner'] == 'Low') {
                                                    echo "<h4><span class='badge badge-success'>Low</button></h4>";
                                                } elseif ($y['vulner'] == 'Medium') {
                                                    echo "<h4><button class='btn btn-warning'>Medium</button></h4>";
                                                } elseif ($y['vulner'] == 'High') {
                                                    echo "<h4><button class='btn btn-danger'>High</button></h4>";
                                                }
                                            }

                                            ?></td>
                                        <td><?php
                                            if ($y['risk'] == 'Pending') {
                                                echo "<h4><span class='badge badge-secondary'>Pending </span></h4>";
                                            } else {
                                                if ($y['risk'] == 'Low') {
                                                    echo "<h4><span class='badge badge-success'>Low</button></h4>";
                                                } elseif ($y['risk'] == 'Medium') {
                                                    echo "<h4><button class='btn btn-warning'>Medium</button></h4>";
                                                } elseif ($y['risk'] == 'High') {
                                                    echo "<h4><button class='btn btn-danger'>High</button></h4>";
                                                }
                                            }
                                            ?></td>



                                        <td>



                                            <?php
                                            // $sno = $_GET['id'];
                                            $sq1 = mysqli_query($scon, "select * from tblrawspecdetail where product='$y[id]' and status='Active'");
                                            $row1 = mysqli_fetch_array($sq1);
                                            //   echo   $row1['spec'];die;
                                            if (isset($row1['spec'])) { ?>
                                                <a href="admin.php?id=raw-specdetail&sno=<?php echo $y['id']; ?>">
                                                    <button class="btn btn-warning" type="button"><i
                                                            class="fa fa-eye"></i></button>
                                                </a>
                                            <?php   } else {
                                                echo "<h4><span class='badge badge-warning'>Upload Pending </span></h4>";
                                            } ?>
                                        </td>

                                        <td>
                                            <a href="admin.php?id=raw-mgmtview&view=<?php echo $y['id']; ?>" class="btn btn-info">Raw Material Detail</a>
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