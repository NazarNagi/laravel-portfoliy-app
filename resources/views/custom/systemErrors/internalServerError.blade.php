<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Internal Server Error</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('assets/systemErrors.css') }}">
</head>
<body>
    <div class="error-container">
        <div class="error-code text-gradient-primary">500</div>
        <h1 class="error-title">Internal Server Error</h1>
        <p class="error-message">Oops! Something went wrong on our end. Our system has logged the issue and we are working to fix it. Please try again later.</p>
        <a href="{{ asset('index.php') }}" class="btn">Return to Homepage</a>
    </div>
</body>
</html>
