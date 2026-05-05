<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// --- HANDLE ADDING NEW SERVICE ---
if (isset($_POST['add_service'])) {
    $type = $_POST['service_type'];
    $name = $_POST['provider_name'];
    $loc  = $_POST['location'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    $stmt = $pdo->prepare("INSERT INTO services (service_type, provider_name, description, price_per_unit, location) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$type, $name, $desc, $price, $loc])) {
        $message = "New service published to catalog!";
    }
}

// --- HANDLE DELETION ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: managepackages.php");
    exit();
}

// Fetch all services
$services = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Catalog | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.8rem; font-weight: 700; color: var(--super-charcoal); margin-bottom: 8px; text-transform: uppercase; }
        .form-control { width: 100%; padding: 14px; border: 2px solid #f1f5f9; border-radius: 12px; font-family: 'Lato'; background: #f8fafc; transition: 0.3s; }
        .form-control:focus { border-color: var(--super-plum); outline: none; background: white; box-shadow: 0 0 0 4px rgba(133, 57, 83, 0.1); }
        
        /* Updated Button Styling */
        .btn-publish { 
            width: 100%; padding: 16px; background: var(--super-plum); color: white; border: none; 
            border-radius: 12px; font-family: 'Bricolage Grotesque'; font-size: 1rem; font-weight: 800; 
            cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;
        }
        .btn-publish:hover { background: var(--super-deep-plum); transform: translateY(-2px); box-shadow: 0 10px 15px rgba(133, 57, 83, 0.2); }

        table { width: 100%; border-collapse: collapse; background: white; }
        th { text-align: left; padding: 20px; background: #f8fafc; color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #eee; }
        td { padding: 20px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; vertical-align: middle; }
        
        .badge { padding: 6px 12px; border-radius: 8px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; }
        .badge-hotel { background: #fffbeb; color: #92400e; }
        .badge-flight { background: #f0fdf4; color: #166534; }
        .badge-car { background: #f0f9ff; color: #075985; }

        .action-links { display: flex; gap: 15px; align-items: center; }
        .btn-edit { color: var(--super-charcoal); text-decoration: none; font-size: 1.1rem; transition: 0.2s; }
        .btn-edit:hover { color: var(--super-plum); transform: scale(1.2); }
        .btn-delete { color: #fda4af; text-decoration: none; font-weight: 700; font-size: 0.8rem; transition: 0.2s; }
        .btn-delete:hover { color: #e11d48; text-decoration: underline; }
    </style>
</head>
<body>

    <?php include 'includes/header.php'; ?>
    <aside id="sidebar"><?php include 'includes/sidebar.php'; ?></aside>

    <main id="content">
        <header style="margin-bottom: 40px;">
            <h2 style="font-family:'Bricolage Grotesque'; font-size: 2.2rem; color: var(--super-charcoal);">Service Catalog</h2>
            <p style="color:#666;">Manage destinations and pricing visible to your clients.</p>
        </header>

        <?php if($message): ?>
            <div style="background: #f0fdf4; color: #166534; padding: 18px; border-radius: 12px; margin-bottom: 30px; font-weight: bold; border: 1px solid #bbf7d0;">
                ✓ <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 2.5fr; gap: 40px; align-items: start;">
            
            <div class="card" style="padding: 35px;">
                <h3 style="font-family:'Bricolage Grotesque'; margin: 0 0 25px 0; color:var(--super-plum);">New Service</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Service Category</label>
                        <select name="service_type" class="form-control" required>
                            <option value="hotel">🏨 Hotel/Resort</option>
                            <option value="flight">✈️ Flight Package</option>
                            <option value="car">🚗 Transport/Car Rental</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Provider/Package Name</label>
                        <input type="text" name="provider_name" class="form-control" placeholder="e.g. Diani Luxury Resort" required>
                    </div>
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" name="location" class="form-control" placeholder="e.g. Mombasa" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="What's included in this deal?" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Price (Ksh)</label>
                        <input type="number" name="price" class="form-control" placeholder="0.00" required>
                    </div>
                    <button type="submit" name="add_service" class="btn-publish">Publish to Catalog</button>
                </form>
            </div>

            <div class="card" style="padding: 0; overflow: hidden;">
                <div style="padding: 25px; border-bottom: 1px solid #f1f5f9;">
                    <h3 style="margin:0; font-family:'Bricolage Grotesque'; color: var(--super-charcoal);">Active Inventory</h3>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Service Details</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($services as $s): ?>
                            <tr>
                                <td><span class="badge badge-<?php echo $s['service_type']; ?>"><?php echo $s['service_type']; ?></span></td>
                                <td>
                                    <div style="font-weight: 700; color: var(--super-charcoal); font-size: 1rem;"><?php echo htmlspecialchars($s['provider_name']); ?></div>
                                    <small style="color:#94a3b8; display:flex; align-items:center; gap:4px; margin-top:4px;">
                                        📍 <?php echo htmlspecialchars($s['location']); ?>
                                    </small>
                                </td>
                                <td style="font-weight: 800; color: var(--super-plum); font-size: 1.05rem;">
                                    Ksh <?php echo number_format($s['price_per_unit'], 2); ?>
                                </td>
                                <td>
    <div class="action-links">
        <a href="editpackage.php?id=<?php echo $s['id']; ?>" class="btn-edit" title="Edit Service">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" style="width: 20px; height: 20px; fill: currentColor;">
                <path d="M100.4 417.2C104.5 402.6 112.2 389.3 123 378.5L304.2 197.3L338.1 163.4C354.7 180 389.4 214.7 442.1 267.4L476 301.3L442.1 335.2L260.9 516.4C250.2 527.1 236.8 534.9 222.2 539L94.4 574.6C86.1 576.9 77.1 574.6 71 568.4C64.9 562.2 62.6 553.3 64.9 545L100.4 417.2zM156 413.5C151.6 418.2 148.4 423.9 146.7 430.1L122.6 517L209.5 492.9C215.9 491.1 221.7 487.8 226.5 483.2L155.9 413.5zM510 267.4C493.4 250.8 458.7 216.1 406 163.4L372 129.5C398.5 103 413.4 88.1 416.9 84.6C430.4 71 448.8 63.4 468 63.4C487.2 63.4 505.6 71 519.1 84.6L554.8 120.3C568.4 133.9 576 152.3 576 171.4C576 190.5 568.4 209 554.8 222.5C551.3 226 536.4 240.9 509.9 267.4z"/>
            </svg>
        </a>
        
        <a href="?delete=<?php echo $s['id']; ?>" class="btn-delete" onclick="return confirm('Archive this service? It will be removed from user view.')">
            Remove
        </a>
    </div>
</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="assets/js/admin.js"></script>
</body>
</html>