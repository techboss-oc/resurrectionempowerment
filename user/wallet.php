<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_login();

$user_id = $_SESSION['user_id'];

// Helper to get setting value
function get_setting($key, $pdo)
{
    $stmt = $pdo->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    return $stmt->fetchColumn() ?: '';
}

// Fetch Wallet Balance
$stmt = $pdo->prepare("SELECT balance FROM wallets WHERE user_id = ?");
$stmt->execute([$user_id]);
$wallet = $stmt->fetch();

if (!$wallet) {
    // Create wallet if not exists (should be done on registration, but fallback here)
    $stmt = $pdo->prepare("INSERT INTO wallets (user_id) VALUES (?)");
    $stmt->execute([$user_id]);
    $balance = 0.00;
} else {
    $balance = $wallet['balance'];
}

$strowallet_enabled = get_setting('strowallet_enabled', $pdo);
$manual_deposit_enabled = get_setting('manual_deposit_enabled', $pdo);

// Fetch Virtual Account
$virtual_account = null;
if ($strowallet_enabled == '1') {
    $stmt = $pdo->prepare("SELECT * FROM virtual_accounts WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $virtual_account = $stmt->fetch();
}

// Fetch Recent Transactions (payments, withdrawals, manual deposits)
$txQuery = "
    SELECT 'payment' as type, amount, status, payment_date as date FROM payments WHERE user_id = ?
    UNION ALL
    SELECT 'withdrawal' as type, amount, status, request_date as date FROM withdrawals WHERE user_id = ?
    UNION ALL
    SELECT 'deposit' as type, amount, status, created_at as date FROM deposits WHERE user_id = ?
    ORDER BY date DESC
    LIMIT 5
";
$stmt = $pdo->prepare($txQuery);
$stmt->execute([$user_id, $user_id, $user_id]);
$transactions = $stmt->fetchAll();

$current_page = 'wallet';
$page_title = 'My Wallet';

require_once '../includes/user_head.php';
require_once '../includes/user_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-7xl mx-auto w-full flex flex-col gap-8">
        <!-- Top Section: Balance & Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Wallet Card -->
            <div class="lg:col-span-2 glass-panel rounded-2xl p-1 relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500/5 to-purple-500/5 opacity-50"></div>
                <div class="flex flex-col md:flex-row h-full relative z-10">
                    <!-- Virtual Card Visual -->
                    <div class="relative w-full md:w-1/2 min-h-[220px] p-6 flex flex-col justify-between rounded-xl overflow-hidden shadow-2xl m-2 bg-gradient-to-br from-[#1e3a8a] via-[#3684f2] to-[#1e3a8a]">
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10 z-0 mix-blend-overlay"></div>

                        <div class="relative z-10 flex justify-between items-start">
                            <div class="bg-white/20 backdrop-blur-md px-3 py-1 rounded-full border border-white/10">
                                <p class="text-xs font-bold text-white tracking-widest uppercase">Strowallet Virtual</p>
                            </div>
                            <span class="material-symbols-outlined text-white/80">contactless</span>
                        </div>

                        <div class="relative z-10 my-4">
                            <p class="text-white/70 text-xs mb-1 font-mono">Virtual Account Number</p>
                            <div class="flex items-center gap-2">
                                <?php if ($virtual_account): ?>
                                    <p class="text-2xl md:text-3xl font-mono text-white tracking-widest drop-shadow-md"><?php echo chunk_split($virtual_account['account_number'], 4, ' '); ?></p>
                                    <button class="text-white/60 hover:text-white transition-colors p-1" title="Copy Number" onclick="copyToClipboard('<?php echo $virtual_account['account_number']; ?>')">
                                        <span class="material-symbols-outlined text-[18px]">content_copy</span>
                                    </button>
                                <?php else: ?>
                                    <p class="text-xl text-white/50 italic">Not Generated</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="relative z-10 flex justify-between items-end">
                            <div>
                                <p class="text-white/60 text-[10px] uppercase tracking-wider mb-0.5">Account Name</p>
                                <p class="text-white font-medium tracking-wide uppercase text-sm"><?php echo $virtual_account ? $virtual_account['account_name'] : $_SESSION['user_name']; ?></p>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-white/80 font-bold italic text-lg"><?php echo $virtual_account ? $virtual_account['bank_name'] : 'N/A'; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Balance & Actions -->
                    <div class="w-full md:w-1/2 p-6 flex flex-col justify-center gap-6">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <p class="text-slate-400 text-sm font-medium">Total Balance</p>
                            </div>
                            <h3 class="text-4xl md:text-5xl font-bold text-white tracking-tight flex items-baseline gap-1">
                                <?php echo format_money($balance); ?>
                            </h3>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="deposit.php" class="flex items-center justify-center gap-2 py-3 px-4 bg-primary text-white text-sm font-bold rounded-xl shadow-lg shadow-primary/25 hover:bg-blue-600 transition-all hover:-translate-y-0.5">
                                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                                Deposit
                            </a>
                            <a href="withdraw.php" class="flex items-center justify-center gap-2 py-3 px-4 bg-surface-dark text-slate-300 border border-white/10 hover:border-white/30 text-sm font-bold rounded-xl transition-all hover:text-white hover:-translate-y-0.5">
                                <span class="material-symbols-outlined text-[18px]">payments</span>
                                Withdraw
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Info -->
            <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between min-h-[250px] relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <span class="material-symbols-outlined text-8xl text-white">savings</span>
                </div>
                <div>
                    <h4 class="text-xl font-bold text-white">Account Status</h4>
                    <p class="text-slate-400 text-sm mt-2">
                        <?php if ($virtual_account): ?>
                            Your virtual account is active and ready to receive funds.
                        <?php else: ?>
                            <?php
                            $stmt = $pdo->prepare("SELECT status FROM kyc_records WHERE user_id = ? ORDER BY submitted_at DESC LIMIT 1");
                            $stmt->execute([$user_id]);
                            $kyc_status = $stmt->fetchColumn();
                            ?>
                            <?php if ($kyc_status === 'pending'): ?>
                                <span class="text-yellow-400 font-bold">Verification Pending</span><br>
                                Your KYC documents are currently under review.
                            <?php else: ?>
                                Complete KYC to generate your dedicated virtual account number.
                                <br /><a href="kyc.php" class="text-primary hover:underline mt-2 inline-block">Go to KYC &rarr;</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </p>
                </div>

                <?php if ($manual_deposit_enabled !== '0'): ?>
                    <div class="mt-4">
                        <a href="deposit.php" class="w-full flex items-center justify-center gap-2 py-3 px-4 bg-white/5 hover:bg-white/10 text-white text-sm font-bold rounded-xl border border-white/10 transition-all">
                            <span class="material-symbols-outlined text-[18px]">upload_file</span>
                            Upload Payment Proof
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Lower Section: Deposits & History -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
            <!-- Deposit Methods -->
            <div class="glass-panel rounded-2xl p-6 md:p-8 flex flex-col h-full">
                <div class="flex items-center gap-3 mb-6">
                    <div class="p-2 bg-primary/20 rounded-lg text-primary">
                        <span class="material-symbols-outlined">account_balance</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Fund Your Wallet</h3>
                        <p class="text-slate-400 text-xs">Choose a method to add funds instantly</p>
                    </div>
                </div>

                <?php if ($virtual_account): ?>
                    <div class="flex flex-col gap-6">
                        <div class="p-4 bg-blue-900/10 border border-blue-500/20 rounded-xl">
                            <p class="text-sm text-blue-200 mb-2">Transfer to this dedicated account number for <span class="font-bold text-white">instant credit</span>.</p>
                            <p class="text-xs text-blue-300/60 mb-4">Any transfer made to this account will be automatically added to your wallet balance within minutes.</p>
                            <div class="flex flex-col sm:flex-row gap-4 items-center bg-background-dark p-3 rounded-lg border border-white/10 mt-2">
                                <div class="flex-1 w-full">
                                    <p class="text-xs text-slate-500 uppercase">Bank Name</p>
                                    <p class="text-white font-medium"><?php echo $virtual_account['bank_name']; ?></p>
                                </div>
                                <div class="w-px h-8 bg-white/10 hidden sm:block"></div>
                                <div class="flex-1 w-full">
                                    <p class="text-xs text-slate-500 uppercase">Account Number</p>
                                    <div class="flex items-center justify-between">
                                        <p class="text-white font-mono text-lg"><?php echo $virtual_account['account_number']; ?></p>
                                        <button class="text-primary hover:text-white text-xs font-bold uppercase" onclick="copyToClipboard('<?php echo $virtual_account['account_number']; ?>')">Copy</button>
                                    </div>
                                </div>
                                <div class="w-px h-8 bg-white/10 hidden sm:block"></div>
                                <div class="flex-1 w-full">
                                    <p class="text-xs text-slate-500 uppercase">Account Name</p>
                                    <p class="text-white font-medium truncate" title="<?php echo $virtual_account['account_name']; ?>"><?php echo $virtual_account['account_name']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($manual_deposit_enabled !== '0'): ?>
                    <div class="mt-6 pt-6 border-t border-white/10">
                        <div class="mb-4">
                            <p class="text-white font-bold text-sm mb-1">Manual Bank Transfer</p>
                            <p class="text-xs text-slate-400">Transfer to our company account and upload proof. Funds will be added after admin verification.</p>
                        </div>
                        <a href="deposit.php" class="flex items-center justify-between p-3 rounded-xl bg-surface-dark border border-white/10 hover:border-primary/50 transition-all group">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-gray-400 group-hover:text-primary">upload_file</span>
                                <span class="text-white font-medium">Upload Payment Proof</span>
                            </div>
                            <span class="material-symbols-outlined text-gray-500 group-hover:text-white">arrow_forward</span>
                        </a>
                    </div>
                <?php endif; ?>

                <?php if (!$virtual_account && $manual_deposit_enabled === '0'): ?>
                    <?php if (isset($kyc_status) && $kyc_status === 'pending'): ?>
                        <div class="text-center py-8">
                            <div class="inline-flex items-center justify-center size-12 rounded-full bg-yellow-500/10 text-yellow-500 mb-4">
                                <span class="material-symbols-outlined">hourglass_top</span>
                            </div>
                            <p class="text-gray-400 mb-2">Your KYC is currently under review.</p>
                            <p class="text-xs text-gray-500">You will be able to deposit funds once approved.</p>
                        </div>
                    <?php elseif ($strowallet_enabled == '1'): ?>
                        <div class="text-center py-8">
                            <p class="text-gray-400 mb-4">You need a virtual account to deposit funds automatically.</p>
                            <a href="kyc.php" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-bold rounded-xl transition-all">Complete KYC</a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <p class="text-gray-400">Deposits are currently unavailable.</p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Transaction History -->
            <div class="glass-panel rounded-2xl p-6 md:p-8 flex flex-col h-full">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-white">Recent Transactions</h3>
                    <a class="text-primary text-sm hover:underline" href="history.php">View All</a>
                </div>
                <div class="flex flex-col gap-3 overflow-y-auto max-h-[300px] pr-2 custom-scrollbar">
                    <?php if (count($transactions) > 0): ?>
                        <?php foreach ($transactions as $tx): ?>
                            <div class="flex items-center justify-between p-3 rounded-xl hover:bg-white/5 transition-colors border border-transparent hover:border-white/5 cursor-pointer group">
                                <div class="flex items-center gap-4">
                                    <div class="size-10 rounded-full <?php echo $tx['type'] == 'withdrawal' ? 'bg-red-500/10 text-red-500 group-hover:bg-red-500' : 'bg-emerald-500/10 text-emerald-500 group-hover:bg-emerald-500'; ?> flex items-center justify-center group-hover:text-white transition-colors">
                                        <span class="material-symbols-outlined text-[20px]">
                                            <?php echo $tx['type'] == 'withdrawal' ? 'arrow_outward' : 'payments'; ?>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-white text-sm font-medium"><?php echo ucfirst($tx['type']); ?></p>
                                        <p class="text-slate-500 text-xs"><?php echo date('M d, Y h:i A', strtotime($tx['date'])); ?></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-sm <?php echo $tx['type'] == 'withdrawal' ? 'text-red-400' : 'text-white'; ?>">
                                        <?php echo ($tx['type'] == 'withdrawal' ? '-' : '+') . format_money($tx['amount']); ?>
                                    </p>
                                    <span class="inline-flex items-center gap-1 rounded px-1.5 py-0.5 text-[10px] font-medium 
                                        <?php echo ($tx['status'] == 'paid' || $tx['status'] == 'approved') ? 'bg-emerald-500/10 text-emerald-400' : (($tx['status'] == 'pending') ? 'bg-yellow-500/10 text-yellow-400' : 'bg-red-500/10 text-red-400'); ?>">
                                        <?php echo ucfirst($tx['status']); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-gray-500 py-4">No transactions found.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
</div>

<!-- Copy Feedback Toast -->
<div id="copy-toast" class="fixed bottom-6 right-6 bg-surface-dark border border-primary/30 text-white px-4 py-3 rounded-xl shadow-lg shadow-primary/20 transform translate-y-20 opacity-0 transition-all duration-300 z-50 flex items-center gap-3">
    <div class="size-8 rounded-full bg-primary/20 flex items-center justify-center text-primary">
        <span class="material-symbols-outlined text-lg">check</span>
    </div>
    <div>
        <p class="font-bold text-sm">Copied!</p>
        <p class="text-xs text-gray-400">Account number copied to clipboard</p>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            const toast = document.getElementById('copy-toast');
            toast.classList.remove('translate-y-20', 'opacity-0');

            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        });
    }
</script>
</body>

</html>