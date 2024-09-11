@extends('admin.layout.app')
@section('title')
{{ 'Country Management | Flyoverind' }}
@endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .form-switch-md .form-check-input {
        width: 33px;
        height: 17px;
        left: -0.5rem;
        position: relative;
    }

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
</style>
@endsection
@section('content')
<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4>Country Management</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Country Management</li>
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
                            <h5 class="card-title">Country List</h5>
                            <div class="top-hd-box-right">
                                {{-- <p class="text-muted mb-0">Showing <b>1</b> to <b>12</b> of <b>45</b> entries</p> --}}
                                <div class="top-hd-btns">
                                    <div class="input-group" id="timepicker-input-group1" style="display: none;">
                                        <input type="search" class="form-control search-value" id="searchInput" placeholder="Search for ...">

                                        <a href="#" class="search-country-result"> <span class="input-group-text"><i class="mdi mdi-magnify"></i></span></a>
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
                                    @can('country-management-add')
                                    <a href="{{ url('country/country-details') }}" class="btn btn-success add-cntry">Add
                                        New
                                        Country</a>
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

        </div>

        <div class="tab-content text-muted" id="list">




            <div class="tab-pane active listClass" id="tbl1" role="tabpanel">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <table id="mytable" class="table table-bordered dt-responsive mb-3 nowrap w-100">
                                    <thead style="background-color:#d3dae4;">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Image</th>
                                            <th scope="col">Country</th>
                                            <th scope="col">Country Code</th>
                                            <th scope="col">Currency</th>
                                            @can('country-management-modify')
                                            <th scope="col">Status</th>
                                            @endcan
                                            <th scope="col">Created By</th>
                                            <th scope="col">Updated By</th>
                                            @if (auth()->user()->can('country-management-modify') || auth()->user()->can('country-management-delete'))
                                            <th scope="col">Action</th>
                                            @endcan
                                        </tr>
                                    </thead>
                                    <tbody class="table-result">

                                        @include('admin.country.table-result')

                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>


            <div class="tab-pane gridClass" id="grid1" role="tabpanel">
                <div class="row g-3 cntry-list-div result">

                    @include('admin.country.country-result')
                </div>
            </div>
        </div>



    </div>
</div>
@endsection
@section('js')
{{-- <script type="text/javascript">
    //pagination 
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1]
        $('.page-item.active').removeClass('active');
        $(this).parent('li').addClass('active');
        record(page)
    })

    function record(page) {
        $.ajax({
            url: base_url + "country?page=" + page,
            success: function(res) {
                $('.result').html(res.countryHtml);

            }
        })
    }
</script> --}}
<script>
    $("#grid-view").click(function() {
        $("#timepicker-input-group1").show();

    });
    $("#list-view").click(function() {
        $("#timepicker-input-group1").hide();

    });
</script>
{{-- <script>
    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        $('.page-item.active').removeClass('active');
        $(this).parent('li').addClass('active');
        changePage(url);
    });

    function changePage(url) {
        $.ajax({
            url: url,
            success: function(data) {
                $('.result').html(data.countryHtml);

            }
        });
    }
</script> --}}
<script>
    $(document).ready(function() {

        $('#mytable').DataTable();

    });
</script>
<script>
    // delete employee ajax request
    $(document).on('click', '.deleteIcon', function(e) {
        var form = $(this).closest("form");
        var name = $(this).data("name");
        var id = $(this).data('id');
        e.preventDefault();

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
                    url: base_url + 'country/country-delete/' + id,

                    data: {},
                    success: function(response) {
                        console.log(response);

                        countryResult();

                        var message = response.message;
                        // if (response.status == false) {
                        //     Swal.fire(
                        //         '',
                        //         message,
                        //         'error'
                        //     )
                        // } else {
                        //     Swal.fire(
                        //         '',
                        //         message,
                        //         'success'
                        //     )
                        // }
                        if (response.status == true) {

                            Swal.fire(

                                '',

                                message,

                                'success'

                            );

                        } else if (response.status == false) {

                            Swal.fire(

                                '',

                                message,

                                'error'

                            );

                        }



                    }
                });
            }
        })
    });
    //end delete
</script>
<script>
    var spinner = $('#loader');
    var searchValue = "";

    $(document).on('click', '.search-country-result', function(e) {
        e.preventDefault();
        // alert("asd");
        spinner.show();
        searchValue = $('.search-value').val();
        countryResult()
    });

    $(".search-value").on('keyup', function() {
        spinner.show();
        searchValue = $('.search-value').val();
        countryResult()
    });

    function countryResult() {
        $.ajax({

            type: 'get',
            url: base_url + 'country',
            data: {
                searchValue
            },
            success: function(result) {
                console.log(result);
                spinner.hide();
                $('.table-result').html(result.countryTableHtml);
                if (result.count != 0) {
                    $('.result').html(result.countryHtml);
                } else {
                    $('.result').html(`<div class="col-xl-12 col-lg-12 col-12">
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
                searchValue
            },
            success: function(data) {
                spinner.hide();
                $('.result').html(data.countryHtml);

            }
        });
    }
</script>
<script>
    $(document).on('click', '.status', function() {
        // alert("hiiiii");
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var id = $(this).val();
        //  alert(id);
        $.ajax({
            type: "post",
            data: {
                id: id
            },
            url: base_url + "country/status-change",


            success: function(response) {
                var country = response.country;
                var status = country.status;
                // console.log(status);
                // if (status == 1) {

                //     if ($(".status").is(':checked', true)) {
                //         $(this).prop('checked', true);
                //     }

                // } else {

                //     if ($(".status").is(':checked', true)) {
                //         $(".status").prop('checked', true);
                //     }

                // }
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message);

            },
            error: function() {
                console.log('error');
            }
        })
    })
</script>
@endsection