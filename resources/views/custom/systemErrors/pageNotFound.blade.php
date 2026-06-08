<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('assets/systemErrors.css') }}">
</head>
<body>
    <div class="error-container">
        <div class="error-code text-gradient-primary">404</div>
        <h1 class="error-title">Page Not Found</h1>
        <p class="error-message">We couldn't find the page you were looking for. It might have been moved, renamed, or perhaps it never existed.</p>
        <a href="{{ asset('index.php') }}" class="btn">Return to Homepage</a>
    </div>
</body>
</html>
