@extends('admin.layout.app')
@section('title')
{{ "Course Application | Flyoverind" }}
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
                    <h4 class="mb-sm-0 font-size-18">Course Application</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Course Application</li>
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
                            <h5 class="mb-0 card-title flex-grow-1">Course Application Lists</h5>
                            <!-- <div class="flex-shrink-0">
                                <a href="{{url('/service/add-service')}}"class="btn btn-primary" id="create-service-modal">Add Service</a>
                            </div> -->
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
                                                    <th scope="col" width="10px">No</th>
                                                    <th scope="col"  >Name</th>
                                                    <th scope="col"  >Course</th>
                                                    <th scope="col"  >University</th>
                                                    @can('course-application-modify')
                                                    <th scope="col">Status</th>
                                                    @endcan
                                                    <th scope="col"  >Phone No</th>
                                                    <th scope="col" width="10px" >Updated By</th>
                                                    <th scope="col" width="10px" >Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="serviceHtml-result">
                                                @include('admin.admission-request.admission-result')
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
                <div class="table-responsive" id="resultData">
                   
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

    $(document).on('click', '.viewDetail', function(e) {
        e.preventDefault();
        $('#resultData').empty();
        $("#loader").show();
        var id = $(this).data('id');

        $.ajax({
            type: "get",
            url: base_url + 'admission/' + id,
            data: {},
            success: function(res) {
                $('#resultData').append(res.data);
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
                color = '#526bbe';
                break;
            case '3':
                color = '#3a868a'
                break;
            case '4':
                color = '#c465cf';
                break;
            case '5':
                color = '#3d6ac3';
                break;
            case '6':
                color = '#1f6d51';
                break;
        }
        $.ajax({
            type: "post",
            data: {
                id: id,
                value: val
            },
            url: base_url + 'admission/status-change',
            success: function(response) {
                $("#loader").hide();
                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.message);
                $('#status'+id).css('background-color', color);
                $('.user' + id).html(response.username);
            },
            error: function() {
                $("#loader").hide();
                console.log('error');
            }
        })
    });
</script>
@endsection