<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch some quick stats for the Super Admin
$user_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(amount) FROM mpesa_transactions WHERE status = 'completed'")->fetchColumn() ?? 0;
$active_packages = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <aside id="sidebar">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <main id="content">
    <header style="margin-bottom: 45px;">
        <h2 style="margin:0; font-family:'Bricolage Grotesque'; font-size: 2.4rem; color: var(--super-charcoal); letter-spacing:-1px;">System Analytics</h2>
        <p style="color:#64748b; margin-top:8px; font-size:1.1rem;">Real-time performance of Wake Tours platform.</p>
    </header>

    <div class="grid-container">
        <div class="card" style="border-bottom-color: var(--super-plum);">
            <h4 style="margin:0; color:#94a3b8; text-transform:uppercase; font-size:0.75rem; letter-spacing:1.5px; font-weight:800;">Total Platform Revenue</h4>
            <h2 style="font-family:'Bricolage Grotesque'; margin:20px 0 0 0; font-size:2.5rem; color:var(--super-charcoal);">
                Ksh <?php echo number_format($total_revenue, 2); ?>
            </h2>
        </div>
        
        <div class="card" style="border-bottom-color: var(--super-deep-plum);">
            <h4 style="margin:0; color:#94a3b8; text-transform:uppercase; font-size:0.75rem; letter-spacing:1.5px; font-weight:800;">Registered Clients</h4>
            <h2 style="font-family:'Bricolage Grotesque'; margin:20px 0 0 0; font-size:2.5rem; color:var(--super-charcoal);">
                <?php echo $user_count; ?>
            </h2>
        </div>

        <div class="card" style="border-bottom-color: var(--super-charcoal);">
            <h4 style="margin:0; color:#94a3b8; text-transform:uppercase; font-size:0.75rem; letter-spacing:1.5px; font-weight:800;">Active Catalog Services</h4>
            <h2 style="font-family:'Bricolage Grotesque'; margin:20px 0 0 0; font-size:2.5rem; color:var(--super-charcoal);">
                <?php echo $active_packages; ?>
            </h2>
        </div>
    </div>
</main>

    <script src="assets/js/admin.js"></script>
</body>
</html>