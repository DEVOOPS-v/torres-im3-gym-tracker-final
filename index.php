<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

// Fetch stats for display
try {
    $memberCount = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
    $activeSubs = $pdo->query("SELECT COUNT(*) FROM subscriptions WHERE status = 'active'")->fetchColumn();
    $planCount = $pdo->query("SELECT COUNT(*) FROM membership_plans")->fetchColumn();
} catch (PDOException $e) {
    $memberCount = 0;
    $activeSubs = 0;
    $planCount = 0;
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Additional custom animations & typography overrides -->
<style>
.bg-gradient-main {
    background: radial-gradient(circle at 0% 100%, rgba(37, 99, 235, 0.08) 0%, transparent 40%),
        radial-gradient(circle at 100% 100%, rgba(16, 185, 129, 0.08) 0%, transparent 40%),
        #f8fafc;
}

.floating-cursor {
    animation: float-cursor 5s ease-in-out infinite;
}

@keyframes float-cursor {

    0%,
    100% {
        transform: translate(0, 0);
    }

    50% {
        transform: translate(10px, -15px);
    }
}

.feature-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

@keyframes pulse-soft {

    0%,
    100% {
        opacity: 0.5;
    }

    50% {
        opacity: 1;
    }
}

.animate-pulse-soft {
    animation: pulse-soft 3s ease-in-out infinite;
}

.desktop-mockup {
    box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(0, 0, 0, 0.05);
}

.stat-number {
    background: linear-gradient(135deg, #2563eb, #10b981);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

[x-cloak] {
    display: none !important;
}

/* Ultra-light typography */
body {
    font-weight: 400;
}

h1,
h2,
h3,
h4,
h5,
h6 {
    font-weight: 500 !important;
    /* medium instead of semibold */
}

.font-light-custom {
    font-weight: 300 !important;
}
</style>

<!-- Hero Section -->
<section class="bg-gradient-main relative overflow-hidden">
    <div class="container mx-auto px-5 pt-16 pb-32">
        <!-- Floating elements (unchanged) -->
        <div class="absolute top-1/4 left-[5%] floating-cursor hidden lg:block">
            <div
                class="bg-slate-800 text-white px-4 py-1.5 rounded-full text-sm font-normal flex items-center gap-2 shadow-lg">
                <i class="fas fa-user-check"></i> 24 active today
            </div>
        </div>
        <div class="absolute top-1/3 right-[5%] floating-cursor hidden lg:block" style="animation-delay: 1s;">
            <div
                class="bg-slate-800 text-white px-4 py-1.5 rounded-full text-sm font-normal flex items-center gap-2 shadow-lg">
                <i class="fas fa-calendar-alt"></i> 12 expiring soon
            </div>
        </div>
        <div class="absolute bottom-20 left-[15%] floating-cursor hidden lg:block" style="animation-delay: 2s;">
            <div
                class="bg-emerald-100 text-emerald-800 px-4 py-1.5 rounded-full text-sm font-normal flex items-center gap-2 shadow-lg">
                <i class="fas fa-dumbbell"></i> 8 classes today
            </div>
        </div>

        <div class="max-w-7xl mx-auto text-center relative z-10">
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-medium tracking-tight mb-6 text-slate-900"
                data-aos="fade-up">
                Manage your gym,<br>
                <span class="text-slate-400 font-light italic">effortlessly</span>
            </h1>
            <p class="text-slate-500 text-lg md:text-xl max-w-2xl mx-auto mb-12 leading-relaxed font-normal"
                data-aos="fade-up" data-aos-delay="100">
                The all-in-one membership tracker for modern gyms. Streamline member management,
                track attendance, and automate subscriptions with a beautiful dashboard.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="200">
                <?php if (!isLoggedIn()): ?>
                <a href="register.php"
                    class="bg-primary text-white font-medium py-4 px-8 rounded-full hover:bg-primary-dark transition text-lg inline-flex items-center gap-2 shadow-lg shadow-primary/20">
                    Start Free Trial <i class="fas fa-arrow-right"></i>
                </a>
                <a href="login.php"
                    class="bg-white text-primary font-medium py-4 px-8 rounded-full shadow-md hover:shadow-lg transition text-lg">
                    Sign In
                </a>
                <?php else: ?>
                <a href="dashboard.php"
                    class="bg-primary text-white font-medium py-4 px-8 rounded-full hover:bg-primary-dark transition text-lg inline-flex items-center gap-2 shadow-lg shadow-primary/20">
                    Go to Dashboard <i class="fas fa-arrow-right"></i>
                </a>
                <?php endif; ?>
            </div>

            <!-- Desktop Mockup -->
            <div class="relative mt-20 max-w-6xl mx-auto" data-aos="zoom-out-up" data-aos-duration="1500">
                <div
                    class="relative mx-auto w-full max-w-4xl bg-white rounded-t-xl rounded-b-2xl shadow-2xl desktop-mockup overflow-hidden z-20 border border-slate-200">
                    <div class="bg-slate-100 px-4 py-3 flex items-center gap-2 border-b border-slate-200">
                        <div class="flex gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                        </div>
                        <div class="flex-1 text-center">
                            <div
                                class="inline-flex items-center gap-2 bg-white/80 rounded-full px-4 py-1 text-xs text-slate-500 font-normal">
                                <i class="fas fa-lock text-[10px]"></i>
                                app.gymtracker.com/dashboard
                            </div>
                        </div>
                        <div class="w-6"></div>
                    </div>
                    <div class="p-6 bg-white">
                        <div class="flex flex-wrap justify-between items-start gap-4 mb-6">
                            <div>
                                <h2 class="text-2xl font-medium text-slate-900">Good morning, Admin 👋</h2>
                                <p class="text-slate-500 text-sm font-normal">Your gym's activity overview</p>
                            </div>
                            <div class="px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-xl text-sm font-normal">
                                Today: <?= date('M d, Y') ?>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <p class="text-xs text-slate-400 uppercase font-medium tracking-wider">Total Members</p>
                                <p class="text-3xl font-medium mt-1 stat-number"><?= $memberCount ?></p>
                                <span class="text-xs text-emerald-600 mt-2 inline-block font-normal">↑ 12% from last
                                    month</span>
                            </div>
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <p class="text-xs text-slate-400 uppercase font-medium tracking-wider">Active
                                    Subscriptions</p>
                                <p class="text-3xl font-medium mt-1 stat-number"><?= $activeSubs ?></p>
                                <span class="text-xs text-emerald-600 mt-2 inline-block font-normal">↑ 8 new this
                                    week</span>
                            </div>
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <p class="text-xs text-slate-400 uppercase font-medium tracking-wider">Membership Plans
                                </p>
                                <p class="text-3xl font-medium mt-1 stat-number"><?= $planCount ?></p>
                                <span class="text-xs text-slate-500 mt-2 inline-block font-normal">Flexible
                                    options</span>
                            </div>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-5">
                            <div class="flex justify-between items-center mb-4">
                                <p class="font-medium text-slate-800">Recent Check-ins</p>
                                <a href="#" class="text-xs text-indigo-600 font-normal hover:underline">View all →</a>
                            </div>
                            <?php
                            $recentAttendance = [];
                            try {
                                $stmt = $pdo->query("SELECT a.check_in_time, m.first_name, m.last_name 
                                                     FROM attendance a 
                                                     JOIN members m ON a.member_id = m.id 
                                                     ORDER BY a.check_in_time DESC LIMIT 3");
                                $recentAttendance = $stmt->fetchAll();
                            } catch (Exception $e) {}
                            ?>
                            <?php if (!empty($recentAttendance)): ?>
                            <?php foreach ($recentAttendance as $item): ?>
                            <div class="flex justify-between items-center py-3 border-b border-slate-200 last:border-0">
                                <p class="font-normal text-sm">
                                    <span
                                        class="font-medium"><?= htmlspecialchars($item['first_name'] . ' ' . $item['last_name']) ?></span>
                                    checked in
                                </p>
                                <p class="text-xs text-slate-400 font-normal">
                                    <?= date('g:i A', strtotime($item['check_in_time'])) ?></p>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <p class="text-sm text-slate-400 py-2 font-normal">No recent check-ins</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="absolute -left-8 md:left-[-3%] bottom-1/4 w-64 bg-white/90 backdrop-blur-md rounded-2xl p-4 shadow-xl border border-slate-100 z-30 hidden lg:block"
                    data-aos="fade-right" data-aos-delay="600">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-chart-line text-emerald-600"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-medium tracking-wider">Retention Rate
                            </p>
                            <p class="text-xl font-medium text-emerald-600">94%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-24 bg-white">
    <div class="container mx-auto px-5">
        <div class="text-center mb-16" data-aos="fade-up">
            <span
                class="px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-xs font-medium uppercase tracking-wider">
                Everything you need
            </span>
            <h2 class="text-4xl md:text-5xl font-medium tracking-tight text-slate-900 mt-6 mb-6">
                Gym management <br>
                <span class="text-slate-400 font-normal">simplified</span>
            </h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto font-normal">
                From member sign-ups to attendance tracking, GymTracker handles the heavy lifting so you can focus on
                your clients.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $features = [
                ['icon' => 'fa-users', 'color' => 'indigo', 'title' => 'Member Management', 'desc' => 'Store member details, track status, and manage communication all in one place.'],
                ['icon' => 'fa-tags', 'color' => 'emerald', 'title' => 'Flexible Plans', 'desc' => 'Create and customize membership plans with different durations and pricing.'],
                ['icon' => 'fa-calendar-check', 'color' => 'amber', 'title' => 'Attendance Tracking', 'desc' => 'Check members in/out and monitor gym usage with detailed logs.'],
                ['icon' => 'fa-credit-card', 'color' => 'blue', 'title' => 'Subscription Management', 'desc' => 'Automatically track subscription status and payment records.'],
                ['icon' => 'fa-chart-bar', 'color' => 'purple', 'title' => 'Analytics Dashboard', 'desc' => 'Get insights on membership trends, revenue, and attendance.'],
                ['icon' => 'fa-shield-alt', 'color' => 'cyan', 'title' => 'Secure & Reliable', 'desc' => 'Your data is protected with best-in-class security practices.'],
            ];
            foreach ($features as $idx => $f):
                $colorClasses = [
                    'indigo' => 'bg-indigo-50 text-indigo-600',
                    'emerald' => 'bg-emerald-50 text-emerald-600',
                    'amber' => 'bg-amber-50 text-amber-600',
                    'blue' => 'bg-blue-50 text-blue-600',
                    'purple' => 'bg-purple-50 text-purple-600',
                    'cyan' => 'bg-cyan-50 text-cyan-600',
                ];
                $colorClass = $colorClasses[$f['color']] ?? 'bg-slate-50 text-slate-600';
            ?>
            <div class="feature-card p-8 rounded-3xl bg-white border border-slate-100 shadow-lg hover:shadow-xl transition-all group"
                data-aos="fade-up" data-aos-delay="<?= $idx * 100 ?>">
                <div
                    class="w-14 h-14 rounded-2xl <?= $colorClass ?> flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas <?= $f['icon'] ?> text-2xl"></i>
                </div>
                <h3 class="text-xl font-medium text-slate-900 mb-3"><?= $f['title'] ?></h3>
                <p class="text-slate-500 leading-relaxed font-normal"><?= $f['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-24 bg-slate-50">
    <div class="container mx-auto px-5">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <span
                    class="px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-xs font-medium uppercase tracking-wider">
                    Real-time Insights
                </span>
                <h2 class="text-4xl md:text-5xl font-medium tracking-tight text-slate-900 mt-6 mb-6">
                    Know your gym's <br> performance
                </h2>
                <p class="text-slate-500 text-lg mb-8 leading-relaxed font-normal">
                    Monitor membership growth, check-in frequency, and revenue trends. Make data-driven decisions to
                    boost retention and grow your business.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 text-slate-700 font-normal"><i
                            class="fas fa-check-circle text-emerald-500"></i> Live member count</li>
                    <li class="flex items-center gap-3 text-slate-700 font-normal"><i
                            class="fas fa-check-circle text-emerald-500"></i> Monthly revenue reports</li>
                    <li class="flex items-center gap-3 text-slate-700 font-normal"><i
                            class="fas fa-check-circle text-emerald-500"></i> Attendance heatmaps</li>
                    <li class="flex items-center gap-3 text-slate-700 font-normal"><i
                            class="fas fa-check-circle text-emerald-500"></i> Export to CSV / PDF</li>
                </ul>
            </div>
            <div class="relative" data-aos="fade-left">
                <div class="bg-white rounded-[3rem] p-8 shadow-2xl border border-slate-100">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h4 class="font-medium text-slate-900">Weekly Check-ins</h4>
                            <p class="text-sm text-slate-400 font-normal">Last 7 days</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-indigo-500"></div>
                            <span class="text-xs font-normal text-slate-500">Visits</span>
                        </div>
                    </div>
                    <div class="flex items-end justify-between gap-2 h-48 mb-6">
                        <?php foreach ([65, 45, 70, 55, 80, 60, 75] as $height): ?>
                        <div class="flex-1">
                            <div class="bg-indigo-500 rounded-t-lg transition-all duration-500 hover:bg-indigo-600"
                                style="height: <?= $height ?>%;"></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-100">
                        <div class="text-center">
                            <p class="text-xs text-slate-400 uppercase font-medium">Total Visits</p>
                            <p class="text-xl font-medium text-indigo-600">1,284</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-slate-400 uppercase font-medium">Avg Daily</p>
                            <p class="text-xl font-medium text-amber-600">183</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-slate-400 uppercase font-medium">Peak Day</p>
                            <p class="text-xl font-medium text-slate-900">Mon</p>
                        </div>
                    </div>
                </div>
                <div
                    class="absolute -top-6 -right-6 bg-white rounded-2xl shadow-xl p-3 border border-slate-100 animate-pulse-soft">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-sync-alt text-indigo-500"></i>
                        <span class="text-xs font-medium text-slate-700">Live updates</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-24 bg-white">
    <div class="container mx-auto px-5">
        <div class="text-center mb-16" data-aos="fade-up">
            <span
                class="px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-xs font-medium uppercase tracking-wider">
                Trusted by gym owners
            </span>
            <h2 class="text-4xl md:text-5xl font-medium tracking-tight text-slate-900 mt-6">
                What our customers say
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
            $testimonials = [
                ['name' => 'Sarah Johnson', 'role' => 'Owner, FitLife Gym', 'content' => 'GymTracker has streamlined our entire membership process. The attendance tracking alone saved us hours each week.', 'rating' => 5],
                ['name' => 'Michael Chen', 'role' => 'Manager, Core Fitness', 'content' => 'The dashboard gives me a clear view of our gym\'s health. I can\'t imagine going back to spreadsheets.', 'rating' => 5],
                ['name' => 'David Okonkwo', 'role' => 'Founder, PowerHouse', 'content' => 'Beautiful design and incredibly intuitive. My staff picked it up in minutes. Highly recommended!', 'rating' => 5],
            ];
            foreach ($testimonials as $idx => $t):
            ?>
            <div class="bg-white rounded-3xl p-8 shadow-lg border border-slate-100 hover:shadow-xl transition-all"
                data-aos="fade-up" data-aos-delay="<?= $idx * 100 ?>">
                <div class="flex gap-1 mb-6">
                    <?php for ($i = 0; $i < $t['rating']; $i++): ?>
                    <i class="fas fa-star text-amber-400 text-sm"></i>
                    <?php endfor; ?>
                </div>
                <p class="text-slate-600 leading-relaxed mb-6 font-normal">"<?= htmlspecialchars($t['content']) ?>"</p>
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-100 to-slate-100 flex items-center justify-center">
                        <i class="fas fa-user text-slate-500"></i>
                    </div>
                    <div>
                        <p class="font-medium text-slate-900 text-sm"><?= htmlspecialchars($t['name']) ?></p>
                        <p class="text-xs text-slate-400 font-normal"><?= htmlspecialchars($t['role']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24">
    <div class="container mx-auto px-5 max-w-6xl">
        <div class="rounded-[4rem] bg-gradient-to-br from-slate-900 to-slate-800 p-12 md:p-20 text-center text-white relative overflow-hidden shadow-2xl"
            data-aos="fade-up">
            <div
                class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2">
            </div>
            <div
                class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2">
            </div>
            <h2 class="text-4xl md:text-6xl font-medium mb-6 tracking-tighter leading-tight">
                Ready to streamline your gym?
            </h2>
            <p class="text-slate-300 text-lg mb-12 max-w-2xl mx-auto font-normal">
                Join hundreds of gym owners who use GymTracker to manage memberships, track attendance, and grow their
                business.
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <?php if (!isLoggedIn()): ?>
                <a href="register.php"
                    class="bg-white text-slate-900 font-medium px-10 py-5 rounded-2xl hover:scale-105 transition-transform text-lg shadow-xl shadow-black/20 inline-flex items-center gap-2">
                    Start Free Trial <i class="fas fa-arrow-right"></i>
                </a>
                <a href="login.php"
                    class="bg-slate-800 text-white font-medium px-10 py-5 rounded-2xl border border-slate-600 hover:bg-slate-700 transition-all text-lg inline-flex items-center gap-2">
                    Sign In
                </a>
                <?php else: ?>
                <a href="dashboard.php"
                    class="bg-white text-slate-900 font-medium px-10 py-5 rounded-2xl hover:scale-105 transition-transform text-lg shadow-xl shadow-black/20 inline-flex items-center gap-2">
                    Go to Dashboard <i class="fas fa-arrow-right"></i>
                </a>
                <?php endif; ?>
            </div>
            <p class="text-slate-400 text-sm mt-8 font-normal">No credit card required · 14-day free trial</p>
        </div>
    </div>
</section>

<!-- AOS Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({
    duration: 1000,
    once: true,
    easing: 'ease-out-expo'
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>