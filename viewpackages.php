<?php
require_once 'db_connect.php';

// Fetch all services
$stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC");
$packages = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Packages | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .container { padding: 120px 8% 80px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 40px; }
        
        .pkg-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }
        .pkg-card:hover { transform: translateY(-10px); }
        .pkg-img { height: 200px; background: var(--navy); display: flex; align-items: center; justify-content: center; font-size: 3rem; }
        .pkg-content { padding: 30px; flex-grow: 1; }
        .pkg-tag { color: var(--sky-blue); font-weight: 800; font-size: 0.7rem; text-transform: uppercase; }
        .pkg-price { font-family: 'Bricolage Grotesque'; font-size: 1.4rem; color: var(--navy); margin-top: 15px; }
        
        .btn-view {
            display: block;
            width: 100%;
            text-align: center;
            background: var(--navy);
            color: white;
            padding: 15px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 12px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <h1 style="font-family:'Bricolage Grotesque'; color: var(--navy); text-align: center;">All Curated Packages</h1>
        <p style="text-align: center; color: #64748b;">Premium travel experiences, manually verified for you.</p>

        <div class="grid">
            <?php foreach($packages as $p): ?>
            <div class="pkg-card">
                <div class="pkg-img">🌍</div>
                <div class="pkg-content">
                    <span class="pkg-tag">📍 <?php echo htmlspecialchars($p['location']); ?></span>
                    <h3 style="margin: 10px 0; font-family:'Bricolage Grotesque';"><?php echo htmlspecialchars($p['provider_name']); ?></h3>
                    <p style="font-size: 0.9rem; color: #64748b; line-height: 1.5;">
                        <?php echo substr(htmlspecialchars($p['description']), 0, 120); ?>...
                    </p>
                    <div class="pkg-price">Ksh <?php echo number_format($p['price_per_unit'], 2); ?></div>
                    <a href="viewpackages.php?id=<?php echo $p['id']; ?>" class="btn-view">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>