<?php
// Fetch notifications for the header on every page
$user_id = $_SESSION['user_id'];
$notif_stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$notif_stmt->execute([$user_id]);
$notifications = $notif_stmt->fetchAll();

$unread_count = 0;
foreach($notifications as $n) { if($n['is_read'] == 0) $unread_count++; }
?>
<header class="admin-header">
    <div class="header-left" style="display:flex; align-items:center; gap:15px;">
        <button id="sidebarCollapse" class="menu-btn" style="background:none; border:none; font-size:1.5rem; cursor:pointer; color:var(--dark-blue);">
            ☰
        </button>
        <div class="admin-logo" style="font-family:'Bricolage Grotesque'; font-weight:800; color:var(--dark-blue); font-size:1.2rem;">
            WAKE <span style="color:var(--orange)">TOURS</span>
        </div>
    </div>
    
    <div class="header-right" style="display:flex; align-items:center; gap:20px;">
        <div style="position:relative;">
            <button onclick="toggleNotifPane()" style="background:none; border:none; font-size:1.3rem; cursor:pointer; padding:5px; display:flex; align-items:center;">
                🔔 
                <?php if($unread_count > 0): ?>
                    <span id="notif-dot" style="position:absolute; top:2px; right:2px; width:10px; height:10px; background:#fab95b; border-radius:50%; border:2px solid white;"></span>
                <?php endif; ?>
            </button>

            <div id="notif-pane" style="display:none; position:absolute; right:0; top:45px; width:320px; background:white; box-shadow:0 15px 35px rgba(0,0,0,0.1); border-radius:15px; z-index:2000; border:1px solid #f1f5f9; overflow:hidden;">
                <div style="padding:15px 20px; background:#f8fafc; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-family:'Bricolage Grotesque'; font-weight:800; font-size:0.9rem;">Notifications</span>
                    <div style="display:flex; align-items:center; gap:10px;">
            <?php if($unread_count > 0): ?>
                <a href="notif_handler.php?action=read_all" style="font-size:0.65rem; color:#38bdf8; text-decoration:none; font-weight:700; text-transform:uppercase; letter-spacing:0.5px;">Mark all as read</a>
            <?php endif; ?>
            <button onclick="toggleNotifPane()" style="border:none; background:none; cursor:pointer; font-size:1.2rem; color:#94a3b8; padding:0;">&times;</button>
        </div>
                    <button onclick="toggleNotifPane()" style="border:none; background:none; cursor:pointer; font-size:1.2rem; color:#94a3b8;">&times;</button>
                </div>
                
                <div style="max-height:350px; overflow-y:auto;">
                    <?php if(count($notifications) > 0): ?>
                        <?php foreach($notifications as $n): ?>
                            <div style="padding:15px 20px; border-bottom:1px solid #f1f5f9; position:relative; background: <?php echo $n['is_read'] ? 'transparent' : '#f0f9ff'; ?>;">
                                <div style="display:flex; justify-content:space-between; align-items:start; gap:10px;">
                                    <a href="notif_handler.php?action=read&id=<?php echo $n['id']; ?>" style="text-decoration:none; color:inherit; flex:1;">
                                        <strong style="font-size:0.85rem; color:#0f172a; display:block;"><?php echo htmlspecialchars($n['title']); ?></strong>
                                        <p style="margin:4px 0 0 0; font-size:0.8rem; color:#64748b; line-height:1.4;"><?php echo htmlspecialchars($n['message']); ?></p>
                                        <small style="color:#cbd5e1; font-size:0.7rem;"><?php echo date('M d, h:i A', strtotime($n['created_at'])); ?></small>
                                    </a>
                                    <a href="notif_handler.php?action=delete&id=<?php echo $n['id']; ?>" style="color:#cbd5e1; text-decoration:none; font-size:1.2rem;" title="Delete">&times;</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="padding:40px 20px; text-align:center; color:#94a3b8;">
                            <p style="font-size:0.85rem; margin:0;">Your inbox is empty.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="user-info" style="display:flex; align-items:center; gap:12px;">
            <div class="user-avatar" style="width:35px; height:35px; background:var(--action-blue); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:bold;">
                <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
            </div>
        </div>
    </div>
</header>

<script>
function toggleNotifPane() {
    const pane = document.getElementById('notif-pane');
    pane.style.display = (pane.style.display === 'none') ? 'block' : 'none';
}
// Close pane if clicking outside
document.addEventListener('click', function(event) {
    const pane = document.getElementById('notif-pane');
    const bell = pane.previousElementSibling;
    if (!pane.contains(event.target) && !bell.contains(event.target)) {
        pane.style.display = 'none';
    }
});
</script>