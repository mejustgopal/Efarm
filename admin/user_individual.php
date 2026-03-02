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
	<title><?php echo $_SESSION['usr']; ?> - User Details</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM ADMIN</h1>
        <p class="hero-subtitle">User Details</p>
    </div>

    <!-- Search Bar -->
    <div class="container">
        <div class="flex justify-center mb-6">
            <form method="post" action="search1.php" class="search-wrapper">
                <input type="text" name="search" placeholder="Enter the username here..." class="search-input">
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
                <li><a href="view_item.php" class="navbar-link">Manage Products</a></li>
                <li><a href="view_user.php" class="navbar-link active">Manage Users</a></li>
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

    <!-- User Details -->
    <div class="container" style="max-width: 700px; margin-top: var(--space-8);">
        <div class="glass-card">
            <h2 class="text-center mb-6">👤 User Details</h2>
            
            <div class="table-container">
                <table class="table">
<?php
try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}

$users_id = $_GET['users_id'];
$sql = "SELECT * from users where users_id=$users_id;";
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><th>User ID</th><td>".$row['users_id']."</td></tr>";
        echo "<tr><th>First Name</th><td>".$row['firstname']."</td></tr>";
        echo "<tr><th>Last Name</th><td>".$row['lastname']."</td></tr>";
        echo "<tr><th>Email</th><td>".$row['email']."</td></tr>";
        echo "<tr><th>Mobile</th><td>".$row['mobile']."</td></tr>";
        echo "<tr><th>Password</th><td>".$row['password']."</td></tr>";
        echo "<tr><th>Address</th><td>".$row['adr']."</td></tr>";
    }
}
?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>