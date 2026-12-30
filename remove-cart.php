<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart.php");
    exit;
}

$productId = (int)($_POST['product_id'] ?? 0);

if ($productId <= 0) {
    $_SESSION['cart_message'] = 'Invalid product selected.';
    header("Location: cart.php");
    exit;
}

if (isset($_SESSION['cart'][$productId])) {

    unset($_SESSION['cart'][$productId]);

    $_SESSION['cart_message'] = 'Product removed from cart successfully!';

} else {

    $_SESSION['cart_message'] = 'Product not found in your cart.';
}

header("Location: cart.php");
exit;