<?php
session_start();
require_once __DIR__ . '/../config.php';

// Check if they successfully passed OTP verification
if(!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true || !isset($_SESSION['reset_user_id'])) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif($password !== $confirm_password) {
        $error = "Passwords do not match. Please re-type carefully.";
    } else {
        try {
            $conn = getDbConnection();
            $user_id = $_SESSION['reset_user_id'];
            
            // In a production environment, password_hash() MUST be used here!
            $stmt = $conn->prepare("UPDATE `users` SET `password`=? WHERE `users_id`=?");
            $stmt->bind_param("si", $password, $user_id);
            $stmt->execute();
            
            // Clear all reset session variables tightly
            unset($_SESSION['reset_otp']);
            unset($_SESSION['reset_user_id']);
            unset($_SESSION['otp_verified']);
            
            $_SESSION['tmp'] = "Password successfully updated! You can now login.";
            header('Location: login.php');
            exit();
        } catch(Exception $e) {
            $error = "Failed to update password. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - E-FARM</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Create New Password</p>
    </div>

    <div class="container" style="max-width: 500px; margin-top: var(--space-8); margin-bottom: var(--space-12);">
        <div class="glass-card" style="box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.2);">
            <h2 class="text-center mb-6">Set New Password</h2>
            
            <?php if(!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" action="change_password.php">
                <div class="form-group">
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Min. 6 characters" required minlength="6" autofocus>
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" placeholder="Re-type new password" required>
                </div>

                <div class="alert" style="background: rgba(0,0,0,0.02); margin-bottom: var(--space-6); font-size: var(--font-size-sm); color: var(--color-neutral-600);">
                    Make sure it's at least 6 characters. Do not use a password from another site.
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-4);">
                    Save New Password
                </button>
            </form>
        </div>
    </div>
</body>
</html>
