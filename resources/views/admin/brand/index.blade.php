@extends('admin.layout.app')
@section('title')
    Veuz-Pos | Brands
@endsection
@section('css')
    <style>

    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>Brands</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                <li class="breadcrumb-item active">Brands</li>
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
                                <h5 class="card-title">Brands</h5>
                                <div class="top-hd-box-right">
                                    <div class="top-hd-btns">
                                        <a href="#" onclick="brandAddForm(1)" class="btn btn-primary">Add Brand</a>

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
                                    <table id="unitTable" class="table table-bordered dt-responsive  nowrap w-100">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col" width="10px;">No</th>
                                                <th scope="col" width="40px;">Name</th>
                                                <th scope="col" width="50px;">Short Name</th>
                                                <th scope="col" width="20px;">Updated By</th>
                                                <th scope="col" width="30px;">Created At</th>
                                                <th scope="col" width="10px;">Status</th>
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
    @include('admin.brand.addmodal')
    <!-- End Page-content -->
@endsection


@section('js')
    @include('admin.brand.js.datatable')
    @include('admin.brand.js.script')
@endsection
