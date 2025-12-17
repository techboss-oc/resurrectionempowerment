<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_login();

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Helper to get setting value
function get_setting($key, $pdo)
{
    $stmt = $pdo->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    return $stmt->fetchColumn() ?: '';
}

$company_bank_name = get_setting('company_bank_name', $pdo);
$company_account_number = get_setting('company_account_number', $pdo);
$company_account_name = get_setting('company_account_name', $pdo);
$bank_instructions = get_setting('bank_instructions', $pdo);

// Check KYC Status
$stmt = $pdo->prepare("SELECT status FROM kyc_records WHERE user_id = ? ORDER BY submitted_at DESC LIMIT 1");
$stmt->execute([$user_id]);
$kyc_status = $stmt->fetchColumn();

if ($kyc_status !== 'approved') {
    $error = "You must complete KYC verification before making a deposit.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($kyc_status !== 'approved') {
        $error = "KYC verification is required.";
    } else {
        $amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);

        if (!$amount || $amount <= 0) {
            $error = "Invalid amount.";
        } else {
            $upload_dir = ROOT_PATH . '/uploads/deposits/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $proof_image_path = '';
            if (isset($_FILES['proof_image']) && $_FILES['proof_image']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['proof_image']['name'], PATHINFO_EXTENSION);
                $filename = 'deposit_' . $user_id . '_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['proof_image']['tmp_name'], $upload_dir . $filename);
                $proof_image_path = 'uploads/deposits/' . $filename;

                $stmt = $pdo->prepare("INSERT INTO deposits (user_id, amount, proof_image, status) VALUES (?, ?, ?, 'pending')");
                if ($stmt->execute([$user_id, $amount, $proof_image_path])) {
                    $message = "Deposit request submitted successfully. Waiting for approval.";
                } else {
                    $error = "Failed to submit deposit request.";
                }
            } else {
                $error = "Please upload a proof of payment.";
            }
        }
    }
}

// Fetch Deposits History
$stmt = $pdo->prepare("SELECT * FROM deposits WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$deposits = $stmt->fetchAll();

$current_page = 'wallet';
$page_title = 'Deposit Funds';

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

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Company Bank Details -->
            <div class="glass-panel rounded-2xl p-8">
                <h3 class="text-white text-lg font-bold mb-6 border-b border-white/10 pb-4">Bank Transfer Details</h3>
                <div class="space-y-6">
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Bank Name</p>
                        <p class="text-xl text-white font-bold"><?php echo htmlspecialchars($company_bank_name ?: 'Not Configured'); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Account Number</p>
                        <div class="flex items-center gap-3">
                            <p class="text-2xl text-primary font-mono font-bold tracking-wider"><?php echo htmlspecialchars($company_account_number ?: '---'); ?></p>
                            <?php if ($company_account_number): ?>
                                <button class="text-white/60 hover:text-white transition-colors" onclick="navigator.clipboard.writeText('<?php echo $company_account_number; ?>')">
                                    <span class="material-symbols-outlined text-sm">content_copy</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Account Name</p>
                        <p class="text-lg text-white"><?php echo htmlspecialchars($company_account_name ?: '---'); ?></p>
                    </div>
                    <?php if ($bank_instructions): ?>
                        <div class="bg-blue-500/10 border border-blue-500/20 p-4 rounded-xl">
                            <p class="text-sm text-blue-200">
                                <span class="material-symbols-outlined text-sm align-middle mr-1">info</span>
                                <?php echo nl2br(htmlspecialchars($bank_instructions)); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Deposit Form -->
            <div class="glass-panel rounded-2xl p-8">
                <h3 class="text-white text-lg font-bold mb-6 border-b border-white/10 pb-4">Submit Payment Proof</h3>
                <?php if ($kyc_status === 'approved'): ?>
                    <form method="POST" enctype="multipart/form-data" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Amount Paid (₦)</label>
                            <input type="number" name="amount" step="0.01" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white text-xl font-bold focus:outline-none focus:border-primary/50">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Upload Screenshot</label>
                            <input type="file" name="proof_image" required accept="image/*" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                            <p class="text-xs text-gray-500 mt-2">Supported formats: JPG, PNG, PDF. Max 5MB.</p>
                        </div>
                        <div class="pt-4">
                            <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-white font-bold py-4 rounded-xl shadow-neon transition-all hover:-translate-y-1 active:translate-y-0">
                                Submit Deposit
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="text-center py-8">
                        <div class="inline-flex items-center justify-center size-12 rounded-full bg-yellow-500/10 text-yellow-500 mb-4">
                            <span class="material-symbols-outlined">lock</span>
                        </div>
                        <h4 class="text-white font-bold mb-2">Deposit Locked</h4>
                        <p class="text-gray-400 text-sm mb-4">You need to complete KYC verification before you can make deposits.</p>
                        <a href="kyc.php" class="px-6 py-2 bg-white/10 hover:bg-white/20 text-white font-bold rounded-lg transition-colors inline-block">Go to KYC</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- History -->
        <div class="glass-panel rounded-2xl p-6">
            <h3 class="text-white text-lg font-bold mb-4">Manual Deposit History</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase border-b border-white/5">
                            <th class="pb-3 pl-2 font-medium">Date</th>
                            <th class="pb-3 font-medium">Amount</th>
                            <th class="pb-3 font-medium">Status</th>
                            <th class="pb-3 pr-2 text-right font-medium">Proof</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($deposits as $d): ?>
                            <tr class="border-b border-white/5">
                                <td class="py-4 pl-2 text-gray-300"><?php echo date('M d, Y', strtotime($d['created_at'])); ?></td>
                                <td class="py-4 font-bold text-white"><?php echo format_money($d['amount']); ?></td>
                                <td class="py-4">
                                    <span class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-medium 
                                        <?php echo $d['status'] == 'approved' ? 'bg-green-500/10 text-green-400' : ($d['status'] == 'rejected' ? 'bg-red-500/10 text-red-400' : 'bg-yellow-500/10 text-yellow-400'); ?>">
                                        <?php echo ucfirst($d['status']); ?>
                                    </span>
                                </td>
                                <td class="py-4 pr-2 text-right">
                                    <?php if ($d['proof_image']): ?>
                                        <a href="../<?php echo $d['proof_image']; ?>" target="_blank" class="text-primary hover:text-white text-xs underline">View</a>
                                    <?php else: ?>
                                        <span class="text-gray-500 text-xs">None</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($deposits)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-gray-500">No deposits found.</td>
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