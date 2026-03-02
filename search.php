<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Search Results - E-FARM</title>
	<link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dark-theme.css">
    <script src="js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Search Results</p>
    </div>

    <!-- Search Bar -->
    <div class="container">
        <div class="flex justify-center mb-6">
            <form method="post" action="search.php" class="search-wrapper">
                <input type="text" name="search" placeholder="Search for products..." class="search-input" autofocus>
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
                <li><a href="item.php" class="navbar-link">All Items</a></li>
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

<?php
$con = new PDO("mysql:host=localhost;dbname=alb",'root','');
if (isset($_POST["submit"])) {
    $str = $_POST["search"];
    $sth = $con->prepare("SELECT * FROM `items` WHERE name like '%$str%'");
    $sth->setFetchMode(PDO::FETCH_OBJ);
    $sth->execute();
    
    if($row = $sth->fetch()) {
        $items_id = $row->items_id;
?>
        <!-- Product Details -->
        <div class="container" style="max-width: 800px; margin-top: var(--space-8);">
            <div class="glass-card">
                <h2 class="text-center mb-6">Product Details</h2>
                <table class="table">
                    <tbody>
                        <tr><th>ITEM ID</th><td><?php echo $row->items_id; ?></td></tr>
                        <tr><th>NAME</th><td><?php echo $row->name; ?></td></tr>
                        <tr><th>BRAND</th><td><?php echo $row->brand; ?></td></tr>
                        <tr><th>DESCRIPTION</th><td><?php echo $row->description; ?></td></tr>
                        <tr><th>TYPE</th><td><?php echo $row->types; ?></td></tr>
                        <tr><th>PRICE</th><td>₹<?php echo $row->price; ?></td></tr>
                        <tr><th>STOCK</th><td><?php echo $row->stock; ?></td></tr>
                        <tr>
                            <th>IMAGE</th>
                            <td>
                                <?php 
                                $pathx = "admin/image/";
                                $file = $row->img;
                                echo '<img src="'.$pathx.$file.'" height="200" width="200" style="border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">';
                                ?>
                            </td>
                        </tr>
<?php
        // Reviews
        $host = "localhost";
        $dbusername = "root";
        $dbpassword = "";
        $dbname = "alb";
        $conn = new mysqli($host, $dbusername, $dbpassword, $dbname);
        
        $sql1 = "SELECT * from sales where items_id='$items_id'";
        $result1 = mysqli_query($conn, $sql1);
        $resultCheck1 = mysqli_num_rows($result1);
        
        if($resultCheck1 > 0) {
            while ($row1 = mysqli_fetch_assoc($result1)) {
                echo "<tr><th>REVIEW</th><td>".$row1['review']."</td></tr>";
            }
        }
?>
                    </tbody>
                </table>
            </div>
        </div>
<?php
    } else {
        echo '<div class="container" style="margin-top: var(--space-8);"><div class="alert alert-error text-center"><h3>Product Not Found!</h3><p>Try searching with a different keyword.</p></div></div>';
    }
}
?>
</body>
</html>