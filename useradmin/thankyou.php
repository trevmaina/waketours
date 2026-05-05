<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

$item = $_GET['item'] ?? "Travel Package";
$ref = $_GET['ref'] ?? "N/A";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmed! | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        body { background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; font-family: 'Lato', sans-serif; }
        .success-card {
            background: white; padding: 60px 40px; border-radius: 30px;
            max-width: 500px; width: 100%; text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1);
            border-bottom: 8px solid #10b981; /* Success Green */
        }
        .check-icon {
            width: 80px; height: 80px; background: #dcfce7; color: #10b981;
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; font-size: 2.5rem; margin: 0 auto 30px;
        }
        .btn-home {
            display: inline-block; padding: 16px 32px; background: #0f172a;
            color: white; text-decoration: none; border-radius: 15px;
            font-family: 'Bricolage Grotesque'; font-weight: 800;
            transition: 0.3s; margin-top: 30px;
        }
        .btn-home:hover { background: #38bdf8; transform: scale(1.05); }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="check-icon">✓</div>
        <h1 style="font-family: 'Bricolage Grotesque'; color: #0f172a; margin: 0;">Thank You!</h1>
        <p style="color: #64748b; font-size: 1.1rem; margin-top: 10px;">Your booking is officially secured.</p>
        
        <div style="background: #f8fafc; padding: 20px; border-radius: 20px; margin-top: 30px; text-align: left;">
            <small style="text-transform: uppercase; color: #94a3b8; font-weight: 800; font-size: 0.7rem; letter-spacing: 1px;">Destination</small>
            <div style="font-weight: 700; color: #0f172a; font-size: 1.1rem; margin-bottom: 15px;"><?php echo htmlspecialchars($item); ?></div>
            
            <small style="text-transform: uppercase; color: #94a3b8; font-weight: 800; font-size: 0.7rem; letter-spacing: 1px;">Receipt Reference</small>
            <div style="font-family: monospace; color: #64748b;"><?php echo htmlspecialchars($ref); ?></div>
        </div>

        <p style="margin-top: 25px; font-size: 0.9rem; color: #94a3b8;">
            A confirmation has been added to your <strong>Notifications</strong> and <strong>Budget Planner</strong>.
        </p>

        <a href="dashboard.php" class="btn-home">Return to Dashboard</a>
    </div>
</body>
</html>