<?php
session_start();

require_once __DIR__ . '/frostella_admin/config/database.php';

// Only POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit;
}

// Check cart
if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// =====================================
// CUSTOMER DETAILS
// =====================================

$customerName = trim($_POST['customer_name'] ?? '');
$customerPhone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? ''); 
$state = trim($_POST['state'] ?? '');
$pincode = trim($_POST['pincode'] ?? '');
$paymentMethod = $_POST['payment_method'] ?? 'COD';
$terms = $_POST['terms'] ?? '';

// Customer ID from session (if logged in)
$customerId = $_SESSION['customer_id'] ?? $_SESSION['user_id'] ?? null;

// =====================================
// VALIDATION
// =====================================

if ($customerName === '' || $customerPhone === '') {
    exit("Please enter your name and phone number.");
}

if (!preg_match('/^[0-9]{10}$/', $customerPhone)) {
    exit("Please enter a valid 10-digit mobile number.");
}

if ($terms !== '1') {
    exit("Please accept the terms and conditions.");
}

if ($paymentMethod !== 'COD') {
    exit("Invalid payment method.");
}

// =====================================
// CART VALIDATION
// =====================================

$cart = [];

foreach ($_SESSION['cart'] as $productId => $quantity) {
    $productId = (int)$productId;
    $quantity = (int)$quantity;

    if ($productId > 0 && $quantity > 0) {
        $cart[$productId] = $quantity;
    }
}

if (empty($cart)) {
    exit("Your cart is empty.");
}

try {

    $pdo->beginTransaction();

    // =====================================
    // FETCH PRODUCTS
    // =====================================

    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $sql = "
        SELECT id, name, price, sale_price, stock, status
        FROM products
        WHERE id IN ($placeholders)
        FOR UPDATE
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($ids);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($products) !== count($cart)) {
        throw new Exception("Some products are no longer available.");
    }

    // =====================================
    // CALCULATE TOTAL
    // =====================================

    $totalAmount = 0;
    $orderItems = [];

    foreach ($products as $product) {

        $id = (int)$product['id'];
        $quantity = $cart[$id];

        if ($product['status'] !== 'active') {
            throw new Exception($product['name'] . " is unavailable.");
        }

        if ((int)$product['stock'] < $quantity) {
            throw new Exception("Insufficient stock for " . $product['name']);
        }

        $unitPrice = (float)$product['price'];

        if ((float)$product['sale_price'] > 0) {
            $unitPrice = (float)$product['sale_price'];
        }

        $itemTotal = $unitPrice * $quantity;
        $totalAmount += $itemTotal;

        $orderItems[] = [
            'product_id' => $id,
            'product_name' => $product['name'],
            'quantity' => $quantity,
            'unit_price' => $unitPrice
        ];
    }

    // =====================================
    // GENERATE ORDER NUMBER
    // =====================================

    $orderNumber = 'CRV' . date('Ymd') .
                   strtoupper(bin2hex(random_bytes(3)));

    $orderStatus = 'Pending';
    $paymentStatus = 'Pending';

    // =====================================
    // INSERT INTO ORDERS
    // =====================================

    $orderSql = "
        INSERT INTO orders (
            order_number,
            customer_id,
            customer_name,
            email,
            address,
            city,   
            state,
            pincode,
            customer_phone,
            total_amount,
            payment_method,
            payment_status,
            status,
            created_at
        ) VALUES (
            :order_number,
            :customer_id,
            :customer_name,
            :email,
            :address,
            :city,
            :state,
            :pincode,
            :customer_phone,
            :total_amount,
            :payment_method,
            :payment_status,
            :status,
            NOW()
        )
    ";

    $orderStmt = $pdo->prepare($orderSql);

    $orderStmt->execute([
        ':order_number' => $orderNumber,
        ':customer_id' => $customerId,
        ':customer_name' => $customerName,
        ':email' => $email,
        ':address' => $address,
        ':city' => $city,
        ':state' => $state,
        ':pincode' => $pincode,
        ':customer_phone' => $customerPhone,
        ':total_amount' => $totalAmount,
        ':payment_method' => $paymentMethod,
        ':payment_status' => $paymentStatus,
        ':status' => $orderStatus
    ]);

    $orderId = $pdo->lastInsertId();

    // =====================================
    // INSERT ORDER ITEMS
    // =====================================

    $itemSql = "
        INSERT INTO order_items (
            order_id,
            product_id,
            product_name,
            quantity,
            unit_price
        ) VALUES (
            :order_id,
            :product_id,
            :product_name,
            :quantity,
            :unit_price
        )
    ";

    $itemStmt = $pdo->prepare($itemSql);

    // Stock update query
    $stockStmt = $pdo->prepare("
        UPDATE products
        SET stock = stock - :quantity
        WHERE id = :product_id
    ");

    foreach ($orderItems as $item) {

        $itemStmt->execute([
            ':order_id' => $orderId,
            ':product_id' => $item['product_id'],
            ':product_name' => $item['product_name'],
            ':quantity' => $item['quantity'],
            ':unit_price' => $item['unit_price']
        ]);

        $stockStmt->execute([
            ':quantity' => $item['quantity'],
            ':product_id' => $item['product_id']
        ]);
    }

    // =====================================
    // INSERT ORDER STATUS HISTORY
    // =====================================

    $historySql = "
        INSERT INTO order_status_history (
            order_id,
            status,
            note,
            created_at
        ) VALUES (
            :order_id,
            :status,
            :note,
            NOW()
        )
    ";

    $historyStmt = $pdo->prepare($historySql);

    $historyStmt->execute([
        ':order_id' => $orderId,
        ':status' => $orderStatus,
        ':note' => 'Order placed successfully.'
    ]);

    // =====================================
    // COMMIT TRANSACTION
    // =====================================

    $pdo->commit();

    // Save order details in session
    $_SESSION['last_order_number'] = $orderNumber;
    $_SESSION['last_order_id'] = $orderId;

    // Empty cart
    unset($_SESSION['cart']);

    // Redirect to success page
    header("Location: order-success.php?order=" . urlencode($orderNumber));
    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "
    <div style='max-width:600px;margin:50px auto;text-align:center;
                font-family:Arial;padding:20px;'>
        <h2>Order Could Not Be Placed</h2>
        <p>" . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>
        <a href='checkout.php'>Back to Checkout</a>
    </div>";

    exit;
}
?>