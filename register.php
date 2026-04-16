<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // registerUser handles the password_hash internally
        if (registerUser($username, $email, $password)) {
            $success = 'Registration successful! You can now login.';
        } else {
            $error = 'Username or email already exists';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us · GymTracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#2563eb', // blue-600
                    accent: '#10b981', // emerald-500
                },
                fontFamily: {
                    sans: ['Poppins', 'sans-serif']
                },
            }
        }
    }
    </script>
    <style>
    body {
        font-family: 'Poppins', sans-serif;
    }

    .register-card {
        transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        opacity: 0;
        transform: translateY(20px);
    }

    .register-card.visible {
        opacity: 1;
        transform: translateY(0);
    }

    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        25% {
            transform: translateX(-5px);
        }

        75% {
            transform: translateX(5px);
        }
    }

    .animate-shake {
        animation: shake 0.4s ease-in-out;
    }
    </style>
</head>

<body class="bg-white text-slate-900 antialiased selection:bg-primary selection:text-white">

    <div
        class="fixed top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-primary blur-[180px] rounded-full opacity-10 pointer-events-none z-0">
    </div>

    <main class="relative z-10 flex items-center justify-center min-h-screen py-12 px-6">
        <div id="registerCard" class="w-full max-w-md register-card">

            <div class="text-center mb-10">
                <h1 class="text-4xl tracking-tighter mb-2 text-slate-900 uppercase font-extrabold">
                    Join <span class="text-primary">The Team</span>
                </h1>
                <p class="text-slate-500 font-medium">Start your fitness journey today.</p>
            </div>

            <?php if ($error): ?>
            <div
                class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl text-red-600 text-sm font-bold text-center animate-shake uppercase tracking-widest">
                <i class="fas fa-circle-exclamation mr-2"></i><?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div
                class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl text-emerald-600 text-sm font-bold text-center uppercase tracking-widest">
                <i class="fas fa-circle-check mr-2"></i><?= htmlspecialchars($success) ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div>
                    <label
                        class="block text-[10px] uppercase tracking-widest font-bold text-slate-400 ml-1 mb-2">Username</label>
                    <div class="relative group">
                        <i
                            class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-primary transition-colors"></i>
                        <input type="text" name="username" required placeholder="fitness_pro"
                            class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none text-sm font-medium">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] uppercase tracking-widest font-bold text-slate-400 ml-1 mb-2">Email
                        Address</label>
                    <div class="relative group">
                        <i
                            class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-primary transition-colors"></i>
                        <input type="email" name="email" required placeholder="name@example.com"
                            class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none text-sm font-medium">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label
                            class="block text-[10px] uppercase tracking-widest font-bold text-slate-400 ml-1 mb-2">Password</label>
                        <input type="password" name="password" required
                            class="w-full px-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:border-primary transition-all outline-none text-sm">
                    </div>
                    <div>
                        <label
                            class="block text-[10px] uppercase tracking-widest font-bold text-slate-400 ml-1 mb-2">Confirm</label>
                        <input type="password" name="confirm_password" required
                            class="w-full px-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:border-primary transition-all outline-none text-sm">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-primary hover:bg-black text-white py-4 rounded-full font-bold text-[11px] uppercase tracking-[0.2em] transition-all shadow-lg shadow-primary/20 active:scale-[0.98]">
                        Complete Registration
                    </button>
                </div>
            </form>

            <div class="mt-10 text-center">
                <p class="text-[11px] uppercase tracking-widest text-slate-400 font-bold">
                    Already part of the team?
                    <a href="login.php"
                        class="text-primary hover:text-black transition-all ml-1 underline decoration-2 underline-offset-4">Login</a>
                </p>
            </div>
        </div>
    </main>

    <script>
    window.addEventListener('DOMContentLoaded', () => {
        const card = document.getElementById('registerCard');
        setTimeout(() => card.classList.add('visible'), 100);
    });
    </script>
</body>

</html>