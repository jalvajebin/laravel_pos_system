@extends('admin.layout.app')
@section('title')
{{ "Country Management | Flyoverind" }}
@endsection
@section('css')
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
                    <h4 class="mb-sm-0 font-size-18">Add New Country</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Country Details</a>
                            </li>
                            <li class="breadcrumb-item active">Add Country Details</li>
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
                                                <label for="formFile" class="form-label">Country
                                                    flag</label> &nbsp; <small class="text-red" style="color: red;">Size Recommended: 50x50px  ,&nbsp; Maximum File Size Limit is 2MB</small>
                                                <input class="form-control" type="file" id="formFile" name="image" class="image">
                                                <span class="image-validation error-validation" style="color: red;"></span>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="mb-3">
                                        <label for="productname">Country Name</label>
                                        <input id="productname" name="country_name" type="text" class="form-control country_name" placeholder="Country Name">
                                        <span class="country_name-validation error-validation" style="color: red;"></span>

                                    </div>

                                    {{-- <div class="mb-3">
                                        <label for="visa_requirements_description">Visa Requirements Description</label>
                                        <textarea class="form-control visa_requirements_description" name="visa_requirements_description" id="visa_requirements_description" rows="5" placeholder="Visa Requirements Description"></textarea>
                                        <span class="visa_requirements_description-validation error-validation" style="color: red;"></span>

                                    </div> --}}
                                    <div class="mb-3">
                                        <label for="country_description">Country Description</label>
                                        <textarea class="form-control country_description" name="country_description" id="country_description" rows="5" placeholder="Country  Description"></textarea>
                                        <span class="country_description-validation error-validation" style="color: red;"></span>

                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="manufacturername">Country CODE</label>
                                        <input id="manufacturername" name="country_code" type="text" class="form-control country_code" placeholder="Country CODE">
                                        <span class="country_code-validation error-validation" style="color: red;"></span>

                                    </div>
                                    <div class="mb-3">
                                        <label for="currency">Currency</label>
                                        <input id="currency" name="currency" type="text" class="form-control currency" placeholder="Country Currency">
                                        <span class="currency-validation error-validation" style="color: red;"></span>

                                    </div>
                                    <div class="mb-3">
                                        <label for="populer">Is Popular</label>
                                        <br>
                                        <input type="checkbox" id="populer" class="populer" data-toggle="switchbutton" data-onlabel="Yes" data-offlabel="No">
                                    </div>


                                </div>
                            </div>

                            <div class="d-flex flex-wrap left_side gap-2">
                                <button type="submit" class="btn btn-primary waves-effect waves-light btn-x">Add </button>
                                <a href="{{url('country')}}"><button type="button" class="btn btn-secondary waves-effect waves-light btn-x">Cancel</button></a>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>

        

    </div>  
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
        CKEDITOR.replace('country_description', {
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        });
        CKEDITOR.replace('visa_requirements_description', {
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        });
        // CKEDITOR.replace('description_one_en', {
        //   format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        // });
        // CKEDITOR.replace('description_two_en', {
        //   format_tags: 'p;h1;h2;h3;h4;h5;h6;pre'

        // });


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
            $('#formSubmit').data('content', 'country/country-create');
            var dataContent = $(this).data('content');
            var country_description = CKEDITOR.instances['country_description'].getData();
            // var visa_requirements_description = CKEDITOR.instances['visa_requirements_description'].getData();
            var populer = $('.populer').is(":checked") ? '1' : '0';
            var formData = new FormData(this);
            formData.append('populer', populer);
            formData.append('country_description', country_description);
            // formData.append('visa_requirements_description', visa_requirements_description);

            var id = $(this).data('id');

            $('.image-validation').html('');
            $('.country_name-validation').html('');
            $('.country_code-validation').html('');
            $('.country_description-validation').html('');
            // $('.visa_requirements_description-validation').html('');
            $('.error-validation').html('');

            // CKEDITOR.instances['country_description'].setData('');

            $.ajax({
                type: 'POST',
                url: base_url + dataContent,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,

                success: function(data) {

                    $("#formSubmit")[0].reset();
                    $('.image_class').attr('src', base_url + noImage);
                    CKEDITOR.instances['country_description'].setData('');
                    // CKEDITOR.instances['visa_requirements_description'].setData('');


                    $("#loader").hide();

                    console.log(data.message);
                    Swal.fire(
                        'Added!',
                        'New Country Added Successfully!',
                        'success'
                    );
                    $('.error-validation').html('');
                    var url = data.redirect_location;
                    console.log(url);
                    
                    setTimeout(function() {
                        window.location.href = url;
                    }, 1900);

                },
                error: function(data) {
                    $("#loader").hide();
                    console.log(data.responseJSON.errors);
                    var image = data.responseJSON.errors.image;
                    var country_name = data.responseJSON.errors.country_name;
                    // var visa_requirements_description = data.responseJSON.errors.visa_requirements_description;
                    var country_code = data.responseJSON.errors.country_code;
                    var country_description = data.responseJSON.errors.country_description;
                    var currency = data.responseJSON.errors.currency;

                    $('.image-validation').html(image);
                    // $('.visa_requirements_description-validation').html(visa_requirements_description);
                    $('.country_name-validation').html(country_name);
                    $('.country_code-validation').html(country_code);
                    $('.country_description-validation').html(country_description);
                    $('.currency-validation').html(currency);
   
                }
            });
        });
    });
</script>
@endsection