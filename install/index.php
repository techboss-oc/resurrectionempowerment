<?php
require_once '../config/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Connect without database selected first to create it
        $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        // Create Database if not exists
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "`");
        $pdo->exec("USE `" . DB_NAME . "`");

        // Read SQL file
        $sql = file_get_contents('setup.sql');

        // Execute SQL commands
        // Note: Splitting by semi-colon might be fragile if content contains semi-colons, 
        // but for this specific schema it should be fine or we can execute raw if supported.
        // PDO::exec allows multiple statements in some drivers, but it's safer to split.
        // However, phpmyadmin exports often use transactions which are one block.
        // Let's try executing the whole block.
        $pdo->exec($sql);

        $message = "Database setup completed successfully!";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install Resurrection Empowerment</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center">
    <div class="bg-gray-800 p-8 rounded-lg shadow-lg max-w-md w-full">
        <h1 class="text-2xl font-bold mb-4 text-green-500">System Installation</h1>
        <p class="mb-6 text-gray-300">Click the button below to initialize the database and tables.</p>

        <?php if ($message): ?>
            <div class="bg-blue-600 p-3 rounded mb-4">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition">
                Install Database
            </button>
        </form>
        <div class="mt-4 text-center">
            <a href="../index.php" class="text-gray-400 hover:text-white underline">Go to Home</a>
        </div>
    </div>
</body>

</html>