<?php
session_start();
include 'includes/db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Name, email and password required';
    } else {
        // Check if email exists
        $check_query = "SELECT customer_id FROM customer WHERE email = ?";
        $stmt = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $error = 'Email already exists';
        } else {
            // Insert new customer
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_query = "INSERT INTO customer (name, email, phone, password) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $insert_query);
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $hashed_password);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Registration successful! <a href="simple_login.php">Login here</a>';
            } else {
                $error = 'Registration failed';
            }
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
    <title>Register - Tour & Travel</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .container{max-width:500px;width:100%;background:white;padding:40px;border-radius:20px;box-shadow:0 10px 40px rgba(0,0,0,0.2)}
        .logo{text-align:center;margin-bottom:30px}
        .logo h1{font-size:2.5em;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:10px}
        .logo p{color:#666;font-size:0.9em}
        h2{color:#333;margin-bottom:25px;font-size:1.8em;text-align:center}
        .form-group{margin-bottom:20px}
        .form-group label{display:block;margin-bottom:8px;color:#555;font-weight:500;font-size:0.9em}
        input[type="text"],input[type="email"],input[type="password"]{width:100%;padding:14px 16px;border:2px solid #e0e0e0;border-radius:10px;font-size:1em;transition:all 0.3s;background:#f8f9fa}
        input[type="text"]:focus,input[type="email"]:focus,input[type="password"]:focus{outline:none;border-color:#667eea;background:white;box-shadow:0 0 0 3px rgba(102,126,234,0.1)}
        button[type="submit"]{width:100%;padding:14px;background:linear-gradient(135deg,#28a745 0%,#20c997 100%);color:white;border:none;border-radius:10px;cursor:pointer;font-size:1.1em;font-weight:600;transition:all 0.3s;margin-top:10px;box-shadow:0 4px 15px rgba(40,167,69,0.3)}
        button[type="submit"]:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(40,167,69,0.4)}
        .error{background:#fee;color:#c33;padding:12px 16px;border-radius:8px;margin-bottom:20px;border-left:4px solid #c33;font-size:0.9em}
        .success{background:#efe;color:#3c3;padding:12px 16px;border-radius:8px;margin-bottom:20px;border-left:4px solid #3c3;font-size:0.9em}
        .success a{color:#28a745;font-weight:600;text-decoration:none}
        .success a:hover{text-decoration:underline}
        .links{text-align:center;margin-top:25px;padding-top:25px;border-top:1px solid #e0e0e0}
        .links a{color:#667eea;text-decoration:none;font-weight:500;transition:all 0.3s}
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
            <p>Join us today!</p>
        </div>
        
        <h2>Create Account</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number <span style="color: #999; font-weight: normal;">(optional)</span></label>
                <input type="text" id="phone" name="phone" placeholder="Enter your phone number">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Create a password" required>
            </div>
            
            <button type="submit">Create Account</button>
        </form>
        
        <div class="links">
            <a href="simple_login.php">Already have an account? Login here</a>
        </div>
        
        <div class="back-link">
            <a href="simple_index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>
