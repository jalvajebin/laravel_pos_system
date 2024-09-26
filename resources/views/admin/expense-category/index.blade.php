@extends('admin.layout.app')
@section('title')
{{ 'Expense Categories | POS' }}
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
                    <h4>Expense Categories</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item">Expense</li>
                            <li class="breadcrumb-item active">Expense Categories</li>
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
                            <h5 class="card-title">Expense Categories List</h5>
                            <div class="top-hd-box-right">
                                <a href="#" class="btn btn-primary add-cntry create-modal">Create Expense Category</a>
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
                            <table id="myTable-espense-category" class="table table-bordered mb-3 dt-responsive  nowrap w-100">
                                <thead style="background-color:#d3dae4;">
                                    <tr>
                                        <th scope="col" width="10px" style="text-align: left; background-color:#d3dae4;">Si.No</th>
                                        <th scope="col" width="50px" style="background-color:#d3dae4;">Category Name</th>
                                        <th scope="col" width="10px" style="background-color:#d3dae4;">Status</th>
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Created Date</th>
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Updated Date</th>
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="espense-category-result">
                                    @include('admin.expense-category.expense-category-result')
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bs-example-modal-xl" id="espenseCategoryModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header p-4">
                <h5 class="modal-title" id="myExtraLargeModalLabel">
                    Create Espense Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="formSubmit" data-content=" " id="formSubmit">
                @csrf
                <input type="hidden" class="espense_category_id" name="espense_category_id" id="espense_category_id">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="mb-4">
                                <label for="espense_category_name">Name<span style="color:#ff0000">*</span></label>
                                <input id="espense_category_name" name="espense_category_name" type="text" class="form-control espense_category_name" placeholder="Enter Espense Category Name">
                                <span class="espense_category_name-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-4">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="espense-category-btn">Save </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    $(document).ready(function() {
        $('#myTable-espense-category').DataTable();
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
            $('#espenseCategoryModal').modal('show');
            $('.modal-title').text('Create Espense Category');
            $('#espense-category-btn').text('Save');
            $('#formSubmit').trigger("reset");
            $('#formSubmit').data('content', 'expense-category/create');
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
                    $("#espenseCategoryModal").modal('hide');
                    espenseCategoryResult();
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
                    var espense_category_name = data.responseJSON.errors.espense_category_name;
                    $('.espense_category_name-validation').html(espense_category_name);

                }
            });
        });
    });
    //end create

    // data fetch ajax request
    function espenseCategoryResult() {
        $.ajax({
            type: 'get',
            url: base_url + 'expense-category',
            data: {},
            success: function(result) {
                $('.espense-category-result').html(result.html);
            },
            error: function() {

            }
        });
    }
    //end data fetch

    // edit ajax request
    $(document).on('click', '.editIcon', function() {
        $('.error-validation').html('');
        $('.modal-title').text('Edit espense-category');
        $('#espense-category-btn').text('Save Changes');
        $("#loader").show();
        var id = $(this).data('id');
        $('#formSubmit').data('content', 'expense-category/update/' + id);

        $.ajax({
            type: "get",
            url: base_url + 'expense-category/edit/' + id,
            data: {},
            success: function(res) {
                $('#espenseCategoryModal').modal('show');
                $("#loader").hide();
                console.log(res.data);
                var result = res.data;
                var espense_category_id = result.id;
                var espense_category_name = result.espense_category_name;
                $('.espense_category_id').val(espense_category_id);
                $('.espense_category_name').val(espense_category_name);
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
            url: base_url + "expense-category/status-change",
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
                    url: base_url + 'expense-category/delete/' + id,

                    data: {},
                    success: function(response) {
                        console.log(response);
                        espenseCategoryResult();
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