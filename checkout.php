<?php

// =====================================
// SESSION & DATABASE
// =====================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/frostella_admin/config/database.php';

// =====================================
// CHECK CART
// =====================================

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// =====================================
// FETCH CART PRODUCTS
// =====================================

$cartItems = [];
$subTotal = 0;

$cartIds = array_keys($_SESSION['cart']);

$placeholders = implode(',', array_fill(0, count($cartIds), '?'));

$sql = "
    SELECT
        p.id,
        p.name,
        p.slug,
        p.price,
        p.sale_price,
        p.stock,
        pi.image_path

    FROM products p

    LEFT JOIN (
        SELECT product_id, MIN(id) AS first_image_id
        FROM product_images
        GROUP BY product_id
    ) first_img ON first_img.product_id = p.id

    LEFT JOIN product_images pi
        ON pi.id = first_img.first_image_id

    WHERE p.id IN ($placeholders)
    AND p.status = 'active'
";

$stmt = $pdo->prepare($sql);
$stmt->execute($cartIds);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $product) {

    $id = (int)$product['id'];
    $qty = (int)($_SESSION['cart'][$id] ?? 0);

    if ($qty <= 0) {
        continue;
    }

    $price = ($product['sale_price'] > 0)
        ? $product['sale_price']
        : $product['price'];

    $product['quantity'] = $qty;
    $product['final_price'] = $price;
    $product['subtotal'] = $price * $qty;

    $subTotal += $product['subtotal'];

    $cartItems[] = $product;
}

// =====================================
// REMOVE INVALID CART PRODUCTS
// =====================================

if (empty($cartItems)) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// =====================================
// DELIVERY CHARGE
// =====================================

$deliveryCharge = 0;

$grandTotal = $subTotal + $deliveryCharge;

include "header.php";

?>

<!-- =====================================
     BREADCRUMB
===================================== -->

<section class="da-breadcrumb-2 margin-b-50">

    <div class="container">

        <div class="row">

            <div class="col-12">

                <div class="da-breadcrumb-inner">

                    <h2 class="da-breadcrumb-title">Checkout</h2>

                    <ul class="da-breadcrumb-list">

                        <li class="da-breadcrumb-item">
                            <a href="index.php">Home</a>
                        </li>

                        <li>
                            <i class="ri-arrow-right-double-fill"></i>
                        </li>

                        <li class="da-breadcrumb-item active">
                            Checkout
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================
     CHECKOUT SECTION
===================================== -->

<section class="da-checkout-section padding-tb-40">

    <h2 class="d-none">Checkout Page</h2>

    <div class="container">

        <form action="place_order.php" method="POST">

            <div class="row">

                <!-- =====================================
                     LEFT SIDE
                ===================================== -->

                <div class="da-checkout-leftside col-lg-8 col-md-12">

                    <div class="da-checkout-content">

                        <div class="da-checkout-inner">


                            <!-- =====================================
                                 CUSTOMER DETAILS
                            ===================================== -->

                            <div class="da-checkout-wrap m-b-30">

                                <div class="da-checkout-block da-check-new">

                                    <h3 class="da-checkout-title">
                                        Customer Details
                                    </h3>

                                    <div class="da-check-block-content">

                                        <div class="da-check-subtitle">
                                            Guest Checkout
                                        </div>

                                        <div class="da-new-desc">

                                            Please enter your contact details
                                            and delivery information to
                                            complete your bakery order.

                                        </div>

                                    </div>

                                </div>

                            </div>


                            <!-- =====================================
                                 BILLING DETAILS
                            ===================================== -->

                            <div class="da-checkout-wrap m-b-30">

                                <div class="da-checkout-block da-check-bill">

                                    <h3 class="da-checkout-title">
                                        Billing & Delivery Details
                                    </h3>

                                    <div class="da-bl-block-content">

                                        <div class="da-check-subtitle">
                                            Enter Your Details
                                        </div>

                                        <div class="da-check-bill-form">

                                            <span class="da-bill-wrap da-bill-half">

                                                <label>Full Name *</label>

                                                <input type="text" name="customer_name"
                                                    placeholder="Enter your full name" required>

                                            </span>


                                            <span class="da-bill-wrap da-bill-half">

                                                <label>Email Address *</label>

                                                <input type="email" name="email" placeholder="Enter your email"
                                                    required>

                                            </span>


                                            <span class="da-bill-wrap da-bill-half">

                                                <label>Phone Number *</label>

                                                <input type="tel" name="phone"
                                                    placeholder="Enter 10 digit mobile number" pattern="[0-9]{10}"
                                                    maxlength="10" required>

                                            </span>


                                            <span class="da-bill-wrap">

                                                <label>Address *</label>

                                                <input type="text" name="address" placeholder="House no, Street, Area"
                                                    required>

                                            </span>


                                            <span class="da-bill-wrap da-bill-half">

                                                <label>City *</label>

                                                <input type="text" name="city" placeholder="Enter city" required>

                                            </span>


                                            <span class="da-bill-wrap da-bill-half">

                                                <label>State *</label>

                                                <input type="text" name="state" placeholder="Enter state" required>

                                            </span>


                                            <span class="da-bill-wrap da-bill-half">

                                                <label>Country *</label>

                                                <input type="text" name="country" value="India" readonly>

                                            </span>


                                            <span class="da-bill-wrap da-bill-half">

                                                <label>Post Code / Pincode *</label>

                                                <input type="text" name="pincode" placeholder="Enter 6 digit pincode"
                                                    pattern="[0-9]{6}" maxlength="6" required>

                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            <!-- =====================================
                                 DELIVERY COMMENTS
                            ===================================== -->

                            <div class="da-checkout-wrap m-b-30">

                                <div class="da-checkout-block">

                                    <h3 class="da-checkout-title">
                                        Order Notes
                                    </h3>

                                    <div class="da-bl-block-content">

                                        <span class="da-bill-wrap">

                                            <label>
                                                Special Instructions
                                            </label>

                                            <textarea name="order_comment"
                                                placeholder="Any special instructions for your order..."
                                                rows="4"></textarea>

                                        </span>

                                    </div>

                                </div>

                            </div>


                            <!-- =====================================
                                 PLACE ORDER BUTTON
                            ===================================== -->

                            <span class="da-check-order-btn">

                                <button type="submit" class="da-btn-2" name="place_order">
                                    Place Order
                                </button>

                            </span>


                        </div>

                    </div>

                </div>


                <!-- =====================================
                     RIGHT SIDE
                ===================================== -->

                <div class="da-checkout-rightside col-lg-4 col-md-12 m-t-991">


                    <!-- =====================================
                         ORDER SUMMARY
                    ===================================== -->

                    <div class="da-sidebar-wrap">

                        <div class="da-sidebar-block">

                            <div class="da-sb-title">

                                <h3 class="da-sidebar-title">
                                    Order Summary
                                </h3>

                            </div>


                            <div class="da-sb-block-content">

                                <div class="da-checkout-summary">

                                    <div>

                                        <span class="text-left">
                                            Sub-Total
                                        </span>

                                        <span class="text-right">
                                            ₹<?php echo number_format($subTotal, 2); ?>
                                        </span>

                                    </div>


                                    <div>

                                        <span class="text-left">
                                            Delivery Charges
                                        </span>

                                        <span class="text-right">
                                            <?php if ($deliveryCharge == 0): ?>
                                            Free
                                            <?php else: ?>
                                            ₹<?php echo number_format($deliveryCharge, 2); ?>
                                            <?php endif; ?>
                                        </span>

                                    </div>


                                    <div class="da-checkout-summary-total">

                                        <span class="text-left">
                                            Total Amount
                                        </span>

                                        <span class="text-right">
                                            ₹<?php echo number_format($grandTotal, 2); ?>
                                        </span>

                                    </div>

                                </div>


                                <!-- =====================================
                                     CART PRODUCTS
                                ===================================== -->

                                <div class="da-checkout-pro">

                                    <?php foreach ($cartItems as $item): ?>

                                    <div class="col-sm-12 mb-4">

                                        <div class="da-product-inner">


                                            <div class="da-pro-image-outer">

                                                <div class="da-pro-image">

                                                    <a href="product-details.php?name=<?php echo urlencode($item['slug']); ?>"
                                                        class="image">

                                                        <?php if (!empty($item['image_path'])): ?>

                                                        <img class="main-image"
                                                            src="/frostella_admin/uploads/<?php echo htmlspecialchars($item['image_path']); ?>"
                                                            alt="<?php echo htmlspecialchars($item['name']); ?>">

                                                        <?php else: ?>

                                                        <img src="assets/img/product/placeholder.jpg" alt="Product">

                                                        <?php endif; ?>

                                                    </a>

                                                </div>

                                            </div>


                                            <div class="da-pro-content">

                                                <h5 class="da-pro-title">

                                                    <a
                                                        href="product-details.php?name=<?php echo urlencode($item['slug']); ?>">

                                                        <?php echo htmlspecialchars($item['name']); ?>

                                                    </a>

                                                </h5>


                                                <span class="da-price">

                                                    <span class="new-price">

                                                        ₹<?php echo number_format($item['final_price'], 2); ?>

                                                    </span>

                                                </span>


                                                <div class="mt-2">

                                                    <small>
                                                        Quantity:
                                                        <?php echo $item['quantity']; ?>
                                                    </small>

                                                </div>


                                                <div class="mt-1">

                                                    <strong>

                                                        ₹<?php echo number_format($item['subtotal'], 2); ?>

                                                    </strong>

                                                </div>

                                            </div>


                                        </div>

                                    </div>

                                    <?php endforeach; ?>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- =====================================
                         DELIVERY METHOD
                    ===================================== -->

                    <div class="da-sidebar-wrap da-checkout-del-wrap">

                        <div class="da-sidebar-block">

                            <div class="da-sb-title">

                                <h3 class="da-sidebar-title">
                                    Delivery Method
                                </h3>

                            </div>

                            <div class="da-sb-block-content">

                                <div class="da-checkout-del">

                                    <div class="da-del-desc">

                                        Please select your preferred
                                        delivery method.

                                    </div>

                                    <span class="da-del-option">

                                        <span>

                                            <span class="da-del-opt-head">
                                                Free Shipping
                                            </span>

                                            <input type="radio" id="del1" name="delivery_method" value="free" checked>

                                            <label for="del1">
                                                Rate - ₹0.00
                                            </label>

                                        </span>

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- =====================================
                         PAYMENT METHOD
                    ===================================== -->

                    <div class="da-sidebar-wrap da-checkout-pay-wrap">

                        <div class="da-sidebar-block">

                            <div class="da-sb-title">

                                <h3 class="da-sidebar-title">
                                    Payment Method
                                </h3>

                            </div>

                            <div class="da-sb-block-content">

                                <div class="da-checkout-pay">

                                    <div class="da-pay-desc">

                                        Please select your preferred
                                        payment method.

                                    </div>

                                    <span class="da-pay-option">

                                        <span>

                                            <input type="radio" id="pay1" name="payment_method" value="COD" checked
                                                required>

                                            <label for="pay1">
                                                Cash On Delivery
                                            </label>

                                        </span>

                                    </span>


                                    <span class="da-pay-agree">
                                        <input type="checkbox" id="terms" name="terms" value="1" required>

                                        <label for="terms">
                                            I have read and agree to the
                                            <a href="terms.php">
                                                <span>Terms & Conditions.</span>
                                            </a>
                                        </label>
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- =====================================
                         PAYMENT IMAGE
                    ===================================== -->

                    <div class="da-sidebar-wrap da-check-pay-img-wrap">

                        <div class="da-sidebar-block">

                            <div class="da-sb-title">

                                <h3 class="da-sidebar-title">
                                    Secure Checkout
                                </h3>

                            </div>

                            <div class="da-sb-block-content">

                                <div class="da-check-pay-img-inner">

                                    <div class="da-check-pay-img">

                                        <img src="assets/img/payment/payment.png" alt="Payment Methods">

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                </div>

            </div>

        </form>

    </div>

</section>


<?php include "footer.php"; ?>