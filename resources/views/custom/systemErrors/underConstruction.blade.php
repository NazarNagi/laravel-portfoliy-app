<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Construction</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('assets/systemErrors.css') }}">
</head>

<body>
    <div class="error-container error-container-wide">
        <div class="error-code error-code-emoji">🚧</div>
        <h1 class="error-title error-title-large text-gradient-warning">Under Construction</h1>
        <p class="error-message error-message-large">This page is currently undergoing scheduled maintenance and
            upgrades. We are working to get it back online as soon as possible.</p>
        <a href="{{ asset('index.php') }}" class="btn">Return to Homepage</a>
    </div>
</body>

</html>
