<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Sign Up - E-FARM</title>
	<link rel="stylesheet" href="../css/style.css">
	<link rel="stylesheet" href="../css/dark-theme.css">
	<script src="../js/theme.js"></script>
</head>
<body>
    <!-- Simple Navigation with Theme Toggle -->
    <div style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
        <button class="theme-toggle-btn" aria-label="Toggle Theme">
            <span class="icon-sun">☀️</span>
            <span class="icon-moon">🌙</span>
        </button>
    </div>

    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Create Your Account</p>
    </div>

    <!-- Signup Form -->
    <div class="container" style="max-width: 500px; margin-top: var(--space-8); margin-bottom: var(--space-12);">
        <div class="glass-card">
            <h2 class="text-center mb-6">Join E-FARM Today</h2>
            
            <?php
            session_start();
            if(isset($_SESSION['tmp10'])) {
                echo '<div class="alert alert-error">'.$_SESSION['tmp10'].'</div>';
                unset($_SESSION['tmp10']);
            }
            ?>
            
            <form method="post" action="signup_connection.php">
                <div class="form-group">
                    <label for="firstname" class="form-label">First Name</label>
                    <input type="text" id="firstname" name="firstname" class="form-input" required pattern="[A-Za-z_]+" title="No Numbers and Spaces (Use _)" autofocus>
                </div>

                <div class="form-group">
                    <label for="lastname" class="form-label">Last Name</label>
                    <input type="text" id="lastname" name="lastname" class="form-input" required pattern="[A-Za-z_]+" title="No Numbers and Spaces (Use _)">
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" required>
                </div>

                <div class="form-group">
                    <label for="mobile" class="form-label">Mobile Number</label>
                    <input type="text" id="mobile" name="mobile" class="form-input" required minlength="10" maxlength="10" pattern="[0-9]+" placeholder="10-digit mobile number">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-input" required minlength="6" pattern="[^' ']+" title="No Spaces" placeholder="Minimum 6 characters">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-4);">
                    Sign Up
                </button>

                <div style="display: flex; gap: var(--space-4); justify-content: center;">
                    <a href="../login/login.php" class="btn btn-secondary">Login</a>
                    <a href="../index.php" class="btn btn-ghost">Home</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>