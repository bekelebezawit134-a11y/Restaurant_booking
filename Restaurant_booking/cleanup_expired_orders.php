<?php
/**
 * Cleanup Expired Orders and Bookings
 * 
 * This script should be run periodically (every 15-30 minutes) via cron job
 * to automatically cancel expired orders and bookings.
 * 
 * Cron job example (run every 15 minutes):
 * */15 * * * * /usr/bin/php /path/to/your/restaurant/cleanup_expired_orders.php
 */

// Prevent direct web access
if (php_sapi_name() !== 'cli' && !defined('ALLOW_WEB_CLEANUP')) {
    http_response_code(403);
    die('Access denied. This script should be run via command line or cron job.');
}

require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/includes/payment_functions.php';

// Log start of cleanup
$start_time = microtime(true);
$log_prefix = "[CLEANUP " . date('Y-m-d H:i:s') . "]";

echo $log_prefix . " Starting expired orders and bookings cleanup...\n";

try {
    // 1. Cancel expired payments and related orders/bookings
    $expired_payments_count = cancelExpiredPayments($conn);
    echo $log_prefix . " Cancelled {$expired_payments_count} expired payments\n";
    
    // 2. Auto-cleanup expired orders and bookings (6+ hours old)
    $expired_orders_count = autoCleanupExpiredOrders($conn);
    echo $log_prefix . " Auto-cancelled {$expired_orders_count} expired orders and bookings\n";
    
    // 3. Additional cleanup: Remove very old cancelled orders (optional - 30 days)
    $old_cleanup_stmt = $conn->prepare("
        DELETE po, poi 
        FROM pre_orders po
        LEFT JOIN pre_order_items poi ON po.id = poi.pre_order_id
        WHERE po.status = 'cancelled' 
        AND po.created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");
    $old_cleanup_stmt->execute();
    $old_orders_cleaned = $old_cleanup_stmt->rowCount();
    
    if ($old_orders_cleaned > 0) {
        echo $log_prefix . " Cleaned up {$old_orders_cleaned} old cancelled orders (30+ days)\n";
    }
    
    // 4. Clean up orphaned payments (payments without valid orders/bookings)
    $orphaned_payments_stmt = $conn->prepare("
        DELETE p FROM payments p
        LEFT JOIN pre_orders po ON p.order_id = po.id AND p.payment_type = 'order'
        LEFT JOIN bookings b ON p.booking_id = b.id AND p.payment_type = 'booking'
        WHERE (p.payment_type = 'order' AND po.id IS NULL)
        OR (p.payment_type = 'booking' AND b.id IS NULL)
        OR p.created_at < DATE_SUB(NOW(), INTERVAL 7 DAY)
    ");
    $orphaned_payments_stmt->execute();
    $orphaned_payments_cleaned = $orphaned_payments_stmt->rowCount();
    
    if ($orphaned_payments_cleaned > 0) {
        echo $log_prefix . " Cleaned up {$orphaned_payments_cleaned} orphaned payments\n";
    }
    
    $total_cleaned = $expired_payments_count + $expired_orders_count + $old_orders_cleaned + $orphaned_payments_cleaned;
    $execution_time = round((microtime(true) - $start_time) * 1000, 2);
    
    echo $log_prefix . " Cleanup completed successfully!\n";
    echo $log_prefix . " Total items processed: {$total_cleaned}\n";
    echo $log_prefix . " Execution time: {$execution_time}ms\n";
    
    // Log to file if running via web (for debugging)
    if (php_sapi_name() !== 'cli') {
        $log_entry = date('Y-m-d H:i:s') . " - Cleanup: {$total_cleaned} items, {$execution_time}ms\n";
        file_put_contents(__DIR__ . '/logs/cleanup.log', $log_entry, FILE_APPEND | LOCK_EX);
    }
    
} catch (Exception $e) {
    $error_msg = $log_prefix . " ERROR: " . $e->getMessage() . "\n";
    echo $error_msg;
    error_log($error_msg);
    
    // Log error to file
    if (php_sapi_name() !== 'cli') {
        file_put_contents(__DIR__ . '/logs/cleanup_errors.log', $error_msg, FILE_APPEND | LOCK_EX);
    }
    
    exit(1);
}

echo $log_prefix . " Cleanup script finished.\n";
?>