<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden glass-panel backdrop-blur-sm transition-opacity" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<aside id="sidebar" class="fixed md:relative top-0 left-0 w-64 h-full flex flex-col glass-panel z-50 border-r border-glass-border transform -translate-x-full md:translate-x-0 transition-transform duration-300 bg-[#101822]">
    <div class="p-6 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-white font-bold">RE</div>
            <h1 class="text-white text-lg font-bold leading-none tracking-tight">Resurrection <br /><span class="text-primary text-sm font-normal">Empowerment</span></h1>
        </div>
        <!-- Close Button (Mobile) -->
        <button class="md:hidden text-gray-400 hover:text-white" onclick="toggleSidebar()">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <nav class="flex-1 px-4 py-4 flex flex-col gap-2">
        <a class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $current_page == 'dashboard' ? 'bg-primary/20 text-primary border border-primary/20 shadow-[0_0_15px_rgba(19,109,236,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white transition-colors'; ?>" href="dashboard.php">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="text-sm font-medium">Overview</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $current_page == 'history' ? 'bg-primary/20 text-primary border border-primary/20 shadow-[0_0_15px_rgba(19,109,236,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white transition-colors'; ?>" href="history.php">
            <span class="material-symbols-outlined">history</span>
            <span class="text-sm font-medium">History</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $current_page == 'wallet' ? 'bg-primary/20 text-primary border border-primary/20 shadow-[0_0_15px_rgba(19,109,236,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white transition-colors'; ?>" href="wallet.php">
            <span class="material-symbols-outlined">account_balance_wallet</span>
            <span class="text-sm font-medium">Wallet</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $current_page == 'withdraw' ? 'bg-primary/20 text-primary border border-primary/20 shadow-[0_0_15px_rgba(19,109,236,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white transition-colors'; ?>" href="withdraw.php">
            <span class="material-symbols-outlined">payments</span>
            <span class="text-sm font-medium">Withdraw</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $current_page == 'contributions' ? 'bg-primary/20 text-primary border border-primary/20 shadow-[0_0_15px_rgba(19,109,236,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white transition-colors'; ?>" href="contributions.php">
            <span class="material-symbols-outlined">savings</span>
            <span class="text-sm font-medium">Contributions</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $current_page == 'kyc' ? 'bg-primary/20 text-primary border border-primary/20 shadow-[0_0_15px_rgba(19,109,236,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white transition-colors'; ?>" href="kyc.php">
            <span class="material-symbols-outlined">verified_user</span>
            <span class="text-sm font-medium">KYC Verification</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo $current_page == 'settings' ? 'bg-primary/20 text-primary border border-primary/20 shadow-[0_0_15px_rgba(19,109,236,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white transition-colors'; ?>" href="settings.php">
            <span class="material-symbols-outlined">settings</span>
            <span class="text-sm font-medium">Settings</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors" href="../logout.php">
            <span class="material-symbols-outlined">logout</span>
            <span class="text-sm font-medium">Logout</span>
        </a>
    </nav>
    <div class="p-4 border-t border-glass-border">
        <div class="glass-panel rounded-xl p-3 flex items-center gap-3">
            <div class="bg-center bg-no-repeat bg-cover rounded-full size-10 ring-2 ring-primary/50 flex items-center justify-center bg-gray-700">
                <span class="material-symbols-outlined text-white">person</span>
            </div>
            <div class="flex flex-col overflow-hidden">
                <p class="text-white text-sm font-bold truncate"><?php echo $_SESSION['user_name']; ?></p>
                <p class="text-primary text-xs truncate">Member</p>
            </div>
        </div>
    </div>
</aside>