<?php
    session_start();
    require_once '../config.php';
    if(!isset($_SESSION['users_id']))
    {
    	header('Location: ../login/login.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Quick Buy | E-FARM</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Quick Purchase</p>
    </div>

    <!-- Search Bar -->
    <div class="container">
        <div class="flex justify-center mb-6">
            <form method="post" action="search.php" class="search-wrapper">
                <input type="text" name="search" placeholder="Search for products..." class="search-input">
                <button type="submit" name="submit" class="btn btn-primary btn-sm search-btn">Search</button>
            </form>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="user_home.php" class="navbar-brand">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="user_home.php" class="navbar-link">Home</a></li>
                <li><a href="view_wishlist.php" class="navbar-link">WishList</a></li>
                <li><a href="item.php" class="navbar-link">All Items</a></li>
                <li><a href="purchase.php" class="navbar-link active">Purchase</a></li>
                <li><a href="user_order.php" class="navbar-link">My Orders</a></li>
                <li><a href="user.php" class="navbar-link">My Account</a></li>
                <li><a href="u_logout.php" class="navbar-link">Logout</a></li>
                <li>
                    <button class="btn btn-ghost btn-sm theme-toggle-btn" aria-label="Toggle Theme" style="border:none;">
                        <span class="icon-sun">☀️</span>
                        <span class="icon-moon">🌙</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container" style="max-width: 500px; margin-top: var(--space-16);">
        <div class="glass-card text-center">
            <h2 class="mb-6">🛍️ Buy Directly</h2>
            <form action="buy.php" method="POST">
                <div class="form-group">
                    <label for="items_id" class="form-label" style="text-align: left;">Item ID</label>
                    <input type="number" id="items_id" name="items_id" class="form-input" autofocus required readonly value="<?php echo $_SESSION['items_id'] ?? ''; ?>">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: var(--space-4);">
                    BUY NOW
                </button>
            </form>
            
            <div class="mt-6">
                <a href="item.php" class="btn btn-ghost btn-sm">Cancel</a>
            </div>
        </div>
    </div>
</body>
</html>