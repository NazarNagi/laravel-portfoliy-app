<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Inactive</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('assets/systemErrors.css') }}">
</head>
<body>
    <div class="error-container">
        <div class="error-code text-gradient-primary" style="font-size: 5rem;">Account Disabled</div>
        <h1 class="error-title">Profile Unavailable</h1>
        <p class="error-message">This user's portfolio is currently suspended or inactive. If you are the owner of this account, please contact support or check your dashboard for more information.</p>
        <a href="{{ asset('index.php') }}" class="btn">Return to Homepage</a>
    </div>
</body>
</html>
