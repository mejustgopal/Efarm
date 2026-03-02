<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Verification - E-FARM</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="../index.php" class="navbar-brand">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="../index.php" class="navbar-link">Home</a></li>
                <li><a href="../item.php" class="navbar-link">All Items</a></li>
                <li><a href="../login/login.php" class="navbar-link">Login</a></li>
                <li><a href="../signup/signup.php" class="navbar-link">Register</a></li>
                <li><a href="login.php" class="navbar-link active">Admin</a></li>
                <li>
                    <button class="btn btn-ghost btn-sm theme-toggle-btn" aria-label="Toggle Theme" style="border:none;">
                        <span class="icon-sun">☀️</span>
                        <span class="icon-moon">🌙</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Verification Form -->
    <div class="container" style="max-width: 500px; margin-top: var(--space-8);">
        <div class="glass-card">
            <h2 class="text-center mb-6">🔒 Admin Login</h2>
            
            <?php
            session_start();
            if(isset($_SESSION['tmp'])) {
                echo '<div class="alert alert-error">'.$_SESSION['tmp'].'</div>';
                unset($_SESSION['tmp']);
            }
            ?>
            
            <form action="admin_home.php" method="POST">
                <div class="form-group">
                    <label for="CODE" class="form-label">Admin Access Code</label>
                    <input type="password" id="CODE" name="CODE" class="form-input" placeholder="Enter admin code" autofocus required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-bottom: var(--space-4);">
                    Enter Admin Panel
                </button>

                <div class="text-center">
                    <a href="../index.php" class="btn btn-ghost">Back to Home</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>