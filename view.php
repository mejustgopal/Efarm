<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($_GET['choice']) ? $_GET['choice'].' - E-FARM' : 'Products - E-FARM' ?></title>
	<link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dark-theme.css">
    <script src="js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Products: <?php echo htmlspecialchars($types); ?></p>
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

    <!-- Products Table -->
    <div class="table-container">
        <table class="table">
<?php
if(($_SERVER["REQUEST_METHOD"] == "GET")) {
session_start();
require_once __DIR__ . '/config.php';

try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die("Connection failed: " . $e->getMessage());
}
    
    $txt = $_GET['choice'];
    $sql = "SELECT * from items where types='$txt'";
    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);
    
    if($resultCheck > 0) {
        echo "<thead>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>NAME</th>";
        echo "<th>BRAND</th>";
        echo "<th>DESCRIPTION</th>";
        echo "<th>TYPE</th>";
        echo "<th>PRICE</th>";
        echo "<th>STOCK</th>";
        echo "<th>IMAGE</th>";
        echo "<th>ACTION</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['items_id']."</td>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['brand']."</td>";
            echo "<td>".$row['description']."</td>";
            echo "<td>".$row['types']."</td>";
            echo "<td>₹".$row['price']."</td>";
            echo "<td>".$row['stock']."</td>";
            
            $pathx = "admin/image/";
            $file = $row["img"];
            echo "<td>";
            echo '<img src="'.$pathx.$file.'" height="100" width="100" style="border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">';
            echo "</td>";
            
            echo '<td><a href="item_individual.php?items_id='.$row['items_id'].'"><button class="btn btn-primary btn-sm">View</button></a></td>';
            echo "</tr>";
        }
        
        echo "</tbody>";
    }
}
?>
        </table>
    </div>

    <!-- Category Quick Links -->
    <div class="category-grid">
        <a href="view.php?choice=FERTILIZER" class="category-card">🌱 FERTILIZER</a>
        <a href="view.php?choice=HERBICIDE" class="category-card">🌿 HERBICIDE</a>
        <a href="view.php?choice=INSECTICIDES" class="category-card">🐛 INSECTICIDES</a>
        <a href="view.php?choice=PESTICIDES" class="category-card">🦟 PESTICIDES</a>
        <a href="view.php?choice=SPICES" class="category-card">🌶️ SPICES</a>
        <a href="view.php?choice=VEGETABLE" class="category-card">🥬 VEGETABLE</a>
        <a href="view.php?choice=FRUIT" class="category-card">🍎 FRUIT</a>
        <a href="view.php?choice=WAGON" class="category-card">🚜 WAGON</a>
        <a href="view.php?choice=TOOLS" class="category-card">🔧 TOOLS</a>
        <a href="view.php?choice=MOTOR" class="category-card">⚙️ MOTOR</a>
        <a href="view.php?choice=EARTHMOVER" class="category-card">🏗️ EARTHMOVER</a>
        <a href="view.php?choice=TRACTOR" class="category-card">🚜 TRACTOR</a>
        <a href="view.php?choice=HARVESTER" class="category-card">🌾 HARVESTER</a>
        <a href="view.php?choice=SPRAYER" class="category-card">💦 SPRAYER</a>
        <a href="view.php?choice=OTHER" class="category-card">📦 OTHER</a>
    </div>
</body>
</html>
