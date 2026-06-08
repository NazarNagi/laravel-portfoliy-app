<?php
require_once __DIR__ . '/../../../bootstrap.php';

$error = trim($_GET['error'] ?? '');
$successMessage = trim($_GET['success'] ?? '');
$emailOrUsernameInput = trim($_GET['input'] ?? ($_GET['email'] ?? ''));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forget Password</title>
    <link rel="stylesheet" href="{!! asset('assets/auth.css') !!}">
</head>

<body>
    <main class="page">
        <section class="card auth-card">
            <h1>Personal Website</h1>
            <p>Reset your password.</p>

            @if($error !== '')
                <p class="alert alert-error">{!! e($error) !!}</p>
            @endif

            @if($successMessage !== '')
                <p class="alert alert-success">{!! e($successMessage) !!}</p>
            @endif

            <form action="index.php?action=forget_password" method="post">
            @csrf

                <div class="form-group">
                    <label for="input">Email/Username</label>
                    <input type="text" id="input" name="input" value="{!! e($emailOrUsernameInput) !!}" required>
                </div>

                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>

                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>

                <button class="btn" type="submit">Reset Password</button>
            </form>

            <div class="link-row">
                <p>Remembered your password?</p>
                <a href="index.php?action=login">Back to Login</a>
            </div>
        </section>
    </main>

</body>

</html>
