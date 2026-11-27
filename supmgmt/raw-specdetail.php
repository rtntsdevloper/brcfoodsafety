<?php
$sno = $_GET['sno'];

$sq = mysqli_query($scon, "select * from rawmaterial where id='$sno'");
$rown = mysqli_fetch_array($sq);

$sq1 = mysqli_query($scon, "select * from tblrawspecdetail where product='$sno' and status='Active'limit 1");
$row1 = mysqli_fetch_array($sq1);

$mid = $row1['id'];

?>

<style>
    /* ===== Cards ===== */
    .main-content .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 6px 22px rgba(30, 30, 60, .08);
        overflow: hidden;
    }

    .main-content>.col-md-12>.card>.card-body {
        padding: 24px;
    }

    /* Go Back button */
    .main-content .btn-success {
        background: #fff;
        color: #663399;
        border: 2px solid #663399;
        border-radius: 50px;
        padding: 8px 22px;
        font-weight: 600;
        transition: all .25s ease;
    }

    .main-content .btn-success:hover {
        background: #663399;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(102, 51, 153, .3);
    }

    /* ===== Product info card (left) ===== */
    .card-profile-1 .card-body {
        padding: 28px 20px;
        background: linear-gradient(180deg, #faf7ff 0%, #fff 60%);
    }

    .card-profile-1 .card-body p {
        margin: 0 0 12px;
        padding: 10px 14px;
        background: #fff;
        border: 1px solid #eee6f7;
        border-left: 4px solid #663399;
        border-radius: 10px;
        text-align: left;
        font-size: .92rem;
        color: #3b3b4f;
        font-weight: 500;
    }

    .card-profile-1 img {
        display: block;
        margin: 18px auto 14px;
        max-width: 120px;
        padding: 8px;
        background: #fff;
        border: 1px dashed #cdb8e6;
        border-radius: 10px;
    }

    /* View Detail button */
    .card-profile-1 button[data-bs-target="#staticBackdrop"] {
        background: linear-gradient(135deg, #663399, #8e5bd0) !important;
        border: none;
        border-radius: 50px;
        padding: 10px 28px !important;
        font-weight: 600;
        letter-spacing: .3px;
        box-shadow: 0 6px 16px rgba(102, 51, 153, .35);
        transition: all .25s ease;
    }

    .card-profile-1 button[data-bs-target="#staticBackdrop"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(102, 51, 153, .45);
    }

    /* ===== Spec PDF / iframe ===== */
    #cert2 {
        width: 100%;
        height: 620px;
        border: none;
        border-radius: 16px;
        background: #fff;
    }

    /* ===== Modal ===== */
    #staticBackdrop .modal-content {
        border: none;
        border-radius: 18px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
        overflow: hidden;
    }

    #staticBackdrop .modal-header {
        background: linear-gradient(135deg, #663399, #8e5bd0);
        border: none;
        padding: 14px 20px;
    }

    #staticBackdrop .btn-close {
        background: rgba(255, 255, 255, .2);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        line-height: 1;
        opacity: 1;
        transition: background .2s;
    }

    #staticBackdrop .btn-close:hover {
        background: rgba(255, 255, 255, .4);
    }

    #staticBackdrop .modal-body {
        padding: 22px;
        background: #faf9fd;
    }

    #staticBackdrop .modal-body>.modal-title {
        color: #663399;
        font-weight: 700;
        font-size: 1.15rem;
        padding-bottom: 8px;
        border-bottom: 2px solid #e6dcf3;
    }

    /* Question / answer blocks */
    .question-answer {
        background: #fff;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 14px;
        box-shadow: 0 2px 10px rgba(30, 30, 60, .06);
    }

    .question-answer .question {
        font-weight: 600;
        color: #2b2b3c;
        margin-bottom: 8px;
    }

    .question-answer .answers {
        background: #f6f1fc;
        border-left: 4px solid #663399;
        border-radius: 8px;
        padding: 10px 14px;
        margin-bottom: 10px;
    }

    .question-answer .answer {
        margin: 0 0 8px;
        color: #444;
    }

    .question-answer .answers .form-control {
        background: #fff;
        border: 1px solid #e0d4f0;
        border-radius: 8px;
        font-size: .88rem;
        color: #666;
    }

    /* Modal footer */
    #staticBackdrop .modal-footer {
        border: none;
        background: #fff;
        justify-content: flex-end;
        padding: 12px 20px;
    }

    #staticBackdrop .modal-footer .btn-secondary {
        background: #eee;
        color: #444;
        border: none;
        border-radius: 50px;
        padding: 8px 24px;
    }

    #staticBackdrop .modal-footer .btn-secondary:hover {
        background: #663399;
        color: #fff;
    }

    /* ===== Mobile ===== */
    @media (max-width: 767px) {
        .main-content {
            padding: 12px;
        }

        .main-content .breadcrumb {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        #cert2 {
            height: 420px;
        }
    }
</style>

<div class="main-content">
    <div class="breadcrumb">
        <h1 class="mr-2"><?php echo $headingname; ?></h1>
        <ul>
            <li><a href="">Specification Detail</a></li>
            <li>View Detail</li>
        </ul>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h3>Specification Detail</h3>
                    </div>
                    <div class="col-md-4"> <a href="admin.php?id=raw-mgmt"><button class="btn btn-success"
                                style="float:right; margin-left:15px">Go Back</button></a></div>
                </div>



                <div>

                </div>

                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>





                <!-- Modal -->
                <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable W-100">
                        <div class="modal-content">
                            <div class="modal-header">
                                <!-- <h5 class="modal-title" id="staticBackdropLabel">This all answers are given by </h5> -->
                                <button type="button" class="btn-close  btn-primary" data-bs-dismiss="modal" aria-label="Close">x</button>
                            </div>
                            <div class="modal-body">

                                <?php

                                $sno = $_GET['sno']; // Make sure variable names are consistent
                                $sq = mysqli_query($scon, "SELECT * FROM tblrawspecdetail1 WHERE mid = '$mid'");
                                ?>

                                <h5 class="modal-title" id="staticBackdropLabel">Questions</h5>

                                <?php
                                $i = 0;
                                while ($row = mysqli_fetch_assoc($sq)) {
                                    $i++;
                                ?>
                                    <div class="question-answer">
                                        <p class="question mt-3"><?= $i ?>.) <?= $row['question'] ?></p>

                                        <?php if (!empty($row['answer'])) { ?>
                                            <div class="answers">
                                                <p class="answer">Answer: <?= $row['answer'] ?></p>
                                                <input type="text" class="form-control" value="Comment: <?= $row['comment'] ?>" readonly>
                                            </div>
                                        <?php } ?>

                                        <?php if (!empty($row['question2']) && ($row['answer2'])) { ?>
                                            <p class="question mt-3"><?= $row['qid'] ?>.) <?= $row['question2'] ?></p>
                                            <?php if (!empty($row['answer2'])) { ?>
                                                <div class="answers">
                                                    <p class="answer">Answer: <?= $row['answer2'] ?></p>
                                                    <input type="text" class="form-control" value="Comment: <?= $row['comment2'] ?? '' ?>" readonly>
                                                </div>
                                            <?php } ?>
                                        <?php } ?>

                                        <?php if (!empty($row['question3'])  && ($row['answer3'])) { ?>
                                            <p class="question mt-3"><?= $row['qid'] ?>.) <?= $row['question3'] ?></p>
                                            <?php if (!empty($row['answer3'])) { ?>
                                                <div class="answers">
                                                    <p class="answer">Answer: <?= $row['answer3'] ?></p>
                                                    <input type="text" class="form-control" value="Comment: <?= $row['comment3'] ?? '' ?>" readonly>
                                                </div>
                                            <?php } ?>
                                        <?php } ?>
                                    </div>
                                <?php } ?>

                            </div>
                            <!-- Answers -->


                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <!-- <button type="button" class="btn btn-primary">Understood</button> -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS Bundle with Popper -->
        <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->




        <div class="row mt-3">
            <div class="col-md-3">
                <div class="card card-profile-1 mb-4">
                    <div class="card-body text-center">

                        <p class="mt-0"> Product: <?php echo $rown['pname']; ?></p>
                        <p>Product Code: <?php echo $rown['pcode']; ?></p>

                        <p>Next Review Date: <?php echo date('d-m-Y', strtotime($row1['rdate'])); ?></p>
                        <div>





                            <button type="button" class="btn pl-3 pr-3 pt-2 pb-2" style=" background-color:#663399; color:white; " data-bs-toggle="modal" data-bs-target="#staticBackdrop">

                                View Detail

                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <?php
            if ($row1['approved'] == '1') {
                $file = $row1['approved_file'];
            } else {
                $file = $row1['spec'];
            }


            ?>


            <div class="col-md-8">

                <div class="card card-profile-1 mb-12">

                    <iframe src="https://supplier.rtnts.com/record/rawspec/<?php echo $row1['spec']; ?>" height="400" id="cert2"></iframe>



                </div>





            </div>


        </div>




    </div>
</div>
</div>
</div>