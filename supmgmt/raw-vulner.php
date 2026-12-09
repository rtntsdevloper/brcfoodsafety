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


      <a href="admin.php?id=raw-risk" class="btn filter-btn btn-inactive">
        Risk Assessment
      </a>
      <a href="admin.php?id=raw-vulner" class="btn filter-btn btn-active">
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




          <h2>Vulnerbility risk assesment</h2><br>
          <h5><strong>Risk Level:</strong> 13-17 = Low, 18-25 = Medium, 26-39 = High</h5>
          <!-- <p>List of staff</p> -->

          <div class="table-responsive">

            <table class="display table table-striped table-bordered" id="zero_configuration_table">

              <thead>
                <tr>
                  <th>#</th>
                  <th>Material</th>
                  <th>Supplier</th>
                  <th>Category</th>
                  <?php
                  $riskpart = mysqli_query($scon, "SELECT r2.text FROM `rawrisk` as v join rawrisk1 as r2 on v.id = r2.param WHERE v.type ='Vulner'");
                  $rs = 0;
                  foreach ($riskpart as $riskdata) {
                    $rs++;
                  ?>

                    <th title="<?= $riskdata['text'] ?>">V<?= $rs ?></th>


                  <?php
                  }

                  ?>
                  <th>Overall Score</th>
                  <th>Overall Risk</th>

                  <th>Status</th>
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
                            AND a.type = 'Vulner' and s.client ='$supcust'
                        ORDER BY r.pname ASC;");
                $rt = 0;

                function getpill($value)
                {
                  if ($value == 'High') {
                    $ccl = 'danger';
                  } else if ($value == 'Medium') {
                    $ccl = 'warn';
                  } else if ($value == 'Low') {
                    $ccl = 'ok';
                  } else {

                    $ccl = 'neutral';
                  }
                  echo '<span class ="pill ' . $ccl . ' ">' . $value . '</span>';
                }


                foreach ($riskdet as $riskview) {
                  $rt++;
                  $aid = $riskview['riskid'];
                  $pid = $riskview['id'];
                  $supnid = $riskview['supid'];
                  $allsum = 0;

                  $supm = mysqli_query($scon, "SELECT name FROM `suppliers` WHERE id = '$supnid'");
                  $supm1 = mysqli_fetch_array($supm);
                  $supname = $supm1['name'];
                ?>

                  <tr data-level="high">
                    <td><?= $rt ?></td>
                    <td><?= $riskview['pname'] ?>powder</strong></td>
                    <td> <?= $supname  ?></td>
                    <td><?= $riskview['category'] ?></td>
                    <?php
                    $subrisk  = mysqli_query($scon, "SELECT ans,ansoption FROM `raw-assesment1` WHERE main ='$aid'");
                    $subdata = mysqli_fetch_array($subrisk);
                    $riskans = explode('#', $subdata['ans']);
                    $riskop = explode('#', $subdata['ansoption']);

                    foreach ($riskans as $rkv => $rkk) {
                      $allsum += $rkk;
                      $riskop1 = $riskop[$rkv];
                      if ($rkk == 1) {
                        $cclk = '#CCFFCC';
                      } elseif ($rkk == 2) {
                        $cclk = '#FFE5B4';
                      } elseif ($rkk == 3) {
                        $cclk = '#FFCCCC';
                      } else {
                        $clx = '';
                      }




                    ?>

                      <td title="<?= $riskop1 ?>" style="background-color: <?= $cclk ?>;">
                        <?= $rkk ?>

                      </td>

                    <?php
                    }
                    if ($allsum <= 17) {
                      $clx = "bg-success";
                    } else  if ($allsum >= 18 && $allsum <= 25) {
                      $clx = "bg-warning";
                    } else if ($allsum >= 26) {
                      $clx = "bg-danger";
                    }



                    ?>




                    <td class="text-center <?= $clx ?>"><?= $allsum ?></td>
                    <td><?= getpill($riskview['ovscore']) ?></td>
                    <td><?= date('d, F Y', strtotime($riskview['completedon'])) ?></td>
                    <td>
                      <a href="admin.php?id=raw-vulner1&pid=<?= $riskview['id'] ?>" class="btn btn-outline-success">View</a>
                    </td>

                  </tr>
                <?php
                }
                ?>
              </tbody>
            </table>
          </div>
          </section>

          </main>
        </div>
      </div>