<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reset Email</title>
</head>

<body>

    <h1>Hello!</h1>
    <p>You are receiving this email because we received a password reset request for your account.</p>

    <button type="button" class="btn btn-success"><a href="{{ $url }}" target="_blank">Reset Password</a></button>
    <p>This password reset link will expire in minutes.</p>

    <p> If you did not request a password reset, no further action is required.</p>



</body>

</html>
