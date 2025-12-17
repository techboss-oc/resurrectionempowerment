<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_admin();

$message = '';
$error = '';

// Helper to get setting value
function get_setting($key, $pdo)
{
    $stmt = $pdo->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    return $stmt->fetchColumn() ?: '';
}

// Helper to save setting
function save_setting($key, $value, $pdo)
{
    $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    return $stmt->execute([$key, $value]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_strowallet'])) {
        $strowallet_enabled = isset($_POST['strowallet_enabled']) ? '1' : '0';
        $strowallet_public_key = sanitize($_POST['strowallet_public_key']);
        $strowallet_secret_key = sanitize($_POST['strowallet_secret_key']);
        $strowallet_url = sanitize($_POST['strowallet_url']);

        $success = true;
        $success &= save_setting('strowallet_enabled', $strowallet_enabled, $pdo);
        $success &= save_setting('strowallet_public_key', $strowallet_public_key, $pdo);
        $success &= save_setting('strowallet_secret_key', $strowallet_secret_key, $pdo);
        $success &= save_setting('strowallet_url', $strowallet_url, $pdo);

        if ($success) {
            $message = "StroWallet settings updated successfully.";
        } else {
            $error = "Failed to update StroWallet settings.";
        }
    } elseif (isset($_POST['update_bank_details'])) {
        $manual_deposit_enabled = isset($_POST['manual_deposit_enabled']) ? '1' : '0';
        $bank_name = sanitize($_POST['company_bank_name']);
        $account_number = sanitize($_POST['company_account_number']);
        $account_name = sanitize($_POST['company_account_name']);
        $bank_instructions = sanitize($_POST['bank_instructions']);

        $success = true;
        $success &= save_setting('manual_deposit_enabled', $manual_deposit_enabled, $pdo);
        $success &= save_setting('company_bank_name', $bank_name, $pdo);
        $success &= save_setting('company_account_number', $account_number, $pdo);
        $success &= save_setting('company_account_name', $account_name, $pdo);
        $success &= save_setting('bank_instructions', $bank_instructions, $pdo);

        if ($success) {
            $message = "Company bank details updated successfully.";
        } else {
            $error = "Failed to update bank details.";
        }
    }
}

// Fetch Current Settings
$strowallet_enabled = get_setting('strowallet_enabled', $pdo);
$strowallet_public_key = get_setting('strowallet_public_key', $pdo);
$strowallet_secret_key = get_setting('strowallet_secret_key', $pdo);
$strowallet_url = get_setting('strowallet_url', $pdo);

$manual_deposit_enabled = get_setting('manual_deposit_enabled', $pdo);
$company_bank_name = get_setting('company_bank_name', $pdo);
$company_account_number = get_setting('company_account_number', $pdo);
$company_account_name = get_setting('company_account_name', $pdo);
$bank_instructions = get_setting('bank_instructions', $pdo);


$current_page = 'settings';
$page_title = 'Payment Settings';

require_once '../includes/user_head.php';
require_once '../includes/admin_sidebar.php';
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

        <!-- StroWallet API Settings -->
        <div class="glass-panel rounded-2xl p-8">
            <div class="flex items-center gap-3 mb-6 border-b border-white/10 pb-4">
                <span class="material-symbols-outlined text-purple-400 text-3xl">api</span>
                <div>
                    <h3 class="text-white text-lg font-bold">StroWallet API Configuration</h3>
                    <p class="text-gray-400 text-sm">Configure your virtual account provider credentials.</p>
                </div>
            </div>

            <form method="POST" class="space-y-6">
                <!-- Toggle Switch -->
                <div class="flex items-center justify-between bg-white/5 p-4 rounded-xl border border-white/10">
                    <span class="text-white font-medium">Enable StroWallet API</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="strowallet_enabled" value="1" class="sr-only peer" <?php echo $strowallet_enabled == '1' ? 'checked' : ''; ?>>
                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">API URL</label>
                    <input type="url" name="strowallet_url" value="<?php echo htmlspecialchars($strowallet_url); ?>" placeholder="https://api.strowallet.com/v1/" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Public Key</label>
                    <input type="text" name="strowallet_public_key" value="<?php echo htmlspecialchars($strowallet_public_key); ?>" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Secret Key</label>
                    <input type="password" name="strowallet_secret_key" value="<?php echo htmlspecialchars($strowallet_secret_key); ?>" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all font-mono">
                </div>

                <div class="pt-4">
                    <button type="submit" name="update_strowallet" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-purple-600/20">
                        Save API Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- Manual Deposit Settings -->
        <div class="glass-panel rounded-2xl p-8">
            <div class="flex items-center gap-3 mb-6 border-b border-white/10 pb-4">
                <span class="material-symbols-outlined text-green-400 text-3xl">account_balance</span>
                <div>
                    <h3 class="text-white text-lg font-bold">Manual Deposit Settings</h3>
                    <p class="text-gray-400 text-sm">Company bank details for manual bank transfers.</p>
                </div>
            </div>

            <form method="POST" class="space-y-6">
                <!-- Toggle Switch -->
                <div class="flex items-center justify-between bg-white/5 p-4 rounded-xl border border-white/10">
                    <span class="text-white font-medium">Enable Manual Deposits</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="manual_deposit_enabled" value="1" class="sr-only peer" <?php echo $manual_deposit_enabled == '1' ? 'checked' : ''; ?>>
                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Bank Name</label>
                        <input type="text" name="company_bank_name" value="<?php echo htmlspecialchars($company_bank_name); ?>" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Account Number</label>
                        <input type="text" name="company_account_number" value="<?php echo htmlspecialchars($company_account_number); ?>" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Account Name</label>
                        <input type="text" name="company_account_name" value="<?php echo htmlspecialchars($company_account_name); ?>" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Deposit Instructions</label>
                    <textarea name="bank_instructions" rows="4" class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-red-500/50 transition-all" placeholder="e.g. Please use your email as the payment reference."><?php echo htmlspecialchars($bank_instructions); ?></textarea>
                </div>

                <div class="pt-4">
                    <button type="submit" name="update_bank_details" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-green-600/20">
                        Save Bank Details
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>
</div>
</body>

</html>