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
	<title><?php echo $_SESSION['usr']; ?> - Manage Products</title>
    <link rel="stylesheet" href="../css/style.css">    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="admin_home.php" class="navbar-brand">E-FARM Admin</a>
            <ul class="navbar-menu">
                <li><a href="admin_home.php" class="navbar-link">Dashboard</a></li>
                <li><a href="insert_item.php" class="navbar-link">Add Item</a></li>
                <li><a href="insert_user.php" class="navbar-link">Add User</a></li>
                <li><a href="view_item.php" class="navbar-link active">Manage Products</a></li>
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
        <p class="hero-subtitle">Product Management</p>
    </div>

    <!-- Search Bar -->
    <div class="container">
        <div class="flex justify-center mb-6">
            <form method="post" action="search.php" class="search-wrapper">
                <input type="text" name="search" placeholder="Search products..." class="search-input" autofocus>
                <button type="submit" name="submit" class="btn btn-primary btn-sm search-btn">Search</button>
            </form>
        </div>
    </div>

    <!-- Products Table -->
    <!-- Products Table -->
    <div class="container">
        <div class="flex justify-center">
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
try {
    $conn = getDbConnection();
    
    $sql = "SELECT * FROM items";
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
        
        $pathx = "image/";
        $file = $row["img"];
        echo "<td>";
        echo '<img src="'.$pathx.$file.'" height="100" width="100" style="border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">';
        echo "</td>";
        
        echo '<td style="display: flex; gap: var(--space-2); flex-wrap: wrap; justify-content: center;">';
        echo '<a href="item_image.php?items_id='.$row['items_id'].'"><button class="btn btn-accent btn-sm">Upload</button></a>';
        echo '<a href="edit_item.php?items_id='.$row['items_id'].'"><button class="btn btn-secondary btn-sm">Edit</button></a>';
        echo '<a href="delete_item.php?items_id='.$row['items_id'].'"><button class="btn btn-ghost btn-sm" style="border-color: var(--color-error); color: var(--color-error);">Delete</button></a>';
        echo '</td>';
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='9' class='text-center'>No items found</td></tr>";
}
} catch (Exception $e) {
    echo "<tr><td colspan='9' class='text-center' style='color: var(--color-error);'>Error loading products</td></tr>";
}
?>
            </tbody>
        </table>
    </div>
</body>
</html>