<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch detailed bookings
$query = "SELECT mt.*, s.service_type, s.provider_name, s.location 
          FROM mpesa_transactions mt
          LEFT JOIN services s ON mt.amount = s.price_per_unit 
          WHERE mt.user_id = ? AND mt.status = 'completed' 
          ORDER BY mt.transaction_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$itinerary_items = $stmt->fetchAll();

// Fetch Budget for the footer summary
$stmt = $pdo->prepare("SELECT total_limit, total_savings FROM travel_budgets WHERE user_id = ?");
$stmt->execute([$user_id]);
$budget = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Itinerary | Wake Tours Document</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&family=Noto+Serif&family=Poly&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    
    <style>
        :root {
            --doc-navy: #1A3263;
            --doc-blue-grey: #547792;
            --doc-orange: #FAB95B;
        }

        body { background: #f1f5f9; }

        /* A4 Paper Styling */
        .itinerary-paper {
            background: white;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 40px;
            padding: 20mm;
            box-sizing: border-box;
            box-shadow: 0 10px 50px rgba(0,0,0,0.1);
            color: var(--doc-navy);
            position: relative;
        }

        /* Typography */
        .brand-name { font-family: 'Bricolage Grotesque', sans-serif; font-size: 2.5rem; color: var(--doc-navy); margin: 0; text-transform: uppercase; line-height: 1; }
        .doc-type { font-family: 'Poly', serif; font-size: 3.5rem; color: #e2e8f0; position: absolute; top: 100px; right: 20mm; z-index: 0; pointer-events: none; }
        
        .section-title { font-family: 'Bricolage Grotesque', sans-serif; border-bottom: 2px solid var(--doc-orange); padding-bottom: 5px; margin-top: 50px; text-transform: uppercase; font-size: 0.9rem; letter-spacing: 2px; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; position: relative; z-index: 1; }
        .data-table th { font-family: 'Bricolage Grotesque', sans-serif; text-align: left; padding: 15px 12px; background: var(--doc-navy); color: white; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
        .data-table td { font-family: 'Lato', sans-serif; padding: 20px 12px; border-bottom: 1px solid #eee; vertical-align: top; }

        .financials { margin-top: 40px; background: #f8fafc; padding: 25px; border-radius: 15px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #edf2f7; }
        
        /* Verification Stamp */
        .verify-stamp { border: 3px solid #10b981; color: #10b981; padding: 10px; border-radius: 10px; font-family: 'Bricolage Grotesque'; transform: rotate(-15deg); display: inline-block; font-size: 0.8rem; opacity: 0.6; }

        /* Responsive UI wrapper */
        .paper-viewport { width: 100%; overflow-x: auto; padding: 20px 0; -webkit-overflow-scrolling: touch; }

        .download-bar {
            background: #0f172a; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; border-radius: 15px; margin-bottom: 30px; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* PRINT OVERRIDES */
        @media print {
            @page { size: A4; margin: 0; }
            body { background: white !important; }
            .admin-header, #sidebar, .download-bar, .menu-btn { display: none !important; }
            #content { margin: 0 !important; padding: 0 !important; width: 100% !important; }
            .itinerary-paper { margin: 0; box-shadow: none; width: 100%; border: none; padding: 15mm; }
            .itinerary-paper::before { content: ""; position: absolute; top: 0; right: 0; width: 120px; height: 120px; background: var(--doc-orange); clip-path: polygon(100% 0, 0 0, 100% 100%); }
        }

        /* Mobile specific scaling */
        @media (max-width: 210mm) {
            .itinerary-paper { transform: scale(0.9); transform-origin: top center; width: 210mm; }
        }
    </style>
</head>
<body class="admin-body">

    <?php include 'includes/header.php'; ?>
    <aside id="sidebar"><?php include 'includes/sidebar.php'; ?></aside>

    <main id="content">
        <div class="download-bar">
            <div>
                <h3 style="margin:0; font-family:'Bricolage Grotesque'; letter-spacing:1px; color:white;">DOCUMENT CENTER</h3>
                <p style="margin:5px 0 0 0; font-size:0.8rem; color:#94a3b8;">Booking Voucher • Official Receipt • Itinerary</p>
            </div>
            <button onclick="window.print()" style="background:var(--doc-orange); border:none; padding:14px 28px; border-radius:12px; font-family:'Bricolage Grotesque'; font-weight:800; cursor:pointer; color:#0f172a; transition:0.3s; display:flex; align-items:center; gap:10px;">
                <span>🖨️</span> PRINT / SAVE PDF
            </button>
        </div>

        <div class="paper-viewport">
            <div class="itinerary-paper">
                <div class="doc-type">OFFICIAL</div>

                <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 60px;">
                    <div>
                        <h1 class="brand-name">Wake <span style="color:var(--doc-orange)">Tours</span></h1>
                        <p style="font-family:'Noto Serif'; font-style:italic; color:var(--doc-blue-grey); margin-top:5px;">Your Gateway to the World</p>
                    </div>
                    <div style="text-align:right; font-family:'Lato'">
                        <p style="margin:0; font-weight:bold;">Document Issued</p>
                        <p style="margin:5px 0 0 0; color:var(--doc-blue-grey)"><?php echo date('F d, Y'); ?></p>
                        <p style="margin:15px 0 0 0; font-size:0.7rem; color:#94a3b8;">REF: <?php echo strtoupper(substr(md5($user_id . time()), 0, 12)); ?></p>
                    </div>
                </div>

                <div style="margin-bottom:40px;">
                    <p style="font-family:'Poly'; font-size: 1.4rem; margin:0;">Traveler: <strong><?php echo htmlspecialchars($user_name); ?></strong></p>
                    <p style="color:var(--doc-blue-grey); margin-top:5px;">Account Holder ID: #<?php echo str_pad($user_id, 5, "0", STR_PAD_LEFT); ?></p>
                </div>

                <h3 class="section-title">Trip & Service Schedule</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Item Details</th>
                            <th>Location</th>
                            <th style="text-align:right;">Amount (Ksh)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($itinerary_items): ?>
                            <?php foreach($itinerary_items as $item): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: var(--doc-navy); font-size:1.1rem;">
                                        <?php echo htmlspecialchars($item['provider_name'] ?: 'Curated Trip Package'); ?>
                                    </div>
                                    <div style="font-size: 0.75rem; color:var(--doc-blue-grey); margin-top:5px; text-transform:uppercase; letter-spacing:1px;">
                                        Type: <?php echo $item['service_type'] ?: 'Leisure'; ?> • TransID: <?php echo $item['checkout_id']; ?>
                                    </div>
                                </td>
                                <td style="color:var(--doc-blue-grey); font-weight:600;"><?php echo htmlspecialchars($item['location'] ?: 'Kenya'); ?></td>
                                <td style="text-align:right; font-family:'Bricolage Grotesque'; font-weight:800; font-size:1.1rem;">
                                    <?php echo number_format($item['amount'], 2); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align:center; padding: 60px; color:#94a3b8; font-style:italic;">No confirmed travel plans found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="financials">
                    <div>
                        <p style="margin:0; font-size:0.7rem; color:#64748b; text-transform:uppercase; letter-spacing:1px;">Financial Overview</p>
                        <p style="margin:5px 0 0 0; font-weight:700;">Wallet Savings: Ksh <?php echo number_format($budget['total_savings'] ?? 0, 2); ?></p>
                    </div>
                    <div style="text-align:right;">
                        <p style="margin:0; font-size:0.7rem; color:#64748b; text-transform:uppercase; letter-spacing:1px;">Total Investment</p>
                        <p style="margin:5px 0 0 0; font-size:1.8rem; font-family:'Bricolage Grotesque'; color:var(--doc-navy);">
                            Ksh <?php echo number_format(array_sum(array_column($itinerary_items, 'amount')), 2); ?>
                        </p>
                    </div>
                </div>

                <div style="margin-top:80px; display:flex; justify-content:space-between; align-items:flex-end;">
                    <div style="font-size:0.8rem; color:var(--doc-blue-grey); font-family:'Noto Serif'">
                        <p><strong>Wake Tours & Travel Management</strong></p>
                        <p>Nairobi, Kenya • +254 700 000 000</p>
                        <p>support@waketours.com</p>
                    </div>
                    <div style="text-align:right;">
                        <div class="verify-stamp">VERIFIED PAYMENT</div>
                        <div style="margin-top:15px; width:80px; height:80px; background:#f1f5f9; border-radius:10px; display:inline-flex; align-items:center; justify-content:center; border:1px solid #ddd; font-size:0.5rem; color:#94a3b8; text-align:center; padding:10px;">
                            WAKE TOURS<br>SECURE QR
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="assets/js/admin.js"></script>
</body>
</html>