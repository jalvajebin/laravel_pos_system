@extends('admin.layout.app')
@section('title')
    {{ 'Warehouse | POS' }}
@endsection
@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        td a {
            color: #495057;
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>Warehouse</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">Warehouse</li>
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
                                <h5 class="card-title">Warehouse List</h5>
                                <div class="top-hd-box-right">
                                    @can('warehouse-create')
                                        <a href="#" class="btn btn-success add-cntry create-modal">Create Warehouse</a>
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
                                <table id="myTable-warehouse" class="table table-bordered mb-3 dt-responsive  nowrap w-100">
                                    <thead style="background-color:#d3dae4;">
                                        <tr>
                                            <th scope="col" width="10px"
                                                style="text-align: left; background-color:#d3dae4;">No</th>
                                            <th scope="col" width="20px" style="background-color:#d3dae4;">State</th>
                                            <th scope="col" width="20px" style="background-color:#d3dae4;">Country</th>
                                            <th scope="col" width="40px" style="background-color:#d3dae4;">E-Mail</th>
                                            @can('warehouse-edit')
                                            <th scope="col" width="10px" style="background-color:#d3dae4;">Status</th>
                                            @endcan
                                            <th scope="col" width="20px" style="background-color:#d3dae4;">Created By
                                            </th>
                                            <th scope="col" width="20px" style="background-color:#d3dae4;">Updated By
                                            </th>
                                            @if (auth()->user()->can('warehouse-edit') || auth()->user()->can('warehouse-delete'))
                                                <th scope="col" width="20px" style="background-color:#d3dae4;">Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody class="warehouse-result">
                                        @include('admin.warehouse.warehouse-result')
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="modal fade bs-example-modal-xl" id="warehouseModal" role="dialog" aria-labelledby="myExtraLargeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header p-4">
                    <h5 class="modal-title" id="myExtraLargeModalLabel">
                        Create Warehouse
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="formSubmit" data-content=" " id="formSubmit">
                    @csrf
                    <input type="hidden" class="warehouse_id" name="warehouse_id" id="warehouse_id">
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-4">
                                    <label for="warehouse_name">Name<span style="color:#ff0000">*</span></label>
                                    <input id="warehouse_name" name="warehouse_name" type="text"
                                        class="form-control warehouse_name" placeholder="Enter Warehouse Name">
                                    <span class="warehouse_name-validation error-validation" style="color:red;"></span>
                                </div>

                                <div class="mb-4">
                                    <label for="phone_number">Phone Number<span style="color:#ff0000">*</span></label>
                                    <input id="phone_number" name="phone_number" type="text"
                                        class="form-control phone_number" placeholder="Enter Phone Number">
                                    <span class="phone_number-validation error-validation" style="color:red;"></span>
                                </div>

                                <div class="mb-4">
                                    <label for="city">City<span style="color:#ff0000">*</span></label>
                                    <input id="city" name="city" type="text" class="form-control city"
                                        placeholder="Enter City">
                                    <span class="city-validation error-validation" style="color:red;"></span>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="mb-4">
                                    <label for="email">Email<span style="color:#ff0000">*</span></label>
                                    <input id="email" name="email" type="text" class="form-control email"
                                        placeholder="Enter Email Name">
                                    <span class="email-validation error-validation" style="color:red;"></span>
                                </div>

                                <div class="mb-4">
                                    <label for="country">Country<span style="color:#ff0000">*</span></label>
                                    <select class="form-select select2 country" name="country" id="country">
                                        <option value="" selected disabled>Select Country</option>
                                        @if ($country)
                                            @foreach ($country as $key => $value)
                                                <option value="{{ $value->id }}">{{ $value->country_name }}
                                                    ({{ $value->country_code }})</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <span class="country-validation error-validation" style="color:red;"></span>
                                </div>

                                <div class="mb-4">
                                    <label for="zip_code">Zip Code<span style="color:#ff0000">*</span></label>
                                    <input id="zip_code" name="zip_code" type="text" class="form-control zip_code"
                                        placeholder="Enter Zip Code">
                                    <span class="zip_code-validation error-validation" style="color:red;"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer p-4">
                        <button type="button" class="btn btn-secondary waves-effect"
                            data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary waves-effect waves-light" id="warehouse-btn">Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $('#myTable-warehouse').DataTable();
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function(e) {
            $("#country").select2({
                dropdownParent: $("#warehouseModal")
            });
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var noImage = 'admin/images/no-image.png';

            $('.create-modal').on('click', function() {
                $('#warehouseModal').modal('show');
                $('.modal-title').text('Create Currency');
                $('#warehouse-btn').text('Save');
                $('#formSubmit').trigger("reset");
                $('#formSubmit').data('content', 'warehouse/create');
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
                        $("#warehouseModal").modal('hide');
                        warehouseResult();
                        $("#loader").hide();
                        var message = data.message;
                        if (data.status == true) {
                            Swal.fire(
                                '',
                                message,
                                'success'
                            ).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });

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
                        var warehouse_name = data.responseJSON.errors.warehouse_name;
                        var phone_number = data.responseJSON.errors.phone_number;
                        var city = data.responseJSON.errors.city;
                        var email = data.responseJSON.errors.email;
                        var country = data.responseJSON.errors.country;
                        var zip_code = data.responseJSON.errors.zip_code;
                        $('.warehouse_name-validation').html(warehouse_name);
                        $('.phone_number-validation').html(phone_number);
                        $('.city-validation').html(city);
                        $('.email-validation').html(email);
                        $('.country-validation').html(country);
                        $('.zip_code-validation').html(zip_code);
                    }
                });
            });
        });


        function warehouseResult() {
            $.ajax({

                type: 'get',
                url: base_url + 'warehouse',
                data: {},
                success: function(result) {
                    $('.warehouse-result').html(result.html);
                },
                error: function() {

                }
            });
        }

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
                        url: base_url + 'warehouse/delete/' + id,

                        data: {},
                        success: function(response) {
                            warehouseResult();
                            Swal.fire(
                                'Deleted!',
                                response.message,
                                'success'
                            ).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        }
                    });
                }
            })
        });
        //end delete
    </script>
    <script>
        $(document).on('click', '.editIcon', function() {
            $('.error-validation').html('');
            $('.modal-title').text('Edit Warehouse');
            $('#warehouse-btn').text('Save');
            $("#loader").show();
            var id = $(this).data('id');
            $('#formSubmit').data('content', 'warehouse/update/' + id);

            $.ajax({
                type: "get",
                url: base_url + 'warehouse/edit/' + id,
                data: {},
                success: function(res) {
                    $('#warehouseModal').modal('show');
                    $("#loader").hide();
                    var result = res.data;
                    var warehouse_id = result.id;
                    var warehouse_name = result.warehouse_name;
                    var phone_number = result.phone_number;
                    var city = result.city;
                    var email = result.email;
                    var country = result.country;
                    var zip_code = result.zip_code;
                    $('.warehouse_id').val(warehouse_id);
                    $('.warehouse_name').val(warehouse_name);
                    $('.phone_number').val(phone_number);
                    $('.city').val(city);
                    $('.email').val(email);
                    $('.country').val(country).trigger('change');
                    $('.zip_code').val(zip_code);
                },
                error: function(result) {
                    $("#loader").hide();
                }

            })

        });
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

            $.ajax({
                type: "post",
                data: {
                    id: id
                },
                url: base_url + "warehouse/status-change",


                success: function(response) {

                    alertify.set('notifier', 'position', 'top-right');
                    alertify.success(response.status, 1);

                },
                error: function() {
                    console.log('error');
                }
            })
        })
    </script>
@endsection
