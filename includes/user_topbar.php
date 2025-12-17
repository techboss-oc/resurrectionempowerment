<header class="h-20 flex items-center justify-between px-6 md:px-10 border-b border-glass-border bg-[#101822]/80 backdrop-blur-md sticky top-0 z-30">
    <div class="flex flex-col">
        <h2 class="text-white text-xl md:text-2xl font-bold tracking-tight"><?php echo $page_title ?? 'Dashboard'; ?></h2>
        <p class="text-gray-400 text-xs md:text-sm">Welcome back, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>.</p>
    </div>
    <div class="flex items-center gap-4">
        <button class="relative flex items-center justify-center size-10 rounded-full bg-white/5 hover:bg-white/10 transition-colors border border-white/5">
            <span class="material-symbols-outlined text-white">notifications</span>
            <span class="absolute top-2 right-2 size-2 bg-red-500 rounded-full animate-pulse"></span>
        </button>
        <!-- Mobile Menu Button -->
        <button class="md:hidden flex items-center justify-center size-10 rounded-full bg-white/5 text-white" onclick="toggleSidebar()">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </div>
</header>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        if (sidebar.classList.contains('-translate-x-full')) {
            // Open
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        } else {
            // Close
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }
    }
</script>