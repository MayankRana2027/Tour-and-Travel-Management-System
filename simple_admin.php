<?php
session_start();
include 'includes/db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'Username and password required';
    } else {
        $query = "SELECT admin_id, username, password FROM admin WHERE username = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['admin_id'] = $row['admin_id'];
                $_SESSION['admin_username'] = $row['username'];
                $_SESSION['user_type'] = 'admin';
                header('Location: simple_admin_dashboard.php');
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

// Check if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: simple_admin_dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Tour & Travel</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#dc3545 0%,#c82333 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .container{max-width:450px;width:100%;background:white;padding:40px;border-radius:20px;box-shadow:0 10px 40px rgba(0,0,0,0.3)}
        .logo{text-align:center;margin-bottom:30px}
        .logo h1{font-size:2.5em;background:linear-gradient(135deg,#dc3545 0%,#c82333 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:10px}
        .logo p{color:#666;font-size:0.9em}
        .admin-badge{display:inline-block;background:linear-gradient(135deg,#dc3545 0%,#c82333 100%);color:white;padding:5px 15px;border-radius:20px;font-size:0.75em;font-weight:bold;margin-top:5px}
        h2{color:#333;margin-bottom:25px;font-size:1.8em;text-align:center}
        .form-group{margin-bottom:20px}
        .form-group label{display:block;margin-bottom:8px;color:#555;font-weight:500;font-size:0.9em}
        input[type="text"],input[type="password"]{width:100%;padding:14px 16px;border:2px solid #e0e0e0;border-radius:10px;font-size:1em;transition:all 0.3s;background:#f8f9fa}
        input[type="text"]:focus,input[type="password"]:focus{outline:none;border-color:#dc3545;background:white;box-shadow:0 0 0 3px rgba(220,53,69,0.1)}
        button[type="submit"]{width:100%;padding:14px;background:linear-gradient(135deg,#dc3545 0%,#c82333 100%);color:white;border:none;border-radius:10px;cursor:pointer;font-size:1.1em;font-weight:600;transition:all 0.3s;margin-top:10px;box-shadow:0 4px 15px rgba(220,53,69,0.3)}
        button[type="submit"]:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(220,53,69,0.4)}
        .error{background:#fee;color:#c33;padding:12px 16px;border-radius:8px;margin-bottom:20px;border-left:4px solid #c33;font-size:0.9em}
        .links{text-align:center;margin-top:25px;padding-top:25px;border-top:1px solid #e0e0e0}
        .links a{color:#dc3545;text-decoration:none;font-weight:500;transition:all 0.3s}
        .links a:hover{color:#c82333;text-decoration:underline}
        .back-link{text-align:center;margin-top:20px}
        .back-link a{color:#666;text-decoration:none;font-size:0.9em;transition:all 0.3s}
        .back-link a:hover{color:#dc3545}
        @media (max-width:480px){.container{padding:30px 20px}.logo h1{font-size:2em}}
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>🔐 Admin Panel</h1>
            <p>Tour & Travel Management</p>
            <span class="admin-badge">ADMIN ACCESS</span>
        </div>
        
        <h2>Admin Login</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter admin username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter admin password" required>
            </div>
            
            <button type="submit">Login as Admin</button>
        </form>
        
        <div class="links">
            <a href="simple_login.php">Customer Login</a>
        </div>
        
        <div class="back-link">
            <a href="simple_index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>
