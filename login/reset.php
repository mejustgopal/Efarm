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
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Reset Your Password</p>
    </div>

    <!-- Reset Form -->
    <div class="container" style="max-width: 500px; margin-top: var(--space-8); margin-bottom: var(--space-12);">
        <div class="glass-card">
            <h2 class="text-center mb-6">🔒 Forgot Password</h2>
            <p class="text-center mb-6" style="color: var(--color-neutral-600);">Enter your email and mobile number to reset your password</p>
            
            <?php
            if(isset($_SESSION['tmp'])) {
                echo '<div class="alert alert-error">'.$_SESSION['tmp'].'</div>';
                unset($_SESSION['tmp']);
            }
            ?>
            
            <form method="post" action="reset_connection.php">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email" required autofocus>
                </div>

                <div class="form-group">
                    <label for="mobile" class="form-label">Mobile Number</label>
                    <input type="text" id="mobile" name="mobile" class="form-input" placeholder="10-digit mobile number" required minlength="10" maxlength="10" pattern="[0-9]+">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-4);">
                    Submit
                </button>

                <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
                    <a href="login.php" class="btn btn-secondary">Login</a>
                    <a href="../signup/signup.php" class="btn btn-ghost">Sign Up</a>
                    <a href="../index.php" class="btn btn-ghost">Home</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>