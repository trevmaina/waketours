<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$error = "";

// --- HANDLE STAFF REGISTRATION (Admins table) ---
if (isset($_POST['register_staff'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO admins (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $password]);
        $message = "New Staff Member '$username' added successfully!";
    } catch(PDOException $e) {
        $error = "Staff Registration failed: Email or Username already exists.";
    }
}

// --- HANDLE DELETIONS ---
if (isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manageusers.php?msg=user_deleted");
    exit();
}

if (isset($_GET['delete_staff'])) {
    $id = $_GET['delete_staff'];
    // Prevent deleting yourself
    if ($id == $_SESSION['admin_id']) {
        $error = "You cannot terminate your own active session.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: manageusers.php?msg=staff_deleted");
        exit();
    }
}

// Fetch Data
$staff = $pdo->query("SELECT id, username, email, created_at FROM admins ORDER BY created_at DESC")->fetchAll();
$users = $pdo->query("SELECT id, full_name, email, created_at FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Personnel Management | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.8rem; font-weight: 700; color: var(--super-charcoal); margin-bottom: 8px; text-transform: uppercase; }
        .form-control { width: 100%; padding: 14px; border: 2px solid #f1f5f9; border-radius: 12px; font-family: 'Lato'; background: #f8fafc; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 20px; background: #f8fafc; color: #64748b; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #eee; }
        td { padding: 20px; border-bottom: 1px solid #f1f5f9; font-size: 0.95rem; }

        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-initial { width: 35px; height: 35px; background: var(--super-plum); color: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem; }
        .client-initial { background: #e2e8f0; color: #475569; }
        
        .btn-delete { color: #fda4af; text-decoration: none; font-weight: 700; font-size: 0.8rem; transition: 0.2s; }
        .btn-delete:hover { color: #e11d48; text-decoration: underline; }
        
        .section-header { margin-top: 60px; margin-bottom: 25px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
    </style>
</head>
<body>

    <?php include 'includes/header.php'; ?>
    <aside id="sidebar"><?php include 'includes/sidebar.php'; ?></aside>

    <main id="content">
    <header style="margin-bottom: 30px;">
        <h2 style="font-family:'Bricolage Grotesque'; font-size: clamp(1.8rem, 5vw, 2.2rem); color: var(--super-charcoal); margin: 0;">Personnel Control</h2>
        <p style="color:#64748b; margin-top:5px; font-size: 0.9rem;">Manage administrative access and monitor registered clients.</p>
    </header>

    <?php if($message || $error): ?>
        <div style="margin-bottom: 25px;">
            <?php if($message) echo "<div style='background:#f0fdf4; color:#166534; padding:15px; border-radius:12px; border:1px solid #bbf7d0;'>$message</div>"; ?>
            <?php if($error) echo "<div style='background:#fff1f2; color:#e11d48; padding:15px; border-radius:12px; border:1px solid #ffe4e6;'>$error</div>"; ?>
        </div>
    <?php endif; ?>

    <div class="grid-layout" style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; align-items: start;">
        
        <div class="card" style="padding: 30px; border-bottom: 5px solid var(--super-plum);">
            <h3 style="font-family:'Bricolage Grotesque'; margin: 0 0 20px 0; color:var(--super-plum); font-size: 1.3rem;">Register Staff</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="trevmaina" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="staff@waketours.com" required>
                </div>
                <div class="form-group">
                    <label>Access Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••" required>
                </div>
                <button type="submit" name="register_staff" class="btn-primary" style="width: 100%; padding: 15px; border-radius: 12px; font-weight: 800; margin-top: 10px;">Grant Staff Access</button>
            </form>
        </div>

        <div style="display: flex; flex-direction: column; gap: 30px;">
            
            <div class="card" style="padding: 0; overflow: hidden;">
                <div style="padding: 20px; border-bottom: 1px solid #f1f5f9; background: #fafafa;">
                    <h3 style="margin:0; font-family:'Bricolage Grotesque'; font-size: 1.1rem;">Active Admin Staff</h3>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Admin Identity</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($staff as $s): ?>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <div class="user-initial" style="background:var(--super-plum); color:white;"><?php echo strtoupper(substr($s['username'], 0, 1)); ?></div>
                                        <div>
                                            <div style="font-weight: 700; color: var(--super-charcoal); font-size: 0.9rem;"><?php echo htmlspecialchars($s['username']); ?></div>
                                            <small style="color: #64748b;"><?php echo htmlspecialchars($s['email']); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><small style="color:#94a3b8;"><?php echo date('M d, Y', strtotime($s['created_at'])); ?></small></td>
                                <td>
                                    <?php if($s['id'] != $_SESSION['admin_id']): ?>
                                        <a href="?delete_staff=<?php echo $s['id']; ?>" class="btn-delete" onclick="return confirm('Revoke access?')">Terminate</a>
                                    <?php else: ?>
                                        <span style="font-size: 0.7rem; color: #94a3b8; font-weight: bold; text-transform: uppercase;">Current Session</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card" style="padding: 0; overflow: hidden;">
                <div style="padding: 20px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin:0; font-family:'Bricolage Grotesque'; font-size: 1.1rem;">Registered Clients</h3>
                    <span style="background: #f1f5f9; padding: 4px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 700;">Total: <?php echo count($users); ?></span>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Client Details</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <div class="user-initial" style="background:#e2e8f0; color:#475569;"><?php echo strtoupper(substr($user['full_name'], 0, 1)); ?></div>
                                        <div>
                                            <div style="font-weight: 700; color: var(--super-charcoal); font-size: 0.9rem;"><?php echo htmlspecialchars($user['full_name']); ?></div>
                                            <small style="color: #64748b;"><?php echo htmlspecialchars($user['email']); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><small style="color:#94a3b8;"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></small></td>
                                <td>
                                    <a href="?delete_user=<?php echo $user['id']; ?>" class="btn-delete" style="color:#f43f5e;" onclick="return confirm('Delete user account?')">Remove Account</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

    <script src="assets/js/admin.js"></script>
</body>
</html>