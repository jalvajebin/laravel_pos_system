@extends('admin.layout.app')
@section('title')
{{ 'Warehouse | POS' }}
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
                    <h4>Warehouse</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Warehouse</li>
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
                            <h5 class="card-title">Warehouse List</h5>
                            <div class="top-hd-box-right">
                                @can('country-management-add')
                                <a href="#" class="btn btn-primary add-cntry create-modal">Create Warehouse</a>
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
                            <table id="myTable-service" class="table table-bordered mb-3 dt-responsive  nowrap w-100">
                                <thead style="background-color:#d3dae4;">
                                    <tr>
                                        <th scope="col" width="10px"
                                            style="text-align: left; background-color:#d3dae4;">No</th>
                                        <th scope="col" style="background-color:#d3dae4;">State</th>
                                        <th scope="col" style="background-color:#d3dae4;">Country</th>
                                        <th scope="col" width="10px" style="background-color:#d3dae4;">Status
                                        </th>
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Created
                                            By</th>
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">Updated
                                            By</th>
                                        <th scope="col" width="20px" style="background-color:#d3dae4;">
                                            Action</th>
                                    </tr>
                                </thead>
                                <tbody class="state-result">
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

<div class="modal fade bs-example-modal-xl" id="stateModal" tabindex="-1" role="dialog"
    aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header p-4">
                <h5 class="modal-title" id="myExtraLargeModalLabel">
                    Create Warehouse
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="formSubmit" data-content=" " id="formSubmit">
                @csrf
                <input type="hidden" class="state_id" name="state_id" id="state_id">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="course_name">Name<span style="color:#ff0000">*</span></label>
                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="Enter Warehouse Name">
                                <span class="course_name-validation error-validation" style="color:red;"></span>
                            </div>

                            <div class="mb-4">
                                <label for="duration">Phone Number<span style="color:#ff0000">*</span></label>
                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="Enter Phone Number">
                                <span class="duration-validation error-validation" style="color:red;"></span>
                            </div>

                            <div class="mb-4">
                                <label for="course_name">City<span style="color:#ff0000">*</span></label>
                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="Enter City">
                                <span class="course_name-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="mb-4">
                                <label for="course_name">Email<span style="color:#ff0000">*</span></label>
                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="Enter Email Name">
                                <span class="course_name-validation error-validation" style="color:red;"></span>
                            </div>

                            <div class="mb-4">
                                <label for="country">Country<span style="color:#ff0000">*</span></label>
                                <select class="form-select select2 country" name="country" id="country">
                                    <option value="" selected disabled>Select Country</option>
                                    @if($country)
                                    @foreach($country as $key=> $value)
                                    <option value="{{$value->id}}">{{$value->country_name}} ({{$value->country_code}})</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span class="country-validation error-validation" style="color:red;"></span>
                            </div>

                            <div class="mb-4">
                                <label for="course_name">Zip Code<span style="color:#ff0000">*</span></label>
                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="Enter Zip Code">
                                <span class="course_name-validation error-validation" style="color:red;"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-4">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="state-btn">Save </button>
                </div>
            </form>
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
<script type="text/javascript">
    $(document).ready(function(e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var noImage = 'admin/images/no-image.png';

        $('.create-modal').on('click', function() {
            $('#stateModal').modal('show');
            $('.modal-title').text('Create Currency');
            $('#state-btn').text('Save');
            $('#formSubmit').trigger("reset");
            $('#formSubmit').data('content', 'state/state-create');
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
                    $("#stateModal").modal('hide');
                    stateResult();
                    $("#loader").hide();

                    console.log(data.message);
                    var message = data.message;


                    if (data.status == true)

                    {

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
                    console.log(data.responseJSON.errors);
                    var country_id = data.responseJSON.errors.country_id;
                    var state_name = data.responseJSON.errors.state_name;
                    $('.country_id-validation').html(country_id);
                    $('.state_name-validation').html(state_name);

                }
            });
        });
    });


    function stateResult() {
        $.ajax({

            type: 'get',
            url: base_url + 'state',
            data: {},
            success: function(result) {
                $('.state-result').html(result.html);

            },
            error: function() {

            }
        });
    }
</script>
<script>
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
                    url: base_url + 'state/state-delete/' + id,

                    data: {},
                    success: function(response) {
                        console.log(response);
                        stateResult();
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
<script>
    $(document).on('click', '.editIcon', function() {
        $('.error-validation').html('');
        $('.modal-title').text('Edit State');
        $('#state-btn').text('Save Changes');
        $("#loader").show();
        var id = $(this).data('id');
        $('#formSubmit').data('content', 'state/state-update/' + id);

        $.ajax({
            type: "get",
            url: base_url + 'state/state-edit/' + id,
            data: {},
            success: function(res) {
                $('#stateModal').modal('show');
                $("#loader").hide();
                console.log(res.data);
                var result = res.data;
                var country_id = result.country_id;
                var state_name = result.state_name;
                var state_id = result.id;
                $('.country_id').val(country_id);
                $('.state_name').val(state_name);
                $('.state_id').val(state_id);

            },
            error: function(result) {
                $("#loader").hide();
            }

        })

    });
</script>
<script>
    $(document).on('click', '.status', function() {
        // alert("hiiiii");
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
            url: base_url + "state/status-change",


            success: function(response) {

                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.status, 1);

            },
            error: function() {
                console.log('error');
            }
        })
    })
</script>
@endsection