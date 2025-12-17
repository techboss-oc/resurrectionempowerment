<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_login();

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Fetch Wallet Balance
$stmt = $pdo->prepare("SELECT balance FROM wallets WHERE user_id = ?");
$stmt->execute([$user_id]);
$wallet = $stmt->fetch();
$balance = $wallet ? $wallet['balance'] : 0.00;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);
    $bank_name = sanitize($_POST['bank_name']);
    $account_number = sanitize($_POST['account_number']);
    $account_name = sanitize($_POST['account_name']);

    if (!$amount || $amount <= 0) {
        $error = "Invalid amount.";
    } elseif ($amount > $balance) {
        $error = "Insufficient funds.";
    } elseif (empty($bank_name) || empty($account_number) || empty($account_name)) {
        $error = "All bank details are required.";
    } else {
        $pdo->beginTransaction();
        try {
            // Deduct from Wallet
            $new_balance = $balance - $amount;
            $stmt = $pdo->prepare("UPDATE wallets SET balance = ? WHERE user_id = ?");
            $stmt->execute([$new_balance, $user_id]);

            // Create Withdrawal Request
            $stmt = $pdo->prepare("INSERT INTO withdrawals (user_id, amount, bank_name, account_number, account_name, status) VALUES (?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$user_id, $amount, $bank_name, $account_number, $account_name]);

            $pdo->commit();
            $message = "Withdrawal request submitted successfully.";
            $balance = $new_balance; // Update display
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Withdrawal failed: " . $e->getMessage();
        }
    }
}

$current_page = 'withdraw';
$page_title = 'Withdraw Funds';

require_once '../includes/user_head.php';
require_once '../includes/user_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-4xl mx-auto w-full flex flex-col gap-8">
        <a href="wallet.php" class="text-gray-400 hover:text-white flex items-center gap-2 transition-colors w-fit">
            <span class="material-symbols-outlined">arrow_back</span>
            Back to Wallet
        </a>

        <?php if ($message): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-400 p-4 rounded-xl">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-xl">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="glass-panel rounded-2xl p-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-white">Withdraw Funds</h2>
                    <p class="text-gray-400">Transfer funds from your wallet to your bank account.</p>
                </div>
                <div class="text-right">
                    <p class="text-gray-400 text-sm">Available Balance</p>
                    <p class="text-3xl font-bold text-white"><?php echo format_money($balance); ?></p>
                </div>
            </div>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Amount to Withdraw (₦)</label>
                    <input type="number" name="amount" step="0.01" max="<?php echo $balance; ?>" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white text-xl font-bold focus:outline-none focus:border-primary/50">
                </div>

                <h3 class="text-lg font-bold text-white mt-8 mb-4">Destination Account</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Bank Name</label>
                        <input type="text" name="bank_name" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Account Number</label>
                        <input type="text" name="account_number" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Account Name</label>
                        <input type="text" name="account_name" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-bold py-4 rounded-xl shadow-neon transition-all hover:-translate-y-1 active:translate-y-0">
                        Process Withdrawal
                    </button>
                </div>
            </form>
        </div>

        <!-- Withdrawal History -->
        <div class="glass-panel rounded-2xl p-6">
            <h3 class="text-white text-lg font-bold mb-4">Withdrawal History</h3>
            <?php
            $stmt = $pdo->prepare("SELECT * FROM withdrawals WHERE user_id = ? ORDER BY request_date DESC LIMIT 5");
            $stmt->execute([$user_id]);
            $withdrawals = $stmt->fetchAll();
            ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase border-b border-white/5">
                            <th class="pb-3 pl-2 font-medium">Date</th>
                            <th class="pb-3 font-medium">Bank</th>
                            <th class="pb-3 font-medium">Status</th>
                            <th class="pb-3 pr-2 text-right font-medium">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($withdrawals as $w): ?>
                            <tr class="border-b border-white/5">
                                <td class="py-4 pl-2 text-gray-300"><?php echo date('M d, Y', strtotime($w['request_date'])); ?></td>
                                <td class="py-4 text-white"><?php echo $w['bank_name']; ?> - <?php echo $w['account_number']; ?></td>
                                <td class="py-4">
                                    <span class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-medium 
                                        <?php echo $w['status'] == 'approved' ? 'bg-green-500/10 text-green-400' : ($w['status'] == 'rejected' ? 'bg-red-500/10 text-red-400' : 'bg-yellow-500/10 text-yellow-400'); ?>">
                                        <?php echo ucfirst($w['status']); ?>
                                    </span>
                                </td>
                                <td class="py-4 pr-2 text-right text-white font-bold"><?php echo format_money($w['amount']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($withdrawals)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-gray-500">No withdrawals yet.</td>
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