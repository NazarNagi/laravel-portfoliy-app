<?php
require_once __DIR__ . '/../../../bootstrap.php';

$signupError = trim($_GET['error'] ?? '');
$successMessage = trim($_GET['success'] ?? '');
$nameInput = trim($_GET['username'] ?? '');
$emailInput = trim($_GET['email'] ?? '');
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link rel="stylesheet" href="{!! asset('assets/auth.css') !!}">
</head>

<body>
    <main class="page">
        <section class="card auth-card">
            <h1>Create Account</h1>
            <p>Create your user account to access website services.</p>

            @if($signupError !== '')
                <p class="alert alert-error">{!! e($signupError) !!}</p>
            @endif

            @if($successMessage !== '')
                <p class="alert alert-success">{!! e($successMessage) !!}</p>
            @endif

            <form action="index.php?action=signup" method="post">
            @csrf

                <div class="form-group">
                    <label for="name">User Name</label>
                    <input type="text" id="name" name="username" value="{!! e($nameInput) !!}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{!! e($emailInput) !!}" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button class="btn" type="submit">Create Account</button>
            </form>
            <!--  
            <div style="text-align: center; margin: 15px 0;">
                <p style="margin-bottom: 10px; color: #666; font-size: 0.9rem;">— OR —</p>
                <a href="index.php?action=google_login" class="btn" style="background-color: #db4437; color: white; display: inline-block; text-align: center; text-decoration: none; width: 100%;">
                    Register with Google
                </a>
            </div>
-->
            <div class="link-row">
                <p>Already have an account?</p>
                <a href="index.php?action=login">Go to Login</a>
            </div>
        </section>
    </main>
</body>

</html>
