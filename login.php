<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title>Login - Zeduca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .login-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 8px 25px rgba(13, 148, 136, 0.1);
        }
        input {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #0f172a;
        }
        input:focus {
            border-color: #14b8a6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.25);
        }
        .error-box {
            background-color: #fee2e2;
            border: 1px solid #f87171;
            color: #991b1b;
        }
        .success-box {
            background-color: #dcfce7;
            border: 1px solid #22c55e;
            color: #14532d;
        }
        a {
            color: #0d9488;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="login-card p-8 w-full max-w-md">
            <div class="text-center mb-8">
                <a href="main-page.php">
                    <img src="image/ze.svg" alt="Zeduca Logo" class="w-16 mx-auto mb-3">
                </a>
                <h1 class="text-3xl font-bold text-slate-900">Welcome Back!</h1>
                <p class="text-slate-500 mt-1">Log in to continue your learning journey.</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="error-box p-3 rounded mb-4 text-center font-medium">
                    <?php 
                        if ($_GET['error'] == 'invalid') echo 'Invalid username or password.';
                        if ($_GET['error'] == 'empty') echo 'Please fill in all fields.';
                    ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['success']) && $_GET['success'] == 'registered'): ?>
                <div class="success-box p-3 rounded mb-4 text-center font-medium">
                    Registration successful! Please log in.
                </div>
            <?php endif; ?>

            <form action="php/process_login.php" method="POST" class="space-y-5">
                <div>
                    <label for="username" class="block text-slate-700 mb-2 font-medium">Username or Email</label>
                    <input type="text" id="username" name="username" class="w-full rounded-md py-2.5 px-3 text-sm" required>
                </div>
                <div>
                    <label for="password" class="block text-slate-700 mb-2 font-medium">Password</label>
                    <input type="password" id="password" name="password" class="w-full rounded-md py-2.5 px-3 text-sm" required>
                </div>
                <!-- Clean Gradient Button without toggling -->
                <button type="submit"
                    class="w-full bg-gradient-to-r from-teal-500 to-emerald-500 text-white font-semibold py-2.5 px-4 rounded-md">
                    Login
                </button>
            </form>

            <p class="text-center text-slate-500 mt-6 text-sm">
    Don't have an account? 
    <a href="register.php" class="text-teal-500 font-medium hover:text-teal-600">Register</a>.
</p>

        </div>
    </div>
</body>
</html>
