<?php
/**
 * Recommendation System for Tour Travel
 * Provides content-based and popularity-based recommendations
 */

/**
 * Get recommended packages for a customer
 * @param mysqli $conn Database connection
 * @param int $customer_id Customer ID
 * @param int $limit Number of recommendations to return (default: 10)
 * @return array Array of recommended packages
 */
function getRecommendedPackages($conn, $customer_id, $limit = 10) {
    // Get customer's booking history (excluding cancelled)
    $booked_packages = getCustomerBookedPackages($conn, $customer_id);
    
    // Get booked package IDs to exclude from recommendations
    $booked_ids = array_column($booked_packages, 'package_id');
    
    // If customer has bookings, use content-based recommendations
    if (!empty($booked_packages)) {
        $recommendations = getContentBasedRecommendations($conn, $booked_packages, $customer_id, $limit);
        // Double-check: remove any booked packages that might have slipped through
        $recommendations = array_filter($recommendations, function($pkg) use ($booked_ids) {
            return !in_array($pkg['package_id'], $booked_ids);
        });
        // Re-index array
        $recommendations = array_values($recommendations);
        return $recommendations;
    } else {
        // If no bookings, use popularity-based recommendations (no exclusions needed)
        return getPopularPackages($conn, $limit, []);
    }
}

/**
 * Get customer's booked packages
 * @param mysqli $conn Database connection
 * @param int $customer_id Customer ID
 * @return array Array of booked packages
 */
function getCustomerBookedPackages($conn, $customer_id) {
    // Get only confirmed/pending bookings (exclude cancelled)
    $query = "SELECT DISTINCT p.package_id, p.destination, p.price, p.duration, p.description 
              FROM booking b 
              JOIN package p ON b.package_id = p.package_id 
              WHERE b.customer_id = ? AND b.status != 'Cancelled'";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $customer_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $packages = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $packages[] = $row;
    }
    mysqli_stmt_close($stmt);
    
    return $packages;
}

/**
 * Get content-based recommendations based on customer's booking history
 * @param mysqli $conn Database connection
 * @param array $booked_packages Customer's booked packages
 * @param int $customer_id Customer ID
 * @param int $limit Number of recommendations
 * @return array Recommended packages
 */
function getContentBasedRecommendations($conn, $booked_packages, $customer_id, $limit) {
    // Extract preferences from booked packages
    $preferences = extractPreferences($booked_packages);
    
    // Get all packages excluding already booked ones
    $booked_ids = array_column($booked_packages, 'package_id');
    
    // Get all available packages
    $all_packages = getAllPackages($conn, $booked_ids);
    
    // If no packages available, return empty
    if (empty($all_packages)) {
        return [];
    }
    
    // Calculate similarity score for each package
    $scored_packages = [];
    foreach ($all_packages as $package) {
        $score = calculateSimilarityScore($package, $preferences, $booked_packages);
        $package['similarity_score'] = $score;
        $scored_packages[] = $package;
    }
    
    // Sort by similarity score (highest first)
    usort($scored_packages, function($a, $b) {
        return $b['similarity_score'] - $a['similarity_score'];
    });
    
    // Get top recommendations (even with score 0, to ensure we return something)
    $recommendations = array_slice($scored_packages, 0, $limit);
    
    // If we don't have enough recommendations, fill with popular packages
    if (count($recommendations) < $limit) {
        $remaining = $limit - count($recommendations);
        $popular = getPopularPackages($conn, $remaining, $booked_ids);
        // Merge and remove duplicates
        $existing_ids = array_column($recommendations, 'package_id');
        foreach ($popular as $pkg) {
            if (!in_array($pkg['package_id'], $existing_ids)) {
                $recommendations[] = $pkg;
                $existing_ids[] = $pkg['package_id'];
            }
        }
    }
    
    return array_slice($recommendations, 0, $limit);
}

/**
 * Get all packages excluding booked ones
 * @param mysqli $conn Database connection
 * @param array $booked_ids Booked package IDs
 * @return array All available packages
 */
function getAllPackages($conn, $booked_ids) {
    if (empty($booked_ids)) {
        $query = "SELECT * FROM package";
        $result = mysqli_query($conn, $query);
    } else {
        // Ensure all IDs are integers for safety
        $booked_ids = array_filter(array_map('intval', $booked_ids));
        if (empty($booked_ids)) {
            $query = "SELECT * FROM package";
        } else {
            $booked_ids_str = implode(',', $booked_ids);
            $query = "SELECT * FROM package WHERE package_id NOT IN ($booked_ids_str)";
        }
        $result = mysqli_query($conn, $query);
    }
    
    $packages = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $packages[] = $row;
        }
    }
    
    return $packages;
}

/**
 * Calculate similarity score for a package
 * @param array $package Package to score
 * @param array $preferences User preferences
 * @param array $booked_packages User's booked packages
 * @return int Similarity score
 */
function calculateSimilarityScore($package, $preferences, $booked_packages) {
    $score = 0;
    
    // 1. Destination similarity (30 points max)
    $package_dest = strtolower($package['destination']);
    $dest_match_found = false;
    foreach ($booked_packages as $booked) {
        $booked_dest = strtolower($booked['destination']);
        // Check for common destination words/regions
        $package_words = explode(',', $package_dest);
        $booked_words = explode(',', $booked_dest);
        
        foreach ($package_words as $p_word) {
            $p_word = trim($p_word);
            foreach ($booked_words as $b_word) {
                $b_word = trim($b_word);
                if (strlen($p_word) > 3 && strlen($b_word) > 3) {
                    if (stripos($p_word, $b_word) !== false || stripos($b_word, $p_word) !== false) {
                        $score += 30;
                        $dest_match_found = true;
                        break 2;
                    }
                }
            }
        }
        if ($dest_match_found) break;
    }
    
    // 2. Price similarity (25 points max)
    $package_price = floatval($package['price']);
    $avg_price = $preferences['avg_price'];
    if ($avg_price > 0) {
        $price_diff = abs($package_price - $avg_price) / $avg_price;
        if ($price_diff <= 0.3) {
            $score += 25;
        } elseif ($price_diff <= 0.5) {
            $score += 15;
        } elseif ($price_diff <= 0.7) {
            $score += 5;
        }
    }
    
    // 3. Duration similarity (20 points max)
    $package_duration = intval($package['duration']);
    $avg_duration = $preferences['avg_duration'];
    if ($avg_duration > 0) {
        $duration_diff = abs($package_duration - $avg_duration);
        if ($duration_diff <= 1) {
            $score += 20;
        } elseif ($duration_diff <= 2) {
            $score += 15;
        } elseif ($duration_diff <= 3) {
            $score += 10;
        } elseif ($duration_diff <= 4) {
            $score += 5;
        }
    }
    
    // 4. Description keyword matching (15 points max)
    $package_desc = strtolower($package['description']);
    $keywords = $preferences['common_keywords'];
    $keyword_matches = 0;
    foreach ($keywords as $keyword) {
        if (stripos($package_desc, $keyword) !== false) {
            $keyword_matches++;
        }
    }
    if ($keyword_matches > 0) {
        $score += min(15, $keyword_matches * 5);
    }
    
    return $score;
}

/**
 * Extract preferences from booked packages
 * @param array $booked_packages Customer's booked packages
 * @return array Extracted preferences
 */
function extractPreferences($booked_packages) {
    $destinations = [];
    $prices = [];
    $durations = [];
    $descriptions = [];
    
    foreach ($booked_packages as $package) {
        // Extract destination regions (first word)
        $dest_parts = explode(',', $package['destination']);
        $destinations[] = trim($dest_parts[0]);
        
        $prices[] = floatval($package['price']);
        $durations[] = intval($package['duration']);
        $descriptions[] = strtolower($package['description']);
    }
    
    // Find common keywords in descriptions
    $all_words = [];
    foreach ($descriptions as $desc) {
        $words = preg_split('/\s+/', $desc);
        $all_words = array_merge($all_words, $words);
    }
    
    // Count word frequency and get common keywords (length > 4)
    $word_count = array_count_values($all_words);
    arsort($word_count);
    $common_keywords = [];
    foreach ($word_count as $word => $count) {
        if (strlen($word) > 4 && count($common_keywords) < 5) {
            $common_keywords[] = $word;
        }
    }
    
    return [
        'avg_destination' => !empty($destinations) ? $destinations[0] : '',
        'min_price' => !empty($prices) ? min($prices) : 0,
        'max_price' => !empty($prices) ? max($prices) : 0,
        'avg_price' => !empty($prices) ? array_sum($prices) / count($prices) : 0,
        'min_duration' => !empty($durations) ? min($durations) : 0,
        'max_duration' => !empty($durations) ? max($durations) : 0,
        'avg_duration' => !empty($durations) ? array_sum($durations) / count($durations) : 0,
        'common_keywords' => $common_keywords
    ];
}

/**
 * Get popular packages (most booked)
 * @param mysqli $conn Database connection
 * @param int $limit Number of packages
 * @param array $exclude_ids Package IDs to exclude
 * @return array Popular packages
 */
function getPopularPackages($conn, $limit, $exclude_ids = []) {
    $exclude_clause = '';
    if (!empty($exclude_ids)) {
        // Ensure all IDs are integers and filter out invalid ones
        $exclude_ids = array_filter(array_map('intval', $exclude_ids));
        if (!empty($exclude_ids)) {
            $exclude_ids_str = implode(',', $exclude_ids);
            $exclude_clause = "AND p.package_id NOT IN ($exclude_ids_str)";
        }
    }
    
    // Try to get popular packages first
    $query = "SELECT p.*, 
              COUNT(b.booking_id) as booking_count
              FROM package p
              LEFT JOIN booking b ON p.package_id = b.package_id AND b.status != 'Cancelled'
              WHERE 1=1 $exclude_clause
              GROUP BY p.package_id
              ORDER BY booking_count DESC, p.created_at DESC
              LIMIT " . intval($limit);
    
    $result = mysqli_query($conn, $query);
    
    $packages = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $packages[] = $row;
        }
    }
    
    // If still not enough, get recent packages as fallback
    if (count($packages) < $limit) {
        $remaining = $limit - count($packages);
        $packages = array_merge($packages, getRecentPackages($conn, $remaining, $exclude_ids));
    }
    
    return array_slice($packages, 0, $limit);
}

/**
 * Get recent packages as fallback
 * @param mysqli $conn Database connection
 * @param int $limit Number of packages
 * @param array $exclude_ids Package IDs to exclude
 * @return array Recent packages
 */
function getRecentPackages($conn, $limit, $exclude_ids = []) {
    if (!empty($exclude_ids)) {
        // Ensure all IDs are integers and filter out invalid ones
        $exclude_ids = array_filter(array_map('intval', $exclude_ids));
        if (!empty($exclude_ids)) {
            $exclude_ids_str = implode(',', $exclude_ids);
            $query = "SELECT * FROM package WHERE package_id NOT IN ($exclude_ids_str) ORDER BY created_at DESC LIMIT " . intval($limit);
        } else {
            $query = "SELECT * FROM package ORDER BY created_at DESC LIMIT " . intval($limit);
        }
    } else {
        $query = "SELECT * FROM package ORDER BY created_at DESC LIMIT " . intval($limit);
    }
    
    $result = mysqli_query($conn, $query);
    
    $packages = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Check if already in array (avoid duplicates)
            $exists = false;
            foreach ($packages as $pkg) {
                if ($pkg['package_id'] == $row['package_id']) {
                    $exists = true;
                    break;
                }
            }
            if (!$exists) {
                $packages[] = $row;
            }
        }
    }
    
    return $packages;
}

?>

