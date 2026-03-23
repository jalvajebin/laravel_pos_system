@extends('admin.layout.app')
@section('title')
    Course Type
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
                        <h4>Course Type</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">Course Type</li>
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
                                <h5 class="card-title">Course Type List</h5>
                                <div class="top-hd-box-right">
                                    {{-- <p class="text-muted mb-0">Showing <b>1</b> to <b>12</b> of <b>45</b> entries</p> --}}
                                    <div class="top-hd-btns">
                                        @can('course-management-add')
                                            <a href="#" class="btn btn-primary" onclick="addCourseType(1)">Add Course
                                                Type</a>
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
                                    <table id="typeTable" class="table table-bordered mb-3 dt-responsive  nowrap w-100">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col" style="text-align: left; background-color:#d3dae4;">No
                                                </th>
                                                <th scope="col" style="background-color:#d3dae4;">Course Type</th>

                                                <th scope="col" style="background-color:#d3dae4;">Created
                                                    By</th>
                                                <th scope="col" style="background-color:#d3dae4;">Updated
                                                    By</th>
                                                @can('course-management-modify')
                                                    <th scope="col" style="background-color:#d3dae4;">Status
                                                    </th>
                                                @endcan
                                                @if (auth()->user()->can('course-management-modify') || auth()->user()->can('course-management-delete'))
                                                    <th scope="col" style="background-color:#d3dae4;">
                                                        Action</th>
                                                @endif

                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>



        </div>
    </div>

    <div class="modal fade bs-example-modal-xl" id="courseTypeModal" tabindex="-1" role="dialog"
        aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title typeTitle" id="myExtraLargeModalLabel">Add Course Type </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="courseTypeForm">
                    @csrf
                    <input type="hidden" class="id" name="id" id="id">
                    <div class="modal-body">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="name">Course Type<span style="color:#ff0000">*</span></label>
                                <input id="name" name="name" type="text" class="form-control"
                                    placeholder="Course Type">
                                <span class="name_validation error-validation" style="color: red;"></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary waves-effect waves-light" id="typeButton">Add Course
                            Type</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('js')
    @include('admin.course-type.js.datatable')
    <script>
        function addCourseType(value) {

            if (value == 3) {
                $("#courseTypeModal").modal('hide');

            } else {
                $("#courseTypeModal").modal('show');
                if (value == 1 || value == 3) {
                    $("#id").val('');
                    $(".typeTitle").text("Add Course Type");
                    $("#courseTypeForm")[0].reset();
                    $("#typeButton").text("Add Course Type");
                } else {
                    $(".typeTitle").text("Update Course Type");
                    $("#typeButton").text("Update Course Type");
                }
            }


        }


        $("#courseTypeForm").on('submit', function(e) {
            e.preventDefault();

            $(".error-validation").html('');
            var formData = new FormData($("#courseTypeForm")[0]);
            $.ajax({
                type: 'POST',
                url: '{{ route('coursetype.add') }}',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $("#loader").show();
                },
                complete: function() {
                    $("#loader").hide();
                },
                success: function(data) {
                    $("#loader").hide();
                    var message = data.message;
                    if (data.success == true) {
                        $('#typeTable').DataTable().ajax.reload();
                        $("#courseTypeForm")[0].reset();
                        $("#loader").hide();
                        addCourseType(3);
                        alertMessage(message, 'success');
                        $('#typeTable').DataTable().ajax.reload();
                    } else {
                        alertMessage(message, 'warning');
                    }
                },
                error: function(data) {
                    $("#loader").hide();
                    $(".name_validation").html(data.responseJSON.errors.name);
                }
            });
        });

        $("#name").on('input', function() {
            $(".name_validation").html("");
        });


        function statusChange(id, status) {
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
                url: "{{ route('university.status') }}",
                success: function(response) {
                    if (response.success == true) {
                        alertify.set('notifier', 'position', 'top-right');
                        alertify.success(response.message, 1);
                    } else {
                        alertMessage(response.message, 'warning');
                    }
                    $('#typeTable').DataTable().ajax.reload();
                },
                error: function() {
                    $('#typeTable').DataTable().ajax.reload();
                    console.log('error');
                }
            })
        }



        function editType(id) {
            let route = "{{ route('coursetype.get', ':id') }}";
            route = route.replace(':id', id);
            $.ajax({
                type: 'GET',
                url: route,
                success: function(data) {
                    $("#id").val(data.id);
                    $("#name").val(data.name);
                    addCourseType(2);
                },
                error: function(data) {}
            });
        }

        function deleteType(id, element = null) {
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
                    let route = "{{ route('coursetype.delete', ':id') }}?_token={{ csrf_token() }}"
                    route = route.replace(':id', id);
                    formData = new FormData();
                    formData.append('_token', "{{ csrf_token() }}");
                    formData.append('id', id);
                    $.ajax({
                        type: 'DELETE',
                        url: route,
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        beforeSend: function() {
                            $("#loader").show();
                        },
                        complete: function() {
                            $("#loader").hide();
                        },
                        success: function(data) {
                            $("#loader").hide();
                            if (data.success == false) {
                                alertMessage(data.message, 'warning');
                            } else {
                                alertMessage(data.message, 'success');
                                $('#typeTable').DataTable().ajax.reload();
                            }
                        },
                        error: function(data) {
                            $("#loader").hide();
                        }
                    });
                }
            })
        }
    </script>
@endsection
