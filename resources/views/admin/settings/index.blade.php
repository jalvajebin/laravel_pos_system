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

    .tab-list {
        margin-left: 10px;
    }

    .tab-list.active {
        border-bottom: 2px solid #14b0c4;
        height: 36px;
    }

    .tab-list.active a {
        color: #14b0c4;
    }

    .tab-list a {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 26px !important;
        color: #8bc75e;
    }

    .tab-list:hover {
        border-bottom: 2px solid #14b0c4;
        height: 36px;
    }


    .tab-list a:hover {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 26px !important;
        color: #14b0c4;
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

                                <form class="formSubmit" data-id="1" id="formSubmit">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">

                                            <div class="row">
                                                <div class="col-sm-6 col-3">
                                                    <label for="formFile" class="form-label">Change Logo<span style="color:#ff0000">*</span></label>
                                                    <br>
                                                    <div class="logo-wrapper mb-3">
                                                        <img src="{{ $application->logoimages->preview ?? asset('images/flags/emty.png') }}" alt="Logo" class="logo-image avatar-md rounded-circle img-thumbnail image_class" id="logoPreview" style="object-fit: contain;">
                                                        <div class="edit-icon" onclick="triggerLogoFileInput()">
                                                            <img src="https://img.icons8.com/material-outlined/24/000000/edit.png" alt="Edit">
                                                        </div>
                                                    </div>
                                                    <input type="file" id="logo-input" name="logo_image" class="file-input" accept="image/*" onchange="previewLogo(event)">
                                                </div>
                                                <div class="col-sm-6 col-3">
                                                    <label for="formFile" class="form-label">Change Fav Icon<span style="color:#ff0000">*</span></label>
                                                    <br>
                                                    <div class="logo-wrapper mb-3">
                                                        <img src="{{ $application->faviconimages->preview ?? asset('images/flags/emty.png')}}" alt="Logo" class="logo-image avatar-md rounded-circle img-thumbnail image_class" id="favPreview" style="object-fit: contain;">
                                                        <div class="edit-icon" onclick="triggerFavIconFileInput()">
                                                            <img src="https://img.icons8.com/material-outlined/24/000000/edit.png" alt="Edit">
                                                        </div>
                                                    </div>
                                                    <input type="file" id="fav-input" name="favicon_image" class="file-input" accept="image/*" onchange="previewFav(event)">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="phone_no">Company Phone No<span style="color:#ff0000">*</span></label>
                                                <input id="phone_no" name="phone_no" type="text" class="form-control phone_no" value="{{ $application->phone_no ?? "" }}" placeholder="Company Phone No">
                                                <span class="phone_no-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="footer_text">Footer<span style="color:#ff0000">*</span></label>
                                                <input id="footer_text" name="footer_text" type="text" class="form-control footer_text" value="{{ $application->footer_text ?? "" }}" placeholder="Footer">
                                                <span class="footer_text-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="default_warehouse">Default Warehouse<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 default_warehouse" name="default_warehouse" id="default_warehouse">
                                                    <option value="" selected disabled>Select Default Warehouse</option>
                                                    @if($warehouses)
                                                    @foreach($warehouses as $key=> $warehouse)
                                                    <option @if($warehouse->id == $application->default_warehouse ?? "") selected @endif value="{{$warehouse->id ?? ""}}">{{$warehouse->warehouse_name ?? ""}}</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                                <span class="default_warehouse-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="state">State<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 state" name="state" id="state">
                                                    <option value="" selected disabled>Select State</option>
                                                </select>
                                                <span class="state-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="postal_code">Postal Code<span style="color:#ff0000">*</span></label>
                                                <input id="postal_code" name="postal_code" type="text" class="form-control postal_code" value="{{ $application->postal_code ?? "" }}" placeholder="Postal Code">
                                                <span class="postal_code-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>

                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="company_name">Company Name<span style="color:#ff0000">*</span></label>
                                                <input id="company_name" name="company_name" type="text" class="form-control company_name" value="{{ $application->company_name ?? "" }}" placeholder="Company Name">
                                                <span class="company_name-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="currency">Default Currency<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 currency" name="default_currency" id="currency">
                                                    <option value="" selected disabled>Select Default Currency</option>
                                                    @if($currencies)
                                                    @foreach($currencies as $key=> $currency)
                                                    <option @if($currency->id == $application->default_currency ?? "") selected @endif value="{{$currency->id}}">{{$currency->currency_name ?? ""}}</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                                <span class="currency-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="default_mail">Default Email<span style="color:#ff0000">*</span></label>
                                                <input id="default_mail" name="default_mail" type="text" class="form-control default_mail" value="{{ $application->default_email ?? "" }}" placeholder="Default Email">
                                                <span class="default_mail-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="default_customer">Default Customer<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 default_customer" name="default_customer" id="default_customer">
                                                    <option value="" selected disabled>Select Default Customer</option>
                                                </select>
                                                <span class="default_customer-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="country">Country<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 country" name="country" id="country">
                                                    <option value="" selected disabled>Select Country</option>
                                                    @if($country)
                                                    @foreach($country as $key=> $value)
                                                    <option @if($value->id == $application->country ?? "") selected @endif value="{{$value->id}}">{{$value->country_name ?? ""}} ({{$value->country_code ?? ""}})</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                                <span class="country-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="city">City<span style="color:#ff0000">*</span></label>
                                                <input id="city" name="city" type="text" class="form-control city" value="{{ $application->city ?? "" }}" placeholder="City">
                                                <span class="city-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="date_formate">Date Formate<span style="color:#ff0000">*</span></label>
                                                <select class="form-select select2 date_formate" name="date_formate" id="date_formate">
                                                    <option value="" selected disabled>Select Date Formate</option>
                                                </select>
                                                <span class="date_formate-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>

                                        <div class="col-12">

                                            <div class="mb-3">
                                                <label for="address">Location Address</label>
                                                <textarea class="form-control address" name="address" id="address" rows="5" placeholder="Location Address">{{ $application->address ?? "" }}</textarea>
                                                <span class="address-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>
                                    </div>

                                    @if (auth()->user()->can('settings-edit') || auth()->user()->can('settings-create'))
                                    <div class="d-flex flex-wrap left_side gap-2">
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save </button>
                                    </div>
                                    @endif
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

                                <form class="prefixFormSubmit" data-id="1" id="prefixFormSubmit">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">

                                            <div class="mb-3">
                                                <label for="purchase">Purchases<span style="color:#ff0000">*</span></label>
                                                <input id="purchase" name="purchase" type="text" class="form-control purchase" value="{{ $prefix->purchase ?? "" }}" placeholder="Purchases">
                                                <span class="purchase-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="sales">Sales<span style="color:#ff0000">*</span></label>
                                                <input id="sales" name="sales" type="text" class="form-control sales" value="{{ $prefix->sales ?? "" }}" placeholder="Sales">
                                                <span class="sales-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="expense">Expense<span style="color:#ff0000">*</span></label>
                                                <input id="expense" name="expense" type="text" class="form-control expense" value="{{ $prefix->expense ?? "" }}" placeholder="Expense">
                                                <span class="expense-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>

                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="purchase_return">Purchases Returns<span style="color:#ff0000">*</span></label>
                                                <input id="purchase_return" name="purchase_return" type="text" class="form-control purchase_return" value="{{ $prefix->purchase_return ?? "" }}" placeholder="Purchases Returns">
                                                <span class="purchase_return-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="sales_return">Sales Returns<span style="color:#ff0000">*</span></label>
                                                <input id="sales_return" name="sales_return" type="text" class="form-control sales_return" value="{{ $prefix->sales_return ?? "" }}" placeholder="Sales Returns">
                                                <span class="sales_return-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>
                                    </div>

                                    @if (auth()->user()->can('settings-edit') || auth()->user()->can('settings-create'))
                                    <div class="d-flex flex-wrap left_side gap-2">
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save </button>
                                    </div>
                                    @endif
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

                                <form class="mailFormSubmit" data-id="1" id="mailFormSubmit">
                                    @csrf
                                    <div class="row">
                                        <div class="col-sm-6">

                                            <div class="mb-3">
                                                <label for="mailer">MAIL_MAILER<span style="color:#ff0000">*</span></label>
                                                <input id="mailer" name="mailer" type="text" class="form-control mailer" value="{{ $email->mailer ?? "" }}" placeholder="MAIL_MAILER">
                                                <span class="mailer-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="port">MAIL_PORT<span style="color:#ff0000">*</span></label>
                                                <input id="port" name="port" type="text" class="form-control port" value="{{ $email->port ?? "" }}" placeholder="MAIL_PORT">
                                                <span class="port-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="username">MAIL_USERNAME<span style="color:#ff0000">*</span></label>
                                                <input id="username" name="username" type="text" class="form-control username" value="{{ $email->username ?? "" }}" placeholder="MAIL_USERNAME">
                                                <span class="username-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="name">Sender Name<span style="color:#ff0000">*</span></label>
                                                <input id="name" name="name" type="text" class="form-control name" value="{{ $email->name ?? "" }}" placeholder="Sender Name">
                                                <span class="name-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>

                                        <div class="col-sm-6">
                                            <div class="mb-3">
                                                <label for="host">MAIL_HOST<span style="color:#ff0000">*</span></label>
                                                <input id="host" name="host" type="text" class="form-control host" value="{{ $email->host ?? "" }}" placeholder="MAIL_HOST">
                                                <span class="host-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="encryption">MAIL_ENCRYPTION<span style="color:#ff0000">*</span></label>
                                                <input id="encryption" name="encryption" type="text" class="form-control encryption" value="{{ $email->encryption ?? "" }}" placeholder="MAIL_ENCRYPTION">
                                                <span class="encryption-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="password">MAIL_PASSWORD<span style="color:#ff0000">*</span></label>
                                                <input id="password" name="password" type="text" class="form-control password" value="{{ $email->password ?? "" }}" placeholder="MAIL_PASSWORD">
                                                <span class="password-validation error-validation" style="color:red;"></span>
                                            </div>

                                            <div class="mb-3">
                                                <label for="mail">Sender Mail<span style="color:#ff0000">*</span></label>
                                                <input id="mail" name="mail" type="text" class="form-control mail" value="{{ $email->mail ?? "" }}" placeholder="Sender Mail">
                                                <span class="mail-validation error-validation" style="color:red;"></span>
                                            </div>

                                        </div>
                                    </div>

                                    @if (auth()->user()->can('settings-edit') || auth()->user()->can('settings-create'))
                                    <div class="d-flex flex-wrap left_side gap-2">
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save </button>
                                    </div>
                                    @endif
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
<script type="text/javascript">
    $(document).ready(function(e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#formSubmit').submit(function(e) {
            e.preventDefault();
            $("#loader").show();
            $('#formSubmit').data('content', 'settings/application/update');
            var dataContent = $(this).data('content');
            var id = $(this).data('id');
            var formData = new FormData(this);
            formData.append('id', id);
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
                    // $('.image_class').attr('src', '');
                    $("#loader").hide();
                    Swal.fire({
                        title: data.title,
                        text: data.message,
                        icon: data.icon,
                        confirmButtonText: "OK"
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

        $('#prefixFormSubmit').submit(function(e) {
            e.preventDefault();
            $("#loader").show();
            $('#prefixFormSubmit').data('content', 'settings/prefix/update');
            var dataContent = $(this).data('content');
            var id = $(this).data('id');
            var formData = new FormData(this);
            formData.append('id', id);
            $('.error-validation').html('');

            $.ajax({
                type: 'POST',
                url: base_url + dataContent,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,

                success: function(data) {
                    $("#prefixFormSubmit")[0].reset();
                    $("#loader").hide();
                    Swal.fire({
                        title: data.title,
                        text: data.message,
                        icon: data.icon,
                        confirmButtonText: "OK"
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

        $('#mailFormSubmit').submit(function(e) {
            e.preventDefault();
            $("#loader").show();
            $('#mailFormSubmit').data('content', 'settings/email/update');
            var dataContent = $(this).data('content');
            var id = $(this).data('id');
            var formData = new FormData(this);
            formData.append('id', id);
            $('.error-validation').html('');

            $.ajax({
                type: 'POST',
                url: base_url + dataContent,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,

                success: function(data) {
                    $("#mailFormSubmit")[0].reset();
                    $("#loader").hide();
                    Swal.fire({
                        title: data.title,
                        text: data.message,
                        icon: data.icon,
                        confirmButtonText: "OK"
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