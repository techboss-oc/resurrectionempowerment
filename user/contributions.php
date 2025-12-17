<?php
require_once '../config/config.php';
require_once '../core/functions.php';

require_login();

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Fetch Active Contribution
$stmt = $pdo->prepare("SELECT uc.*, cp.name as plan_name, cp.weekly_amount, cp.duration_weeks, cp.interest_rate 
                       FROM user_contributions uc 
                       JOIN contribution_plans cp ON uc.plan_id = cp.id 
                       WHERE uc.user_id = ? AND uc.status = 'active' 
                       LIMIT 1");
$stmt->execute([$user_id]);
$contribution = $stmt->fetch();

// Check KYC Status
$stmt = $pdo->prepare("SELECT status FROM kyc_records WHERE user_id = ? ORDER BY submitted_at DESC LIMIT 1");
$stmt->execute([$user_id]);
$kyc_status = $stmt->fetchColumn();

// Handle New Contribution Start (Redirect to Payment)
$selected_plan = null;
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['select_plan'])) {
    if ($kyc_status !== 'approved') {
        $error = "You must complete KYC verification before starting a plan.";
    } elseif ($contribution) {
        $error = "You already have an active contribution.";
    } else {
        $plan_id = $_GET['select_plan'];
        $stmt = $pdo->prepare("SELECT * FROM contribution_plans WHERE id = ?");
        $stmt->execute([$plan_id]);
        $selected_plan = $stmt->fetch();

        if (!$selected_plan) {
            $error = "Invalid plan selected.";
        }
    }
}

// Handle Activation & First Payment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['activate_plan'])) {
    $plan_id = $_POST['plan_id'];

    // Fetch Plan Details
    $stmt = $pdo->prepare("SELECT * FROM contribution_plans WHERE id = ?");
    $stmt->execute([$plan_id]);
    $plan = $stmt->fetch();

    if ($plan) {
        $amount = $plan['weekly_amount'];

        // Check Wallet Balance
        $stmt = $pdo->prepare("SELECT balance FROM wallets WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $wallet = $stmt->fetch();

        if ($wallet && $wallet['balance'] >= $amount) {
            $pdo->beginTransaction();
            try {
                // Deduct from Wallet
                $new_balance = $wallet['balance'] - $amount;
                $stmt = $pdo->prepare("UPDATE wallets SET balance = ? WHERE user_id = ?");
                $stmt->execute([$new_balance, $user_id]);

                // Create Active Contribution
                $start_date = date('Y-m-d');
                $duration = $plan['duration_weeks'];
                $end_date = date('Y-m-d', strtotime("+$duration weeks"));

                $stmt = $pdo->prepare("INSERT INTO user_contributions (user_id, plan_id, start_date, end_date, status) VALUES (?, ?, ?, ?, 'active')");
                $stmt->execute([$user_id, $plan['id'], $start_date, $end_date]);
                $contribution_id = $pdo->lastInsertId();

                // Record First Payment (Week 1)
                $stmt = $pdo->prepare("INSERT INTO payments (user_id, contribution_id, amount, week_number, status, payment_method) VALUES (?, ?, ?, ?, 'paid', 'wallet')");
                $stmt->execute([$user_id, $contribution_id, $amount, 1]);

                $pdo->commit();
                $message = "Plan activated successfully! First payment received.";

                // Redirect to remove query param and show dashboard
                redirect('user/contributions.php');
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Activation failed: " . $e->getMessage();
            }
        } else {
            $error = "Insufficient wallet balance to activate plan. Please deposit funds first.";
        }
    } else {
        $error = "Invalid plan.";
    }
}

// Handle Payment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_contribution'])) {
    if (!$contribution) {
        $error = "No active contribution.";
    } else {
        $amount = $contribution['weekly_amount'];

        // Check Wallet Balance
        $stmt = $pdo->prepare("SELECT balance FROM wallets WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $wallet = $stmt->fetch();

        if ($wallet && $wallet['balance'] >= $amount) {

            // Check last payment time
            $stmt = $pdo->prepare("SELECT payment_date FROM payments WHERE contribution_id = ? ORDER BY week_number DESC LIMIT 1");
            $stmt->execute([$contribution['id']]);
            $last_payment = $stmt->fetchColumn();

            if ($last_payment) {
                $last_payment_time = strtotime($last_payment);
                $next_due_time = $last_payment_time + (7 * 24 * 60 * 60); // 7 days later

                // Allow payment if it's past due or close to due (e.g. same day)
                // Let's enforce strictly "not before 7 days" to ensure weekly cycle
                // Actually, let's say user can pay if current time >= next_due_time

                if (time() < $next_due_time) {
                    $days_left = ceil(($next_due_time - time()) / (24 * 60 * 60));
                    $error = "Next payment is not due yet. Please wait $days_left more day(s).";
                    // We can't use 'break' here as we are inside if, not loop. 
                    // We will set error and NOT proceed to transaction.
                    // To do this cleanly, let's wrap the transaction block in else or verify check first.
                } else {
                    $proceed = true;
                }
            } else {
                // No previous payment? Should not happen if activation requires payment.
                // But if it does, allow.
                $proceed = true;
            }

            if (isset($proceed) && $proceed) {
                $pdo->beginTransaction();
                try {
                    // Deduct from Wallet
                    $new_balance = $wallet['balance'] - $amount;
                    $stmt = $pdo->prepare("UPDATE wallets SET balance = ? WHERE user_id = ?");
                    $stmt->execute([$new_balance, $user_id]);

                    // Record Payment
                    // Determine week number (simple count of existing payments + 1)
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM payments WHERE contribution_id = ? AND status = 'paid'");
                    $stmt->execute([$contribution['id']]);
                    $paid_weeks = $stmt->fetchColumn();
                    $current_week = $paid_weeks + 1;

                    if ($current_week > $contribution['duration_weeks']) {
                        throw new Exception("Contribution cycle already completed.");
                    }

                    $stmt = $pdo->prepare("INSERT INTO payments (user_id, contribution_id, amount, week_number, status, payment_method) VALUES (?, ?, ?, ?, 'paid', 'wallet')");
                    $stmt->execute([$user_id, $contribution['id'], $amount, $current_week]);

                    // Check if cycle is complete
                    if ($current_week == $contribution['duration_weeks']) {
                        // Calculate Payout
                        $principal = $contribution['weekly_amount'] * $contribution['duration_weeks'];
                        $interest = $principal * ($contribution['interest_rate'] / 100);
                        $payout = $principal + $interest;

                        // Credit Wallet
                        $final_balance = $new_balance + $payout; // new_balance is after deducting current payment
                        $stmt = $pdo->prepare("UPDATE wallets SET balance = ? WHERE user_id = ?");
                        $stmt->execute([$final_balance, $user_id]);

                        $stmt = $pdo->prepare("UPDATE user_contributions SET status = 'completed' WHERE id = ?");
                        $stmt->execute([$contribution['id']]);

                        $message = "Payment successful! Cycle completed. ₦" . number_format($payout, 2) . " has been credited to your wallet including interest.";
                    } else {
                        $message = "Payment successful for Week $current_week.";
                    }

                    $pdo->commit();

                    // Refresh
                    header("Refresh:0");
                    exit;
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $error = "Payment failed: " . $e->getMessage();
                }
            }
        } else {
            $error = "Insufficient wallet balance. Please top up.";
        }
    }
}

// Fetch Payments History for this contribution
$payments = [];
if ($contribution) {
    $stmt = $pdo->prepare("SELECT * FROM payments WHERE contribution_id = ? ORDER BY week_number DESC");
    $stmt->execute([$contribution['id']]);
    $payments = $stmt->fetchAll();
}

$current_page = 'contributions';
$page_title = 'Contributions';

require_once '../includes/user_head.php';
require_once '../includes/user_sidebar.php';
?>

<main class="flex-1 flex flex-col h-full overflow-y-auto relative z-10 scroll-smooth">
    <?php require_once '../includes/user_topbar.php'; ?>

    <div class="p-6 md:p-8 max-w-7xl mx-auto w-full flex flex-col gap-8">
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

        <?php if (!$contribution): ?>
            <?php if ($selected_plan): ?>
                <!-- Activation & First Payment Screen -->
                <div class="max-w-2xl mx-auto glass-panel p-8 rounded-2xl border border-primary/30 relative">
                    <a href="contributions.php" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                        <span class="material-symbols-outlined">close</span>
                    </a>

                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-white mb-2">Activate <?php echo $selected_plan['name']; ?> Plan</h2>
                        <p class="text-gray-400">Complete the first payment to start your cycle.</p>
                    </div>

                    <div class="bg-white/5 rounded-xl p-6 mb-8 border border-white/10">
                        <div class="flex justify-between items-center mb-4 pb-4 border-b border-white/10">
                            <span class="text-gray-400">Weekly Contribution</span>
                            <span class="text-xl font-bold text-white"><?php echo format_money($selected_plan['weekly_amount']); ?></span>
                        </div>
                        <div class="flex justify-between items-center mb-4 pb-4 border-b border-white/10">
                            <span class="text-gray-400">Duration</span>
                            <span class="text-white"><?php echo $selected_plan['duration_weeks']; ?> Weeks</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Total Payout</span>
                            <span class="text-xl font-bold text-primary">
                                <?php
                                $total = $selected_plan['weekly_amount'] * $selected_plan['duration_weeks'];
                                $interest = $total * ($selected_plan['interest_rate'] / 100);
                                echo format_money($total + $interest);
                                ?>
                            </span>
                        </div>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="plan_id" value="<?php echo $selected_plan['id']; ?>">
                        <button type="submit" name="activate_plan" class="w-full py-4 bg-primary hover:bg-blue-600 text-white rounded-xl font-bold text-lg transition-colors shadow-neon">
                            Pay ₦<?php echo number_format($selected_plan['weekly_amount']); ?> & Activate
                        </button>
                    </form>
                    <p class="text-center text-xs text-gray-500 mt-4">By activating, ₦<?php echo number_format($selected_plan['weekly_amount']); ?> will be deducted from your wallet immediately.</p>
                </div>

            <?php else: ?>
                <!-- No Active Plan -->
                <div class="text-center py-12">
                    <h2 class="text-3xl font-bold text-white mb-4">Start Your Savings Journey</h2>
                    <p class="text-gray-400 mb-8 max-w-lg mx-auto">Choose a plan that fits your financial goals. Earn competitive interest rates with weekly contributions.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                        <!-- Standard -->
                        <div class="glass-panel p-8 rounded-2xl border border-white/10 hover:border-primary/50 transition-all">
                            <h3 class="text-xl font-bold text-white">Standard Plan</h3>
                            <p class="text-primary font-bold text-2xl mt-2">12.5% Interest</p>
                            <ul class="text-gray-400 text-sm mt-4 space-y-2 text-left">
                                <li>• 4 Weeks Duration</li>
                                <li>• ₦5,000 Weekly</li>
                                <li>• Total Payout: ₦22,500</li>
                            </ul>
                            <?php if ($kyc_status === 'approved'): ?>
                                <div class="mt-6">
                                    <a href="?select_plan=1" class="block w-full py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-bold transition-colors text-center">Select Standard</a>
                                </div>
                            <?php else: ?>
                                <div class="mt-6">
                                    <a href="kyc.php" class="block w-full py-3 bg-white/5 text-gray-400 rounded-xl font-bold text-center border border-white/5 hover:bg-white/10 transition-colors">KYC Required</a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Premium -->
                        <div class="glass-panel p-8 rounded-2xl border border-primary/30 relative overflow-hidden">
                            <div class="absolute top-0 right-0 bg-primary text-xs font-bold px-3 py-1 text-white rounded-bl-lg">POPULAR</div>
                            <h3 class="text-xl font-bold text-white">Premium Plan</h3>
                            <p class="text-primary font-bold text-2xl mt-2">25% Interest</p>
                            <ul class="text-gray-400 text-sm mt-4 space-y-2 text-left">
                                <li>• 8 Weeks Duration</li>
                                <li>• ₦5,000 Weekly</li>
                                <li>• Total Payout: ₦45,000</li>
                            </ul>
                            <?php if ($kyc_status === 'approved'): ?>
                                <div class="mt-6">
                                    <a href="?select_plan=2" class="block w-full py-3 bg-primary hover:bg-blue-600 text-white rounded-xl font-bold transition-colors shadow-lg shadow-primary/20 text-center">Select Premium</a>
                                </div>
                            <?php else: ?>
                                <div class="mt-6">
                                    <a href="kyc.php" class="block w-full py-3 bg-white/5 text-gray-400 rounded-xl font-bold text-center border border-white/5 hover:bg-white/10 transition-colors">KYC Required</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Active Plan Dashboard -->
            <div class="w-full flex flex-col gap-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
                    <div>
                        <h2 class="font-display text-3xl md:text-4xl font-bold text-white mb-2"><?php echo $contribution['plan_name']; ?> Cycle</h2>
                        <p class="text-slate-400 max-w-lg">Weekly Contribution: <span class="text-white font-bold"><?php echo format_money($contribution['weekly_amount']); ?></span></p>
                    </div>
                    <div class="flex items-center gap-3 glass-panel px-4 py-2 rounded-lg border border-primary/30 shadow-glow">
                        <span class="material-symbols-outlined text-primary animate-pulse">timer</span>
                        <div class="flex flex-col">
                            <span class="text-xs text-slate-400 uppercase tracking-wider font-display">Status</span>
                            <span class="text-xl font-display font-bold text-white uppercase"><?php echo $contribution['status']; ?></span>
                        </div>
                    </div>
                </div>

                <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <!-- Progress & History -->
                    <div class="lg:col-span-8 flex flex-col gap-6">
                        <div class="glass-panel p-6 rounded-xl">
                            <?php
                            $paid_count = count($payments);
                            $total_weeks = $contribution['duration_weeks'];
                            $progress = ($paid_count / $total_weeks) * 100;
                            ?>
                            <div class="flex justify-between items-end mb-4">
                                <div>
                                    <h3 class="text-white text-lg font-bold font-display">Cycle Progress</h3>
                                    <p class="text-slate-400 text-sm">You have completed <?php echo $paid_count; ?> of <?php echo $total_weeks; ?> weeks.</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-primary font-display"><?php echo round($progress); ?>%</span>
                                </div>
                            </div>
                            <div class="w-full h-4 bg-slate-800 rounded-full overflow-hidden relative">
                                <div class="absolute top-0 left-0 h-full bg-primary shadow-glow transition-all duration-1000 ease-out rounded-full" style="width: <?php echo $progress; ?>%"></div>
                            </div>
                        </div>

                        <!-- History List -->
                        <div class="glass-panel p-6 rounded-xl flex-grow">
                            <h3 class="text-white text-lg font-bold font-display mb-6">Payment History</h3>
                            <div class="relative border-l border-slate-700 ml-3 space-y-8">
                                <?php foreach ($payments as $pay): ?>
                                    <div class="relative pl-8">
                                        <span class="absolute -left-[9px] top-1 h-[18px] w-[18px] rounded-full border-4 border-slate-800 bg-primary"></span>
                                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                                            <div>
                                                <h4 class="text-slate-200 font-display font-medium">Week <?php echo $pay['week_number']; ?> Contribution</h4>
                                                <p class="text-slate-500 text-xs mt-1">Paid: <?php echo date('M d, Y h:i A', strtotime($pay['payment_date'])); ?></p>
                                            </div>
                                            <div class="mt-2 sm:mt-0 flex items-center gap-4">
                                                <span class="text-slate-400 text-sm"><?php echo format_money($pay['amount']); ?></span>
                                                <span class="text-primary material-symbols-outlined">check_circle</span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <?php if ($paid_count < $total_weeks): ?>
                                    <div class="relative pl-8 opacity-50">
                                        <span class="absolute -left-[9px] top-1 h-[18px] w-[18px] rounded-full border-4 border-slate-800 bg-slate-600"></span>
                                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                                            <div>
                                                <h4 class="text-slate-200 font-display font-medium">Week <?php echo $paid_count + 1; ?> (Upcoming)</h4>
                                                <p class="text-slate-500 text-xs mt-1">Due Next Friday</p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="lg:col-span-4 flex flex-col gap-6">
                        <?php if ($contribution['status'] === 'active'): ?>
                            <div class="glass-panel p-6 rounded-xl border border-primary/20 shadow-glow bg-gradient-to-b from-primary/10 to-transparent">
                                <?php
                                // Calculate Next Due Date for UI
                                $can_pay_now = true;
                                $next_due_date_str = "Now";
                                if (count($payments) > 0) {
                                    $last_pay_time = strtotime($payments[0]['payment_date']);
                                    $next_due_ts = $last_pay_time + (7 * 24 * 60 * 60);
                                    if (time() < $next_due_ts) {
                                        $can_pay_now = false;
                                        $next_due_date_str = date('M d, Y', $next_due_ts);
                                        $days_until = ceil(($next_due_ts - time()) / 86400);
                                    }
                                }
                                ?>

                                <h3 class="text-white text-xl font-bold font-display mb-4 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary">rocket_launch</span>
                                    Make Payment
                                </h3>
                                <div class="mb-6">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-sm text-slate-300">This Week's Due</span>
                                        <span class="text-lg font-bold text-white"><?php echo format_money($contribution['weekly_amount']); ?></span>
                                    </div>

                                    <?php if ($can_pay_now): ?>
                                        <form method="POST">
                                            <button type="submit" name="pay_contribution" class="w-full py-3 bg-primary hover:bg-blue-600 text-white rounded-lg font-display font-bold uppercase tracking-wider shadow-glow transition-all active:scale-[0.98] flex justify-center items-center gap-2 group">
                                                Pay Now
                                                <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <div class="w-full py-3 bg-white/5 text-gray-400 rounded-lg font-display font-bold uppercase tracking-wider text-center border border-white/5 cursor-not-allowed">
                                            Next Due: <?php echo $next_due_date_str; ?>
                                        </div>
                                        <p class="text-xs text-center text-gray-500 mt-2">Wait <?php echo $days_until; ?> day(s) for next cycle.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($contribution['status'] === 'completed'): ?>
                            <div class="glass-panel p-6 rounded-xl border border-green-500/20 shadow-glow bg-gradient-to-b from-green-500/10 to-transparent">
                                <h3 class="text-white text-xl font-bold font-display mb-4 text-green-400">Cycle Completed!</h3>
                                <p class="text-gray-400 text-sm mb-4">You have successfully completed this contribution cycle.</p>
                                <a href="withdraw.php" class="block w-full text-center py-3 bg-green-500 hover:bg-green-600 text-white rounded-lg font-bold uppercase">Withdraw Funds</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
</div>
</body>

</html>