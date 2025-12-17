<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_admin();

// Stats
$stats = [];

// Total Users
$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$stats['total_users'] = $stmt->fetchColumn();

// Pending KYC
$stmt = $pdo->query("SELECT COUNT(*) FROM kyc_records WHERE status = 'pending'");
$stats['pending_kyc'] = $stmt->fetchColumn();

// Pending Withdrawals
$stmt = $pdo->query("SELECT COUNT(*) FROM withdrawals WHERE status = 'pending'");
$stats['pending_withdrawals'] = $stmt->fetchColumn();

// Total Contributions (Payments)
$stmt = $pdo->query("SELECT SUM(amount) FROM payments WHERE status = 'paid'");
$stats['total_contributions'] = $stmt->fetchColumn() ?: 0;

$current_page = 'dashboard';
$page_title = 'Admin Dashboard';

require_once '../includes/user_head.php'; // Reuse head
require_once '../includes/admin_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-7xl mx-auto w-full flex flex-col gap-8">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="glass-panel p-6 rounded-xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <span class="material-symbols-outlined text-6xl text-blue-500">group</span>
                </div>
                <p class="text-gray-400 text-sm uppercase tracking-wider mb-1">Total Users</p>
                <p class="text-3xl font-bold text-white"><?php echo $stats['total_users']; ?></p>
            </div>

            <div class="glass-panel p-6 rounded-xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <span class="material-symbols-outlined text-6xl text-yellow-500">verified_user</span>
                </div>
                <p class="text-gray-400 text-sm uppercase tracking-wider mb-1">Pending KYC</p>
                <p class="text-3xl font-bold text-white"><?php echo $stats['pending_kyc']; ?></p>
                <?php if ($stats['pending_kyc'] > 0): ?>
                    <a href="kyc.php" class="text-yellow-500 text-xs mt-2 inline-block hover:underline">Review Requests &rarr;</a>
                <?php endif; ?>
            </div>

            <div class="glass-panel p-6 rounded-xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <span class="material-symbols-outlined text-6xl text-red-500">payments</span>
                </div>
                <p class="text-gray-400 text-sm uppercase tracking-wider mb-1">Pending Withdrawals</p>
                <p class="text-3xl font-bold text-white"><?php echo $stats['pending_withdrawals']; ?></p>
                <?php if ($stats['pending_withdrawals'] > 0): ?>
                    <a href="withdrawals.php" class="text-red-500 text-xs mt-2 inline-block hover:underline">Process Requests &rarr;</a>
                <?php endif; ?>
            </div>

            <div class="glass-panel p-6 rounded-xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <span class="material-symbols-outlined text-6xl text-green-500">account_balance</span>
                </div>
                <p class="text-gray-400 text-sm uppercase tracking-wider mb-1">Total Contributions</p>
                <p class="text-3xl font-bold text-white"><?php echo format_money($stats['total_contributions']); ?></p>
            </div>
        </div>

        <!-- Recent Activity (KYC & Withdrawals) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Pending KYC -->
            <div class="glass-panel rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-white text-lg font-bold">Recent KYC Requests</h3>
                    <a href="kyc.php" class="text-primary text-sm hover:underline">View All</a>
                </div>
                <?php
                $stmt = $pdo->query("SELECT k.*, u.full_name, u.email FROM kyc_records k JOIN users u ON k.user_id = u.id WHERE k.status = 'pending' ORDER BY k.submitted_at DESC LIMIT 5");
                $pending_kycs = $stmt->fetchAll();
                ?>
                <div class="space-y-4">
                    <?php foreach ($pending_kycs as $k): ?>
                        <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="size-10 bg-gray-700 rounded-full flex items-center justify-center text-white font-bold">
                                    <?php echo strtoupper(substr($k['full_name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <p class="text-white text-sm font-medium"><?php echo $k['full_name']; ?></p>
                                    <p class="text-gray-500 text-xs"><?php echo $k['id_type']; ?></p>
                                </div>
                            </div>
                            <a href="kyc_detail.php?id=<?php echo $k['id']; ?>" class="px-3 py-1 bg-primary/20 text-primary text-xs rounded hover:bg-primary/30 transition-colors">Review</a>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($pending_kycs)): ?>
                        <p class="text-gray-500 text-center py-4">No pending KYC requests.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pending Withdrawals -->
            <div class="glass-panel rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-white text-lg font-bold">Pending Withdrawals</h3>
                    <a href="withdrawals.php" class="text-primary text-sm hover:underline">View All</a>
                </div>
                <?php
                $stmt = $pdo->query("SELECT w.*, u.full_name FROM withdrawals w JOIN users u ON w.user_id = u.id WHERE w.status = 'pending' ORDER BY w.request_date DESC LIMIT 5");
                $pending_withdrawals = $stmt->fetchAll();
                ?>
                <div class="space-y-4">
                    <?php foreach ($pending_withdrawals as $w): ?>
                        <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="size-10 bg-gray-700 rounded-full flex items-center justify-center text-white font-bold">
                                    <?php echo strtoupper(substr($w['full_name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <p class="text-white text-sm font-medium"><?php echo $w['full_name']; ?></p>
                                    <p class="text-gray-500 text-xs"><?php echo format_money($w['amount']); ?></p>
                                </div>
                            </div>
                            <a href="withdrawals.php" class="px-3 py-1 bg-red-500/20 text-red-500 text-xs rounded hover:bg-red-500/30 transition-colors">Process</a>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($pending_withdrawals)): ?>
                        <p class="text-gray-500 text-center py-4">No pending withdrawals.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
</div>
</body>

</html>