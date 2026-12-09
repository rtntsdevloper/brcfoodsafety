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
                    <h5 class="mb-0 text-white"><i class="fa fa-plus-circle mr-2"></i>Add Mixing Log Products</h5>
                </div>
                <div class="col-md-4 text-right"><button class="btn btn-success "><i class="fa fa-arrow-left mr-1"></i> Go Back</button></div>
            </div>


        </div>
        <div class="card-body">

            <form method="post" enctype="multipart/form-data">
                <div class="form-row mb-4">
                    <div class="form-group col-md-6">
                        <label>Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="product_name" class="form-control" maxlength="255" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Product Code <span class="text-danger">*</span></label>
                        <input type="text" name="product_code" class="form-control" maxlength="50" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Product Batch Total Quantity <span class="text-danger">*</span></label>
                        <input type="text" name="batch_qty" class="form-control" maxlength="50" required>
                    </div>
                     <div class="form-group col-md-6">
                        <label>Product Batch Size(Kg)</label>
                        <input type="text" name="batch_size" class="form-control" maxlength="50">
                    </div>
                </div>

                <h6 class="section-title">Ingredients</h6>
                <div id="ingredientRows" class="ing-box">
                    <div class="form-row align-items-center mb-2 ing-row">
                        <div class="col-auto"><span class="num d-inline-block">1</span></div>
                        <div class="col">
                            <input type="text" name="ingredient[]" class="form-control" placeholder="Ingredient">
                        </div>
                        <div class="col-4 col-md-3">
                            <input type="number" name="quantity[]" class="form-control qty" placeholder="Quantity" step="0.01" min="0">
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-outline-danger remove-row"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>
                </div>

                <button type="button" id="addRow" class="btn btn-outline-primary btn-sm mb-3"><i class="fa fa-plus mr-1"></i> Add Ingredient</button>

                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                    <div class="total-box">Total: <span id="totalBox">0.00</span></div>
                    <button type="submit" class="btn btn-primary px-4" name="pbtn"><i class="fa fa-save mr-1"></i> Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var rowsBox = document.getElementById("ingredientRows");

    function updateTotal() {
        var total = 0;
        var qtys = document.querySelectorAll(".qty");
        for (var i = 0; i < qtys.length; i++) {
            total += parseFloat(qtys[i].value) || 0;
        }
        document.getElementById("totalBox").innerHTML = total.toFixed(2);
    }

    function renumber() {
        var nums = document.querySelectorAll(".ing-row .num");
        for (var i = 0; i < nums.length; i++) {
            nums[i].innerHTML = i + 1;
        }
    }

    document.getElementById("addRow").onclick = function() {
        var first = rowsBox.querySelector(".ing-row");
        var copy = first.cloneNode(true);
        var inputs = copy.querySelectorAll("input");
        for (var i = 0; i < inputs.length; i++) {
            inputs[i].value = "";
        }
        rowsBox.appendChild(copy);
        renumber();
    };

    rowsBox.addEventListener("click", function(e) {
        var btn = e.target.closest(".remove-row");
        if (btn) {
            var all = rowsBox.querySelectorAll(".ing-row");
            if (all.length > 1) {
                btn.closest(".ing-row").remove();
            } else {
                var inputs = all[0].querySelectorAll("input");
                for (var i = 0; i < inputs.length; i++) {
                    inputs[i].value = "";
                }
            }
            renumber();
            updateTotal();
        }
    });

    rowsBox.addEventListener("input", updateTotal);
    updateTotal();
</script>

<?php
if (isset($_POST['pbtn'])) {


    $pname = htmlspecialchars($_POST['product_name']);
    $pcode = $_POST['product_code'];
    $batch = $_POST['batch_qty'];
    $batchsize = $_POST['batch_size'];
    $addby = $user;
    $addon = date('Y-m-d H:i:s');





    $inmain = mysqli_query($con, "INSERT INTO `mixlg_product`(`pname`, `pcode`, `total`,`batchsize`,`add_on`, `add_by`) VALUES ('$pname','$pcode','$batch','$batchsize','$addby','$addon')");

    $instid = mysqli_insert_id($con);




    $qty = $_POST['quantity'];

    foreach ($qty as $qtyk => $qvalue) {
        $ing = htmlspecialchars($_POST['ingredient'][$qtyk]);

        $imainq = mysqli_query($con, "INSERT INTO `mixlg_product1`(`prodid`, `ingredient`, `quantity`, `add_on`, `add_by`) VALUES ('$instid','$ing','$qvalue','$addon','$addby')");
    }



    if ($imainq && $inmain) {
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