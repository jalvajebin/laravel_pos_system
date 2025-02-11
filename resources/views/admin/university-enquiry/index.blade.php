@extends('admin.layout.app')
@section('title')
    {{ 'University Management | Flyoverind' }}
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

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4>University Enquiry</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">University Enquiry</li>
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
                                <h5 class="card-title">University Enquiry List</h5>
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
                                    <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100 mb-3">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col" width="20px;">No</th>
                                                <th scope="col">User</th>
                                                <th scope="col">University</th>
                                                <th scope="col" width="50px;">Phone Number</th>
                                                <th scope="col" width="30px;">Available Time</th>
                                                <th scope="col">Language</th>
                                                @can('university-management-modify')
                                                    <th scope="col" width="150px">Status</th>
                                                @endcan
                                                <th scope="col" width="20px">Updated By</th>
                                                <th scope="col" style="text-align: left;">Date</th>
                                                <!-- <th scope="col">Action</th> -->
                                            </tr>
                                        </thead>
                                        <tbody class="courseHtml-result">
                                            @include('admin.university-enquiry.enquiry-result')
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
                url: base_url + 'university-enquiry/status-change',
                success: function(response) {
                    $("#loader").hide();
                    alertify.set('notifier', 'position', 'top-right');
                    alertify.success(response.message,1);
                    $('#status' + id).css('background-color', color);
                    var username = response.username;
                    // alert(username);
                    const modStr = username[0].toUpperCase() + username.slice(1);
                    // console.log(modStr); // Name
                    // var name=username.capitalize();
                    // alert(name);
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
