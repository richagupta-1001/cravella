<?php
session_start();


require_once __DIR__ . '/frostella_admin/config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['customer_id'])) {
    echo json_encode([
        'status' => 'login_required',
        'message' => 'Please login first to add products to wishlist.'
    ]);
    exit;
}

$customer_id = (int) $_SESSION['customer_id'];
$product_id = (int) ($_POST['product_id'] ?? 0);

if ($product_id <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid product ID.'
    ]);
    exit;
}

try {

    // Check customer exists
    $checkCustomer = $pdo->prepare(
        "SELECT id FROM customers WHERE id = ?"
    );
    $checkCustomer->execute([$customer_id]);

    if (!$checkCustomer->fetch()) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Customer not found. Please login again.'
        ]);
        exit;
    }

    // Check product exists
    $checkProduct = $pdo->prepare(
        "SELECT id FROM products WHERE id = ?"
    );
    $checkProduct->execute([$product_id]);

    if (!$checkProduct->fetch()) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Product not found.'
        ]);
        exit;
    }

    // Check already exists
    $check = $pdo->prepare(
        "SELECT id FROM wishlists
         WHERE customer_id = ? AND product_id = ?"
    );

    $check->execute([$customer_id, $product_id]);

    if ($check->fetch()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Product already exists in wishlist.'
        ]);
        exit;
    }

    // Insert wishlist
    $insert = $pdo->prepare(
        "INSERT INTO wishlists (customer_id, product_id)
         VALUES (?, ?)"
    );

    $insert->execute([$customer_id, $product_id]);

    echo json_encode([
        'status' => 'success',
        'message' => 'Product added to wishlist successfully!'
    ]);

} catch (PDOException $e) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>