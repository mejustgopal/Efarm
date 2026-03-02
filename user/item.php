<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['users_id'])) {
    header('Location: ../login/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>All Items | <?php echo $_SESSION['user'] ?></title>
    <link rel="stylesheet" href="../css/style.css">    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Browse All Products</p>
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
                <li><a href="item.php" class="navbar-link active">All Items</a></li>
                <li><a href="purchase.php" class="navbar-link">Purchase</a></li>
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

    <!-- Items Table -->
    <div class="table-container">
        <h2 class="text-center mb-6">All Products</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
<?php
try {
    $conn = getDbConnection();
    
    $sql = "SELECT * from items;";
    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);
    
    if($resultCheck > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>".$row['items_id']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['brand']."</td>";
        echo "<td>".$row['description']."</td>";
        echo "<td>".$row['types']."</td>";
        echo "<td>₹".$row['price']."</td>";
        echo "<td>".$row['stock']."</td>";
        
        $pathx = "../admin/image/";
        $file = $row["img"];
        echo "<td>";
        echo '<img src="'.$pathx.$file.'" height="100" width="100" style="border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">';
        echo "</td>";
        
        echo '<td><a href="item_individual.php?items_id='.$row['items_id'].'"><button class="btn btn-primary btn-sm">View Details</button></a></td>';
        echo "</tr>";
    }
    } else {
        echo "<tr><td colspan='9' class='text-center'>No items available</td></tr>";
    }
} catch (Exception $e) {
    echo "<tr><td colspan='9' class='text-center' style='color: var(--color-error);'>Error loading items</td></tr>";
}
?>
            </tbody>
        </table>
    </div>
</body>
</html>