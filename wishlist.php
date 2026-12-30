<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/frostella_admin/config/database.php';

// Login check
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = (int) $_SESSION['customer_id'];

// Escape output
function wishlistEscape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Product image path helper
function wishlistImage($path) {

    $path = trim((string)($path ?? ''));

    if ($path === '') {
        return "assets/img/product/default.jpg";
    }

    // External image URL
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }

    $path = ltrim($path, '/');

    // Frontend image
    if (strpos($path, 'frontend/') === 0) {
        return "../" . $path;
    }

    // Admin image
    if (strpos($path, 'frostella_admin/') === 0) {
        return "../" . $path;
    }

    // Uploads folder
    if (strpos($path, 'uploads/') === 0) {
        return "/frostella_admin/" . $path;
    }

    // Product image stored as products/image.jpg
    return "/frostella_admin/uploads/" . $path;
}


// Fetch wishlist products
try {

    $sql = "SELECT
                w.id AS wishlist_id,
                p.id AS product_id,
                p.name,
                p.slug,
                p.price,
                p.sale_price,
                p.stock,
                p.status,

                c.name AS category_name,

                (
                    SELECT pi.image_path
                    FROM product_images pi
                    WHERE pi.product_id = p.id
                    ORDER BY pi.id ASC
                    LIMIT 1
                ) AS product_image,

                (
                    SELECT pi.image_path
                    FROM product_images pi
                    WHERE pi.product_id = p.id
                    ORDER BY pi.id ASC
                    LIMIT 1 OFFSET 1
                ) AS hover_image

            FROM wishlists w

            INNER JOIN products p
                ON w.product_id = p.id

            LEFT JOIN categories c
                ON p.category_id = c.id

            WHERE w.customer_id = :customer_id
            AND p.status = 'active'

            ORDER BY w.id DESC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':customer_id' => $customer_id
    ]);

    $wishlist_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("Wishlist Error: " . $e->getMessage());

    $wishlist_products = [];
}

include "header.php";
?>

<!-- Breadcrumb -->
<section class="da-breadcrumb margin-b-50">
    <div class="container">
        <div class="row">
            <div class="col-12">

                <div class="da-breadcrumb-inner">

                    <h2 class="da-breadcrumb-title">
                        My Wishlist
                    </h2>

                    <ul class="da-breadcrumb-list">

                        <li class="da-breadcrumb-item">
                            <a href="index.php">Home</a>
                        </li>

                        <li class="da-breadcrumb-item active">
                            Wishlist
                        </li>

                    </ul>

                </div>

            </div>
        </div>
    </div>
</section>


<!-- Wishlist Section -->
<section class="da-wishlist-list padding-b-50">

    <div class="container">

        <div class="da-wishlist-heading">

            <h2>My Wishlist</h2>

            <p>Your product wish is our first priority.</p>

        </div>


        <div class="row da-wishlist-products" id="wishlistProducts">


            <?php if (!empty($wishlist_products)): ?>


            <?php foreach ($wishlist_products as $product): ?>

            <?php

                    $productId = (int) $product['product_id'];

                    $image = wishlistImage(
                        $product['product_image']
                    );

                    $hoverImage = !empty($product['hover_image'])
                        ? wishlistImage($product['hover_image'])
                        : $image;


                    $price = (float)($product['price'] ?? 0);

                    $salePrice = (float)($product['sale_price'] ?? 0);


                    $hasSale = (
                        $salePrice > 0 &&
                        $salePrice < $price
                    );

                    $finalPrice = $hasSale
                        ? $salePrice
                        : $price;


                    $inStock = (
                        strtolower((string)$product['status']) === 'active'
                        && (int)($product['stock'] ?? 0) > 0
                    );


                    $productUrl = "product/" .
                        rawurlencode($product['slug'] ?? '');

                    ?>


            <div class="col-lg-3 col-md-4 col-sm-6 col-12 wishlist-item" id="wishlist-item-<?php echo $productId; ?>">


                <div class="da-product-card">

                    <div class="da-pro-box">


                        <!-- Product Image -->
                        <div class="da-pro-img">

                            <div class="inner-img">

                                <a href="<?php echo wishlistEscape($productUrl); ?>">

                                    <img class="main-img" src="<?php echo wishlistEscape($image); ?>"
                                        alt="<?php echo wishlistEscape($product['name']); ?>"
                                        onerror="this.onerror=null;this.src='assets/img/product/default.jpg';">

                                    <img class="hover-img" src="<?php echo wishlistEscape($hoverImage); ?>"
                                        alt="<?php echo wishlistEscape($product['name']); ?>"
                                        onerror="this.onerror=null;this.src='assets/img/product/default.jpg';">

                                </a>

                            </div>


                            <!-- Remove Wishlist -->
                            <div class="da-pro-actions">

                                <button type="button" class="remove-wishlist" data-id="<?php echo $productId; ?>"
                                    title="Remove from wishlist">

                                    <i class="ri-delete-bin-line"></i>

                                </button>

                            </div>

                        </div>


                        <!-- Product Details -->
                        <div class="da-pro-contact">


                            <?php if (!empty($product['category_name'])): ?>

                            <span class="da-pro-category">

                                <?php echo wishlistEscape($product['category_name']); ?>

                            </span>

                            <?php endif; ?>


                            <h5 class="da-pro-title">

                                <a href="<?php echo wishlistEscape($productUrl); ?>">

                                    <?php echo wishlistEscape($product['name']); ?>

                                </a>

                            </h5>


                            <!-- Price -->
                            <div class="da-price">

                                <?php if ($hasSale): ?>

                                <span class="new-price">

                                    ₹<?php echo number_format($salePrice, 2); ?>

                                </span>

                                <span class="old-price">

                                    ₹<?php echo number_format($price, 2); ?>

                                </span>

                                <?php else: ?>

                                <span class="new-price">

                                    ₹<?php echo number_format($price, 2); ?>

                                </span>

                                <?php endif; ?>

                            </div>


                            <!-- Stock Status -->
                            <?php if ($inStock): ?>

                            <span class="stock-available">

                                <i class="ri-checkbox-circle-line"></i>

                                In Stock

                            </span>


                            <a href="javascript:void(0)" class="add-to-cart" data-id="<?php echo (int)$productId; ?>"
                                title="Add To Cart">
                                <form action="cart.php" method="POST">

                                    <input type="hidden" name="product_id" value="<?php echo (int)$productId; ?>">

                                    <input type="hidden" name="quantity" value="1">
                                    <div class="add-to-cart wishlist-cart-btn">
                                        <button type="submit" name="add_to_cart" title="Add To Cart"
                                            style="border:0;cursor:pointer; background:none; color:#fff;">

                                            <i class="ri-shopping-bag-4-line"></i>
                                            Add to Cart

                                        </button>
                                    </div>

                                </form>
                            </a>
                            </li>
                            <!-- Add To Cart -->



                            <?php else: ?>

                            <span class="out-of-stock">

                                Out of Stock

                            </span>

                            <?php endif; ?>


                        </div>

                    </div>

                </div>

            </div>


            <?php endforeach; ?>


            <?php else: ?>


            <!-- Empty Wishlist -->
            <div class="col-12" id="emptyWishlist">

                <div class="wishlist-empty text-center">

                    <i class="ri-heart-line"></i>

                    <h3>Your Wishlist is Empty!</h3>

                    <p>
                        You haven't added any products to your wishlist yet.
                    </p>

                    <a href="index.php" class="da-btn">
                        Continue Shopping
                    </a>

                </div>

            </div>


            <?php endif; ?>


        </div>

    </div>

</section>


<style>
/* Wishlist Heading */
.da-wishlist-heading {
    margin-bottom: 30px;
}

.da-wishlist-heading h2 {
    font-size: 26px;
    margin-bottom: 8px;
}


/* Product Image */
.da-wishlist-products .da-pro-img {
    width: 100%;
    overflow: hidden;
    position: relative;
}

.da-wishlist-products .inner-img {
    width: 100%;
    height: 260px;
    overflow: hidden;
    position: relative;
}

.da-wishlist-products .inner-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.da-wishlist-products .inner-img .hover-img {
    position: absolute;
    top: 0;
    left: 0;
    opacity: 0;
    transition: all .4s ease;
}

.da-wishlist-products .da-pro-img:hover .hover-img {
    opacity: 1;
}


/* Product Details */
.da-wishlist-products .da-pro-contact {
    padding: 15px;
}

.da-wishlist-products .da-pro-title {
    min-height: 45px;
}

.da-wishlist-products .da-price {
    margin: 10px 0;
}

.da-wishlist-products .old-price {
    text-decoration: line-through;
    margin-left: 8px;
    color: #999;
}


/* Add To Cart */
.wishlist-cart-btn {
    display: inline-block;
    border: 0;
    padding: 9px 16px;
    margin-top: 10px;
    cursor: pointer;
    background: #d94b72;
    color: #fff;
    border-radius: 4px;
}


/* Remove Wishlist */
.remove-wishlist {
    border: 0;
    background: #fff;
    color: #d94b72;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    cursor: pointer;
}

.remove-wishlist:hover {
    background: #d94b72;
    color: #fff;
}


/* Stock */
.stock-available {
    display: block;
    color: #198754;
    font-size: 13px;
}

.out-of-stock {
    display: block;
    color: #dc3545;
    margin-top: 10px;
}


/* Empty Wishlist */
.wishlist-empty {
    padding: 60px 15px;
}

.wishlist-empty>i {
    font-size: 65px;
    color: #d94b72;
}

.wishlist-empty h3 {
    margin: 15px 0;
}


/* Responsive */
@media(max-width: 576px) {

    .da-wishlist-products .inner-img {
        height: 180px;
    }

}
</style>


<script>
document.addEventListener("DOMContentLoaded", function() {

    // Remove Product From Wishlist
    document.querySelectorAll(".remove-wishlist").forEach(function(button) {

        button.addEventListener("click", function() {

            const productId = this.dataset.id;

            const productCard = document.getElementById(
                "wishlist-item-" + productId
            );

            if (!confirm("Are you sure you want to remove this product from wishlist?")) {
                return;
            }

            const formData = new FormData();

            formData.append("action", "remove");

            formData.append("product_id", productId);


            fetch("wishlist_action.php", {

                    method: "POST",

                    body: formData

                })

                .then(response => response.json())

                .then(data => {

                    if (data.success) {

                        if (productCard) {
                            productCard.remove();
                        }

                        const remainingItems = document.querySelectorAll(
                            ".wishlist-item"
                        );

                        if (remainingItems.length === 0) {

                            document.getElementById("wishlistProducts").innerHTML = `

                            <div class="col-12" id="emptyWishlist">

                                <div class="wishlist-empty text-center">

                                    <i class="ri-heart-line"></i>

                                    <h3>Your Wishlist is Empty!</h3>

                                    <p>
                                        You haven't added any products to your wishlist yet.
                                    </p>

                                    <a href="index.php" class="da-btn">
                                        Continue Shopping
                                    </a>

                                </div>

                            </div>

                        `;

                        }

                    } else {

                        alert(data.message || "Unable to remove product.");

                    }

                })

                .catch(error => {

                    console.error("Wishlist Error:", error);

                    alert("Something went wrong. Please try again.");

                });

        });

    });

});
</script>


<?php include "footer.php"; ?>