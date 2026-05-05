<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's current budget status
$stmt = $pdo->prepare("SELECT total_limit FROM travel_budgets WHERE user_id = ?");
$stmt->execute([$user_id]);
$budget_row = $stmt->fetch();
$total_limit = $budget_row ? $budget_row['total_limit'] : 0;

// Calculate total spent to find remaining budget
$stmt = $pdo->prepare("SELECT SUM(amount) as spent FROM expenses WHERE user_id = ?");
$stmt->execute([$user_id]);
$spent_row = $stmt->fetch();
$total_spent = $spent_row['spent'] ?? 0;

$remaining = $total_limit - $total_spent;

// Logic: Is the "Budget Intelligence" active?
$is_budget_active = ($total_limit > 0);

// Fetch all curated services
$stmt = $pdo->query("SELECT * FROM services ORDER BY price_per_unit ASC");
$packages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Packages | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .pkg-card { 
            background: white; 
            border-radius: 24px; 
            overflow: hidden; 
            position: relative; 
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .pkg-card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .pkg-image-placeholder { height: 180px; background: #0f172a; display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.2); font-size: 3rem; }
        .pkg-badge { position: absolute; top: 20px; right: 20px; padding: 8px 16px; border-radius: 50px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; z-index: 10; backdrop-filter: blur(4px); }
        
        .badge-available { background: rgba(15, 23, 42, 0.8); color: white; } /* Default state */
        .badge-within { background: rgba(56, 189, 248, 0.9); color: white; }
        .badge-above { background: rgba(225, 29, 72, 0.9); color: white; }

        .pkg-content { padding: 30px; flex-grow: 1; display: flex; flex-direction: column; }
        .pkg-location { color: #38bdf8; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; margin-bottom: 10px; display: block; }
        .pkg-title { font-family: 'Bricolage Grotesque'; font-size: 1.4rem; color: #0f172a; margin: 0 0 15px 0; }
        .pkg-description { font-family: 'Lato'; color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 25px; flex-grow: 1; }
        .pkg-footer { margin-top: auto; border-top: 1px solid #f1f5f9; padding-top: 20px; display: flex; justify-content: space-between; align-items: center; }
        .pkg-price { font-family: 'Bricolage Grotesque'; font-size: 1.25rem; color: #0f172a; }
        .btn-action { padding: 12px 24px; border-radius: 12px; font-family: 'Bricolage Grotesque'; font-size: 0.85rem; text-decoration: none; transition: 0.3s; text-align: center; }
        .btn-secure { background: #0f172a; color: white; font-weight: 700; }
        .btn-secure:hover { background: #38bdf8; }
        .btn-locked { background: #f1f5f9; color: #94a3b8; cursor: not-allowed; }
    </style>
</head>
<body class="admin-body">

    <?php include 'includes/header.php'; ?>
    <aside id="sidebar"><?php include 'includes/sidebar.php'; ?></aside>

    <main id="content">
        <header style="margin-bottom: 40px; display:flex; justify-content:space-between; align-items:center; flex-wrap: wrap; gap: 20px;">
            <div>
                <h2 style="margin:0; font-family:'Bricolage Grotesque'; font-size:clamp(1.5rem, 5vw, 2.2rem); color:#0f172a;">Curated Travel Plans</h2>
                <?php if(!$is_budget_active): ?>
                    <p style="color:#38bdf8; margin:8px 0 0 0; font-weight: 700;">💡 Set a limit in Budget Planner to unlock smart tracking!</p>
                <?php else: ?>
                    <p style="color:#64748b; margin:8px 0 0 0; font-weight: 500;">Hand-picked destinations matching your style.</p>
                <?php endif; ?>
            </div>
            
            <div style="background: white; padding: 15px 25px; border-radius: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border-right: 5px solid #38bdf8;">
                <small style="color:#64748b; text-transform:uppercase; font-size:0.65rem; font-weight:800; letter-spacing:1px; display:block; margin-bottom:5px;">Remaining Budget</small>
                <span style="font-family:'Bricolage Grotesque'; font-size: 1.4rem; color:#0f172a;">
                    Ksh <?php echo ($is_budget_active) ? number_format($remaining, 2) : "Not Set"; ?>
                </span>
            </div>
        </header>

        <div class="grid-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
            <?php foreach($packages as $pkg): 
                // Determine badge and button status
                if (!$is_budget_active) {
                    $badge_text = "Available";
                    $badge_class = "badge-available";
                    $is_locked = false;
                } else {
                    if ($remaining >= $pkg['price_per_unit']) {
                        $badge_text = "Within Budget";
                        $badge_class = "badge-within";
                        $is_locked = false;
                    } else {
                        $badge_text = "Above Budget";
                        $badge_class = "badge-above";
                        $is_locked = true;
                    }
                }
            ?>
                <div class="pkg-card">
                    <div class="pkg-badge <?php echo $badge_class; ?>">
                        <?php echo $badge_text; ?>
                    </div>

                    <div class="pkg-image-placeholder">🌍</div>
                    
                    <div class="pkg-content">
                        <span class="pkg-location">📍 <?php echo htmlspecialchars($pkg['location']); ?></span>
                        <h3 class="pkg-title"><?php echo htmlspecialchars($pkg['provider_name']); ?></h3>
                        <p class="pkg-description"><?php echo htmlspecialchars($pkg['description']); ?></p>
                        
                        <div class="pkg-footer">
                            <div class="pkg-price">
                                <small style="display:block; font-size:0.6rem; color:#94a3b8; text-transform:uppercase;">Price</small>
                                Ksh <?php echo number_format($pkg['price_per_unit'], 2); ?>
                            </div>

                            <?php if(!$is_locked): ?>
                                <a href="payment.php?amount=<?php echo $pkg['price_per_unit']; ?>&service=<?php echo urlencode($pkg['provider_name']); ?>" class="btn-action btn-secure">
                                    Secure Spot
                                </a>
                            <?php else: ?>
                                <div class="btn-action btn-locked">Locked</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script src="assets/js/admin.js"></script>
</body>
</html>