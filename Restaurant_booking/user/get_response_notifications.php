<?php
session_start();
require_once "../connection.php";

// Set content type to JSON
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // Get the last check time from session, or use current time minus 5 minutes as default
    $lastCheck = $_SESSION['last_notification_check'] ?? date('Y-m-d H:i:s', strtotime('-5 minutes'));
    
    // Count new responses since last check
    $new_responses_query = "
        SELECT COUNT(*) as new_count,
               MAX(cr.created_at) as latest_response
        FROM comment_replies cr
        JOIN comments c ON cr.comment_id = c.id
        WHERE c.user_id = ? AND cr.created_at > ?
    ";
    
    $stmt = $conn->prepare($new_responses_query);
    $stmt->execute([$user_id, $lastCheck]);
    $result = $stmt->fetch();
    
    $newCount = (int)$result['new_count'];
    $hasNewResponses = $newCount > 0;
    $latestResponse = $result['latest_response'];
    
    // Get details of the latest response if there are new ones
    $latestResponseDetails = null;
    if ($hasNewResponses) {
        $latest_query = "
            SELECT cr.admin_name, cr.reply_message, c.message as original_comment
            FROM comment_replies cr
            JOIN comments c ON cr.comment_id = c.id
            WHERE c.user_id = ? AND cr.created_at = ?
            LIMIT 1
        ";
        $stmt = $conn->prepare($latest_query);
        $stmt->execute([$user_id, $latestResponse]);
        $latestResponseDetails = $stmt->fetch();
    }
    
    // Update last check time
    $_SESSION['last_notification_check'] = date('Y-m-d H:i:s');
    
    echo json_encode([
        'success' => true,
        'hasNewResponses' => $hasNewResponses,
        'newCount' => $newCount,
        'latestResponse' => $latestResponseDetails,
        'lastCheck' => $lastCheck
    ]);
    
} catch (Exception $e) {
    error_log("Error checking for new responses: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>