<style>
    /* ===== Theme variables (skip if already defined in your shared CSS) ===== */
    .main-content {
        --ink: #0f2237;
        --muted: #6b7c93;
        --line: rgba(15, 34, 55, .10);
        --blue: #2b6cb8;
        --blue-d: #1f5fa6;
        --ok: #1c9c93;
        --danger: #d64545;

        background: linear-gradient(160deg, #eaf2fb 0%, #f6f8fc 55%, #eef3fa 100%);
        padding: 24px;
        min-height: 100vh;
        font-family: "Segoe UI", system-ui, sans-serif;
        color: var(--ink);
    }

    /* ===== Glass card (overrides the inline margin-top:8%) ===== */
    .main-content .card {
        margin-top: 0 !important;
        border-radius: 20px;
        background: rgba(255, 255, 255, .72);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, .9);
        box-shadow: 0 10px 30px rgba(15, 34, 55, .08);
    }

    .main-content .card-body {
        padding: 26px 28px;
    }

    .main-content .card-body::after {
        content: "";
        display: block;
        clear: both;
    }

    /* ===== Title ===== */
    .main-content .card-body>span {
        font-size: 1.5rem !important;
        font-weight: 800;
        color: var(--ink);
        line-height: 42px;
        padding-left: 14px;
        border-left: 5px solid var(--blue-d);
    }

    /* ===== Go Back button ===== */
    .main-content .btn-success {
        background: #fff;
        color: var(--blue-d);
        border: 2px solid var(--blue-d);
        border-radius: 50px;
        padding: 8px 24px;
        font-weight: 600;
        transition: all .25s ease;
    }

    .main-content .btn-success:hover,
    .main-content .btn-success:focus {
        background: var(--blue-d);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(31, 95, 166, .3);
    }

    /* ===== Main detail table ===== */
    .main-content .row.mt-5 {
        clear: both;
        margin-top: 28px !important;
    }

    #basket {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--line);
        background: rgba(255, 255, 255, .6);
    }

    #zero_configuration_table {
        margin: 0;
        border: none;
        border-collapse: collapse;
        width: 100%;
    }

    #zero_configuration_table th,
    #zero_configuration_table td {
        border: none;
        border-bottom: 1px solid var(--line);
        padding: 14px 20px;
        vertical-align: middle;
        font-size: .93rem;
    }

    #zero_configuration_table tbody tr:nth-of-type(odd),
    #zero_configuration_table tr {
        background: transparent;
    }

    #zero_configuration_table>tbody>tr:hover {
        background: rgba(43, 108, 184, .05);
    }

    /* label column */
    #zero_configuration_table>tbody>tr>th:first-child:not([colspan]) {
        width: 32%;
        background: rgba(15, 34, 55, .04);
        color: var(--blue-d);
        font-weight: 700;
        font-size: .85rem;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    /* value column */
    #zero_configuration_table>tbody>tr>td {
        color: var(--ink);
        font-weight: 500;
    }


    /* ===== Buttons inside table (certificates) ===== */
    #zero_configuration_table .btn-primary,
    #zero_configuration_table .btn-info {
        background: linear-gradient(135deg, #4a9ae0, #1f5fa6);
        border: none;
        color: #fff;
        border-radius: 50px;
        padding: 7px 20px;
        font-weight: 600;
        font-size: .85rem;
        box-shadow: 0 5px 14px rgba(31, 95, 166, .3);
        transition: all .25s ease;
    }

    #zero_configuration_table .btn-primary:hover,
    #zero_configuration_table .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(31, 95, 166, .4);
    }

    /* ===== Full-width rows (Manufacturers / List-Delist) ===== */
    #zero_configuration_table th[colspan="2"] {
        width: auto;
        background: transparent !important;
        padding: 22px 20px;
        text-transform: none;
        letter-spacing: 0;
    }

    #zero_configuration_table tr[height] {
        height: auto !important;
    }

    #zero_configuration_table th[colspan="2"] h3 {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--ink);
        margin: 0 0 14px;
        padding-left: 12px;
        border-left: 4px solid var(--blue-d);
    }

    /* nested tables */
    #zero_configuration_table th[colspan="2"] table {
        width: 100%;
        margin: 0;
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid var(--line);
        box-shadow: 0 4px 14px rgba(15, 34, 55, .06);
    }

    #zero_configuration_table th[colspan="2"] table th {
        background: linear-gradient(135deg, #4a9ae0, #1f5fa6);
        color: #fff;
        font-size: .78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        padding: 12px 16px;
        border: none;
    }

    #zero_configuration_table th[colspan="2"] table td {
        padding: 12px 16px;
        font-size: .9rem;
        font-weight: 500;
        color: var(--ink);
        border-bottom: 1px solid var(--line);
        background: transparent;
    }

    #zero_configuration_table th[colspan="2"] table tr:nth-child(even) td {
        background: rgba(15, 34, 55, .025);
    }

    #zero_configuration_table th[colspan="2"] table tr:last-child td {
        border-bottom: none;
    }

    /* Listed / Delisted status text as pills */
    #zero_configuration_table td.text-success,
    #zero_configuration_table td.text-danger {
        font-weight: 800;
        text-transform: uppercase;
        font-size: .8rem;
        letter-spacing: .03em;
    }

    #zero_configuration_table td.text-success {
        color: #0f6d66 !important;
    }

    #zero_configuration_table td.text-danger {
        color: #a32424 !important;
    }

    #zero_configuration_table td.text-center {
        color: var(--muted);
        font-style: italic;
    }

    /* ===== Mobile ===== */
    @media (max-width: 767px) {
        .main-content {
            padding: 12px;
        }

        .main-content .card-body {
            padding: 18px 14px;
        }

        .main-content .card-body>span {
            font-size: 1.15rem !important;
        }

        #zero_configuration_table>tbody>tr>th:first-child:not([colspan]) {
            width: 40%;
        }

        #zero_configuration_table th,
        #zero_configuration_table td {
            padding: 10px 12px;
            font-size: .85rem;
        }


    }
</style>

<div class="main-content">
    <div class="row mb-12">
        <div class="col-md-12 mb-12">
            <div class="card text-left" style="margin-top:8%;">
                <div class="card-body">
                    <span style="float:left; font-size: 25px;">Raw Material Detail</span>

                    <?php
                    if (isset($_GET['sid'])) {

                    ?>
                        <a href="admin.php?id=raw-supmgmt&sid=<?php echo $_GET['sid']; ?>"><button class="btn btn-success" style="float:right; margin-left:15px">Go Back</button></a>
                    <?php

                    } else {
                    ?>
                        <a href="admin.php?id=raw-mgmt"><button class="btn btn-success" style="float:right; margin-left:15px">Go Back</button></a>
                    <?php
                    }
                    ?>



                    <!-- <a href="admin.php?id=add_service_supplier_issues"><button class="btn btn-info" style="float:right; margin-left:15px">Add</button></a> -->



                    <h4 class="card-title mb-3"></h4>


                    <div class="row mt-5">
                        <?php
                        $id = $_GET['view'];
                        $q = "SELECT * FROM `tblrawmaterial` where id= $id";
                        $q1 = mysqli_query($con, $q);
                        $row = mysqli_fetch_array($q1);
                        ?>




                        <div class="table-responsive mt-5" id="basket">
                            <table class="display table table-striped table-bordered w-100" id="zero_configuration_table">




                                <tr>

                                    <th>Product Name</th>
                                    <td><?php echo $row['pname']; ?></td>

                                </tr>
                                <tr>

                                    <th>Product code</th>
                                    <td><?php echo $row['pcode']; ?></td>

                                </tr>
                                <tr>

                                    <th>Category</th>
                                    <td><?php echo $row['category']; ?></td>

                                </tr>
                                <?php if (!empty($row['pic'])) {
                                ?>
                                    <tr>

                                        <th>Image</th>
                                        <td>
                                            <?php
                                            if (isset($row['pic'])) {
                                            ?>
                                                <img src="https://supplier.rtnts.com/record/material/<?php echo $row['pic']; ?>" class="img-fluid" alt="" style="height:200px; width:240px;">
                                            <?php
                                            }


                                            ?>
                                        </td>

                                    </tr>
                                <?php
                                } ?>

                                <tr>

                                    <th>Supplier name</th>
                                    <td>
                                        <?php
                                        $sp1 = "SELECT * FROM `suppliers` WHERE id=$row[supid]";

                                        $sp2 = mysqli_query($scon, $sp1);
                                        $spq = mysqli_fetch_array($sp2);

                                        echo $spq['name'];
                                        ?>
                                    </td>

                                </tr>
                                <tr>
                                    <th>Is there any claim?</th>
                                    <td><?php echo $row['pclaim']; ?></td>
                                </tr>
                                <?php
                                if ($row['pclaim'] == 'Yes') {
                                ?>
                                    <tr>
                                        <th>Specify the Claim</th>
                                        <td><?php echo $row['claimspecify']; ?></td>
                                    </tr>

                                    <tr>
                                        <th>Claim certificate</th>
                                        <td>
                                            <?php if ($row['cclaim']) { ?>
                                                <a href="https://supplier.rtnts.com/record/material/<?= $row['cclaim'] ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer">Claim Certificate</a>
                                            <?php
                                            }
                                            ?>
                                        </td>
                                    </tr>

                                <?php
                                }


                                ?>




                                <!-- raw materail -->

                                <?php
                                if ($row['category'] == 'Raw Material') {
                                ?>

                                    <tr>

                                        <th>Shelf Life?</th>
                                        <td><?php echo $row['shelflife']; ?></td>

                                    </tr>
                                    <tr>

                                        <th>Once Open Shelf Life</th>
                                        <td><?php echo $row['onceshelf']; ?></td>

                                    </tr>
                                    <tr>

                                        <th>Storage Condition</th>
                                        <td><?php echo $row['chiller']; ?></td>

                                    </tr>
                                    <tr>

                                        <th>Is product suitable for freezing?</th>
                                        <td><?php echo $row['freeze']; ?></td>

                                    </tr>

                                    <?php if ($row['freeze'] == 'Yes') {
                                    ?>
                                        <tr>

                                            <th> Frozen shelf life</th>
                                            <td><?php echo $row['freezelife']; ?></td>

                                        </tr>
                                    <?php
                                    }
                                    ?>


                                <?php
                                }

                                ?>


                                <!-- end -->
                                <tr>

                                    <th> Country of Origin</th>
                                    <td><?php echo $row['origin']; ?></td>

                                </tr>

                                <tr>

                                    <th>Is the product purchased from manufacturer?</th>
                                    <td><?php echo $row['purchase']; ?></td>

                                </tr>
                                <?php if ($row['purchase'] == 'No') {
                                ?>

                                    <tr>

                                        <th>Number of manufacturers?</th>
                                        <td><?php echo $row['manfact']; ?></td>

                                    </tr>
                                    <tr height="500">

                                        <th colspan="2">
                                            <h3>Manufactures Details</h3>
                                            <table class="table " width="100%">
                                                <tr>
                                                    <th>S No.</th>
                                                    <th>Name</th>
                                                    <th>Address</th>
                                                    <th>Location</th>
                                                </tr>
                                                <?php
                                                $manfname = explode(";", $row['manuf_name']);
                                                $manfadd = explode(';', $row['manuf_address']);
                                                $manfloc = explode('#', $row['manuf_location']);
                                                $i = 1;

                                                foreach ($manfname as $key => $value) {
                                                ?>


                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $value; ?></td>
                                                        <td><?php echo $manfadd[$key]; ?></td>
                                                        <td><?php echo $manfloc[$key]; ?></td>
                                                    </tr>
                                                <?php
                                                    $i++;
                                                }

                                                ?>
                                            </table>




                                        </th>


                                    </tr>
                                    <tr>
                                    <?php
                                }
                                    ?>

                                    <th>Is the Chain of Custody applicable?</th>
                                    <td><?php echo $row['custody']; ?></td>

                                    </tr>


                                    <?php
                                    if ($row['custody'] == 'Yes') {
                                    ?>
                                        <tr>

                                            <th>Specify Chain of Custody</th>
                                            <td><?php echo $row['chainspecify']; ?></td>

                                        </tr>


                                    <?php
                                    }


                                    ?>



                                    <?php
                                    if ($row['packaging_migration'] == 'Yes') {
                                    ?>
                                        <tr>

                                            <th>Is Packaging migration certificate available:</th>
                                            <td><?php echo $row['packaging_migration']; ?></td>

                                        </tr>
                                        <tr>

                                            <th>* Please Specify the Date</th>
                                            <td><?php echo $row['migration_date']; ?></td>

                                        </tr>
                                        <tr>

                                            <th>Packaging migration certificate</th>


                                            <?php if (!empty($row['migration_certification'])) {

                                            ?>
                                                <td><a href="https://supplier.rtnts.com/record/material/<?php echo $row['migration_certification']; ?>" target="_blank" class="btn btn-info">Migration Certifcate</a></td>
                                            <?php
                                            } ?>


                                        </tr>

                                    <?php
                                    }
                                    ?>

                            </table>
                        </div>
                    </div>





                </div>
            </div>
        </div>
    </div>