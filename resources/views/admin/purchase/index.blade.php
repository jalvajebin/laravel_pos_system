@extends('admin.layout.app')
@section('title')
    {{ 'Course Management | Flyoverind' }}
@endsection
@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/css/bootstrap-switch-button.min.css"
        rel="stylesheet">
    <style>
        .popular_but {
            color: #ffffff;
            background-color: rgb(228 125 193 / 76%);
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
                        <h4 class="mb-sm-0 font-size-18">Course Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">Course Management</li>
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
                                <h5 class="mb-0 card-title flex-grow-1">Course Lists</h5>
                                @can('course-management-add')
                                    <div class="flex-shrink-0">
                                        <a href="{{ url('purchase/create') }}" class="btn btn-success">Add Course</a>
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
                                            <table class="table table-bordered mb-3 align-middle nowrap"
                                                id="myTable-courese" style="width:100% !important">
                                                <thead style="background-color:#d3dae4;">
                                                    <tr>
                                                        <th scope="col" width="10px">No</th>
                                                        <th scope="col" width="20px">Image</th>
                                                        <th scope="col">Course Name</th>
                                                        <th scope="col">University</th>
                                                        <th scope="col">Country</th>
                                                        <th scope="col">Total Fees</th>

                                                        <th scope="col" width="20px">Created By</th>
                                                        <th scope="col" width="20px">Updated By</th>
                                                        @can('course-management-modify')
                                                            <th scope="col" width="10px">Status</th>
                                                        @endcan
                                                        @if (auth()->user()->can('course-management-modify') || auth()->user()->can('course-management-delete'))
                                                            <th scope="col">Action</th>
                                                        @endcan
                                                </tr>
                                            </thead>

                                            {{-- <tbody class="result-course">
                                                @include('admin.course.course-result')
                                            </tbody> --}}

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
<div class="modal fade" id="applyJobs" tabindex="-1" aria-labelledby="applyJobsLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="applyJobsLabel">Apply For This Job</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#!">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="fullnameInput" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="fullnameInput"
                                    placeholder="Enter your name">
                            </div>
                        </div><!--end col-->
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="emailInput" class="form-label">Email</label>
                                <input type="email" class="form-control" id="emailInput"
                                    placeholder="Enter your email">
                            </div>
                        </div><!--end col-->
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="phoneNumberInput" class="form-label">Phone Number</label>
                                <input type="email" class="form-control" id="phoneNumberInput"
                                    placeholder="Enter your number">
                            </div>
                        </div><!--end col-->
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="uploadResume" class="form-label">Upload Resume</label>
                                <input type="file" class="form-control" id="uploadResume"
                                    placeholder="Upload resume">
                            </div>
                        </div><!--end col-->
                        <div class="col-lg-12">
                            <div class="mb-4">
                                <label for="messageInput" class="form-label">Message</label>
                                <textarea class="form-control" id="messageInput" rows="3" placeholder="Enter your message"></textarea>
                            </div>
                        </div><!--end col-->
                        <div class="col-lg-12">
                            <div class="text-end">
                                <button class="btn btn-success">Send Application <i
                                        class="bx bx-send align-middle"></i></button>
                                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/dist/bootstrap-switch-button.min.js">
</script>
<script>
    // get list 
    function subcategoryResult() {
        $.ajax({
            type: 'get',
            url: base_url + 'course',
            data: {},
            success: function(result) {
                $('.result-course').html(result.html);
            },
            error: function() {}
        });
    }

    // change status
    function statusChange(id) {
        $("#loader").show();
        $.ajax({
            type: "post",
            data: {
                id: id
            },
            url: base_url + "course/course-status-change",
            success: function(response) {
                $("#loader").hide();
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message, 1);
            },
            error: function() {
                $("#loader").hide();
                console.log('error');
            }
        })
    }

    // delete
    $(document).on('click', '.delete_course', function(e) {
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
                    url: base_url + 'course/course-delete/' + id,
                    data: {},
                    success: function(response) {
                        subcategoryResult();
                        if (response.status == false) {
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: response.icon,
                                confirmButtonText: "OK"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = '/course';
                                }
                            });
                        } else {
                            Swal.fire({
                                title: response.title,
                                text: response.message,
                                icon: response.icon,
                                confirmButtonText: "OK"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = '/course';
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
