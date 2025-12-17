<?php
require_once 'config/config.php';
require_once 'core/functions.php';
require_once 'core/Auth.php';

$auth = new Auth($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $result = $auth->login($email, $password);

    if (!$result['status']) {
        // Try Admin Login
        $result = $auth->adminLogin($email, $password);
    }

    if ($result['status']) {
        // Redirect based on role? For now everyone goes to user dashboard
        // If we had admin login here, we could check role.
        // Assuming admin has a separate login or same login page.
        if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin')) {
            redirect('admin/index.php');
        } else {
            redirect('user/dashboard.php');
        }
    } else {
        $error = $result['message'];
    }
}

$flash = get_flash();
$page_title = "Login";
require_once 'includes/header.php';
?>

<div class="min-h-screen pt-32 pb-20 px-6 flex items-center justify-center relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-[1200px] pointer-events-none z-0">
        <div class="absolute top-[20%] right-[20%] w-[300px] h-[300px] bg-primary/5 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-md">
        <div class="glass-panel p-8 md:p-10 rounded-3xl border border-white/10 shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">Welcome Back</h1>
                <p class="text-gray-400">Access your dashboard and track your growth.</p>
            </div>

            <?php if ($flash): ?>
                <div class="bg-<?php echo $flash['type'] === 'success' ? 'green' : 'blue'; ?>-500/10 border border-<?php echo $flash['type'] === 'success' ? 'green' : 'blue'; ?>-500/50 text-<?php echo $flash['type'] === 'success' ? 'green' : 'blue'; ?>-400 p-4 rounded-xl mb-6 text-sm text-center">
                    <?php echo $flash['message']; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/50 text-red-400 p-4 rounded-xl mb-6 text-sm text-center">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                    <input type="email" name="email" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all" placeholder="john@example.com">
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-sm font-medium text-gray-400">Password</label>
                        <a href="#" class="text-xs text-primary hover:text-white transition-colors">Forgot Password?</a>
                    </div>
                    <input type="password" name="password" required class="w-full bg-surface-dark border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all" placeholder="••••••••">
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-background-dark font-bold py-4 rounded-xl shadow-neon transition-all hover:-translate-y-1 active:translate-y-0 mt-2">
                    Login
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-gray-400 text-sm">Don't have an account? <a href="register.php" class="text-primary hover:text-white font-medium transition-colors">Sign up here</a></p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>