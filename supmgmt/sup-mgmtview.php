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
                    <span style="float:left; font-size: 25px;">Supplier Detail</span>

                    <a href="admin.php?id=sup-mgmt"><button class="btn btn-success" style="float:right; margin-left:15px">Go Back</button></a>

                    <!-- <a href="admin.php?id=add_service_supplier_issues"><button class="btn btn-info" style="float:right; margin-left:15px">Add</button></a> -->



                    <h4 class="card-title mb-3"></h4>


                    <div class="row mt-5">
                        <?php

                        $id = $_GET['view'];
                        $q = "SELECT * FROM `suppliers` where id= $id";
                        $q1 = mysqli_query($scon, $q);
                        $row = mysqli_fetch_array($q1);
                        $supid = $row['id'];


                        $sqla = mysqli_query($scon, "SELECT * FROM `suppliers1` where supid='$supid' ");
                        $sqldata = mysqli_fetch_array($sqla);
                        ?>




                        <div class="table-responsive mt-3" id="basket">
                            <table class="display table table-striped table-bordered w-100" id="zero_configuration_table">




                                <tr>

                                    <th>Supplier Name</th>
                                    <td><?php echo $row['name']; ?></td>

                                </tr>
                                <tr>
                                    <th>Address </th>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-6"><?php echo  $row['address']; ?></div>
                                            <div class="col-md-6">
                                                <?php echo $row['adlink']; ?>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Basis of Approval </th>
                                    <td><?php if ($sqldata['approval'] == 'BRCGS Certification') {
                                            echo "BRCGS Certification or any GFSI Benchmark Certification";
                                        } else {
                                            echo $sqldata['approval'];
                                        };
                                        if ($sqldata['approval'] == 'BRCGS Certification' && !empty($sqldata['cert'])) { ?>
                                            <a href="https://supplier.rtnts.com/record/supplier/<?php echo $sqldata['cert']; ?>" target="_blank" class="ml-5 btn btn-primary">View Source</a>
                                            <br>
                                        <?php } elseif ($sqldata['approval'] == 'SSAQ' && !empty($sqldata['cert'])) {
                                        ?>
                                            <a href="https://supplier.rtnts.com/record/supplier/<?php echo $sqldata['cert']; ?>" target="_blank" class="ml-5 btn btn-primary">View SSAQ</a>
                                            <br><br>

                                            <?php
                                        } else {
                                            if (!empty($row['certificate'])) {
                                            ?>
                                                <a href="supmgmt/docs/<?php echo $row['certificate']; ?>" target="_blank" class="ml-5 btn btn-primary">View Cerificate</a>
                                        <?php
                                            }
                                        }
                                        ?>

                                    </td>
                                </tr>
                                <?php if (!empty($row['docdate']) && $row['approval'] == 'SSAQ') {
                                ?>
                                    <tr>
                                        <th>SSAQ Date</th>
                                        <td><?php echo date('d-m-Y', strtotime($row['docdate'])); ?></td>
                                    </tr>
                                <?php
                                } ?>
                                <?php if (!empty($row['docq']) && $row['approval'] == 'BRCGS Certification') {
                                ?>
                                    <tr>
                                        <th>Are the raw material supplied by the supplier covered under the scope?</th>
                                        <th><?php echo $row['docq']; ?></th>
                                    </tr>
                                <?php
                                } ?>

                                <?php if ($sqldata['approval'] == 'BRCGS Certification') {
                                ?>

                                    <tr>
                                        <th>Site Code</th>
                                        <td><?php if (!empty($sqldata['sitecode'])) {
                                                echo  $sqldata['sitecode'];
                                            } ?></td>
                                    </tr>
                                <?php
                                }
                                ?>
                                <tr>
                                    <th>Risk Assessment </th>
                                    <td><?php echo  $row['risk']; ?></td>
                                </tr>


                                <tr>
                                    <th colspan="2">
                                        <h3>Technical Contact</h3>
                                    </th>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td><?php echo  $row['tname'];  ?></td>
                                </tr>
                                <tr>
                                    <th>Contact No.</th>
                                    <td><?php echo  $row['tphone'];  ?></td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td><?php echo  $row['temail'];  ?></td>
                                </tr>

                                <tr>
                                    <th colspan="2">
                                        <h3>Commerical Contact</h3>
                                    </th>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td><?php echo  $row['cname'];  ?></td>
                                </tr>


                                <tr>
                                    <th>Email</th>
                                    <td><?php echo  $row['cemail'];  ?></td>
                                </tr>
                                <?php if ($sqldata['approval'] == 'BRCGS Certification') { ?>
                                    <tr>
                                        <th colspan="2">
                                            <h3>Certification Details</h3>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Site Code</th>
                                        <td><?php echo  $sqldata['sitecode'];  ?></td>

                                    </tr>
                                    <tr>
                                        <th>Standard</th>
                                        <td><?php echo  $sqldata['standard'];  ?></td>

                                    </tr>
                                    <tr>
                                        <th>Grade</th>
                                        <td><?php echo   $sqldata['grade'];  ?></td>

                                    </tr>


                                    <tr>
                                        <th>Category</th>
                                        <td><?php echo   $sqldata['category'];  ?></td>

                                    </tr>
                                    <tr>
                                        <th>Issue Date</th>
                                        <td>
                                            <?php if (!empty($sqldata['issuedate'])) {

                                                echo date('d-m-Y', strtotime($sqldata['issuedate']));
                                            }  ?>


                                    </tr>
                                    <tr>
                                        <th>Expiry Date</th>
                                        <td><?php if (!empty($sqldata['expdate'])) {
                                                echo date('d-m-Y', strtotime($sqldata['expdate']));
                                            } ?></td>

                                    </tr>
                                    <tr>
                                        <th>Scope</th>
                                        <td><?php echo   $sqldata['scope'];  ?></td>

                                    </tr>
                                    <tr>
                                        <th>Certification Body</th>
                                        <td><?php echo   $sqldata['dbody'];  ?></td>

                                    </tr>
                                    <tr>
                                        <th>Additional Module</th>
                                        <td><?php echo   $sqldata['admodule'];  ?></td>

                                    </tr>
                                    <tr>
                                        <th>Audit Programme</th>
                                        <td><?php echo   $sqldata['aprogramme'];  ?></td>

                                    </tr>
                                    <tr>
                                        <th>Exclusion</th>
                                        <td><?php echo   $sqldata['exclusion'];  ?></td>

                                    </tr>



                                <?php } ?>





                                <tr>
                                    <th colspan="2">
                                        <h3></h3>
                                    </th>
                                </tr>


                                <?php if ($row['suptype'] == "Service Supplier" || $row['suptype'] == "Secondary Packaging Supplier") {
                                    if ($row['suptype'] == "Service Supplier") {
                                        $pack = 'Service';
                                    } else {
                                        $pack = 'Product';
                                    }

                                ?>

                                    <tr>
                                        <th><?php echo $pack; ?> Provided </th>
                                        <td><?php echo $sqldata['provide']; ?></td>
                                    </tr>

                                    <tr>
                                        <th>Services Management</th>
                                        <!-- <td> <a href="admin.php?id="><button class="btn btn-info">Services Management</button></a> -->
                                    </tr>
                                <?php } else {
                                ?>
                                    <tr>
                                        <th>Raw Material Management</th>
                                        <td> <a href="admin.php?id=raw-supmgmt&sid=<?php echo $id; ?>"><button class="btn btn-info">Raw Material Management</button></a>
                                    </tr>


                                <?php } ?>







                            </table>
                        </div>
                    </div>





                </div>
            </div>
        </div>
    </div>