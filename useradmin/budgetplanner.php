<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// 1. Handle Budget Limit & Savings Update
if (isset($_POST['update_budget_stats'])) {
    $limit = $_POST['total_limit'];
    $savings = $_POST['total_savings'] ?? 0; // The actual cash they have
    
    $stmt = $pdo->prepare("INSERT INTO travel_budgets (user_id, total_limit, total_savings) VALUES (?, ?, ?) 
                           ON DUPLICATE KEY UPDATE total_limit = ?, total_savings = ?");
    $stmt->execute([$user_id, $limit, $savings, $limit, $savings]);
    $message = "Financial targets updated!";
}

// 2. Handle Manual Expense
if (isset($_POST['add_expense'])) {
    $item = $_POST['item_name'];
    $amt = $_POST['amount'];
    $stmt = $pdo->prepare("INSERT INTO expenses (user_id, item_name, amount) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $item, $amt]);
    $message = "Expense logged!";
}

// 3. Fetch Data
$stmt = $pdo->prepare("SELECT total_limit, total_savings FROM travel_budgets WHERE user_id = ?");
$stmt->execute([$user_id]);
$budget_row = $stmt->fetch();
$total_limit = $budget_row['total_limit'] ?? 0;
$total_savings = $budget_row['total_savings'] ?? 0;

$stmt = $pdo->prepare("SELECT SUM(amount) as spent FROM expenses WHERE user_id = ?");
$stmt->execute([$user_id]);
$spent_row = $stmt->fetch();
$total_spent = $spent_row['spent'] ?? 0;

$remaining = $total_limit - $total_spent;
$savings_left = $total_savings - $total_spent;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Planner | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .stat-card { border-radius: 20px; padding: 25px; color: white; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .history-btn {
            background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;
            padding: 12px 25px; border-radius: 12px; cursor: pointer;
            font-family: 'Bricolage Grotesque'; font-weight: 700; transition: 0.3s;
        }
        .history-btn:hover { background: #e2e8f0; color: #0f172a; }
        #historySection { display: none; margin-top: 20px; animation: fadeIn 0.4s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="admin-body">

    <?php include 'includes/header.php'; ?>
    <aside id="sidebar"><?php include 'includes/sidebar.php'; ?></aside>

    <main id="content">
        <header style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            <div>
                <h2 style="margin:0; font-family:'Bricolage Grotesque'; font-size: 2.2rem; color: #0f172a;">Smart Budget Planner</h2>
                <p style="color:#64748b; font-weight:500;">Balance your dreams with your wallet.</p>
            </div>
            <button onclick="toggleHistory()" class="history-btn">📑 View Transaction History</button>
        </header>

        <div class="grid-container" style="margin-bottom: 30px;">
            <div class="stat-card" style="background: #0f172a;">
                <small style="text-transform: uppercase; opacity: 0.7; letter-spacing: 1px;">Wallet (Cash on Hand)</small>
                <h2 style="font-family: 'Bricolage Grotesque'; margin-top: 10px;">Ksh <?php echo number_format($total_savings, 2); ?></h2>
                <progress value="<?php echo $total_spent; ?>" max="<?php echo $total_savings; ?>" style="width: 100%; height: 8px; border-radius: 10px;"></progress>
            </div>
            
            <div class="stat-card" style="background: #38bdf8; color: #0f172a;">
                <small style="text-transform: uppercase; opacity: 0.8; font-weight: 700;">Total Expenses</small>
                <h2 style="font-family: 'Bricolage Grotesque'; margin-top: 10px;">Ksh <?php echo number_format($total_spent, 2); ?></h2>
            </div>

            <div class="stat-card" style="background: <?php echo ($remaining < 0) ? '#e11d48' : '#10b981'; ?>;">
                <small style="text-transform: uppercase; opacity: 0.8; letter-spacing: 1px;">Remaining of Limit</small>
                <h2 style="font-family: 'Bricolage Grotesque'; margin-top: 10px;">Ksh <?php echo number_format($remaining, 2); ?></h2>
            </div>
        </div>

        <div class="grid-container" style="margin-bottom: 40px; grid-template-columns: 1fr 1.5fr;">
            <div class="card" style="padding: 30px;">
                <h3 style="font-family: 'Bricolage Grotesque'; color: #0f172a; margin-top: 0;">1. Financial Setup</h3>
                <form method="POST">
                    <div style="margin-bottom: 15px;">
                        <label style="font-size: 0.75rem; font-weight: 700; color: #64748b;">TOTAL CASH AVAILABLE (SAVINGS)</label>
                        <input type="number" name="total_savings" value="<?php echo $total_savings; ?>" required style="width:100%; padding:12px; border-radius:10px; border:1px solid #e2e8f0; background:#f8fafc;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="font-size: 0.75rem; font-weight: 700; color: #64748b;">SPENDING LIMIT (TARGET)</label>
                        <input type="number" name="total_limit" value="<?php echo $total_limit; ?>" required style="width:100%; padding:12px; border-radius:10px; border:1px solid #e2e8f0; background:#f8fafc;">
                    </div>
                    <button type="submit" name="update_budget_stats" style="width:100%; padding:14px; background: #0f172a; color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: bold;">Update Financials</button>
                </form>
            </div>

            <div class="card" style="padding: 30px;">
                <h3 style="font-family: 'Bricolage Grotesque'; color: #0f172a; margin-top: 0;">2. Quick Expense Log</h3>
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 20px;">Paid for something offline? Log it here manually.</p>
                <form method="POST">
                    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                        <input type="text" name="item_name" placeholder="e.g. Lunch at Coast" required style="flex: 2; padding:14px; border-radius:10px; border: 1px solid #e2e8f0;">
                        <input type="number" name="amount" placeholder="Amt" required style="flex: 1; padding:14px; border-radius:10px; border: 1px solid #e2e8f0;">
                        <button type="submit" name="add_expense" style="flex: 1; padding:14px; background: #38bdf8; color: #0f172a; border: none; border-radius: 10px; font-weight: bold; cursor: pointer;">Log Item</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="historySection">
            <div class="card" style="padding: 0; overflow: hidden; border: 1px solid #e2e8f0;">
                <div style="padding: 20px 30px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between;">
                    <h3 style="margin:0; font-family: 'Bricolage Grotesque';">Full Transaction Trail</h3>
                    <button onclick="toggleHistory()" style="background: none; border: none; color: #e11d48; cursor: pointer; font-weight: bold;">Close ×</button>
                </div>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #fafafa; border-bottom: 2px solid #eee;">
                            <th style="padding: 15px 30px; text-align: left; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Source</th>
                            <th style="padding: 15px 30px; text-align: left; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Details</th>
                            <th style="padding: 15px 30px; text-align: right; font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Impact</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM expenses WHERE user_id = ? ORDER BY date_added DESC");
                        $stmt->execute([$user_id]);
                        $rows = $stmt->fetchAll();
                        foreach($rows as $row): 
                            // Check if it was a booking or manual
                            $is_booking = (strpos($row['item_name'], 'Payment') !== false || strpos($row['item_name'], 'Booking') !== false);
                        ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 15px 30px;">
                                <span style="padding: 4px 8px; border-radius: 5px; font-size: 0.7rem; font-weight: 800; background: <?php echo $is_booking ? '#dcfce7' : '#f1f5f9'; ?>; color: <?php echo $is_booking ? '#166534' : '#64748b'; ?>;">
                                    <?php echo $is_booking ? 'OFFICIAL BOOKING' : 'MANUAL ENTRY'; ?>
                                </span>
                            </td>
                            <td style="padding: 15px 30px;">
                                <strong style="display: block; color: #0f172a;"><?php echo htmlspecialchars($row['item_name']); ?></strong>
                                <small style="color: #94a3b8;"><?php echo date('M d, Y', strtotime($row['date_added'])); ?></small>
                            </td>
                            <td style="padding: 15px 30px; text-align: right; font-weight: 800; color: #e11d48;">
                                - Ksh <?php echo number_format($row['amount'], 2); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function toggleHistory() {
            const hist = document.getElementById('historySection');
            hist.style.display = (hist.style.display === 'block') ? 'none' : 'block';
            if (hist.style.display === 'block') {
                hist.scrollIntoView({ behavior: 'smooth' });
            }
        }
    </script>
    <script src="assets/js/admin.js"></script>
</body>
</html>