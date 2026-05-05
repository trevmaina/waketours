<?php
require_once 'db_connect.php';

$locations = $pdo->query("SELECT DISTINCT location FROM services ORDER BY location ASC")->fetchAll(PDO::FETCH_COLUMN);
$types = $pdo->query("SELECT DISTINCT service_type FROM services ORDER BY service_type ASC")->fetchAll(PDO::FETCH_COLUMN);

// Handle the Search Logic
$results = [];
$search_performed = false;

if (isset($_GET['search'])) {
    $search_performed = true;
    $dest = $_GET['dest'] ?? '';
    $type = $_GET['type'] ?? '';
    $budget = $_GET['budget'] ?? 9999999;

    $query = "SELECT * FROM services WHERE price_per_unit <= ?";
    $params = [$budget];

    if ($dest) { $query .= " AND location = ?"; $params[] = $dest; }
    if ($type) { $query .= " AND service_type = ?"; $params[] = $type; }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wake Tours - Your Gateway</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .search-results { padding: 80px 5%; background: #f8fafc; }
        .result-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .preview-card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-more { display: block; text-align: center; background: #0f172a; color: white; padding: 12px; border-radius: 10px; text-decoration: none; margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <section class="hero">
        <div class="hero-content">
            <h1>Explore the World <br>With Confidence.</h1>
            <p>Your journey, planned perfectly and budgeted wisely.</p>
        </div>

        <form action="#results" method="GET" class="search-bar">
            <input type="hidden" name="search" value="1">
            <div class="search-item">
                <label>Destination</label>
                <select name="dest">
                    <option value="">Anywhere</option>
                    <?php foreach($locations as $loc): ?>
                        <option value="<?php echo $loc; ?>"><?php echo $loc; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="search-item">
                <label>Trip Type</label>
                <select name="type">
                    <option value="">All Types</option>
                    <?php foreach($types as $t): ?>
                        <option value="<?php echo $t; ?>"><?php echo ucfirst($t); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="search-item">
                <label>Max Budget</label>
                <input type="number" name="budget" placeholder="Ksh">
            </div>
            <button type="submit" class="search-btn">Search</button>
        </form>
    </section>

    <?php if($search_performed): ?>
    <section id="results" class="search-results">
        <h2 style="font-family:'Bricolage Grotesque'; margin-bottom: 40px;">Available Packages</h2>
        <?php if($results): ?>
            <div class="result-grid">
    <?php foreach($results as $r): ?>
        <div class="preview-card" style="border-bottom: 5px solid var(--orange);">
            <span style="color:var(--sky-blue); font-weight:800; font-size:0.7rem; text-transform: uppercase;">
                📍 <?php echo htmlspecialchars($r['location']); ?>
            </span>
            <h3 style="margin: 10px 0; font-family:'Bricolage Grotesque'; color: var(--navy);">
                <?php echo htmlspecialchars($r['provider_name']); ?>
            </h3>
            <p style="color:#64748b; font-size:0.9rem; line-height: 1.4;">
                <?php echo substr(htmlspecialchars($r['description']), 0, 80); ?>...
            </p>
            <div style="font-weight: 800; font-size: 1.3rem; margin-top: 15px; color: var(--navy);">
                Ksh <?php echo number_format($r['price_per_unit'], 2); ?>
            </div>
            <a href="viewpackages.php?id=<?php echo $r['id']; ?>" class="btn-more" style="background: var(--navy); color: white; padding: 12px; border-radius: 10px; display: block; text-align: center; text-decoration: none; margin-top: 15px; font-weight: bold;">
                Explore Package
            </a>
        </div>
    <?php endforeach; ?>
</div>
        <?php else: ?>
            <p>No results found for your criteria. <a href="index.php">Clear filters</a></p>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>

    <div id="chatbot-wrapper">
    <button id="chatbot-toggle" onclick="toggleChat()">
        <span>💬</span>
    </button>

    <div id="chat-window">
        <div class="chat-header">
            <strong>Wake Assistant</strong>
            <button onclick="toggleChat()">&times;</button>
        </div>
        <div class="chat-messages" id="chat-box">
            <div class="msg bot">Hello! How can I help you plan your journey today?</div>
        </div>
        <div class="chat-prompts">
            <button onclick="handlePrompt('How do I set a budget?')">💰 How do I set a budget?</button>
            <button onclick="handlePrompt('Are the hotels verified?')">🏨 Are hotels verified?</button>
            <button onclick="handlePrompt('How do I book a trip?')">✈️ How do I book a trip?</button>
            <button onclick="handlePrompt('Can I pay with M-Pesa?')">📱 Can I pay with M-Pesa?</button>
        </div>
    </div>
</div>
</body>
</html>