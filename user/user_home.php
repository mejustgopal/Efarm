<?php
session_start();
if(!isset($_SESSION['users_id'])) {
    header('Location: ../login/login.php');
} else {
    require_once '../config.php';
}

$cart_count = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += intval($item['qty']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Welcome | <?php echo $_SESSION['user'] ?></title>
	<link rel="stylesheet" href="../css/style.css">    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Welcome Back, <?php echo $_SESSION['user']; ?></p>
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
                <li><a href="user_home.php" class="navbar-link active">Home</a></li>
                <li><a href="view_wishlist.php" class="navbar-link">WishList</a></li>
                <li><a href="item.php" class="navbar-link">All Items</a></li>
                <li><a href="cart.php" class="navbar-link" style="font-weight:bold;">Cart🛒(<?php echo $cart_count; ?>)</a></li>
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

    <!-- Category Grid -->
    <div class="category-grid">
        <a href="view.php?choice=FERTILIZER" class="category-card">
            <span>🌱 FERTILIZER</span>
        </a>
        <a href="view.php?choice=HERBICIDE" class="category-card">
            <span>🌿 HERBICIDE</span>
        </a>
        <a href="view.php?choice=INSECTICIDES" class="category-card">
            <span>🐛 INSECTICIDES</span>
        </a>
        <a href="view.php?choice=PESTICIDES" class="category-card">
            <span>🦟 PESTICIDES</span>
        </a>
        <a href="view.php?choice=SPICES" class="category-card">
            <span>🌶️ SPICES</span>
        </a>
        <a href="view.php?choice=VEGETABLE" class="category-card">
            <span>🥬 VEGETABLE</span>
        </a>
        <a href="view.php?choice=FRUIT" class="category-card">
            <span>🍎 FRUIT</span>
        </a>
        <a href="view.php?choice=WAGON" class="category-card">
            <span>🚜 WAGON</span>
        </a>
        <a href="view.php?choice=TOOLS" class="category-card">
            <span>🔧 TOOLS</span>
        </a>
        <a href="view.php?choice=MOTOR" class="category-card">
            <span>⚙️ MOTOR</span>
        </a>
        <a href="view.php?choice=EARTHMOVER" class="category-card">
            <span>🏗️ EARTHMOVER</span>
        </a>
        <a href="view.php?choice=TRACTOR" class="category-card">
            <span>🚜 TRACTOR</span>
        </a>
        <a href="view.php?choice=HARVESTER" class="category-card">
            <span>🌾 HARVESTER</span>
        </a>
        <a href="view.php?choice=SPRAYER" class="category-card">
            <span>💦 SPRAYER</span>
        </a>
        <a href="view.php?choice=OTHER" class="category-card">
            <span>📦 OTHER</span>
        </a>
    </div>
</body>
</html>