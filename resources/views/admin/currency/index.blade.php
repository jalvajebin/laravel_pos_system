@extends('admin.layout.app')
@section('title')
{{ 'Currencies | POS' }}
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
                    <h4>Currencies</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Currencies</li>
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
                            <h5 class="card-title">Currencies List</h5>
                            <div class="top-hd-box-right">
                                @can('currency-create')
                                <a href="#" class="btn btn-success add-cntry create-modal">Create Currency</a>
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
                            <table id="myTable-currency" class="table table-bordered mb-3 dt-responsive  nowrap w-100">
                                <thead style="background-color:#d3dae4;">
                                    <tr>
                                        <th scope="col" width="10px" style="text-align: left; background-color:#d3dae4;">Si.No</th>
                                        <th scope="col" width="30px" style="background-color:#d3dae4;">Currency Name</th>
                                        <th scope="col" width="10px" style="background-color:#d3dae4;">Currency Code</th>
                                        <th scope="col" width="10px" style="background-color:#d3dae4;">Currency Symbol</th>
                                        @can('user-edit')
                                        <th scope="col" width="10px" style="background-color:#d3dae4;">Status</th>
                                        @endcan
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Created Date</th>
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Updated Date</th>
                                        @if (auth()->user()->can('currency-edit') || auth()->user()->can('currency-delete'))
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="currency-result">
                                    @include('admin.currency.currency-result')
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bs-example-modal-xl" id="currencyModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header p-4">
                <h5 class="modal-title" id="myExtraLargeModalLabel">
                    Create Currency
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="formSubmit" data-content=" " id="formSubmit">
                @csrf
                <input type="hidden" class="currency_id" name="currency_id" id="currency_id">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="mb-4">
                                <label for="currency_name">Name<span style="color:#ff0000">*</span></label>
                                <input id="currency_name" name="currency_name" type="text" class="form-control currency_name" placeholder="Enter Currency Name">
                                <span class="currency_name-validation error-validation" style="color:red;"></span>
                            </div>

                            <div class="mb-4">
                                <label for="currency_code">Code<span style="color:#ff0000">*</span></label>
                                <input id="currency_code" name="currency_code" type="text" class="form-control currency_code" placeholder="Enter Currency Code">
                                <span class="currency_code-validation error-validation" style="color:red;"></span>
                            </div>

                            <div class="mb-4">
                                <label for="currency_symbol">Symbol<span style="color:#ff0000">*</span></label>
                                <input id="currency_symbol" name="currency_symbol" type="text" class="form-control currency_symbol" placeholder="Enter Currency Symbol">
                                <span class="currency_symbol-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-4">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="currency-btn">Save </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    $(document).ready(function() {
        $('#myTable-currency').DataTable();
    });
</script>
<script type="text/javascript">
    // create ajax request
    $(document).ready(function(e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var noImage = 'admin/images/no-image.png';

        $('.create-modal').on('click', function() {
            $('#currencyModal').modal('show');
            $('.modal-title').text('Create Currency');
            $('#currency-btn').text('Save');
            $('#formSubmit').trigger("reset");
            $('#formSubmit').data('content', 'currency/create');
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
                    $("#currencyModal").modal('hide');
                    currencyResult();
                    $("#loader").hide();
                    console.log(data.message);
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
                    var currency_name = data.responseJSON.errors.currency_name;
                    var currency_code = data.responseJSON.errors.currency_code;
                    var currency_symbol = data.responseJSON.errors.currency_symbol;
                    $('.currency_name-validation').html(currency_name);
                    $('.currency_code-validation').html(currency_code);
                    $('.currency_symbol-validation').html(currency_symbol);

                }
            });
        });
    });
    //end create

    // data fetch ajax request
    function currencyResult() {
        $.ajax({
            type: 'get',
            url: base_url + 'currency',
            data: {},
            success: function(result) {
                $('.currency-result').html(result.html);
            },
            error: function() {

            }
        });
    }
    //end data fetch

    // edit ajax request
    $(document).on('click', '.editIcon', function() {
        $('.error-validation').html('');
        $('.modal-title').text('Edit Currency');
        $('#currency-btn').text('Save Changes');
        $("#loader").show();
        var id = $(this).data('id');
        $('#formSubmit').data('content', 'currency/update/' + id);

        $.ajax({
            type: "get",
            url: base_url + 'currency/edit/' + id,
            data: {},
            success: function(res) {
                $('#currencyModal').modal('show');
                $("#loader").hide();
                console.log(res.data);
                var result = res.data;
                var currency_id = result.id;
                var currency_name = result.currency_name;
                var currency_code = result.currency_code;
                var currency_symbol = result.currency_symbol;
                $('.currency_id').val(currency_id);
                $('.currency_name').val(currency_name);
                $('.currency_code').val(currency_code);
                $('.currency_symbol').val(currency_symbol);
            },
            error: function(result) {
                $("#loader").hide();
            }
        })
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
            url: base_url + "currency/status-change",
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
                    url: base_url + 'currency/delete/' + id,

                    data: {},
                    success: function(response) {
                        console.log(response);
                        currencyResult();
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
</script>
@endsection