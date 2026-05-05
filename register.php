<?php
require_once 'db_connect.php';
$message = "";
$is_error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$full_name, $email, $password]);
        $message = "Account created successfully! <a href='login.php' style='color:#0f172a; text-decoration:underline;'>Login here</a>";
    } catch(PDOException $e) { 
        $message = "Error: That email is already registered."; 
        $is_error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Wake Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="useradmin/assets/css/admin.css">
    
    <style> 
        body { 
            background: #0f172a; 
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
            max-width: 420px;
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
        .subtitle { color: #64748b; margin-bottom: 30px; }
        .input-group { text-align: left; margin-bottom: 15px; }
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
        }
        button { 
            width: 100%; 
            padding: 16px; 
            background: #38bdf8; 
            color: #0f172a; 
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
            background: #0f172a;
            color: white;
            transform: translateY(-2px);
        }
        .msg {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 0.9rem;
            border: 1px solid;
        }
        .msg-success { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .msg-error { background: #fff1f2; color: #e11d48; border-color: #ffe4e6; }
        .login-link {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #f1f5f9;
            font-size: 0.95rem;
            color: #64748b;
        }
        .login-link a { color: #38bdf8; text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>Join Wake Tours</h2>
        <p class="subtitle">Start your next adventure today</p>
        
        <?php if($message): ?>
            <div class="msg <?php echo $is_error ? 'msg-error' : 'msg-success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="full_name" placeholder="John Doe" required>
            </div>
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="john@example.com" required>
            </div>
            <div class="input-group">
                <label>Create Password</label>
                <input type="password" name="password" placeholder="Minimum 8 characters" required>
            </div>
            <button type="submit">CREATE ACCOUNT</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>