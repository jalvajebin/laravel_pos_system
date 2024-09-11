@extends('admin.layout.app')
@section('title')
    App-Banner | Flyoverind
@endsection
@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>App Banner</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">App Banner</li>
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
                                <h5 class="card-title">Banner List</h5>
                                <div class="top-hd-box-right">
                                    @can('App-Banner-add')
                                    <div class="top-hd-btns">
                                        <a href="#" onclick="addBannerForm(1)" class="btn btn-primary">Add Banner</a>
                                    </div>
                                    @endcan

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
                                    <table id="myTable" class="table table-bordered dt-responsive  nowrap w-100 mb-3">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col" width="30px">No</th>
                                                {{-- <th scope="col">Title</th> --}}
                                                <th style="text-align: left;" scope="col">Banner</th>
                                                @can('App-Banner-modify')
                                                    <th scope="col">Status</th>
                                                @endcan
                                                <th scope="col">Created By</th>
                                                <th scope="col">Updated By</th>
                                                @if (auth()->user()->can('App-Banner-modify') || auth()->user()->can('App-Banner-delete'))
                                                    <th scope="col">Action</th>
                                                @endcan
                                        </tr>
                                    </thead>
                                    <tbody class="banner-result">
                                        @include('admin.banner.banner-result')
                                    </tbody>

                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@include('admin.banner.addbannermodal')
<!-- End Page-content -->
@endsection


@section('js')
<script>
    $(document).ready(function() {
        $('#myTable').DataTable({
            dom: "Brltip",
        });

    });
</script>
{{-- @include('admin.banner.js.datatable') --}}
@include('admin.banner.js.script')
@endsection
