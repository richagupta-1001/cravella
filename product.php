<?php

// =====================================
// DATABASE CONNECTION
// =====================================

require_once __DIR__ . '/frostella_admin/config/database.php';

// =====================================
// GET PRODUCT SLUG
// =====================================

$product_slug = trim($_GET['file_name'] ?? $_GET['name'] ?? '');

$product_slug = strtolower(
    pathinfo($product_slug, PATHINFO_FILENAME)
);

if (empty($product_slug)) {
    die("Product slug is missing!");
}

// =====================================
// FETCH SINGLE PRODUCT
// =====================================

$sql = "SELECT * FROM products
        WHERE slug = :slug
        AND status = 'active'
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':slug' => $product_slug
]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

// =====================================
// PRODUCT NOT FOUND
// =====================================

if (!$product) {
    include "header.php";
    echo '<div class="container py-5 text-center">
            <h3>Product not found!</h3>
            <a href="products.php" class="btn btn-primary mt-3">
                Back to Products
            </a>
          </div>';
    include "footer.php";
    exit;
}

// =====================================
// FETCH ALL PRODUCT IMAGES
// =====================================

$image_sql = "SELECT image_path
              FROM product_images
              WHERE product_id = :product_id";

$image_stmt = $pdo->prepare($image_sql);

$image_stmt->execute([
    ':product_id' => $product['id']
]);

$product_images = $image_stmt->fetchAll(PDO::FETCH_COLUMN);

// Primary image fallback
if (empty($product_images)) {
    $product_images[] = 'products/default.jpg';
}

// =====================================
// IMAGE PATH
// =====================================

$image_base = "/frostella_admin/uploads/";

include "header.php";

?>

<section class="da-breadcrumb margin-b-50">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="da-breadcrumb-inner">

                    <h2 class="da-breadcrumb-title">
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h2>

                    <ul class="da-breadcrumb-list">
                        <li class="da-breadcrumb-item">
                            <a href="index.php">Home</a>
                        </li>

                        <li>
                            <i class="ri-arrow-right-double-fill"></i>
                        </li>

                        <li class="da-breadcrumb-item">
                            <a href="product/<?php echo $row['slug']; ?>">Products</a>
                        </li>

                        <li>
                            <i class="ri-arrow-right-double-fill"></i>
                        </li>

                        <li class="da-breadcrumb-item active">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </li>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</section>
<section class="da-single-product">
    <div class="container">
        <div class="row">
            <div class="da-product-rightside col-xl-9 col-lg-8 order-lg-last col-md-12 order-md-first margin-b-30">
                <!-- Single product content Start -->

                <div class="single-pro-block">
                    <div class="single-pro-inner">
                        <div class="row">
                            <div class="single-pro-img">
                                <div class="single-product-scroll">


                                    <div class="single-product-cover">
                                        <?php foreach ($product_images as $image) { ?>
                                        <div class="da-single-slide zoom-image-hover">
                                            <img class="img-responsive"
                                                src="<?php echo htmlspecialchars($image_base . $image); ?>"
                                                alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        </div>
                                        <?php } ?>

                                    </div>

                                </div>
                            </div>
                            <div class="single-pro-desc m-t-991">
                                <div class="single-pro-content">
                                    <h5 class="da-single-title"> <?php echo htmlspecialchars($product['name']); ?></h5>
                                    <div class="da-single-rating-wrap">
                                        <div class="da-single-rating">
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill"></i>
                                            <i class="ri-star-fill grey"></i>
                                        </div>
                                        <span class="da-read-review">
                                            |&nbsp;&nbsp;<a href="#da-spt-nav-review">992 Ratings</a>
                                        </span>
                                    </div>

                                    <div class="da-single-price-stoke">

                                        <div class="da-single-price">
                                            <div class="final-price">
                                                <?php echo htmlspecialchars($product['price']); ?><span
                                                    class="price-des">-78%</span>
                                            </div>
                                            <div class="mrp"></div>
                                        </div>
                                        <div class="da-single-stoke">
                                            <span class="da-single-sku">SKU#:
                                                <?php echo htmlspecialchars($product['sku'] ?? 'N/A'); ?></span>
                                            <span class="da-single-ps-title">

                                                <?php
                                                echo ((int)$product['stock'] > 0)
                                                    ? 'IN STOCK'
                                                    : 'OUT OF STOCK';
                                                ?>

                                            </span>
                                        </div>
                                    </div>

                                    <div class="da-single-desc">
                                        <?php echo nl2br(htmlspecialchars($product['description'] ?? '')); ?></div>

                                    <div class="da-single-list">

                                        <ul>
                                            <li>
                                                <strong>Availability :</strong>

                                                <?php echo ((int)$product['stock'] > 0) ? 'Available' : 'Sold Out'; ?>

                                            </li>

                                        </ul>

                                    </div>


                                    <div class="da-single-qty">
                                        <div class="qty-plus-minus">
                                            <input class="qty-input" type="number" name="quantity" value="1" min="1"
                                                max="<?php echo (int)$product['stock']; ?>">

                                        </div>


                                        <div class="da-single-wishlist">

                                            <button type="button" class="da-wishlist"
                                                data-id="<?php echo (int)$product['id']; ?>">
                                                <i class="ri-heart-line"></i>
                                            </button>
                                        </div>

                                        <li class="da-btn-group">
                                            <a href="javascript:void(0)" class="add-to-cart"
                                                data-id="<?php echo (int)$product['id']; ?>" title="Add To Cart">
                                                <form action="cart.php" method="POST">

                                                    <input type="hidden" name="product_id"
                                                        value="<?php echo (int)$product['id']; ?>">

                                                    <input type="hidden" name="quantity" value="1">
                                                    <div class="add-to-cart">
                                                        <button type="submit" name="add_to_cart" title="Add To Cart"
                                                            style="border:0;background:none;cursor:pointer;">

                                                            <i class="ri-shopping-bag-4-line"></i>

                                                        </button>
                                                    </div>

                                                </form>
                                            </a>
                                        </li>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
            <!-- Sidebar Area Start -->
            <div class="da-shop-sidebar col-xl-3 col-lg-4 order-lg-first col-md-12 order-md-last m-t-991">
                <div id="shop_sidebar">
                    <div class="da-sidebar-wrap">
                        <!-- Sidebar Category Block -->
                        <div class="da-sidebar-block drop">
                            <div class="da-sb-title">
                                <h3 class="da-sidebar-title">Category</h3>
                            </div>
                            <div class="cat-list">
                                <div class="da-sb-block-content p-t-15">
                                    <ul>
                                        <li>
                                            <a href="javascript:void(0)" class="da-sidebar-block-item main drop">Breads
                                                &
                                                Croissants</a>
                                            <ul style="display: block;">
                                                <?php  $sql = "SELECT 
            products.id,
            products.name,
            products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 0,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                <li>
                                                    <a
                                                        href="product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>

                                                </li>
                                                <?php } ?>

                                            </ul>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                            <div class="cat-list">
                                <div class="da-sb-block-content p-t-15">
                                    <ul>
                                        <li>
                                            <a href="javascript:void(0)" class="da-sidebar-block-item main drop">Dessert
                                                Jars</a>
                                            <ul style="display: block;">
                                                <?php  $sql = "SELECT 
            products.id,
            products.name,
            products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 3,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                <li>
                                                    <a
                                                        href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>

                                                </li>
                                                <?php } ?>

                                            </ul>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                            <div class="cat-list">
                                <div class="da-sb-block-content p-t-15">
                                    <ul>
                                        <li>
                                            <a href="javascript:void(0)"
                                                class="da-sidebar-block-item main drop">Cookies</a>

                                            <ul style="display: block;">
                                                <?php  $sql = "SELECT 
            products.id,
            products.name,
            products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 6,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                <li>
                                                    <a
                                                        href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>

                                                </li>
                                                <?php } ?>

                                            </ul>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                            <div class="cat-list">
                                <div class="da-sb-block-content p-t-15">
                                    <ul>
                                        <li>
                                            <a href="javascript:void(0)"
                                                class="da-sidebar-block-item main drop">Donuts</a>

                                            <ul style="display: block;">
                                                <?php  $sql = "SELECT 
            products.id,
            products.name,
            products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 9,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                <li>
                                                    <a
                                                        href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>

                                                </li>
                                                <?php } ?>

                                            </ul>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                            <div class="cat-list">
                                <div class="da-sb-block-content p-t-15">
                                    <ul>
                                        <li>
                                            <a href="javascript:void(0)"
                                                class="da-sidebar-block-item main drop">Brownies</a>

                                            <ul style="display: block;">
                                                <?php  $sql = "SELECT 
            products.id,
            products.name,
            products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 12,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                <li>
                                                    <a
                                                        href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>

                                                </li>
                                                <?php } ?>

                                            </ul>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                            <div class="cat-list">
                                <div class="da-sb-block-content p-t-15">
                                    <ul>
                                        <li>
                                            <a href="javascript:void(0)"
                                                class="da-sidebar-block-item main drop">Pastries</a>

                                            <ul style="display: block;">
                                                <?php  $sql = "SELECT 
            products.id,
            products.name,
            products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 15,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                <li>
                                                    <a
                                                        href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>

                                                </li>
                                                <?php } ?>

                                            </ul>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                            <div class="cat-list">
                                <div class="da-sb-block-content p-t-15">
                                    <ul>
                                        <li>
                                            <a href="javascript:void(0)"
                                                class="da-sidebar-block-item main drop">Cupcakes &
                                                Muffins</a>

                                            <ul style="display: block;">
                                                <?php  $sql = "SELECT 
            products.id,
            products.name,
            products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 18,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                <li>
                                                    <a
                                                        href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>

                                                </li>
                                                <?php } ?>

                                            </ul>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                            <div class="cat-list">
                                <div class="da-sb-block-content p-t-15">
                                    <ul>
                                        <li>
                                            <a href="javascript:void(0)"
                                                class="da-sidebar-block-item main drop">Celebration
                                                Cakes</a>

                                            <ul style="display: block;">
                                                <?php  $sql = "SELECT 
            products.id,
            products.name,
            products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 21,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                <li>
                                                    <a
                                                        href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>

                                                </li>
                                                <?php } ?>

                                            </ul>
                                        </li>
                                    </ul>
                                </div>

                            </div>

                        </div>

                        <!-- Sidebar Price Block -->

                        <!-- Sidebar tags -->
                        <div class="da-sidebar-block">
                            <div class="da-sb-title">
                                <h3 class="da-sidebar-title">Category</h3>
                            </div>
                            <div class="da-tag-block da-sb-block-content">
                                <?php 
                    $sql = "SELECT 
            categories.id,
            categories.name,categories.slug,
            category_images.image_path
        FROM categories
        LEFT JOIN category_images 
        ON categories.id = category_images.category_id
        ORDER BY categories.id DESC";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($categories as $row) {
?>
                                <a href="products.php?name=<?php echo urlencode($row['slug']); ?>"
                                    class="da-btn-2"><?php echo $row['name']; ?></a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="da-new-product padding-t-50">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="section-detail">
                        <h2 class="da-title">Related <span>Products</span></h2>
                        <p>Shop best related product and get free shipping!</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="da-new-product-slider mtb-minus-12 owl-carousel">
            <?php 
                    $sql = "SELECT 
            products.id,
            products.name,
            product_images.image_path,
            products.price,
            products.slug
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
            <div class="da-product-card" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                <div class="da-pro-box">
                    <div class="da-pro-img" style="object-fit: cover;">

                        <a href="/product/<?php echo $row['slug']; ?>">
                            <div class="inner-img">
                                <img class="main-img da-product-img"
                                    src="/frostella_admin/uploads/<?php echo htmlspecialchars($row['image_path'] ?? ''); ?>"
                                    alt="product-1">
                                <img class="hover-img"
                                    src="/frostella_admin/uploads/<?php echo htmlspecialchars($row['image_path'] ?? ''); ?>"
                                    alt="product-1">
                            </div>
                        </a>
                        <ul class="da-pro-actions">
                            <li>
                                <button type="button" class="da-wishlist da-btn-group" data-id="<?php echo (int)$row['id']; ?>"
                                    style="border:8;background:black;cursor:pointer;">
                                    <i class=" ri-heart-line"></i>
                                </button>
                            </li>
                            <li class="da-btn-group">
                                <a href="/product/<?php echo $row['slug']; ?>">
                                    <i class="ri-eye-line"></i>
                                </a>
                            </li>

                            <li class="da-btn-group">
                                <a href="/product/<?php echo $row['slug']; ?>"
                                    class="add-to-cart" data-id="<?php echo (int)$row['id']; ?>" title="Add To Cart">
                                    <form action="cart.php" method="POST">

                                        <input type="hidden" name="product_id" value="<?php echo (int)$row['id']; ?>">

                                        <input type="hidden" name="quantity" value="1">
                                        <div class="add-to-cart">
                                            <button type="submit" name="add_to_cart" title="Add To Cart"
                                                style="border:0;background:none;cursor:pointer;">

                                                <i class="ri-shopping-bag-4-line"></i>

                                            </button>
                                        </div>

                                    </form>
                                </a>
                            </li>
                        </ul>

                    </div>
                    <div class="da-pro-contact">

                        <h4 class="da-pro-title"><a
                                href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']; ?></a>
                        </h4>
                        <div class="da-price">
                            <div class="inner-price">
                                <span class="new-price"><?php echo $row['price']; ?></span>

                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <?php }?>

        </div>
    </div>
</section>

<?php include "footer.php"; ?>