@extends('admin.layout.app')
@section('title')
    {{ 'University Management | Flyoverind' }}
@endsection
@section('css')
    <style>
        .popular_but {
            color: #ffffff;
            background-color: rgb(228 125 193 / 76%);
        }

        .switch-group.btn.btn-primary {
            width: 65.4688px !important;
        }

        .select2-container .select2-selection--single {
            height: 37px !important;
        }

        .select2-container .select2-selection--multiple {
            min-height: 37px !important;
        }

        .switch-on {

            right: 47%;

        }
    
    </style>
@endsection
@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="un_heading">University Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active"><a href="{{ route('university.index') }}">University
                                        Management</a></li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>

            <div class="row un_heading_tab">
                <div class="col-lg-12">
                    <div class="card top-hd-box-border">
                        <div class="card-body">
                            <div class="top-hd-box">
                                <h5 class="card-title">University List</h5>
                                <div class="top-hd-box-right">
                                    {{-- <p class="text-muted mb-0">Showing <b>1</b> to <b>12</b> of <b>45</b> entries</p> --}}
                                    <div class="top-hd-btns">
                                        <div class="input-group d-none" id="timepicker-input-group1">
                                            <form action="{{ route('university.index') }}" style="display: flex;"
                                                method="GET">
                                                <input type="search" name="search" class="form-control" id="searchInput"
                                                    placeholder="Search for ...">

                                                <a type="button" onclick="myFunction()"> <span class="input-group-text"><i
                                                            class="mdi mdi-magnify"></i></span></a>
                                            </form>
                                        </div>
                                        {{-- <div class="dropdown filter-dropdown">
                                        <button class="btn btn-soft-primary" type="button" id="dropdownMenuButton13" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bx bx-filter-alt"></i>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton13">
                                            <li><a class="dropdown-item" href="#">filter 1</a>
                                            </li>
                                            <li><a class="dropdown-item" href="#">filter 2</a>
                                            </li>
                                        </ul>
                                    </div> --}}
                                        @can('university-management-add')
                                            <a href="#" onclick="addUniversityForm(1)"
                                                class="btn btn-primary add-cntry">Add New
                                                University</a>
                                        @endcan
                                        <ul class="nav nav-tabs nav-tabs-custom nav-justified grid-tab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active" data-bs-toggle="tab" href="#tbl1"
                                                    onclick="tabl1()" role="tab" aria-selected="true">
                                                    <span class="bx bx-table"></span>
                                                </a>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" data-bs-toggle="tab" href="#grid1" role="tab"
                                                    onclick="grid1()" aria-selected="false" tabindex="-1">
                                                    <span class="bx bxs-grid-alt"></span>
                                                </a>
                                            </li>

                                        </ul>
                                    </div>

                                </div>

                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="tab-content text-muted university_list">
                <div class="tab-pane active" id="tbl1" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <table id="universityTable"
                                        class="table table-bordered dt-responsive  nowrap w-100 mb-3">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col" width="10px">No</th>
                                                <th scope="col">University Name</th>
                                                <th scope="col">Location</th>
                                                <th scope="col">Established Year</th>
                                                <th scope="col">Banner Image</th>
                                                <th scope="col">Posted Date</th>
                                                <th scope="col">Created By</th>
                                                <th scope="col"> Updated By</th>
                                                @can('university-management-modify')
                                                    <th scope="col">Status</th>
                                                @endcan
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                @include('admin.university.grid_view')
            </div>
            <div class="row university_form d-none">
                @include('admin.university.adduniversity')
            </div>

        </div>
    </div>


    <!-- End Page-content -->
@endsection


@section('js')
    @include('admin.university.js.datatable')
    @include('admin.university.js.script')
@endsection
