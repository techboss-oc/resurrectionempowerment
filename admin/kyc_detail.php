<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_admin();

$id = $_GET['id'] ?? null;
if (!$id) redirect('admin/kyc.php');

$stmt = $pdo->prepare("SELECT k.*, u.full_name, u.email, u.phone FROM kyc_records k JOIN users u ON k.user_id = u.id WHERE k.id = ?");
$stmt->execute([$id]);
$kyc = $stmt->fetch();

if (!$kyc) redirect('admin/kyc.php');

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $reason = $_POST['reason'] ?? '';

    if ($action === 'approve') {
        $pdo->beginTransaction();
        try {
            // Update KYC Status
            $stmt = $pdo->prepare("UPDATE kyc_records SET status = 'approved', reviewed_at = NOW() WHERE id = ?");
            $stmt->execute([$id]);

            // Update User Verified Status
            $stmt = $pdo->prepare("UPDATE users SET is_kyc_verified = 1 WHERE id = ?");
            $stmt->execute([$kyc['user_id']]);

            // Check if StroWallet is enabled
            $stmt = $pdo->prepare("SELECT setting_value FROM system_settings WHERE setting_key = 'strowallet_enabled'");
            $stmt->execute();
            $strowallet_enabled = $stmt->fetchColumn();

            if ($strowallet_enabled == '1') {
                require_once '../core/StroWallet.php';
                $strowallet = new StroWallet($pdo);

                // Fetch User Details
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$kyc['user_id']]);
                $user = $stmt->fetch();

                $result = $strowallet->createVirtualAccount($user, $kyc);

                if ($result['success']) {
                    $stmt = $pdo->prepare("INSERT INTO virtual_accounts (user_id, bank_name, account_number, account_name, provider) VALUES (?, ?, ?, ?, 'strowallet')");
                    $stmt->execute([$kyc['user_id'], $result['bank_name'], $result['account_number'], $result['account_name']]);
                } else {
                    // Log error or set flash warning that account wasn't created
                    // For now, we might want to fail the approval? Or just warn?
                    // Let's warn but keep approval
                    set_flash('error', 'KYC approved but virtual account creation failed: ' . $result['message']);
                    $pdo->commit();
                    redirect('admin/kyc.php');
                    exit;
                }
            } else {
                // Generate Mock Virtual Account (If StroWallet is disabled, maybe we don't generate any? Or generate a manual one?)
                // If disabled, we probably shouldn't generate one, as it would be confusing.
                // But the previous code generated a mock one. 
                // Let's keep the mock one ONLY if explicitly requested, otherwise, skip.
                // Actually, let's skip mock generation if API is disabled, to avoid confusion in production.
            }

            $pdo->commit();
            set_flash('success', 'KYC approved successfully.');
            redirect('admin/kyc.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Approval failed: " . $e->getMessage();
        }
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE kyc_records SET status = 'rejected', rejection_reason = ?, reviewed_at = NOW() WHERE id = ?");
        $stmt->execute([$reason, $id]);
        set_flash('success', 'KYC rejected.');
        redirect('admin/kyc.php');
    }
}

$current_page = 'kyc';
$page_title = 'Review KYC';

require_once '../includes/user_head.php';
require_once '../includes/admin_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-5xl mx-auto w-full flex flex-col gap-8">
        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-xl">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="glass-panel rounded-2xl p-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-white">Review Submission</h2>
                <a href="kyc.php" class="text-gray-400 hover:text-white">Back to List</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-white font-bold mb-4 border-b border-white/10 pb-2">User Information</h3>
                    <p class="text-gray-400 text-sm mb-1">Full Name</p>
                    <p class="text-white mb-4"><?php echo $kyc['full_name']; ?></p>

                    <p class="text-gray-400 text-sm mb-1">Email</p>
                    <p class="text-white mb-4"><?php echo $kyc['email']; ?></p>

                    <p class="text-gray-400 text-sm mb-1">Phone</p>
                    <p class="text-white mb-4"><?php echo $kyc['phone']; ?></p>

                    <p class="text-gray-400 text-sm mb-1">Address</p>
                    <p class="text-white mb-4"><?php echo $kyc['address']; ?></p>
                </div>
                <div>
                    <h3 class="text-white font-bold mb-4 border-b border-white/10 pb-2">ID Information</h3>
                    <p class="text-gray-400 text-sm mb-1">ID Type</p>
                    <p class="text-white mb-4"><?php echo ucfirst(str_replace('_', ' ', $kyc['id_type'])); ?></p>

                    <p class="text-gray-400 text-sm mb-1">ID Number</p>
                    <p class="text-white mb-4"><?php echo $kyc['id_number']; ?></p>

                    <h3 class="text-white font-bold mb-4 border-b border-white/10 pb-2 mt-6">Bank Information</h3>
                    <p class="text-gray-400 text-sm mb-1">Bank Name</p>
                    <p class="text-white mb-4"><?php echo $kyc['bank_name']; ?></p>

                    <p class="text-gray-400 text-sm mb-1">Account Number</p>
                    <p class="text-white mb-4"><?php echo $kyc['account_number']; ?></p>

                    <p class="text-gray-400 text-sm mb-1">Account Name</p>
                    <p class="text-white mb-4"><?php echo $kyc['account_name']; ?></p>
                </div>
            </div>

            <h3 class="text-white font-bold mb-4 border-b border-white/10 pb-2 mt-8">Documents</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <p class="text-gray-400 text-sm mb-2">ID Document</p>
                    <div class="rounded-xl overflow-hidden border border-white/10">
                        <img src="../<?php echo $kyc['id_image_path']; ?>" alt="ID Document" class="w-full h-auto">
                    </div>
                </div>
                <div>
                    <p class="text-gray-400 text-sm mb-2">Selfie</p>
                    <div class="rounded-xl overflow-hidden border border-white/10">
                        <img src="../<?php echo $kyc['selfie_path']; ?>" alt="Selfie" class="w-full h-auto">
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col md:flex-row gap-4 justify-end">
                <form method="POST" class="flex gap-4 w-full md:w-auto">
                    <button type="button" onclick="document.getElementById('rejectReason').classList.toggle('hidden')" class="px-6 py-3 bg-red-500/20 hover:bg-red-500/30 text-red-400 font-bold rounded-xl transition-colors flex-1 md:flex-none text-center">
                        Reject
                    </button>
                    <button type="submit" name="action" value="approve" class="px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-bold rounded-xl transition-colors flex-1 md:flex-none">
                        Approve & Generate Account
                    </button>
                </form>
            </div>

            <div id="rejectReason" class="hidden mt-4">
                <form method="POST" class="bg-red-500/5 p-4 rounded-xl border border-red-500/20">
                    <label class="block text-sm font-medium text-red-400 mb-2">Reason for Rejection</label>
                    <textarea name="reason" required class="w-full bg-surface-dark border border-red-500/30 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-red-500"></textarea>
                    <div class="mt-3 text-right">
                        <button type="submit" name="action" value="reject" class="px-6 py-2 bg-red-500 hover:bg-red-600 text-white font-bold rounded-lg transition-colors">
                            Confirm Rejection
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</main>
</div>
</body>

</html>