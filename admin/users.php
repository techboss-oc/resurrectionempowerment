<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $action = $_POST['action'];

    if ($action === 'suspend') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'suspended' WHERE id = ?");
        $stmt->execute([$id]);
        set_flash('success', 'User suspended.');
    } elseif ($action === 'activate') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        $stmt->execute([$id]);
        set_flash('success', 'User activated.');
    }
    redirect('admin/users.php');
}

// Fetch Users
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

$current_page = 'users';
$page_title = 'User Management';

require_once '../includes/user_head.php';
require_once '../includes/admin_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-7xl mx-auto w-full flex flex-col gap-8">
        <?php $flash = get_flash();
        if ($flash): ?>
            <div class="bg-green-500/10 border border-green-500/50 text-green-400 p-4 rounded-xl">
                <?php echo $flash['message']; ?>
            </div>
        <?php endif; ?>

        <div class="glass-panel rounded-2xl p-6">
            <h3 class="text-white text-lg font-bold mb-6">Registered Users</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase border-b border-white/5">
                            <th class="pb-3 pl-2 font-medium">Name</th>
                            <th class="pb-3 font-medium">Email</th>
                            <th class="pb-3 font-medium">Phone</th>
                            <th class="pb-3 font-medium">KYC</th>
                            <th class="pb-3 font-medium">Status</th>
                            <th class="pb-3 pr-2 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($users as $u): ?>
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                <td class="py-4 pl-2 text-white font-medium"><?php echo $u['full_name']; ?></td>
                                <td class="py-4 text-gray-300"><?php echo $u['email']; ?></td>
                                <td class="py-4 text-gray-300"><?php echo $u['phone']; ?></td>
                                <td class="py-4">
                                    <span class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-medium 
                                        <?php echo $u['is_kyc_verified'] ? 'bg-green-500/10 text-green-400' : 'bg-gray-500/10 text-gray-400'; ?>">
                                        <?php echo $u['is_kyc_verified'] ? 'Verified' : 'Unverified'; ?>
                                    </span>
                                </td>
                                <td class="py-4">
                                    <span class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs font-medium 
                                        <?php echo $u['status'] == 'active' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400'; ?>">
                                        <?php echo ucfirst($u['status']); ?>
                                    </span>
                                </td>
                                <td class="py-4 pr-2 text-right">
                                    <div class="inline-flex gap-2 items-center justify-end">
                                        <a href="user_edit.php?id=<?php echo $u['id']; ?>" class="text-blue-400 hover:text-white text-xs font-bold transition-colors">Edit</a>
                                        <span class="text-white/20">|</span>
                                        <form method="POST" class="inline-flex">
                                            <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                                            <?php if ($u['status'] == 'active'): ?>
                                                <button type="submit" name="action" value="suspend" class="text-red-400 hover:text-white text-xs font-bold transition-colors">Suspend</button>
                                            <?php else: ?>
                                                <button type="submit" name="action" value="activate" class="text-green-400 hover:text-white text-xs font-bold transition-colors">Activate</button>
                                            <?php endif; ?>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</div>
</body>

</html>