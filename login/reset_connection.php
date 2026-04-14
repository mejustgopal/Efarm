<?php
session_start();
require_once __DIR__ . '/../config.php';

try {
    $conn = getDbConnection();

    // Prevent SQL injection by using prepared statements
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);

    $stmt = $conn->prepare("SELECT users_id FROM `users` WHERE `email`=? AND `mobile`=?");
    $stmt->bind_param("ss", $email, $mobile);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        
        // Generate a 6-digit OTP
        $otp = rand(100000, 999999);
        
        // Save OTP and user ID to session securely
        $_SESSION['reset_otp'] = $otp;
        $_SESSION['reset_user_id'] = $row['users_id'];
        
        // Advanced Security Initialization
        $_SESSION['otp_expiry'] = time() + (5 * 60); // 5 minutes strictly
        $_SESSION['otp_attempts'] = 0; // Initialize brute-force counter
        
        // Simulate sending an SMS
        // In a real production scenario, integrate an SMS Gateway API (like Twilio or AWS SNS) right here
        $_SESSION['otp_alert'] = "Mock SMS: Your fresh E-FARM Reset Code is " . $otp . ". Valid for 5 min.";
        
        header('Location: verify_otp.php');
        exit();
    } else {
        $_SESSION['tmp'] = "Invalid email or mobile number!";
        header('Location: reset.php');
        exit();
    }
} catch (Exception $e) {
    $_SESSION['tmp'] = "System error occurred.";
    header('Location: reset.php');
    exit();
}
?>