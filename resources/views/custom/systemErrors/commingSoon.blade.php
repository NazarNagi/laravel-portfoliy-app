<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('assets/systemErrors.css') }}">
</head>

<body>
    <div class="error-container error-container-wide">
        <div class="error-code error-code-emoji">🚀</div>
        <h1 class="error-title error-title-large text-gradient-success">Coming Soon!</h1>
        <p class="error-message error-message-large">We're currently working hard to bring you something amazing here.
            Please check back later to see the new feature!</p>
        <?php $portfolioUser = $portfolioUsername ?? ''; ?>
        <a href="{{ asset('index.php{!! $portfolioUser ? '?url=' . urlencode($portfolioUser) : '' !!}') }}"
            class="btn">Return to Homepage</a>
    </div>
</body>

</html>
