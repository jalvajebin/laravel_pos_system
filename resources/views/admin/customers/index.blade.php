@extends('admin.layout.app')
@section('title')
App-Customer | Flyoverind
@endsection
@section('css')
<style>

</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Customer Management</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active"><a href="{{ route('customer.index') }}">Customer List</a>
                            </li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->
        <!-- end row -->
        <div class="row university_list">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body border-bottom">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 card-title flex-grow-1">Customer List</h5>
                        </div>
                    </div>
                </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-3 align-middle nowrap" id="customerTable">
                                            <thead style="background-color:#d3dae4;">
                                                <tr>
                                                    <th scope="col">No</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Email Address</th>
                                                    <th scope="col">Phone Number</th>
                                                    <th scope="col">Preferred Course</th>
                                                    <th scope="col">Highest Qualification</th>
                                                    <th scope="col">Country</th>
                                                    <th scope="col">Created At</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    <!--end row-->
                                </div>
                            </div><!--end card-->
                        </div>
                    </div>
                </div>
                <!-- end card -->
            </div>



        </div>
        {{-- <div class="row university_form d-none">
                @include('admin.university.adduniversity')
            </div> --}}
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->
@endsection


@section('js')
@include('admin.customers.js.datatable')
@include('admin.customers.js.script')
@endsection