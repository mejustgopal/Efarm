<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Forgot Password - E-FARM</title>
	<link rel="stylesheet" href="../css/style.css">
	<link rel="stylesheet" href="../css/dark-theme.css">
	<script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Reset Your Password</p>
    </div>

    <!-- Reset Form -->
    <div class="container" style="max-width: 500px; margin-top: var(--space-8); margin-bottom: var(--space-12);">
        <div class="glass-card" style="box-shadow: 0 10px 30px -10px rgba(139, 92, 246, 0.2);">
            <h2 class="text-center mb-6">🔒 Forgot Password</h2>
            <p class="text-center mb-6" style="color: var(--color-neutral-600);">Enter your email and mobile number to receive a secure OTP</p>
            
            <?php
            if(isset($_SESSION['tmp'])) {
                echo '<div class="alert alert-error">'.$_SESSION['tmp'].'</div>';
                unset($_SESSION['tmp']);
            }
            ?>
            
            <form method="post" action="reset_connection.php">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="Enter your registered email" required autofocus>
                </div>

                <div class="form-group">
                    <label for="mobile" class="form-label">Mobile Number</label>
                    <input type="text" id="mobile" name="mobile" class="form-input" placeholder="10-digit mobile number" required minlength="10" maxlength="10" pattern="[0-9]+">
                </div>

                <div class="alert" style="background: rgba(0,0,0,0.02); margin-bottom: var(--space-6); font-size: var(--font-size-sm); color: var(--color-neutral-600);">
                    We will send a 6-digit verification code to confirm your identity before allowing a password reset.
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-6);">
                    Send Reset Code
                </button>

                <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap; border-top: 1px solid rgba(0,0,0,0.05); padding-top: var(--space-4);">
                    <a href="login.php" class="btn btn-ghost btn-sm">Login</a>
                    <a href="../signup/signup.php" class="btn btn-ghost btn-sm">Sign Up</a>
                    <a href="../index.php" class="btn btn-ghost btn-sm">Home</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>