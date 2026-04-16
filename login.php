<?php
/**
 * GymTracker Login Page
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// If already logged in, skip this page
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            if (loginUser($username, $password)) {
                // Login successful
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (Exception $e) {
            // Friendly error if the database is down
            $error = 'System connectivity issue. Please try again later.';
        }
    }
}

// Handle redirects if user was kicked off a page
$redirect = isset($_GET['redirect']) ? htmlspecialchars($_GET['redirect']) : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login · GymTracker</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#2563eb',
                    'primary-dark': '#1d4ed8',
                    emerald: '#10b981',
                },
                fontFamily: {
                    sans: ['Poppins', 'sans-serif'],
                },
            }
        }
    }
    </script>

    <style>
    body {
        font-family: 'Poppins', sans-serif;
    }

    .login-card {
        transition: opacity 1s cubic-bezier(0.16, 1, 0.3, 1), transform 1s cubic-bezier(0.16, 1, 0.3, 1);
        transition-delay: 100ms;
    }

    .login-card.hidden-init {
        opacity: 0;
        transform: translateY(10px);
    }

    .login-card.visible {
        opacity: 1;
        transform: translateY(0);
    }
    </style>
</head>

<body class="bg-white text-slate-900 selection:bg-primary selection:text-white antialiased overflow-x-hidden relative">

    <div
        class="fixed top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-primary blur-[180px] rounded-full opacity-10 pointer-events-none z-0">
    </div>

    <main class="relative z-10 flex flex-col items-center justify-center min-h-screen py-12 px-6">
        <div id="loginCard" class="w-full max-w-md login-card hidden-init">
            <h1 class="text-4xl tracking-tighter mb-2 text-center text-slate-900 uppercase font-extrabold">
                Welcome Back
            </h1>
            <p class="text-slate-500 text-center mb-10 font-medium">
                Enter your credentials to access your account.
            </p>

            <?php if ($error): ?>
            <div
                class="mb-6 p-4 bg-red-50 border border-red-100 rounded-xl text-red-600 text-sm font-medium text-center shadow-sm">
                <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-6">
                <div>
                    <label for="username"
                        class="block text-slate-500 uppercase text-[10px] font-bold tracking-widest ml-1 mb-2">
                        Username
                    </label>
                    <input id="username" type="text" name="username"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                        class="block w-full bg-slate-50 border border-slate-200 text-slate-900 focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-xl py-3 px-4 outline-none transition-all"
                        autocomplete="username" autofocus required>
                </div>

                <div>
                    <div class="flex justify-between items-center ml-1 mb-2">
                        <label for="password" class="text-slate-500 uppercase text-[10px] font-bold tracking-widest">
                            Password
                        </label>
                        <a href="#"
                            class="text-[10px] uppercase font-bold tracking-widest text-emerald-600 hover:text-black transition-colors">
                            Forgot?
                        </a>
                    </div>
                    <input id="password" type="password" name="password"
                        class="block w-full bg-slate-50 border border-slate-200 text-slate-900 focus:border-primary focus:ring-2 focus:ring-primary/20 rounded-xl py-3 px-4 outline-none transition-all"
                        autocomplete="current-password" required>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer group">
                        <input type="checkbox" name="remember"
                            class="rounded bg-slate-50 border-slate-300 text-primary focus:ring-primary">
                        <span
                            class="ms-2 text-xs text-slate-500 font-bold group-hover:text-slate-900 transition-colors uppercase tracking-tighter">
                            Keep me logged in
                        </span>
                    </label>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-primary hover:bg-black text-white font-bold py-4 rounded-full transition-all duration-300 shadow-lg shadow-primary/20 active:scale-[0.98] uppercase tracking-widest text-sm">
                        Sign In
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-xs text-slate-400 uppercase font-bold tracking-widest">
                New to GymTracker?
                <a href="register.php<?= $redirect ? '?redirect=' . urlencode($redirect) : '' ?>"
                    class="text-primary hover:text-black transition-colors ml-1 font-black">
                    Create Account
                </a>
            </p>
        </div>
    </main>

    <script>
    window.addEventListener('DOMContentLoaded', () => {
        const card = document.getElementById('loginCard');
        setTimeout(() => {
            card.classList.add('visible');
        }, 50);
    });
    </script>
</body>

</html>