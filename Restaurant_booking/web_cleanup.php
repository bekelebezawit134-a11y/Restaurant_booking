<?php
/**
 * Web-based Cleanup Interface
 * Alternative to cron job for manual cleanup operations
 * 
 * SECURITY: Only accessible by admin users
 */

session_start();
require_once "connection.php";
require_once "includes/payment_functions.php";

// Security check - only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die('Access denied. Admin access required.');
}

$admin_name = $_SESSION['name'] ?? 'Admin';
$message = '';
$error = '';

// Handle cleanup actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        switch ($action) {
            case 'cleanup_expired':
                $expired_payments = cancelExpiredPayments($conn);
                $expired_orders = autoCleanupExpiredOrders($conn);
                $total_cleaned = $expired_payments + $expired_orders;
                
                $message = "Cleanup completed successfully! Processed {$total_cleaned} items:";
                $message .= "<br>• Expired payments: {$expired_payments}";
                $message .= "<br>• Expired orders: {$expired_orders}";
                
                // Log the cleanup
                error_log("WEB-CLEANUP by {$admin_name}: {$total_cleaned} items cleaned");
                break;
                
            case 'cleanup_old':
                // Clean up very old cancelled orders (30+ days)
                $stmt = $conn->prepare("
                    DELETE po, poi 
                    FROM pre_orders po
                    LEFT JOIN pre_order_items poi ON po.id = poi.pre_order_id
                    WHERE po.status = 'cancelled' 
                    AND po.created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)
                ");
                $stmt->execute();
                $old_cleaned = $stmt->rowCount();
                
                $message = "Old records cleanup completed! Removed {$old_cleaned} cancelled orders older than 30 days.";
                error_log("WEB-CLEANUP (old records) by {$admin_name}: {$old_cleaned} items cleaned");
                break;
                
            case 'test_cleanup':
                // Test mode - show what would be cleaned without actually cleaning
                $test_expired_payments = $conn->query("
                    SELECT COUNT(*) FROM payments 
                    WHERE status = 'pending' 
                    AND expires_at < NOW()
                ")->fetchColumn();
                
                $test_expired_orders = $conn->query("
                    SELECT COUNT(*) FROM pre_orders po
                    JOIN bookings b ON po.booking_id = b.id
                    LEFT JOIN payments p ON po.id = p.order_id AND p.payment_type = 'order' AND p.status = 'completed'
                    WHERE po.status = 'pending' 
                    AND po.total_amount > 0
                    AND po.created_at < DATE_SUB(NOW(), INTERVAL 6 HOUR)
                    AND p.id IS NULL
                ")->fetchColumn();
                
                $message = "Test cleanup results (no changes made):";
                $message .= "<br>• Expired payments to clean: {$test_expired_payments}";
                $message .= "<br>• Expired orders to clean: {$test_expired_orders}";
                $message .= "<br>• Total items that would be processed: " . ($test_expired_payments + $test_expired_orders);
                break;
                
            default:
                $error = "Invalid action specified.";
        }
    } catch (Exception $e) {
        $error = "Cleanup error: " . $e->getMessage();
        error_log("WEB-CLEANUP ERROR by {$admin_name}: " . $e->getMessage());
    }
}

// Get current system stats
try {
    $stats = [
        'pending_orders' => $conn->query("SELECT COUNT(*) FROM pre_orders WHERE status = 'pending'")->fetchColumn(),
        'expired_orders' => $conn->query("
            SELECT COUNT(*) FROM pre_orders po
            LEFT JOIN payments p ON po.id = p.order_id AND p.payment_type = 'order' AND p.status = 'completed'
            WHERE po.status = 'pending' 
            AND po.total_amount > 0
            AND po.created_at < DATE_SUB(NOW(), INTERVAL 6 HOUR)
            AND p.id IS NULL
        ")->fetchColumn(),
        'pending_payments' => $conn->query("SELECT COUNT(*) FROM payments WHERE status = 'pending'")->fetchColumn(),
        'expired_payments' => $conn->query("SELECT COUNT(*) FROM payments WHERE status = 'expired'")->fetchColumn(),
        'old_cancelled' => $conn->query("SELECT COUNT(*) FROM pre_orders WHERE status = 'cancelled' AND created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn(),
    ];
} catch (Exception $e) {
    $stats = ['error' => $e->getMessage()];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Web Cleanup - Restaurant System</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

header { 
    background: rgba(255,255,255,0.95); 
    backdrop-filter: blur(15px); 
    padding: 20px 30px; 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    box-shadow: 0 4px 20px rgba(0,0,0,0.1); 
    position: sticky; 
    top: 0; 
    z-index: 100; 
}

header h1 { 
    background: linear-gradient(45deg, #667eea, #764ba2); 
    -webkit-background-clip: text; 
    -webkit-text-fill-color: transparent; 
    font-size: 2rem; 
    display: flex; 
    align-items: center; 
    gap: 10px; 
}

.back-btn { 
    background: linear-gradient(45deg, #4ecdc4, #44a08d); 
    color: white; 
    padding: 12px 20px; 
    text-decoration: none; 
    border-radius: 25px; 
    font-weight: 500; 
    transition: 0.3s; 
    box-shadow: 0 4px 15px rgba(78,205,196,0.3); 
}

.container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }

.message { 
    padding: 15px; 
    border-radius: 10px; 
    margin-bottom: 20px; 
    text-align: center; 
}

.success { 
    background: rgba(40,167,69,0.1); 
    color: #28a745; 
    border: 2px solid rgba(40,167,69,0.3); 
}

.error { 
    background: rgba(220,53,69,0.1); 
    color: #dc3545; 
    border: 2px solid rgba(220,53,69,0.3); 
}

.cleanup-section { 
    background: rgba(255,255,255,0.95); 
    backdrop-filter: blur(15px); 
    border-radius: 15px; 
    padding: 30px; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
    margin-bottom: 20px; 
}

.section-title { 
    font-size: 1.5rem; 
    font-weight: bold; 
    color: #333; 
    margin-bottom: 20px; 
    display: flex; 
    align-items: center; 
    gap: 10px; 
}

.stats-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
    gap: 15px; 
    margin-bottom: 25px; 
}

.stat-item { 
    background: #f8f9fa; 
    padding: 15px; 
    border-radius: 10px; 
    text-align: center; 
    border: 1px solid #dee2e6; 
}

.stat-number { 
    font-size: 2rem; 
    font-weight: bold; 
    color: #333; 
}

.stat-label { 
    color: #666; 
    font-size: 0.9rem; 
    margin-top: 5px; 
}

.cleanup-actions { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
    gap: 20px; 
}

.action-card { 
    background: #f8f9fa; 
    padding: 20px; 
    border-radius: 10px; 
    border: 1px solid #dee2e6; 
}

.action-title { 
    font-size: 1.2rem; 
    font-weight: bold; 
    color: #333; 
    margin-bottom: 10px; 
    display: flex; 
    align-items: center; 
    gap: 8px; 
}

.action-description { 
    color: #666; 
    margin-bottom: 15px; 
    line-height: 1.5; 
}

.btn { 
    padding: 12px 20px; 
    border: none; 
    border-radius: 8px; 
    cursor: pointer; 
    font-size: 0.9rem; 
    font-weight: 500; 
    transition: 0.3s; 
    text-decoration: none; 
    display: inline-flex; 
    align-items: center; 
    gap: 8px; 
    width: 100%; 
    justify-content: center; 
}

.btn-danger { 
    background: linear-gradient(45deg, #ef5350, #e53935); 
    color: white; 
}

.btn-warning { 
    background: linear-gradient(45deg, #ffa726, #fb8c00); 
    color: white; 
}

.btn-info { 
    background: linear-gradient(45deg, #42a5f5, #1e88e5); 
    color: white; 
}

.btn:hover { 
    transform: translateY(-2px); 
    box-shadow: 0 4px 15px rgba(0,0,0,0.2); 
}

.warning-box { 
    background: #fff3cd; 
    color: #856404; 
    padding: 15px; 
    border-radius: 8px; 
    border: 1px solid #ffeaa7; 
    margin-bottom: 20px; 
    display: flex; 
    align-items: center; 
    gap: 10px; 
}

.last-cleanup { 
    text-align: center; 
    color: #666; 
    font-size: 0.9rem; 
    margin-top: 20px; 
    padding: 15px; 
    background: rgba(255,255,255,0.5); 
    border-radius: 8px; 
}

@media (max-width: 768px) { 
    .stats-grid { grid-template-columns: 1fr; } 
    .cleanup-actions { grid-template-columns: 1fr; }
    header { flex-direction: column; gap: 15px; text-align: center; }
}
</style>
</head>
<body>

<header>
    <h1><i class="fas fa-broom"></i> Web Cleanup Interface</h1>
    <a href="admin/dashboard.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</header>

<div class="container">
    <?php if ($message): ?>
        <div class="message success">
            <i class="fas fa-check-circle"></i> <?= $message ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="message error">
            <i class="fas fa-exclamation-circle"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <!-- Current System Status -->
    <div class="cleanup-section">
        <div class="section-title">
            <i class="fas fa-chart-bar"></i> Current System Status
        </div>
        
        <?php if (isset($stats['error'])): ?>
            <div class="error">Error loading stats: <?= htmlspecialchars($stats['error']) ?></div>
        <?php else: ?>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number"><?= $stats['pending_orders'] ?></div>
                    <div class="stat-label">Pending Orders</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" style="color: <?= $stats['expired_orders'] > 0 ? '#dc3545' : '#28a745' ?>">
                        <?= $stats['expired_orders'] ?>
                    </div>
                    <div class="stat-label">Expired Orders</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?= $stats['pending_payments'] ?></div>
                    <div class="stat-label">Pending Payments</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?= $stats['expired_payments'] ?></div>
                    <div class="stat-label">Expired Payments</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?= $stats['old_cancelled'] ?></div>
                    <div class="stat-label">Old Cancelled Orders</div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Cleanup Actions -->
    <div class="cleanup-section">
        <div class="section-title">
            <i class="fas fa-tools"></i> Cleanup Actions
        </div>
        
        <div class="warning-box">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Important:</strong> These actions will permanently modify your database. 
                Make sure you understand what each action does before proceeding.
            </div>
        </div>
        
        <div class="cleanup-actions">
            <!-- Test Cleanup -->
            <div class="action-card">
                <div class="action-title">
                    <i class="fas fa-search"></i> Test Cleanup
                </div>
                <div class="action-description">
                    Preview what would be cleaned without making any changes. 
                    Safe to run - no data will be modified.
                </div>
                <form method="POST" style="margin: 0;">
                    <input type="hidden" name="action" value="test_cleanup">
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-search"></i> Preview Cleanup
                    </button>
                </form>
            </div>

            <!-- Main Cleanup -->
            <div class="action-card">
                <div class="action-title">
                    <i class="fas fa-broom"></i> Run Expired Cleanup
                </div>
                <div class="action-description">
                    Cancel expired orders and payments (6+ hours old). 
                    This is the main cleanup operation that should be run regularly.
                </div>
                <form method="POST" style="margin: 0;" onsubmit="return confirm('Run expired orders and payments cleanup? This will cancel all expired items.')">
                    <input type="hidden" name="action" value="cleanup_expired">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-broom"></i> Run Cleanup
                    </button>
                </form>
            </div>

            <!-- Old Records Cleanup -->
            <div class="action-card">
                <div class="action-title">
                    <i class="fas fa-trash"></i> Clean Old Records
                </div>
                <div class="action-description">
                    Remove cancelled orders older than 30 days to free up database space. 
                    Only affects already cancelled orders.
                </div>
                <form method="POST" style="margin: 0;" onsubmit="return confirm('Remove old cancelled orders (30+ days)? This cannot be undone.')">
                    <input type="hidden" name="action" value="cleanup_old">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-trash"></i> Clean Old Records
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Instructions -->
    <div class="cleanup-section">
        <div class="section-title">
            <i class="fas fa-info-circle"></i> Usage Instructions
        </div>
        
        <div style="line-height: 1.6; color: #666;">
            <h3 style="color: #333; margin-bottom: 10px;">When to use this interface:</h3>
            <ul style="margin-left: 20px; margin-bottom: 20px;">
                <li>When you don't have access to set up cron jobs</li>
                <li>For manual cleanup operations</li>
                <li>To test cleanup operations before automating them</li>
                <li>During system maintenance</li>
            </ul>
            
            <h3 style="color: #333; margin-bottom: 10px;">Recommended cleanup schedule:</h3>
            <ul style="margin-left: 20px; margin-bottom: 20px;">
                <li><strong>Expired Cleanup:</strong> Run every 15-30 minutes (or set up cron job)</li>
                <li><strong>Old Records:</strong> Run weekly or monthly</li>
                <li><strong>Test Cleanup:</strong> Run before any major cleanup operation</li>
            </ul>
            
            <h3 style="color: #333; margin-bottom: 10px;">For production systems:</h3>
            <p>Consider setting up a cron job instead of manual cleanup:</p>
            <pre style="background: #f8f9fa; padding: 10px; border-radius: 5px; margin-top: 10px; overflow-x: auto;">*/15 * * * * /usr/bin/php <?= __DIR__ ?>/cleanup_expired_orders.php</pre>
        </div>
    </div>

    <div class="last-cleanup">
        <i class="fas fa-clock"></i> 
        Interface accessed by <?= htmlspecialchars($admin_name) ?> at <?= date('Y-m-d H:i:s') ?>
        <br>
        <small>For automated cleanup, use <a href="system_monitor.php" style="color: #667eea;">System Monitor</a> or set up cron jobs</small>
    </div>
</div>

</body>
</html>