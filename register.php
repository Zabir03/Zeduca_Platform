<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title>Register - Zeduca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc; /* Light background */
            color: #0f172a; /* Dark text */
        }

        .register-card {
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
        <div class="register-card p-8 w-full max-w-md">
            <div class="text-center mb-8">
                <a href="main-page.php">
                    <img src="image/ze.svg" alt="Zeduca Logo" class="w-16 mx-auto mb-3">
                </a>
                <h1 class="text-3xl font-bold text-slate-900">Create an Account</h1>
                <p class="text-slate-500 mt-1">Join Zeduca and start learning today!</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="error-box p-3 rounded mb-4 text-center font-medium">
                    <?php 
                        if ($_GET['error'] == 'exists') echo 'Username or email already exists.';
                        if ($_GET['error'] == 'dberror') echo 'Database error. Please try again.';
                    ?>
                </div>
            <?php endif; ?>

            <form action="php/process_register.php" method="POST" class="space-y-5">
                <div>
                    <label for="full_name" class="block text-slate-700 mb-2 font-medium">Full Name</label>
                    <input type="text" id="full_name" name="full_name" class="w-full rounded-md py-2.5 px-3 text-sm" required>
                </div>
                <div>
                    <label for="username" class="block text-slate-700 mb-2 font-medium">Username</label>
                    <input type="text" id="username" name="username" class="w-full rounded-md py-2.5 px-3 text-sm" required>
                </div>
                <div>
                    <label for="email" class="block text-slate-700 mb-2 font-medium">Email Address</label>
                    <input type="email" id="email" name="email" class="w-full rounded-md py-2.5 px-3 text-sm" required>
                </div>
                <div>
                    <label for="password" class="block text-slate-700 mb-2 font-medium">Password</label>
                    <input type="password" id="password" name="password" class="w-full rounded-md py-2.5 px-3 text-sm" required>
                </div>

                <!-- Clean Register Button -->
                <button type="submit"
                    class="w-full bg-gradient-to-r from-teal-500 to-emerald-500 text-white font-semibold py-2.5 px-4 rounded-md">
                    Register
                </button>
            </form>

            <p class="text-center text-slate-500 mt-6 text-sm">
    Already have an account? 
    <a href="login.php" class="text-teal-500 font-medium hover:text-teal-600">Login here</a>.
</p>

        </div>
    </div>
</body>
</html>
