<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['customer_id'])) {
    header('Location: simple_login.php');
    exit();
}

$error = '';
$package = null;

// Get package details
if (isset($_GET['package_id'])) {
    $package_id = intval($_GET['package_id']);
    $package_query = "SELECT * FROM package WHERE package_id = ?";
    $stmt = mysqli_prepare($conn, $package_query);
    mysqli_stmt_bind_param($stmt, "i", $package_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $package = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

// Process booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $package) {
    $travel_date = $_POST['travel_date'];
    $booking_date = date('Y-m-d');
    
    if (empty($travel_date)) {
        $error = 'Travel date required';
    } elseif (strtotime($travel_date) < strtotime('today')) {
        $error = 'Travel date cannot be in the past';
    } else {
        $insert_query = "INSERT INTO booking (customer_id, package_id, booking_date, travel_date) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "iiss", $_SESSION['customer_id'], $package_id, $booking_date, $travel_date);
        
        if (mysqli_stmt_execute($stmt)) {
            header('Location: simple_dashboard.php');
            exit();
        } else {
            $error = 'Booking failed';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Package - Tour & Travel</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;padding:20px;display:flex;align-items:center;justify-content:center}
        .container{max-width:700px;width:100%;background:white;padding:40px;border-radius:20px;box-shadow:0 10px 40px rgba(0,0,0,0.2)}
        h2{color:#333;font-size:2em;margin-bottom:30px;text-align:center}
        .package-info{background:linear-gradient(135deg,#f8f9fa 0%,#ffffff 100%);padding:25px;border-radius:15px;margin-bottom:30px;border-left:5px solid #667eea}
        .package-info h3{color:#667eea;font-size:1.6em;margin-bottom:15px;font-weight:600}
        .info-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;margin-top:15px}
        .info-item{display:flex;flex-direction:column}
        .info-label{color:#666;font-size:0.85em;margin-bottom:5px;font-weight:500}
        .info-value{color:#333;font-size:1.1em;font-weight:600}
        .price-highlight{font-size:2em;color:#28a745;font-weight:bold}
        .form-group{margin-bottom:25px}
        .form-group label{display:block;margin-bottom:10px;color:#555;font-weight:600;font-size:1em}
        input[type="date"]{width:100%;padding:14px 16px;border:2px solid #e0e0e0;border-radius:10px;font-size:1em;transition:all 0.3s;background:#f8f9fa;font-family:inherit}
        input[type="date"]:focus{outline:none;border-color:#667eea;background:white;box-shadow:0 0 0 3px rgba(102,126,234,0.1)}
        button[type="submit"]{width:100%;padding:16px;background:linear-gradient(135deg,#28a745 0%,#20c997 100%);color:white;border:none;border-radius:10px;cursor:pointer;font-size:1.2em;font-weight:600;transition:all 0.3s;margin-top:10px;box-shadow:0 4px 15px rgba(40,167,69,0.3)}
        button[type="submit"]:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(40,167,69,0.4)}
        .error{background:#fee;color:#c33;padding:12px 16px;border-radius:8px;margin-bottom:20px;border-left:4px solid #c33;font-size:0.9em}
        .btn{display:inline-block;padding:12px 24px;background:#667eea;color:white;text-decoration:none;border-radius:10px;font-weight:600;transition:all 0.3s;text-align:center;margin-top:20px}
        .btn:hover{background:#764ba2;transform:translateY(-2px);box-shadow:0 4px 15px rgba(102,126,234,0.3)}
        .back-link{text-align:center;margin-top:25px}
        .not-found{text-align:center;padding:40px 20px;color:#666}
        .not-found-icon{font-size:4em;margin-bottom:20px;opacity:0.5}
        @media (max-width:480px){.container{padding:30px 20px}.info-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
    <div class="container">
        <h2>📅 Book Your Package</h2>
        
        <?php if ($package): ?>
            <div class="package-info">
                <h3><?php echo htmlspecialchars($package['package_name']); ?></h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">📍 Destination</span>
                        <span class="info-value"><?php echo htmlspecialchars($package['destination']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">⏱️ Duration</span>
                        <span class="info-value"><?php echo $package['duration']; ?> days</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">💰 Price</span>
                        <span class="info-value price-highlight">₹<?php echo number_format($package['price'], 2); ?></span>
                    </div>
                </div>
            </div>
            
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="travel_date">Select Travel Date</label>
                    <input type="date" id="travel_date" name="travel_date" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <button type="submit">✅ Confirm Booking</button>
            </form>
            
            <div class="back-link">
                <a href="simple_packages.php" class="btn">← Back to Packages</a>
            </div>
        <?php else: ?>
            <div class="not-found">
                <div class="not-found-icon">❌</div>
                <h3>Package not found</h3>
                <p>The package you're looking for doesn't exist or has been removed.</p>
                <a href="simple_packages.php" class="btn">Browse Packages</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
