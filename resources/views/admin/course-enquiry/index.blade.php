@extends('admin.layout.app')
@section('title')
{{ "Course Management | Flyoverind" }}
@endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .form-select option {
        color: var(--bs-gray-700);
        background-color: var(--bs-custom-white);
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
                    <h4 class="mb-sm-0 font-size-18">Course Enquiry</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Course Enquiry</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->
        <!-- end row -->
        <div class="row university_list">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body border-bottom">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 card-title flex-grow-1">Course Enquiry Lists</h5>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle nowrap" id="myTable-service">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col" width="10px;">No</th>
                                                <th scope="col">User</th>
                                                <th scope="col">Course</th>
                                                <th scope="col">University</th>
                                                <th scope="col" width="10px;">Phone Number</th>
                                                <th scope="col">Available Time</th>
                                                <th scope="col">Language</th>
                                                @can('course-management-modify')
                                                <th scope="col">Status</th>
                                                @endcan
                                                <th scope="col">Updated By</th>
                                                <th scope="col" style="text-align: left;">Date</th>
                                                <!-- <th scope="col">Action</th> -->
                                            </tr>
                                        </thead>
                                        <tbody class="courseHtml-result">
                                            @include('admin.course-enquiry.enquiry-result')
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> <!-- container-fluid -->
</div>
@endsection


@section('js')

<script>
    $(document).ready(function() {
        $('#myTable-service').DataTable();
    });
</script>
<!-----------------------Status Change Ajax----------------------->
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    });
    $(document).on('change', '.status', function() {
        var id = $(this).data('id');
        var val = $(this).val();
        var color;
        $("#loader").show();
        switch (val) {
            case '1':
                color = '#41ac85';
                break;
            case '2':
                color = '#a13636';
                break;
        }
        $.ajax({
            type: "post",
            data: {
                id: id,
                value: val
            },
            url: base_url + 'enquiry/status-change',
            success: function(response) {
                console.log(response);
                $("#loader").hide();
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message,1);
                $('#status' + id).css('background-color', color);
                var username = response.username;
                const modStr = username[0].toUpperCase() + username.slice(1);
                $('.user' + id).html(modStr);
            },
            error: function() {
                $("#loader").hide();
                console.log('error');
            }
        })
    });
</script>

@endsection