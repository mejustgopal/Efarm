<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['users_id'])) {
    header('Location: ../login/login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $_SESSION['user'] ?> | Product Details</title>
	<link rel="stylesheet" href="../css/style.css">    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Product Details</p>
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

    <!-- Product Details -->
    <div class="container" style="max-width: 900px; margin-top: var(--space-8);">
        <div class="glass-card">
<?php
require_once __DIR__ . '/../config.php';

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
        $pathx = "../admin/image/";
        $file = $row["img"];
        
        echo '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-8); margin-bottom: var(--space-6);">';
        echo '<div style="text-align: center;">';
        echo '<img src="'.$pathx.$file.'" style="width: 100%; max-width: 400px; border-radius: var(--radius-xl); box-shadow: var(--shadow-lg);">';
        echo '</div>';
        echo '<div>';
        echo '<h2 style="margin-bottom: var(--space-4);">'.$row['name'].'</h2>';
        echo '<p style="color: var(--color-neutral-600); margin-bottom: var(--space-2);"><strong>Brand:</strong> '.$row['brand'].'</p>';
        echo '<p style="color: var(--color-neutral-600); margin-bottom: var(--space-2);"><strong>Type:</strong> '.$row['types'].'</p>';
        echo '<p style="font-size: var(--font-size-2xl); color: var(--color-primary-600); font-weight: var(--font-weight-bold); margin: var(--space-4) 0;">₹'.$row['price'].'</p>';
        echo '<p style="color: var(--color-neutral-600); margin-bottom: var(--space-2);"><strong>Stock:</strong> '.$row['stock'].' units</p>';
        echo '<p style="color: var(--color-neutral-700); margin-bottom: var(--space-6);">'.$row['description'].'</p>';
        echo '</div>';
        echo '</div>';
    }
}

// Reviews
$sql1 = "SELECT * from sales where items_id='$items_id'";
$result1 = mysqli_query($conn, $sql1);
$resultCheck1 = mysqli_num_rows($result1);

if($resultCheck1 > 0) {
    echo '<div style="border-top: 2px solid var(--color-neutral-200); padding-top: var(--space-6); margin-top: var(--space-6);">';
    echo '<h3 style="margin-bottom: var(--space-4);">⭐ Customer Reviews</h3>';
    while ($row = mysqli_fetch_assoc($result1)) {
        if(!empty($row['review'])) {
            echo '<div class="alert alert-info" style="margin-bottom: var(--space-3);">'.$row['review'].'</div>';
        }
    }
    echo '</div>';
}

$_SESSION['items_id'] = $items_id;
?>
            <div style="display: flex; gap: var(--space-4); justify-content: center; margin-top: var(--space-8); flex-wrap: wrap;">
                <a href="wishlist.php?items_id=<?php echo $_SESSION['items_id']; ?>">
                    <button class="btn btn-secondary btn-lg">❤️ Add to Wishlist</button>
                </a>
                <a href="buy_directly.php?items_id=<?php echo $_SESSION['items_id']; ?>">
                    <button class="btn btn-primary btn-lg">🛒 Buy Now</button>
                </a>
            </div>
        </div>
    </div>
</body>
</html>