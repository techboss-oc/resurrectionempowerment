<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_admin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $action = $_POST['action'];

    $stmt = $pdo->prepare("SELECT * FROM withdrawals WHERE id = ?");
    $stmt->execute([$id]);
    $withdrawal = $stmt->fetch();

    if ($withdrawal && $withdrawal['status'] === 'pending') {
        if ($action === 'approve') {
            $stmt = $pdo->prepare("UPDATE withdrawals SET status = 'approved', processed_date = NOW() WHERE id = ?");
            $stmt->execute([$id]);
            set_flash('success', 'Withdrawal approved.');
        } elseif ($action === 'reject') {
            $pdo->beginTransaction();
            try {
                // Refund to Wallet
                $stmt = $pdo->prepare("UPDATE wallets SET balance = balance + ? WHERE user_id = ?");
                $stmt->execute([$withdrawal['amount'], $withdrawal['user_id']]);

                // Update Status
                $stmt = $pdo->prepare("UPDATE withdrawals SET status = 'rejected', processed_date = NOW() WHERE id = ?");
                $stmt->execute([$id]);

                $pdo->commit();
                set_flash('success', 'Withdrawal rejected and refunded.');
            } catch (Exception $e) {
                $pdo->rollBack();
                set_flash('error', 'Action failed: ' . $e->getMessage());
            }
        }
        redirect('admin/withdrawals.php');
    }
}

// Fetch Pending Withdrawals
$stmt = $pdo->query("SELECT w.*, u.full_name, u.email FROM withdrawals w JOIN users u ON w.user_id = u.id WHERE w.status = 'pending' ORDER BY w.request_date DESC");
$withdrawals = $stmt->fetchAll();

$current_page = 'withdrawals';
$page_title = 'Manage Withdrawals';

require_once '../includes/user_head.php';
require_once '../includes/admin_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-7xl mx-auto w-full flex flex-col gap-8">
        <?php $flash = get_flash();
        if ($flash): ?>
            <div class="bg-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-500/10 border border-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-500/50 text-<?php echo $flash['type'] === 'success' ? 'green' : 'red'; ?>-400 p-4 rounded-xl">
                <?php echo $flash['message']; ?>
            </div>
        <?php endif; ?>

        <div class="glass-panel rounded-2xl p-6">
            <h3 class="text-white text-lg font-bold mb-6">Pending Withdrawal Requests</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase border-b border-white/5">
                            <th class="pb-3 pl-2 font-medium">User</th>
                            <th class="pb-3 font-medium">Bank Details</th>
                            <th class="pb-3 font-medium">Amount</th>
                            <th class="pb-3 font-medium">Date</th>
                            <th class="pb-3 pr-2 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($withdrawals as $w): ?>
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                <td class="py-4 pl-2">
                                    <div class="flex flex-col">
                                        <span class="text-white font-medium"><?php echo $w['full_name']; ?></span>
                                        <span class="text-gray-500 text-xs"><?php echo $w['email']; ?></span>
                                    </div>
                                </td>
                                <td class="py-4 text-gray-300">
                                    <div class="flex flex-col">
                                        <span class="text-white"><?php echo $w['bank_name']; ?></span>
                                        <span class="text-gray-500 text-xs"><?php echo $w['account_number']; ?> - <?php echo $w['account_name']; ?></span>
                                    </div>
                                </td>
                                <td class="py-4 font-bold text-white"><?php echo format_money($w['amount']); ?></td>
                                <td class="py-4 text-gray-400"><?php echo date('M d, Y', strtotime($w['request_date'])); ?></td>
                                <td class="py-4 pr-2 text-right">
                                    <form method="POST" class="inline-flex gap-2">
                                        <input type="hidden" name="id" value="<?php echo $w['id']; ?>">
                                        <button type="submit" name="action" value="approve" class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded text-xs font-bold transition-colors">Approve</button>
                                        <button type="submit" name="action" value="reject" class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs font-bold transition-colors" onclick="return confirm('Are you sure you want to reject and refund?');">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($withdrawals)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-gray-500">No pending withdrawals.</td>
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