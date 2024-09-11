@extends('admin.layout.app')
@section('title')
    Accommodation | Flyoverind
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
                        <h4>Accommodation Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                <li class="breadcrumb-item active">Accommodation Management</li>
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
                                <h5 class="card-title">Accommodation List</h5>
                                <div class="top-hd-box-right">
                                    <div class="top-hd-btns">
                                        @can('university-management-add')
                                            <a href="#" onclick="addAccommodationForm(1)" class="btn btn-primary">Add
                                                Accommodation</a>
                                        @endcan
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
                                    <table id="accoTable" class="table table-bordered dt-responsive  nowrap w-100">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col" width="10px;">No</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Univesity</th>
                                                <th scope="col" width="20px;">Created By</th>
                                                <th scope="col" width="20px;">Updated By</th>
                                                @can('university-management-modify')
                                                    <th scope="col" width="10px;">Status</th>
                                                @endcan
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
    @include('admin.accommodation.addmodal')
    <!-- End Page-content -->
@endsection


@section('js')
    @include('admin.accommodation.js.datatable')
    @include('admin.accommodation.js.script')
@endsection
