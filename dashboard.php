<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();

// Fetch counts
$memberCount = $pdo->query("SELECT COUNT(*) AS total FROM members")->fetch()['total'];
$activeSubs = $pdo->query("SELECT COUNT(*) AS total FROM subscriptions WHERE status='active'")->fetch()['total'];
$todayAttend = $pdo->query("SELECT COUNT(*) AS total FROM attendance WHERE DATE(check_in_time) = CURDATE()")->fetch()['total'];
$planCount = $pdo->query("SELECT COUNT(*) AS total FROM membership_plans")->fetch()['total'];

require_once 'includes/header.php';
?>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link
    href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:italic,regular&family=Inter:wght@200;300;400;500&display=swap"
    rel="stylesheet">

<style>
:root {
    --bg-color: #f9f8f6;
    --accent-color: #1a1a1a;
}

body {
    background-color: var(--bg-color);
    font-family: 'Inter', sans-serif;
    -webkit-font-smoothing: antialiased;
    overflow-x: hidden;
    /* Recommended when using AOS */
}

.font-serif {
    font-family: 'DM Serif Display', serif;
}

.metric-title {
    font-size: clamp(3rem, 10vw, 6rem);
    line-height: 0.9;
    letter-spacing: -0.04em;
}

/* Updated Reveal Line for AOS */
.reveal-line {
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 1.2s cubic-bezier(0.19, 1, 0.22, 1);
}

/* This class is added by AOS when the element enters the viewport */
[data-aos].aos-animate .reveal-line {
    transform: scaleX(1);
}

.glass-effect {
    background: rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.btn-pill {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-pill:hover {
    transform: translateY(-2px);
    background-color: var(--accent-color);
    color: white;
}
</style>

<main class="max-w-7xl mx-auto px-8 py-16 lg:py-24">

    <header class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-24 items-start" data-aos="fade-up"
        data-aos-duration="1000">
        <div class="lg:col-span-8">
            <nav class="flex items-center gap-4 mb-8 text-[10px] uppercase tracking-[0.3em] text-slate-400">
                <span>Index</span>
                <span class="w-8 h-[1px] bg-slate-200"></span>
                <span>Dashboard 2026</span>
            </nav>
            <h2 class="text-6xl lg:text-8xl font-serif text-slate-900 leading-[1.1]">
                Gym <span class="italic font-light text-slate-400">Management</span><br>
                Intelligence.
            </h2>
        </div>
        <div class="lg:col-span-4 flex flex-col items-start lg:items-end justify-between h-full pt-12 lg:pt-20"
            data-aos="fade-left" data-aos-delay="300">
            <p class="text-sm text-slate-500 font-light max-w-xs lg:text-right leading-relaxed mb-8">
                Synthesizing real-time facility flow and membership growth metrics into a singular visual narrative.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="attendance.php"
                    class="btn-pill px-6 py-3 rounded-full border border-slate-200 text-[11px] uppercase tracking-widest text-slate-600">
                    Log Activity
                </a>
                <a href="members.php"
                    class="btn-pill px-6 py-3 rounded-full bg-slate-900 text-white text-[11px] uppercase tracking-widest">
                    Add Member
                </a>
            </div>
        </div>
    </header>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-16 mb-32">
        <div class="lg:col-span-5 group cursor-default" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center gap-4 mb-6">
                <span class="text-[10px] font-medium text-slate-400">01 / COMMUNITY</span>
            </div>
            <div class="flex items-baseline gap-4">
                <h3 class="metric-title font-serif text-slate-900"><?= number_format($memberCount) ?></h3>
                <span class="text-slate-400 italic text-lg">Total</span>
            </div>
            <div class="w-full h-[1px] bg-slate-200 mt-8 relative overflow-hidden">
                <div class="reveal-line absolute inset-0 bg-slate-900"></div>
            </div>
        </div>

        <div class="lg:col-span-4 group lg:border-l lg:pl-16 border-slate-100 cursor-default" data-aos="fade-up"
            data-aos-delay="200">
            <div class="flex items-center gap-4 mb-6">
                <span class="text-[10px] font-medium text-slate-400">02 / DAILY FLOW</span>
            </div>
            <div class="flex items-baseline gap-4">
                <h3 class="metric-title font-serif text-slate-900"><?= number_format($todayAttend) ?></h3>
                <span class="text-slate-400 italic text-lg">Today</span>
            </div>
            <div class="w-full h-[1px] bg-slate-200 mt-8 relative overflow-hidden">
                <div class="reveal-line absolute inset-0 bg-blue-500"></div>
            </div>
        </div>

        <div class="lg:col-span-3 flex items-end" data-aos="zoom-in" data-aos-delay="400">
            <div class="glass-effect p-8 rounded-[2rem] w-full">
                <p class="text-[10px] uppercase tracking-widest text-slate-400 mb-2">Revenue Streams</p>
                <p class="text-3xl font-serif text-slate-900 mb-4"><?= number_format($activeSubs) ?></p>
                <div class="flex items-center gap-2 text-emerald-500">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                    </svg>
                    <span class="text-[10px] font-medium tracking-tighter">Performance Peak</span>
                </div>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-20 items-stretch">
        <div class="lg:col-span-7" data-aos="fade-right" data-aos-offset="200">
            <h4 class="text-[10px] uppercase tracking-[0.3em] text-slate-400 mb-12">Core Operations</h4>
            <div class="space-y-2">
                <a href="members.php"
                    class="group flex items-center justify-between py-10 border-b border-slate-100 hover:px-6 transition-all duration-500">
                    <div class="flex items-center gap-8">
                        <span class="text-[10px] text-slate-300 font-light tracking-widest">001</span>
                        <span class="text-2xl font-light text-slate-600 group-hover:text-slate-900">Member
                            Directory</span>
                    </div>
                    <div
                        class="w-12 h-12 rounded-full border border-slate-100 flex items-center justify-center group-hover:bg-slate-900 group-hover:text-white transition-all duration-500">
                        <i
                            class="fas fa-arrow-right text-xs transform -rotate-45 group-hover:rotate-0 transition-transform"></i>
                    </div>
                </a>

                <a href="attendance.php"
                    class="group flex items-center justify-between py-10 border-b border-slate-100 hover:px-6 transition-all duration-500">
                    <div class="flex items-center gap-8">
                        <span class="text-[10px] text-slate-300 font-light tracking-widest">002</span>
                        <span class="text-2xl font-light text-slate-600 group-hover:text-slate-900">Attendance
                            Analytics</span>
                    </div>
                    <div
                        class="w-12 h-12 rounded-full border border-slate-100 flex items-center justify-center group-hover:bg-slate-900 group-hover:text-white transition-all duration-500">
                        <i
                            class="fas fa-arrow-right text-xs transform -rotate-45 group-hover:rotate-0 transition-transform"></i>
                    </div>
                </a>
            </div>
        </div>

        <div class="lg:col-span-5" data-aos="fade-left" data-aos-offset="200">
            <div
                class="bg-white rounded-[3rem] p-12 h-full flex flex-col justify-between border border-slate-100 shadow-sm relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-3xl font-serif text-slate-900 mb-6 leading-tight">
                        Infrastructure <br><span class="italic text-slate-400">Snapshot.</span>
                    </h3>
                    <div class="space-y-6">
                        <div class="flex justify-between items-end border-b border-slate-50 pb-4">
                            <span class="text-sm text-slate-500 font-light">Available Plans</span>
                            <span class="text-2xl font-serif"><?= $planCount ?></span>
                        </div>
                        <p class="text-sm text-slate-400 font-light leading-relaxed">
                            Your retention rate is currently hovering above the 2026 industry average. Promoting your
                            <strong>morning-specific plans</strong> could optimize flow.
                        </p>
                    </div>
                </div>

                <div class="pt-12 relative z-10">
                    <button
                        class="text-[10px] uppercase tracking-[0.2em] font-medium text-slate-900 flex items-center gap-4 group">
                        Analyze System Vitals
                        <span
                            class="w-12 h-[1px] bg-slate-200 group-hover:w-20 group-hover:bg-slate-900 transition-all duration-500"></span>
                    </button>
                </div>

                <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-slate-50 rounded-full"></div>
            </div>
        </div>
    </section>
</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
// Initialize AOS
AOS.init({
    duration: 800, // Animation speed
    easing: 'ease-in-out-sine',
    once: true, // Only animate once
    mirror: false
});
</script>

<?php echo '</body></html>'; ?>