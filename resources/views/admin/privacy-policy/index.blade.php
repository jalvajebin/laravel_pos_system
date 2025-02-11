@extends('admin.layout.app')
@section('title')
    {{ 'Privacy Policy & Terms | Flyoverind' }}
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
                        <h4>Privacy Policy & Terms</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active">Privacy Policy & Terms</li>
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
                                <h5 class="card-title">Privacy Policy & Terms</h5>
                                <div class="top-hd-box-right">
                                    {{-- <p class="text-muted mb-0">Showing <b>1</b> to <b>12</b> of <b>45</b> entries</p> --}}
                                    <div class="top-hd-btns">
                                        {{-- <div class="input-group" id="timepicker-input-group1">
                                    <input type="search" class="form-control" id="searchInput"
                                        placeholder="Search for ...">

                                    <a href="#"> <span class="input-group-text"><i
                                                class="mdi mdi-magnify"></i></span></a>
                                </div> --}}

                                        {{-- <div class="dropdown filter-dropdown">
                                    <button class="btn btn-soft-primary" type="button" id="dropdownMenuButton13" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-filter-alt"></i>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton13">
                                        <li><a class="dropdown-item" href="#">filter 1</a>
                                        </li>
                                        <li><a class="dropdown-item" href="#">filter 2</a>
                                        </li>
                                    </ul>
                                </div> --}}

                                        {{-- <ul class="nav nav-tabs nav-tabs-custom nav-justified grid-tab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active" data-bs-toggle="tab" href="#tbl1"
                                                    role="tab" aria-selected="true">
                                                    <span class="bx bx-table"></span>
                                                </a>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" data-bs-toggle="tab" href="#grid1" role="tab"
                                                    aria-selected="false" tabindex="-1">
                                                    <span class="bx bxs-grid-alt"></span>
                                                </a>
                                            </li>

                                        </ul> --}}
                                    </div>

                                </div>

                            </div>
                        </div>


                    </div>
                </div>

            </div>


















            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">


                            <form class="privacyPolicySubmit" id="privacyPolicySubmit" data-id="1">
                                @csrf

                                <div class="row">

                                    <div class="col-sm-12">
                                        <div class="mb-3">
                                            <label for="service_description">Title</label>
                                            <input id="title" name="title" type="text" class="form-control title"
                                                placeholder="Title" autocomplete="off"
                                                value="{{ $termAndConditions->title ?? '' }}">
                                            <span class="title-validation error-validation" style="color: red;"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label for="service_email">Terms and Conditions</label>
                                            <textarea id="service_name" name="description" type="text" class="form-control ckeditor description"
                                                placeholder="Service Name" autocomplete="off">{{ $termAndConditions->description ?? '' }}</textarea>
                                            <span class="description-validation error-validation"
                                                style="color: red;"></span>

                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="mb-3">
                                            <label for="service_address">Privacy Policies</label>
                                            <textarea type="text" name="privacy_policy" id="privacy_policy" class="form-control ckeditor privacy_policy">{{ $termAndConditions->privacy_policy ?? '' }}</textarea>
                                            <span class="privacy_policy-validation error-validation"
                                                style="color: red;"></span>

                                        </div>
                                    </div>

                                </div>

                                <div class="d-flex flex-wrap left_side gap-2">
                                    @can('privacy-policy-modify')
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">Save Changes
                                        </button>
                                    @endcan
                                    {{-- <button type="button"
                                        class="btn btn-secondary waves-effect waves-light">Cancel</button> --}}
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
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            CKEDITOR.replace('description', {
                format_tags: 'p;h1;h2;h3;h4;h5;h6;pre',
                height: 500,
                baseFloatZIndex: 10005,
                removeButtons: 'PasteFromWord'

            });
            CKEDITOR.replace('privacy_policy', {
                format_tags: 'p;h1;h2;h3;h4;h5;h6;pre',
                height: 500,
                baseFloatZIndex: 10005,
                removeButtons: 'PasteFromWord'

            });
        });
    </script>
    <script>
        $(document).ready(function(e) {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $(document).on('submit', '#privacyPolicySubmit', function(e) {
                //    $(".changePasswordAdminForm").submit(function(e) {
                e.preventDefault();
                $("#loader").show();
                $('.error-validation').html('');
                var formData = new FormData(this);
                var id = $(this).data('id');
                $.ajax({
                    type: 'POST',
                    url: base_url + 'privacy-policy-update/' + id,
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,

                    success: function(result) {
                        $('#loader').hide();
                        var message = result.message;
                        if (result.status == true) {

                            Swal.fire(
                                '',
                                message,
                                'success'
                            );

                        } else if (result.status == false) {
                            Swal.fire(
                                '',
                                message,
                                'error'
                            );

                        }
                    },
                    error: function(data) {
                        $('#loader').hide();
                        console.log(data.responseJSON.errors);
                        var title = data.responseJSON.errors.title;
                        var description = data.responseJSON.errors.description;
                        var privacy_policy = data.responseJSON.errors.privacy_policy;
                        $('.title-validation').html(title);
                        $('.description-validation').html(description);
                        $('.privacy_policy-validation').html(privacy_policy);
                    }
                });
            });
        });
    </script>
@endsection
