@extends('admin.layout.app')
@section('title')
{{ 'Service Application | Flyoverind' }}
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
                    <h4 class="mb-sm-0 font-size-18">Service Application</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Application List</li>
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
                            <h5 class="mb-0 card-title flex-grow-1">Service Application Lists</h5>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-3 align-middle nowrap" id="myTable-service">
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th scope="col" style="text-align: left;">No</th>
                                                <th scope="col">User Name</th>
                                                <th scope="col" style="text-align: left;">Phone Number</th>
                                                <th scope="col">country</th>
                                                <th scope="col">Service Type</th>
                                                @can('service-application-modify')
                                                <th scope="col" width="150px">Status</th>
                                                @endcan
                                                <th scope="col" width="20px">Updated By</th>
                                                <th scope="col" style="text-align: left;">Date</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="serviceHtml-result">
                                            @include('admin.service-application.application-result')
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

<!-- Modal -->
<div class="modal fade bs-example-modal-md" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myExtraLargeModalLabel">View Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive" id="metaData">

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

<!-----------------------Ajax----------------------->
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    });

    $(document).on('click', '.viewDetail', function(e) {
        e.preventDefault();
        $('#metaData').empty();
        $("#loader").show();
        var id = $(this).data('id');

        $.ajax({
            type: "get",
            url: base_url + 'application-service/' + id,
            data: {},
            success: function(res) {
                $('#metaData').append(res.data);
                $('#detailModal').modal('show');
                $("#loader").hide();
            },
            error: function(result) {
                $("#loader").hide();
            }
        })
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
            url: base_url + 'application-service/status-change',
            success: function(response) {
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