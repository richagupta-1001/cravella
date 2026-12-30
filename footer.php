     <footer class="da-footer margin-t-50">

         <div class="footer-container">
             <div class="footer-top padding-tb-50">
                 <div class="container">
                     <div class="row m-minus-991">
                         <div class="col-sm-12 col-lg-2 da-footer-cat">
                             <div class="da-footer-widget da-footer-company">
                                 <img src="assets/img/logo/logo.png" class="da-footer-logo" alt="footer logo">
                                 <img src="assets/img/logo/logo-dark.png" class="da-footer-dark-logo" alt="footer logo">
                                 <p class="da-footer-detail">Every bite tells a story, and every smile makes our day
                                     sweeter.</p>

                             </div>
                         </div>
                         <div class="col-sm-12 col-lg-2 da-footer-service">
                             <div class="da-footer-widget">
                                 <h4 class="da-footer-heading">Links</h4>
                                 <div class="da-footer-links da-footer-dropdown">
                                     <ul class="align-items-center">
                                         <li class="da-footer-link">
                                             <a href="index.php">Home</a>
                                         </li>
                                         <li class="da-footer-link">
                                             <a href="about.php">About Us</a>
                                         </li>
                                         <li class="da-footer-link">
                                             <a href="contact.php">Contact Us</a>
                                         </li>
                                         <li class="da-footer-link">
                                             <a href="terms.php">Terms & Condition</a>
                                         </li>

                                     </ul>
                                 </div>
                             </div>
                         </div>

                         <div class="col-sm-12 col-lg-3 da-footer-account">
                             <div class="da-footer-widget">
                                 <h4 class="da-footer-heading">Products</h4>
                                 <div class="da-footer-links da-footer-dropdown">
                                     <ul class="align-items-center">
                                         <?php
                    $sql = "SELECT 
            products.id,products.slug,
            products.name,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 12,25";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
    ?>
                                         <li class="da-footer-link">
                                             <a
                                                 href="cravella/frostella_admin/product/<?php echo $row['slug']; ?>"><?php echo $row['name'] ?></a>
                                         </li>
                                         <?php
}
?>
                                     </ul>
                                 </div>
                             </div>
                         </div>
                         <div class="col-sm-12 col-lg-3 da-footer-info">
                             <div class="da-footer-widget">
                                 <h4 class="da-footer-heading">Products</h4>
                                 <div class="da-footer-links da-footer-dropdown">
                                     <ul class="align-items-center">
                                         <?php 
                    $sql = "SELECT 
            products.id,
            products.name,products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 0,12";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                         <li class="da-footer-link">
                                             <a
                                                 href="cravella/frostella_admin/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>
                                         </li>

                                         <?php } ?>
                                     </ul>
                                 </div>
                             </div>
                         </div>
                         <div class="col-sm-12 col-lg-2 da-footer-cont-social">
                             <div class="da-footer-contact">
                                 <div class="da-footer-widget">
                                     <h4 class="da-footer-heading">Contact</h4>
                                     <div class="da-footer-links da-footer-dropdown">
                                         <ul class="align-items-center">
                                             <li class="da-footer-link da-foo-location">
                                                 <span class="mt-15px">
                                                     <i class="ri-map-pin-line"></i>
                                                 </span>
                                                 <p> New Delhi, India</p>
                                             </li>
                                             <li class="da-footer-link da-foo-call">
                                                 <span>
                                                     <i class="ri-whatsapp-line"></i>
                                                 </span>
                                                 <a href="tel:+919000012345">+ 91 90000 12345</a>
                                             </li>
                                             <li class="da-footer-link da-foo-mail">
                                                 <span>
                                                     <i class="ri-mail-line"></i>
                                                 </span>
                                                 <a
                                                     href="mailto:support@cravellabakery.com">support@cravellabakery.com</a>
                                             </li>
                                         </ul>
                                     </div>
                                 </div>
                             </div>
                             <div class="da-footer-social">
                                 <div class="da-footer-widget">
                                     <div class="da-footer-links da-footer-dropdown">
                                         <ul class="align-items-center">
                                             <li class="da-footer-link">
                                                 <a href="javascript:void(0)"><i class="ri-facebook-fill"></i></a>
                                             </li>
                                             <li class="da-footer-link">
                                                 <a href="javascript:void(0)"><i class="ri-instagram-line"></i></a>
                                             </li>
                                         </ul>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="footer-bottom">
                 <div class="container">

                     <div class="row">
                         <div class="col-md-12">
                             <p class="text-center text-white">Copyright © <?php echo date("Y"); ?>-<?php $this_year = date("Y");
                                                                                            $next_year = $this_year + 1;
                                                                                            echo $next_year; ?> All
                                 Right Reserved.</p>

                         </div>
                     </div>
                 </div>

             </div>

         </div>
         </div>
     </footer>

     <!-- Footer Nav For Mobile-->
     <div class="da-footer-nav">
         <ul>
             <li>
                 <a href="javascript:void(0)" class="da-sidebar-toggle da-category-toggle">
                     <svg class="svg-icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg">
                         <path
                             d="M384 928H192a96 96 0 0 1-96-96V640a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM192 608a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V640a32 32 0 0 0-32-32H192zM784 928H640a96 96 0 0 1-96-96V640a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v144a32 32 0 0 1-64 0V640a32 32 0 0 0-32-32H640a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h144a32 32 0 0 1 0 64zM384 480H192a96 96 0 0 1-96-96V192a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM192 160a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32H192zM832 480H640a96 96 0 0 1-96-96V192a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM640 160a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32H640z">
                         </path>
                     </svg>
                 </a>
             </li>
             <li>
                 <a href="login.php">
                     <svg class="svg-icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg">
                         <path
                             d="M512.476 648.247c-170.169 0-308.118-136.411-308.118-304.681 0-168.271 137.949-304.681 308.118-304.681 170.169 0 308.119 136.411 308.119 304.681C820.594 511.837 682.645 648.247 512.476 648.247L512.476 648.247zM512.476 100.186c-135.713 0-246.12 109.178-246.12 243.381 0 134.202 110.407 243.381 246.12 243.381 135.719 0 246.126-109.179 246.126-243.381C758.602 209.364 648.195 100.186 512.476 100.186L512.476 100.186zM935.867 985.115l-26.164 0c-9.648 0-17.779-6.941-19.384-16.35-2.646-15.426-6.277-30.52-11.142-44.95-24.769-87.686-81.337-164.13-159.104-214.266-63.232 35.203-134.235 53.64-207.597 53.64-73.555 0-144.73-18.537-208.084-53.922-78 50.131-134.75 126.68-159.564 214.549 0 0-4.893 18.172-11.795 46.4-2.136 8.723-10.035 14.9-19.112 14.9L88.133 985.116c-9.415 0-16.693-8.214-15.47-17.452C91.698 824.084 181.099 702.474 305.51 637.615c58.682 40.472 129.996 64.267 206.966 64.267 76.799 0 147.968-23.684 206.584-63.991 124.123 64.932 213.281 186.403 232.277 329.772C952.56 976.901 945.287 985.115 935.867 985.115L935.867 985.115z">
                         </path>
                     </svg>
                 </a>
             </li>
             <?php
$wishlist_count = count($_SESSION['wishlist'] ?? []);
?>
             <li>
                 <a href="wishlist.php">
                     <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                         width="512" height="512" x="0" y="0" viewBox="0 0 512.001 512"
                         style="enable-background:new 0 0 512 512" xml:space="preserve">
                         <g>
                             <path
                                 d="M256 455.516c-7.29 0-14.316-2.641-19.793-7.438-20.684-18.086-40.625-35.082-58.219-50.074l-.09-.078c-51.582-43.957-96.125-81.918-127.117-119.313C16.137 236.81 0 197.172 0 153.871c0-42.07 14.426-80.883 40.617-109.293C67.121 15.832 103.488 0 143.031 0c29.555 0 56.621 9.344 80.446 27.77C235.5 37.07 246.398 48.453 256 61.73c9.605-13.277 20.5-24.66 32.527-33.96C312.352 9.344 339.418 0 368.973 0c39.539 0 75.91 15.832 102.414 44.578C497.578 72.988 512 111.801 512 153.871c0 43.3-16.133 82.938-50.777 124.738-30.993 37.399-75.532 75.356-127.106 119.309-17.625 15.016-37.597 32.039-58.328 50.168a30.046 30.046 0 0 1-19.789 7.43zM143.031 29.992c-31.066 0-59.605 12.399-80.367 34.914-21.07 22.856-32.676 54.45-32.676 88.965 0 36.418 13.535 68.988 43.883 105.606 29.332 35.394 72.961 72.574 123.477 115.625l.093.078c17.66 15.05 37.68 32.113 58.516 50.332 20.961-18.254 41.012-35.344 58.707-50.418 50.512-43.051 94.137-80.223 123.469-115.617 30.344-36.618 43.879-69.188 43.879-105.606 0-34.516-11.606-66.11-32.676-88.965-20.758-22.515-49.3-34.914-80.363-34.914-22.758 0-43.653 7.235-62.102 21.5-16.441 12.719-27.894 28.797-34.61 40.047-3.452 5.785-9.53 9.238-16.261 9.238s-12.809-3.453-16.262-9.238c-6.71-11.25-18.164-27.328-34.61-40.047-18.448-14.265-39.343-21.5-62.097-21.5zm0 0"
                                 fill="#000000" opacity="1" data-original="#000000"></path>
                         </g>
                     </svg>
                     <span><?php echo $wishlist_count; ?></span>
                 </a>
             </li>
             <?php
$cart_count = count($_SESSION['cart'] ?? []);
?>
             <li>
                 <a href="javascript:void(0)" class="da-header-btn da-cart-toggle">
                     <svg class="svg-icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg">
                         <path
                             d="M351.552 831.424c-35.328 0-63.968 28.64-63.968 63.968 0 35.328 28.64 63.968 63.968 63.968 35.328 0 63.968-28.64 63.968-63.968C415.52 860.064 386.88 831.424 351.552 831.424L351.552 831.424 351.552 831.424zM799.296 831.424c-35.328 0-63.968 28.64-63.968 63.968 0 35.328 28.64 63.968 63.968 63.968 35.328 0 63.968-28.64 63.968-63.968C863.264 860.064 834.624 831.424 799.296 831.424L799.296 831.424 799.296 831.424zM862.752 799.456 343.264 799.456c-46.08 0-86.592-36.448-92.224-83.008L196.8 334.592 165.92 156.128c-1.92-15.584-16.128-28.288-29.984-28.288L95.2 127.84c-17.664 0-32-14.336-32-31.968 0-17.664 14.336-32 32-32l40.736 0c46.656 0 87.616 36.448 93.28 83.008l30.784 177.792 54.464 383.488c1.792 14.848 15.232 27.36 28.768 27.36l519.488 0c17.696 0 32 14.304 32 31.968S880.416 799.456 862.752 799.456L862.752 799.456zM383.232 671.52c-16.608 0-30.624-12.8-31.872-29.632-1.312-17.632 11.936-32.928 29.504-34.208l433.856-31.968c15.936-0.096 29.344-12.608 31.104-26.816l50.368-288.224c1.28-10.752-1.696-22.528-8.128-29.792-4.128-4.672-9.312-7.04-15.36-7.04L319.04 223.84c-17.664 0-32-14.336-32-31.968 0-17.664 14.336-31.968 32-31.968l553.728 0c24.448 0 46.88 10.144 63.232 28.608 18.688 21.088 27.264 50.784 23.52 81.568l-50.4 288.256c-5.44 44.832-45.92 81.28-92 81.28L385.6 671.424C384.8 671.488 384 671.52 383.232 671.52L383.232 671.52zM383.232 671.52">
                         </path>
                     </svg>
                     <span><?php echo $cart_count; ?></span>
                 </a>
             </li>
             <li>
                 <a href="javascript:void(0)" class="da-toggle-menu">
                     <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                         width="512" height="512" x="0" y="0" viewBox="0 0 32 32"
                         style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                         <g>
                             <g data-name="16">
                                 <path
                                     d="M7 10h18a1 1 0 0 0 0-2H7a1 1 0 0 0 0 2zM25 15H7a1 1 0 0 0 0 2h18a1 1 0 0 0 0-2zM25 22H7a1 1 0 0 0 0 2h18a1 1 0 0 0 0-2z"
                                     fill="#000000" opacity="1" data-original="#000000" class=""></path>
                             </g>
                         </g>
                     </svg>
                 </a>
             </li>
         </ul>
     </div>

     <!-- Cart sidebar -->

     <?php


require_once __DIR__ . '/frostella_admin/config/database.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// =====================================
// FETCH CART PRODUCTS
// =====================================

$cartItems = [];
$subtotal = 0;
$totalItems = 0;

if (!empty($_SESSION['cart'])) {

    $ids = array_map('intval', array_keys($_SESSION['cart']));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $sql = "
        SELECT p.*,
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
        $stock = (int)$product['stock'];

        if ($stock <= 0) {
            continue;
        }

        $qty = min((int)$_SESSION['cart'][$id], $stock);

        $price = (
            $product['sale_price'] > 0 &&
            $product['sale_price'] < $product['price']
        )
            ? (float)$product['sale_price']
            : (float)$product['price'];

        $product['quantity'] = $qty;
        $product['final_price'] = $price;
        $product['total'] = $price * $qty;

        $cartItems[] = $product;

        $validCart[$id] = $qty;

        $subtotal += $product['total'];
        $totalItems += $qty;
    }

    $_SESSION['cart'] = $validCart;
}

// =====================================
// FETCH TRENDING PRODUCTS
// =====================================

$trendingStmt = $pdo->query("
    SELECT p.*,
    (
        SELECT pi.image_path
        FROM product_images pi
        WHERE pi.product_id = p.id
        LIMIT 1
    ) AS image_path,
    c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    WHERE p.status = 'active'
    ORDER BY p.id DESC
    LIMIT 6
");

$trendingProducts = $trendingStmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================
// FETCH TOP SELLING PRODUCTS
// =====================================

// Latest active products are used here.
// Replace the ORDER BY with your sales-based
// sorting if you have an order sales count.

$topStmt = $pdo->query("
    SELECT p.*,
    (
        SELECT pi.image_path
        FROM product_images pi
        WHERE pi.product_id = p.id
        LIMIT 1
    ) AS image_path,
    c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    WHERE p.status = 'active'
    ORDER BY p.id DESC
    LIMIT 6
");

$topProducts = $topStmt->fetchAll(PDO::FETCH_ASSOC);


// =====================================
// TOTAL
// =====================================

$delivery = 0;
$discount = 0;

$grandTotal = $subtotal + $delivery - $discount;


// =====================================
// IMAGE FUNCTION
// =====================================

if (!function_exists('sideCartImage')) {
    function sideCartImage($path) {

        if (!empty($path)) {
            return '../frostella_admin/uploads/' . ltrim($path, '/');
        }

        return 'assets/img/no-image.png';
    }
}

if (!function_exists('sideCartEscape')) {
    function sideCartEscape($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
?>

     <!-- =====================================
     SIDE CART OVERLAY
===================================== -->

     <div class="da-side-cart-overlay"></div>

     <div class="da-side-cart">

         <div class="row h-full">

             <!-- LEFT SIDE : TRENDING PRODUCTS -->

             <div class="col-md-5 col-12 d-none-767">

                 <div class="col-md-12">

                     <div class="section-title-3">
                         <div class="section-detail">

                             <h2 class="da-title">
                                 Trending <span>Items</span>
                             </h2>

                         </div>
                     </div>

                 </div>


                 <div class="da-carttop-slider mb-24">

                     <?php foreach ($trendingProducts as $product): ?>

                     <?php
                    $image = sideCartImage($product['image_path']);

                    $price = (
                        $product['sale_price'] > 0 &&
                        $product['sale_price'] < $product['price']
                    ) ? $product['sale_price'] : $product['price'];
                    ?>

                     <div class="col-sm-12 da-all-product-block">

                         <div class="da-all-product-inner">

                             <div class="da-pro-image-outer">

                                 <div class="da-pro-image">

                                     <a href="javascript:void(0)" class="image">

                                         <img class="main-image" src="<?php echo sideCartEscape($image); ?>"
                                             alt="<?php echo sideCartEscape($product['name']); ?>">

                                     </a>

                                 </div>

                             </div>


                             <div class="da-pro-content">

                                 <h5 class="da-pro-title">

                                     <a href="javascript:void(0)">

                                         <?php echo sideCartEscape($product['name']); ?>

                                     </a>

                                 </h5>


                                 <h6 class="da-pro-stitle">

                                     <?php echo sideCartEscape($product['category_name'] ?? 'Bakery'); ?>

                                 </h6>


                                 <div class="da-pro-rat-price">

                                     <div class="da-pro-rat-pri-inner">

                                         <span class="da-price">

                                             <span class="new-price">

                                                 ₹<?php echo number_format((float)$price, 2); ?>

                                             </span>

                                             <?php if ($product['sale_price'] > 0 && $product['sale_price'] < $product['price']): ?>

                                             <span class="old-price">

                                                 ₹<?php echo number_format((float)$product['price'], 2); ?>

                                             </span>

                                             <?php endif; ?>

                                         </span>

                                     </div>

                                 </div>


                                 <form method="POST" action="cart-action.php">

                                     <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">

                                     <input type="hidden" name="quantity" value="1">

                                     <input type="hidden" name="action" value="add">

                                     <button type="submit" class="add-to-carts" title="Add To Cart">

                                         <i class="ri-shopping-bag-4-line"></i>

                                     </button>

                                 </form>

                             </div>

                         </div>

                     </div>

                     <?php endforeach; ?>

                 </div>


                 <!-- TOP SELLING -->

                 <div class="col-md-12">

                     <div class="section-title-3">

                         <div class="section-detail">

                             <h2 class="da-title">
                                 Top <span>Selling</span>
                             </h2>

                         </div>

                     </div>

                 </div>


                 <div class="da-carttop-slider">

                     <?php foreach ($topProducts as $product): ?>

                     <?php
                    $image = sideCartImage($product['image_path']);

                    $price = (
                        $product['sale_price'] > 0 &&
                        $product['sale_price'] < $product['price']
                    ) ? $product['sale_price'] : $product['price'];
                    ?>

                     <div class="col-sm-12 da-all-product-block">

                         <div class="da-all-product-inner">

                             <div class="da-pro-image-outer">

                                 <div class="da-pro-image">

                                     <a href="javascript:void(0)" class="image">

                                         <img class="main-image" src="<?php echo sideCartEscape($image); ?>"
                                             alt="<?php echo sideCartEscape($product['name']); ?>">

                                     </a>

                                 </div>

                             </div>


                             <div class="da-pro-content">

                                 <h5 class="da-pro-title">

                                     <a href="javascript:void(0)">

                                         <?php echo sideCartEscape($product['name']); ?>

                                     </a>

                                 </h5>


                                 <h6 class="da-pro-stitle">

                                     <?php echo sideCartEscape($product['category_name'] ?? 'Bakery'); ?>

                                 </h6>


                                 <div class="da-pro-rat-price">

                                     <div class="da-pro-rat-pri-inner">

                                         <span class="da-price">

                                             <span class="new-price">

                                                 ₹<?php echo number_format((float)$price, 2); ?>

                                             </span>

                                         </span>

                                     </div>

                                 </div>


                                 <form method="POST" action="cart-action.php">

                                     <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">

                                     <input type="hidden" name="quantity" value="1">

                                     <input type="hidden" name="action" value="add">

                                     <button type="submit" class="add-to-carts" title="Add To Cart">

                                         <i class="ri-shopping-bag-4-line"></i>

                                     </button>

                                 </form>

                             </div>

                         </div>

                     </div>

                     <?php endforeach; ?>

                 </div>

             </div>


             <!-- RIGHT SIDE : MY CART -->

             <div class="col-md-7 col-12">

                 <div class="da-inner-cart">


                     <!-- CART HEADER -->

                     <div class="da-top-contact">

                         <div class="da-cart-title">

                             <h4>
                                 My Cart (<?php echo $totalItems; ?>)
                             </h4>

                             <a href="javascript:void(0)" class="da-cart-close" title="Close Cart">
                             </a>

                         </div>

                     </div>


                     <!-- CART ITEMS -->

                     <div class="da-cart-box item">

                         <ul class="da-cart-items">

                             <?php if (!empty($cartItems)): ?>

                             <?php foreach ($cartItems as $product): ?>

                             <?php
                                $image = sideCartImage($product['image_path']);
                                ?>

                             <li class="cart-sidebar-list">


                                 <!-- REMOVE -->

                                 <form method="POST" action="cart-action.php">

                                     <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">

                                     <input type="hidden" name="action" value="remove">

                                     <button type="submit" class="cart-remove-item" title="Remove">

                                         <i class="ri-close-line"></i>

                                     </button>

                                 </form>


                                 <!-- IMAGE -->

                                 <a href="javascript:void(0)" class="da-cart-pro-img">

                                     <img src="<?php echo sideCartEscape($image); ?>"
                                         alt="<?php echo sideCartEscape($product['name']); ?>">

                                 </a>


                                 <!-- DETAILS -->

                                 <div class="da-cart-contact">

                                     <a href="javascript:void(0)" class="da-cart-sub-title">

                                         <?php echo sideCartEscape($product['name']); ?>

                                     </a>


                                     <span class="cart-price">

                                         <span class="new-price">

                                             ₹<?php echo number_format($product['final_price'], 2); ?>

                                         </span>

                                     </span>


                                     <!-- QUANTITY UPDATE -->

                                     <form method="POST" action="cart-action.php">

                                         <input type="hidden" name="product_id"
                                             value="<?php echo (int)$product['id']; ?>">

                                         <input type="hidden" name="action" value="update">

                                         <div class="qty-plus-minus">

                                             <input class="qty-input" type="number" name="quantity"
                                                 value="<?php echo $product['quantity']; ?>" min="1"
                                                 max="<?php echo (int)$product['stock']; ?>" required>

                                         </div>

                                         <button type="submit" class="da-btn-2 mt-2">

                                             Update

                                         </button>

                                     </form>


                                     <div class="cart-item-total mt-2">

                                         <strong>

                                             ₹<?php echo number_format($product['total'], 2); ?>

                                         </strong>

                                     </div>

                                 </div>

                             </li>

                             <?php endforeach; ?>

                             <?php else: ?>

                             <li class="text-center py-5">

                                 <i class="ri-shopping-bag-3-line" style="font-size:45px;"></i>

                                 <h4>Your Cart is Empty!</h4>

                                 <p>No products added to your cart yet.</p>

                                 <a href="index.php" class="da-btn-2">
                                     Continue Shopping
                                 </a>

                             </li>

                             <?php endif; ?>

                         </ul>

                     </div>


                     <!-- CART TOTAL -->

                     <div class="da-bottom-cart">

                         <div class="cart-sub-total">

                             <table class="table cart-table">

                                 <tbody>

                                     <tr>

                                         <td class="title">Sub-Total :</td>

                                         <td class="price">

                                             ₹<?php echo number_format($subtotal, 2); ?>

                                         </td>

                                     </tr>


                                     <tr>

                                         <td class="title">Delivery :</td>

                                         <td class="price">

                                             ₹<?php echo number_format($delivery, 2); ?>

                                         </td>

                                     </tr>


                                     <tr>

                                         <td class="title">Discount :</td>

                                         <td class="price">

                                             ₹<?php echo number_format($discount, 2); ?>

                                         </td>

                                     </tr>


                                     <tr>

                                         <td class="title">
                                             <strong>Total :</strong>
                                         </td>

                                         <td class="price">

                                             <strong>
                                                 ₹<?php echo number_format($grandTotal, 2); ?>
                                             </strong>

                                         </td>

                                     </tr>

                                 </tbody>

                             </table>

                         </div>


                         <!-- BUTTONS -->

                         <div class="cart-btn">

                             <a href="cart.php" class="da-btn-1">
                                 View Cart
                             </a>

                             <?php if (!empty($cartItems)): ?>

                             <a href="checkout.php" class="da-btn-2">
                                 Checkout
                             </a>

                             <?php endif; ?>

                         </div>

                     </div>

                 </div>

             </div>

         </div>

     </div>


     <!-- Category Popup -->
     <div class="da-category-sidebar">
         <div class="da-category-overlay"></div>
         <div class="category-sidebar">
             <div class="category-box">
                 <button type="button" class="da-category-close" title="Close"></button>
                 <div class="container-fluid">
                     <div class="row mb-minus-24">
                         <div class="col-12">
                             <div class="da-category-tags">
                                 <div class="sub-title">
                                     <h4>All Category</h4>
                                 </div>
                                 <div class="da-tags">
                                     <ul>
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
                                         <li>
                                             <a href="products.php?name=<?php echo urlencode($row['slug']); ?>"
                                                 class="da-btn-2"><?php echo $row['name']?></a>
                                         </li>

                                         <?php } ?>
                                     </ul>
                                 </div>
                             </div>
                         </div>
                         <div class="col-12">
                             <div class="row">
                                 <div class="col-12">
                                     <div class="sub-title">
                                         <h4>All Products</h4>
                                     </div>
                                 </div>
                                 <?php 
                    $sql = "SELECT 
            products.id,
            products.name,products.slug,
            product_images.image_path,
            products.price,
            products.sku
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                 <div class="col-xl-2 col-md-4 col-sm-6 col-12 mb-24">
                                     <div class="da-category-box">
                                         <div class="category-detail">
                                             <div class="category-image">
                                                 <img src="frostella_admin/uploads/<?php echo htmlspecialchars($row['image_path'] ?? ''); ?>"
                                                     alt="category">
                                             </div>
                                             <div class="category-sub-contact">
                                                 <h5><a
                                                         href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']; ?></a>
                                                 </h5>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <?php } ?>

                             </div>
                         </div>

                     </div>
                 </div>
             </div>
         </div>
     </div>

     <!-- Quick view Modal -->

     <div class="modal fade" id="bry_quickview_modal" tabindex="-1">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">

                 <div class="modal-header">
                     <h5 class="modal-title">Product Quick View</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                 </div>

                 <div class="modal-body">

                     <div id="quickview-loader" style="display:none;">
                         Loading product...
                     </div>

                     <div id="quickview-error" class="text-danger"></div>

                     <div id="quickview-content" style="display:none;">

                         <div class="row">

                             <div class="col-md-5">
                                 <div id="quickview-images"></div>
                             </div>

                             <div class="col-md-7">

                                 <h3 id="quickview-name"></h3>

                                 <p>Product ID: <span id="quickview-id"></span></p>
                                 <p>SKU: <span id="quickview-sku"></span></p>
                                 <p>Category: <span id="quickview-category"></span></p>
                                 <p>Slug: <span id="quickview-slug"></span></p>

                                 <p>Description:
                                     <span id="quickview-description"></span>
                                 </p>

                                 <h4>
                                     <span id="quickview-price"></span>
                                     <del id="quickview-old-price" style="display:none;"></del>
                                 </h4>

                                 <p>Stock: <span id="quickview-stock"></span></p>
                                 <p>Type: <span id="quickview-type"></span></p>
                                 <p>Status: <span id="quickview-status"></span></p>
                                 <p>Created: <span id="quickview-created"></span></p>

                             </div>
                         </div>
                     </div>

                 </div>
             </div>
         </div>
     </div>

     </div>

     </div>
     <!-- Back to top  -->
     <a href="#Top" class="back-to-top result-placeholder">
         <i class="ri-arrow-up-double-fill"></i>
         <div class="back-to-top-wrap active-progress">
             <svg viewBox="-1 -1 102 102">
                 <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
             </svg>
         </div>
     </a>

     <!-- Theme Custom Cursors -->
     <div class="da-cursor"></div>
     <div class="da-cursor-2"></div>
     <?php include __DIR__ . "/ai-assistant.php"; ?>

     <!-- Feature tools -->
     <div>
         <a href="https://wa.me/9000012345" target="_blank" rel="noopener noreferrer" style="
     position: fixed !important;
     bottom: 120px !important;
     left: 20px !important;
     width: 60px !important;
     height: 60px !important;
     border-radius: 100% !important;
     display: flex !important;
     align-items: center !important;
     justify-content: center !important;
     animation: pulse 3s infinite !important;
     background-color: #25d365 !important;
     box-shadow: 0 4px 15px rgba(235, 12, 23, 0) !important;
     z-index: 56565668 !important;
     text-decoration: none !important;
   ">
             <svg viewBox="0 0 24 24" width="34" height="34" style="fill: #ffffff; width: 34px; height: 34px;">
                 <path
                     d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm.01 1.67c4.54 0 8.24 3.7 8.24 8.24 0 2.2-.86 4.28-2.42 5.84-1.56 1.56-3.64 2.42-5.83 2.42-1.43 0-2.83-.37-4.07-1.07l-.29-.17-3.03.8 1.01-2.95-.19-.3A8.17 8.17 0 0 1 3.8 11.91c0-4.54 3.7-8.24 8.25-8.24zm4.53 11.66c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.39-1.72-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.87.85-.87 2.07s.89 2.4 1.02 2.57c.12.17 1.75 2.67 4.24 3.74.59.26 1.05.41 1.41.53.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.23-.17-.48-.29z" />
             </svg>
         </a>
         <div>
             <style>
             .floating-call-btn {
                 position: fixed;
                 bottom: 60px;
                 left: 20px;
                 width: 55px;
                 height: 55px;
                 font-size: 24px;
                 z-index: 1000;
                 transition: transform 0.2s ease;
             }

             .floating-call-btn:hover {
                 transform: scale(1.1);
             }
             </style>

             <!-- Circular Floating Button -->
             <a href="tel:+9000012345" class="floating-call-btn" title="Call Us"
                 style="background-color: #ff4c3b; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                 <i class="ri-phone-fill"></i>
                 <!-- Plugins -->

                 <script src="assets/js/vendor/jquery-3.7.1.min.js"></script>
                 <script src="assets/js/vendor/bootstrap.bundle.min.js"></script>
                 <script src="assets/js/vendor/jquery-ui.min.js"></script>
                 <script src="assets/js/vendor/aos.js"></script>
                 <script src="assets/js/vendor/smoothscroll.min.js"></script>
                 <script src="assets/js/vendor/jquery.mixitup.min.js"></script>
                 <script src="assets/js/vendor/jquery.fancybox.min.js"></script>
                 <script src="assets/js/vendor/slick.min.js"></script>
                 <script src="assets/js/vendor/owl.carousel.min.js"></script>
                 <script src="assets/js/vendor/swiper-bundle.min.js"></script>
                 <script src="assets/js/vendor/jquery.parallaxmouse.min.js"></script>
                 <script src="assets/js/vendor/countdownTimer.js"></script>
                 <script src="assets/js/vendor/nouislider.js"></script>
                 <script src="assets/js/vendor/jquery.zoom.min.js"></script>

                 <!-- main-js -->
                 <script src="assets/js/main.js"></script>
                 <script src="assets/js/vendor/typing.js"></script>

                 <script>
                 document.addEventListener("DOMContentLoaded", function() {

                     const input = document.getElementById("searchInput");
                     const form = document.getElementById("searchForm");
                     const results = document.getElementById("searchResults");

                     if (!input || !results) return;

                     let controller;

                     input.addEventListener("input", function() {

                         const keyword = input.value.trim();

                         if (controller) controller.abort();

                         if (keyword.length < 2) {
                             results.innerHTML = "";
                             results.style.display = "none";
                             return;
                         }

                         controller = new AbortController();

                         fetch("search_ajax.php?q=" + encodeURIComponent(keyword), {
                                 signal: controller.signal
                             })
                             .then(response => response.text())
                             .then(data => {
                                 results.innerHTML = data;
                                 results.style.display = "block";
                             })
                             .catch(error => {
                                 if (error.name !== "AbortError") {
                                     console.error(error);
                                 }
                             });

                     });

                     form.addEventListener("submit", function(e) {
                         e.preventDefault();
                     });

                     document.addEventListener("click", function(e) {
                         if (!e.target.closest(".header-search-area")) {
                             results.style.display = "none";
                         }
                     });

                 });
                 </script>


                 <script>
                 document.addEventListener("DOMContentLoaded", function() {

                     const modalElement = document.getElementById("bry_quickview_modal");

                     if (!modalElement) {
                         console.error("Quick View modal HTML not found!");
                         return;
                     }

                     const loader = document.getElementById("quickview-loader");
                     const content = document.getElementById("quickview-content");
                     const errorBox = document.getElementById("quickview-error");
                     const imageBox = document.getElementById("quickview-images");

                     function setValue(id, value) {
                         const element = modalElement.querySelector("#" + id);

                         if (!element) {
                             throw new Error("Modal HTML ID missing: " + id);
                         }

                         element.textContent =
                             value === null || value === undefined || value === "" ?
                             "N/A" :
                             value;
                     }

                     document.addEventListener("click", async function(event) {

                         const button = event.target.closest(".quick-view-btn");

                         if (!button) return;

                         event.preventDefault();

                         const productId = button.getAttribute("data-id");

                         if (!productId) {
                             alert("Product ID not found!");
                             return;
                         }

                         loader.style.display = "block";
                         content.style.display = "none";
                         errorBox.textContent = "";
                         imageBox.innerHTML = "";

                         // Open modal with loader first
                         const bootstrapModal =
                             bootstrap.Modal.getOrCreateInstance(modalElement);

                         bootstrapModal.show();

                         try {

                             const apiUrl =
                                 "/get_product.php?id=" +
                                 encodeURIComponent(productId);

                             const response = await fetch(apiUrl);

                             if (!response.ok) {
                                 throw new Error("API HTTP Error: " + response.status);
                             }

                             const result = await response.json();

                             console.log("API DATA:", result);

                             if (result.status !== "success" || !result.product) {
                                 throw new Error(result.message || "Product data not found");
                             }

                             const product = result.product;

                             // Product information
                             setValue("quickview-id", product.id);
                             setValue("quickview-name", product.name);
                             setValue("quickview-sku", product.sku);
                             setValue("quickview-category", product.category_name);
                             setValue("quickview-slug", product.slug);
                             setValue("quickview-description", product.description);
                             setValue("quickview-stock", product.stock);
                             setValue("quickview-type", product.product_type);
                             setValue("quickview-status", product.status);
                             setValue("quickview-created", product.created_at);

                             // Price
                             const price = Number(product.price || 0);
                             const salePrice = Number(product.sale_price || 0);

                             if (salePrice > 0 && salePrice < price) {

                                 setValue("quickview-price", "₹" + salePrice.toFixed(2));

                                 const oldPrice =
                                     modalElement.querySelector("#quickview-old-price");

                                 oldPrice.textContent = "₹" + price.toFixed(2);
                                 oldPrice.style.display = "inline";

                             } else {

                                 setValue("quickview-price", "₹" + price.toFixed(2));

                                 const oldPrice =
                                     modalElement.querySelector("#quickview-old-price");

                                 oldPrice.textContent = "";
                                 oldPrice.style.display = "none";
                             }

                             // Images
                             if (Array.isArray(product.images) && product.images.length > 0) {

                                 product.images.forEach(function(item) {

                                     const img = document.createElement("img");

                                     let path = item.image_path || "";

                                     path = path.replace(/^\/+/, "");

                                     img.src =
                                         "/frostella_admin/uploads/" + path;

                                     img.alt = product.name || "Product";
                                     img.className = "img-fluid mb-2";
                                     img.style.width = "100%";

                                     img.onerror = function() {
                                         console.error("Image path incorrect:", img
                                             .src);
                                     };

                                     imageBox.appendChild(img);
                                 });

                             } else {

                                 imageBox.textContent = "No product images available";
                             }

                             loader.style.display = "none";
                             content.style.display = "block";

                         } catch (error) {

                             console.error("QUICK VIEW ERROR:", error);

                             loader.style.display = "none";
                             content.style.display = "none";

                             errorBox.textContent = error.message;
                         }

                     });

                 });
                 </script>

                 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

                 </body>

                 </html>