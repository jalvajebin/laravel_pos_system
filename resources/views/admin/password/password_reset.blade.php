<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Flyover-ind</title>
</head>
<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth">
                <div class="row w-100">
                    <div class="col-lg-4 mx-auto">
                        <div class="auth-form-light text-left p-5">
                            <div class="brand-logo" style="display:flex;justify-content:center;">
                                <img src="../../images/logo.svg">
                            </div>
                            <h4 style="text-align: center;">Reset Password</h4>
                            {{-- <h6 class="font-weight-light">Sign in to continue.</h6> --}}
                            <div>
                                <div class="card-body">
                                    @if (session('message'))
                                        <div class="alert alert-success" role="alert">
                                            {{ session('message') }}
                                        </div>
                                    @endif

                                    @if (session('error'))
                                        <div class="alert alert-danger" role="alert">
                                            {{ session('error') }}
                                        </div>
                                    @endif

                                    <form action="{{ route('reset.password.post') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="token" value="{{ $token }}">

                                        <div class="form-group">
                                            {{-- <label for="email_address" class="col-md-4 col-form-label text-md-right">E-Mail Address</label> --}}
                                            <div class="">
                                                <input type="text" id="email_address" class="form-control"
                                                    value="{{ $email }}" name="email"
                                                    placeholder="Email Address" required autofocus>
                                                @if ($errors->has('email'))
                                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            {{-- <label for="password" class="col-md-4 col-form-label text-md-right">Password</label> --}}
                                            <div class="">
                                                <input type="password" id="password" class="form-control"
                                                    name="password" required autofocus placeholder="password">
                                                @if ($errors->has('password'))
                                                    <span class="text-danger">{{ $errors->first('password') }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            {{-- <label for="password-confirm" class="col-md-4 col-form-label text-md-right">Confirm Password</label> --}}
                                            <div class="">
                                                <input type="password" id="password-confirm" class="form-control"
                                                    name="password_confirmation" required autofocus
                                                    placeholder="Confirm password">
                                                @if ($errors->has('password_confirmation'))
                                                    <span
                                                        class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div style="text-align: center;">
                                            <button type="submit" class="btn btn-primary">
                                                Reset Password
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>

</body>

</html>
