<?php
session_start();
include 'includes/db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Email and password required';
    } else {
        $query = "SELECT customer_id, name, email, password FROM customer WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['customer_id'] = $row['customer_id'];
                $_SESSION['customer_name'] = $row['name'];
                $_SESSION['user_type'] = 'customer';
                header('Location: simple_dashboard.php');
                exit();
            } else {
                $error = 'Invalid credentials';
            }
        } else {
            $error = 'Invalid credentials';
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tour & Travel</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .container{max-width:450px;width:100%;background:white;padding:40px;border-radius:20px;box-shadow:0 10px 40px rgba(0,0,0,0.2)}
        .logo{text-align:center;margin-bottom:30px}
        .logo h1{font-size:2.5em;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:10px}
        .logo p{color:#666;font-size:0.9em}
        h2{color:#333;margin-bottom:25px;font-size:1.8em;text-align:center}
        .form-group{margin-bottom:20px}
        .form-group label{display:block;margin-bottom:8px;color:#555;font-weight:500;font-size:0.9em}
        input[type="email"],input[type="password"]{width:100%;padding:14px 16px;border:2px solid #e0e0e0;border-radius:10px;font-size:1em;transition:all 0.3s;background:#f8f9fa}
        input[type="email"]:focus,input[type="password"]:focus{outline:none;border-color:#667eea;background:white;box-shadow:0 0 0 3px rgba(102,126,234,0.1)}
        button[type="submit"]{width:100%;padding:14px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;border:none;border-radius:10px;cursor:pointer;font-size:1.1em;font-weight:600;transition:all 0.3s;margin-top:10px;box-shadow:0 4px 15px rgba(102,126,234,0.3)}
        button[type="submit"]:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(102,126,234,0.4)}
        .error{background:#fee;color:#c33;padding:12px 16px;border-radius:8px;margin-bottom:20px;border-left:4px solid #c33;font-size:0.9em}
        .links{text-align:center;margin-top:25px;padding-top:25px;border-top:1px solid #e0e0e0}
        .links a{color:#667eea;text-decoration:none;font-weight:500;transition:all 0.3s;display:inline-block;margin:0 10px}
        .links a:hover{color:#764ba2;text-decoration:underline}
        .back-link{text-align:center;margin-top:20px}
        .back-link a{color:#666;text-decoration:none;font-size:0.9em;transition:all 0.3s}
        .back-link a:hover{color:#667eea}
        @media (max-width:480px){.container{padding:30px 20px}.logo h1{font-size:2em}}
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>✈️ Tour & Travel</h1>
            <p>Welcome back!</p>
        </div>
        
        <h2>Login</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="links">
            <a href="simple_register.php">Create Account</a>
            <span style="color: #ccc;">|</span>
            <a href="simple_admin.php">Admin Login</a>
        </div>
        
        <div class="back-link">
            <a href="simple_index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>
