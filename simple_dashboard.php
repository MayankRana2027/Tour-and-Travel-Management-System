<?php
session_start();
include 'includes/db_connect.php';
include 'includes/recommendations.php';

if (!isset($_SESSION['customer_id'])) {
    header('Location: simple_login.php');
    exit();
}

// Get customer's bookings
$bookings_query = "SELECT b.*, p.package_name, p.destination, p.price FROM booking b JOIN package p ON b.package_id = p.package_id WHERE b.customer_id = ? ORDER BY b.created_at DESC";
$stmt = mysqli_prepare($conn, $bookings_query);
mysqli_stmt_bind_param($stmt, "i", $_SESSION['customer_id']);
mysqli_stmt_execute($stmt);
$bookings_result = mysqli_stmt_get_result($stmt);
$bookings = [];
while ($row = mysqli_fetch_assoc($bookings_result)) {
    $bookings[] = $row;
}
mysqli_stmt_close($stmt);

// Get recommended packages
$recommended_packages = [];
try {
    $recommended_packages = getRecommendedPackages($conn, $_SESSION['customer_id'], 10);
} catch (Exception $e) {
    // If recommendations fail, get recent packages as fallback (excluding booked ones)
    $booked_ids = [];
    $booked_query = "SELECT DISTINCT package_id FROM booking WHERE customer_id = ? AND status != 'Cancelled'";
    $stmt = mysqli_prepare($conn, $booked_query);
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['customer_id']);
    mysqli_stmt_execute($stmt);
    $booked_result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($booked_result)) {
        $booked_ids[] = $row['package_id'];
    }
    mysqli_stmt_close($stmt);
    
    if (!empty($booked_ids)) {
        $booked_ids_str = implode(',', array_map('intval', $booked_ids));
        $fallback_query = "SELECT * FROM package WHERE package_id NOT IN ($booked_ids_str) ORDER BY created_at DESC LIMIT 10";
    } else {
        $fallback_query = "SELECT * FROM package ORDER BY created_at DESC LIMIT 10";
    }
    $fallback_result = mysqli_query($conn, $fallback_query);
    if ($fallback_result) {
        while ($row = mysqli_fetch_assoc($fallback_result)) {
            $recommended_packages[] = $row;
        }
    }
}
$has_bookings = !empty($bookings);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Tour & Travel</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#f5f7fa 0%,#c3cfe2 100%);min-height:100vh;padding:20px}
        .container{max-width:1400px;margin:0 auto}
        .header{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;padding:30px 40px;margin-bottom:30px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.2);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap}
        .header h1{font-size:2.2em;margin-bottom:5px;font-weight:600}
        .header p{opacity:0.9;font-size:1em}
        .header-actions{display:flex;gap:15px;margin-top:15px}
        .btn{padding:12px 24px;background:white;color:#667eea;text-decoration:none;border-radius:25px;font-weight:600;transition:all 0.3s;display:inline-block;box-shadow:0 4px 15px rgba(0,0,0,0.1)}
        .btn:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,0.2);background:#f8f9fa}
        .btn-secondary{background:rgba(255,255,255,0.2);color:white;border:2px solid white}
        .btn-secondary:hover{background:white;color:#667eea}
        .btn-success{background:linear-gradient(135deg,#28a745 0%,#20c997 100%);color:white}
        .btn-success:hover{background:linear-gradient(135deg,#218838 0%,#1aa179 100%);color:white}
        .section{background:white;padding:30px;border-radius:20px;margin-bottom:30px;box-shadow:0 5px 20px rgba(0,0,0,0.08)}
        .section-title{color:#333;font-size:1.8em;margin-bottom:25px;display:flex;align-items:center;gap:10px}
        .recommendation-badge{background:linear-gradient(135deg,#ffc107 0%,#ff9800 100%);color:#000;padding:5px 12px;border-radius:20px;font-size:0.65em;font-weight:bold;margin-left:10px}
        .bookings-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(350px,1fr));gap:20px}
        .booking-card{background:linear-gradient(135deg,#f8f9fa 0%,#ffffff 100%);padding:25px;border-radius:15px;border-left:5px solid #667eea;transition:all 0.3s;box-shadow:0 3px 10px rgba(0,0,0,0.05)}
        .booking-card:hover{transform:translateY(-5px);box-shadow:0 8px 25px rgba(0,0,0,0.15)}
        .booking-card h3{color:#667eea;font-size:1.4em;margin-bottom:15px;font-weight:600}
        .booking-info{display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-top:15px}
        .info-item{display:flex;flex-direction:column}
        .info-label{color:#666;font-size:0.85em;margin-bottom:5px;font-weight:500}
        .info-value{color:#333;font-size:1.1em;font-weight:600}
        .status-badge{display:inline-block;padding:5px 12px;border-radius:20px;font-size:0.85em;font-weight:600;margin-top:5px}
        .status-pending{background:#fff3cd;color:#856404}
        .status-confirmed{background:#d4edda;color:#155724}
        .status-cancelled{background:#f8d7da;color:#721c24}
        .no-bookings{text-align:center;padding:60px 20px;color:#666}
        .no-bookings-icon{font-size:4em;margin-bottom:20px;opacity:0.5}
        .no-bookings h3{font-size:1.8em;margin-bottom:10px;color:#333}
        .no-bookings p{font-size:1.1em;margin-bottom:25px}
        .recommendations-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:25px;margin-top:20px}
        .package-card{background:white;padding:25px;border-radius:15px;box-shadow:0 5px 15px rgba(0,0,0,0.08);transition:all 0.3s;border:1px solid #f0f0f0;position:relative;overflow:hidden}
        .package-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#667eea 0%,#764ba2 100%)}
        .package-card:hover{transform:translateY(-8px);box-shadow:0 10px 30px rgba(0,0,0,0.15)}
        .package-card h3{color:#333;font-size:1.3em;margin-bottom:15px;font-weight:600}
        .package-card .destination,.package-card .duration{color:#666;font-size:0.95em;margin:8px 0;display:flex;align-items:center;gap:8px}
        .package-card .duration{font-size:0.9em}
        .package-card .description{color:#555;font-size:0.9em;margin:15px 0;line-height:1.6;min-height:60px}
        .package-card .price{font-size:2em;color:#28a745;font-weight:bold;margin:15px 0}
        .package-card .btn{width:100%;text-align:center;margin-top:15px}
        @media (max-width:768px){.header{flex-direction:column;align-items:flex-start}.header-actions{width:100%;flex-direction:column}.btn{width:100%;text-align:center}.bookings-grid,.recommendations-grid{grid-template-columns:1fr}.booking-info{grid-template-columns:1fr}}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['customer_name']); ?>! 👋</h1>
                <p>Manage your bookings and discover new adventures</p>
            </div>
            <div class="header-actions">
                <a href="simple_packages.php" class="btn">Browse Packages</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">📋 My Bookings</h2>
            <?php if ($has_bookings): ?>
                <div class="bookings-grid">
                    <?php foreach ($bookings as $booking): ?>
                        <div class="booking-card">
                            <h3><?php echo htmlspecialchars($booking['package_name']); ?></h3>
                            <div class="booking-info">
                                <div class="info-item">
                                    <span class="info-label">📍 Destination</span>
                                    <span class="info-value"><?php echo htmlspecialchars($booking['destination']); ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">📅 Travel Date</span>
                                    <span class="info-value"><?php echo date('M d, Y', strtotime($booking['travel_date'])); ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">💰 Price</span>
                                    <span class="info-value">₹<?php echo number_format($booking['price'], 2); ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Status</span>
                                    <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                                        <?php echo htmlspecialchars($booking['status']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-bookings">
                    <div class="no-bookings-icon">✈️</div>
                    <h3>No bookings yet</h3>
                    <p>Start your travel journey by booking an amazing package!</p>
                    <a href="simple_packages.php" class="btn btn-success">Browse Packages</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recommendations Section -->
        <div class="section">
            <h2 class="section-title">
                <?php 
                if ($has_bookings) {
                    echo '⭐ Recommended For You';
                } else {
                    echo '🌟 Popular Packages';
                }
                ?>
                <span class="recommendation-badge">Based on your preferences</span>
            </h2>
            
            <?php if (!empty($recommended_packages)): ?>
                <div class="recommendations-grid">
                    <?php foreach ($recommended_packages as $package): ?>
                        <div class="package-card">
                            <h3><?php echo htmlspecialchars($package['package_name']); ?></h3>
                            <p class="destination"><strong>📍</strong> <?php echo htmlspecialchars($package['destination']); ?></p>
                            <p class="duration"><strong>⏱️</strong> <?php echo $package['duration']; ?> days</p>
                            <p class="description"><?php echo htmlspecialchars(substr($package['description'], 0, 100)); ?>...</p>
                            <p class="price">₹<?php echo number_format($package['price'], 2); ?></p>
                            <a href="simple_booking.php?package_id=<?php echo $package['package_id']; ?>" class="btn btn-success">Book Now</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #666; padding: 40px;">No recommendations available at the moment. <a href="simple_packages.php" style="color: #667eea; text-decoration: none; font-weight: 600;">Browse all packages</a></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
