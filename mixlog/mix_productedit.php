<?php

$pid = $_GET['pid'];


$productd = mysqli_query($con, "SELECT * FROM `mixlg_product` WHERE id='$pid'");
$productdata = mysqli_fetch_assoc($productd);



?>

<style>
    .product-card {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .product-card .card-header {
        background: linear-gradient(135deg, #007bff, #0056b3);
        padding: 16px 22px;
    }

    .product-card label {
        font-weight: 600;
        font-size: 13px;
        color: #495057;
    }

    .product-card .form-control {
        border-radius: 8px;
        height: calc(2.4em + .75rem + 2px);
    }

    .product-card .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 .2rem rgba(0, 123, 255, .15);
    }

    .section-title {
        font-weight: 700;
        color: #343a40;
        border-left: 4px solid #007bff;
        padding-left: 10px;
        margin-bottom: 12px;
    }

    .ing-box {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 14px 14px 6px;
        margin-bottom: 14px;
    }

    .ing-row .num {
        width: 30px;
        height: 30px;
        line-height: 30px;
        border-radius: 50%;
        background: #e7f1ff;
        color: #007bff;
        font-weight: 700;
        font-size: 13px;
        text-align: center;
    }

    .ing-row .remove-row {
        border-radius: 8px;
        height: calc(2.4em + .75rem + 2px);
    }

    .total-box {
        background: #e7f1ff;
        color: #0056b3;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 16px;
    }

    .total-box span {
        font-weight: 700;
    }
</style>

<div class="container-fluid py-4">
    <div class="card product-card shadow">
        <div class="card-header">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="mb-0 text-white"><i class="fa fa-plus-circle mr-2"></i>Update Mixing Log Products</h5>
                </div>
                <div class="col-md-4 text-right"><a href="admin.php?id=mix_product" class="btn btn-success "><i class="fa fa-arrow-left mr-1"></i> Go Back</a></div>
            </div>


        </div>
        <div class="card-body">

            <form method="post" enctype="multipart/form-data">
                <div class="form-row mb-4">
                    <div class="form-group col-md-6">
                        <label>Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="product_name" class="form-control" value="<?= $productdata['pname'] ?>" maxlength="255" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Product Code <span class="text-danger">*</span></label>
                        <input type="text" name="product_code" class="form-control" value="<?= $productdata['pcode'] ?>" maxlength="50" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Product Batch Total Quantity <span class="text-danger">*</span></label>
                        <input type="text" name="batch_qty" class="form-control" value="<?= $productdata['total'] ?>" maxlength="50" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Product Batch Size(Kg)</label>
                        <input type="text" name="batch_size" class="form-control" value="<?= $productdata['batchsize'] ?>" maxlength="50">
                    </div>
                </div>

                <h6 class="section-title">Ingredients</h6>
                <div id="ingredientRows" class="ing-box">

                    <?php

                    $ing = mysqli_query($con, "SELECT * FROM `mixlg_product1` WHERE prodid='$pid'");
                    $snx = 0;
                    while ($ingr = mysqli_fetch_assoc($ing)) {
                        $snx++;
                    ?>

                        <div class="form-row align-items-center mb-2 ing-row">
                            <div class="col-auto"><span class="num d-inline-block"><?= $snx ?></span></div>
                            <div class="col">
                                <input type="hidden" name="ingid[]" value="<?= $ingr['id'] ?>">
                                <input type="text" name="ingredient[]" class="form-control" placeholder="Ingredient" value="<?= $ingr['ingredient'] ?>">
                            </div>
                            <div class="col-4 col-md-3">
                                <input type="number" name="quantity[]" class="form-control qty" placeholder="Quantity" step="0.01" min="0" value="<?= $ingr['quantity'] ?>">
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>

                <button type="button" id="addRow" class="btn btn-outline-primary btn-sm mb-3"><i class="fa fa-plus mr-1"></i> Add Ingredient</button>

                <div class="d-flex justify-content-between align-items-center border-top pt-3">

                    <button type="submit" class="btn btn-primary px-4" name="pbtn"><i class="fa fa-save mr-1"></i>Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var rowsBox = document.getElementById("ingredientRows");

    function renumber() {
        var nums = document.querySelectorAll(".ing-row .num");
        for (var i = 0; i < nums.length; i++) {
            nums[i].innerHTML = i + 1;
        }
    }

    function addIngredientRow() {
        var html = '';
        html += '<div class="form-row align-items-center mb-2 ing-row">';
        html += '    <div class="col-auto"><span class="num d-inline-block">1</span></div>';
        html += '    <div class="col">';
        html += '        <input type="text" name="ingredient1[]" class="form-control" placeholder="Ingredient">';
        html += '    </div>';
        html += '    <div class="col-4 col-md-3">';
        html += '        <input type="number" name="quantity1[]" class="form-control qty" placeholder="Quantity" step="0.01" min="0">';
        html += '    </div>';
        html += '    <div class="col-auto">';
        html += '        <button type="button" class="btn btn-outline-danger remove-row"><i class="fa fa-trash"></i></button>';
        html += '    </div>';
        html += '</div>';

        rowsBox.insertAdjacentHTML("beforeend", html);
        renumber();
    }

    document.getElementById("addRow").onclick = addIngredientRow;

    rowsBox.addEventListener("click", function(e) {
        var btn = e.target.closest(".remove-row");
        if (btn) {
            btn.closest(".ing-row").remove();
            renumber();
        }
    });
</script>
<?php
if (isset($_POST['pbtn'])) {

    $pname     = mysqli_real_escape_string($con, htmlspecialchars($_POST['product_name']));
    $pcode     = mysqli_real_escape_string($con, $_POST['product_code']);
    $batch     = mysqli_real_escape_string($con, $_POST['batch_qty']);
    $batchsize = mysqli_real_escape_string($con, $_POST['batch_size']);
    $addby     = $user;
    $addon     = date('Y-m-d H:i:s');

    $ok = mysqli_query($con, "UPDATE `mixlg_product` SET `pname`='$pname', `pcode`='$pcode', `total`='$batch', `last_on`='$addon', `last_by`='$addby', `batchsize`='$batchsize' WHERE id='$pid'");

    // update existing ingredients
    if (isset($_POST['ingid'])) {
        foreach ($_POST['ingid'] as $k => $ingid) {
            $ingid = (int)$ingid;
            $ing   = mysqli_real_escape_string($con, htmlspecialchars($_POST['ingredient'][$k]));
            $qty   = (float)$_POST['quantity'][$k];

            $r = mysqli_query($con, "UPDATE `mixlg_product1` SET `ingredient`='$ing', `quantity`='$qty' WHERE id='$ingid'");
            if (!$r) { $ok = false; }
        }
    }

    // insert newly added ingredients
    if (isset($_POST['ingredient1'])) {
        foreach ($_POST['ingredient1'] as $k => $newing) {
            if (trim($newing) == "") { continue; }
            $ing = mysqli_real_escape_string($con, htmlspecialchars($newing));
            $qty = (float)$_POST['quantity1'][$k];

            $r = mysqli_query($con, "INSERT INTO `mixlg_product1` (`prodid`, `ingredient`, `quantity`, `add_on`, `add_by`) VALUES ('$pid', '$ing', '$qty', '$addon', '$addby')");
            if (!$r) { $ok = false; }
        }
    }

    if ($ok) {
?>
        <script>
            window.location.href = "admin.php?id=mix_product";
        </script>
    <?php
    } else {
    ?>
        <script>
            alert("Something went Wrong! try again later");
        </script>
<?php
    }
}
?>