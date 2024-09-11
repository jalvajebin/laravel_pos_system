@extends('admin.layout.app')
@section('title')
{{ "Course Management | Flyoverind" }}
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
</style>
@endsection
@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Add Course</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ url('/course') }}">Course Management</a>
                            </li>
                            <li class="breadcrumb-item active">Add Course</li>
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

                        <form class="formSubmit" data-content=" " id="formSubmit">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <img src="/assets/images/flags/emty.png" alt="" class="avatar-md rounded-circle img-thumbnail image_class" id="imageThumb">
                                        </div>
                                        <div class="flex-grow-1 align-self-center">
                                            <div class="mb-3">
                                                <label for="formFile" class="form-label">Course Banner<span style="color:#ff0000">*</span></label>
                                                <input class="form-control" type="file" id="formFile" name="image" class="image">
                                                <span class="image-validation error-validation" style="color:red;"></span>
                                            </div>
                                        </div>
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

                                    <!-- <div class="mb-3">
                                        <label for="intake">Intake<span style="color:#ff0000">*</span></label>
                                        <select class="form-select select2 intake" name="intake[]" id="intake" multiple>
                                            @if($intake)
                                            @foreach($intake as $key=> $value)
                                            <option value="{{$value->id}}">{{$value->month}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        <span class="intake-validation error-validation" style="color:red;"></span>
                                    </div> -->

                                    <div class="mb-3">
                                        <label for="intake">Intake<span style="color:#ff0000">*</span></label>
                                        <select class="select2 form-control intake" multiple="multiple" id="intake" name="intake[]" data-placeholder="Select Intake">
                                            @if($intake)
                                            @foreach($intake as $key=> $value)
                                            <option value="{{$value->id}}">{{$value->month}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        <span class="intake-validation error-validation" style="color:red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="stream">Specialisation<span style="color:#ff0000">*</span></label>
                                        <select class="form-select select2 stream" name="stream" id="stream">
                                            <option value="" selected disabled>Select Stream</option>
                                            @if($stream)
                                            @foreach($stream as $key=> $value)
                                            <option value="{{$value->id}}">{{$value->name}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        <span class="stream-validation error-validation" style="color:red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="duration">Course Duration<span style="color:#ff0000">*</span></label>
                                        <input id="duration" name="duration" type="text" class="form-control duration" placeholder="Course Duration">
                                        <span class="duration-validation error-validation" style="color:red;"></span>
                                    </div>

                                    {{-- <div class="mb-3">
                                        <label for="start_date">Batch Start Date<span style="color:#ff0000">*</span></label>
                                        <input id="start_date" name="start_date" type="date" class="form-control start_date" placeholder="DD/MM/YYY">
                                        <span class="start_date-validation error-validation" style="color:red;"></span>
                                    </div> --}}

                                    <div class="mb-3">
                                        <label for="eligibility">Eligibility Criteria<span style="color:#ff0000">*</span></label>
                                        <textarea class="form-control eligibility" name="eligibility" id="eligibility" rows="5" placeholder="Eligibility Criteria"></textarea>
                                        <span class="eligibility-validation error-validation" style="color:red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="application_process">Application Process</label>
                                        <textarea class="form-control application_process" name="application_process" id="application_process" rows="5" placeholder="Application Process"></textarea>
                                        <span class="application_process-validation error-validation" style="color:red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="visa_process">Visa Process</label>
                                        <textarea class="form-control visa_process" name="visa_process" id="visa_process" rows="5" placeholder="Visa Process"></textarea>
                                        <span class="visa_process-validation error-validation" style="color:red;"></span>
                                    </div>

                                </div>

                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="course_name">Course Name<span style="color:#ff0000">*</span></label>
                                        <input id="course_name" name="course_name" type="text" class="form-control course_name" placeholder="Course Name">
                                        <span class="course_name-validation error-validation" style="color:red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="university">University<span style="color:#ff0000">*</span></label>
                                        <select class="form-select select2 university" name="university" id="university">
                                            <option value="" selected disabled>Select University</option>
                                        </select>
                                        <span class="university-validation error-validation" style="color:red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="time">Course Time<span style="color:#ff0000">*</span></label>
                                        <select class="form-select select2 time" name="time" id="time">
                                            <option value="" selected disabled>Select Time</option>
                                            <option value="Part Time">Part Time</option>
                                            <option value="Full Time">Full Time</option>
                                        </select>
                                        <span class="time-validation error-validation" style="color:red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="type">Course Type<span style="color:#ff0000">*</span></label>
                                        <select class="form-select select2 type" name="type" id="type">
                                            <option value="" selected disabled>Select Course Type</option>
                                            @if($course_type)
                                            @foreach($course_type as $key=> $value)
                                            <option value="{{$value->id}}">{{$value->name}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        <span class="type-validation error-validation" style="color:red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <div style="display: flex; gap:5px;">
                                            <div>
                                                <label for="currency">Select Currency<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2" name="currency" id="currency">
                                                    <option value="" selected disabled>Currency</option>
                                                    @if($country)
                                                    @foreach($country as $key=> $value)
                                                    <option value="{{$value->id}}">{{$value->currency}}</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                                <span class="currency-validation error-validation" style="color:red;"></span>
                                            </div>
                                            <div style="width: 100%">
                                                <label for="fees">Total Fees<span style="color:#ff0000">*</span></label>
                                                <input id="fees" name="fees" type="text" class="form-control fees" placeholder="Total Fees">
                                                <span class="fees-validation error-validation" style="color:red;"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="populer">Is Popular</label>
                                        <br>
                                        <input type="checkbox" id="populer" class="populer" data-toggle="switchbutton" data-onlabel="Yes" data-offlabel="No">
                                    </div>

                                    <div class="mb-3">
                                        <label for="requierd_docs">Course Description<span style="color:#ff0000">*</span></label>
                                        <textarea class="form-control description" name="description" id="description" rows="5" placeholder="Course Description"></textarea>
                                        <span class="description-validation error-validation" style="color:red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="requierd_docs">Required Documents<span style="color:#ff0000">*</span></label>
                                        <textarea class="form-control requierd_docs" name="requierd_docs" id="requierd_docs" rows="5" placeholder="Requierd Documents"></textarea>
                                        <span class="requierd_docs-validation error-validation" style="color:red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="application_process">Flyoverind Services</label>
                                        <textarea class="form-control services" name="services" id="services" rows="5" placeholder="Flyoverind Services"></textarea>
                                        <span class="services-validation error-validation" style="color:red;"></span>
                                    </div>

                                </div>
                            </div>

                            <div class="d-flex flex-wrap left_side gap-2">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Add </button>
                                <a href="/course">
                                    <button type="button" class="btn btn-secondary waves-effect waves-light">Cancel</button>
                                </a>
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
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap-switch-button@1.1.0/dist/bootstrap-switch-button.min.js"></script>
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