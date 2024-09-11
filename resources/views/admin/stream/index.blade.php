@extends('admin.layout.app')
@section('title')
{{ 'Course Management | Flyoverind' }}
@endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/css/bootstrap-switch-button.min.css" rel="stylesheet">
<style>
</style>
@endsection
@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Specialisation Management</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item active">Specialisation Management</li>
                            <li class="breadcrumb-item active">Specialisation List</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->



        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body border-bottom">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 card-title flex-grow-1">Specialisation Lists</h5>
                            @can('course-management-add')
                            <div class="flex-shrink-0">
                                <button class="btn btn-primary create-stream">Add New Specialisation</button>
                            </div>
                            @endcan
                        </div>
                    </div>
                </div>
                <form class="needs-validation" novalidate="">

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">

                                <div class="card-body">

                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-3 align-middle nowrap" id="myTable-courese">
                                            <thead style="background-color:#d3dae4;">
                                                <tr>
                                                    <th scope="col" width="10px">No</th>
                                                    <th scope="col">Specialisation Name</th>
                                                    @can('course-management-modify')
                                                    <th scope="col" width="10px">Status</th>
                                                    @endcan
                                                    <th scope="col" width="20px" style="background-color:#d3dae4;">Created By</th>
                                                    <th scope="col" width="20px" style="background-color:#d3dae4;">Updated By</th>
                                                    @if(auth()->user()->can('course-management-modify') || auth()->user()->can('course-management-delete'))
                                                    <th scope="col" width="20px">Action</th>
                                                    @endcan
                                                </tr>
                                            </thead>

                                            <tbody class="result">
                                                @include('admin..stream.stream-result')
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div><!--end card-->
                        </div>
                    </div>

                </form>


            </div>
            <!-- end card -->
        </div> <!-- end col -->
    </div>
    <!--end row-->

</div> <!-- container-fluid -->
</div><!-- End Page-content -->

<!-- Modal -->
<div class="modal fade bs-example-modal-md" id="streamModal" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myExtraLargeModalLabel">Basic Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="formSubmit" id="formSubmit">
                    @csrf
                    <input type="hidden" class="id" name="id" id="id">
                    <div class="mb-3">
                        <label for="stream">Specialisation<span style="color:#ff0000">*</span></label>
                        <input id="stream" name="stream" type="text" class="form-control stream" placeholder="Specialisation">
                        <span class="stream-validation error-validation" style="color:red;"></span>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/dist/bootstrap-switch-button.min.js">
</script>

<script type="text/javascript">
    $(document).ready(function(e) {
        $(document).ready(function() {
            $('#myTable-courese').DataTable();
        });
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('.create-stream').on('click', function() {
            $('#streamModal').modal('show');
            $('.modal-title').text('Add Specialisation');
            $('.waves-light').text('Add');
            $('.stream-validation').html('');
            $('.formSubmit').trigger("reset");
            $('.formSubmit').data('content', 'stream/stream-store');
        });

        $('.formSubmit').submit(function(e) {
            e.preventDefault();
            $("#loader").show();
            var formData = new FormData(this);
            var dataContent = $(this).data('content');

            $('.stream-validation').html('');
            $.ajax({
                type: 'POST',
                url: base_url + dataContent,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    $(".formSubmit")[0].reset();
                    homeResult();
                    $('#streamModal').modal('hide');
                    $("#loader").hide();
                    var message = data.message;
                    if (data.status == true) {
                        Swal.fire(
                            data.title,
                            data.message,
                            data.icon
                        ).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    } else if (data.status == false) {
                        Swal.fire(
                            data.title,
                            data.message,
                            data.icon
                        );
                    }
                },
                error: function(data) {
                    $("#loader").hide();
                    var stream = data.responseJSON.errors.stream;

                    $('.stream-validation').html(stream);
                }
            });
        });
    });

    function homeResult() {
        $.ajax({
            type: 'get',
            url: base_url + 'stream',
            data: {},
            success: function(result) {
                $('.result').html(result.html);
            },
            error: function() {}
        });
    }

    $(document).on('click', '.status', function() {
        var id = $(this).val();
        $("#loader").show();
        $.ajax({
            type: "post",
            data: {
                id: id
            },
            url: base_url + "stream/stream-status-change",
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

    $(document).on('click', '.editStream', function(e) {
        e.preventDefault();
        $('.stream-validation').html('');
        $('.modal-title').text('Edit Specialisation');
        $('.waves-light').text('Update');
        $("#loader").show();
        var id = $(this).data('id');
        $('.formSubmit').data('content', 'stream/stream-update/' + id);

        $.ajax({
            type: "get",
            url: base_url + 'stream/stream-edit/' + id,
            data: {},
            success: function(res) {
                $('#streamModal').modal('show');
                $("#loader").hide();
                console.log(res);
                var result = res.data;
                var stream = result.name;
                var id = result.id;

                $('.stream').val(stream);
                $('.id').val(id);
            },
            error: function(result) {
                $("#loader").hide();
            }
        })
    });

    $(document).on('click', '.deleteStream', function(e) {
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
                    url: base_url + 'stream/stream-delete/' + id,
                    data: {},
                    success: function(response) {
                        homeResult();
                        $('#myTable-courese').DataTable().ajax.reload();
                        if (response.status == false) {
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: response.icon,
                                confirmButtonText: "OK"
                            })
                        } else {
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: response.icon,
                                confirmButtonText: "OK"
                            }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                        }
                    }
                });
            }
        })
    });
</script>
@endsection