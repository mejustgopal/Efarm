<?php
session_start();
require_once __DIR__ . '/../config.php';

// Must be logged in
if(!isset($_SESSION['users_id'])) {
    header('Location: ../login/login.php');
    exit();
}

// Only accept POST
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: user_order.php');
    exit();
}

$sales_id = isset($_POST['sales_id']) ? intval($_POST['sales_id']) : 0;
$review = isset($_POST['review']) ? trim($_POST['review']) : '';
$rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;

// Validate
if($sales_id === 0 || $rating < 1 || $rating > 5) {
    $_SESSION['tmp_error'] = "Please select a star rating (1-5).";
    header('Location: user_order.php');
    exit();
}

try {
    $conn = getDbConnection();
    
    // Verify this order belongs to the logged-in user AND is delivered (status=5)
    $check = $conn->prepare("SELECT sales_id FROM sales WHERE sales_id = ? AND users_id = ? AND status = 5");
    $check->bind_param("ii", $sales_id, $_SESSION['users_id']);
    $check->execute();
    $result = $check->get_result();
    
    if($result->num_rows === 0) {
        $_SESSION['tmp_error'] = "You can only review delivered orders.";
        header('Location: user_order.php');
        exit();
    }
    
    // Update review and rating
    $stmt = $conn->prepare("UPDATE sales SET review = ?, rating = ? WHERE sales_id = ? AND users_id = ?");
    $stmt->bind_param("siii", $review, $rating, $sales_id, $_SESSION['users_id']);
    $stmt->execute();
    
    $_SESSION['tmp'] = "Review submitted successfully! Thank you for your feedback.";
    header('Location: user_order.php');
    exit();
    
} catch (Exception $e) {
    $_SESSION['tmp_error'] = "Something went wrong. Please try again.";
    header('Location: user_order.php');
    exit();
}
?>