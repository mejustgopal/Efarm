<?php
session_start();
if(!isset($_SESSION['users_id'])) {
    header('Location: ../login/login.php');
} else {
    require_once '../config.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $_SESSION['user'] ?> | Delete Account</title>
	<link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Delete Account</p>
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
                <li><a href="purchase.php" class="navbar-link">Purchase</a></li>
                <li><a href="user_order.php" class="navbar-link">My Orders</a></li>
                <li><a href="user.php" class="navbar-link active">My Account</a></li>
                <li><a href="u_logout.php" class="navbar-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Delete Confirmation -->
    <div class="container" style="max-width: 600px; margin-top: var(--space-8);">
        <div class="glass-card" style="border: 2px solid var(--color-error);">
            <h2 class="text-center mb-6" style="color: var(--color-error);">⚠️ Delete Account</h2>
            
            <div class="alert alert-error" style="margin-bottom: var(--space-6);">
                <strong>Warning:</strong> This action cannot be undone. All your data, orders, and wishlist items will be permanently deleted.
            </div>
            
            <form method="post" action="delete_connection.php">
                <div class="form-group">
                    <label for="users_id" class="form-label">User ID</label>
                    <input type="number" id="users_id" name="users_id" class="form-input" readonly value="<?php echo $_SESSION['users_id'] ?>">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Confirm Password</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password to confirm" required>
                </div>

                <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-ghost" style="border-color: var(--color-error); color: var(--color-error);">Delete My Account</button>
                    <a href="user.php"><button type="button" class="btn btn-primary">Cancel</button></a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
