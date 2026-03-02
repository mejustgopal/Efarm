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
	<title><?php echo $_SESSION['usr']; ?> - Product Details</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM ADMIN</h1>
        <p class="hero-subtitle">Product Details</p>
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

    <!-- Product Details -->
    <div class="container" style="max-width: 900px; margin-top: var(--space-8);">
        <div class="glass-card">
            <h2 class="text-center mb-6">📦 Product Details</h2>
            
            <div class="table-container">
                <table class="table">
<?php
try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}

$items_id = $_GET['items_id'];
$sql = "SELECT * from items where items_id=$items_id;";
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><th>Item ID</th><td>".$row['items_id']."</td></tr>";
        echo "<tr><th>Item Name</th><td>".$row['name']."</td></tr>";
        echo "<tr><th>Product Brand</th><td>".$row['brand']."</td></tr>";
        echo "<tr><th>Description</th><td>".$row['description']."</td></tr>";
        echo "<tr><th>Type</th><td>".$row['types']."</td></tr>";
        echo "<tr><th>Price</th><td>₹".$row['price']."</td></tr>";
        echo "<tr><th>Stock</th><td>".$row['stock']." units</td></tr>";
        
        $pathx = "image/";
        $file = $row["img"];
        echo "<tr><th>Image</th><td>";
        echo '<img src="'.$pathx.$file.'" style="width: 200px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">';
        echo "</td></tr>";
    }
}
?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>