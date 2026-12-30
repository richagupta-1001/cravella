<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection
require_once __DIR__ . '/frostella_admin/config/database.php';

// Check Last Order
$orderNumber = $_SESSION['last_order_number'] ?? '';

if (empty($orderNumber)) {
    header("Location: index.php");
    exit;
}

// Fetch Order Details
$stmt = $pdo->prepare("
    SELECT * FROM orders 
    WHERE order_number = :order_number
    LIMIT 1
");

$stmt->execute([
    ':order_number' => $orderNumber
]);

$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: index.php");
    exit;
}

// Fetch Order Items
$itemStmt = $pdo->prepare("
    SELECT * FROM order_items
    WHERE order_id = :order_id
");

$itemStmt->execute([
    ':order_id' => $order['id']
]);

$orderItems = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

// Clear session after fetching order
unset($_SESSION['last_order_number']);

include 'header.php';
?>

<style>
.order-success-section {
    padding: 70px 0;
    background: #fafafa;
}

.success-card {
    max-width: 850px;
    margin: auto;
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.07);
}

.success-icon {
    width: 85px;
    height: 85px;
    background: #e8f8ed;
    color: #28a745;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 45px;
    margin: 0 auto 20px;
}

.success-title {
    color: #28a745;
    font-size: 30px;
    font-weight: 700;
}

.order-info {
    background: #fafafa;
    padding: 20px;
    border-radius: 10px;
    margin-top: 30px;
}

.order-info p {
    margin-bottom: 10px;
    color: #555;
}

.order-info strong {
    color: #222;
}

.order-table {
    width: 100%;
    margin-top: 25px;
    border-collapse: collapse;
}

.order-table th,
.order-table td {
    padding: 13px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

.order-table th {
    background: #f8f8f8;
}

.order-total {
    text-align: right;
    margin-top: 25px;
}

.order-total h4 {
    font-weight: 700;
}

.success-buttons {
    margin-top: 30px;
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.success-buttons a {
    padding: 12px 25px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
}

.shop-btn {
    background: #e7a13d;
    color: white;
}

.home-btn {
    background: #222;
    color: white;
}

@media(max-width:576px) {
    .success-card {
        padding: 20px 15px;
    }

    .order-table th,
    .order-table td {
        padding: 9px 5px;
        font-size: 13px;
    }
}
</style>

<main>

    <section class="order-success-section">

        <div class="container">

            <div class="success-card text-center">

                <div class="success-icon">
                    &#10003;
                </div>

                <h2 class="success-title">
                    Thank You For Your Order!
                </h2>

                <p class="text-muted mt-2">
                    Your order has been placed successfully.
                    We are excited to prepare your delicious treats!
                </p>

                <div class="order-info text-start">

                    <h4 class="mb-3">Order Information</h4>

                    <p>
                        <strong>Order Number:</strong>
                        <?= htmlspecialchars($order['order_number']) ?>
                    </p>

                    <p>
                        <strong>Order Date:</strong>
                        <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
                    </p>

                    <p>
                        <strong>Payment Method:</strong>
                        <?= htmlspecialchars($order['payment_method']) ?>
                    </p>

                    <p>
                        <strong>Payment Status:</strong>
                        <span style="color:#28a745;">
                            <?= htmlspecialchars($order['payment_status']) ?>
                        </span>
                    </p>

                    <p>
                        <strong>Order Status:</strong>
                        <?= htmlspecialchars($order['status']) ?>
                    </p>

                </div>

                <!-- Customer Details -->

                <div class="order-info text-start">

                    <h4 class="mb-3">Delivery Details</h4>

                    <p>
                        <strong>Name:</strong>
                        <?= htmlspecialchars($order['customer_name']) ?>
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <?= htmlspecialchars($order['email']) ?>
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        <?= htmlspecialchars($order['customer_phone']) ?>
                    </p>

                    <p>
                        <strong>Address:</strong>
                        <?= htmlspecialchars($order['address']) ?>,
                        <?= htmlspecialchars($order['city']) ?>,
                        <?= htmlspecialchars($order['state']) ?> -
                        <?= htmlspecialchars($order['pincode']) ?>
                    </p>

                </div>

                <!-- Ordered Products -->

                <div class="text-start mt-4">

                    <h4>Order Summary</h4>

                    <div class="table-responsive">

                        <table class="order-table">

                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Qty</th>

                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($orderItems as $item): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($item['product_name']) ?>
                                    </td>

                                    <td>
                                        ₹<?= number_format($item['unit_price'], 2) ?>
                                    </td>

                                    <td>
                                        <?= (int)$item['quantity'] ?>
                                    </td>



                                </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- Total Amount -->

                <div class="order-total">

                    <p>
                        Subtotal:
                        <strong>
                            ₹<?=number_format($order['total_amount'], 2) ?>
                        </strong>
                    </p>



                    <h4>
                        Total Amount:
                        <span style="color:#e7a13d;">
                            ₹<?= number_format($order['total_amount'], 2) ?>
                        </span>
                    </h4>

                </div>

                <!-- Buttons -->

                <div class="success-buttons">

                    <a href="products.php?name=<?php echo urlencode($row['slug']); ?>" class="shop-btn">
                        Continue Shopping
                    </a>

                    <a href="index.php" class="home-btn">
                        Back To Home
                    </a>

                </div>

            </div>

        </div>

    </section>

</main>

<?php include 'footer.php'; ?>