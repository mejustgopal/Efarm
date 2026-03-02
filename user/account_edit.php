<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['users_id'])) {
    header('Location: ../login/login.php');
} else {
    require_once '../config.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $_SESSION['user'] ?> | Edit Account</title>
	<link rel="stylesheet" href="../css/style.css">    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Update Profile</p>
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

    <!-- Edit Form -->
    <div class="container" style="max-width: 600px; margin-top: var(--space-8);">
        <div class="glass-card">
            <h2 class="text-center mb-6">Update Account Information</h2>
            
<?php
try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}

$u = $_SESSION['users_id'];
$sql1 = "SELECT * from users where users_id='$u'";
$result1 = mysqli_query($conn, $sql1);
$resultCheck1 = mysqli_num_rows($result1);

if($resultCheck1 > 0) {
    while ($row = mysqli_fetch_assoc($result1)) {
        $u1 = $row['firstname'];
        $u2 = $row['lastname'];
        $u3 = $row['mobile'];
        $u4 = $row['password'];
    }
}
?>
            
            <form method="post" action="edit_connection.php">
                <div class="form-group">
                    <label for="users_id" class="form-label">User ID</label>
                    <input type="number" id="users_id" name="users_id" class="form-input" readonly value="<?php echo $_SESSION['users_id'] ?>">
                </div>

                <div class="form-group">
                    <label for="firstname" class="form-label">First Name</label>
                    <input type="text" id="firstname" name="firstname" class="form-input" value="<?php echo $u1; ?>" required pattern="[A-Za-z_]+" title="No Numbers and Spaces (Use _)">
                </div>

                <div class="form-group">
                    <label for="lastname" class="form-label">Last Name</label>
                    <input type="text" id="lastname" name="lastname" class="form-input" value="<?php echo $u2; ?>" required pattern="[A-Za-z_]+" title="No Numbers and Spaces (Use _)">
                </div>

                <div class="form-group">
                    <label for="mobile" class="form-label">Mobile Number</label>
                    <input type="text" id="mobile" name="mobile" class="form-input" value="<?php echo $u3; ?>" required minlength="10" maxlength="10" pattern="[0-9]+">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-input" value="<?php echo $u4; ?>" required minlength="6" pattern="[^' ']+" title="No Spaces">
                </div>

                <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-primary">Update Account</button>
                    <a href="user.php"><button type="button" class="btn btn-ghost">Cancel</button></a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
