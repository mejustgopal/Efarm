<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['usr'])) {
    header('Location:login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $_SESSION['usr']; ?> - Add New Item</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM ADMIN</h1>
        <p class="hero-subtitle">Add New Product</p>
    </div>

    <!-- Search Bar -->
    <div class="container">
        <div class="flex justify-center mb-6">
            <form method="post" action="search.php" class="search-wrapper">
                <input type="text" name="search" placeholder="Search products..." class="search-input">
                <button type="submit" name="submit" class="btn btn-primary btn-sm search-btn">Search</button>
            </form>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="admin_home.php" class="navbar-brand">E-FARM Admin</a>
            <ul class="navbar-menu">
                <li><a href="admin_home.php" class="navbar-link">Dashboard</a></li>
                <li><a href="insert_item.php" class="navbar-link active">Add Item</a></li>
                <li><a href="insert_user.php" class="navbar-link">Add User</a></li>
                <li><a href="view_item.php" class="navbar-link">Manage Products</a></li>
                <li><a href="view_user.php" class="navbar-link">Manage Users</a></li>
                <li><a href="a_logout.php" class="navbar-link">Logout</a></li>
                <li>
                    <button class="btn btn-ghost btn-sm theme-toggle-btn" aria-label="Toggle Theme" style="border:none;">
                        <span class="icon-sun">☀️</span>
                        <span class="icon-moon">🌙</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Add Item Form -->
    <div class="container" style="max-width: 700px; margin-top: var(--space-8);">
        <div class="glass-card">
            <h2 class="text-center mb-6">Product Information</h2>
            <form method="post" action="insert_item_connection.php">
                <div class="form-group">
                    <label for="name" class="form-label">Item Name</label>
                    <input type="text" id="name" name="name" class="form-input" required pattern="[a-zA-Z0-9 ]+" autofocus>
                </div>

                <div class="form-group">
                    <label for="brand" class="form-label">Product Brand</label>
                    <input type="text" id="brand" name="brand" class="form-input" required pattern="[a-zA-z ]+" title="No Numbers">
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-textarea" pattern="[a-zA-z0-9. ]+" title="No special characters" required></textarea>
                </div>

                <div class="form-group">
                    <label for="types" class="form-label">Product Type</label>
                    <input list="types" id="types" name="types" class="form-input" placeholder="Select from list" required pattern="[A-Z]+" title="Capital Letters Only">
                    <datalist id="types">
                        <option value="FERTILIZER">
                        <option value="HERBICIDE">
                        <option value="INSECTICIDES">
                        <option value="PESTICIDES">
                        <option value="SPICES">
                        <option value="VEGETABLE">
                        <option value="FRUIT">
                        <option value="WAGON">
                        <option value="TOOLS">
                        <option value="MOTOR">
                        <option value="EARTHMOVER">
                        <option value="TRACTOR">
                        <option value="HARVESTER">
                        <option value="SPRAYER">
                        <option value="OTHER">
                    </datalist>
                </div>

                <div class="form-group">
                    <label for="price" class="form-label">Price (₹)</label>
                    <input type="number" id="price" name="price" class="form-input" min="1" required>
                </div>

                <div class="form-group">
                    <label for="stock" class="form-label">Stock Quantity</label>
                    <input type="number" id="stock" name="stock" class="form-input" min="1" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Add Product
                </button>
            </form>
        </div>
    </div>
</body>
</html>
