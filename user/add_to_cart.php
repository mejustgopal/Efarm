<?php
session_start();
if(!isset($_SESSION['users_id'])) {
    header("Location: ../login/login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['items_id'])) {
    $item_id = intval($_POST['items_id']);
    $qty = intval($_POST['qty']);
    $price = floatval($_POST['price']);
    
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Increment or initialize item in active array
    if(isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$item_id] = [
            'qty' => $qty,
            'price' => $price
        ];
    }
    
    $_SESSION['tmp'] = "Product proudly added to your cart!";
    header("Location: cart.php");
    exit();
}

header("Location: user_home.php");
exit();
?>
