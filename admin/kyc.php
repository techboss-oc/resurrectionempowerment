<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_admin();

// Fetch Pending KYC
$stmt = $pdo->query("SELECT k.*, u.full_name, u.email FROM kyc_records k JOIN users u ON k.user_id = u.id WHERE k.status = 'pending' ORDER BY k.submitted_at DESC");
$kyc_requests = $stmt->fetchAll();

$current_page = 'kyc';
$page_title = 'KYC Requests';

require_once '../includes/user_head.php';
require_once '../includes/admin_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-7xl mx-auto w-full flex flex-col gap-8">
        <div class="glass-panel rounded-2xl p-6">
            <h3 class="text-white text-lg font-bold mb-6">Pending Verifications</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase border-b border-white/5">
                            <th class="pb-3 pl-2 font-medium">User</th>
                            <th class="pb-3 font-medium">ID Type</th>
                            <th class="pb-3 font-medium">Submitted</th>
                            <th class="pb-3 pr-2 text-right font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php foreach ($kyc_requests as $k): ?>
                            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                <td class="py-4 pl-2">
                                    <div class="flex flex-col">
                                        <span class="text-white font-medium"><?php echo $k['full_name']; ?></span>
                                        <span class="text-gray-500 text-xs"><?php echo $k['email']; ?></span>
                                    </div>
                                </td>
                                <td class="py-4 text-gray-300"><?php echo ucfirst(str_replace('_', ' ', $k['id_type'])); ?></td>
                                <td class="py-4 text-gray-400"><?php echo date('M d, Y', strtotime($k['submitted_at'])); ?></td>
                                <td class="py-4 pr-2 text-right">
                                    <a href="kyc_detail.php?id=<?php echo $k['id']; ?>" class="inline-block px-4 py-2 bg-primary hover:bg-blue-600 text-white rounded-lg text-xs font-bold transition-colors">Review</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($kyc_requests)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-gray-500">No pending requests.</td>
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