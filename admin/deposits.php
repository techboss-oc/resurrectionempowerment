<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $action = $_POST['action'];

    // Fetch Deposit
    $stmt = $pdo->prepare("SELECT * FROM deposits WHERE id = ?");
    $stmt->execute([$id]);
    $deposit = $stmt->fetch();

    if ($deposit && $deposit['status'] === 'pending') {
        if ($action === 'approve') {
            $pdo->beginTransaction();
            try {
                // Update Deposit Status
                $stmt = $pdo->prepare("UPDATE deposits SET status = 'approved' WHERE id = ?");
                $stmt->execute([$id]);

                // Credit User Wallet
                $stmt = $pdo->prepare("UPDATE wallets SET balance = balance + ? WHERE user_id = ?");
                $stmt->execute([$deposit['amount'], $deposit['user_id']]);

                // Log Transaction (Optional but good)
                // Assuming we track wallet funding in payments table as well? 
                // Or just rely on deposits table. 
                // For completeness, let's insert into payments as 'wallet funding'? 
                // But payments schema is tied to contributions mostly.
                // Let's stick to deposits table + wallet update.

                $pdo->commit();
                set_flash('success', 'Deposit approved and wallet credited.');
            } catch (Exception $e) {
                $pdo->rollBack();
                set_flash('error', 'Failed to approve deposit.');
            }
        } elseif ($action === 'reject') {
            $stmt = $pdo->prepare("UPDATE deposits SET status = 'rejected' WHERE id = ?");
            $stmt->execute([$id]);
            set_flash('success', 'Deposit rejected.');
        }
    }
    redirect('admin/deposits.php');
}

// Fetch Pending Deposits
$stmt = $pdo->query("SELECT d.*, u.full_name, u.email FROM deposits d JOIN users u ON d.user_id = u.id ORDER BY d.created_at DESC");
$deposits = $stmt->fetchAll();

$current_page = 'deposits';
$page_title = 'Deposit Approvals';

require_once '../includes/user_head.php';
require_once '../includes/admin_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-7xl mx-auto w-full flex flex-col gap-8">
        <?php $flash = get_flash();
        if ($flash): ?>
            <div class="bg-<?php echo $flash['type'] == 'success' ? 'green' : 'red'; ?>-500/10 border border-<?php echo $flash['type'] == 'success' ? 'green' : 'red'; ?>-500/50 text-<?php echo $flash['type'] == 'success' ? 'green' : 'red'; ?>-400 p-4 rounded-xl">
                <?php echo $flash['message']; ?>
            </div>
        <?php endif; ?>

        <div class="glass-panel rounded-2xl p-6">
            <h3 class="text-white text-lg font-bold mb-6">Deposit Requests</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase border-b border-white/5">
                            <th class="pb-3 pl-2 font-medium">User</th>
                            <th class="pb-3 font-medium">Amount</th>
                            <th class="pb-3 font-medium">Date</th>
                            <th class="pb-3 font-medium">Proof</th>
                            <th class="pb-3 font-medium">Status</th>
                            <th class="pb-3 pr-2 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($deposits as $d): ?>
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                <td class="py-4 pl-2">
                                    <div class="flex flex-col">
                                        <span class="text-white font-medium"><?php echo $d['full_name']; ?></span>
                                        <span class="text-gray-500 text-xs"><?php echo $d['email']; ?></span>
                                    </div>
                                </td>
                                <td class="py-4 font-bold text-white"><?php echo format_money($d['amount']); ?></td>
                                <td class="py-4 text-gray-400"><?php echo date('M d, Y H:i', strtotime($d['created_at'])); ?></td>
                                <td class="py-4">
                                    <?php if ($d['proof_image']): ?>
                                        <a href="../<?php echo $d['proof_image']; ?>" target="_blank" class="text-primary hover:text-white text-xs underline flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm">image</span> View
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-500 text-xs">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4">
                                    <span class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-medium 
                                        <?php echo $d['status'] == 'approved' ? 'bg-green-500/10 text-green-400' : ($d['status'] == 'rejected' ? 'bg-red-500/10 text-red-400' : 'bg-yellow-500/10 text-yellow-400'); ?>">
                                        <?php echo ucfirst($d['status']); ?>
                                    </span>
                                </td>
                                <td class="py-4 pr-2 text-right">
                                    <?php if ($d['status'] == 'pending'): ?>
                                        <form method="POST" class="inline-flex gap-2">
                                            <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                                            <button type="submit" name="action" value="approve" class="bg-green-500/20 hover:bg-green-500/30 text-green-400 text-xs font-bold px-3 py-1.5 rounded-lg transition-colors">Approve</button>
                                            <button type="submit" name="action" value="reject" class="bg-red-500/20 hover:bg-red-500/30 text-red-400 text-xs font-bold px-3 py-1.5 rounded-lg transition-colors">Reject</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-gray-500 text-xs italic">Processed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($deposits)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-gray-500">No deposits found.</td>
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