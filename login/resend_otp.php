<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['reset_user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Your session has completely expired. Please start over.']);
    exit();
}

// Generate new OTP
$otp = rand(100000, 999999);
        
// Reset session counters 
$_SESSION['reset_otp'] = $otp;
$_SESSION['otp_expiry'] = time() + (5 * 60); // 5 minutes strict restart
$_SESSION['otp_attempts'] = 0; // Completely reset brute-force counter on a new code request

// Mock SMS message for the User Interface
$_SESSION['otp_alert'] = "Mock SMS Regenerated: Your fresh E-FARM Reset Code is " . $otp . ". Valid for 5 min.";

echo json_encode(['success' => true]);
exit();
?>
