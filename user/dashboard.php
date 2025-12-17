<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_login();

$user_id = $_SESSION['user_id'];

// Fetch Wallet Balance
$stmt = $pdo->prepare("SELECT balance FROM wallets WHERE user_id = ?");
$stmt->execute([$user_id]);
$wallet = $stmt->fetch();
$balance = $wallet ? $wallet['balance'] : 0.00;

// Fetch Active Contribution
$stmt = $pdo->prepare("SELECT * FROM user_contributions WHERE user_id = ? AND status = 'active' LIMIT 1");
$stmt->execute([$user_id]);
$contribution = $stmt->fetch();

$recent = [];
// Fetch recent transactions across payments, withdrawals, and manual deposits
$recentQuery = "
    SELECT 'payment' as type, amount, status, payment_date as date FROM payments WHERE user_id = ?
    UNION ALL
    SELECT 'withdrawal' as type, amount, status, request_date as date FROM withdrawals WHERE user_id = ?
    UNION ALL
    SELECT 'deposit' as type, amount, status, created_at as date FROM deposits WHERE user_id = ?
    ORDER BY date DESC
    LIMIT 8
";
$stmt = $pdo->prepare($recentQuery);
$stmt->execute([$user_id, $user_id, $user_id]);
$recent = $stmt->fetchAll();
$current_page = 'dashboard';
$page_title = 'Dashboard Overview';

require_once '../includes/user_head.php';
require_once '../includes/user_sidebar.php';
?>

<!-- Main Content -->
<main class="flex-1 flex flex-col h-full overflow-hidden relative z-10">
    <?php require_once '../includes/user_topbar.php'; ?>

    <!-- Scrollable Dashboard Content -->
    <div class="flex-1 overflow-y-auto p-6 md:p-10 scroll-smooth">
        <div class="max-w-7xl mx-auto flex flex-col gap-8">

            <!-- Hero Section: Countdown & Payment -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Hero Card -->
                <div class="lg:col-span-8 glass-panel rounded-2xl p-0 overflow-hidden relative group">
                    <!-- Background gradient effect -->
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/10 via-transparent to-transparent opacity-50"></div>
                    <div class="relative p-6 md:p-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
                        <div class="flex flex-col gap-4 z-10">
                            <?php if ($contribution): ?>
                                <div class="flex items-center gap-2">
                                    <div class="px-2 py-1 rounded bg-orange-500/20 text-orange-400 text-xs font-bold border border-orange-500/20 uppercase tracking-wider">
                                        Active Cycle
                                    </div>
                                    <span class="text-gray-400 text-sm">Weekly Contribution</span>
                                </div>
                                <div>
                                    <h1 class="text-4xl md:text-5xl font-bold text-white tracking-tight neon-text">₦ 5,000.00</h1>
                                    <p class="text-gray-400 mt-2 text-sm">Next Due: <span class="text-white font-medium">Friday</span></p>
                                </div>
                                <div class="flex gap-3 mt-2">
                                    <a href="contributions.php" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white text-sm font-bold rounded-xl shadow-[0_0_20px_rgba(19,109,236,0.4)] transition-all transform hover:scale-105 flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[20px]">credit_card</span>
                                        Pay Now
                                    </a>
                                </div>
                            <?php else: ?>
                                <div>
                                    <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">No Active Contribution</h1>
                                    <p class="text-gray-400 mt-2 text-sm">Start a plan to earn interest.</p>
                                </div>
                                <div class="flex gap-3 mt-2">
                                    <a href="contributions.php" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white text-sm font-bold rounded-xl shadow-[0_0_20px_rgba(19,109,236,0.4)] transition-all transform hover:scale-105 flex items-center gap-2">
                                        Start Plan
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- Decorative Progress Bar at bottom of card -->
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-white/5">
                        <div class="h-full bg-gradient-to-r from-primary to-cyan-400 w-[0%] shadow-[0_0_10px_rgba(19,109,236,0.8)]"></div>
                    </div>
                </div>

                <!-- Mini Stats / Wallet -->
                <div class="lg:col-span-4 flex flex-col gap-6">
                    <div class="glass-panel rounded-2xl p-6 h-full flex flex-col justify-between relative overflow-hidden">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-400 text-sm">Wallet Balance</p>
                                <h3 class="text-2xl font-bold text-white mt-1"><?php echo format_money($balance); ?></h3>
                            </div>
                            <div class="size-10 rounded-full bg-green-500/10 flex items-center justify-center text-green-400 border border-green-500/20">
                                <span class="material-symbols-outlined">trending_up</span>
                            </div>
                        </div>
                        <div class="mt-6 flex gap-2">
                            <a href="wallet.php" class="flex-1 py-2 rounded-lg bg-white/5 hover:bg-white/10 text-white text-xs font-medium border border-white/10 transition-colors flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">add</span> Top Up
                            </a>
                            <a href="withdraw.php" class="flex-1 py-2 rounded-lg bg-white/5 hover:bg-white/10 text-white text-xs font-medium border border-white/10 transition-colors flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">arrow_outward</span> Withdraw
                            </a>
                        </div>
                        <!-- Background decoration -->
                        <div class="absolute -right-6 -bottom-6 size-32 bg-primary/10 rounded-full blur-2xl"></div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="glass-panel rounded-2xl p-6 overflow-hidden">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-white">Recent Transactions</h3>
                    <a class="text-primary text-sm hover:text-white transition-colors" href="history.php">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-gray-400 text-xs uppercase border-b border-white/5">
                                <th class="pb-3 pl-2 font-medium">Type</th>
                                <th class="pb-3 font-medium">Date</th>
                                <th class="pb-3 font-medium">Status</th>
                                <th class="pb-3 pr-2 text-right font-medium">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php if (count($recent) > 0): ?>
                                <?php foreach ($recent as $item): ?>
                                    <tr class="group hover:bg-white/5 transition-colors border-b border-white/5">
                                        <td class="py-4 pl-2">
                                            <div class="flex items-center gap-3">
                                                <div class="size-8 rounded-full flex items-center justify-center <?php echo $item['type'] == 'withdrawal' ? 'bg-orange-500/20 text-orange-400' : 'bg-primary/20 text-primary'; ?>">
                                                    <span class="material-symbols-outlined text-[18px]">
                                                        <?php echo $item['type'] == 'withdrawal' ? 'arrow_outward' : 'payments'; ?>
                                                    </span>
                                                </div>
                                                <span class="text-white font-medium capitalize"><?php echo $item['type']; ?></span>
                                            </div>
                                        </td>
                                        <td class="py-4 text-gray-300"><?php echo date('M d, Y h:i A', strtotime($item['date'])); ?></td>
                                        <td class="py-4">
                                            <span class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-medium <?php echo ($item['status'] == 'paid' || $item['status'] == 'approved') ? 'bg-green-500/10 text-green-400' : (($item['status'] == 'pending') ? 'bg-yellow-500/10 text-yellow-400' : 'bg-red-500/10 text-red-400'); ?>">
                                                <?php echo ucfirst($item['status']); ?>
                                            </span>
                                        </td>
                                        <td class="py-4 pr-2 text-right font-bold <?php echo $item['type'] == 'withdrawal' ? 'text-red-400' : 'text-green-400'; ?>">
                                            <?php echo ($item['type'] == 'withdrawal' ? '-' : '+') . format_money($item['amount']); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr class="group hover:bg-white/5 transition-colors border-b border-white/5">
                                    <td class="py-4 pl-2" colspan="4">
                                        <div class="text-center text-gray-500 py-4">No recent transactions found.</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Trust Footer -->
            <div class="flex justify-center items-center gap-2 py-4 opacity-50">
                <span class="material-symbols-outlined text-[16px] text-gray-400">lock</span>
                <p class="text-xs text-gray-400">Secured with 256-bit SSL Encryption. Resurrection Empowerment © <?php echo date('Y'); ?></p>
            </div>
        </div>
    </div>
</main>
</div>
</body>

</html>