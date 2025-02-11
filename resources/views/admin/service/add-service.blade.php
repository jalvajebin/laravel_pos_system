@extends('admin.layout.app')
@section('title')
{{ "Service Management | Flyoverind" }}
@endsection
@section('css')
@endsection
@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Add New Service</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('service.index') }}">Service Details</a>
                                </li>
                                <li class="breadcrumb-item active">Add Service Details</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title">Basic Information</h4>

                            <form class="serviceModalSubmit" data-content=" " id="serviceModalSubmit">
                                @csrf
                                <input type="hidden" class="country_id" name="country_id" id="country_id">
                                <div class="row">

                                    <div class="col-sm-4">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0 me-3">
                                                <img src="/assets/images/flags/emty.png" alt=""
                                                    class="avatar-md rounded-circle img-thumbnail service_images"
                                                    id="imageThumb">
                                            </div>
                                            <div class="flex-grow-1 align-self-center">
                                                <div class="mb-3">
                                                    <label for="formFile" class="form-label">Service Image</label>
                                                    <input class="form-control service_image" type="file" id="formFile"
                                                        name="service_image" class="service_image" autocomplete="off">
                                                    <span class="service_image-validation error-validation"
                                                        style="color: red;"></span>

                                                </div>

                                            </div>

                                        </div>
                                    </div>

                                    <!-- <div class="col-sm-4">
                                        <div class="mb-3">
                                            <label for="productname">Country </label>
                                            <select class="form-control select2" name="country_id">
                                                <option selected="selected" disabled>Select Country</option> -->
                                                {{-- @foreach ($countries as $country)
                                                    <option value="{{ $country->id }}">{{ $country->country_name }}
                                                    </option>
                                                @endforeach --}}
                                            <!-- </select>
                                            <span class="country_id-validation error-validation" style="color: red;"></span>

                                        </div>
                                    </div> -->
                                    <div class="col-sm-4">
                                        <div class="mb-3">
                                            <label for="">Gender Preference</label>
                                            <select class="select2 form-control" multiple="multiple"  data-placeholder="Select Gender Preferences" name="gender_preferences[]" multiple>
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                                <option value="others">Others</option>
                                            </select>
                                            <span class="gender_preferences-validation error-validation"
                                                style="color: red;"></span>

                                        </div>
                                    </div>
                                    <div class="col-sm-4">

                                        <div class="mb-3">
                                            <label for="service_description">Type</label>
                                            <input id="service_type" name="service_type" type="text"
                                                class="form-control service_type" placeholder="Type" autocomplete="off">
                                            <span class="service_type-validation error-validation"
                                                style="color: red;"></span>

                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="mb-3">
                                            <label for="service_email">Service Name</label>
                                            <input id="service_name" name="service_name" type="text"
                                                class="form-control service_name" placeholder="Service Name"
                                                autocomplete="off">
                                            <span class="service_name-validation error-validation"
                                                style="color: red;"></span>

                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-3">
                                            <label for="service_email">Email</label>
                                            <input id="service_email" name="service_email" type="text"
                                                class="form-control service_email" placeholder="Email" autocomplete="off">
                                            <span class="service_email-validation error-validation"
                                                style="color: red;"></span>

                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-3">
                                            <label for="service_address">Phone</label>
                                            <input id="service_phone" name="service_phone" type="text"
                                                class="form-control service_phone" placeholder="Phone"
                                                autocomplete="off">
                                            <span class="service_phone-validation error-validation"
                                                style="color: red;"></span>

                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-3">
                                            <label for="service_address">Location</label>
                                            <input type="text" name="location" id="location" class="form-control">
                                            <span class="location-validation error-validation" style="color: red;"></span>
                                            <input type="hidden" name="latitude" id="latitude">
                                            <input type="hidden" name="longitude" id="longitude">
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="mb-3">
                                            <label for="service_address">Address</label>
                                            <textarea class="form-control service_address" name="service_address" id="service_address" placeholder="Address"
                                                autocomplete="off"></textarea>
                                            <span class="service_address-validation error-validation"
                                                style="color: red;"></span>

                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="service_description"> Description</label>
                                            <textarea class="form-control service_description" name="service_description" id="service_description"
                                                placeholder="Description"></textarea>
                                            <span class="service_description-validation error-validation"
                                                style="color: red;"></span>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="service_policy"> Policies</label>
                                            <textarea class="form-control service_policy" name="service_policy" id="service_policy"
                                                placeholder="Service Policies" autocomplete="off"></textarea>
                                            <span class="service_policy-validation error-validation"
                                                style="color: red;"></span>

                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap left_side gap-2">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Add </button>
                                    <a href="{{url('service')}}"> <button type="button" class="btn btn-secondary waves-effect waves-light">Cancel</button></a>
                                </div>
                       
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div> <!-- container-fluid -->
    </div>
@endsection

@section('js')
    <script>
        $(function() {
            var toolbar = [
                // [groupName, [list of button]]
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', []],
                // ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['view', ['fullscreen', 'codeview']],
            ]
            CKEDITOR.config.coreStyles_bold = {
                element: 'b',
                overrides: 'strong'
            };
            CKEDITOR.replace('service_description', {
                format_tags: 'p;h1;h2;h3;h4;h5;h6;pre',
                height: 140,
                baseFloatZIndex: 10005,
                removeButtons: 'PasteFromWord'

            });
            CKEDITOR.replace('service_policy', {
                format_tags: 'p;h1;h2;h3;h4;h5;h6;pre',
                height: 140,
                baseFloatZIndex: 10005,
                removeButtons: 'PasteFromWord'

            });
        });
    </script>


    <script type="text/javascript">
        $(document).ready(function(e) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('#formFile').change(function() {
                let reader = new FileReader();
                reader.onload = (e) => {

                    $('.service_images').attr('src', e.target.result);
                }
                reader.readAsDataURL(this.files[0]);
            });
            var noImage = 'assets/images/flags/emty.png';
            $(document).on('submit', '#serviceModalSubmit', function(e) {
                e.preventDefault();
                $("#loader").show();
                $('.error-validation').html('');
                $('#serviceModalSubmit').data('content', 'service/create');
                var dataContent = $(this).data('content');
                var id = $(this).data('id');
                var formData = new FormData(this);
                $.ajax({
                    type: 'POST',
                    url: base_url + dataContent,
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        $("#loader").hide();
                        $("#serviceModalSubmit")[0].reset();
                        $('.service_images').attr('src', base_url + noImage);
                        Swal.fire(
                            'Added!',
                            'New Service Added Successfully!',
                            'success'
                        );
                        var url = data.redirect_url;
                        setTimeout(function() {
                            window.location.href = base_url + url;
                        }, 1000);

                    },
                    error: function(data) {
                        $("#loader").hide();
                        console.log(data.responseJSON.errors);
                        var service_image = data.responseJSON.errors.service_image;
                        var service_name = data.responseJSON.errors.service_name;
                        var service_address = data.responseJSON.errors.service_address;
                        var service_description = data.responseJSON.errors.service_description;
                        var country_id = data.responseJSON.errors.country_id;
                        var service_policy = data.responseJSON.errors.service_policy;
                        var service_email = data.responseJSON.errors.service_email;
                        var service_phone = data.responseJSON.errors.service_phone;
                        var service_type = data.responseJSON.errors.service_type;
                        var gender_preferences = data.responseJSON.errors.gender_preferences;
                        $('.service_image-validation').html(service_image);
                        $('.service_name-validation').html(service_name);
                        $('.service_address-validation').html(service_address);
                        $('.service_description-validation').html(service_description);
                        $('.country_id-validation').html(country_id);
                        $('.service_email-validation').html(service_email);
                        $('.service_policy-validation').html(service_policy);
                        $('.service_phone-validation').html(service_phone);
                        $('.service_type-validation').html(service_type);
                        $('.gender_preferences-validation').html(gender_preferences);
                        $(".location-validation").html(data.responseJSON.errors.location);
                    }
                });
            });
        });
    </script>
@endsection
