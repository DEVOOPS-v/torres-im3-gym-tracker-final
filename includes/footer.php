</main>

<footer class="mt-20 border-t border-slate-100 bg-white/50 backdrop-blur-md py-12">
    <div class="max-w-7xl mx-auto px-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-8">

            <div class="text-center md:text-left">
                <h3 class="font-serif text-xl mb-2">Gym<span class="italic text-slate-400">Tracker</span>.</h3>
                <p class="text-[10px] uppercase tracking-[0.2em] text-slate-400 font-medium">
                    &copy; <?= date('Y') ?> Advanced Membership Systems. All rights reserved.
                </p>
            </div>

            <div class="flex gap-8 items-center text-[10px] uppercase tracking-widest font-bold text-slate-500">
                <a href="dashboard.php" class="hover:text-slate-900 transition-colors">Analytics</a>
                <a href="members.php" class="hover:text-slate-900 transition-colors">Directory</a>
                <a href="attendance.php" class="hover:text-slate-900 transition-colors">Logs</a>
            </div>

            <div class="flex items-center gap-3 px-4 py-2 bg-slate-50 rounded-full border border-slate-100">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span class="text-[9px] uppercase tracking-widest font-bold text-slate-400">System Operational</span>
            </div>

        </div>

        <div class="mt-12 w-full h-[1px] bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>
    </div>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS animations globally
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-out-expo'
    });

    // Simple Mobile Menu Toggle logic (optional)
    const currentYear = new Date().getFullYear();
</script>
</body>

</html>