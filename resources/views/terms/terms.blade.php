<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <title>Terms and Condition</title>
</head>

<body class="page-signin page-grid bgd bgd-cover bg-primary" style="background-image: url('assets/img/bg/bg-1.svg')">
    <div class="preloader">

    </div>
    <!--/preloader-->

    <div class="wrapper w-100">
        <div class="container-fluid">
            <div class="card card-login border-0 overflow-hidden radius-12 mx-auto">
                <div class="row no-gutters">
                    <div class="col-12">
                        <div class="p-5">
                            <h2 class="fw-bold mb-4">Terms and Conditions</h2>
                            {!! $terms->description ?? ''  !!}
                            <div class="copyright mt-4 text-center f-size-12">
                                <div>© <span class="current-year"></span> <span class="fw-medium">Flyoverind</span>. All
                                    rights
                                    reserved.</div>
                            </div>
                        </div>
                        <!--/copyright-->
                    </div>
                </div>
            </div>
        </div>
        <!--/card-->
    </div>
    </div>
</body>

</html>
