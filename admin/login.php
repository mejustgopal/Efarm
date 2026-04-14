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
                <div class="form-group" style="margin-bottom:16px;">
                    <label for="username" class="form-label" style="font-weight:700; color:var(--color-neutral-400); font-size:12px; text-transform:uppercase; letter-spacing:0.5px;">Username</label>
                    <input type="text" id="username" name="username" class="form-input" style="padding:12px 16px; border-radius:12px; width:100%;" placeholder="Admin identifier" autofocus required>
                </div>

                <div class="form-group" style="margin-bottom:24px;">
                    <label for="password" class="form-label" style="font-weight:700; color:var(--color-neutral-400); font-size:12px; text-transform:uppercase; letter-spacing:0.5px;">Password</label>
                    <input type="password" id="password" name="password" class="form-input" style="padding:12px 16px; border-radius:12px; width:100%;" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:14px; border-radius:12px; border:none; font-weight:800; font-size:15px; cursor:pointer; margin-bottom:20px; box-shadow:0 4px 12px rgba(16,185,129,0.2);">
                    Sign In to Dashboard
                </button>

                <div class="text-center">
                    <a href="../index.php" style="font-size:13px; font-weight:700; color:var(--color-neutral-400); text-decoration:none;">← Back to E-FARM Home</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>