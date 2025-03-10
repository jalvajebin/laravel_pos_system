<div id="tab1" class="tab-content">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4>Sales </h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Sales </li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="top-hd-box mb-3">
                        <h5 class="card-title">Sale List</h5>
                        <div class="top-hd-box-right">
                            <a href="{{ url('/export-sales') }}" id ="exportSalesBtn" class="btn btn-success add-cntry">EXCEL
                            </a>
                            <select id="paymentStatusFilter" class="form-control w-25 me-2">
                                <option value="">All</option>
                                <option value="PAID">Paid</option>
                                <option value="UNPAID">Unpaid</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 tbl-res">
                            <table id="saleTable" class="table table-bordered dt-responsive  nowrap w-100">
                                <thead style="background-color:#d3dae4;">
                                    <tr>
                                        <th scope="col" width="10px;">No</th>
                                        <th scope="col" width="40px;">Customer</th>
                                        <th scope="col" width="50px;">Payment Status</th>
                                        <th scope="col" width="20px;">Payment Type</th>
                                        <th scope="col" width="10px;">Created At</th>
                                        <th scope="col" width="10px;">Action</th>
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

