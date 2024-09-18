@extends('admin.layout.app')
@section('title')
{{ "Settings | POS" }}
@endsection
@section('css')
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/css/bootstrap-switch-button.min.css" rel="stylesheet">
<style>
    .switch.btn.btn-primary {
        width: 65.4688px !important;
    }

    .select2-container .select2-selection--single {
        height: 37px !important;
    }

    .select2-container .select2-selection--multiple {
        min-height: 37px !important;
    }

    .logo-container {
        text-align: center;
        margin-top: 20px;
    }

    .logo-wrapper {
        position: relative;
        display: inline-block;
        width: 120px;
        height: 120px;
    }

    .logo-image {
        width: 100%;
        height: 100%;
        border: 2px solid #ccc;
        border-radius: 10px;
        object-fit: cover;
    }

    .edit-icon {
        position: absolute;
        top: 5px;
        right: 5px;
        background-color: white;
        border: 1px solid #b1b1b1;
        border-radius: 50%;
        padding: 5px;
        cursor: pointer;
    }

    .edit-icon img {
        width: 16px;
        height: 16px;
    }

    .file-input {
        display: none;
    }

    ul {
        list-style: none;
    }

    .tab-list.active {
        border-bottom: 2px solid #7255ea;
        height: 36px;
    }

    .tab-list a {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 26px !important;
    }
</style>
@endsection
@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page list -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <ul class="d-flex align-items-center m-0 p-0" id="tabs-nav">
                            <li class="tab-list">
                                <a href="#tab1" class="m-2">App Settings</a>
                            </li>
                            <li class="tab-list">
                                <a href="#tab2" class="m-2">Prefixes Settings</a>
                            </li>
                            <li class="tab-list">
                                <a href="#tab3" class="m-2">Email Settings</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page list -->

        <div id="tabs-content">
            <div id="tab1" class="tab-content">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Application Settings</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">App Settings</li>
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

                                <form class="formSubmit" data-content=" " id="formSubmit">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">

                                            <div class="row">
                                                <div class="col-sm-6 col-3">
                                                    <label for="formFile" class="form-label">Change Logo<span style="color:#ff0000">*</span></label>
                                                    <br>
                                                    <div class="logo-wrapper mb-3">
                                                        <img src="/assets/images/flags/emty.png" alt="Logo" class="logo-image avatar-md rounded-circle img-thumbnail image_class" id="logoPreview">
                                                        <div class="edit-icon" onclick="triggerLogoFileInput()">
                                                            <img src="https://img.icons8.com/material-outlined/24/000000/edit.png" alt="Edit">
                                                        </div>
                                                    </div>
                                                    <input type="file" id="logo-input" name="image" class="file-input" accept="image/*" onchange="previewLogo(event)">
                                                </div>
                                                <div class="col-sm-6 col-3">
                                                    <label for="formFile" class="form-label">Change Fav Icon<span style="color:#ff0000">*</span></label>
                                                    <br>
                                                    <div class="logo-wrapper mb-3">
                                                        <img src="/assets/images/flags/emty.png" alt="Logo" class="logo-image avatar-md rounded-circle img-thumbnail image_class" id="favPreview">
                                                        <div class="edit-icon" onclick="triggerFavIconFileInput()">
                                                            <img src="https://img.icons8.com/material-outlined/24/000000/edit.png" alt="Edit">
                                                        </div>
                                                    </div>
                                                    <input type="file" id="fav-input" name="image" class="file-input" accept="image/*" onchange="previewFav(event)">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="duration">Company Phone No<span style="color:#ff0000">*</span></label>
                                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="Company Phone No">
                                                <span class="duration-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="duration">Footer<span style="color:#ff0000">*</span></label>
                                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="Footer">
                                                <span class="duration-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="university">Default Warehouse<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 university" name="university" id="university">
                                                    <option value="" selected disabled>Select Default Warehouse</option>
                                                </select>
                                                <span class="university-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="university">State<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 university" name="university" id="university">
                                                    <option value="" selected disabled>Select State</option>
                                                </select>
                                                <span class="university-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="duration">Postal Code<span style="color:#ff0000">*</span></label>
                                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="Postal Code">
                                                <span class="duration-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>

                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="course_name">Company Name<span style="color:#ff0000">*</span></label>
                                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="Company Name">
                                                <span class="course_name-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="university">Default Currency<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 university" name="university" id="university">
                                                    <option value="" selected disabled>Select Default Currency</option>
                                                </select>
                                                <span class="university-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="course_name">Default Email<span style="color:#ff0000">*</span></label>
                                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="Default Email">
                                                <span class="course_name-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="university">Default Customer<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 university" name="university" id="university">
                                                    <option value="" selected disabled>Select Default Customer</option>
                                                </select>
                                                <span class="university-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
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

                                            <div class="mb-3">
                                                <label for="course_name">City<span style="color:#ff0000">*</span></label>
                                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="City">
                                                <span class="course_name-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="university">Date Formate<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 university" name="university" id="university">
                                                    <option value="" selected disabled>Select Date Formate</option>
                                                </select>
                                                <span class="university-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>

                                        <div class="col-12">

                                            <div class="mb-3">
                                                <label for="application_process">Location Address</label>
                                                <textarea class="form-control services" name="services" id="services" rows="5" placeholder="Location Address"></textarea>
                                                <span class="services-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap left_side gap-2">
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save </button>
                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- start page list -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Clear Cache</h4>
                        </div>
                        <div class="card">
                            <div class="card-body border-bottom">
                                <div class="d-flex align-items-center">
                                    <a href="#" class="btn btn-primary">Clear Cache</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page list -->

            </div>

            <div id="tab2" class="tab-content">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Prefixes Settings</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">Prefixes Settings</li>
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

                                <form class="formSubmit" data-content=" " id="formSubmit">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">

                                            <div class="mb-3">
                                                <label for="duration">Purchases<span style="color:#ff0000">*</span></label>
                                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="Purchases">
                                                <span class="duration-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="duration">Sales<span style="color:#ff0000">*</span></label>
                                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="Sales">
                                                <span class="duration-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="duration">Expense<span style="color:#ff0000">*</span></label>
                                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="Expense">
                                                <span class="duration-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>

                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="course_name">Purchases Returns<span style="color:#ff0000">*</span></label>
                                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="Purchases Returns">
                                                <span class="course_name-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="course_name">Sales Returns<span style="color:#ff0000">*</span></label>
                                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="Sales Returns">
                                                <span class="course_name-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap left_side gap-2">
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save </button>
                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <div id="tab3" class="tab-content">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Email Settings</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>
                                    <li class="breadcrumb-item active">Email Settings</li>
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

                                <form class="formSubmit" data-content=" " id="formSubmit">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">

                                            <div class="mb-3">
                                                <label for="duration">MAIL_MAILER<span style="color:#ff0000">*</span></label>
                                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="MAIL_MAILER">
                                                <span class="duration-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="duration">MAIL_PORT<span style="color:#ff0000">*</span></label>
                                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="MAIL_PORT">
                                                <span class="duration-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="duration">MAIL_USERNAME<span style="color:#ff0000">*</span></label>
                                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="MAIL_USERNAME">
                                                <span class="duration-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="course_name">Sender Name<span style="color:#ff0000">*</span></label>
                                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="Sender Name">
                                                <span class="course_name-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>

                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="course_name">MAIL_HOST<span style="color:#ff0000">*</span></label>
                                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="MAIL_HOST">
                                                <span class="course_name-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="duration">MAIL_ENCRYPTION<span style="color:#ff0000">*</span></label>
                                                <input id="duration" name="duration" type="text" class="form-control duration" placeholder="MAIL_ENCRYPTION">
                                                <span class="duration-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="course_name">MAIL_PASSWORD<span style="color:#ff0000">*</span></label>
                                                <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="MAIL_PASSWORD">
                                                <span class="course_name-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap left_side gap-2">
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save </button>
                                    </div>
                                </form>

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
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/dist/bootstrap-switch-button.min.js"></script>
<script>
    $(document).ready(function() {
        $('#tabs-nav li:first-child').addClass('active');
        $('.tab-content').hide();
        $('.tab-content:first').show();

        // Click function
        $('#tabs-nav li').click(function() {
            $('#tabs-nav li').removeClass('active');
            $(this).addClass('active');
            $('.tab-content').hide();

            var activeTab = $(this).find('a').attr('href');
            $(activeTab).fadeIn();
            return false;
        });
    });
</script>
<script>
    function triggerLogoFileInput() {
        document.getElementById('logo-input').click();
    }

    function previewLogo(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('logoPreview');
            output.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
<script>
    function triggerFavIconFileInput() {
        document.getElementById('fav-input').click();
    }

    function previewFav(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('favPreview');
            output.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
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
        CKEDITOR.replace('visa_process', {
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        });
        CKEDITOR.replace('eligibility', {
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        });
        CKEDITOR.replace('application_process', {
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        });
        CKEDITOR.replace('description', {
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        });
        CKEDITOR.replace('requierd_docs', {
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        });
        CKEDITOR.replace('services', {
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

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
        var noImage = 'assets/images/flags/emty.png';
        $('#formSubmit').trigger("reset");
        CKEDITOR.instances['eligibility'].setData('');
        CKEDITOR.instances['visa_process'].setData('');
        CKEDITOR.instances['application_process'].setData('');
        CKEDITOR.instances['description'].setData('');
        CKEDITOR.instances['requierd_docs'].setData('');
        CKEDITOR.instances['services'].setData('');
        $('.image_class').attr('src', '');
        $('.error-validation').html('');
        $('.image_class').attr('src', base_url + noImage);
        $('#formFile').change(function() {
            let reader = new FileReader();
            reader.onload = (e) => {
                $('.image_class').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        });


        $('#formSubmit').submit(function(e) {
            e.preventDefault();
            $("#loader").show();
            $('#formSubmit').data('content', 'course/course-store');
            var dataContent = $(this).data('content');
            var eligibility = CKEDITOR.instances['eligibility'].getData();
            var visa_process = CKEDITOR.instances['visa_process'].getData();
            var application_process = CKEDITOR.instances['application_process'].getData();
            var description = CKEDITOR.instances['description'].getData();
            var requierd_docs = CKEDITOR.instances['requierd_docs'].getData();
            var services = CKEDITOR.instances['services'].getData();
            var populer = $('.populer').is(":checked") ? '1' : '0';
            var formData = new FormData(this);
            formData.append('populer', populer);
            formData.append('eligibility', eligibility);
            formData.append('visa_process', visa_process);
            formData.append('application_process', application_process);
            formData.append('description', description);
            formData.append('requierd_docs', requierd_docs);
            formData.append('services', services);

            $('.image-validation').html('');
            $('.course_name-validation').html('');
            $('.country-validation').html('');
            $('.stream-validation').html('');
            $('.duration-validation').html('');
            $('.start_date-validation').html('');
            $('.eligibility-validation').html('');
            $('.university-validation').html('');
            $('.type-validation').html('');
            $('.fees-validation').html('');
            $('.time-validation').html('');
            $('.intake-validation').html('');
            $('.visa_process-validation').html('');
            $('.application_process-validation').html('');
            $('.description-validation').html('');
            $('.requierd_docs-validation').html('');
            $('.services-validation').html('');

            $.ajax({
                type: 'POST',
                url: base_url + dataContent,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,

                success: function(data) {
                    console.log(data);
                    $("#formSubmit")[0].reset();
                    $('.image_class').attr('src', '');
                    $("#loader").hide();
                    Swal.fire({
                        title: data.title,
                        text: data.message,
                        icon: data.icon,
                        confirmButtonText: "OK"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '/course';
                        }
                    });
                },
                error: function(data) {
                    $("#loader").hide();
                    console.log(data.responseJSON.errors);
                    var image = data.responseJSON.errors.image;
                    var country = data.responseJSON.errors.country;
                    var course_name = data.responseJSON.errors.course_name;
                    var stream = data.responseJSON.errors.stream;
                    var duration = data.responseJSON.errors.duration;
                    var start_date = data.responseJSON.errors.start_date;
                    var eligibility = data.responseJSON.errors.eligibility;
                    var university = data.responseJSON.errors.university;
                    var type = data.responseJSON.errors.type;
                    var time = data.responseJSON.errors.time;
                    var intake = data.responseJSON.errors.intake;
                    var fees = data.responseJSON.errors.fees;
                    var visa_process = data.responseJSON.errors.visa_process;
                    var description = data.responseJSON.errors.description;
                    var requierd_docs = data.responseJSON.errors.requierd_docs;
                    var currency = data.responseJSON.errors.currency;

                    $('.image-validation').html(image);
                    $('.course_name-validation').html(course_name);
                    $('.country-validation').html(country);
                    $('.stream-validation').html(stream);
                    $('.duration-validation').html(duration);
                    $('.start_date-validation').html(start_date);
                    $('.eligibility-validation').html(eligibility);
                    $('.university-validation').html(university);
                    $('.type-validation').html(type);
                    $('.fees-validation').html(fees);
                    $('.time-validation').html(time);
                    $('.intake-validation').html(intake);
                    $('.visa_process-validation').html(visa_process);
                    $('.description-validation').html(description);
                    $('.requierd_docs-validation').html(requierd_docs);
                    $(".currency-validation").html(currency);
                }
            });
        });
    });

    $('.country').change(function(e) {
        const coundry_id = $(this).val();
        e.preventDefault();
        $("#loader").show();
        $.ajax({
            type: 'GET',
            url: base_url + 'course/get-university',
            data: {
                id: coundry_id
            },
            success: function(data) {
                $("#loader").hide();
                console.log(data);
                var universityList = data.university;
                if (universityList.length == 0) {
                    var sel = $('.university');
                    var selectOption = 'University Not Added Here';
                    sel.html('<option value="" selected disabled>' + selectOption + '</option>');
                } else {
                    var sel = $('.university');
                    var selectOption = 'Select University';
                    sel.html('<option value="" selected disabled>' + selectOption + '</option>');
                    $.each(universityList, function(key, value) {
                        sel.append('<option value=' + value.id + '>' + value.name +
                            '</option>');
                    });
                }
            },
            error: function(data) {
                $("#loader").hide();
            }
        });
    });
</script>
@endsection