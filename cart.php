<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/frostella_admin/config/database.php';
// =================================
// ADD TO CART ACTION
// =================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    if ($product_id > 0) {

        $stmt = $pdo->prepare("
            SELECT id, name, stock
            FROM products
            WHERE id = ? AND status = 'active'
            LIMIT 1
        ");

        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {

            if ((int)$product['stock'] > 0) {

                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }

                $old_quantity = (int)($_SESSION['cart'][$product_id] ?? 0);
                $new_quantity = $old_quantity + $quantity;

                if ($new_quantity <= (int)$product['stock']) {

                    $_SESSION['cart'][$product_id] = $new_quantity;
                    $_SESSION['cart_message'] = 'Product added to cart successfully!';

                } else {

                    $_SESSION['cart_message'] = 'Available stock limit reached!';

                }

            } else {

                $_SESSION['cart_message'] = 'Product is out of stock!';

            }

        } else {

            $_SESSION['cart_message'] = 'Product not found!';

        }

    } else {

        $_SESSION['cart_message'] = 'Invalid product ID!';

    }

    header("Location: cart.php");
    exit;
}

// =================================
// CART SESSION
// =================================

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cartItems = [];
$subtotal = 0;
$totalItems = 0;

// =================================
// FETCH CART PRODUCTS
// =================================

if (!empty($_SESSION['cart'])) {

    $cart = $_SESSION['cart'];

    $ids = array_map('intval', array_keys($cart));

    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $sql = "
        SELECT
            p.*,
            (
                SELECT pi.image_path
                FROM product_images pi
                WHERE pi.product_id = p.id
                LIMIT 1
            ) AS image_path
        FROM products p
        WHERE p.id IN ($placeholders)
        AND p.status = 'active'
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($ids);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $validCart = [];

    foreach ($products as $product) {

        $id = (int)$product['id'];

        $quantity = (int)$cart[$id];

        $stock = (int)$product['stock'];

        if ($stock <= 0) {
            continue;
        }

        $quantity = min($quantity, $stock);

        // Product price
        $price = (
            $product['sale_price'] > 0 &&
            $product['sale_price'] < $product['price']
        )
            ? (float)$product['sale_price']
            : (float)$product['price'];

        $total = $price * $quantity;

        $product['quantity'] = $quantity;
        $product['final_price'] = $price;
        $product['total'] = $total;

        $cartItems[] = $product;

        $validCart[$id] = $quantity;

        $subtotal += $total;
        $totalItems += $quantity;
    }

    $_SESSION['cart'] = $validCart;
}

$delivery = 0;
$discount = 0;
$grandTotal = $subtotal + $delivery - $discount;

function cartEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

include 'header.php';

?>
<?php if (!empty($_SESSION['cart_message'])): ?>

<div class="container mt-3">
    <div class="alert alert-info">
        <?php
            echo htmlspecialchars($_SESSION['cart_message']);
            unset($_SESSION['cart_message']);
            ?>
    </div>
</div>

<?php endif; ?>

<!-- Breadcrumb -->
<section class="da-breadcrumb-2 margin-b-50">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="da-breadcrumb-inner">

                    <h2 class="da-breadcrumb-title">Cart</h2>

                    <ul class="da-breadcrumb-list">
                        <li class="da-breadcrumb-item">
                            <a href="index.php">Home</a>
                        </li>

                        <li>
                            <i class="ri-arrow-right-double-fill"></i>
                        </li>

                        <li class="da-breadcrumb-item active">
                            Cart
                        </li>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</section>


<!-- Cart Section -->
<section class="da-cart-section padding-tb-40">

    <h2 class="d-none">Cart Page</h2>

    <div class="container">

        <div class="row">

            <!-- LEFT CART SECTION -->

            <div class="da-cart-leftside col-lg-8 col-md-12">

                <div class="da-cart-content">

                    <div class="da-cart-inner">

                        <div class="row">

                            <div class="table-content cart-table-content">

                                <table>

                                    <thead>

                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th style="text-align:center;">
                                                Quantity
                                            </th>
                                            <th>Total</th>
                                            <th></th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php if (!empty($cartItems)): ?>

                                        <?php foreach ($cartItems as $product): ?>

                                        <?php

                                            $image = !empty($product['image_path'])
                                                ? '/frostella_admin/uploads/' . ltrim($product['image_path'], '/')
                                                : 'assets/img/no-image.png';

                                            ?>

                                        <tr class="da-cart-list">

                                            <!-- PRODUCT -->
                                            <td data-label="Product" class="da-cart-pro-name">

                                                <a href="javascript:void(0)">

                                                    <img class="da-cart-pro-img mr-4"
                                                        src="<?php echo cartEscape($image); ?>"
                                                        alt="<?php echo cartEscape($product['name']); ?>">

                                                    <?php echo cartEscape($product['name']); ?>

                                                </a>

                                            </td>


                                            <!-- PRICE -->
                                            <td data-label="Price" class="da-cart-pro-price">

                                                <span class="amount">

                                                    ₹<?php echo number_format($product['final_price'], 2); ?>

                                                </span>

                                            </td>


                                            <!-- QUANTITY -->
                                            <td data-label="Quantity" class="da-cart-pro-qty"
                                                style="text-align:center;">

                                                <form action="update-cart.php" method="POST">

                                                    <input type="hidden" name="product_id"
                                                        value="<?php echo (int)$product['id']; ?>">

                                                    <div class="cart-qty-plus-minus">

                                                        <input class="cart-plus-minus" type="number" name="quantity"
                                                            value="<?php echo $product['quantity']; ?>" min="1"
                                                            max="<?php echo (int)$product['stock']; ?>" required>

                                                    </div>

                                                    <button type="submit" class="da-btn-2 mt-2">

                                                        Update

                                                    </button>

                                                </form>

                                            </td>


                                            <!-- TOTAL -->
                                            <td data-label="Total" class="da-cart-pro-subtotal">

                                                ₹<?php echo number_format($product['total'], 2); ?>

                                            </td>


                                            <!-- REMOVE -->
                                            <td data-label="Remove" class="da-cart-pro-remove">

                                                <form action="remove-cart.php" method="POST">

                                                    <input type="hidden" name="product_id"
                                                        value="<?php echo (int)$product['id']; ?>">

                                                    <button type="submit" class="da-remove-cart-list"
                                                        style="border:0;background:none;" title="Remove">

                                                        <i class="ri-delete-bin-line"></i>

                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                        <?php endforeach; ?>

                                        <?php else: ?>

                                        <tr>
                                            <td colspan="5" class="text-center py-5">

                                                <i class="ri-shopping-bag-3-line" style="font-size:50px;"></i>

                                                <h3>Your Cart is Empty!</h3>

                                                <p>
                                                    No products added to your cart yet.
                                                </p>

                                                <a href="index.php" class="da-btn-2">
                                                    Continue Shopping
                                                </a>

                                            </td>
                                        </tr>

                                        <?php endif; ?>

                                    </tbody>

                                </table>

                            </div>


                            <!-- BOTTOM BUTTONS -->

                            <div class="row">

                                <div class="col-lg-12">

                                    <div class="da-cart-update-bottom">

                                        <a href="index.php">
                                            Continue Shopping
                                        </a>

                                        <?php if (!empty($cartItems)): ?>

                                        <a href="checkout.php" class="da-btn-2">
                                            Check Out
                                        </a>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RIGHT SIDEBAR -->

            <div class="da-cart-rightside col-lg-4 col-md-12 m-t-991">

                <div class="da-sidebar-wrap">

                    <div class="da-sidebar-block">

                        <div class="da-sb-title">

                            <h3 class="da-sidebar-title">
                                Summary
                            </h3>

                        </div>


                        <div class="da-sb-block-content">

                            <div class="da-cart-summary">

                                <div>

                                    <span class="text-left">
                                        Total Items
                                    </span>

                                    <span class="text-right">
                                        <?php echo $totalItems; ?>
                                    </span>

                                </div>


                                <div>

                                    <span class="text-left">
                                        Sub-Total
                                    </span>

                                    <span class="text-right">
                                        ₹<?php echo number_format($subtotal, 2); ?>
                                    </span>

                                </div>


                                <div>

                                    <span class="text-left">
                                        Delivery Charges
                                    </span>

                                    <span class="text-right">
                                        ₹<?php echo number_format($delivery, 2); ?>
                                    </span>

                                </div>


                                <div>

                                    <span class="text-left">
                                        Coupon Discount
                                    </span>

                                    <span class="text-right">
                                        ₹<?php echo number_format($discount, 2); ?>
                                    </span>

                                </div>


                                <div class="da-cart-summary-total">

                                    <span class="text-left">
                                        Total Amount
                                    </span>

                                    <span class="text-right">
                                        ₹<?php echo number_format($grandTotal, 2); ?>
                                    </span>

                                </div>

                            </div>


                            <?php if (!empty($cartItems)): ?>

                            <a href="checkout.php" class="da-btn-2"
                                style="display:block;text-align:center;margin-top:20px;">

                                Proceed To Checkout

                            </a>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<?php include 'footer.php'; ?>