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
    // Get the last check time from session, or use current time minus 1 minute as default
    $lastCheck = $_SESSION['last_response_check'] ?? date('Y-m-d H:i:s', strtotime('-1 minute'));
    
    // Count new responses since last check
    $new_responses_query = "
        SELECT COUNT(*) as new_count
        FROM comment_replies cr
        JOIN comments c ON cr.comment_id = c.id
        WHERE c.user_id = ? AND cr.created_at > ?
    ";
    
    $stmt = $conn->prepare($new_responses_query);
    $stmt->execute([$user_id, $lastCheck]);
    $result = $stmt->fetch();
    
    $newCount = (int)$result['new_count'];
    $hasNewResponses = $newCount > 0;
    
    // Update last check time
    $_SESSION['last_response_check'] = date('Y-m-d H:i:s');
    
    echo json_encode([
        'success' => true,
        'hasNewResponses' => $hasNewResponses,
        'newCount' => $newCount,
        'lastCheck' => $lastCheck
    ]);
    
} catch (Exception $e) {
    error_log("Error checking for new responses: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>