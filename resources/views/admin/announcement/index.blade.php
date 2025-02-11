@extends('admin.layout.app')
@section('title')
    {{ 'Announcements | Flyoverind' }}
@endsection
@section('css')
    <style>
        .form-select option {
            color: var(--bs-gray-700);
            background-color: var(--bs-custom-white);
        }

        .switch.btn.btn-primary {
            width: 65.4688px !important;
        }

        .select2-container .select2-selection--single {
            height: 37px !important;
        }

        .select2-container .select2-selection--multiple {
            min-height: 37px !important;
        }

        .select2-container--default .select2-results__option[aria-disabled="true"] {
            opacity: 0.3;
            pointer-events: none;
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>Announcement Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">Announcement Management</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>


            <div class="row ann_list">
                <div class="col-lg-12">
                    <div class="card top-hd-box-border">
                        <div class="card-body">
                            <div class="top-hd-box">
                                <h5 class="card-title">Announcement Lists</h5>
                                {{-- @can('announcement-add') --}}
                                    <a href="#" onclick="AddAccForm(1)" class="btn btn-primary add-cntry">Add
                                        Announcement</a>
                                {{-- @endcan --}}
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="tab-content text-muted ann_list">
                <div class="tab-pane active" id="tbl1" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <table id="announceTable" class="table table-bordered dt-responsive  nowrap w-100 mb-3">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Title</th>
                                                <th scope="col">Description</th>
                                                <th scope="col">User Name</th>
                                                <th scope="col">Created By</th>
                                                <th scope="col">Created At</th>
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
            <div class="row ann_form d-none">
                @include('admin.announcement.add')
            </div>
        </div>
    </div>
@endsection


@section('js')
    @include('admin.announcement.js.datatable')
    @include('admin.announcement.js.script')
@endsection
