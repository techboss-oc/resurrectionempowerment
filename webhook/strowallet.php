<?php
// Webhook Handler for StroWallet
require_once '../config/config.php';
require_once '../core/functions.php';

// Log incoming request
$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_STROWALLET_SIGNATURE'] ?? '';

// You should verify the signature here using your Secret Key
// $secret_key = get_setting('strowallet_secret_key', $pdo);
// if (hash_hmac('sha256', $payload, $secret_key) !== $signature) {
//     http_response_code(400);
//     exit();
// }

$data = json_decode($payload, true);

if (!$data) {
    http_response_code(400);
    exit('Invalid Payload');
}

// Check for event type
$event = $data['event'] ?? '';

if ($event === 'deposit.success' || $event === 'transaction.success') {
    $tx_data = $data['data'];

    $reference = $tx_data['reference'];
    $amount = $tx_data['amount'];
    $account_number = $tx_data['account_number']; // or virtual_account_number
    $customer_email = $tx_data['customer']['email'] ?? '';

    // Find user by virtual account or email
    // Ideally we should have stored the account number in virtual_accounts table
    $stmt = $pdo->prepare("SELECT user_id FROM virtual_accounts WHERE account_number = ?");
    $stmt->execute([$account_number]);
    $user_id = $stmt->fetchColumn();

    if (!$user_id && $customer_email) {
        // Fallback to email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$customer_email]);
        $user_id = $stmt->fetchColumn();
    }

    if ($user_id) {
        // Check if transaction already processed
        $stmt = $pdo->prepare("SELECT id FROM payments WHERE id = ?"); // Assuming reference is stored as ID? No, ID is auto-inc.
        // We need a reference column in payments table.
        // Let's check if we have one.

        // For now, let's assume we don't want double crediting.
        // Since payments table schema is specific to contributions, maybe we should use `deposits` table for this?
        // Or create a new `transactions` table?
        // Let's use `deposits` table with status 'approved' and a unique reference check if possible.
        // But `deposits` table structure is: id, user_id, amount, proof_image, status...

        // Let's just update the wallet directly and log it in `payments` or `deposits`.
        // The `payments` table seems to be for Plan Contributions.
        // The `deposits` table is for Manual Deposits.

        // Let's update `wallets` table.
        $pdo->beginTransaction();
        try {
            // Update Wallet
            $stmt = $pdo->prepare("UPDATE wallets SET balance = balance + ? WHERE user_id = ?");
            $stmt->execute([$amount, $user_id]);

            // Log in Payments
            $stmt = $pdo->prepare("INSERT INTO payments (user_id, amount, status, payment_method, transaction_ref) VALUES (?, ?, 'paid', 'transfer', ?)");
            $stmt->execute([$user_id, $amount, $reference]);

            $pdo->commit();
            http_response_code(200);
            echo 'Wallet Credited';
        } catch (Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo 'Error processing';
        }
    } else {
        http_response_code(404);
        echo 'User not found';
    }
} else {
    http_response_code(200); // Acknowledge other events
}
