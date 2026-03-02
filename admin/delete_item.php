<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['usr'])) {
    header('Location: login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $_SESSION['usr']; ?> - Delete Product</title>
    <link rel="stylesheet" href="../css/style.css">    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM ADMIN</h1>
        <p class="hero-subtitle">Delete Product</p>
    </div>

    <!-- Search Bar -->
    <div class="container">
        <div class="flex justify-center mb-6">
            <form method="post" action="search.php" class="search-wrapper">
                <input type="text" name="search" placeholder="Enter the product name here..." class="search-input">
                <button type="submit" name="submit" class="btn btn-primary btn-sm search-btn">Submit</button>
            </form>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="admin_home.php" class="navbar-brand">E-FARM Admin</a>
            <ul class="navbar-menu">
                <li><a href="admin_home.php" class="navbar-link">Home</a></li>
                <li><a href="insert_item.php" class="navbar-link">Add Item</a></li>
                <li><a href="insert_user.php" class="navbar-link">Add User</a></li>
                <li><a href="view_item.php" class="navbar-link active">Manage Products</a></li>
                <li><a href="view_user.php" class="navbar-link">Manage Users</a></li>
                <li><a href="a_logout.php" class="navbar-link">Log Out</a></li>
                <li>
                    <button class="btn btn-ghost btn-sm theme-toggle-btn" aria-label="Toggle Theme" style="border:none;">
                        <span class="icon-sun">☀️</span>
                        <span class="icon-moon">🌙</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Delete Confirmation -->
    <div class="container" style="max-width: 600px; margin-top: var(--space-8);">
        <div class="glass-card" style="border: 2px solid var(--color-error);">
            <h2 class="text-center mb-6" style="color: var(--color-error);">⚠️ Delete Product</h2>
            
            <div class="alert alert-error" style="margin-bottom: var(--space-6);">
                <strong>Warning:</strong> This action cannot be undone. The product will be permanently deleted from the database.
            </div>
            
            <?php $items_id = $_GET['items_id']; ?>
            
            <form method="post" action="delete_item_connection.php">
                <div class="form-group">
                    <label for="items_id" class="form-label">Item ID</label>
                    <input type="text" id="items_id" name="items_id" class="form-input" readonly value="<?php echo $items_id; ?>">
                </div>

                <p class="text-center" style="font-size: var(--font-size-lg); color: var(--color-error); margin: var(--space-6) 0;">
                    Are you sure you want to delete this product?
                </p>

                <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-ghost" style="border-color: var(--color-error); color: var(--color-error);">Delete Product</button>
                    <a href="view_item.php"><button type="button" class="btn btn-primary">Cancel</button></a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>