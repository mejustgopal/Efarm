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
	<title>Edit Item - E-FARM Admin</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM ADMIN</h1>
        <p class="hero-subtitle">Edit Product</p>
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
                <li><a href="admin_home.php" class="navbar-link">Dashboard</a></li>
                <li><a href="insert_item.php" class="navbar-link">Add Item</a></li>
                <li><a href="insert_user.php" class="navbar-link">Add User</a></li>
                <li><a href="view_item.php" class="navbar-link active">Manage Products</a></li>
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

    <!-- Edit Form -->
    <div class="container" style="max-width: 700px; margin-top: var(--space-8);">
        <div class="glass-card">
            <h2 class="text-center mb-6">✏️ Edit Product</h2>
            
<?php
$items_id = $_GET['items_id'];

try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}

$sql1 = "SELECT * from items where items_id='$items_id'";
$result1 = mysqli_query($conn, $sql1);
$resultCheck1 = mysqli_num_rows($result1);

if($resultCheck1 > 0) {
    while ($row = mysqli_fetch_assoc($result1)) {
        $u1 = $row['name'];
        $u2 = $row['brand'];
        $u3 = $row['description'];
        $u4 = $row['types'];
        $u5 = $row['price'];
        $u6 = $row['stock'];
    }
}
?>
            
            <form method="post" action="edit_item_connection.php">
                <div class="form-group">
                    <label for="items_id" class="form-label">Item ID</label>
                    <input type="text" id="items_id" name="items_id" class="form-input" readonly value="<?php echo $items_id; ?>">
                </div>

                <div class="form-group">
                    <label for="name" class="form-label">Item Name</label>
                    <input type="text" id="name" name="name" class="form-input" value="<?php echo $u1; ?>" required pattern="[a-zA-Z0-9 ]+" autofocus>
                </div>

                <div class="form-group">
                    <label for="brand" class="form-label">Product Brand</label>
                    <input type="text" id="brand" name="brand" class="form-input" value="<?php echo $u2; ?>" required pattern="[a-zA-z ]+" title="No Numbers">
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" id="description" name="description" class="form-input" value="<?php echo $u3; ?>" pattern="[a-zA-z0-9._ ]+" title="No special characters" required>
                </div>

                <div class="form-group">
                    <label for="types" class="form-label">Types</label>
                    <input list="types" id="types" name="types" class="form-input" value="<?php echo $u4; ?>" placeholder="Select From List" required pattern="[A-Z]+" title="Capital Letters Only">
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
                    <input type="number" id="price" name="price" class="form-input" value="<?php echo $u5; ?>" min="1" required>
                </div>

                <div class="form-group">
                    <label for="stock" class="form-label">Stock</label>
                    <input type="number" id="stock" name="stock" class="form-input" value="<?php echo $u6; ?>" min="1" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    UPDATE ITEM
                </button>
            </form>
        </div>
    </div>
</body>
</html>
