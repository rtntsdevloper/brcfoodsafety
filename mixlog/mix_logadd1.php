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

    .product-card .form-control {
        border-radius: 8px;
    }

    .product-card .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 .2rem rgba(0, 123, 255, .15);
    }

    .info-strip {
        background: #e7f1ff;
        color: #0056b3;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 14px;
    }

    .question-box {
        background: #fff8e6;
        border: 1px solid #ffe3a3;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 16px;
    }

    .question-box .q-text {
        font-weight: 700;
        color: #7a5b00;
        margin-bottom: 8px;
    }

    .ing-table {
        min-width: 640px;
        margin-bottom: 0;
    }

    .ing-table thead th {
        background: #343a40;
        color: #fff;
        font-size: 13px;
        text-transform: uppercase;
        border: 0;
    }

    .ing-table td {
        vertical-align: middle;
    }

    .dt-row {
        display: flex;
        min-width: 640px;
        border: 1px solid #dee2e6;
        border-top: 0;
        background: #fff;
    }

    .dt-cell {
        padding: .5rem .75rem;
        display: flex;
        align-items: center;
        border-left: 1px solid #dee2e6;
    }

    .dt-cell:first-child {
        border-left: 0;
    }

    .dt-cell input {
        width: 100%;
    }

    .dt-sn {
        width: 60px;
        flex: 0 0 60px;
        justify-content: space-between;
        font-size: 14px;
    }

    .dt-ing {
        flex: 1 1 auto;
    }

    .dt-qty {
        width: 150px;
        flex: 0 0 150px;
    }

    .dt-batch {
        width: 250px;
        flex: 0 0 250px;
    }

    .dt-sn .remove-extra {
        color: #dc3545;
        cursor: pointer;
        background: none;
        border: 0;
        padding: 0;
        font-size: 13px;
    }
</style>

<div class="container-fluid py-4">
    <div class="card product-card shadow">
        <div class="card-header">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="mb-0 text-white"><i class="fa fa-list-ul mr-2"></i>Mixing Log Ingredients</h5>
                </div>
                <div class="col-md-4 text-right">
                    <a href="#" class="btn btn-success btn-sm"><i class="fa fa-arrow-left mr-1"></i> Go Back</a>
                </div>
            </div>
        </div>
        <div class="card-body">

            <div class="info-strip mb-3">
                <strong>Product:</strong> Oat Milk Jelly Recipe (MOC4999) &nbsp;|&nbsp;
                <strong>Date:</strong> 04-12-2026 &nbsp;|&nbsp;
                <strong>Start Time:</strong> 09:30
            </div>

            <form>

                <div class="question-box">
                    <div class="q-text"><i class="fa fa-question-circle mr-1"></i> Is there any change in raw material from the previous batch?</div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="chgYes" name="raw_change" value="yes" class="custom-control-input" required>
                        <label class="custom-control-label" for="chgYes">Yes</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="chgNo" name="raw_change" value="no" class="custom-control-input">
                        <label class="custom-control-label" for="chgNo">No</label>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered ing-table">
                        <thead>
                            <tr>
                                <th style="width:60px;">#</th>
                                <th>Ingredient</th>
                                <th style="width:150px;">Quantity</th>
                                <th style="width:250px;">Batch</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- one row per mixlg_product1 record -->
                            <tr>
                                <td>1</td>
                                <td>Oat Milk 6x1L</td>
                                <td>2738</td>
                                <td><input type="text" name="batch[]" class="form-control" placeholder="Enter batch"></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Sucranna Golden Caster Cane Sugar</td>
                                <td>1071</td>
                                <td><input type="text" name="batch[]" class="form-control" placeholder="Enter batch"></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Glutinous Rice Flour Sweet</td>
                                <td>1190</td>
                                <td><input type="text" name="batch[]" class="form-control" placeholder="Enter batch"></td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- added rows appear here, below the ingredients -->
                    <div id="extraRows"></div>
                </div>

                <div id="changeBox" style="display:none;">
                    <button type="button" id="addExtra" class="btn btn-outline-primary btn-sm my-3">
                        <i class="fa fa-plus mr-1"></i> Add Batch &amp; Qty
                    </button>
                </div>

                <div class="border-top pt-3 mt-3 text-right">
                    <button type="button" class="btn btn-primary px-4"><i class="fa fa-save mr-1"></i> Save Log</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var changeBox = document.getElementById("changeBox");
    var extraRows = document.getElementById("extraRows");

    function renumberExtra() {
        var base = document.querySelectorAll(".ing-table tbody tr").length;
        var nums = extraRows.querySelectorAll(".sn-num");
        for (var i = 0; i < nums.length; i++) {
            nums[i].innerHTML = base + i + 1;
        }
    }

    function addExtraRow() {
        var html = '';
        html += '<div class="dt-row extra-row">';
        html += '    <div class="dt-cell dt-sn"><span class="sn-num"></span><button type="button" class="remove-extra" title="Remove"><i class="fa fa-times"></i></button></div>';
        html += '    <div class="dt-cell dt-ing"><input type="text" name="new_ingredient[]" class="form-control" placeholder="Ingredient"></div>';
        html += '    <div class="dt-cell dt-qty"><input type="number" name="new_qty[]" class="form-control" placeholder="Quantity" step="0.01" min="0"></div>';
        html += '    <div class="dt-cell dt-batch"><input type="text" name="new_batch[]" class="form-control" placeholder="Enter batch"></div>';
        html += '</div>';
        extraRows.insertAdjacentHTML("beforeend", html);
        renumberExtra();
    }

    document.getElementById("chgYes").onchange = function() {
        changeBox.style.display = "block"; // only the Add button shows
    };

    document.getElementById("chgNo").onchange = function() {
        changeBox.style.display = "none";
        extraRows.innerHTML = ""; // clears added rows so they are not submitted
    };

    document.getElementById("addExtra").onclick = addExtraRow;

    extraRows.addEventListener("click", function(e) {
        var btn = e.target.closest(".remove-extra");
        if (btn) {
            btn.closest(".extra-row").remove();
            renumberExtra();
        }
    });
</script>