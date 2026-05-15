<?php
/**
 * Restaurant System Monitor
 * Real-time monitoring dashboard for payment and order expiry system
 */

// Prevent direct access without authentication
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once "connection.php";
require_once "includes/payment_functions.php";

// Handle AJAX requests for real-time updates
if (isset($_GET['ajax']) && $_GET['ajax'] === 'stats') {
    header('Content-Type: application/json');
    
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
            'recent_orders' => $conn->query("SELECT COUNT(*) FROM pre_orders WHERE created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)")->fetchColumn(),
            'recent_payments' => $conn->query("SELECT COUNT(*) FROM payments WHERE created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)")->fetchColumn(),
            'last_update' => date('Y-m-d H:i:s')
        ];
        
        echo json_encode($stats);
        exit;
    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
        exit;
    }
}

$admin_name = $_SESSION['name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html>
<head>
<title>System Monitor - Restaurant</title>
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

.container { max-width: 1400px; margin: 30px auto; padding: 0 20px; }

.stats-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
    gap: 20px; 
    margin-bottom: 30px; 
}

.stat-card { 
    background: rgba(255,255,255,0.95); 
    backdrop-filter: blur(15px); 
    padding: 25px; 
    border-radius: 15px; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
    transition: 0.3s; 
    border: 1px solid rgba(255,255,255,0.3); 
}

.stat-card:hover { transform: translateY(-5px); }

.stat-header { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    margin-bottom: 15px; 
}

.stat-icon { 
    width: 50px; 
    height: 50px; 
    border-radius: 50%; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    font-size: 1.5rem; 
    color: white; 
}

.stat-icon.orders { background: linear-gradient(45deg, #ffa726, #fb8c00); }
.stat-icon.expired { background: linear-gradient(45deg, #ef5350, #e53935); }
.stat-icon.payments { background: linear-gradient(45deg, #42a5f5, #1e88e5); }
.stat-icon.recent { background: linear-gradient(45deg, #66bb6a, #43a047); }

.stat-number { 
    font-size: 2.5rem; 
    font-weight: bold; 
    color: #333; 
    margin-bottom: 5px; 
}

.stat-label { 
    color: #666; 
    font-size: 0.9rem; 
    margin-bottom: 10px; 
}

.stat-trend { 
    font-size: 0.8rem; 
    padding: 4px 8px; 
    border-radius: 12px; 
    font-weight: 500; 
}

.trend-up { background: #ffebee; color: #c62828; }
.trend-down { background: #e8f5e8; color: #2e7d32; }
.trend-stable { background: #e3f2fd; color: #1565c0; }

.monitor-section { 
    background: rgba(255,255,255,0.95); 
    backdrop-filter: blur(15px); 
    border-radius: 15px; 
    padding: 25px; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
    margin-bottom: 20px; 
}

.section-title { 
    font-size: 1.3rem; 
    font-weight: bold; 
    color: #333; 
    margin-bottom: 20px; 
    display: flex; 
    align-items: center; 
    gap: 10px; 
}

.alert { 
    padding: 15px; 
    border-radius: 10px; 
    margin-bottom: 15px; 
    display: flex; 
    align-items: center; 
    gap: 10px; 
}

.alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
.alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
.alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }

.action-buttons { 
    display: flex; 
    gap: 10px; 
    flex-wrap: wrap; 
    margin-top: 15px; 
}

.btn { 
    padding: 10px 20px; 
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
}

.btn-primary { background: linear-gradient(45deg, #667eea, #764ba2); color: white; }
.btn-warning { background: linear-gradient(45deg, #ffa726, #fb8c00); color: white; }
.btn-danger { background: linear-gradient(45deg, #ef5350, #e53935); color: white; }
.btn-success { background: linear-gradient(45deg, #66bb6a, #43a047); color: white; }

.btn:hover { transform: translateY(-2px); }

.last-update { 
    text-align: center; 
    color: #666; 
    font-size: 0.9rem; 
    margin-top: 20px; 
}

.loading { 
    display: inline-block; 
    width: 20px; 
    height: 20px; 
    border: 3px solid #f3f3f3; 
    border-top: 3px solid #667eea; 
    border-radius: 50%; 
    animation: spin 1s linear infinite; 
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.pulse { animation: pulse 2s infinite; }
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

@media (max-width: 768px) { 
    .stats-grid { grid-template-columns: 1fr; } 
    .action-buttons { flex-direction: column; }
    header { flex-direction: column; gap: 15px; text-align: center; }
}
</style>
</head>
<body>

<header>
    <h1><i class="fas fa-chart-line"></i> System Monitor</h1>
    <a href="admin/dashboard.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</header>

<div class="container">
    <!-- Real-time Stats -->
    <div class="stats-grid" id="statsGrid">
        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-number" id="pendingOrders">-</div>
                    <div class="stat-label">Pending Orders</div>
                    <div class="stat-trend trend-stable" id="ordersTrend">Monitoring...</div>
                </div>
                <div class="stat-icon orders">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-number" id="expiredOrders">-</div>
                    <div class="stat-label">Expired Orders</div>
                    <div class="stat-trend trend-up" id="expiredTrend">Needs Cleanup</div>
                </div>
                <div class="stat-icon expired">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-number" id="pendingPayments">-</div>
                    <div class="stat-label">Pending Payments</div>
                    <div class="stat-trend trend-stable" id="paymentsTrend">Active</div>
                </div>
                <div class="stat-icon payments">
                    <i class="fas fa-credit-card"></i>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-number" id="recentActivity">-</div>
                    <div class="stat-label">Recent Activity (1h)</div>
                    <div class="stat-trend trend-down" id="activityTrend">Normal</div>
                </div>
                <div class="stat-icon recent">
                    <i class="fas fa-activity"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- System Alerts -->
    <div class="monitor-section">
        <div class="section-title">
            <i class="fas fa-bell"></i> System Alerts
        </div>
        <div id="alertsContainer">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <span>System monitoring active. Real-time updates every 30 seconds.</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="monitor-section">
        <div class="section-title">
            <i class="fas fa-tools"></i> Quick Actions
        </div>
        <div class="action-buttons">
            <button class="btn btn-warning" onclick="runCleanup()">
                <i class="fas fa-broom"></i> Run Cleanup Now
            </button>
            <a href="update_database.php" class="btn btn-primary">
                <i class="fas fa-database"></i> System Status
            </a>
            <a href="admin/booking-management.php" class="btn btn-success">
                <i class="fas fa-calendar-check"></i> Manage Bookings
            </a>
            <a href="admin/payment_monitoring.php" class="btn btn-primary">
                <i class="fas fa-chart-bar"></i> Payment Reports
            </a>
        </div>
    </div>

    <!-- System Health -->
    <div class="monitor-section">
        <div class="section-title">
            <i class="fas fa-heartbeat"></i> System Health
        </div>
        <div id="healthStatus">
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>All systems operational</span>
            </div>
        </div>
    </div>

    <div class="last-update">
        <i class="fas fa-sync-alt"></i> Last updated: <span id="lastUpdate">Loading...</span>
        <span class="loading" id="loadingIndicator" style="display: none;"></span>
    </div>
</div>

<script>
let previousStats = {};

// Update stats from server
async function updateStats() {
    const loadingIndicator = document.getElementById('loadingIndicator');
    loadingIndicator.style.display = 'inline-block';
    
    try {
        const response = await fetch('?ajax=stats');
        const stats = await response.json();
        
        if (stats.error) {
            throw new Error(stats.error);
        }
        
        // Update stat numbers
        document.getElementById('pendingOrders').textContent = stats.pending_orders;
        document.getElementById('expiredOrders').textContent = stats.expired_orders;
        document.getElementById('pendingPayments').textContent = stats.pending_payments;
        document.getElementById('recentActivity').textContent = stats.recent_orders + stats.recent_payments;
        document.getElementById('lastUpdate').textContent = stats.last_update;
        
        // Update alerts based on stats
        updateAlerts(stats);
        
        // Update health status
        updateHealthStatus(stats);
        
        // Store for trend analysis
        previousStats = stats;
        
    } catch (error) {
        console.error('Error updating stats:', error);
        document.getElementById('lastUpdate').textContent = 'Error: ' + error.message;
    } finally {
        loadingIndicator.style.display = 'none';
    }
}

// Update system alerts
function updateAlerts(stats) {
    const alertsContainer = document.getElementById('alertsContainer');
    let alerts = [];
    
    // Check for expired orders
    if (stats.expired_orders > 0) {
        alerts.push({
            type: 'alert-danger',
            icon: 'fas fa-exclamation-triangle',
            message: `${stats.expired_orders} orders have expired and need cleanup. Consider running the cleanup script.`,
            pulse: true
        });
    }
    
    // Check for high pending payments
    if (stats.pending_payments > 10) {
        alerts.push({
            type: 'alert-warning',
            icon: 'fas fa-credit-card',
            message: `${stats.pending_payments} payments are pending. Monitor for potential issues.`
        });
    }
    
    // Check for recent activity
    if (stats.recent_orders > 5) {
        alerts.push({
            type: 'alert-info',
            icon: 'fas fa-trending-up',
            message: `High activity detected: ${stats.recent_orders} new orders in the last hour.`
        });
    }
    
    // If no alerts, show success message
    if (alerts.length === 0) {
        alerts.push({
            type: 'alert-success',
            icon: 'fas fa-check-circle',
            message: 'All systems running normally. No issues detected.'
        });
    }
    
    // Render alerts
    alertsContainer.innerHTML = alerts.map(alert => `
        <div class="alert ${alert.type} ${alert.pulse ? 'pulse' : ''}">
            <i class="${alert.icon}"></i>
            <span>${alert.message}</span>
        </div>
    `).join('');
}

// Update health status
function updateHealthStatus(stats) {
    const healthContainer = document.getElementById('healthStatus');
    let healthItems = [];
    
    // Payment system health
    if (stats.expired_payments > stats.pending_payments * 0.5) {
        healthItems.push({
            type: 'alert-warning',
            icon: 'fas fa-exclamation-triangle',
            message: 'Payment system: High expiration rate detected'
        });
    } else {
        healthItems.push({
            type: 'alert-success',
            icon: 'fas fa-check-circle',
            message: 'Payment system: Operating normally'
        });
    }
    
    // Order system health
    if (stats.expired_orders > 0) {
        healthItems.push({
            type: 'alert-warning',
            icon: 'fas fa-clock',
            message: 'Order system: Cleanup required'
        });
    } else {
        healthItems.push({
            type: 'alert-success',
            icon: 'fas fa-check-circle',
            message: 'Order system: All orders current'
        });
    }
    
    healthContainer.innerHTML = healthItems.map(item => `
        <div class="alert ${item.type}">
            <i class="${item.icon}"></i>
            <span>${item.message}</span>
        </div>
    `).join('');
}

// Run cleanup action
async function runCleanup() {
    if (!confirm('Run expired orders cleanup? This will cancel all expired orders and payments.')) {
        return;
    }
    
    try {
        const response = await fetch('update_database.php?action=cleanup_expired');
        if (response.ok) {
            alert('Cleanup completed successfully!');
            updateStats(); // Refresh stats
        } else {
            alert('Cleanup failed. Please check the system status page.');
        }
    } catch (error) {
        alert('Error running cleanup: ' + error.message);
    }
}

// Initialize monitoring
document.addEventListener('DOMContentLoaded', function() {
    updateStats();
    
    // Update every 30 seconds
    setInterval(updateStats, 30000);
    
    // Add entrance animations
    const cards = document.querySelectorAll('.stat-card, .monitor-section');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
        
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 + (index * 100));
    });
});
</script>

</body>
</html>