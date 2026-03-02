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
	<title>My Orders | <?php echo $_SESSION['user'] ?></title>
    <link rel="stylesheet" href="../css/style.css">    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">My Orders</p>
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
                <li><a href="user_order.php" class="navbar-link active">My Orders</a></li>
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

    <!-- Orders Table -->
    <div class="table-container">
        <h2 class="text-center mb-6">📦 Order History</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Item ID</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Review</th>
                </tr>
            </thead>
            <tbody>
<?php
try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die('Connection failed: ' . $e->getMessage());
}

$sql = "SELECT * from sales where users_id=$_SESSION[users_id]";
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $sales_id = $row['sales_id'];
        echo '<form method="get" action="review.php">';
        echo "<tr>";
        echo '<input type="hidden" name="sales_id" value="'.$sales_id.'">';
        echo '<td><a href="item_individual.php?items_id='.$row['items_id'].'" style="color: var(--color-primary-600);">'.$row['items_id'].'</a></td>';
        echo "<td>".$row['qty']."</td>";
        echo "<td>₹".$row['total']."</td>";
        echo "<td>".$row['date']."</td>";
        echo '<td><div style="display: flex; gap: var(--space-2); align-items: center;">';
        echo '<input type="text" name="review" class="form-input" placeholder="Write a review..." style="margin: 0;">';
        echo '<button class="btn btn-accent btn-sm">Add Review</button>';
        echo '</div></td>';
        echo "</tr>";
        echo '</form>';
    }
} else {
    echo '<tr><td colspan="5" style="text-align: center; padding: var(--space-16); color: var(--color-neutral-500);">';
    echo 'No orders yet. <a href="item.php" style="color: var(--color-primary-600);">Start shopping!</a>';
    echo '</td></tr>';
}
?>
            </tbody>
        </table>
    </div>
</body>
</html>