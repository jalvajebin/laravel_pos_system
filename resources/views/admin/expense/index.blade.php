@extends('admin.layout.app')
@section('title')
{{ 'Expense | POS' }}
@endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- -------------------------------cs date time picker-------------------------------------->
<link href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/bootstrap-timepicker.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4>Expense</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Expense</li>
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
                            <h5 class="card-title">Expense List</h5>
                            <div class="top-hd-box-right">
                                <a href="#" class="btn btn-primary add-cntry create-modal">Create Expense</a>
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
                            <table id="myTable-espense" class="table table-bordered mb-3 dt-responsive  nowrap w-100">
                                <thead style="background-color:#d3dae4;">
                                    <tr>
                                        <th scope="col" width="10px" style="text-align: left; background-color:#d3dae4;">Si.No</th>
                                        <th scope="col" width="50px" style="background-color:#d3dae4;">Expense</th>
                                        <th scope="col" width="10px" style="background-color:#d3dae4;">Amount</th>
                                        <th scope="col" width="10px" style="background-color:#d3dae4;">Warehouse</th>
                                        <th scope="col" width="10px" style="background-color:#d3dae4;">Status</th>
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Created Date</th>
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Updated Date</th>
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="espense-result">
                                    @include('admin.expense.expense-result')
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bs-example-modal-xl" id="espenseModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header p-4">
                <h5 class="modal-title" id="myExtraLargeModalLabel">
                    Create Expense
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="formSubmit" id="formSubmit">
                @csrf
                <input type="hidden" class="expense_id" name="expense_id" id="expense_id">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="date">Date<span style="color:#ff0000">*</span></label>
                                <div class="input-group">
                                    <input id="date" name="date" autocomplete="off" type="text" class="form-control date" placeholder="DD-MM-YYYY">
                                    <div class="input-group-append">
                                        <span class="input-group-text" style="font-size: 20px;"><i class='bx bxs-calendar'></i></span>
                                    </div>
                                </div>
                                <span class="date-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="title">Expense Title<span style="color:#ff0000">*</span></label>
                                <input id="title" name="title" type="text" class="form-control title" placeholder="Enter Expense Title">
                                <span class="title-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="warehouse">Warehouse<span style="color:#ff0000">*</span></label>
                                <select class="form-select select2 warehouse" name="warehouse" id="warehouse">
                                    <option value="" selected disabled>Select Warehouse</option>
                                    @if($warehouses)
                                    @foreach($warehouses as $key=> $warehouse)
                                    <option value="{{$warehouse->id}}">{{$warehouse->warehouse_name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span class="warehouse-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="expense_category">Expense Category<span style="color:#ff0000">*</span></label>
                                <select class="form-select select2 expense_category" name="expense_category" id="expense_category">
                                    <option value="" selected disabled>Select Expense Category</option>
                                    @if($expensescategories)
                                    @foreach($expensescategories as $key=> $expensescategory)
                                    <option value="{{$expensescategory->id}}">{{$expensescategory->espense_category_name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span class="expense_category-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="amount">Amount<span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control amount" id="amount" name="amount" placeholder="Enter Amount">
                                    <div class="input-group-append">
                                        {{-- <span class="input-group-text" style="font-size: 18px;">{{$application->Currency->currency_symbol}}</span> --}}
                                    </div>
                                </div>
                                <span class="amount-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="details">Details<span style="color:#ff0000">*</span></label>
                                <textarea id="details" name="details" rows="5" class="form-control details" placeholder="Enter Details"></textarea>
                                <span class="details-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-4">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="espense-btn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade bs-example-modal-md" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myExtraLargeModalLabel">View Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="espense-view">
            </div>
        </div>
    </div>
</div>

@endsection
@section('js')
<!-- ----------------------------js-date time------------------------------------------------- -->
<script src="{{ asset('/assets/js/moment.js') }}"></script>
<script src="{{ asset('/assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('/assets/js/bootstrap-timepicker.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#myTable-espense').DataTable();
    });
</script>
<script type="text/javascript">
    $(document).ready(function(e) {

        $("#warehouse").select2({
            dropdownParent: $("#espenseModal")
        });

        $("#expense_category").select2({
            dropdownParent: $("#espenseModal")
        });

        $('#date').datetimepicker({
            format: 'DD-MM-YYYY',
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var noImage = 'admin/images/no-image.png';

        // create ajax request
        $('.create-modal').on('click', function() {
            $('#espenseModal').modal('show');
            $('.modal-title').text('Create Expense');
            $('#espense-btn').text('Save');
            $('#formSubmit').trigger("reset");
            $('#formSubmit').data('content', 'expenses/create');
            $('.error-validation').html('');

        });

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
                    $("#espenseModal").modal('hide');
                    espenseResult();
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
                    var date = data.responseJSON.errors.date;
                    var title = data.responseJSON.errors.title;
                    var warehouse = data.responseJSON.errors.warehouse;
                    var expense_category = data.responseJSON.errors.expense_category;
                    var amount = data.responseJSON.errors.amount;
                    var details = data.responseJSON.errors.details;
                    $('.date-validation').html(date);
                    $('.title-validation').html(title);
                    $('.warehouse-validation').html(warehouse);
                    $('.expense_category-validation').html(expense_category);
                    $('.amount-validation').html(amount);
                    $('.details-validation').html(details);
                }
            });
        });
        //end create

        $(document).on('click', '.viewDetail', function(e) {
            e.preventDefault();
            $("#loader").show();
            var id = $(this).data('id');
            $.ajax({
                type: "get",
                url: base_url + 'expenses/' + id,
                data: {},
                success: function(res) {
                    console.log(res);
                    $('.espense-view').html(res.data);
                    $('#detailModal').modal('show');
                    $("#loader").hide();
                },
                error: function(result) {
                    $("#loader").hide();
                }
            })
        });

        // data fetch ajax request
        function espenseResult() {
            $.ajax({
                type: 'get',
                url: base_url + 'expenses',
                data: {},
                success: function(result) {
                    $('.espense-result').html(result.html);
                },
                error: function() {

                }
            });
        }
        //end data fetch

        // edit ajax request
        $(document).on('click', '.editIcon', function() {
            $('.error-validation').html('');
            $('.modal-title').text('Edit Expense');
            $('#espense-btn').text('Save');
            $("#loader").show();
            var id = $(this).data('id');
            $('#formSubmit').data('content', 'expenses/update/' + id);

            $.ajax({
                type: "get",
                url: base_url + 'expenses/edit/' + id,
                data: {},
                success: function(res) {
                    $('#espenseModal').modal('show');
                    $("#loader").hide();
                    console.log(res.data);
                    var result = res.data;
                    var expense_id = result.id;
                    var date = result.date;
                    var title = result.title;
                    var warehouse = result.warehouse;
                    var expense_category = result.expense_category;
                    var amount = result.amount;
                    var details = result.details;
                    $('.expense_id').val(expense_id);
                    var formattedDate = formatDate(date);
                    $('.date').val(formattedDate);
                    $('.title').val(title);
                    $('.warehouse').val(warehouse).trigger('change');
                    $('.expense_category').val(expense_category).trigger('change');
                    $('.amount').val(amount);
                    $('.details').val(details);
                },
                error: function(result) {
                    $("#loader").hide();
                }
            });

            function formatDate(dateString) {
                const options = {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit'
                };
                const date = new Date(dateString);
                const forDate = date.toLocaleDateString('en-GB', options);
                return forDate.split('/').join('-');
            }
        });
        //end edit

        // status change ajax request
        $(document).on('click', '.status', function() {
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
                url: base_url + "expenses/status-change",
                success: function(response) {
                    alertify.set('notifier', 'position', 'top-right');
                    alertify.success(response.status, 1);
                },
                error: function() {
                    console.log('error');
                }
            })
        });
        //end status change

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
                        url: base_url + 'expenses/delete/' + id,
                        data: {},
                        success: function(response) {
                            espenseResult();
                            Swal.fire(
                                'Deleted!',
                                'Your file has been deleted.',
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
    });
</script>
@endsection