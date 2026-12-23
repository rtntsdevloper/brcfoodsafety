<?php
include 'connection.php';
$sid = $_GET['sid'];

?>

<div class="main-content">
    <div class="breadcrumb">
        <h1 class="mr-2"><?php echo $headingname; ?></h1>
        <ul>
            <li><a href="probdate.php">Home</a></li>
        </ul>
    </div>
    <div class="row mb-12">
        <div class="col-md-12 mb-12">
            <div class="card text-left">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h3 style="float: left;">Pack Weight Check Sheet</h3>

                            <a href="admin.php?id=dough&id2=tracesounas"><button
                                    class="btn btn-success float-right mt-3 mr-2 mb-2">Back</button></a>
                            <!-- <a href="admin.php?"><button class="btn btn-danger float-right mt-3 mr-1 ml-1">Verify</button></a> -->
                            <!-- <a href="admin.php?id=doughpdf&date=<?php echo $cdate; ?>" class="btn btn-warning mt-3 mb-3 float-right">
                                View Report
                            </a> -->
                            <a href="admin.php?id=dough1&sid=<?php echo $sid; ?>"><button
                                    class="btn btn-danger float-right mt-3 mr-2 mb-2">Add New</button></a>
                        </div>
                    </div>



                    <!-- Table (Same Design as prob.php) -->
                    <div class="table-responsive">
                        <table class="display table table-striped table-bordered text-center"
                            id="zero_configuration_table" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <!-- <th>Date</th>
                                    <th>Product Name</th>
                                    <th>Product Code</th> -->
                                    <th>Time</th>
                                    <th>Pack Weight</th>
                                    <th>Average Weight</th>
                                    <th>Add By</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($con, "SELECT * FROM dough1 WHERE sid ='$sid' ");

                                $i = 1;
                                while ($row = mysqli_fetch_assoc($query)) {
                                    // Collect dough weights
                                    $weights = [
                                        $row['dough'],
                                        $row['dough2'],
                                        $row['dough3'],
                                        $row['dough4'],
                                        $row['dough5']
                                    ];

                                    // Filter out empty values
                                    $validWeights = array_filter($weights, function ($v) {
                                        return $v !== null && $v !== '';
                                    });

                                    // Calculate average
                                    $average = count($validWeights) > 0
                                        ? round(array_sum($validWeights) / count($validWeights), 2)
                                        : "N/A";
                                    ?>
                                    
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <!-- <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
        <td><?php echo $sd1['name']; ?></td>
        <td><?php echo $row['product']; ?></td> -->
                                        <td><?php echo date('H:i a', strtotime($row['stime'])); ?></td>
                                        <td>
                                            Pack weight1: <?php echo $row['dough']; ?> g <br>
                                            Pack weight2: <?php echo $row['dough2']; ?> g <br>
                                            Pack weight3: <?php echo $row['dough3']; ?> g <br>
                                            Pack weight4: <?php echo $row['dough4']; ?> g <br>
                                            Pack weight5: <?php echo $row['dough5']; ?> g
                                        </td>
                                        <td><strong><?php echo $average; ?> g</strong></td>
                                        <td><?php echo $row['addby']; ?></td>
                                    </tr>
                                    <?php
                                    $i++; // increment counter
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