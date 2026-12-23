<!-- ===== TIME + COMMENT FORM (Bootstrap 4, same blue theme) ===== -->
<style>
    .tc-card {
        border: 1px solid #e3e6f0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(34, 74, 190, .06);
    }

    .tc-head {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: #fff;
        padding: 16px 22px;
    }

    .tc-head h5 {
        margin: 0;
        font-weight: 700;
        font-size: 19px;
    }

    .tc-card label {
        font-weight: 600;
        color: #2e3a59;
        font-size: 14px;
    }

    .tc-card .form-control {
        border-color: #d1d6e6;
        border-radius: 8px;
    }

    .tc-card .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, .2);
    }

    .tc-btn {
        background: linear-gradient(135deg, #4e73df, #224abe);
        color: #fff;
        font-weight: 700;
        border: 0;
        border-radius: 8px;
        padding: 10px 26px;
    }

    .tc-btn:hover {
        color: #fff;
        opacity: .92;
    }

    .tc-back {
        background: rgba(255, 255, 255, .15);
        color: #fff;
        border: 2px solid rgba(255, 255, 255, .85);
        font-weight: 700;
        border-radius: 8px;
        padding: 6px 16px;
        font-size: 14px;
    }

    .tc-back:hover {
        background: #fff;
        color: #224abe;
    }
</style>

<div class="card tc-card mb-4">
    <div class="tc-head d-flex justify-content-between align-items-center">
        <h5><i class="fa fa-clock-o mr-2"></i> Add Time &amp; Comment</h5>
        <a href="javascript:history.back()" class="btn tc-back"><i class="fa fa-arrow-left mr-1"></i> Go Back</a>
    </div>
    <div class="card-body p-4">
        <form method="post">
            <div class="form-group">
                <label for="tcTime">Time</label>
                <input type="time" class="form-control" id="tcTime" name="etime" required>
            </div>
            <div class="form-group">
                <label for="tcComment">Comment</label>
                <textarea class="form-control" id="tcComment" name="comment" rows="4" placeholder="Write your comment"></textarea>
            </div>
            <button type="submit" name="save" class="btn tc-btn"><i class="fa fa-save mr-1"></i> Save</button>
        </form>
    </div>
</div>

<?php

if (isset($_POST['save'])) {
    $etime = $_POST['etime'];
    $comment = $_POST['comment'];
    $uid = $_GET['uid'];
    $query = mysqli_query($con, "UPDATE `mixlog` SET `etime`=' $etime',`cmnt`='$comment',`status`='Completed' WHERE id='$uid'");
    if ($query) {
        echo "<script>window.location.href='admin.php?id=mix_log';</script>";
    } else {
        echo "<script>alert('something went wrong ! tray again later');window.location.href='admin.php?id=mix_log';</script>";
    }
}



?>