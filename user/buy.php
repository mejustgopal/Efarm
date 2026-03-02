<?php
    session_start();
    require_once '../config.php';
    if(!isset($_SESSION['users_id']))
    {
    	header('Location: ../login/login.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Purchase | <?php echo $_SESSION['user'] ?></title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Confirm Purchase</p>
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
                <li><a href="purchase.php" class="navbar-link active">Purchase</a></li>
                <li><a href="user_order.php" class="navbar-link">My Orders</a></li>
                <li><a href="user.php" class="navbar-link">My Account</a></li>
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

    <div class="container" style="max-width: 900px; margin-top: var(--space-8); margin-bottom: var(--space-12);">
        <div class="glass-card">
            <h2 class="text-center mb-6">📦 Product Details</h2>
            
            <div class="table-container">
                <table class="table">
                    <form action="sale.php" method="POST" enctype="multipart/form-data"> 
        
<?php
try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die('<div class="alert alert-error">Connection failed: ' . $e->getMessage() . '</div>');
}

$txt7 = filter_input(INPUT_POST, 'items_id', FILTER_SANITIZE_NUMBER_INT);

// Fallback for cases where items_id might be from SESSION (like wishlist flow)
if(!$txt7 && isset($_SESSION['items_id'])) {
    $txt7 = $_SESSION['items_id'];
}

if(!$txt7) {
    die("<h3 class='text-center mt-6' style='color: var(--color-error);'>Invalid Item ID!</h3>");
}

$sql = "SELECT * from items where items_id='$txt7';";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if(!$row){
  die("<h3 class='text-center mt-6' style='color: var(--color-error);'>Product not found!</h3>");
}

$z = $row['items_id'];
echo "<tr><th>Item ID</th><td>".$row['items_id'] ."</td></tr>";
echo "<tr><th>Name</th><td>".$row['name'] ."</td></tr>";
echo "<tr><th>Brand</th><td>".$row['brand'] ."</td></tr>";
echo "<tr><th>Description</th><td>".$row['description'] ."</td></tr>";
echo "<tr><th>Type</th><td>".$row['types'] ."</td></tr>";
echo "<tr><th>Price</th><td>₹".$row['price'] ."</td></tr>";
echo "<tr><th>Stock</th><td>".$row['stock']." units</td></tr>";

$pathx = "../admin/image/";
$file = $row["img"];
echo "<tr><th>Image</th><td>";
echo '<img src="'.$pathx.$file.'" style="width: 150px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">';
echo "</td></tr>";

// Reviews
$sql_reviews = "SELECT * from sales where items_id='$txt7' AND review IS NOT NULL AND review != ''";
$result_reviews = mysqli_query($conn, $sql_reviews);
if(mysqli_num_rows($result_reviews) > 0){
    echo '<tr><th colspan="2" class="text-center" style="background-color: var(--color-neutral-50);">Reviews</th></tr>';
    while ($rev_row = mysqli_fetch_assoc($result_reviews)) {
        echo "<tr><th>Review</th><td>".$rev_row['review'] ."</td></tr>";   
    }
}
?>
                </table>
            </div>

            <h2 class="text-center mt-12 mb-6">👤 Customer Details</h2>
            <div class="table-container">
                <table class="table">
                    <input type="hidden" name="users_id" value="<?php echo $_SESSION['users_id']; ?>">
<?php
$user_id = $_SESSION['users_id'];
$sql_user = "SELECT * from users where users_id='$user_id'";
$result_user = mysqli_query($conn, $sql_user);
$user_row = mysqli_fetch_assoc($result_user);

if ($user_row) {
    if ($user_row['adr'] == NULL) { 
        die('<div class="text-center p-6"><a class="btn btn-accent" href="account_address.php">Please update your address to continue!</a></div>');
    }
    echo "<tr><th>First Name</th><td>".$user_row['firstname'] ."</td></tr>";
    echo "<tr><th>Last Name</th><td>".$user_row['lastname'] ."</td></tr>";
    echo "<tr><th>Email</th><td>".$user_row['email'] ."</td></tr>";
    echo "<tr><th>Mobile</th><td>".$user_row['mobile'] ."</td></tr>";
    echo "<tr><th>Shipping Address</th><td>".$user_row['adr'] ."</td></tr>";
}
?>           
                    <tr>
                        <th>Quantity</th>
                        <td><input type="number" name="qty" class="form-input" required value="1" min="1" style="max-width: 150px; margin: 0;"></td>
                    </tr>
                    <input type="hidden" name="items_id" value="<?php echo $z; ?>"> 
                </table>
            </div>

            <div class="flex justify-center mt-8">
                <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 300px;">
                    Proceed to Payment
                </button>
            </div>
            </form>
        </div>
    </div>
</body>
</html>