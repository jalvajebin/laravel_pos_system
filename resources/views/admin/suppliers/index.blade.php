@extends('admin.layout.app')
@section('title')
    {{ 'Supplier Management ' }}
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
                        <h4>Supplier Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">Supplier Management</li>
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
                                <h5 class="card-title">Supplier List</h5>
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
                                        @can('suppliers-create')
                                            <a href="#" class="btn btn-primary add-cntry import-suppliers">Import
                                                Suppliers</a>

                                            <a href="#" class="btn btn-success add-cntry create-modal">Create New
                                                Supplier</a>
                                        @endcan

                                        <ul class="nav nav-tabs nav-tabs-custom nav-justified grid-tab" role="tablist">
                                            <li class="nav-item" role="presentation" id="list-view">
                                                <a class="nav-link active" data-bs-toggle="tab" href="#tbl1"
                                                    role="tab" aria-selected="true">
                                                    <span class="bx bx-table"></span>
                                                </a>
                                            </li>
                                            <li class="nav-item" role="presentation" id="grid-view">
                                                <a class="nav-link" data-bs-toggle="tab" href="#grid1" role="tab"
                                                    aria-selected="false" tabindex="-1">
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
                                    <table id="Supplier" class="table table-bordered dt-responsive mb-3 nowrap w-100">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Email</th>
                                                <th scope="col">Phone</th>
                                                <th scope="col">Country</th>
                                                <th scope="col">Created By</th>
                                                <th scope="col">Updated By</th>
                                                @can('suppliers-edit')
                                                <th scope="col">Status</th>
                                                @endcan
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


    <div class="modal fade bs-example-modal-xl" id="SupplierModal" tabindex="-1" role="dialog"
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
                                        <input type="text" name="supplier_name" id="supplier_name"
                                            class="form-control supplier_name">
                                        <span class="supplier_name-validation error-validation" style="color:red"></span>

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
                <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data">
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
    @include('admin.suppliers.js.datatable')
    <script type="text/javascript">
        $(document).ready(function(e) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var noImage = 'admin/images/no-image.png';

            $('.create-modal').on('click', function() {
                $('#SupplierModal').modal('show');
                $('.modal-title').text('Add New');
                $('#btn').text('Add New');
                $('#formSubmit').trigger("reset");
                $('#formSubmit').data('content', 'suppliers/supplier-create');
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
                        $("#SupplierModal").modal('hide');
                        $('#Supplier').DataTable().ajax.reload();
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
                        var supplier_name = data.responseJSON.errors.supplier_name;
                        var email = data.responseJSON.errors.email;
                        var phone_number = data.responseJSON.errors.phone_number;
                        var country = data.responseJSON.errors.country;
                        var address = data.responseJSON.errors.address;
                        $('.supplier_name-validation').html(supplier_name);
                        $('.email-validation').html(email);
                        $('.phone_number-validation').html(phone_number);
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
                        url: base_url + 'suppliers/supplier-delete/' + id,

                        data: {},
                        success: function(response) {
                            console.log(response);
                            $('#Supplier').DataTable().ajax.reload();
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
            $('.modal-title').text('Edit Supplier');
            $('#btn').text('Save Changes');
            $("#loader").show();
            var id = $(this).data('id');
            $('#formSubmit').data('content', 'suppliers/supplier-update/' + id);

            $.ajax({
                type: "get",
                url: base_url + 'suppliers/supplier-edit/' + id,
                data: {},
                success: function(res) {
                    $('#SupplierModal').modal('show');
                    $("#loader").hide();
                    console.log(res.data);
                    var result = res.data;
                    var supplier_name = result.supplier_name;
                    var email = result.email;
                    var phone_number = result.phone_number;
                    var country = result.country;
                    var city = result.city;
                    var address = result.address;
                    $('.supplier_name').val(supplier_name);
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
                url: base_url + "suppliers/status-change",
                success: function(response) {
                    $('#Supplier').DataTable().ajax.reload();
                    alertify.set('notifier', 'position', 'top-right');
                    alertify.success(response.message, 1);
                },
                error: function() {
                    $('#Supplier').DataTable().ajax.reload();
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

            $('.import-suppliers').on('click', function() {
                $('#ImportModal').modal('show');
                $('.modal-title').text('Import Excel');
                $('#btn').text('Add New');
                // $('#formSubmitImport').trigger("reset");
                // $('#formSubmitImport').data('content', 'suppliers/import-data');
                $('.error-validation').html('');

            })
            // $('#formSubmitImport').submit(function(e) {
            //     e.preventDefault();
            //     $("#loader").show();
            //     var dataContent = $(this).data('content');
            //     var formData = new FormData(this);
            //     var id = $(this).data('id');
            //     $('.error-validation').html('');
            //     $.ajax({
            //         type: 'POST',
            //         url: base_url + dataContent,
            //         data: formData,
            //         cache: false,
            //         contentType: false,
            //         processData: false,

            //         success: function(data) {
            //             $("#formSubmitImport")[0].reset();
            //             $("#ImportModal").modal('hide');
            //             $("#loader").hide();
            //               var url = data.redirect_location;
            //               console.log(url);
            //               window.location.href = url;

            //         },
            //         error: function(data) {
            //             $("#loader").hide();
            //             console.log(data.responseJSON.errors);
            //             var file = data.responseJSON.errors.file;
            //             $('.file-validation').html(file);

            //         }
            //     });
            // });
        });
    </script>
@endsection
