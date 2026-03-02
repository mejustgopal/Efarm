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
	<title><?php echo $_SESSION['user'] ?> | My Account</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">My Account</p>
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
                <li><a href="user_order.php" class="navbar-link">My Orders</a></li>
                <li><a href="user.php" class="navbar-link active">My Account</a></li>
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

    <!-- Account Details -->
    <div class="container" style="max-width: 800px; margin-top: var(--space-8);">
        <div class="glass-card">
            <h2 class="text-center mb-6">Account Information</h2>
            
            <div class="form-group">
                <label class="form-label">User ID</label>
                <input type="number" class="form-input" readonly value="<?php echo $_SESSION['users_id'] ?>">
            </div>

            <table class="table" style="margin-top: var(--space-6);">
                <tbody>
<?php
try {
    $conn = getDbConnection();
    
    $txt1 = $_SESSION['users_id'];
    $sql = "SELECT * from users where users_id='$txt1'";
    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);
    
    if($resultCheck > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><th>First Name</th><td>".$row['firstname']."</td></tr>";
        echo "<tr><th>Last Name</th><td>".$row['lastname']."</td></tr>";
        echo "<tr><th>Email</th><td>".$row['email']."</td></tr>";
        echo "<tr><th>Mobile</th><td>".$row['mobile']."</td></tr>";
        echo "<tr><th>Address</th><td>".$row['adr']."</td></tr>";
    }
}
} catch (Exception $e) {
    echo "<tr><td colspan='2' style='color: var(--color-error);'>Error loading user data</td></tr>";
}
?>
                </tbody>
            </table>

            <div style="display: flex; gap: var(--space-4); justify-content: center; margin-top: var(--space-8); flex-wrap: wrap;">
                <a href="account_address.php"><button class="btn btn-secondary">Add Address</button></a>
                <a href="account_edit.php"><button class="btn btn-accent">Update Account</button></a>
                <a href="account_delete.php"><button class="btn btn-ghost" style="border-color: var(--color-error); color: var(--color-error);">Delete Account</button></a>
            </div>
        </div>
    </div>
</body>
</html>
