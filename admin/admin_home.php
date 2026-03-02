<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['usr'])) {
    if($_POST['CODE'] == ADMIN_ACCESS_CODE) {
        $_SESSION['usr']='ADMIN';
    } else {
        $_SESSION['tmp']="Invalid Code!";
        header('Location: login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $_SESSION['usr']; ?> - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="admin_home.php" class="navbar-brand">E-FARM Admin</a>
            <ul class="navbar-menu">
                <li><a href="admin_home.php" class="navbar-link active">Dashboard</a></li>
                <li><a href="insert_item.php" class="navbar-link">Add Item</a></li>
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

    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM ADMIN</h1>
        <p class="hero-subtitle">Dashboard & Order Management</p>
    </div>

    <!-- Search Bar -->
    <div class="container">
        <div class="flex justify-center mb-6">
            <form method="post" action="search.php" class="search-wrapper">
                <input type="text" name="search" placeholder="Search products..." class="search-input" autofocus>
                <button type="submit" name="submit" class="btn btn-primary btn-sm search-btn">Search</button>
            </form>
        </div>
        
        <?php
        if(isset($_SESSION['temp'])) {
            echo '<div class="alert alert-success">'.$_SESSION['temp'].'</div>';
            unset($_SESSION['temp']);
        }
        ?>
    </div>

    <!-- Order Management -->
    <div class="container" style="max-width: 1200px; margin-top: var(--space-8);">
        <div class="glass-card">
            <h2 class="text-center mb-6">📦 Recent Orders</h2>
            
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sales ID</th>
                            <th>User ID</th>
                            <th>Item ID</th>
                            <th>Quantity</th>
                            <th>Total Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
try {
    $conn = getDbConnection();
    
    $sql = "SELECT * FROM sales ORDER BY sales_id DESC LIMIT 10";
    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);
    
    if($resultCheck > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['sales_id']."</td>";
            echo "<td>".$row['users_id']."</td>";
            echo "<td>".$row['items_id']."</td>";
            echo "<td>".$row['qty']."</td>";
            echo "<td>₹".$row['total']."</td>";
            echo "<td>".$row['date']."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6' class='text-center'>No orders yet</td></tr>";
    }
    
    mysqli_close($conn);
} catch (Exception $e) {
    echo "<tr><td colspan='6' class='text-center' style='color: var(--color-error);'>Error loading orders</td></tr>";
}
?>
            </tbody>
        </table>
    </div>
</body>
</html>