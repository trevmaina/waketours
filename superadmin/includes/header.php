<header class="admin-header">
    <div class="header-left" style="display:flex; align-items:center; gap:25px;">
        <button id="sidebarCollapse" class="menu-btn" style="background:none; border:none; font-size:1.6rem; cursor:pointer; color:var(--super-charcoal);">
            ☰
        </button>
        <div class="admin-logo" style="font-family:'Bricolage Grotesque'; font-size:1.4rem; color:var(--super-charcoal); font-weight:800; letter-spacing:-1px;">
            WAKE <span style="color:var(--super-plum)">STAFF</span>
        </div>
    </div>
    
    <div class="header-right" style="display:flex; align-items:center; gap:20px;">
        <div style="text-align: right; line-height: 1.2;">
            <small style="display:block; color:#94a3b8; text-transform:uppercase; font-size:0.65rem; font-weight:700; letter-spacing:1px;">Management Access</small>
            <span style="font-size:0.9rem; font-weight:700; color:var(--super-charcoal);"><?php echo $_SESSION['admin_user']; ?></span>
        </div>
        <div class="user-avatar" style="width:42px; height:42px; background:var(--super-plum); color:white; border-radius:12px; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:1.2rem; box-shadow: 0 4px 10px rgba(133, 57, 83, 0.3);">
            <?php echo strtoupper(substr($_SESSION['admin_user'], 0, 1)); ?>
        </div>
    </div>
</header>