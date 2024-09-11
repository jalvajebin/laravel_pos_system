@extends('admin.layout.app')
@section('title')
    {{ 'Refer & Earn Management | Flyoverind' }}
@endsection
@section('css')
    <style>
        .form-select option {
            color: var(--bs-gray-700);
            background-color: var(--bs-custom-white);
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>Refer & Earn Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">Refer & Earn Management</li>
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
                                <h5 class="card-title">Refer's List</h5>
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
                                    <table id="referTable" class="table table-bordered dt-responsive  nowrap w-100 mb-3">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">User Name</th>
                                                <th scope="col">Phone Number</th>
                                                <th scope="col">Referrel Code</th>
                                                <th scope="col">Created At</th>
                                                {{-- <th scope="col">Status</th> --}}
                                                <th scope="col">Action</th>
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
@endsection


@section('js')
    @include('admin.refer.js.datatable')
    @include('admin.refer.js.script')
@endsection
