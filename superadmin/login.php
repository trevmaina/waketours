<?php
session_start();
require_once '../db_connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query the specific 'admins' table
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_user'] = $admin['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Access Denied: Invalid Admin Credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Access | Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        body { 
            height: 100vh; display: flex; align-items: center; justify-content: center; 
            background: var(--super-charcoal); 
        }
        .login-card {
            background: white; padding: 50px; border-radius: 30px;
            width: 100%; max-width: 420px; text-align: center;
            border-top: 10px solid var(--super-plum);
        }
        input {
            width: 100%; padding: 15px; margin: 10px 0;
            border: 2px solid #eee; border-radius: 12px; font-family: 'Lato';
        }
        input:focus { border-color: var(--super-plum); outline: none; }
        .btn-staff {
            width: 100%; padding: 15px; background: var(--super-plum); color: white;
            border: none; border-radius: 12px; font-weight: bold;
            font-family: 'Bricolage Grotesque'; cursor: pointer; margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2 style="font-family:'Bricolage Grotesque'; color:var(--super-charcoal); margin:0;">WAKE TOURS</h2>
        <p style="color:var(--super-plum); font-weight:700; font-size: 0.8rem; letter-spacing: 2px; margin-top:5px;">SUPER ADMIN PORTAL</p>
        
        <?php if($error): ?>
            <p style="color:white; background:var(--super-plum); padding:10px; border-radius:8px; font-size:0.8rem; margin-top:20px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" style="margin-top: 30px;">
            <input type="email" name="email" placeholder="Staff Email" required>
            <input type="password" name="password" placeholder="Secure Password" required>
            <button type="submit" class="btn-staff">AUTHENTICATE ACCESS</button>
        </form>
    </div>
</body>
</html>