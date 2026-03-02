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
	<title>Wishlist | <?php echo $_SESSION['user'] ?></title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Adding to Wishlist</p>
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
                <li><a href="view_wishlist.php" class="navbar-link active">WishList</a></li>
                <li><a href="item.php" class="navbar-link">All Items</a></li>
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

    <div class="container" style="max-width: 600px; margin-top: var(--space-16);">
        <div class="glass-card text-center">
<?php
try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die('<div class="alert alert-error">Connection failed: ' . $e->getMessage() . '</div>');
}

$items_id = $_SESSION['items_id'] ?? null;
$users_id = $_SESSION['users_id'];

if (!$items_id) {
    echo '<h3 style="color: var(--color-error);">No item selected!</h3>';
    echo '<a href="item.php" class="btn btn-primary mt-6">Browse Items</a>';
} else {
    // Avoid duplicate wishlist items
    $sql_check = "SELECT * from wishlist where items_id='$items_id' and users_id='$users_id';";
    $result_check = mysqli_query($conn, $sql_check);
    
    if(mysqli_num_rows($result_check) > 0){
        $_SESSION['tmp'] = "Item is already in your wishlist!";
        header("Location: view_wishlist.php");
        exit;
    }

    $sql_insert = "INSERT INTO `wishlist` (`items_id`, `users_id`) VALUES ('$items_id', '$users_id')";
    if (mysqli_query($conn, $sql_insert)) {
        $_SESSION['tmp'] = "Item added to wishlist successfully!";
        header('Location: view_wishlist.php');
        exit;
    } else {
        echo '<h3 style="color: var(--color-error);">Error adding to wishlist</h3>';
        echo '<p class="mt-4">'.$conn->error.'</p>';
        echo '<a href="item.php" class="btn btn-primary mt-6">Back to Shop</a>';
    }
}
?>
        </div>
    </div>
</body>
</html>