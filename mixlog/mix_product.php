<style>
    .pl-card {
        background: #fff;
        border: 0;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, .08);
    }

    .pl-card .pl-title {
        font-size: 19px;
        margin-bottom: 4px;
    }

    .pl-card .pl-sub {
        font-size: 13px;
        color: #555;
    }

    .pl-card .btn-add {
        background: #f03e3e;
        border-color: #f03e3e;
        color: #fff;
        font-size: 13px;
    }

    .pl-card .btn-back {
        background: #28a745;
        border-color: #28a745;
        color: #fff;
        font-size: 13px;
    }

    #productTable thead th {
        font-size: 13px;
        font-weight: 700;
        vertical-align: middle;
    }

    #productTable td {
        font-size: 13px;
        vertical-align: top;
    }

    .tag-edit,
    .tag-delete {
        display: block;
        width: 52px;
        text-align: center;
        color: #fff !important;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 0;
        border-radius: 4px;
        margin-bottom: 3px;
        text-decoration: none;
    }

    .tag-edit {
        background: #1f3a7a;
    }

    .tag-delete {
        background: #f03e3e;
    }
</style>

<div class="container-fluid py-3">
    <div class="card pl-card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="pl-title">Mixing Log Products</h5>
                    <div class="pl-sub">List of products</div>
                </div>
                <div>
                    <a href="admin.php?id=mix_productadd" class="btn btn-sm btn-add mr-1">Add New</a>
                    <a href="admin.php?id=amgmt" class="btn btn-sm btn-back">Go Back</a>
                </div>
            </div>

            <div class="table-responsive">
                <table id="zero_configuration_table" class="table table-bordered table-striped" style="width:100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Code</th>
                            <th>Batch Size(Kg)</th>
                            <th>Edit/ Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $productn = mysqli_query($con, "SELECT * FROM `mixlg_product` WHERE status ='Active' order by id desc");
                        $snx = 0;
                        foreach ($productn as $productd) {
                            $snx++;
                        ?>
                            <tr>
                                <td><?= $snx ?></td>
                                <td><?= $productd['pname'] ?></td>
                                <td><?= $productd['pcode'] ?></td>
                                <td><?php

                                    if (!empty($productd['batchsize'])) {
                                        echo $productd['batchsize'] . "Kg";
                                    } ?></td>
                                <td>
                                    <a href="admin.php?id=mix_productedit&pid=<?= $productd['id'] ?>" class="tag-edit">Edit</a>
                                    <!-- <a href="#" class="tag-delete" onclick="return confirm('Delete this product?');">Delete</a> -->
                                </td>
                            </tr>
                        <?php
                        }

                        ?>


                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>