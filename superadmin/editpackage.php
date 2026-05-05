<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: managepackages.php"); exit(); }

// Fetch existing data
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service) { die("Service not found."); }

// Handle Update
if (isset($_POST['update_service'])) {
    $stmt = $pdo->prepare("UPDATE services SET service_type=?, provider_name=?, location=?, description=?, price_per_unit=? WHERE id=?");
    $stmt->execute([$_POST['service_type'], $_POST['provider_name'], $_POST['location'], $_POST['description'], $_POST['price'], $id]);
    header("Location: managepackages.php?msg=updated");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Service | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <aside id="sidebar"><?php include 'includes/sidebar.php'; ?></aside>

    <main id="content">
        <div style="max-width: 600px; margin: 0 auto;">
            <a href="managepackages.php" style="text-decoration:none; color:var(--super-plum); font-weight:bold;">&larr; Back to Catalog</a>
            
            <div class="card" style="padding: 40px; margin-top: 20px;">
                <h2 style="font-family:'Bricolage Grotesque'; margin:0 0 30px 0; color:var(--super-charcoal);">Edit Service Details</h2>
                
                <form method="POST">
                    <div style="margin-bottom:20px;">
                        <label style="display:block; font-weight:700; margin-bottom:8px; font-size:0.8rem; text-transform:uppercase;">Category</label>
                        <select name="service_type" class="form-control" style="width:100%; padding:12px; border-radius:10px; border:2px solid #eee;">
                            <option value="hotel" <?php if($service['service_type'] == 'hotel') echo 'selected'; ?>>Hotel/Resort</option>
                            <option value="flight" <?php if($service['service_type'] == 'flight') echo 'selected'; ?>>Flight Package</option>
                            <option value="car" <?php if($service['service_type'] == 'car') echo 'selected'; ?>>Transport</option>
                        </select>
                    </div>

                    <div style="margin-bottom:20px;">
                        <label style="display:block; font-weight:700; margin-bottom:8px; font-size:0.8rem; text-transform:uppercase;">Service Name</label>
                        <input type="text" name="provider_name" class="form-control" value="<?php echo htmlspecialchars($service['provider_name']); ?>" style="width:100%; padding:12px; border-radius:10px; border:2px solid #eee;">
                    </div>

                    <div style="margin-bottom:20px;">
                        <label style="display:block; font-weight:700; margin-bottom:8px; font-size:0.8rem; text-transform:uppercase;">Location</label>
                        <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($service['location']); ?>" style="width:100%; padding:12px; border-radius:10px; border:2px solid #eee;">
                    </div>

                    <div style="margin-bottom:20px;">
                        <label style="display:block; font-weight:700; margin-bottom:8px; font-size:0.8rem; text-transform:uppercase;">Description</label>
                        <textarea name="description" class="form-control" rows="4" style="width:100%; padding:12px; border-radius:10px; border:2px solid #eee;"><?php echo htmlspecialchars($service['description']); ?></textarea>
                    </div>

                    <div style="margin-bottom:30px;">
                        <label style="display:block; font-weight:700; margin-bottom:8px; font-size:0.8rem; text-transform:uppercase;">Price (Ksh)</label>
                        <input type="number" name="price" class="form-control" value="<?php echo $service['price_per_unit']; ?>" style="width:100%; padding:12px; border-radius:10px; border:2px solid #eee;">
                    </div>

                    <button type="submit" name="update_service" class="btn-primary" style="width:100%; padding:15px; font-size:1rem;">Save Changes</button>
                </form>
            </div>
        </div>
    </main>

    <script src="assets/js/admin.js"></script>
</body>
</html>