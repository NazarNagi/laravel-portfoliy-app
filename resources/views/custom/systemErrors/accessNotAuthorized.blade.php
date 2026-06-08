<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('assets/systemErrors.css') }}">
</head>
<body>
    <div class="error-container">
        <div class="error-code text-gradient-danger">403</div>
        <h1 class="error-title">Access Denied</h1>
        <p class="error-message">You do not have permission to access this resource. If you believe this is an error, please contact the administrator or log in with a different account.</p>
        <a href="{{ asset('index.php') }}" class="btn">Return to Homepage</a>
    </div>
</body>
</html>
