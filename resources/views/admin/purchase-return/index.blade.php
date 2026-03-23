@extends('admin.layout.app')
@section('title')
    Veuz-Pos | Sales-Management
@endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .product-list {
        display: none;
        list-style: none;
        padding-left: 3px;
        border: 1px solid #ced4da;
    }

    .product-list li {
        padding: 5px 10px;
    }

    .product-list li:hover {
        background-color: #556ee6;
        color: #fff
    }
</style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>Purchase Return Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                <li class="breadcrumb-item active">Purchase Return Management</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card top-hd-box-border">
                        <div class="card-body">
                            <div class="top-hd-box">
                                <h5 class="card-title">Purchase Return List</h5>
                                <div class="top-hd-box-right">
                                    <div class="top-hd-btns">
                                        <a href="#" onclick="purchaseReturnAddForm(1)" class="btn btn-primary">Add
                                            Purchase Return</a>

                                    </div>

                                </div>

                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="tab-content text-muted">
                <div class="tab-pane active" id="tbl1" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <table id="purchaseReturnTable" class="table table-bordered dt-responsive  nowrap w-100">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col" width="10px;">No</th>
                                                <th scope="col" width="40px;">Reference Number</th>
                                                <th scope="col" width="40px;">Supplier</th>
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
    </div>
    @include('admin.purchase-return.modal')
    <!-- End Page-content -->
@endsection


@section('js')
    @include('admin.purchase-return.js.datatable')
    @include('admin.purchase-return.js.script')
@endsection
