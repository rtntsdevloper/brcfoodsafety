<style>
.pl-card { background: #fff; border: 0; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,.08); }
.pl-card .pl-title { font-size: 19px; margin-bottom: 4px; }
.pl-card .pl-sub { font-size: 13px; color: #555; }
.pl-card .btn-add { background: #f03e3e; border-color: #f03e3e; color: #fff; font-size: 13px; }
.pl-card .btn-back { background: #28a745; border-color: #28a745; color: #fff; font-size: 13px; }
#logTable thead th { font-size: 13px; font-weight: 700; vertical-align: middle; }
#logTable td { font-size: 13px; vertical-align: middle; }
.batch-badge { background: #e7f1ff; color: #0056b3; font-weight: 600; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
.tag-view { display: inline-block; background: #007bff; color: #fff !important; font-size: 11px; font-weight: 600; padding: 3px 14px; border-radius: 4px; text-decoration: none; }
.tag-view:hover { background: #0056b3; }
</style>

<div class="container-fluid py-3">
    <div class="card pl-card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="pl-title">Mixing Log</h5>
                    <div class="pl-sub">List of mixing log batches</div>
                </div>
                <div>
                    <a href="admin.php?id=mix_logadd" class="btn btn-sm btn-add mr-1">Add New</a>
                    <a href="javascript:history.back()" class="btn btn-sm btn-back">Go Back</a>
                </div>
            </div>

            <div class="table-responsive">
                <table id="zero_configuration_table"  class="table table-bordered table-striped" style="width:100%;">
                    <thead>
                        <tr>
                            <th style="width:60px;">S No</th>
                            <th>Product Batch</th>
                            <th>Product Name</th>
                            <th>Batch Qty</th>
                            <th>Date</th>
                            <th style="width:80px;">View</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- one row per mixing log record -->
                        <tr>
                            <td>1</td>
                            <td><span class="batch-badge">B-20261204-01</span></td>
                            <td>Oat Milk Jelly Recipe (1 kg)</td>
                            <td>4999</td>
                            <td>04-12-2026</td>
                            <td><a href="#" class="tag-view">View</a></td>
                        </tr>
                       
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

