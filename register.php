<?php
require_once 'config/config.php';
require_once 'core/functions.php';
require_once 'core/Auth.php';

$auth = new Auth($pdo);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password']; // Password hash handles security
    $phone = sanitize($_POST['phone']);

    $result = $auth->register([
        'full_name' => $full_name,
        'email' => $email,
        'password' => $password,
        'phone' => $phone
    ]);

    if ($result['status']) {
        set_flash('success', $result['message']);
        redirect('login.php');
    } else {
        $error = $result['message'];
    }
}

$page_title = "Create Account";
require_once 'includes/header.php';
?>

<div class="min-h-screen pt-32 pb-20 px-6 flex items-center justify-center relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-[1200px] pointer-events-none z-0">
        <div class="absolute top-[20%] left-[10%] w-[300px] h-[300px] bg-primary/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[20%] right-[10%] w-[300px] h-[300px] bg-blue-500/5 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-md">
        <div class="glass-panel p-8 md:p-10 rounded-3xl border border-white/10 shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">Join the Circle</h1>
                <p class="text-gray-400">Start your journey to financial growth today.</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-xl mb-6 text-sm text-center">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                    <input type="text" name="full_name" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all" placeholder="John Doe">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                    <input type="email" name="email" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all" placeholder="john@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
                    <input type="tel" name="phone" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all" placeholder="08012345678">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                    <input type="password" name="password" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all" placeholder="••••••••">
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-background-dark font-bold py-4 rounded-xl shadow-neon transition-all hover:-translate-y-1 active:translate-y-0 mt-2">
                    Create Account
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-gray-400 text-sm">Already have an account? <a href="login.php" class="text-primary hover:text-white font-medium transition-colors">Login here</a></p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>