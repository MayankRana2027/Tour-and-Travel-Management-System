<?php
/**
 * Test script for recommendations
 * Access this file directly in browser to debug recommendation issues
 */

session_start();
include 'includes/db_connect.php';
include 'includes/recommendations.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Recommendation System Test</h1>";
echo "<pre>";

// Test 1: Check database connection
echo "=== Test 1: Database Connection ===\n";
if ($conn) {
    echo "✓ Database connection successful\n\n";
} else {
    echo "✗ Database connection failed\n\n";
    exit;
}

// Test 2: Check if packages exist
echo "=== Test 2: Check Packages in Database ===\n";
$package_count_query = "SELECT COUNT(*) as total FROM package";
$result = mysqli_query($conn, $package_count_query);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $total_packages = $row['total'];
    echo "Total packages in database: " . $total_packages . "\n";
    
    if ($total_packages == 0) {
        echo "⚠ WARNING: No packages found in database!\n";
        echo "Please add packages using the SQL files.\n\n";
    } else {
        echo "✓ Packages found\n\n";
        
        // Show first 3 packages
        $sample_query = "SELECT package_id, package_name, destination, price FROM package LIMIT 3";
        $sample_result = mysqli_query($conn, $sample_query);
        echo "Sample packages:\n";
        while ($sample = mysqli_fetch_assoc($sample_result)) {
            echo "  - ID: {$sample['package_id']}, Name: {$sample['package_name']}, Destination: {$sample['destination']}, Price: {$sample['price']}\n";
        }
        echo "\n";
    }
} else {
    echo "✗ Error checking packages: " . mysqli_error($conn) . "\n\n";
}

// Test 3: Check if customer is logged in
echo "=== Test 3: Customer Session ===\n";
if (isset($_SESSION['customer_id'])) {
    $customer_id = $_SESSION['customer_id'];
    echo "Customer ID: " . $customer_id . "\n";
    echo "Customer Name: " . ($_SESSION['customer_name'] ?? 'N/A') . "\n";
    
    // Check bookings
    $booking_query = "SELECT COUNT(*) as total FROM booking WHERE customer_id = $customer_id";
    $booking_result = mysqli_query($conn, $booking_query);
    if ($booking_result) {
        $booking_row = mysqli_fetch_assoc($booking_result);
        echo "Total bookings: " . $booking_row['total'] . "\n";
    }
    echo "\n";
} else {
    echo "⚠ Customer not logged in. Using test customer ID = 1\n";
    $customer_id = 1;
    echo "\n";
}

// Test 4: Test getRecommendedPackages function
echo "=== Test 4: Recommendation Function ===\n";
try {
    $recommendations = getRecommendedPackages($conn, $customer_id, 6);
    echo "Recommendations returned: " . count($recommendations) . " packages\n\n";
    
    if (empty($recommendations)) {
        echo "⚠ No recommendations returned!\n";
        echo "Possible reasons:\n";
        echo "  1. No packages in database\n";
        echo "  2. All packages are already booked\n";
        echo "  3. Function error (check PHP errors above)\n\n";
    } else {
        echo "✓ Recommendations working!\n\n";
        echo "Recommended packages:\n";
        foreach ($recommendations as $index => $pkg) {
            $num = $index + 1;
            echo "  {$num}. {$pkg['package_name']} - {$pkg['destination']} - ₹{$pkg['price']}\n";
        }
        echo "\n";
    }
} catch (Exception $e) {
    echo "✗ Error in recommendation function: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n\n";
}

// Test 5: Test getPopularPackages directly
echo "=== Test 5: Popular Packages Function ===\n";
try {
    $popular = getPopularPackages($conn, 5);
    echo "Popular packages returned: " . count($popular) . " packages\n";
    if (!empty($popular)) {
        echo "✓ Popular packages function working!\n";
        foreach ($popular as $index => $pkg) {
            $num = $index + 1;
            echo "  {$num}. {$pkg['package_name']} - Booking Count: " . ($pkg['booking_count'] ?? 0) . "\n";
        }
    }
    echo "\n";
} catch (Exception $e) {
    echo "✗ Error in popular packages function: " . $e->getMessage() . "\n\n";
}

echo "</pre>";
echo "<hr>";
echo "<p><a href='simple_dashboard.php'>Go to Dashboard</a> | <a href='simple_packages.php'>Go to Packages</a></p>";
?>

