<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login - E-FARM</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
	<script src="../js/theme.js"></script>
</head>
<body>
    <!-- Theme Toggle Button -->
    <div style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
        <button class="theme-toggle-btn" aria-label="Toggle Theme">
            <span class="icon-sun">☀️</span>
            <span class="icon-moon">🌙</span>
        </button>
    </div>

    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Login to Your Account</p>
    </div>

    <!-- Login Form -->
    <div class="container" style="max-width: 500px; margin-top: var(--space-8);">
        <div class="glass-card">
            <h2 class="text-center mb-6">Welcome Back</h2>
            
            <?php
            session_start();
            if(isset($_SESSION['tmp'])) {
                echo '<div class="alert alert-error">'.$_SESSION['tmp'].'</div>';
                unset($_SESSION['tmp']);
            }
            ?>
            
            <form action="login_connection.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-4);">
                    Login
                </button>

                <div class="flex flex-col gap-4 text-center">
                    <a href="reset.php" class="btn btn-ghost">Forgot Password?</a>
                    <div style="display: flex; gap: var(--space-4); justify-content: center;">
                        <a href="../signup/signup.php" class="btn btn-secondary">Sign Up</a>
                        <a href="../index.php" class="btn btn-ghost">Home</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>