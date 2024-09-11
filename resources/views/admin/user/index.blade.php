@extends('admin.layout.app')
@section('title')
@endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .image-btn {
        background: #368c93;
        color: #fff;
        border: 1px solid #fff;
        border-radius: 5px;
        width: 100%;
        height: 40px;
        font-size: 14px;
        font-weight: 600;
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
                    <h4 class="mb-sm-0 font-size-18">User Management</h4>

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
                            <h5 class="mb-0 card-title flex-grow-1">User Lists</h5>
                            @can('settings-add')
                            <div class="flex-shrink-0">
                                <a class="btn btn-primary create-modal" id="create-modal">Add User</a>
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
                                        <thead style="background-color:#d3dae4;">
                                            <tr>
                                                <th width="20px" scope="col">No</th>
                                                <th scope="col">User</th>
                                                <th scope="col">Role</th>
                                                @can('settings-modify')
                                                <th width="20px" scope="col">Status</th>
                                                @endcan
                                                <th width="30px" scope="col">Created by</th>
                                                <th width="30px" scope="col">Updated by</th>
                                                @if(auth()->user()->can('settings-modify') || auth()->user()->can('settings-delete'))
                                                <th width="20px" scope="col">Action</th>
                                                @endcan
                                            </tr>
                                        </thead>
                                        <tbody class="result">
                                            @include('admin.user.user-result')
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

<div class="modal fade bs-example-modal-xl" id="userModal" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myExtraLargeModalLabel">Basic Information
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="formSubmitUser" data-content=" " id="formSubmitUser">
                    @csrf
                    <input type="hidden" class="user_id" name="user_id" id="user_id">
                    <input type="hidden" class="auth_user" value="{{ Auth::user()->id }}">

                    <div class="modal-body p-4">

                        <table id="new-role" class="table table-bordered table-hover">

                            <tbody>

                                <tr>
                                    <td class="bg-clr" style="width: 25px;"> <label for="title">Name</label></td>
                                    <td>
                                        <input type="text" name="name" class="form-control name" placeholder="Name">
                                        <span class="name-validation error-validation" style="color: red;"></span>


                                    </td>
                                </tr>


                                <tr>
                                    <td class="bg-clr" style="width: 25px;"> <label for="title">Email<span style="color:#ff0000">*</span></label></td>
                                    <td>
                                        <input type="text" name="email" id="email" class="form-control email">
                                        <span class="email-validation error-validation" style="color: red;"></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="bg-clr" style="width: 25px;"> <label for="title">Phone Number<span style="color:#ff0000">*</span></label></td>
                                    <td>
                                        <input type="phone" name="phone" id="phone" class="form-control phone">
                                        <span class="phone-validation error-validation" style="color: red;"></span>
                                    </td>
                                </tr>
                                <tr id="Password_tr">
                                    <td class="bg-clr" style="width: 25px;"> <label for="title">Password<span style="color:#ff0000">*</span></label></td>
                                    <td>
                                        <input type="password" name="password" id="password" class="form-control password">
                                        <span class="password-validation error-validation" style="color: red;"></span>
                                    </td>
                                </tr>
                                <tr id="ConfirmPassword_tr">
                                    <td class="bg-clr">Confirm Password </td>
                                    <td>
                                        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password">
                                        <span class="confirm_password-validation error-validation" style="color: red;"></span>

                                    </td>
                                </tr>


                                <tr id="role_tr">
                                    <td class="bg-clr" style="width: 25px;"> <label for="title">Role<span style="color:#ff0000">*</span></label></td>
                                    <td>
                                        <select name="role_id" id="role_id" class="form-control role_id">
                                            <option value=" ">Select Role</option>
                                            @if ($roles)
                                            @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        <span class="role_id-validation error-validation" style="color: red;"></span>
                                    </td>
                                </tr>
                                <tr>

                                    <td class="bg-clr" style="width: 25px;"> <label for="title">Image<span style="color:#ff0000">*</span></label></td>
                                    <td>
                                        <small class="text-red">Size Recommended: 100x100 px <br> Maximum File Size
                                            Limit is 2MB</small>
                                        <div class="form-group mb-1">
                                            <div class="file-upload">

                                                <div class="file-upload-content" style="display: block;">
                                                    <img class="file-upload-image image_class" alt="image" id="imageThumb" style="width: -webkit-fill-available;height:100px; width:100px;object-fit: contain;">
                                                </div>


                                                <div class="image-upload-wrap" style="display: none;">
                                                    <input class="file-upload-input-banner image" type="file" id="image" name="image" onchange="readURLdirector(this);" accept="image">

                                                </div>
                                                <span class="image-validation error-validation" style="color: red;"></span>
                                            </div>
                                        </div>
                                        <button class="file-upload-btn image-btn" type="button" onclick="$('.file-upload-input-banner').trigger( 'click' )">Select
                                            Image</button>


                                    </td>

                                </tr>

                                <!-- <tr>
                                                    <td class="bg-clr" style="width: 25px;"> <label for="title">Description<span style="color:#ff0000">*</span></label></td>
                                                    <td>
                                                        <input type="text" name="description_en" id="description_en" class="form-control description_en" placeholder="Short Description">
                                                        <span class="description_en-validation error-validation" style="color: red;"></span>
                                                    </td>
                                                </tr> -->

                            </tbody>
                        </table>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary waves-effect waves-light upload-image" id="add_gallery_btn">Save
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
@section('js')
<script>
    $(document).ready(function() {

        $('#myTable').DataTable();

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
            $('#userModal').modal('show');
            $('.modal-title').text('Add New User');
            $('#add_banner_btn').text('Add New');
            $('#formSubmitUser').trigger("reset");
            $('.image_class').attr('src', '');
            $('#formSubmitUser').data('content', 'user/user-create');
            $('.error-validation').html('');
            $('.image_class').attr('src', base_url + noImage);
            $('#Password_tr').show();
            $('#ConfirmPassword_tr').show();
            $('#role_tr').show();
        })


        $('#image').change(function() {
            let reader = new FileReader();
            reader.onload = (e) => {

                $('.image_class').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        });
        $('#formSubmitUser').submit(function(e) {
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

                    $("#formSubmitUser")[0].reset();
                    $('.image_class').attr('src', '');
                    $("#userModal").modal('hide');

                    userResult();
                    $("#loader").hide();

                    console.log(data.message);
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

                },
                error: function(data) {
                    $("#loader").hide();
                    console.log(data.responseJSON.errors);
                    var name = data.responseJSON.errors.name;
                    var email = data.responseJSON.errors.email;
                    var password = data.responseJSON.errors.password;
                    var phone = data.responseJSON.errors.phone;
                    var image = data.responseJSON.errors.image;
                    var role_id = data.responseJSON.errors.role_id;
                    var confirm_password = data.responseJSON.errors.confirm_password;
                    $('.name-validation').html(name);
                    $('.email-validation').html(email);
                    $('.password-validation').html(password);
                    $('.phone-validation').html(phone);
                    $('.image-validation').html(image);
                    $('.role_id-validation').html(role_id);
                    $('.confirm_password-validation').html(confirm_password);


                }
            });
        });
    });


    function userResult() {
        $.ajax({

            type: 'get',
            url: base_url + 'user',
            data: {},
            success: function(result) {
                $('.result').html(result.userHtml);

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
        // alert(id);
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
                    url: base_url + 'user/user-delete/' + id,

                    data: {},
                    success: function(response) {
                        console.log(response);

                        Swal.fire(
                            'Deleted!',
                            'Your file has been deleted.',
                            'success'
                        )
                        userResult();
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
        $('.modal-title').text('Edit User');
        $('#add_banner_btn').text('Update');
        var noImage = 'admin/images/no-image.png';
        $('.image_class').attr('src', base_url + noImage);
        $("#loader").show();
        var id = $(this).data('id');
        $('#formSubmitUser').data('content', 'user/user-update/' + id);

        $.ajax({
            type: "get",
            url: base_url + 'user/user-edit/' + id,
            data: {},

            success: function(res) {

                //   console.log(noImage);
                $("#loader").hide();
                console.log(res.data);
                var result = res.data;
                var name = result.name;
                var email = result.email;
                var phone = result.phone;
                var role_id = result.role_id;
                var user_id = result.id;
                // alert(user_id);
                $('.name').val(name);
                $('.email').val(email);
                $('.phone').val(phone);
                $('.role_id').val(role_id);
                $('.user_id').val(user_id);
                $('#userModal').modal('show');
                $('#Password_tr').hide();
                $('#ConfirmPassword_tr').hide();

                var authUser = $('.auth_user').val();

                if (user_id == authUser) {

                    $('#role_tr').hide();
                } else {
                    $('#role_tr').show();
                }

                if (res.data.image) {
                    console.log(res.data.image);
                    $('#imageThumb').attr('src', result.image)
                    // var url = res.data.user_images.thumbnail;
                    // $('#imageThumb').attr("src", url);
                }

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
            url: base_url + "user/status-change",


            success: function(response) {

                alertify.set('notifier', 'position', 'top-right');
                alertify.success(response.status,1);

            },
            error: function() {
                console.log('error');
            }
        })
    })
</script>
@endsection