<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_admin();

// Fetch Payments
$stmt = $pdo->query("SELECT p.*, u.full_name, u.email, c.name as plan_name 
                     FROM payments p 
                     JOIN users u ON p.user_id = u.id 
                     JOIN user_contributions uc ON p.contribution_id = uc.id
                     JOIN contribution_plans c ON uc.plan_id = c.id
                     ORDER BY p.payment_date DESC");
$payments = $stmt->fetchAll();

$current_page = 'payments';
$page_title = 'Payment History';

require_once '../includes/user_head.php';
require_once '../includes/admin_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-7xl mx-auto w-full flex flex-col gap-8">

        <div class="glass-panel rounded-2xl p-6">
            <h3 class="text-white text-lg font-bold mb-6">All Contributions</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase border-b border-white/5">
                            <th class="pb-3 pl-2 font-medium">Transaction ID</th>
                            <th class="pb-3 font-medium">User</th>
                            <th class="pb-3 font-medium">Plan</th>
                            <th class="pb-3 font-medium">Week</th>
                            <th class="pb-3 font-medium">Amount</th>
                            <th class="pb-3 font-medium">Date</th>
                            <th class="pb-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($payments as $p): ?>
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                <td class="py-4 pl-2 text-gray-500 text-xs">#<?php echo $p['id']; ?></td>
                                <td class="py-4">
                                    <div class="flex flex-col">
                                        <span class="text-white font-medium"><?php echo $p['full_name']; ?></span>
                                        <span class="text-gray-500 text-xs"><?php echo $p['email']; ?></span>
                                    </div>
                                </td>
                                <td class="py-4 text-gray-300"><?php echo $p['plan_name']; ?></td>
                                <td class="py-4 text-gray-300">Week <?php echo $p['week_number']; ?></td>
                                <td class="py-4 font-bold text-white"><?php echo format_money($p['amount']); ?></td>
                                <td class="py-4 text-gray-400"><?php echo date('M d, Y H:i', strtotime($p['payment_date'])); ?></td>
                                <td class="py-4">
                                    <span class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-medium bg-green-500/10 text-green-400">
                                        <?php echo ucfirst($p['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($payments)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-gray-500">No payments found.</td>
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