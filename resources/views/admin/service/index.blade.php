@extends('admin.layout.app')
@section('title')
{{ 'Service Management | Flyoverind' }}
@endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .costum-pagination .pagination {
        -webkit-box-pack: center !important;
        -ms-flex-pack: center !important;
        justify-content: center !important;
    }

    .costum-pagination .pagination .page-link {
        border-radius: 30px !important;
        margin: 0 3px !important;
        border: none;
        width: 32px;
        height: 32px;
        padding: 0;
        text-align: center;
        line-height: 32px;
    }

    .service_image {
        height: 250px;
        object-fit: cover;
    }

    .align-items {
        align-items: top !important;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- start page title -->

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4>Service Management</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Service Management</li>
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
                            <h5 class="card-title">Service List</h5>
                            <div class="top-hd-btns">
                                <div class="top-hd-box-right">
                                    <div class="input-group" id="timepicker-input-group1" style="display: none;">
                                        <input type="search" class="form-control search-value" id="searchInput" placeholder="Search for ...">
                                        <a href="#" class="search-service-result"> <span class="input-group-text"><i class="mdi mdi-magnify"></i></span></a>
                                    </div>
                                    @can('service-management-add')
                                    <div class="flex-shrink-0">
                                        <a href="{{ url('/service/add-service') }}" class="btn btn-primary" id="create-service-modal">Add New Service</a>
                                    </div>
                                    @endcan
                                    <ul class="nav nav-tabs nav-tabs-custom nav-justified grid-tab" role="tablist">
                                        <li class="nav-item" role="presentation" id="list-view">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#tbl1" role="tab" aria-selected="true">
                                                <span class="bx bx-table"></span>
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation" id="grid-view">
                                            <a class="nav-link" data-bs-toggle="tab" href="#grid1" role="tab" aria-selected="false" tabindex="-1">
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
            <!-- end page title -->
            <!-- end row -->

            <div class="tab-content text-muted">
                <div class="tab-pane active" id="tbl1" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table mb-3 table-bordered align-middle nowrap" id="myTable-service">
                                            <thead style="background-color:#d3dae4;">
                                                <tr>
                                                    <th scope="col" width="10px" style="text-align:left;">No</th>
                                                    <th scope="col">ServiceName</th>
                                                    <!-- <th scope="col">Country</th> -->
                                                    <th scope="col">Email</th>
                                                    <th scope="col">Image</th>
                                                    @can('service-management-modify')
                                                    <th scope="col" width="10px">Status</th>
                                                    @endcan
                                                    <th scope="col" width="20px" style="background-color:#d3dae4;">
                                                        Created By</th>
                                                    <th scope="col" width="20px" style="background-color:#d3dae4;">
                                                        Updated By</th>
                                                    @if (auth()->user()->can('service-management-modify') || auth()->user()->can('service-management-delete'))
                                                    <th scope="col" width="10px">Action</th>
                                                    @endcan
                                                </tr>
                                            </thead>
                                            <tbody class="serviceHtml-result">
                                                @include('admin.service.service-result')
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane" id="grid1" role="tabpanel">
                    <div class="row g-3 service-list-div serviceGrid-result">
                        @include('admin.service.service-grid')
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
    @endsection


    @section('js')
    <script>
        $(document).ready(function() {

            $('#myTable-service').DataTable();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });
    </script>

    <script>
        $("#grid-view").click(function() {
            $("#timepicker-input-group1").show();

        });
        $("#list-view").click(function() {
            $("#timepicker-input-group1").hide();

        });
    </script>

    <script>
        var spinner = $('#loader');
        var searchValue = "";

        // delete employee ajax request
        $(document).on('click', '.delete-Modal-service', function(e) {
            e.preventDefault();
            var form = $(this).closest("form");
            var name = $(this).data("name");
            var id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "get",
                        url: base_url + 'service/delete/' + id,
                        data: {},
                        success: function(response) {
                            console.log(response);
                            Swal.fire('Deleted!',
                                'Your file has been deleted.',
                                'success'
                            )
                            serviceResult();
                        }
                    });
                }
            })
        });
        //end delete

        $(document).on('click', '.search-service-result', function(e) {
            e.preventDefault();
            spinner.show();
            searchValue = $('.search-value').val();
            serviceResult(searchValue)
        });

        $(".search-value").on('keyup', function() {
            spinner.show();
            searchValue = $('.search-value').val();
            serviceResult(searchValue)
        });

        function serviceResult(searchValue) {
            $.ajax({
                type: 'get',
                url: base_url + 'service',
                data: {
                    search: searchValue
                },
                success: function(result) {
                    console.log(result);
                    spinner.hide();
                    $('.serviceHtml-result').html(result.serviceHtml);
                    if (result.count != 0) {
                        $('.serviceGrid-result').html(result.serviceGrid);
                    } else {
                        $('.serviceGrid-result').html(`<div class="col-xl-12 col-lg-12 col-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="text-center">
                                                            <img src="{{ asset('assets/images/Empty.jpg') }}"
                                                            alt="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>`);
                    }
                },
                error: function() {
                    spinner.hide();
                }
            });
        }

        $(document).on('click', '.page-link', function(e) {
            e.preventDefault();
            spinner.show();
            var url = $(this).attr('href');
            $('.costum-pagination .pagination .page-item.active').removeClass('active');
            $(this).parent('li').addClass('active');
            changePage(url);
        });

        function changePage(url) {
            $.ajax({
                url: url,
                data: {
                    search: searchValue
                },
                success: function(data) {
                    spinner.hide();
                    $('.serviceGrid-result').html(data.serviceGrid);
                    // $('.serviceGrid-result').html($(data.serviceGrid).find('.serviceGrid-result').html());
                }
            });
        }

        // change status
        $(document).on('click', '.statusChange-service', function() {
            var id = $(this).val();
            $("#loader").show();
            $.ajax({
                type: "post",
                data: {
                    id: id
                },
                url: base_url + "service/status-change",
                success: function(response) {
                    $("#loader").hide();
                    alertify.set('notifier', 'position', 'top-right');
                    alertify.success(response.message,1);
                },
                error: function() {
                    $("#loader").hide();
                    console.log('error');
                }
            })
        });
    </script>
    @endsection