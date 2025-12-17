<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_login();

$user_id = $_SESSION['user_id'];

// Fetch All History
$query = "
    SELECT 'payment' as type, amount, status, payment_date as date, CONCAT('Week ', week_number) as details FROM payments WHERE user_id = ? 
    UNION ALL 
    SELECT 'withdrawal' as type, amount, status, request_date as date, bank_name as details FROM withdrawals WHERE user_id = ? 
    UNION ALL
    SELECT 'deposit' as type, amount, status, created_at as date, 'Manual Deposit' as details FROM deposits WHERE user_id = ?
    ORDER BY date DESC
";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id, $user_id, $user_id]);
$history = $stmt->fetchAll();

$current_page = 'history';
$page_title = 'Transaction History';

require_once '../includes/user_head.php';
require_once '../includes/user_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-7xl mx-auto w-full flex flex-col gap-8">
        <div class="glass-panel rounded-2xl p-6">
            <h3 class="text-white text-lg font-bold mb-6">All Transactions</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase border-b border-white/5">
                            <th class="pb-3 pl-2 font-medium">Type</th>
                            <th class="pb-3 font-medium">Date</th>
                            <th class="pb-3 font-medium">Details</th>
                            <th class="pb-3 font-medium">Status</th>
                            <th class="pb-3 pr-2 text-right font-medium">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($history as $item): ?>
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                <td class="py-4 pl-2">
                                    <div class="flex items-center gap-3">
                                        <div class="size-8 rounded-full flex items-center justify-center 
                                            <?php echo $item['type'] == 'withdrawal' ? 'bg-orange-500/20 text-orange-400' : 'bg-primary/20 text-primary'; ?>">
                                            <span class="material-symbols-outlined text-[18px]">
                                                <?php echo $item['type'] == 'withdrawal' ? 'arrow_outward' : 'payments'; ?>
                                            </span>
                                        </div>
                                        <span class="text-white font-medium capitalize"><?php echo $item['type']; ?></span>
                                    </div>
                                </td>
                                <td class="py-4 text-gray-300"><?php echo date('M d, Y h:i A', strtotime($item['date'])); ?></td>
                                <td class="py-4 text-gray-400"><?php echo $item['details']; ?></td>
                                <td class="py-4">
                                    <span class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-medium 
                                        <?php echo ($item['status'] == 'paid' || $item['status'] == 'approved') ? 'bg-green-500/10 text-green-400' : (($item['status'] == 'pending') ? 'bg-yellow-500/10 text-yellow-400' : 'bg-red-500/10 text-red-400'); ?>">
                                        <?php echo ucfirst($item['status']); ?>
                                    </span>
                                </td>
                                <td class="py-4 pr-2 text-right font-bold <?php echo $item['type'] == 'withdrawal' ? 'text-red-400' : 'text-green-400'; ?>">
                                    <?php echo ($item['type'] == 'withdrawal' ? '-' : '+') . format_money($item['amount']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($history)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-gray-500">No transactions found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</div>
</body>

</html>