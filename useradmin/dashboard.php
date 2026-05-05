<?php
session_start();
require_once '../db_connect.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-body">

    <?php include 'includes/header.php'; ?>

    <aside id="sidebar">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <main id="content">
        <header style="margin-bottom: 40px;">
            <h2 style="margin:0; font-family:'Bricolage Grotesque'; font-size:clamp(1.5rem, 5vw, 2.2rem); color:#0f172a;">General Overview</h2>
            <p style="color:#64748b; margin:8px 0 0 0; font-weight: 500;">Welcome back, <?php echo explode(' ', $user_name)[0]; ?>.</p>
        </header>

        <div class="grid-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
            <div class="card" style="border-left: 6px solid #38bdf8; padding: 40px; background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.03);">
                <h4 style="margin:0; color:#38bdf8; text-transform:uppercase; font-size:0.75rem; letter-spacing:2px; font-weight: 700;">Travel Discovery</h4>
                <h3 style="font-family:'Bricolage Grotesque'; font-size: 1.6rem; margin: 15px 0; color: #0f172a;">Available Services</h3>
                <p style="margin:0 0 30px 0; font-size:1rem; line-height:1.6; color:#475569;">Explore our newly updated curated packages and luxury hotel stays tailored for you.</p>
                <a href="packages.php" style="display:inline-block; background:#0f172a; color:white; padding:14px 28px; border-radius:12px; text-decoration:none; font-weight:bold; font-size:0.9rem; transition: 0.3s;">View Packages &rarr;</a>
            </div>

            <div class="card" style="border-left: 6px solid #fab95b; padding: 40px; background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.03);">
                <h4 style="margin:0; color:#fab95b; text-transform:uppercase; font-size:0.75rem; letter-spacing:2px; font-weight: 700;">Financial Health</h4>
                <h3 style="font-family:'Bricolage Grotesque'; font-size: 1.6rem; margin: 15px 0; color: #0f172a;">Budget Status</h3>
                <p style="margin:0 0 30px 0; font-size:1rem; line-height:1.6; color:#475569;">Your real-time expense tracking is active. Keep your spending in check effectively.</p>
                <a href="budgetplanner.php" style="display:inline-block; background:#fab95b; color:#0f172a; padding:14px 28px; border-radius:12px; text-decoration:none; font-weight:bold; font-size:0.9rem; transition: 0.3s;">Check Wallet &rarr;</a>
            </div>

            <div class="card" style="border-left: 6px solid #94a3b8; padding: 40px; background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.03);">
                <h4 style="margin:0; color:#64748b; text-transform:uppercase; font-size:0.75rem; letter-spacing:2px; font-weight: 700;">Documentation</h4>
                <h3 style="font-family:'Bricolage Grotesque'; font-size: 1.6rem; margin: 15px 0; color: #0f172a;">My Itinerary</h3>
                <p style="margin:0 0 30px 0; font-size:1rem; line-height:1.6; color:#475569;">Access your travel documents, payment confirmations, and trip schedules anytime.</p>
                <a href="itinerary.php" style="display:inline-block; background:#f1f5f9; color:#0f172a; padding:14px 28px; border-radius:12px; text-decoration:none; font-weight:bold; font-size:0.9rem; transition: 0.3s; border: 1px solid #e2e8f0;">Open Docs &rarr;</a>
            </div>
        </div>
    </main>

    <script src="assets/js/admin.js"></script>
</body>
</html>