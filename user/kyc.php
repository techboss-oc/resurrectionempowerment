<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_login();

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Check current KYC status
$stmt = $pdo->prepare("SELECT * FROM kyc_records WHERE user_id = ? ORDER BY submitted_at DESC LIMIT 1");
$stmt->execute([$user_id]);
$kyc = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_type = sanitize($_POST['id_type']);
    $id_number = sanitize($_POST['id_number']);
    $address = sanitize($_POST['address']);
    $bank_name = sanitize($_POST['bank_name']);
    $account_number = sanitize($_POST['account_number']);
    $account_name = sanitize($_POST['account_name']);

    // Handle File Uploads
    $upload_dir = ROOT_PATH . '/uploads/kyc/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $id_image_path = '';
    $selfie_path = '';

    if (isset($_FILES['id_image']) && $_FILES['id_image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['id_image']['name'], PATHINFO_EXTENSION);
        $filename = 'id_' . $user_id . '_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['id_image']['tmp_name'], $upload_dir . $filename);
        $id_image_path = 'uploads/kyc/' . $filename;
    }

    if (isset($_FILES['selfie']) && $_FILES['selfie']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['selfie']['name'], PATHINFO_EXTENSION);
        $filename = 'selfie_' . $user_id . '_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['selfie']['tmp_name'], $upload_dir . $filename);
        $selfie_path = 'uploads/kyc/' . $filename;
    }

    if ($id_image_path && $selfie_path) {
        $stmt = $pdo->prepare("INSERT INTO kyc_records (user_id, id_type, id_number, id_image_path, selfie_path, address, bank_name, account_number, account_name, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        if ($stmt->execute([$user_id, $id_type, $id_number, $id_image_path, $selfie_path, $address, $bank_name, $account_number, $account_name])) {
            $message = "KYC submitted successfully. Please wait for approval.";
            // Refresh KYC data
            $stmt = $pdo->prepare("SELECT * FROM kyc_records WHERE user_id = ? ORDER BY submitted_at DESC LIMIT 1");
            $stmt->execute([$user_id]);
            $kyc = $stmt->fetch();
        } else {
            $error = "Failed to submit KYC. Please try again.";
        }
    } else {
        $error = "Please upload both ID and Selfie.";
    }
}

$current_page = 'kyc';
$page_title = 'KYC Verification';

require_once '../includes/user_head.php';
require_once '../includes/user_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-4xl mx-auto w-full flex flex-col gap-8">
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

        <?php if ($kyc && $kyc['status'] === 'approved'): ?>
            <div class="glass-panel rounded-2xl p-8 text-center">
                <div class="size-20 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-4 text-green-400">
                    <span class="material-symbols-outlined text-4xl">verified</span>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2">KYC Verified</h2>
                <p class="text-gray-400">Your account is fully verified. You can now access all features.</p>
            </div>
        <?php elseif ($kyc && $kyc['status'] === 'pending'): ?>
            <div class="glass-panel rounded-2xl p-8 text-center">
                <div class="size-20 bg-yellow-500/20 rounded-full flex items-center justify-center mx-auto mb-4 text-yellow-400">
                    <span class="material-symbols-outlined text-4xl">hourglass_top</span>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2">Verification Pending</h2>
                <p class="text-gray-400">We are reviewing your submission. This usually takes 24-48 hours.</p>
            </div>
        <?php else: ?>
            <div class="glass-panel rounded-2xl p-8">
                <h2 class="text-2xl font-bold text-white mb-6">Identity Verification</h2>
                <p class="text-gray-400 mb-8">Please complete the form below to verify your identity.</p>

                <form method="POST" enctype="multipart/form-data" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">ID Type</label>
                            <select name="id_type" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                                <option value="nin">NIN</option>
                                <option value="passport">International Passport</option>
                                <option value="drivers_license">Driver's License</option>
                                <option value="voters_card">Voter's Card</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">ID Number</label>
                            <input type="text" name="id_number" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Residential Address</label>
                        <textarea name="address" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Upload ID Document</label>
                            <input type="file" name="id_image" required accept="image/*" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Upload Selfie</label>
                            <input type="file" name="selfie" required accept="image/*" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-white mt-8 mb-4">Bank Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Bank Name</label>
                            <input type="text" name="bank_name" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Account Number</label>
                            <input type="text" name="account_number" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Account Name</label>
                            <input type="text" name="account_name" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary/50">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-background-dark font-bold py-4 rounded-xl shadow-neon transition-all hover:-translate-y-1 active:translate-y-0 mt-6">
                        Submit for Verification
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</main>
</div>
</body>

</html>