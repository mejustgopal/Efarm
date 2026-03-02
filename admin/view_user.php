<?php
session_start();
require_once __DIR__ . '/../config.php';

if(!isset($_SESSION['usr'])) {
    header('Location:login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $_SESSION['usr']; ?> - Manage Users</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM ADMIN</h1>
        <p class="hero-subtitle">User Management</p>
    </div>

    <!-- Search Bar -->
    <div class="container">
        <div class="flex justify-center mb-6">
            <form method="post" action="search1.php" class="search-wrapper">
                <input type="text" name="search" placeholder="Search users..." class="search-input" autofocus>
                <button type="submit" name="submit" class="btn btn-primary btn-sm search-btn">Search</button>
            </form>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="admin_home.php" class="navbar-brand">E-FARM Admin</a>
            <ul class="navbar-menu">
                <li><a href="admin_home.php" class="navbar-link">Dashboard</a></li>
                <li><a href="insert_item.php" class="navbar-link">Add Item</a></li>
                <li><a href="insert_user.php" class="navbar-link">Add User</a></li>
                <li><a href="view_item.php" class="navbar-link">Manage Products</a></li>
                <li><a href="view_user.php" class="navbar-link active">Manage Users</a></li>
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

    <!-- Users Table -->
    <div class="table-container">
        <h2 class="text-center mb-6">All Users</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
<?php
try {
    $conn = getDbConnection();
    
    $sql = "SELECT * FROM users";
    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);
    
    if($resultCheck > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>".$row['users_id']."</td>";
        echo "<td>".$row['firstname']."</td>";
        echo "<td>".$row['lastname']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['mobile']."</td>";
        echo "<td>".$row['adr']."</td>";
        echo '<td><a href="delete_user.php?users_id='.$row['users_id'].'"><button class="btn btn-ghost btn-sm" style="border-color: var(--color-error); color: var(--color-error);">Delete</button></a></td>';
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7' class='text-center'>No users found</td></tr>";
}
} catch (Exception $e) {
    echo "<tr><td colspan='7' class='text-center' style='color: var(--color-error);'>Error loading users</td></tr>";
}
?>
            </tbody>
        </table>
    </div>
</body>
</html>