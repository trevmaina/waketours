<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

$user_id = $_SESSION['user_id'];

// 1. Capture dynamic data from the Paystack Redirect
$reference = $_GET['reference'] ?? 'REF_' . time();
$amount = $_GET['amount'] ?? 0;
// We add this to capture the specific name of what was bought
$service_name = $_GET['service'] ?? 'Travel Package'; 

try {
    $pdo->beginTransaction();

    // 2. Log the transaction (Using the Paystack reference)
    $stmt = $pdo->prepare("INSERT INTO mpesa_transactions (user_id, checkout_id, amount, status) 
                           VALUES (?, ?, ?, 'completed')");
    $stmt->execute([$user_id, $reference, $amount]);

    // 3. UPDATED: Log as an expense with the "Official" tag for the Budget Planner
    // Adding "Booking:" ensures it gets the green tag in your history table
    $expense_name = "Booking: " . $service_name;
    $stmt = $pdo->prepare("INSERT INTO expenses (user_id, item_name, amount) 
                           VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $expense_name, $amount]);

    // 4. Create an automated notification
    $notif_msg = "Booking for " . $service_name . " confirmed! Ksh " . number_format($amount, 2) . " logged to expenses.";
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, 'Payment Successful', ?)");
    $stmt->execute([$user_id, $notif_msg]);

    $pdo->commit();

    // 5. Success redirect with dynamic service name and reference
header("Location: thankyou.php?item=" . urlencode($service_name) . "&ref=" . $reference);
exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die("Critical Error: " . $e->getMessage());
}
?>