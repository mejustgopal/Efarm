<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Product Details - E-FARM</title>
	<link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dark-theme.css">
    <script src="js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Product Details</p>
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
            <a href="index.php" class="navbar-brand">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="index.php" class="navbar-link">Home</a></li>
                <li><a href="item.php" class="navbar-link active">All Items</a></li>
                <li><a href="login/login.php" class="navbar-link">Login</a></li>
                <li><a href="signup/signup.php" class="navbar-link">Register</a></li>
                <li><a href="admin/login.php" class="navbar-link">Admin</a></li>
                <li>
                    <button class="btn btn-ghost btn-sm theme-toggle-btn" aria-label="Toggle Theme" style="border:none;">
                        <span class="icon-sun">☀️</span>
                        <span class="icon-moon">🌙</span>
                    </button>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Product Details -->
    <div class="container" style="max-width: 800px; margin-top: var(--space-8);">
        <div class="glass-card">
            <h2 class="text-center mb-6">Product Information</h2>
            <table class="table">
                <tbody>
<?php
$host = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "alb";

$conn = new mysqli($host, $dbusername, $dbpassword, $dbname);

if (mysqli_connect_error()) {
    die('Connect error('. mysqli_connect_error().')'. mysqli_connect_error());
}

$items_id = $_GET['items_id'];
$sql = "SELECT * from items where items_id=$items_id;";
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><th>ITEM ID</th><td>".$row['items_id']."</td></tr>";
        echo "<tr><th>NAME</th><td>".$row['name']."</td></tr>";
        echo "<tr><th>BRAND</th><td>".$row['brand']."</td></tr>";
        echo "<tr><th>DESCRIPTION</th><td>".$row['description']."</td></tr>";
        echo "<tr><th>TYPE</th><td>".$row['types']."</td></tr>";
        echo "<tr><th>PRICE</th><td>₹".$row['price']."</td></tr>";
        echo "<tr><th>STOCK</th><td>".$row['stock']."</td></tr>";
        
        $pathx = "admin/image/";
        $file = $row["img"];
        echo "<tr><th>IMAGE</th><td>";
        echo '<img src="'.$pathx.$file.'" height="200" width="200" style="border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">';
        echo "</td></tr>";
    }
}

// Reviews
$sql = "SELECT * from sales where items_id='$items_id'";
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><th>REVIEW</th><td>".$row['review']."</td></tr>";
    }
}
?>
                </tbody>
            </table>
            <div class="text-center mt-6">
                <a href="index.php" class="btn btn-primary">Back to Home</a>
                <a href="item.php" class="btn btn-secondary">View All Items</a>
            </div>
        </div>
    </div>
</body>
</html>