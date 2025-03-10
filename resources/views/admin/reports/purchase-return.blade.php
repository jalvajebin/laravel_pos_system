<div id="tab4" class="tab-content">
    <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Purchase Return </h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Purchase Return </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="top-hd-box mb-3">
                        <h5 class="card-title">Purchase Return List</h5>
                        <div class="top-hd-box-right">
                            <a href="{{ url('/export-purchase-return') }}" id="exportPurchaseReturnBtn" class="btn btn-success add-cntry">EXCEL
                            </a>
                            <select class="form-control" id="purchaseReturnFilter" class="form-control w-25 me-2">
                                <option value="">All</option>
                                <option value="PAID">Paid</option>
                                <option value="UNPAID">Unpaid</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 tbl-res">
                            <table id="purchaseReturnTable" class="table table-bordered mb-3 dt-responsive  nowrap w-100 ">
                                <thead>
                                    <tr>
                                        <th scope="col" width="10px" style="text-align: left; ">No</th>
                                        <th scope="col" width="40px;">supplier</th>
                                        <th scope="col" width="50px;">Payment Status</th>
                                        <th scope="col" width="20px;">Payment Type</th>
                                        <th scope="col" width="10px;">Created At</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
