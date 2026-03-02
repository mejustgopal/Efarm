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
	<title><?php echo $_SESSION['usr']; ?> - Search Products</title>
    <link rel="stylesheet" href="../css/style.css">    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="admin_home.php" class="navbar-brand">E-FARM Admin</a>
            <ul class="navbar-menu">
                <li><a href="admin_home.php" class="navbar-link">Home</a></li>
                <li><a href="insert_item.php" class="navbar-link">Add Item</a></li>
                <li><a href="insert_user.php" class="navbar-link">Add User</a></li>
                <li><a href="view_item.php" class="navbar-link active">Manage Products</a></li>
                <li><a href="view_user.php" class="navbar-link">Manage Users</a></li>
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

    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM ADMIN</h1>
        <p class="hero-subtitle">Product Search Results</p>
    </div>

    <!-- Search Bar -->
    <div class="container">
        <div class="flex justify-center mb-6">
            <form method="post" action="search.php" class="search-wrapper">
                <input type="text" name="search" placeholder="Enter product name..." class="search-input" autofocus>
                <button type="submit" name="submit" class="btn btn-primary btn-sm search-btn">Submit</button>
            </form>
        </div>
    </div>

    <!-- Search Results -->
    <div class="container" style="max-width: 900px; margin-top: var(--space-8);">
<?php
try {
    $con = getPdoConnection();
    
    if (isset($_POST["submit"])) {
    $str = $_POST["search"];
    $sth = $con->prepare("SELECT * FROM `items` WHERE name like '%$str%'");
    $sth->setFetchMode(PDO::FETCH_OBJ);
    $sth->execute();
    
    if($row = $sth->fetch()) {
        $ww = $row->items_id;
        $pathx = "../admin/image/";
        $file = $row->img;
        
        echo '<div class="glass-card">';
        echo '<h2 class="text-center mb-6">Product Details</h2>';
        echo '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-6);">';
        echo '<div>';
        echo '<img src="'.$pathx.$file.'" style="width: 100%; border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">';
        echo '</div>';
        echo '<div>';
        echo '<p style="margin-bottom: var(--space-3);"><strong>Item ID:</strong> '.$row->items_id.'</p>';
        echo '<p style="margin-bottom: var(--space-3);"><strong>Name:</strong> '.$row->name.'</p>';
        echo '<p style="margin-bottom: var(--space-3);"><strong>Brand:</strong> '.$row->brand.'</p>';
        echo '<p style="margin-bottom: var(--space-3);"><strong>Description:</strong> '.$row->description.'</p>';
        echo '<p style="margin-bottom: var(--space-3);"><strong>Type:</strong> '.$row->types.'</p>';
        echo '<p style="margin-bottom: var(--space-3);"><strong>Price:</strong> ₹'.$row->price.'</p>';
        echo '<p style="margin-bottom: var(--space-3);"><strong>Stock:</strong> '.$row->stock.' units</p>';
        echo '</div>';
        echo '</div>';
        echo '<div style="display: flex; gap: var(--space-4); justify-content: center; margin-top: var(--space-6); flex-wrap: wrap;">';
        echo '<a href="item_image.php?items_id='.$ww.'"><button class="btn btn-secondary">📷 Upload Image</button></a>';
        echo '<a href="edit_item.php?items_id='.$ww.'"><button class="btn btn-primary">✏️ Update</button></a>';
        echo '<a href="delete_item.php?items_id='.$ww.'"><button class="btn btn-ghost" style="border-color: var(--color-error); color: var(--color-error);">🗑️ Delete</button></a>';
        echo '</div>';
        echo '</div>';
    } else {
        echo '<div class="glass-card text-center">';
        echo '<p style="color: var(--color-neutral-600);">Product not found. Try a different search term.</p>';
        echo '</div>';
    }
    }
} catch (Exception $e) {
    echo '<div class="glass-card text-center" style="border-color: var(--color-error);">';
    echo '<p style="color: var(--color-error);">Error searching products: ' . $e->getMessage() . '</p>';
    echo '</div>';
}
?>
    </div>
</body>
</html>