<?php
// Ensure auth logic is loaded
require_once __DIR__ . '/auth.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymTracker | Platinum Membership Management</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;600;700&family=DM+Serif+Display&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#0f172a',
                    accent: '#2563eb',
                    'slate-surface': '#fcfcfb',
                },
                fontFamily: {
                    // Inter is now the default "sans" for a modern, tech-focused look
                    sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                    brand: ['Poppins', 'sans-serif'],
                    serif: ['DM Serif Display', 'serif'],
                },
                borderRadius: {
                    'xl': '1rem',
                    '2xl': '1.5rem',
                }
            }
        }
    }
    </script>

    <style>
    [x-cloak] {
        display: none !important;
    }

    /* Active indicator using a soft pill instead of a dot for the Inter aesthetic */
    .nav-link-active {
        background-color: #f1f5f9;
        color: #2563eb !important;
    }

    body {
        background-color: #fcfcfb;
        letter-spacing: -0.01em;
        /* Inter looks best with a tiny bit of negative tracking */
    }
    </style>
</head>

<body class="bg-slate-surface text-slate-900 antialiased min-h-screen flex flex-col font-sans">

    <nav class="sticky top-0 z-50 bg-white/70 backdrop-blur-xl border-b border-slate-100"
        x-data="{ mobileMenuOpen: false }" data-aos="fade-down" data-aos-duration="800">

        <div class="container mx-auto px-6 h-20 flex justify-between items-center">

            <a href="dashboard.php" class="flex items-center gap-3 group">
                <div
                    class="bg-primary p-2.5 rounded-2xl group-hover:scale-105 transition-all duration-300 shadow-lg shadow-slate-200">
                    <i class="fas fa-dumbbell text-white text-base"></i>
                </div>
                <span class="text-xl font-brand font-bold tracking-tight text-slate-900">
                    Gym<span class="text-accent">Tracker</span>
                </span>
            </a>

            <ul class="hidden lg:flex items-center gap-1">
                <?php if (isLoggedIn()): ?>
                <?php
                    $nav_items = [
                        'dashboard.php' => 'Analytics',
                        'members.php' => 'Members',
                        'plans.php' => 'Plans',
                        'subscriptions.php' => 'Billing',
                        'attendance.php' => 'Logs'
                    ];
                    foreach ($nav_items as $url => $label):
                ?>
                <li>
                    <a href="<?= $url ?>"
                        class="px-4 py-2 rounded-xl text-[12px] font-semibold transition-all <?= $current_page == $url ? 'nav-link-active' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50' ?>">
                        <?= $label ?>
                    </a>
                </li>
                <?php endforeach; ?>

                <li class="ml-4 pl-4 border-l border-slate-100 relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false"
                        class="flex items-center gap-3 p-1 rounded-2xl hover:bg-slate-50 transition-all">
                        <div
                            class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center text-primary text-xs font-bold border border-slate-200">
                            <?= strtoupper(substr($_SESSION['username'] ?? 'A', 0, 1)) ?>
                        </div>
                        <i class="fas fa-chevron-down text-[10px] text-slate-400"></i>
                    </button>

                    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        class="absolute right-0 mt-4 w-52 bg-white rounded-2xl shadow-2xl shadow-slate-200/60 border border-slate-100 py-2 z-50">
                        <a href="profile.php"
                            class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 transition-all">
                            <i class="fas fa-circle-user opacity-30 text-base"></i> Profile
                        </a>
                        <a href="logout.php"
                            class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 font-semibold transition-all">
                            <i class="fas fa-power-off opacity-60 text-base"></i> Logout
                        </a>
                    </div>
                </li>
                <?php else: ?>
                <li><a href="login.php" class="px-6 py-2 text-sm font-semibold text-slate-600 hover:text-primary">Sign
                        In</a></li>
                <li><a href="register.php"
                        class="ml-2 bg-primary text-white px-6 py-2.5 rounded-xl hover:bg-slate-800 transition shadow-md font-semibold text-sm">Join</a>
                </li>
                <?php endif; ?>
            </ul>

            <button @click="mobileMenuOpen = !mobileMenuOpen"
                class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-600">
                <i class="fas" :class="mobileMenuOpen ? 'fa-x' : 'fa-bars-staggered'"></i>
            </button>
        </div>

        <div x-show="mobileMenuOpen" x-cloak x-transition
            class="lg:hidden bg-white border-t border-slate-50 absolute w-full shadow-2xl p-6 space-y-3">
            <?php if (isLoggedIn()): ?>
            <?php foreach ($nav_items as $url => $label): ?>
            <a href="<?= $url ?>"
                class="block px-4 py-3 rounded-xl font-semibold <?= $current_page == $url ? 'bg-primary text-white' : 'text-slate-600 bg-slate-50' ?>">
                <?= $label ?>
            </a>
            <?php endforeach; ?>
            <a href="logout.php" class="block px-4 py-3 text-red-600 font-bold bg-red-50 rounded-xl">Logout</a>
            <?php else: ?>
            <a href="login.php" class="block px-4 py-3 bg-slate-50 rounded-xl font-bold text-center">Login</a>
            <a href="register.php"
                class="block px-4 py-3 bg-primary text-white rounded-xl font-bold text-center">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-12 flex-grow" data-aos="fade-up">