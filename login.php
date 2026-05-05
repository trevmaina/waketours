<?php
session_start();
require_once 'db_connect.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email']; 
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        header("Location: useradmin/dashboard.php");
        exit();
    } else { 
        $error = "Invalid email or password."; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Back - Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="useradmin/assets/css/admin.css">
    
    <style> 
        body { 
            background: #0f172a; /* Deep Navy */
            display: flex;
            justify-content: center; 
            align-items: center; 
            min-height: 100vh;
            margin: 0;
            font-family: 'Lato', sans-serif;
        } 
        .auth-card { 
            background: white; 
            padding: 50px 40px;
            border-radius: 24px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            box-sizing: border-box;
        }
        h2 { 
            font-family: 'Bricolage Grotesque', sans-serif; 
            color: #0f172a; 
            margin: 0 0 10px 0;
            font-size: 2.2rem;
            letter-spacing: -1px;
        }
        p.subtitle {
            color: #64748b;
            font-size: 1rem;
            margin-bottom: 30px;
        }
        .input-group {
            text-align: left;
            margin-bottom: 15px;
        }
        .input-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        input { 
            width: 100%; 
            padding: 15px; 
            border: 2px solid #f1f5f9; 
            border-radius: 12px; 
            box-sizing: border-box;
            background: #f8fafc;
            font-size: 1rem;
            transition: 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #38bdf8;
            background: white;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
        }
        button { 
            width: 100%; 
            padding: 16px; 
            background: #0f172a; 
            color: white; 
            border: none; 
            border-radius: 12px; 
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer; 
            transition: 0.3s;
            margin-top: 10px;
        }
        button:hover {
            background: #38bdf8;
            transform: translateY(-2px);
        }
        .error-msg {
            background: #fff1f2;
            color: #e11d48;
            padding: 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            border: 1px solid #ffe4e6;
        }
        .register-link {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #f1f5f9;
            font-size: 0.95rem;
            color: #64748b;
        }
        .register-link a {
            color: #38bdf8;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>Welcome Back</h2>
        <p class="subtitle">Access your travel dashboard</p>
        
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="name@example.com" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit">LOGIN TO DASHBOARD</button>
        </form>

        <div class="register-link">
            New to Wake Tours? <a href="register.php">Create an account</a>
        </div>
    </div>
</body>
</html>