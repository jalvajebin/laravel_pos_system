<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Reset Password | Flyover-ind</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Flyoverind" name="description" />
    <meta content="Flyoverind" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- Bootstrap Css -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
    <!-- Main Css-->
    <link href="{{ asset('assets/css/mainstyle.css') }}" id="app-style" rel="stylesheet" type="text/css" />
    <!-- Loader -->
    <link href="{{ asset('admin/loader/cover-spin.css') }}" rel="stylesheet" type="text/css" />

    {{-- <style>
        .auth-pass-inputgroup1 input[type=input]+.btn .mdi-eye-outline:before {
            content: "\f06d1";
        }

        .mdi-eye-outline::before {
            content: "\f06d0";
        }
    </style> --}}
</head>

<body>
    <div id="loader"></div>
    <div class="account-pages my-5 pt-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card overflow-hidden">
                        <div class="bg_blue">
                            <div class="row">
                                <div class="col-7">
                                    <div class="text-primary white_clor p-4">
                                        <h5 class="">Reset Password !</h5>
                                        <p>Enter New password.</p>
                                    </div>
                                </div>
                                <div class="col-5 align-self-end">
                                    <img src="{{ asset('assets/images/profile-img.png') }}" alt=""
                                        class="img-fluid">
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="auth-logo">
                                <a href="index.html" class="auth-logo-light">
                                    <div class="avatar-md profile-user-wid mb-4">
                                        <span class="avatar-title rounded-circle bg-light">
                                            <img src="{{ asset('assets/images/logo-light.svg') }}" alt=""
                                                class="rounded-circle" height="34">
                                        </span>
                                    </div>
                                </a>

                                <a href="index.html" class="auth-logo-dark">
                                    <div class="avatar-md profile-user-wid mb-4">
                                        <span class="avatar-title rounded-circle bg-light">
                                            <img src="{{ asset('assets/images/logo.png') }}" alt=""
                                                class="rounded-circle" height="34">
                                        </span>
                                    </div>
                                </a>
                            </div>
                            <div class="p-2">
                                @if (session('message'))
                                    <div class="alert alert-success" role="alert">
                                        {{ session('message') }}
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('reset.password.post') }}">
                                    @csrf
                                    <input type="hidden" name="token" value="{{ $token }}">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input id="email" placeholder="Email address" type="email"
                                            class="form-control @error('email') is-invalid @enderror" name="email"
                                            value="{{ $email }}" autocomplete="email" autofocus>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">New Password</label>
                                        <div class="input-group auth-pass-inputgroup">
                                            <input type="password" class="form-control" name="password"
                                                placeholder="Enter password" aria-label="Password"
                                                aria-describedby="password-addon">
                                            <button class="btn btn-light " type="button" id="password-addon">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </button>
                                        </div>
                                        @if ($errors->has('password'))
                                            <span class="text-danger">{{ $errors->first('password') }}</span>
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Confirm Password</label>
                                        <div class="input-group auth-pass-inputgroup">
                                            <input type="password" class="form-control" name="password_confirmation"
                                                placeholder="Enter password" aria-label="password_confirmation"
                                                aria-describedby="password-addon_con">
                                            <button class="btn btn-light " type="button" id="password-addon_con">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </button>
                                        </div>


                                        
                                        @if ($errors->has('password_confirmation'))
                                            <span
                                                class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                                        @endif
                                    </div>

                                    @error('email')
                                        <div style="text-align: center;">
                                            <span style="color:red;">{{ $message }}</span>
                                        </div>
                                    @enderror

                                    <div class="mt-3 d-grid">
                                        <button class="btn btn-primary waves-effect waves-light" type="submit">
                                            Reset Password</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>



            </div>
        </div>
    </div>
    </div>
    <!-- end account-pages -->

    <!-- JAVASCRIPT -->
    <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>

    <!-- App js -->
    <script src="{{ asset('assets/js/app.js') }}"></script>



    <!--admin login -->
    <script type="text/javascript">
        $(document).ready(function(e) {



            //modal validation reset
            $('.error-validation').html('');
            // modal form id  ,store
            $('#formSubmit').submit(function(e) {
                $('#loader').show();
                e.preventDefault();
                var formData = new FormData(this);
                //validation
                $('.username-validation').html('');
                $('.password-validation').html('');
                //invalid credential
                $('.invalid').html('');

                //store  
                $.ajax({
                    type: 'post',
                    url: base_url + 'login',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    //sweet alert
                    success: (data) => {
                        $('#loader').hide();
                        this.reset();
                        var url = data.redirect_location;
                        console.log(url);
                        window.location.href = url;
                    }, //end sweet alert// validation
                    error: function(data) {
                        //invalid cred
                        $('#loader').hide();
                        $('.invalid').html(data.responseJSON.message);
                        var username = data.responseJSON.errors.username;
                        var password = data.responseJSON.errors.password;

                        $('.username-validation').html(username);
                        $('.password-validation').html(password);
                        //ivalid cred
                        $('.invalid').html('');
                    } //end validation


                });
            });
        });

    </script>

    <script>
        function sendPasswordReset(e) {
            $('#loader').hide();
            e.preventDefault();
            $('.email_validation').html('');
            var formData = new FormData($("#resetLinkForm")[0]);
            $.ajax({
                type: 'post',
                url: "{{ route('forget.password.post') }}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,

                success: (data) => {
                    $('#loader').hide();
                    $("#resetLinkForm")[0].reset();



                },
                error: function(data) {

                    $('#loader').hide();
                    $('.invalid').html(data.responseJSON.message);
                    var username = data.responseJSON.errors.username;
                    var password = data.responseJSON.errors.password;

                    $('.username-validation').html(username);
                    $('.password-validation').html(password);
                    //ivalid cred
                    $('.invalid').html('');
                } //end validation


            });
        }
    </script>

</body>

</html>
