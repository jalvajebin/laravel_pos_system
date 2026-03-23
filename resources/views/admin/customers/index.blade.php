@extends('admin.layout.app')
@section('title')
    {{ 'Customer Management ' }}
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
                        <h4>Customer Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">Customer Management</li>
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
                                <h5 class="card-title">Customer List</h5>
                                <div class="top-hd-box-right">
                                    {{-- <p class="text-muted mb-0">Showing <b>1</b> to <b>12</b> of <b>45</b> entries</p> --}}
                                    <div class="top-hd-btns">
                                        <div class="input-group" id="timepicker-input-group1" style="display: none;">
                                            <input type="search" class="form-control search-value" id="searchInput"
                                                placeholder="Search for ...">

                                            <a href="#" class="search-country-result"> <span
                                                    class="input-group-text"><i class="mdi mdi-magnify"></i></span></a>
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
                                        @can('customers-create')
                                            <a href="#" class="btn btn-primary add-cntry import-customers">Import
                                                Customers</a>
                                            <a href="#" class="btn btn-success add-cntry create-modal">Create New
                                                Customer</a>
                                        @endif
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
                                        <table id="Customer" class="table table-bordered dt-responsive mb-3 nowrap w-100">
                                            <thead style="background-color:#d3dae4;">
                                                <tr>
                                                    <th scope="col">No</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Email</th>
                                                    <th scope="col">Phone</th>
                                                    <th scope="col">Country</th>
                                                    <th scope="col">Created By</th>
                                                    <th scope="col">Updated By</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            {{-- <tbody class="table-result">

                                         
                                    </tbody> --}}
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                    <div class="tab-pane gridClass" id="grid1" role="tabpanel">
                        <div class="row g-3 cntry-list-div result">

                            {{-- @include('admin.country.country-result') --}}
                        </div>
                    </div>
                </div>



            </div>
        </div>


        <div class="modal fade bs-example-modal-xl" id="CustomerModal" tabindex="-1" role="dialog"
            aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myExtraLargeModalLabel">
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form class="formSubmit" data-content=" " id="formSubmit">
                        @csrf
                        <div class="modal-body">
                            <table id="new-role" class="table table-bordered table-hover">
                                <tbody>


                                    <tr>
                                        <td class="bg-clr" style="width: 25px;"> <label for="title">Name<span
                                                    style="color:#ff0000">*</span></label></td>
                                        <td>
                                            <input type="text" name="customer_name" id="customer_name"
                                                class="form-control customer_name">
                                            <span class="customer_name-validation error-validation" style="color:red"></span>

                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-clr" style="width: 25px;"> <label for="title">Email<span
                                                    style="color:#ff0000">*</span></label></td>
                                        <td>
                                            <input type="text" name="email" id="email" class="form-control email">
                                            <span class="email-validation error-validation" style="color:red"></span>

                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-clr" style="width: 25px;"> <label for="title">Phone Number<span
                                                    style="color:#ff0000">*</span></label></td>
                                        <td>
                                            <input type="text" name="phone_number" id="phone_number"
                                                class="form-control phone_number">
                                            <span class="phone_number-validation error-validation" style="color:red"></span>

                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-clr" style="width: 25px;"> <label for="title">DOB<span
                                                    style="color:#ff0000">*</span></label></td>
                                        <td>
                                            <input type="date" name="dob" id="dob" class="form-control dob">
                                            <span class="dob-validation error-validation" style="color:red"></span>

                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-clr" style="width: 25px;"> <label for="title">Country<span
                                                    style="color:#ff0000">*</span></label></td>
                                        <td>
                                            <input type="text" name="country" id="country"
                                                class="form-control country">
                                            <span class="country-validation error-validation" style="color:red"></span>

                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-clr" style="width: 25px;"> <label for="title">City<span
                                                    style="color:#ff0000">*</span></label></td>
                                        <td>
                                            <input type="text" name="city" id="city" class="form-control city">
                                            <span class="city-validation error-validation" style="color:red"></span>

                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-clr" style="width: 25px;"> <label for="title">Address<span
                                                    style="color:#ff0000">*</span></label></td>
                                        <td>
                                            <input type="text" name="address" id="address"
                                                class="form-control address">
                                            <span class="address-validation error-validation" style="color:red"></span>

                                        </td>
                                    </tr>


                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary waves-effect"
                                data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary waves-effect waves-light" id="btn">Save
                                changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="modal fade bs-example-modal-xl" id="ImportModal" tabindex="-1" role="dialog"
            aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myExtraLargeModalLabel">
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('customers.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="file"><br>
                        <span class="file-validation error-validation" style="color:red"></span>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary waves-effect waves-light"
                                id="btn">Upload</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    @endsection
    @section('js')
        @include('admin.customers.js.datatable')
        <script type="text/javascript">
            $(document).ready(function(e) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $('.create-modal').on('click', function() {
                    $('#CustomerModal').modal('show');
                    $('.modal-title').text('Add New');
                    $('#btn').text('Add New');
                    $('#formSubmit').trigger("reset");
                    $('#formSubmit').data('content', 'customers/customer-create');
                    $('.error-validation').html('');

                })
                $('#formSubmit').submit(function(e) {
                    e.preventDefault();
                    $("#loader").show();
                    var dataContent = $(this).data('content');
                    var formData = new FormData(this);
                    var id = $(this).data('id');
                    $('.error-validation').html('');
                    $.ajax({
                        type: 'POST',
                        url: base_url + dataContent,
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,

                        success: function(data) {
                            $("#formSubmit")[0].reset();
                            $("#CustomerModal").modal('hide');
                            $('#Customer').DataTable().ajax.reload();
                            $("#loader").hide();

                            console.log(data.message);
                            var message = data.message;


                            if (data.status == true)

                            {

                                Swal.fire(
                                    '',
                                    message,
                                    'success'
                                );
                            } else if (data.status == false) {
                                Swal.fire(
                                    '',
                                    message,
                                    'error'
                                );
                            }
                        },
                        error: function(data) {
                            $("#loader").hide();
                            console.log(data.responseJSON.errors);
                            var customer_name = data.responseJSON.errors.customer_name;
                            var email = data.responseJSON.errors.email;
                            var phone_number = data.responseJSON.errors.phone_number;
                            var dob = data.responseJSON.errors.dob;
                            var country = data.responseJSON.errors.country;
                            var address = data.responseJSON.errors.address;
                            $('.customer_name-validation').html(customer_name);
                            $('.email-validation').html(email);
                            $('.phone_number-validation').html(phone_number);
                            $('.dob-validation').html(dob);
                            $('.country-validation').html(country);
                            $('.address-validation').html(address);


                        }
                    });
                });
            });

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
                            url: base_url + 'customers/customer-delete/' + id,

                            data: {},
                            success: function(response) {
                                console.log(response);
                                $('#Customer').DataTable().ajax.reload();
                                Swal.fire(
                                    'Deleted!',
                                    'Your file has been deleted.',
                                    'success'
                                )
                            }
                        });
                    }
                })
            });
            //end delete
            $(document).on('click', '.editIcon', function() {
                $('.error-validation').html('');
                $('.modal-title').text('Edit customer');
                $('#btn').text('Save Changes');
                $("#loader").show();
                var id = $(this).data('id');
                $('#formSubmit').data('content', 'customers/customer-update/' + id);

                $.ajax({
                    type: "get",
                    url: base_url + 'customers/customer-edit/' + id,
                    data: {},
                    success: function(res) {
                        $('#CustomerModal').modal('show');
                        $("#loader").hide();
                        console.log(res.data);
                        var result = res.data;
                        var customer_name = result.customer_name;
                        var email = result.email;
                        var phone_number = result.phone_number;
                        var country = result.country;
                        var city = result.city;
                        var address = result.address;
                        var dob = result.dob;
                        $('.dob').val(dob);
                        $('.customer_name').val(customer_name);
                        $('.email').val(email);
                        $('.phone_number').val(phone_number);
                        $('.country').val(country);
                        $('.city').val(city);
                        $('.address').val(address);

                    },
                    error: function(result) {
                        $("#loader").hide();
                    }

                })

            });

            function statusChange(id, status) {

                // alert(status)
                if (status == 1) {
                    status = 0;
                } else {
                    status = 1;
                }
                $.ajax({
                    type: "post",
                    data: {
                        id: id,
                        status: status,
                        _token: "{{ csrf_token() }}"
                    },
                    url: base_url + "customers/status-change",
                    success: function(response) {
                        $('#Customer').DataTable().ajax.reload();
                        alertify.set('notifier', 'position', 'top-right');
                        alertify.success(response.message, 1);
                    },
                    error: function() {
                        $('#Customer').DataTable().ajax.reload();
                        console.log('error');
                    }
                })
            }
        </script>
        <script type="text/javascript">
            $(document).ready(function(e) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('.import-customers').on('click', function() {
                    $('#ImportModal').modal('show');
                    $('.modal-title').text('Import Excel');
                    $('#btn').text('Add New');
                    $('.error-validation').html('');

                })

            });
        </script>
    @endsection
