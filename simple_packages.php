<?php
session_start();
include 'includes/db_connect.php';
include 'includes/recommendations.php';

if (!isset($_SESSION['customer_id'])) {
    header('Location: simple_login.php');
    exit();
}

// Get recommended packages (for top section)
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

// Get all packages
$packages = mysqli_query($conn, "SELECT * FROM package ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Packages - Tour & Travel</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#f5f7fa 0%,#c3cfe2 100%);min-height:100vh;padding:20px}
        .container{max-width:1400px;margin:0 auto}
        .header{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white;padding:30px 40px;margin-bottom:30px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.2);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap}
        .header h1{font-size:2.2em;font-weight:600}
        .header-actions{display:flex;gap:15px;margin-top:15px}
        .btn{padding:12px 24px;background:white;color:#667eea;text-decoration:none;border-radius:25px;font-weight:600;transition:all 0.3s;display:inline-block;box-shadow:0 4px 15px rgba(0,0,0,0.1)}
        .btn:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,0.2);background:#f8f9fa}
        .btn-secondary{background:rgba(255,255,255,0.2);color:white;border:2px solid white}
        .btn-secondary:hover{background:white;color:#667eea}
        .btn-success{background:linear-gradient(135deg,#28a745 0%,#20c997 100%);color:white}
        .btn-success:hover{background:linear-gradient(135deg,#218838 0%,#1aa179 100%);color:white}
        .recommendations-section{background:linear-gradient(135deg,#fff3cd 0%,#ffeaa7 100%);padding:30px;border-radius:20px;margin-bottom:30px;box-shadow:0 5px 20px rgba(0,0,0,0.08);border:2px solid #ffc107}
        .recommendations-section h2{color:#333;font-size:1.8em;margin-bottom:20px;display:flex;align-items:center;gap:10px}
        .recommendation-badge{background:linear-gradient(135deg,#ff6b6b 0%,#ee5a6f 100%);color:white;padding:5px 12px;border-radius:20px;font-size:0.65em;font-weight:bold;margin-left:10px}
        .recommendations-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;margin-top:20px}
        .section{background:white;padding:30px;border-radius:20px;margin-bottom:30px;box-shadow:0 5px 20px rgba(0,0,0,0.08)}
        .section h2{color:#333;font-size:1.8em;margin-bottom:25px}
        .packages-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:25px}
        .package-card{background:white;padding:25px;border-radius:15px;box-shadow:0 5px 15px rgba(0,0,0,0.08);transition:all 0.3s;border:1px solid #f0f0f0;position:relative;overflow:hidden;display:flex;flex-direction:column}
        .package-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#667eea 0%,#764ba2 100%)}
        .package-card:hover{transform:translateY(-8px);box-shadow:0 10px 30px rgba(0,0,0,0.15)}
        .package-card h3{color:#333;font-size:1.4em;margin-bottom:15px;font-weight:600}
        .package-card .destination,.package-card .duration{color:#666;font-size:0.95em;margin:8px 0;display:flex;align-items:center;gap:8px}
        .package-card .duration{font-size:0.9em}
        .package-card .description{color:#555;font-size:0.9em;margin:15px 0;line-height:1.6;flex-grow:1;min-height:80px}
        .package-card .price{font-size:2em;color:#28a745;font-weight:bold;margin:15px 0}
        .package-card .btn{width:100%;text-align:center;margin-top:15px}
        .recommendation-card{background:white;padding:20px;border-radius:15px;box-shadow:0 3px 10px rgba(0,0,0,0.1);transition:all 0.3s;border:2px solid #ffc107}
        .recommendation-card:hover{transform:translateY(-5px);box-shadow:0 8px 20px rgba(0,0,0,0.15)}
        .recommendation-card h4{color:#667eea;font-size:1.2em;margin-bottom:12px;font-weight:600}
        .recommendation-card .price{font-size:1.8em;color:#28a745;font-weight:bold;margin:12px 0}
        .no-packages{text-align:center;padding:60px 20px;color:#666}
        .no-packages-icon{font-size:4em;margin-bottom:20px;opacity:0.5}
        @media (max-width:768px){.header{flex-direction:column;align-items:flex-start}.header-actions{width:100%;flex-direction:column}.btn{width:100%;text-align:center}.packages-grid,.recommendations-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>🌍 Tour Packages</h1>
                <p>Discover amazing destinations around the world</p>
            </div>
            <div class="header-actions">
                <a href="simple_dashboard.php" class="btn btn-secondary">Dashboard</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>

        <!-- Recommended Packages Section -->
        <?php if (!empty($recommended_packages)): ?>
            <div class="recommendations-section">
                <h2>
                    ⭐ Recommended For You
                    <span class="recommendation-badge">Top Picks</span>
                </h2>
                <div class="recommendations-grid">
                    <?php foreach ($recommended_packages as $package): ?>
                        <div class="recommendation-card">
                            <h4><?php echo htmlspecialchars($package['package_name']); ?></h4>
                            <p class="destination"><strong>📍</strong> <?php echo htmlspecialchars($package['destination']); ?></p>
                            <p class="duration"><strong>⏱️</strong> <?php echo $package['duration']; ?> days</p>
                            <p class="price">₹<?php echo number_format($package['price'], 2); ?></p>
                            <a href="simple_booking.php?package_id=<?php echo $package['package_id']; ?>" class="btn btn-success">Book Now</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="section">
            <h2>📦 All Packages</h2>
            
            <?php if (mysqli_num_rows($packages) > 0): ?>
                <div class="packages-grid">
                    <?php while ($package = mysqli_fetch_assoc($packages)): ?>
                        <div class="package-card">
                            <h3><?php echo htmlspecialchars($package['package_name']); ?></h3>
                            <p class="destination"><strong>📍</strong> <?php echo htmlspecialchars($package['destination']); ?></p>
                            <p class="duration"><strong>⏱️</strong> <?php echo $package['duration']; ?> days</p>
                            <p class="description"><?php echo htmlspecialchars($package['description']); ?></p>
                            <p class="price">₹<?php echo number_format($package['price'], 2); ?></p>
                            <a href="simple_booking.php?package_id=<?php echo $package['package_id']; ?>" class="btn btn-success">Book Now</a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-packages">
                    <div class="no-packages-icon">📦</div>
                    <h3>No packages available</h3>
                    <p>Check back later for new travel packages!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
