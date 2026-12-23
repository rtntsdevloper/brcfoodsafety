<?php set_time_limit(600); ?>
<div class="main-content">
    <div class="breadcrumb">
        <h1 class="mr-2"><?php echo $headingname; ?></h1>
        <ul>
            <li><a href="">Traceability</a></li>
            <li>View Detail</li>
        </ul>
    </div>

    <div class="row mb-12">
        <div class="col-md-12 mb-12">
            <div class="card text-left">
                <div class="card-body">

                    <a href="admin.php?id=packing&id2=<?php echo $_GET['id2']; ?>">
                        <button class="btn btn-info" style="float:right; margin-left:15px">Go Back</button>
                    </a>

                    <h4 class="card-title mb-3">Packaging Records</h4>

                    <form class="needs-validation" novalidate="novalidate" method="post" action=""
                        enctype="multipart/form-data" id="packForm">

                        <div class="form-row">
                            <div class="col-md-6">
                                <label for="validationTooltip01">Date/Time</label>
                                <input class="form-control" id="validationTooltip01" type="datetime-local"
                                    required="required" name="date" />
                                <div class="invalid-tooltip">Please fill the field.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="validationTooltip02">Select Product Batchcode</label>
                                <select class="form-control" name="product" id="productBatch" required
                                    onchange="loadPackSizes(this)">
                                    <option value="">Please Select</option>
                                    <?php
                                    $sqli = mysqli_query($con, "
                                        SELECT m.*, r.pack
                                        FROM tblnewmarination m
                                        LEFT JOIN tblnewrecipe r ON r.id = m.name
                                        WHERE m.status='Done' AND m.status1!='Done' and leftqty >0
                                        ORDER BY m.date DESC
                                    ");

                                    while ($row = mysqli_fetch_array($sqli)) {
                                        $avail = ($row['leftqty'] !== '' && $row['leftqty'] !== null)
                                               ? $row['leftqty'] : $row['quantity'];
                                        ?>
                                        <option value="<?php echo $row['batchcode']; ?>"
                                            data-pack="<?php echo htmlspecialchars($row['pack']); ?>"
                                            data-qty="<?php echo htmlspecialchars($avail); ?>"
                                            data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                            data-date="<?php echo htmlspecialchars($row['date']); ?>">
                                            <?php echo $row['batchcode']; ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <div class="invalid-tooltip">Please fill the field.</div>
                            </div>

                            <!-- ===== Pack builder ===== -->
                            <div class="col-md-12" id="packBuilderWrap" style="display:none;">
                                <hr />
                                <h5 class="mb-2">Pack Breakdown</h5>

                                <div class="form-row">
                                    <div class="col-md-4">
                                        <label>Pack Size (grams)</label>
                                        <select class="form-control" id="packSizeSelect" name="packsize" required>
                                            <option value="">Please Select</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label>Qty of Packs</label>
                                        <input class="form-control" type="number" min="1" id="packQtyInput"
                                            name="packqty" required />
                                    </div>
                                    <div class="col-md-4">
                                        <label>Weight Used (kg)</label>
                                        <input class="form-control" type="text" id="usedKgDisplay" readonly />
                                    </div>
                                </div>

                                <div class="mt-2">
                                    <strong>Selected Batch Remaining (kg):</strong>
                                    <span id="parentQtyDisplay">0</span>
                                    &nbsp;|&nbsp;
                                    <strong>Left After This Pack (kg):</strong>
                                    <span id="leftQtyDisplay">0</span>
                                </div>

                                <!-- Shortfall block -->
                                <div id="shortfallBlock" class="mt-3 p-3"
                                    style="display:none;background:#fff7ed;border:1px solid #fdba74;border-radius:6px;">
                                    <div style="color:#b45309;font-weight:600;">
                                        Shortfall: need <span id="shortfallNeedKg">0</span> kg
                                        (<span id="shortfallNeedPacks">0</span> packs) more than this batch has.
                                        Pull remaining packs from other batches:
                                    </div>
                                    <div id="shortfallPickers" class="mt-2"></div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-success"
                                            onclick="addPickerRow()">+ Add another batch</button>
                                    </div>
                                    <div id="shortfallSummary" class="mt-2" style="font-weight:600;"></div>
                                    <input type="hidden" id="extraBatchesHidden" name="extra_batches" value="" />
                                </div>
                                <hr />
                            </div>
                            <!-- ===== END ===== -->

                            <div class="col-md-6">
                                <label for="validationTooltip02">Gas Percentage</label>
                                <input class="form-control" id="validationTooltip02" type="text" required="required"
                                    name="gas" />
                                <div class="invalid-tooltip">Please fill the field.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="validationTooltip02">Top Film Batchcode</label>
                                <input class="form-control" id="validationTooltip02" type="text" required="required"
                                    name="packaging" />
                                <div class="invalid-tooltip">Please fill the field.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="validationTooltip02">Bottom Film Batchcode</label>
                                <input class="form-control" id="validationTooltip02" type="text" required="required"
                                    name="botfilm" />
                                <div class="invalid-tooltip">Please fill the field.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="validationTooltip02">Enter Product Batchcode on Packaging</label>
                                <input class="form-control" id="validationTooltip02" type="text" name="packbatch"
                                    required="required" />
                                <div class="invalid-tooltip">Please fill the field.</div>
                            </div>

                            <script language="javascript">
                                function cal(str) {
                                    if (document.getElementById("packing1").value == "Yes") {
                                        $('#img').attr("disabled", false);
                                        $('#img1').attr("disabled", false);
                                    }
                                    else if (document.getElementById("packing1").value == "No") {
                                        $('#img').attr("disabled", true);
                                        $('#img1').attr("disabled", true);
                                    }
                                }
                            </script>

                            <div class="col-md-6">
                                <label for="validationTooltip02">Is Correct packaging film used? (if yes upload
                                    photo)</label>
                                <select class="form-control" id="packing1" required="required" name="packing1"
                                    onchange="return cal(this.value)">
                                    <option value="">Please Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                                <div class="invalid-tooltip">Please fill the field.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="validationTooltip02">Front Photo</label>
                                <input class="form-control" id="img" type="file" name="img" disabled="disabled"
                                    required />
                                <div class="invalid-tooltip">Please fill the field.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="validationTooltip02">Packing Machines</label>
                                <select class="form-control" name="oven" required>
                                    <option>Please Select</option>
                                    <option value="Packing Machines 1">Packing Machines 1</option>
                                    <option value="Packing Machines 2">Packing Machines 2</option>
                                    <option value="Packing Machines 3">Packing Machines 3</option>
                                </select>
                                <div class="invalid-tooltip">Please fill the field.</div>
                            </div>
                        </div>

                        <br />
                        <button class="btn btn-primary" type="submit" name="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Build upfront JSON: same-recipe eligible batches for shortfall pickers
$sameRecipe = [];
$rq = mysqli_query($con, "
    SELECT batchcode, name, quantity, leftqty, date
    FROM tblnewmarination
    WHERE status='Done' AND status1!='Done'
      AND (
            packing != 'done'
            OR leftqty = ''
            OR CAST(leftqty AS DECIMAL(12,3)) > 0
          )
    ORDER BY date ASC, id ASC
");
while ($r = mysqli_fetch_assoc($rq)) {
    $rem = ($r['leftqty'] !== '' && $r['leftqty'] !== null)
         ? (float) $r['leftqty'] : (float) $r['quantity'];
    if ($rem <= 0) continue;
    $sameRecipe[$r['name']][] = [
        'batchcode' => $r['batchcode'],
        'leftkg'    => $rem,
        'date'      => $r['date'],
    ];
}
?>

<!-- ===== JS ===== -->
<script>
var SAME_RECIPE_BATCHES = <?php echo json_encode($sameRecipe); ?>;
var currentParentQty     = 0;
var currentRecipeName    = '';
var currentSelectedBatch = '';
var pickedRows = [];   // [{ batchcode:'...', packs: '', leftkg: 0 }, ...]

function getPackSizeGrams() {
    return parseFloat(document.getElementById('packSizeSelect').value || '0') || 0;
}

function packsToKg(packs) {
    var size = getPackSizeGrams();
    return (packs * size) / 1000.0;
}

function batchMaxPacks(leftkg) {
    var size = getPackSizeGrams();
    if (size <= 0) return 0;
    return Math.floor((parseFloat(leftkg || 0) * 1000) / size + 1e-9);
}

function rowEffectiveKg(row) {
    var enteredKg = packsToKg(parseFloat(row.packs || 0));
    var leftkg = parseFloat(row.leftkg || 0) || 0;
    if (leftkg > 0) {
        return Math.min(enteredKg, leftkg);
    }
    return enteredKg;
}

function rowEffectivePacks(row) {
    var size = getPackSizeGrams();
    var effKg = rowEffectiveKg(row);
    return (size > 0) ? (effKg * 1000 / size) : 0;
}

function packsFromSelectedBatch() {
    var size = getPackSizeGrams();
    if (size <= 0) return 0;
    return Math.floor((currentParentQty * 1000) / size + 1e-9);
}

// How many packs are still needed after selected batch + all already-picked rows
function getStillNeededPacks() {
    var size = getPackSizeGrams();
    var qty  = parseFloat(document.getElementById('packQtyInput').value || '0') || 0;
    if (size <= 0) return 0;

    var basePacks = packsFromSelectedBatch();
    var pickedPacks = 0;
    pickedRows.forEach(function (r) {
        pickedPacks += rowEffectivePacks(r);
    });

    var needPacks = qty - basePacks - pickedPacks;
    return (needPacks > 0.0001) ? Math.ceil(needPacks - 1e-9) : 0;
}

function loadPackSizes(sel) {
    var wrap    = document.getElementById('packBuilderWrap');
    var sizeSel = document.getElementById('packSizeSelect');

    sizeSel.innerHTML = '<option value="">Please Select</option>';
    document.getElementById('packQtyInput').value = '';
    document.getElementById('usedKgDisplay').value = '';
    document.getElementById('shortfallBlock').style.display = 'none';
    document.getElementById('shortfallPickers').innerHTML = '';
    document.getElementById('shortfallSummary').innerText = '';
    pickedRows = [];

    var opt = sel.options[sel.selectedIndex];
    var packStr = opt.getAttribute('data-pack') || '';
    currentParentQty     = parseFloat(opt.getAttribute('data-qty') || '0') || 0;
    currentRecipeName    = opt.getAttribute('data-name') || '';
    currentSelectedBatch = sel.value || '';

    sizeSel.onchange = recalcPreview;
    document.getElementById('packQtyInput').oninput = recalcPreview;

    var packs = packStr.split(';').map(function (s) { return s.trim(); })
                        .filter(function (s) { return s !== ''; });

    if (!sel.value || packs.length === 0) {
        wrap.style.display = 'none';
        return;
    }

    packs.forEach(function (p) {
        var o = document.createElement('option');
        o.value = p;
        o.text = 'Pack ' + p + 'g';
        sizeSel.appendChild(o);
    });

    document.getElementById('parentQtyDisplay').innerText = currentParentQty;
    document.getElementById('leftQtyDisplay').innerText  = currentParentQty;
    wrap.style.display = 'block';
}

function recalcPreview() {
    var size = getPackSizeGrams();
    var qty  = parseFloat(document.getElementById('packQtyInput').value || '0') || 0;
    var used = (size * qty) / 1000;
    document.getElementById('usedKgDisplay').value = used.toFixed(3);
    var left = currentParentQty - used;
    document.getElementById('leftQtyDisplay').innerText = left.toFixed(3);

    var canMakeFromSelected = packsFromSelectedBatch();
    var shortfallPacks = (size > 0) ? (qty - canMakeFromSelected) : 0;

    if (shortfallPacks > 0) {
        var shortfallKg = (shortfallPacks * size) / 1000;

        document.getElementById('shortfallBlock').style.display = 'block';
        document.getElementById('shortfallNeedKg').innerText    = shortfallKg.toFixed(3);
        document.getElementById('shortfallNeedPacks').innerText = Math.round(shortfallPacks);

        pickedRows = [];
        renderPickers(true);
    } else {
        document.getElementById('shortfallBlock').style.display = 'none';
        document.getElementById('shortfallPickers').innerHTML = '';
        document.getElementById('shortfallSummary').innerText = '';
        pickedRows = [];
        updateHiddenExtra();
        var submitBtn = document.querySelector('button[name="submit"]');
        if (submitBtn) submitBtn.disabled = false;
    }
}

function renderPickers(forceEmptyRow, autoFillRowIdx) {
    var size   = getPackSizeGrams();
    var qty    = parseFloat(document.getElementById('packQtyInput').value || '0') || 0;
    var needKg = (size * qty) / 1000;
    var canFromSelected = packsFromSelectedBatch();
    var baseKg = (canFromSelected * size) / 1000;

    var pickedEffKg = 0;
    pickedRows.forEach(function (r) { pickedEffKg += rowEffectiveKg(r); });

    var stillNeededKg    = needKg - baseKg - pickedEffKg;
    var stillNeededPacks = (size > 0 && stillNeededKg > 0.0001)
                         ? Math.ceil((stillNeededKg * 1000 / size) - 1e-9) : 0;

    var box = document.getElementById('shortfallPickers');
    box.innerHTML = '';

    pickedRows.forEach(function (r, idx) {
        box.appendChild(buildPickerRow(idx));
    });

    if (stillNeededKg > 0.0001 || forceEmptyRow) {
        box.appendChild(buildPickerRow(pickedRows.length, true, stillNeededKg, stillNeededPacks));
    }

    updateSummaryAndSubmit();
}

function buildPickerRow(idx, isEmpty, stillNeededKg, stillNeededPacks) {
    var row = pickedRows[idx] || { batchcode: '', packs: '', leftkg: 0 };
    var pool = (SAME_RECIPE_BATCHES[currentRecipeName] || []).filter(function (b) {
        if (b.batchcode === currentSelectedBatch) return false;
        var pickedElsewhere = pickedRows.some(function (r, i) {
            return i !== idx && r.batchcode === b.batchcode;
        });
        return !pickedElsewhere;
    });

    var div = document.createElement('div');
    div.className = 'form-row mb-2 picker-row' + (isEmpty ? ' picker-row-empty' : '');
    div.setAttribute('data-row-idx', idx);

    var opts = '<option value="">Please Select</option>' +
        pool.map(function (b) {
            var selected = (b.batchcode === row.batchcode) ? ' selected' : '';
            return '<option value="' + b.batchcode + '" data-left="' + b.leftkg + '"' + selected + '>' +
                   b.batchcode + ' — ' + b.leftkg.toFixed(3) + ' kg left (' + b.date + ')</option>';
        }).join('');

    var placeholder = 'packs to take';
    if (isEmpty && stillNeededPacks > 0) {
        placeholder = 'need ' + stillNeededPacks + ' packs (' + stillNeededKg.toFixed(3) + ' kg)';
    }

    div.innerHTML =
        '<div class="col-md-5">' +
            '<select class="form-control picker-batch" onchange="onPickBatch(' + idx + ', this.value)">' + opts + '</select>' +
        '</div>' +
        '<div class="col-md-4">' +
            '<input class="form-control picker-packs" type="number" step="1" min="0" placeholder="' + placeholder + '" ' +
            'value="' + (row.packs !== '' ? row.packs : '') + '" oninput="onPickPacks(' + idx + ', this.value)" />' +
        '</div>' +
        '<div class="col-md-3">' +
            '<button type="button" class="btn btn-sm btn-danger" onclick="removePickerRow(' + idx + ')">Remove</button>' +
        '</div>';

    return div;
}

// When a batch is selected in a row -> auto-fill the remaining packs needed (capped by that batch's max packs)
function onPickBatch(idx, value) {
    if (!pickedRows[idx]) pickedRows[idx] = { batchcode: '', packs: '', leftkg: 0 };
    pickedRows[idx].batchcode = value;

    var batchObj = (SAME_RECIPE_BATCHES[currentRecipeName] || []).find(function (b) {
        return b.batchcode === value;
    });
    var leftkg = batchObj ? batchObj.leftkg : 0;
    pickedRows[idx].leftkg = leftkg;

    if (value) {
        // compute remaining packs needed BEFORE this row's own packs
        var size = getPackSizeGrams();
        var qty  = parseFloat(document.getElementById('packQtyInput').value || '0') || 0;
        var basePacks = packsFromSelectedBatch();
        var pickedOtherPacks = 0;
        pickedRows.forEach(function (r, i) {
            if (i !== idx) pickedOtherPacks += rowEffectivePacks(r);
        });
        var remainingNeeded = Math.ceil((qty - basePacks - pickedOtherPacks) - 1e-9);
        if (remainingNeeded < 0) remainingNeeded = 0;

        var maxThisBatch = batchMaxPacks(leftkg);
        var autoFillPacks = Math.min(remainingNeeded, maxThisBatch);

        pickedRows[idx].packs = autoFillPacks > 0 ? autoFillPacks : '';
    }

    // Update DOM in place (preserve other inputs' focus/values)
    var rowEl = document.querySelector('#shortfallPickers .picker-row[data-row-idx="' + idx + '"]');
    if (rowEl) {
        var input = rowEl.querySelector('.picker-packs');
        if (input) input.value = pickedRows[idx].packs;
    }

    refreshDropdownOptions();
    updateSummaryAndSubmit();
    updateHiddenExtra();
}

function refreshDropdownOptions() {
    var rows = document.querySelectorAll('#shortfallPickers .picker-row');
    rows.forEach(function (rowEl) {
        var idx = parseInt(rowEl.getAttribute('data-row-idx'), 10);
        var sel = rowEl.querySelector('.picker-batch');
        if (!sel) return;

        var row = pickedRows[idx] || { batchcode: '', leftkg: 0 };
        var pool = (SAME_RECIPE_BATCHES[currentRecipeName] || []).filter(function (b) {
            if (b.batchcode === currentSelectedBatch) return false;
            var pickedElsewhere = pickedRows.some(function (r, i) {
                return i !== idx && r.batchcode === b.batchcode;
            });
            return !pickedElsewhere;
        });

        var opts = '<option value="">Please Select</option>' +
            pool.map(function (b) {
                var selected = (b.batchcode === row.batchcode) ? ' selected' : '';
                return '<option value="' + b.batchcode + '" data-left="' + b.leftkg + '"' + selected + '>' +
                       b.batchcode + ' — ' + b.leftkg.toFixed(3) + ' kg left (' + b.date + ')</option>';
            }).join('');

        sel.innerHTML = opts;
    });
}

function onPickPacks(idx, value) {
    if (!pickedRows[idx]) pickedRows[idx] = { batchcode: '', packs: '', leftkg: 0 };
    pickedRows[idx].packs = value;

    updateSummaryAndSubmit();
    updateHiddenExtra();
}

function updateSummaryAndSubmit() {
    var size   = getPackSizeGrams();
    var qty    = parseFloat(document.getElementById('packQtyInput').value || '0') || 0;
    var needKg = (size * qty) / 1000;
    var canFromSelected = packsFromSelectedBatch();
    var baseKg = (canFromSelected * size) / 1000;

    var pickedEffKg = 0;
    pickedRows.forEach(function (r) { pickedEffKg += rowEffectiveKg(r); });

    var stillNeededKg    = needKg - baseKg - pickedEffKg;
    var stillNeededPacks = (size > 0 && stillNeededKg > 0.0001)
                         ? Math.ceil((stillNeededKg * 1000 / size) - 1e-9) : 0;

    var summaryEl = document.getElementById('shortfallSummary');
    if (pickedRows.length > 0) {
        var parts = [currentSelectedBatch + ' (' + baseKg.toFixed(3) + ' kg / ' + canFromSelected + ' packs)'];
        pickedRows.forEach(function (r) {
            if (!r.batchcode) return;
            var enteredPacks = parseFloat(r.packs || 0);
            var effKg        = rowEffectiveKg(r);
            var effPacks     = Math.round(rowEffectivePacks(r));
            var leftkg       = parseFloat(r.leftkg || 0) || 0;
            var capped       = (leftkg > 0 && packsToKg(enteredPacks) > leftkg + 0.0001);
            var txt = r.batchcode + ' (' + effKg.toFixed(3) + ' kg / ' + effPacks + ' packs';
            if (capped) {
                txt += ' [capped from ' + enteredPacks + ' packs — batch only has ' + leftkg.toFixed(3) + ' kg]';
            }
            txt += ')';
            parts.push(txt);
        });
        var totalEffKg = baseKg + pickedEffKg;
        summaryEl.innerText = 'Effective total: ' + totalEffKg.toFixed(3) + ' kg / need ' +
                              needKg.toFixed(3) + ' kg = ' + parts.join(' + ') +
                              (stillNeededKg > 0.0001
                                ? '  ❌ still short ' + stillNeededKg.toFixed(3) + ' kg (' + stillNeededPacks + ' packs) — add another batch'
                                : '  ✅');
        summaryEl.style.color = (stillNeededKg > 0.0001) ? '#b91c1c' : '#15803d';
    } else {
        summaryEl.innerText = '';
    }

    var submitBtn = document.querySelector('button[name="submit"]');
    if (submitBtn) submitBtn.disabled = (stillNeededKg > 0.0001);

    var emptyInput = document.querySelector('.picker-row-empty .picker-packs');
    if (emptyInput) {
        if (stillNeededPacks > 0) {
            emptyInput.placeholder = 'need ' + stillNeededPacks + ' packs (' + stillNeededKg.toFixed(3) + ' kg)';
        } else {
            emptyInput.placeholder = 'packs to take';
        }
    }
}

// When adding a new row, pre-fill with remaining packs (capped by batch once picked)
function addPickerRow() {
    pickedRows.push({ batchcode: '', packs: '', leftkg: 0 });
    renderPickers(true);

    // Auto-fill the new empty row's packs input with remaining packs needed
    var stillPacks = getStillNeededPacks();
    var newIdx = pickedRows.length - 1;
    var rowEl = document.querySelector('#shortfallPickers .picker-row[data-row-idx="' + newIdx + '"]');
    if (rowEl && stillPacks > 0) {
        pickedRows[newIdx].packs = stillPacks;
        var input = rowEl.querySelector('.picker-packs');
        if (input) input.value = stillPacks;
        updateSummaryAndSubmit();
        updateHiddenExtra();
    }
}

function removePickerRow(idx) {
    pickedRows.splice(idx, 1);
    renderPickers(false);
}

function updateHiddenExtra() {
    var str = pickedRows
        .filter(function (r) { return r.batchcode && parseFloat(r.packs || 0) > 0; })
        .map(function (r) {
            var effPacks = Math.round(rowEffectivePacks(r) * 1000) / 1000;
            return r.batchcode + ':' + effPacks;
        })
        .join(',');
    document.getElementById('extraBatchesHidden').value = str;
}
</script>

<?php
if (isset($_POST['submit'])) {
    $rand = rand(10, 1000);
    $date = $_POST['date'];
    $product  = $_POST['product'];
    $gas      = $_POST['gas'];
    $packing  = $_POST['packaging'];
    $labeling = isset($_POST['labeling']) ? $_POST['labeling'] : '';
    $oven     = $_POST['oven'];
    $botfilm  = $_POST['botfilm'];
    $packbatch = $_POST['packbatch'];

    $img = $_FILES['img']['name'];
    if ($img != "") {
        $img = $rand . $_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], "newrecipe/img/" . $img);
    }

    $user = $_SESSION['user'];
    $productEsc = mysqli_real_escape_string($con, $product);

    // ---- Inputs
    $size   = isset($_POST['packsize']) ? (float) $_POST['packsize'] : 0;
    $qty    = isset($_POST['packqty'])  ? (float) $_POST['packqty']  : 0;
    $needKg = ($size * $qty) / 1000.0;

    if ($size <= 0 || $qty <= 0) {
        echo "<script>alert('Please choose a pack size and qty.');history.back();</script>";
        exit;
    }

    // ---- Selected batch info
    $selRes = mysqli_query($con, "SELECT name, quantity, leftqty FROM tblnewmarination WHERE batchcode = '$productEsc' LIMIT 1");
    $selRow = mysqli_fetch_assoc($selRes);
    if (!$selRow) {
        echo "<script>alert('Selected batch not found.');history.back();</script>";
        exit;
    }
    $recipeName = $selRow['name'];
    $recipeEsc  = mysqli_real_escape_string($con, $recipeName);
    $selRemaining = ($selRow['leftqty'] !== '' && $selRow['leftqty'] !== null)
                  ? (float) $selRow['leftqty'] : (float) $selRow['quantity'];

    // ---- Parse manually-picked extras: "BATCH1:50,BATCH2:20" (packs)
    $extraInput = isset($_POST['extra_batches']) ? $_POST['extra_batches'] : '';
    $extras = [];
    $seen = [$product => true];
    if ($extraInput !== '') {
        foreach (explode(',', $extraInput) as $pair) {
            $parts = explode(':', $pair);
            if (count($parts) < 2) continue;
            $bc    = trim($parts[0]);
            $packs = (float) $parts[1];
            if ($bc === '' || $packs <= 0) continue;
            if (isset($seen[$bc])) continue;
            $seen[$bc] = true;
            $extras[] = ['batchcode' => $bc, 'packs' => $packs];
        }
    }

    // ---- Build queue: selected first, then extras in pick order
    $queue = [];
    $queue[] = ['batchcode' => $product, 'remaining' => $selRemaining, 'capKg' => null];

    foreach ($extras as $ex) {
        $bcEsc = mysqli_real_escape_string($con, $ex['batchcode']);
        $rr = mysqli_query($con, "
            SELECT quantity, leftqty, name
            FROM tblnewmarination
            WHERE batchcode = '$bcEsc' AND name = '$recipeEsc'
              AND status='Done' AND status1!='Done'
            LIMIT 1
        ");
        if ($r = mysqli_fetch_assoc($rr)) {
            $rem = ($r['leftqty'] !== '' && $r['leftqty'] !== null)
                 ? (float) $r['leftqty'] : (float) $r['quantity'];
            if ($rem > 0) {
                $capKg = ($ex['packs'] * $size) / 1000.0;
                $queue[] = ['batchcode' => $ex['batchcode'], 'remaining' => $rem, 'capKg' => $capKg];
            }
        }
    }

    // ---- Check total effective availability (capped per batch)
    $totalEffAvail = 0;
    foreach ($queue as $q) {
        $cap = $q['remaining'];
        if ($q['capKg'] !== null) {
            $cap = min($cap, $q['capKg']);
        }
        $totalEffAvail += $cap;
    }

    if ($totalEffAvail + 0.0001 < $needKg) {
        $shortKg = $needKg - $totalEffAvail;
        $shortPacks = ($size > 0) ? ceil($shortKg * 1000 / $size) : 0;
        $msg = "Not enough effective stock selected. Need " . round($needKg, 3) .
               " kg, only " . round($totalEffAvail, 3) . " kg covered. Short by " .
               round($shortKg, 3) . " kg (" . $shortPacks . " packs). Add another batch.";
        echo "<script>alert('" . addslashes($msg) . "');history.back();</script>";
        exit;
    }

    // ---- Allocate needKg across queue (per-batch capped)
    $remainingNeed = $needKg;
    $sources = [];

    foreach ($queue as $q) {
        if ($remainingNeed <= 0.0000001) break;
        if ($q['remaining'] <= 0) continue;

        $cap = $q['remaining'];
        if ($q['capKg'] !== null) {
            $cap = min($cap, $q['capKg']);
        }
        $takeKg = min($cap, $remainingNeed);
        if ($takeKg <= 0) continue;

        $sources[] = ['batchcode' => $q['batchcode'], 'takeKg' => $takeKg];
        $remainingNeed -= $takeKg;
    }

    if ($remainingNeed > 0.0001) {
        echo "<script>alert('Allocation failed. Add another batch.');history.back();</script>";
        exit;
    }

    // ---- Next sub-batch for primary parent
    $subRes = mysqli_query($con, "SELECT COUNT(*) AS c FROM tblnewpacking WHERE parentbatch = '$productEsc'");
    $subCount = 0;
    if ($subRow = mysqli_fetch_assoc($subRes)) { $subCount = (int) $subRow['c']; }
    $subCount++;
    $subbatch = $product . '/' . $subCount;

    $parentQtyOrig = (float) $selRow['quantity'];
    $primaryTake   = 0;
    foreach ($sources as $s) {
        if ($s['batchcode'] === $product) { $primaryTake = $s['takeKg']; break; }
    }
    $primaryLeftAfter = $selRemaining - $primaryTake;

    // ---- Insert ONE tblnewpacking row
    $subEsc    = mysqli_real_escape_string($con, $subbatch);
    $sizeEsc   = mysqli_real_escape_string($con, (string)$size);
    $qtyEsc    = mysqli_real_escape_string($con, (string)$qty);
    $usedEsc   = mysqli_real_escape_string($con, (string)round($needKg, 3));
    $parentEsc = mysqli_real_escape_string($con, (string)$parentQtyOrig);
    $leftEsc   = mysqli_real_escape_string($con, (string)round($primaryLeftAfter, 3));

    mysqli_query($con, "INSERT INTO tblnewpacking
        (datetime, productbatch, subbatch, parentbatch, parentqty, packsize, packqty, usedkg, leftqty,
         packfilm, gas, img, botfilm, user, tray, `packbatch`)
        VALUES (
            '$date', '$subEsc', '$subEsc', '$productEsc', '$parentEsc', '$sizeEsc', '$qtyEsc', '$usedEsc', '$leftEsc',
            '$packing', '$gas', '$img', '$botfilm', '$user', '$oven', '$packbatch'
        )");

    $packingId = mysqli_insert_id($con);

    // ---- Insert one tblpacking_sources row per batch consumed + update tblnewmarination.leftqty
    foreach ($sources as $s) {
        $bcEsc  = mysqli_real_escape_string($con, $s['batchcode']);
        $takeKg = (float) $s['takeKg'];

        $rr = mysqli_query($con, "SELECT quantity, leftqty FROM tblnewmarination WHERE batchcode = '$bcEsc' LIMIT 1");
        $curRem = 0;
        if ($r = mysqli_fetch_assoc($rr)) {
            $curRem = ($r['leftqty'] !== '' && $r['leftqty'] !== null)
                    ? (float) $r['leftqty'] : (float) $r['quantity'];
        }
        
        $newLeft    = $curRem - $takeKg;
        $portionQty = ($size > 0) ? ($takeKg * 1000 / $size) : 0;

        $takeEsc    = mysqli_real_escape_string($con, (string)round($takeKg, 3));
        $portionEsc = mysqli_real_escape_string($con, (string)round($portionQty, 3));
        $newLeftEsc = mysqli_real_escape_string($con, (string)round($newLeft, 3));

        mysqli_query($con, "INSERT INTO tblpacking_sources
            (packing_id, parentbatch, usedkg, packqty_portion, leftqty_after)
            VALUES ($packingId, '$bcEsc', '$takeEsc', '$portionEsc', '$newLeftEsc')");

        mysqli_query($con, "UPDATE tblnewmarination
                            SET leftqty = '$newLeftEsc', packing = 'done'
                            WHERE batchcode = '$bcEsc'");
    }

    ?>
    <script language="javascript">
        window.open('admin.php?id=newpacking', '_self');
    </script>
    <?php
}
?>