<?php
require_once __DIR__ . '/../../../bootstrap.php';

$loginError = trim($_GET['error'] ?? '');
$successMessage = trim($_GET['success'] ?? '');
$emailOrUsernameInput = trim($_GET['input'] ?? ($_GET['email'] ?? ''));
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{!! asset('assets/auth.css') !!}">
</head>

<body>
    <main class="page">
        <section class="card auth-card">
            <h1>Personal Website</h1>
            <p>Login to continue to your dashboard.</p>

            @if($loginError !== '')
                <p class="alert alert-error">{!! e($loginError) !!}</p>
            @endif

            @if($successMessage !== '')
                <p class="alert alert-success">{!! e($successMessage) !!}</p>
            @endif

            <form action="index.php?action=login" method="post">
            @csrf

                <div class="form-group">
                    <label for="email">Email/Username</label>
                    <input type="text" id="email" name="input" value="{!! e($emailOrUsernameInput) !!}" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <!--  
                <div style="text-align: right; margin-bottom: 15px;">
                    <a href="index.php?action=forget_password" style="font-size: 0.9rem; text-decoration: none;">Forgot Password?</a>
                </div>
-->
                <button class="btn" type="submit">Login</button>
            </form>
            <!--  
            <div style="text-align: center; margin: 15px 0;">
                <p style="margin-bottom: 10px; color: #666; font-size: 0.9rem;">— OR —</p>
                <a href="index.php?action=google_login" class="btn"
                    style="background-color: #db4437; color: white; display: inline-block; text-align: center; text-decoration: none; width: 100%;">
                    Login with Google
                </a>
            </div>
-->
            <div class="link-row">
                <p>No account yet?</p>
                <a href="index.php?action=signup">Go to Signup</a>
            </div>
        </section>
    </main>

</body>

</html>
