<?php
session_start();
require_once '../config.php';

if(!isset($_SESSION['users_id'])) {
    header('Location: ../login/login.php');
    exit;
}

if(empty($_SESSION['cart'])) {
    header('Location: item.php');
    exit;
}

try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die('<div class="alert alert-error">Connection failed: ' . $e->getMessage() . '</div>');
}

$users_id = $_SESSION['users_id'];

// If POST request, process the final purchase execution loop
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pay_now'])) {
    date_default_timezone_set("Asia/Kolkata");
    $date = date('Y-m-d H:i:s');
    
    // Safely wrap entire batch operation in SQL Transact explicitly via logic
    $conn->begin_transaction();
    try {
        foreach($_SESSION['cart'] as $item_id => $details) {
            $qty = intval($details['qty']);
            
            // Verify stock and fetch official price directly from server to prevent manipulation
            $stmt = $conn->prepare("SELECT price, stock FROM items WHERE items_id = ? FOR UPDATE");
            $stmt->bind_param("i", $item_id);
            $stmt->execute();
            $res = $stmt->get_result();
            if($row = $res->fetch_assoc()) {
                if($row['stock'] >= $qty) {
                    $total = floatval($row['price']) * $qty;
                    
                    // Safely Update Stock Quantity dynamically subtracting
                    $stUpdate = $conn->prepare("UPDATE items SET stock = stock - ? WHERE items_id = ?");
                    $stUpdate->bind_param("ii", $qty, $item_id);
                    $stUpdate->execute();
                    
                    // Insert Standardized Sale Matrix Row Iteration
                    $stInsert = $conn->prepare("INSERT INTO `sales`(`users_id`, items_id, qty, `total`, `date`) VALUES (?, ?, ?, ?, ?)");
                    $stInsert->bind_param("iiids", $users_id, $item_id, $qty, $total, $date);
                    $stInsert->execute();
                } else {
                    throw new Exception("Insufficient stock for Product ID #$item_id");
                }
            } else {
                throw new Exception("Product ID #$item_id no longer exists.");
            }
        }
        $conn->commit();
        
        // Destruct the active cart since it successfully transacted
        unset($_SESSION['cart']);
        $_SESSION['tmp'] = "Order placed successfully! Transactions captured.";
        header('Location: user_order.php');
        exit;
        
    } catch(Exception $e) {
        $conn->rollback();
        die("<!DOCTYPE html><html lang='en'><head><link rel='stylesheet' href='../css/style.css'></head><body><div class='container' style='max-width:600px; margin-top:100px;'><div class='glass-card alert border-red text-center'><h3 style='color: var(--color-error); margin-bottom: 20px;'>Checkout Error Detected!</h3><p>".$e->getMessage()."</p><br><a href='cart.php' class='btn btn-primary'>Back to Shopping Cart</a></div></div></body></html>");
    }
}

// Calculate total for display prior to payment execution
$grand_total = 0;
$items_count = 0;
foreach($_SESSION['cart'] as $id => $details) {
    $qty = intval($details['qty']);
    $sql = "SELECT price FROM items WHERE items_id = $id";
    $res = mysqli_query($conn, $sql);
    if($row = mysqli_fetch_assoc($res)) {
        $grand_total += floatval($row['price']) * $qty;
        $items_count += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Secure Checkout | E-FARM</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
</head>
<body>
    <div class="hero" style="padding: var(--space-12) var(--space-6);">
        <h1 class="hero-title" style="font-size: var(--font-size-4xl);">E-FARM</h1>
        <p class="hero-subtitle">Secure Cart Checkout</p>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="user_home.php" class="navbar-brand">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="user_home.php" class="navbar-link">Home</a></li>
                <li><a href="cart.php" class="navbar-link active">Cart🛒</a></li>
                <li><a href="user_order.php" class="navbar-link">Orders</a></li>
            </ul>
        </div>
    </nav>

    <div class="container" style="max-width: 800px; margin-top: var(--space-8); margin-bottom: var(--space-12);">
        <div class="glass-card">
            <h2 class="text-center mb-6">💳 Multi-Product Payment Check</h2>
            
            <div class="alert alert-warning text-center mb-8">
                <strong>DEMO MODE:</strong> Secure connection verified. No actual card will be charged.
            </div>

            <div class="table-container mb-12">
                <table class="table">
                    <tr><th>Total Cart Size</th><td><?php echo $items_count; ?> Items</td></tr>
                    <tr><th style="font-weight: bold; color: var(--color-primary-600);">Final Batch Invoice Grand Total</th><td style="font-weight: bold; color: var(--color-primary-600); font-size: var(--font-size-xl);">₹<?php echo number_format($grand_total, 2); ?></td></tr>
                </table>
            </div>

            <form action="checkout_cart.php" method="post">
                <input type="hidden" name="pay_now" value="1">

                <div class="form-group">
                    <label for="card_type" class="form-label">Card Verification System</label>
                    <select name="card_type" id="card_type" class="form-input" required>
                        <option value="" selected disabled>Select your Card Platform</option>
                        <option value="Debit Card">Debit / Savings Core</option>
                        <option value="Credit Card">Credit / Rewards Bank</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="card_name" class="form-label">Authorized Signatory Name</label>
                        <input type="text" id="card_name" name="card_name" class="form-input" required placeholder="Full Name Validated on card">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="card" class="form-label">Encrypted Card Array / Number </label>
                        <input type="password" id="card" name="card" class="form-input" required pattern="[0-9]+" minlength="16" maxlength="16" title="16 Digits Only" placeholder="xxxx-xxxx-xxxx-xxxx">
                    </div>
                    <div class="form-group">
                        <label for="valid" class="form-label">Expiration Sector (MM/YY)</label>
                        <input type="month" id="valid" name="valid" class="form-input" required min="<?php echo date('Y-m'); ?>" value="<?php echo date('Y-m'); ?>">
                    </div>
                </div>

                <div class="form-group" style="max-width: 150px;">
                    <label for="cvv" class="form-label">Security CVC/CVV</label>
                    <input type="password" id="cvv" name="cvv" class="form-input" required pattern="[0-9]+" minlength="3" maxlength="3" title="3 Digits Only" placeholder="xxx">
                </div>

                <div class="flex justify-center mt-8">
                    <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 350px; font-size: var(--font-size-lg); border-radius: 999px; padding-top:14px; padding-bottom:14px; font-weight: 800; background: var(--color-primary-600);">
                        AUTHORIZE PURCHASE (₹<?php echo number_format($grand_total, 2); ?>)
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
