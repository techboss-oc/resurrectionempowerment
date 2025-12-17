<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_admin();

if (!isset($_GET['id'])) {
    redirect('admin/users.php');
}

$user_id = $_GET['id'];
$message = '';
$error = '';

// Fetch User
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    redirect('admin/users.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $status = $_POST['status'];
    $is_kyc_verified = isset($_POST['is_kyc_verified']) ? 1 : 0;

    // Check if email exists for another user
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $user_id]);
    if ($stmt->fetch()) {
        $error = "Email already exists for another user.";
    } else {
        // Password Update (Optional)
        $password_sql = "";
        $params = [$full_name, $email, $phone, $status, $is_kyc_verified];

        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $password_sql = ", password = ?";
            $params[] = $password;
        }

        $params[] = $user_id;

        $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, status = ?, is_kyc_verified = ?$password_sql WHERE id = ?";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute($params)) {
            $message = "User updated successfully.";
            // Refresh Data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        } else {
            $error = "Failed to update user.";
        }
    }
}

$current_page = 'users';
$page_title = 'Edit User';

require_once '../includes/user_head.php';
require_once '../includes/admin_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-4xl mx-auto w-full flex flex-col gap-8">
        <a href="users.php" class="text-gray-400 hover:text-white flex items-center gap-2 transition-colors w-fit">
            <span class="material-symbols-outlined">arrow_back</span>
            Back to Users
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
            <h3 class="text-white text-lg font-bold mb-6 border-b border-white/10 pb-4">Edit User Details</h3>
            <form method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Account Status</label>
                        <select name="status" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all">
                            <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="suspended" <?php echo $user['status'] == 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                        </select>
                    </div>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_kyc_verified" value="1" <?php echo $user['is_kyc_verified'] ? 'checked' : ''; ?> class="form-checkbox h-5 w-5 text-red-500 rounded border-white/20 bg-surface-dark focus:ring-offset-0 focus:ring-0">
                        <span class="text-white">KYC Verified</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-2 pl-8">Manually override KYC verification status.</p>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <h4 class="text-white font-bold mb-4">Change Password <span class="text-xs font-normal text-gray-500">(Leave blank to keep current)</span></h4>
                    <div>
                        <input type="password" name="password" placeholder="New Password" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all">
                    </div>
                </div>

                <div class="pt-4 flex items-center gap-4">
                    <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-red-600/20">
                        Save Changes
                    </button>
                    <a href="users.php" class="px-6 py-3 bg-white/5 hover:bg-white/10 text-white font-bold rounded-xl transition-all">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

    </div>
</main>
</div>
</body>

</html>