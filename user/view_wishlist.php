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
	<title>Wishlist | <?php echo $_SESSION['user']; ?></title>
    <link rel="stylesheet" href="../css/style.css">    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">My Wishlist</p>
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

    <!-- Alert Messages -->
    <?php
    if(isset($_SESSION['tmp'])) {
        echo '<div class="container"><div class="alert alert-success">'.$_SESSION['tmp'].'</div></div>';
        unset($_SESSION['tmp']);
    }
    ?>

    <!-- Wishlist Table -->
    <div class="table-container">
        <h2 class="text-center mb-6">❤️ My Wishlist</h2>
        <table class="table">
<?php
require_once __DIR__ . '/../config.php';

$u = $_SESSION['users_id'];

if($_SERVER["REQUEST_METHOD"] == "GET") {
    try {
        $conn = getDbConnection();
    } catch (Exception $e) {
        die("Connection failed: " . $e->getMessage());
    }
    
    $sql = "SELECT * from wishlist where users_id=$u";
    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);
    
    if($resultCheck > 0) {
        echo "<thead><tr>";
        echo "<th>Item ID</th>";
        echo "<th>Name</th>";
        echo "<th>Brand</th>";
        echo "<th>Description</th>";
        echo "<th>Type</th>";
        echo "<th>Price</th>";
        echo "<th>Stock</th>";
        echo "<th>Image</th>";
        echo "<th>Actions</th>";
        echo "</tr></thead><tbody>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['items_id']."</td>";
            $items_id = $row['items_id'];
            
            // Get item details
            $sql1 = "SELECT * from items where items_id=$items_id";
            $result1 = mysqli_query($conn, $sql1);
            $resultCheck1 = mysqli_num_rows($result1);
            
            if($resultCheck1 > 0) {
                while ($row1 = mysqli_fetch_assoc($result1)) {
                    echo "<td>".$row1['name']."</td>";
                    echo "<td>".$row1['brand']."</td>";
                    echo "<td>".$row1['description']."</td>";
                    echo "<td>".$row1['types']."</td>";
                    echo "<td>₹".$row1['price']."</td>";
                    echo "<td>".$row1['stock']."</td>";
                    
                    $pathx = "../admin/image/";
                    $file = $row1["img"];
                    echo "<td>";
                    echo '<img src="'.$pathx.$file.'" height="100" width="100" style="border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">';
                    echo "</td>";
                }
            }
            
            echo '<td style="display: flex; gap: var(--space-2); flex-wrap: wrap; justify-content: center;">';
            echo '<a href="item_individual.php?items_id='.$items_id.'"><button class="btn btn-primary btn-sm">View</button></a>';
            echo '<a href="wishlist_delete.php?items_id='.$items_id.'"><button class="btn btn-ghost btn-sm" style="border-color: var(--color-error); color: var(--color-error);">Remove</button></a>';
            echo '</td></tr>';
        }
        echo "</tbody>";
    } else {
        echo "<tbody><tr><td colspan='9' style='text-align: center; padding: var(--space-16); color: var(--color-neutral-500);'>";
        echo "Your wishlist is empty. <a href='item.php' style='color: var(--color-primary-600);'>Browse products</a> to add items!";
        echo "</td></tr></tbody>";
    }
}
?>
        </table>
    </div>
</body>
</html>
