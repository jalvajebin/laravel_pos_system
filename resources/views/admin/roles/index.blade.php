@extends('admin.layout.app')
@section('css')
    <!--data table CSS -->
    {{-- <link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css"> --}}
@endsection
@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Role Management</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active">Role List</li>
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
                                <h5 class="mb-0 card-title flex-grow-1">Role Lists</h5>
                                @can('role-permission-create')
                                    <div class="flex-shrink-0">
                                        <a class="btn btn-primary create-modal" id="create-modal">Add Role</a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-3 align-middle nowrap" id="myTable">
                                            <thead>
                                                <tr>
                                                    <th scope="col" width="20px" style="background-color:#d3dae4;">No
                                                    </th>
                                                    <th scope="col" style="background-color:#d3dae4;">Role</th>
                                                    <th scope="col" width="20px" style="background-color:#d3dae4;">
                                                        Created By</th>
                                                    <th scope="col" width="20px" style="background-color:#d3dae4;">
                                                        Updated By</th>
                                                    @if (auth()->user()->can('role-permission-edit') || auth()->user()->can('role-permission-delete'))
                                                        <th scope="col" width="20px" style="background-color:#d3dae4;">
                                                            Action</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody class="role-result">
                                                @include('admin.roles.role-result')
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

    <div class="modal fade bs-example-modal-xl" id="roleModal" tabindex="-1" role="dialog"
        aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myExtraLargeModalLabel">Basic Information
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" id="role_form" class="formSubmit">
                        @csrf
                        <div class="modal-body">

                            <div class="panel-body">

                                <table id="new-role" class="table table-bordered table-hover">
                                    <tbody>
                                        <tr>
                                            <td class="bg-clr">Role <span style="color: red;"> *</span></td>
                                            <td>
                                                <input type="text" name="name" class="form-control name"
                                                    placeholder="Enter Role" autocomplete="off">
                                                <span class="name-validation error-validation" style="color:red;"></span>

                                            </td>
                                        </tr>

                                        {{-- <tr>
                                            <td class="bg-clr">Description </td>
                                            <td>
                                                <input type="text" name="description" class="form-control description"
                                                    autocomplete="off">
                                                <span class="error-validation"></span>

                                            </td>
                                        </tr> --}}

                                    </tbody>
                                </table>

                                <div class="col-md-12">

                                    <div class="row">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Select All</th>
                                                    <th colspan="4">
                                                        <input type="checkbox" class="selectAll" id="selectAll">
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th width="20%">Permission Name</th>
                                                    <th width="7%">Read</th>

                                                    <th width="7%">Add</th>

                                                    <th width="7%">Modify</th>

                                                    <th width="7%">Delete</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <span class="permission-error error-validation" style="color: red;"></span>



                                                @if ($permissions)
                                                    @php
                                                        $pids = [];
                                                        $pids2 = [];
                                                    @endphp
                                                    @for ($i = 0; $i < $permisionCount; $i++)
                                                        <tr>
                                                            <th>{{ rolePages()[$i] }}</th>
                                                            @php
                                                                $c1 = 0;
                                                            @endphp
                                                            @foreach ($permissions as $key => $permision)
                                                                @if (!in_array($permision->id, $pids))
                                                                    <td>
                                                                        <input type="checkbox" name="permission[]"
                                                                            value="{{ $permision->name }}" class="myCheck">

                                                                    </td>
                                                                    @php
                                                                        $c1++;
                                                                        array_push($pids, $permision->id);
                                                                    @endphp
                                                                    @if ($c1 == 4)
                                                                        @break
                                                                    @endif
                                                                @endif
                                                            @endforeach
                                                        </tr>
                                                    @endfor
                                                @endif

                                            </tbody>

                                        </table>

                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary waves-effect"
                                data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary waves-effect waves-light" id="state-btn">Save
                            </button>
                        </div>
                    </form>
                </div>
                <!-- <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary waves-effect waves-light">Save
                                                changes</button>
                                        </div> -->
            </div>
        </div>
        <!-- ---------------------------------------------------------------------------------------- -->

    </div>

    <div class="modal fade bs-example-modal-xl" id="EditRoleModal" tabindex="-1" role="dialog"
        aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myExtraLargeModalLabel">Edit Role
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="viewRender">


                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- ---------------------------------------------------------------------------------------- -->
@endsection
@section('js')
    <!--data table JavaScript -->
    {{-- <script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> --}}
    <script>
        $(document).ready(function() {

            $('#myTable').DataTable();
            $('.selectAll').change(function() {
                $('.myCheck').prop('checked', this.checked);
            });

        });
    </script>
    <script>
        $('.create-modal').on('click', function() {
            $('#roleModal').modal('show');
            $('.modal-title').text('Add Roles');
            $('#role_form').trigger("reset");
            $('#role_form').data('content', 'role-permission/role-create');
            $('.error-validation').html('');

        })
    </script>
    <script type="text/javascript">
        $(document).ready(function(e) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            //modal validation reset
            $('.error-validation').html('');
            $(document).on('submit', '#role_form', function(e) {
                e.preventDefault();
                $("#loader").show();
                var dataContent = $(this).data('content');
                var formData = new FormData(this);
                $('.name-validation').html('');
                $('.description-validation').html('');
                //store  
                $.ajax({
                    type: 'post',
                    url: base_url + dataContent,
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    //sweet alert
                    success: function(data) {
                        roleResult();
                        $("#role_form")[0].reset();
                        $("#roleModal").modal('hide');
                        $('#EditRoleModal').modal('hide');
                        $("#loader").hide();
                        /**********status Msg***********/
                        var message = data.message;


                        if (data.status == true)

                        {

                            Swal.fire(

                                '',

                                message,

                                'success'

                            );

                        } else if (data.status == false) {

                            Swal.fire(

                                '',

                                message,

                                'error'

                            );

                        }
                        /**********status Msg***********/
                        console.log(data.message);
                    }, //end sweet alert// validation
                    error: function(data) {
                        $("#loader").hide();
                        var name = data.responseJSON.errors.name;
                        var description = data.responseJSON.errors.description;
                        //var permission = data.responseJSON.errors.permission;
                        $('.name-validation').html(name);
                        $('.description-validation').html(description);
                        //$('.permission-validation').html(permission);
                    } //end validation
                });
            });
        });

        function roleResult() {
            $.ajax({

                type: 'get',
                url: base_url + 'role-permission',
                data: {},
                success: function(result) {
                    $('.role-result').html(result.rolesHtml);
                },
                error: function() {

                }
            });
        }
    </script>
    <script>
        $(document).on('click', '.edit_role', function(e) {
            e.preventDefault();
            $("#loader").show();
            var id = $(this).data('id');
            // $('#role_form').data('content', 'roles/role-update/' + id);
            $.ajax({
                type: "get",
                url: base_url + 'role-permission/role-edit/' + id,
                data: {},
                success: function(res) {
                    $('#EditRoleModal').modal('show');
                    $("#loader").hide();
                    $('.viewRender').html(res.html);
                },
                error: function(result) {
                    $("#loader").hide();
                }
            })
        });
    </script>
    <script>
        // delete employee ajax request
        $(document).on('click', '.delete_role', function(e) {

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
                        url: base_url + 'role-permission/role-delete/' + id,

                        data: {},
                        success: function(response) {
                            console.log(response);

                            // Swal.fire(
                            //     'Deleted!',
                            //     'Your file has been deleted.',
                            //     'success'
                            // )

                            var message = response.message;
                            if (response.status == true)

                            {

                                Swal.fire(

                                    '',

                                    message,

                                    'success'

                                );

                            } else if (response.status == false) {

                                Swal.fire(

                                    '',

                                    message,

                                    'error'

                                );

                            }

                            roleResult();
                        }
                    });
                }
            })
        });
        //end delete
    </script>
@endsection
