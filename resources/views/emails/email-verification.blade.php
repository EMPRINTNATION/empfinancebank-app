<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Email Verification</title>
</head>
<body>
    <main>
        <h1>Email Verification</h1>
        <h3>Hello {{ $firstname }}</h3>
        <p>Please click the link below to verify your email address:</p>
        <a href="{{ $link }}">Verify Email</a>
        <p>Or use the code to verify</p>
        <h2>{{ $otp }}</h2>
        <p>If you did not request this email, please ignore it.</p>
    </main>
</body>
</html>