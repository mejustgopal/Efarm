<?php
session_start();
require_once '../config.php';

if(!isset($_SESSION['users_id'])) {
    header('Location: ../login/login.php');
    exit;
}

try {
    $conn = getDbConnection();
} catch (Exception $e) {
    die('<div class="container"><div class="alert alert-error">Connection failed.</div></div>');
}

// Handle cart item removal
if(isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

// Handle quantity updates
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_qty'])) {
    if(isset($_POST['qty'])) {
        foreach($_POST['qty'] as $id => $q) {
            $id = intval($id); $q = intval($q);
            if($q > 0 && isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['qty'] = $q;
            }
        }
    }
    header('Location: cart.php');
    exit;
}

$cart_count = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) $cart_count += intval($item['qty']);
}

// Preload all cart products from DB
$cartProducts = [];
$grand_total = 0;
if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $id => $details) {
        $stmt = $conn->prepare("SELECT items_id, name, price, stock, img, brand FROM items WHERE items_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if($row) {
            $qty = intval($details['qty']);
            $sub = floatval($row['price']) * $qty;
            $grand_total += $sub;
            $cartProducts[] = array_merge($row, ['qty' => $qty, 'subtotal' => $sub]);
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
}
$shipping = $grand_total > 0 ? 49.00 : 0;
$tax      = round($grand_total * 0.05, 2); // 5% GST
$orderTotal = $grand_total + $shipping + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | E-FARM</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dark-theme.css">
    <script src="../js/theme.js"></script>
    <style>
        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: var(--space-6);
            max-width: 1100px;
            margin: 0 auto;
            padding: var(--space-8) var(--space-6) var(--space-16);
            align-items: start;
        }
        @media(max-width: 900px) { .cart-layout { grid-template-columns: 1fr; } }

        /* Cart Item Card */
        .cart-item {
            display: flex;
            gap: var(--space-4);
            padding: var(--space-5);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            align-items: center;
            transition: background 0.2s;
        }
        .cart-item:last-child { border-bottom: none; }
        .cart-item:hover { background: rgba(0,0,0,0.01); }
        [data-theme="dark"] .cart-item { border-bottom-color: rgba(255,255,255,0.05); }
        [data-theme="dark"] .cart-item:hover { background: rgba(255,255,255,0.02); }

        .cart-item-img {
            width: 80px; height: 80px; border-radius: 12px;
            object-fit: cover; flex-shrink: 0;
            box-shadow: var(--shadow-sm);
            background: #f0fdf4;
        }
        .cart-item-info { flex: 1; min-width: 0; }
        .cart-item-name { font-weight: 700; font-size: 15px; color: var(--color-neutral-900); line-height: 1.3; margin-bottom: 2px; }
        .cart-item-brand { font-size: 12px; color: var(--color-neutral-400); margin-bottom: var(--space-2); }
        .cart-item-price { font-size: 13px; color: var(--color-neutral-500); }
        .cart-item-subtotal { font-weight: 800; font-size: 1.1rem; color: var(--color-primary-600); min-width: 80px; text-align: right; }

        .qty-control {
            display: flex; align-items: center; gap: 6px;
        }
        .qty-btn {
            width: 28px; height: 28px; border-radius: 8px;
            border: 1.5px solid rgba(0,0,0,0.1); background: white;
            cursor: pointer; font-size: 16px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.15s; line-height: 1;
        }
        .qty-btn:hover { border-color: var(--color-primary-500); color: var(--color-primary-600); background: rgba(16,185,129,0.05); }
        [data-theme="dark"] .qty-btn { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: white; }
        .qty-input {
            width: 46px; height: 28px; text-align: center; border-radius: 8px;
            border: 1.5px solid rgba(0,0,0,0.1); font-size: 14px; font-weight: 700;
            font-family: inherit; outline: none; background: rgba(255,255,255,0.9);
            color: var(--color-neutral-900);
        }
        [data-theme="dark"] .qty-input { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: white; }
        .remove-btn { font-size: 18px; cursor: pointer; color: var(--color-neutral-300); text-decoration: none; transition: color 0.2s; margin-left: var(--space-2); }
        .remove-btn:hover { color: #EF4444; }

        /* Order Summary */
        .order-summary {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 20px;
            padding: var(--space-6);
            box-shadow: var(--shadow-lg);
            position: sticky;
            top: 80px;
        }
        [data-theme="dark"] .order-summary { background: rgba(0,0,0,0.4); border-color: rgba(255,255,255,0.07); }
        .summary-title { font-size: 1rem; font-weight: 800; margin-bottom: var(--space-5); letter-spacing: -0.3px; }
        .summary-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-3); font-size: 14px; color: var(--color-neutral-600); }
        .summary-row.total { border-top: 2px solid rgba(0,0,0,0.07); padding-top: var(--space-4); margin-top: var(--space-2); font-size: 1.1rem; font-weight: 800; color: var(--color-neutral-900); }
        [data-theme="dark"] .summary-row { color: var(--color-neutral-400); }
        [data-theme="dark"] .summary-row.total { border-top-color: rgba(255,255,255,0.07); color: white; }
        .summary-row .amount { font-weight: 700; color: var(--color-neutral-800); }
        [data-theme="dark"] .summary-row .amount { color: var(--color-neutral-200); }
        .checkout-btn {
            width: 100%; padding: var(--space-4);
            background: var(--gradient-primary); color: white;
            border: none; border-radius: 14px; font-size: 1rem;
            font-weight: 800; cursor: pointer; text-align: center;
            text-decoration: none; display: block; transition: all 0.2s;
            box-shadow: 0 6px 20px rgba(16,185,129,0.35); margin-top: var(--space-5);
        }
        .checkout-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(16,185,129,0.45); color: white; }
        .secure-badge { text-align: center; font-size: 12px; color: var(--color-neutral-400); margin-top: var(--space-3); }
        .coupon-row { display: flex; gap: 8px; margin-bottom: var(--space-5); }
        .coupon-row input { flex: 1; padding: 10px 14px; border: 1.5px solid rgba(0,0,0,0.1); border-radius: 10px; font-size: 13px; outline: none; font-family: inherit; background: rgba(255,255,255,0.9); }
        [data-theme="dark"] .coupon-row input { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: white; }
        .coupon-row button { padding: 10px 14px; border-radius: 10px; border: 1.5px solid var(--color-primary-500); background: transparent; color: var(--color-primary-600); font-weight: 700; font-size: 13px; cursor: pointer; font-family: inherit; transition: all 0.2s; }
        .coupon-row button:hover { background: var(--color-primary-500); color: white; }

        /* Empty Cart */
        .empty-cart { text-align: center; padding: var(--space-16); }
        .empty-cart .emoji { font-size: 5rem; margin-bottom: var(--space-4); }

        /* Cart wrapper card */
        .cart-items-card {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 20px;
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }
        [data-theme="dark"] .cart-items-card { background: rgba(0,0,0,0.4); border-color: rgba(255,255,255,0.07); }
        .cart-header {
            padding: var(--space-5) var(--space-5) var(--space-4);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            display: flex; justify-content: space-between; align-items: center;
        }
        [data-theme="dark"] .cart-header { border-bottom-color: rgba(255,255,255,0.05); }
        .cart-header h2 { font-size: 1.1rem; font-weight: 800; margin: 0; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <a href="user_home.php" class="navbar-brand">E-FARM</a>
            <ul class="navbar-menu">
                <li><a href="user_home.php" class="navbar-link">Home</a></li>
                <li><a href="../item.php" class="navbar-link">Marketplace</a></li>
                <li><a href="cart.php" class="navbar-link active">🛒 Cart (<?php echo $cart_count; ?>)</a></li>
                <li><a href="user_order.php" class="navbar-link">Orders</a></li>
                <li><a href="user.php" class="navbar-link">Account</a></li>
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

    <?php if(isset($_SESSION['tmp'])): ?>
        <div style="max-width: 1100px; margin: var(--space-4) auto; padding: 0 var(--space-6);">
            <div style="background: #ECFDF5; color: #065F46; border: 1px solid #6EE7B7; border-radius: 12px; padding: var(--space-3) var(--space-4); font-size: 14px;">
                ✅ <?php echo $_SESSION['tmp']; unset($_SESSION['tmp']); ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if(empty($cartProducts)): ?>
        <div style="max-width: 600px; margin: var(--space-16) auto; padding: 0 var(--space-6);">
            <div class="cart-items-card">
                <div class="empty-cart">
                    <div class="emoji">🛒</div>
                    <h2 style="font-weight: 800; margin-bottom: var(--space-3);">Your cart is empty</h2>
                    <p style="color: var(--color-neutral-500); margin-bottom: var(--space-6);">Looks like you haven't added anything yet.</p>
                    <a href="../item.php" class="btn btn-primary btn-lg" style="border-radius: 999px;">Explore Marketplace →</a>
                </div>
            </div>
        </div>
    <?php else: ?>
    <div class="cart-layout">
        <!-- Cart Items -->
        <div>
            <div class="cart-items-card">
                <div class="cart-header">
                    <h2>🛒 Shopping Cart <span style="font-weight:400; color: var(--color-neutral-400); font-size:14px;">(<?php echo $cart_count; ?> item<?php echo $cart_count!==1?'s':''; ?>)</span></h2>
                    <a href="../item.php" style="font-size: 13px; color: var(--color-primary-600); font-weight: 600; text-decoration: none;">+ Continue Shopping</a>
                </div>

                <form method="post" action="cart.php" id="cartForm">
                    <?php foreach($cartProducts as $item): ?>
                    <div class="cart-item">
                        <img src="../admin/image/<?php echo htmlspecialchars($item['img']); ?>"
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             class="cart-item-img"
                             onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2280%22 height=%2280%22><rect fill=%22%23f0fdf4%22 width=%2280%22 height=%2280%22/><text x=%2250%%22 y=%2250%%22 text-anchor=%22middle%22 dy=%220.3em%22 font-size=%2236%22>📦</text></svg>'">

                        <div class="cart-item-info">
                            <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="cart-item-brand"><?php echo htmlspecialchars($item['brand']); ?></div>
                            <div class="cart-item-price">₹<?php echo number_format(floatval($item['price']), 2); ?> each</div>
                        </div>

                        <div class="qty-control">
                            <button type="button" class="qty-btn" onclick="changeQty(<?php echo $item['items_id']; ?>, -1)">−</button>
                            <input type="number" class="qty-input" id="qty-<?php echo $item['items_id']; ?>"
                                   name="qty[<?php echo $item['items_id']; ?>]"
                                   value="<?php echo $item['qty']; ?>" min="1" max="<?php echo $item['stock']; ?>">
                            <button type="button" class="qty-btn" onclick="changeQty(<?php echo $item['items_id']; ?>, 1)">+</button>
                        </div>

                        <div class="cart-item-subtotal">₹<?php echo number_format($item['subtotal'], 2); ?></div>

                        <a href="cart.php?remove=<?php echo $item['items_id']; ?>" class="remove-btn" title="Remove item"
                           onclick="return confirm('Remove this item?')">🗑️</a>
                    </div>
                    <?php endforeach; ?>

                    <div style="padding: var(--space-4) var(--space-5); display:flex; justify-content:flex-end;">
                        <button type="submit" name="update_qty" class="btn btn-ghost btn-sm" style="border-radius: 10px;">🔄 Update Quantities</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div>
            <div class="order-summary">
                <div class="summary-title">Order Summary</div>

                <div class="coupon-row">
                    <input type="text" placeholder="Coupon code" id="couponInput">
                    <button type="button" onclick="alert('Coupon feature coming soon!')">Apply</button>
                </div>

                <div class="summary-row">
                    <span>Subtotal (<?php echo $cart_count; ?> items)</span>
                    <span class="amount">₹<?php echo number_format($grand_total, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span class="amount"><?php echo $shipping > 0 ? '₹'.number_format($shipping, 2) : 'Free'; ?></span>
                </div>
                <div class="summary-row">
                    <span>GST (5%)</span>
                    <span class="amount">₹<?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span style="color: var(--color-primary-600);">₹<?php echo number_format($orderTotal, 2); ?></span>
                </div>

                <a href="checkout_cart.php" class="checkout-btn">
                    Proceed to Checkout →
                </a>
                <div class="secure-badge">🔒 Secured by SSL encryption</div>

                <div style="margin-top: var(--space-5); padding-top: var(--space-4); border-top: 1px solid rgba(0,0,0,0.05);">
                    <div style="font-size: 12px; color: var(--color-neutral-400); margin-bottom: var(--space-2); font-weight:600; text-transform:uppercase; letter-spacing:1px;">We Accept</div>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <?php foreach(['💳 Card','🏦 UPI','📱 Wallet','🏧 NetBanking'] as $pm): ?>
                        <span style="background: rgba(0,0,0,0.04); border-radius: 6px; padding: 4px 10px; font-size: 12px; color: var(--color-neutral-500);"><?php echo $pm; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script>
    function changeQty(id, delta) {
        const input = document.getElementById('qty-' + id);
        const newVal = Math.max(1, Math.min(parseInt(input.max) || 99, parseInt(input.value) + delta));
        input.value = newVal;
        // Auto-submit to update subtotal
        input.form.submit();
    }
    </script>
</body>
</html>
