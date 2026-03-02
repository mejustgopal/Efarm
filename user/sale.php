<?php
    session_start();
    require_once '../config.php';
    if(!isset($_SESSION['users_id']))
    {
    	header('Location: ../login/login.php');
        exit;
    }

    try {
        $conn = getDbConnection();
    } catch (Exception $e) {
        die('<div class="alert alert-error">Connection failed: ' . $e->getMessage() . '</div>');
    }

    $qty = filter_input(INPUT_POST, 'qty', FILTER_SANITIZE_NUMBER_INT);
    $users_id = filter_input(INPUT_POST, 'users_id', FILTER_SANITIZE_NUMBER_INT);
    $items_id = filter_input(INPUT_POST, 'items_id', FILTER_SANITIZE_NUMBER_INT);

    if(!$items_id){
        die("<h3 class='text-center mt-6' style='color: var(--color-error);'>Invalid Item ID</h3>");
    }

    $sql = "SELECT * from items where items_id='$items_id';";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    
    if(!$row){
      die("<h3 class='text-center mt-6' style='color: var(--color-error);'>Product not found</h3>");
    }

    $name = $row['name'];
    $price = $row['price'];
    $stock = $row['stock'];    

    if($qty > $stock) {
       die("<h3 class='text-center mt-6' style='color: var(--color-error);'>Insufficient Stock!</h3>");
    }
    $total = $price * $qty;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Payment | E-FARM</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Secure Payment</p>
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

    <div class="container" style="max-width: 800px; margin-top: var(--space-8); margin-bottom: var(--space-12);">
        <div class="glass-card">
            <h2 class="text-center mb-6">💳 Payment Details</h2>
            
            <div class="alert alert-warning text-center mb-8">
                <strong>DEMO MODE:</strong> No actual payment will be processed. Please do not enter real card details.
            </div>

            <div class="table-container mb-12">
                <table class="table">
                    <tr><th>Product</th><td><?php echo $name; ?></td></tr>
                    <tr><th>Price</th><td><?php echo "₹".$price." per item"; ?></td></tr>
                    <tr><th>Quantity</th><td><?php echo $qty; ?></td></tr>
                    <tr><th style="font-weight: bold; color: var(--color-primary-600);">Total Amount</th><td style="font-weight: bold; color: var(--color-primary-600); font-size: var(--font-size-xl);">₹<?php echo $total; ?></td></tr>
                </table>
            </div>

            <form action="sale_connection.php" method="post">
                <input type="hidden" name="users_id" value="<?php echo $users_id; ?>">
                <input type="hidden" name="items_id" value="<?php echo $items_id; ?>">
                <input type="hidden" name="price" value="<?php echo $price; ?>">
                <input type="hidden" name="qty" value="<?php echo $qty; ?>">
                <input type="hidden" name="total" value="<?php echo $total; ?>">

                <div class="form-group">
                    <label for="card_type" class="form-label">Card Type</label>
                    <select name="card_type" id="card_type" class="form-input" required>
                        <option value="" selected disabled>Select your Card Type</option>
                        <option value="Debit Card">Debit Card</option>
                        <option value="Credit Card">Credit Card</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="card_name" class="form-label">Cardholder Name</label>
                    <input type="text" id="card_name" name="card_name" class="form-input" required placeholder="Name as on card">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="card" class="form-label">Card Number</label>
                        <input type="password" id="card" name="card" class="form-input" required pattern="[0-9]+" minlength="16" maxlength="16" title="16 Digits Only" placeholder="xxxx-xxxx-xxxx-xxxx">
                    </div>
                    <div class="form-group">
                        <label for="valid" class="form-label">Expiry (MM/YY)</label>
                        <input type="month" id="valid" name="valid" class="form-input" required min="<?php echo date('Y-m'); ?>" value="<?php echo date('Y-m'); ?>">
                    </div>
                </div>

                <div class="form-group" style="max-width: 150px;">
                    <label for="cvv" class="form-label">CVV</label>
                    <input type="password" id="cvv" name="cvv" class="form-input" required pattern="[0-9]+" minlength="3" maxlength="3" title="3 Digits Only" placeholder="xxx">
                </div>

                <div class="flex justify-center mt-8">
                    <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 300px; font-size: var(--font-size-lg);">
                        COMPLETE PAYMENT (₹<?php echo $total; ?>)
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

