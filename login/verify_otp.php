<?php
session_start();

// Make sure session exists
if(!isset($_SESSION['reset_otp']) || !isset($_SESSION['reset_user_id'])) {
    header('Location: reset.php');
    exit();
}

$error = '';

// Quick check if already expired before submission
if(time() > $_SESSION['otp_expiry']) {
    $error = "This verification code has expired. Please click 'Resend Code'.";
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(time() > $_SESSION['otp_expiry']) {
        $error = "Wait! The OTP expired. Click 'Resend Code'.";
    } else {
        $entered_otp = trim($_POST['otp_code']);
        
        if($entered_otp == $_SESSION['reset_otp']) {
            // Success!
            $_SESSION['otp_verified'] = true;
            header('Location: change_password.php');
            exit();
        } else {
            // Failed Attempt Logic
            if (!isset($_SESSION['otp_attempts'])) { $_SESSION['otp_attempts'] = 0; }
            $_SESSION['otp_attempts']++;
            
            if($_SESSION['otp_attempts'] >= 3) {
                // Brute-force limit reached
                unset($_SESSION['reset_otp']);
                unset($_SESSION['reset_user_id']);
                unset($_SESSION['otp_expiry']);
                unset($_SESSION['otp_attempts']);
                $_SESSION['tmp'] = "Security System Action: Too many failed attempts. Your reset request was permanently cancelled.";
                header('Location: reset.php');
                exit();
            } else {
                $retries = 3 - $_SESSION['otp_attempts'];
                $error = "Incorrect code. You have " . $retries . " attempts left before lockout.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - E-FARM</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">OTP Security Verification</p>
    </div>

    <div class="container" style="max-width: 500px; margin-top: var(--space-8); margin-bottom: var(--space-12);">
        <div class="glass-card" style="box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.2);">
            <h2 class="text-center mb-6">Enter Verification Code</h2>
            
            <?php
            // Mock SMS Notification Simulation
            if(isset($_SESSION['otp_alert'])) {
                echo '<div class="alert alert-success" style="font-family: monospace; font-weight: bold; font-size: 15px;">📱 ' . $_SESSION['otp_alert'] . '</div>';
                unset($_SESSION['otp_alert']); // Only show once
            }
            ?>
            
            <?php if(!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <p class="text-center mb-6" style="color: var(--color-neutral-600);">We've sent a 6-digit verification code to your registered mobile number and email.</p>

            <form method="post" action="verify_otp.php">
                <div class="form-group">
                    <label for="otp_code" class="form-label" style="text-align: center;">6-Digit OTP</label>
                    <input type="text" id="otp_code" name="otp_code" class="form-input text-center" style="font-size: 28px; letter-spacing: 0.3em; font-weight: 800; padding-left: 20px;" placeholder="------" required minlength="6" maxlength="6" pattern="[0-9]+" autofocus autocomplete="off">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-4); margin-top: var(--space-4);">
                    Verify Identity & Continue
                </button>

                <div class="text-center" style="margin-top: var(--space-4);">
                    <button type="button" id="resendBtn" class="btn btn-ghost btn-sm" onclick="resendOTP()" disabled>Resend Code (30s)</button>
                    <a href="login.php" class="btn btn-ghost btn-sm" style="margin-left: var(--space-2); border-color: transparent;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Live Timer Controller Script -->
    <script>
        let countdown = 30;
        let timerId;
        const resendBtn = document.getElementById('resendBtn');

        function startTimer() {
            countdown = 30;
            resendBtn.disabled = true;
            
            timerId = setInterval(() => {
                countdown--;
                if(countdown <= 0) {
                    clearInterval(timerId);
                    resendBtn.innerText = "Resend Code";
                    resendBtn.disabled = false;
                } else {
                    resendBtn.innerText = `Resend Code (${countdown}s)`;
                }
            }, 1000);
        }

        function resendOTP() {
            if(resendBtn.disabled) return;
            resendBtn.innerText = "Sending...";
            resendBtn.disabled = true;

            fetch('resend_otp.php')
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        // Reload page to show the new Mock SMS banner cleanly
                        window.location.reload();
                    } else {
                        alert(data.message || 'Error sending OTP');
                        window.location.href = 'reset.php';
                    }
                })
                .catch(err => {
                    console.error(err);
                    resendBtn.disabled = false;
                    resendBtn.innerText = "Resend Code";
                });
        }

        // Start countdown immediately upon viewing the Verification screen
        window.onload = function() {
            startTimer();
        };
    </script>
</body>
</html>
