@extends('admin.layout.app')
@section('title')
Purchase | POS
@endsection
@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/css/bootstrap-switch-button.min.css"
        rel="stylesheet">
    <style>
        .popular_but {
            color: #ffffff;
            background-color: rgb(228 125 193 / 76%);
        }
    </style>
@endsection
@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>Purchase Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                <li class="breadcrumb-item active">Purchase Management</li>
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
                                <h5 class="card-title">Purchase List</h5>
                                <div class="top-hd-box-right">
                                    <div class="top-hd-btns">
                                        <a href="#" onclick="purchaseAddForm(1)" class="btn btn-primary">Add
                                            Purchase</a>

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
                                    <table id="purchaseTable" class="table table-bordered dt-responsive  nowrap w-100">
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
    @include('admin.purchase.modal')
    <!-- End Page-content -->
@endsection


@section('js')
    @include('admin.purchase.js.datatable')
    @include('admin.purchase.js.script')
@endsection
