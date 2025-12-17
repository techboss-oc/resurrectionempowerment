<?php
require_once __DIR__ . '/../config/config.php';

echo "Starting Database Installation...\n";

try {
    $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    echo "Connected to MySQL server.\n";

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "`");
    echo "Database '" . DB_NAME . "' checked/created.\n";

    $pdo->exec("USE `" . DB_NAME . "`");

    $sql = file_get_contents(__DIR__ . '/setup.sql');

    // Split into statements for better error handling if needed, 
    // but typically raw execution of the whole file works if driver allows multiple queries.
    // MySQL PDO driver usually supports multiple queries if emulated prepares are on or configured right.
    // Let's split by delimiter if simple execution fails.

    $pdo->exec($sql);
    echo "SQL Schema imported successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Done.\n";
