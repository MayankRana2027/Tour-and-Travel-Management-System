<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: simple_admin.php');
    exit();
}

$message = '';
$message_type = '';

// Handle booking deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_booking'])) {
    $booking_id = intval($_POST['booking_id']);
    
    // Delete the booking
    $delete_query = "DELETE FROM booking WHERE booking_id = ?";
    $stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = 'Booking deleted successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error deleting booking. Please try again.';
        $message_type = 'error';
    }
    mysqli_stmt_close($stmt);
}

// Handle booking cancellation (change status to Cancelled)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_booking'])) {
    $booking_id = intval($_POST['booking_id']);
    
    // Update booking status to Cancelled
    $cancel_query = "UPDATE booking SET status = 'Cancelled' WHERE booking_id = ?";
    $stmt = mysqli_prepare($conn, $cancel_query);
    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = 'Booking cancelled successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error cancelling booking. Please try again.';
        $message_type = 'error';
    }
    mysqli_stmt_close($stmt);
}

// Get statistics
$stats = [];
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM customer");
$stats['customers'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM package");
$stats['packages'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM booking");
$stats['bookings'] = mysqli_fetch_assoc($result)['count'];

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM booking WHERE status = 'Cancelled'");
$stats['cancelled'] = mysqli_fetch_assoc($result)['count'];

// Get all bookings
$all_bookings = mysqli_query($conn, "
    SELECT b.*, c.name as customer_name, c.email as customer_email, p.package_name, p.destination, p.price
    FROM booking b 
    JOIN customer c ON b.customer_id = c.customer_id 
    JOIN package p ON b.package_id = p.package_id 
    ORDER BY b.created_at DESC
");

// Get recent bookings (for dashboard summary)
$recent_bookings_result = mysqli_query($conn, "
    SELECT b.*, c.name as customer_name, p.package_name 
    FROM booking b 
    JOIN customer c ON b.customer_id = c.customer_id 
    JOIN package p ON b.package_id = p.package_id 
    ORDER BY b.created_at DESC 
    LIMIT 5
");
$recent_bookings = [];
while ($row = mysqli_fetch_assoc($recent_bookings_result)) {
    $recent_bookings[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Tour & Travel</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#f5f7fa 0%,#c3cfe2 100%);min-height:100vh;padding:20px}
        .container{max-width:1400px;margin:0 auto}
        .header{background:linear-gradient(135deg,#dc3545 0%,#c82333 100%);color:white;padding:30px 40px;margin-bottom:30px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.2);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap}
        .header h1{font-size:2.2em;margin-bottom:5px;font-weight:600}
        .header p{opacity:0.9;font-size:1em}
        .btn{padding:12px 24px;background:white;color:#dc3545;text-decoration:none;border-radius:25px;font-weight:600;transition:all 0.3s;display:inline-block;box-shadow:0 4px 15px rgba(0,0,0,0.1)}
        .btn:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,0.2);background:#f8f9fa}
        .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin-bottom:30px}
        .stat-card{background:white;padding:25px;border-radius:15px;text-align:center;box-shadow:0 5px 15px rgba(0,0,0,0.08);transition:all 0.3s}
        .stat-card:hover{transform:translateY(-5px);box-shadow:0 8px 25px rgba(0,0,0,0.15)}
        .stat-number{font-size:2.5em;font-weight:bold;color:#dc3545;margin-bottom:5px}
        .stat-label{color:#666;font-size:0.9em}
        .section{background:white;padding:30px;border-radius:20px;margin-bottom:30px;box-shadow:0 5px 20px rgba(0,0,0,0.08)}
        .section h2{color:#333;font-size:1.8em;margin-bottom:25px;display:flex;align-items:center;gap:10px}
        .message{padding:15px 20px;border-radius:10px;margin-bottom:20px;font-weight:500}
        .message.success{background:#d4edda;color:#155724;border-left:4px solid #28a745}
        .message.error{background:#f8d7da;color:#721c24;border-left:4px solid #dc3545}
        table{width:100%;border-collapse:collapse;margin-top:20px}
        th,td{padding:15px;text-align:left;border-bottom:1px solid #e0e0e0}
        th{background:#f8f9fa;color:#333;font-weight:600;font-size:0.9em;text-transform:uppercase}
        td{color:#555}
        tr:hover{background:#f8f9fa}
        .status-badge{display:inline-block;padding:5px 12px;border-radius:20px;font-size:0.85em;font-weight:600}
        .status-confirmed{background:#d4edda;color:#155724}
        .status-pending{background:#fff3cd;color:#856404}
        .status-cancelled{background:#f8d7da;color:#721c24}
        .action-buttons{display:flex;gap:10px}
        .btn-danger{background:linear-gradient(135deg,#dc3545 0%,#c82333 100%);color:white;padding:8px 16px;border:none;border-radius:8px;cursor:pointer;font-size:0.85em;font-weight:600;transition:all 0.3s;text-decoration:none;display:inline-block}
        .btn-danger:hover{transform:translateY(-2px);box-shadow:0 4px 15px rgba(220,53,69,0.3)}
        .btn-warning{background:linear-gradient(135deg,#ffc107 0%,#ff9800 100%);color:#000;padding:8px 16px;border:none;border-radius:8px;cursor:pointer;font-size:0.85em;font-weight:600;transition:all 0.3s;text-decoration:none;display:inline-block}
        .btn-warning:hover{transform:translateY(-2px);box-shadow:0 4px 15px rgba(255,193,7,0.3)}
        .no-bookings{text-align:center;padding:40px;color:#666}
        .no-bookings-icon{font-size:4em;margin-bottom:15px;opacity:0.5}
        @media (max-width:768px){.header{flex-direction:column;align-items:flex-start}.stats{grid-template-columns:1fr}table{font-size:0.85em}th,td{padding:10px}.action-buttons{flex-direction:column}}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>🔐 Admin Dashboard</h1>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
            </div>
            <a href="logout.php" class="btn">Logout</a>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['customers']; ?></div>
                <div class="stat-label">Total Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['packages']; ?></div>
                <div class="stat-label">Total Packages</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['bookings']; ?></div>
                <div class="stat-label">Total Bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['cancelled']; ?></div>
                <div class="stat-label">Cancelled Bookings</div>
            </div>
        </div>

        <div class="section">
            <h2>📋 All Bookings Management</h2>
            <?php if (mysqli_num_rows($all_bookings) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Package</th>
                            <th>Destination</th>
                            <th>Travel Date</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = mysqli_fetch_assoc($all_bookings)): ?>
                            <tr>
                                <td><strong>#<?php echo $booking['booking_id']; ?></strong></td>
                                <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['customer_email']); ?></td>
                                <td><?php echo htmlspecialchars($booking['package_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['destination']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($booking['travel_date'])); ?></td>
                                <td>₹<?php echo number_format($booking['price'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                                        <?php echo htmlspecialchars($booking['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($booking['status'] != 'Cancelled'): ?>
                                            <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                                <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                                                <button type="submit" name="cancel_booking" class="btn-warning">Cancel</button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to DELETE this booking permanently? This action cannot be undone!');">
                                            <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                                            <button type="submit" name="delete_booking" class="btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-bookings">
                    <div class="no-bookings-icon">📦</div>
                    <h3>No bookings found</h3>
                    <p>There are no bookings in the system yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="section">
            <h2>📊 Recent Bookings Summary</h2>
            <?php if (!empty($recent_bookings)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Travel Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_bookings as $booking): ?>
                            <tr>
                                <td><strong>#<?php echo $booking['booking_id']; ?></strong></td>
                                <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['package_name']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($booking['travel_date'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                                        <?php echo htmlspecialchars($booking['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align:center;color:#666;padding:20px;">No recent bookings.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
