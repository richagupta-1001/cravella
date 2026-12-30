<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/frostella_admin/config/database.php';

// Only POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart.php");
    exit;
}

$productId = (int)($_POST['product_id'] ?? 0);
$quantity  = filter_var(
    $_POST['quantity'] ?? null,
    FILTER_VALIDATE_INT
);

if ($productId <= 0 || $quantity === false || $quantity === null || $quantity < 1) {
    $_SESSION['cart_message'] = 'Please enter a valid quantity.';
    header("Location: cart.php");
    exit;
}

// Check whether product exists and is active
$stmt = $pdo->prepare("
    SELECT id, name, stock
    FROM products
    WHERE id = ? AND status = 'active'
    LIMIT 1
");
$stmt->execute([$productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    unset($_SESSION['cart'][$productId]);
    $_SESSION['cart_message'] = 'Product is not available and was removed from your cart.';
    header("Location: cart.php");
    exit;
}

$stock = (int)$product['stock'];

if ($stock <= 0) {
    unset($_SESSION['cart'][$productId]);
    $_SESSION['cart_message'] = 'This product is out of stock.';
    header("Location: cart.php");
    exit;
}

if ($quantity > $stock) {
    $_SESSION['cart'][$productId] = $stock;
    $_SESSION['cart_message'] = 'Only ' . $stock . ' units available. Cart quantity updated to available stock.';
} else {
    $_SESSION['cart'][$productId] = $quantity;
    $_SESSION['cart_message'] = 'Cart quantity updated successfully!';
}

header("Location: cart.php");
exit;