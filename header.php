<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?><?php require_once __DIR__ . '/frostella_admin/config/database.php';?>
<?php 
   error_reporting(E_ALL | E_STRICT);
   ini_set('display_errors', 1);
   include('meta.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<?php
                $fullurl = ($_SERVER['REQUEST_URI']);
                // $trimmed = trim($fullurl, ".php");
                $canonical = rtrim($fullurl, '/');
                
        ?>

<head>
    <base href="https://cravellabakery.kesug.com/">
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></title>

    <meta name="keywords" content="<?= htmlspecialchars($metas['key'], ENT_QUOTES, 'UTF-8'); ?>">

    <meta name="description" content="<?= htmlspecialchars($metas['desc'], ENT_QUOTES, 'UTF-8'); ?>">

    <meta property="og:title" content="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">

    <meta property="og:description" content="<?= htmlspecialchars($metas['desc'], ENT_QUOTES, 'UTF-8'); ?>">

    <meta property="og:type" content="website">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Maraviya Infotech">

    <link rel="icon" href="assets/img/logo/logo1.png" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/vendor/remixicon.css">
    <link rel="stylesheet" href="assets/css/vendor/aos.css">
    <link rel="stylesheet" href="assets/css/vendor/animate.min.css">
    <link rel="stylesheet" href="assets/css/vendor/jquery.fancybox.min.css">
    <link rel="stylesheet" href="assets/css/vendor/jquery-ui.min.css">
    <link rel="stylesheet" href="assets/css/vendor/slick.min.css">
    <link rel="stylesheet" href="assets/css/vendor/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/vendor/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/vendor/nouislider.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/ai-assistant.css">
</head>

<body>


    <!-- Loader -->
    <div class="da-loader">
        <img src="assets/img/favicon/favicon.png" alt="logo">
        <span class="loader"></span>
    </div>

    <!-- Header -->
    <header class="da-header">
        <div class="top-header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="inner-top-header">

                            <marquee><a href="javascript:void(0)" style="color: #fff;">Welcome to Cravella, your
                                    ultimate destination for delightful cakes, delicious pastries, freshly baked treats,
                                    and unforgettable sweet moments crafted with love and perfection.</a></marquee>


                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bottom-header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="inner-bottom-header">
                            <div class="cols da-logo-detail">
                                <!-- Header Logo Start -->
                                <div class="header-logo">
                                    <a href="https://cravellabakery.kesug.com/">
                                        <img src="assets/img/logo/logo.png" alt="logo" class="light">
                                        <img src="assets/img/logo/logo.png" alt="logo" class="dark">
                                    </a>
                                </div>
                                <!-- Header Logo End -->
                                <a href="javascript:void(0)" class="da-sidebar-toggle da-category-toggle">
                                    <svg class="svg-icon" viewBox="0 0 1024 1024" version="1.1"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M384 928H192a96 96 0 0 1-96-96V640a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM192 608a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V640a32 32 0 0 0-32-32H192zM784 928H640a96 96 0 0 1-96-96V640a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v144a32 32 0 0 1-64 0V640a32 32 0 0 0-32-32H640a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h144a32 32 0 0 1 0 64zM384 480H192a96 96 0 0 1-96-96V192a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM192 160a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32H192zM832 480H640a96 96 0 0 1-96-96V192a96 96 0 0 1 96-96h192a96 96 0 0 1 96 96v192a96 96 0 0 1-96 96zM640 160a32 32 0 0 0-32 32v192a32 32 0 0 0 32 32h192a32 32 0 0 0 32-32V192a32 32 0 0 0-32-32H640z" />
                                    </svg>
                                </a>
                            </div>
                            <div class="cols">
                                <div class="header-search">
                                    <form class="da-btn-group-form" action="search.php" method="GET" id="searchForm">

                                        <input class="form-control da-search-bar" type="text" name="q" id="searchInput"
                                            placeholder="Search cakes, pastries etc " autocomplete="off" type="text">
                                        <button class="submit" type="submit"><i class="ri-search-line"></i></button>
                                    </form>
                                    <div id="searchResults" class="search-results"></div>
                                </div>
                            </div>

                            <div class="cols da-icons">
                                <div class="da-flex-justify">
                                    <div class="da-header-buttons">
                                        <div class="da-acc-drop">
                                            <a href="javascript:void(0)"
                                                class="da-header-btn da-header-user dropdown-toggle da-user-toggle"
                                                title="Account">
                                                <div class="header-icon">

                                                    <svg fill="none" height="24" viewBox="0 0 24 24" width="24"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g stroke="#2a353d" stroke-width="1.5">
                                                            <path
                                                                d="m6.57757 15.4816c-1.41477.8424-5.12421 2.5625-2.86491 4.715 1.10365 1.0514 2.33283 1.8034 3.87821 1.8034h8.81823c1.5454 0 2.7746-.752 3.8782-1.8034 2.2593-2.1525-1.4501-3.8726-2.8649-4.715-3.3176-1.9755-7.52721-1.9755-10.84483 0z"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                            <path
                                                                d="m16.5 6.5c0 2.48528-2.0147 4.5-4.5 4.5-2.48528 0-4.5-2.01472-4.5-4.5s2.01472-4.5 4.5-4.5c2.4853 0 4.5 2.01472 4.5 4.5z" />
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="da-btn-desc">

                                                    <?php if (isset($_SESSION['customer_id'])): ?>

                                                    <div class="da-header-user">
                                                        <span>
                                                            Welcome,
                                                            <br>
                                                            <strong>
                                                                <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
                                                            </strong>
                                                        </span>


                                                    </div>

                                                    <?php else: ?>

                                                    <div class="da-header-user">

                                                    </div>
                                                    <?php endif; ?>




                                                </div>

                                            </a>
                                            <ul class="da-dropdown-menu">
                                                <li><a class="dropdown-item" href="register.php">Register</a></li>
                                                <li><a class="dropdown-item" href="checkout.php">Checkout</a></li>
                                                <li><a class="dropdown-item" href="login.php">Login</a></li>
                                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                                            </ul>
                                        </div>
                                        <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$wishlistCount = 0;

if (isset($_SESSION['customer_id']) && isset($pdo)) {

    try {

        $customerId = (int) $_SESSION['customer_id'];

        $countQuery = $pdo->prepare("
            SELECT COUNT(*)
            FROM wishlists
            WHERE customer_id = :customer_id
        ");

        $countQuery->execute([
            ':customer_id' => $customerId
        ]);

        $wishlistCount = (int) $countQuery->fetchColumn();

    } catch (PDOException $e) {

        error_log("Wishlist Count Error: " . $e->getMessage());

    }
}
?>


                                        <a href="wishlist.php" class="da-header-btn da-wish-toggle" title="Wishlist">
                                            <div class="header-icon">
                                                <svg fill="none" height="24" viewBox="0 0 24 24" width="24"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="m19.4626 3.99415c-2.6817-1.64492-5.0222-.98204-6.4282.07386-.5766.43295-.8648.64942-1.0344.64942s-.4578-.21647-1.0344-.64942c-1.40598-1.0559-3.74651-1.71878-6.42816-.07386-3.51937 2.15879-4.315719 9.28075 3.80209 15.28925 1.54619 1.1444 2.31927 1.7166 3.66047 1.7166s2.1143-.5722 3.6605-1.7166c8.1178-6.0085 7.3214-13.13046 3.8021-15.28925z"
                                                        stroke="#2a353d" stroke-linecap="round" stroke-width="1.5" />
                                                </svg>
                                            </div>
                                            <div class="da-btn-desc">
                                                <span class="da-btn-title"><b class="da-wishlist-count">
                                                        <?php echo $wishlistCount; ?></b>
                                                </span>
                                                <span class="da-btn-stitle">Wishlist</span>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)" class="da-header-btn da-cart-toggle" title="Cart">
                                            <div class="header-icon">
                                                <svg fill="none" height="24" viewBox="0 0 24 24" width="24"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g stroke="#2a353d" stroke-width="1.5">
                                                        <path
                                                            d="m3.06164 15.1933.36524-2.0714c.43168-2.4483.64752-3.67238 1.50226-4.39714.85475-.72476 2.08257-.72476 4.5382-.72476h5.06536c2.4556 0 3.6834 0 4.5382.72476.8547.72476 1.0705 1.94884 1.5022 4.39714l.3653 2.0714c.5973 3.3878.896 5.0817-.0237 6.1942s-2.6188 1.1125-6.0168 1.1125h-5.7958c-3.39804 0-5.09706 0-6.01677-1.1125s-.62103-2.8064-.02369-6.1942z" />
                                                        <path
                                                            d="m7.5 8 .16782-2.01382c.18776-2.25312 2.07125-3.98618 4.33218-3.98618 2.2609 0 4.1444 1.73306 4.3322 3.98618l.1678 2.01382" />
                                                        <path
                                                            d="m15 11c-.13 1.4131-1.4343 2.5-3 2.5s-2.86998-1.0869-3-2.5"
                                                            stroke-linecap="round" />
                                                    </g>
                                                </svg>
                                                <span class="main-label-note-new"></span>
                                            </div>
                                            <?php
$cart_count = count($_SESSION['cart'] ?? []);
?>
                                            <div class="da-btn-desc">
                                                <span class="da-btn-title"><?php echo $cart_count; ?><b
                                                        class="da-cart-count"></b></b>
                                                    items</span>
                                                <span class="da-btn-stitle">Cart</span>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)" class="da-toggle-menu">
                                            <div class="header-icon">
                                                <i class="ri-menu-3-fill"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="da-main-menu-desk">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="da-inner-menu-desk">
                            <a href="javascript:void(0)" class="da-header-btn da-sidebar-toggle da-category-toggle">
                                <svg fill="none" height="24" viewBox="0 0 24 24" width="24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g stroke="#2a353d" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.5">
                                        <path d="m4 5h12" />
                                        <path d="m4 12h16" />
                                        <path d="m4 19h8" />
                                    </g>
                                </svg>
                            </a>
                            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse"
                                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <i class="ri-menu-2-line"></i>
                            </button>
                            <div class="da-main-menu" id="navbarSupportedContent">
                                <ul class="navbar-nav">
                                    <li class="nav-item da-main-dropdown da-home-nav">
                                        <a class="nav-link da-dropdown-item" href="index.php">Home</a>
                                    </li>
                                    <li><a class="dropdown-item" href="about.php">About Us </a></li>
                                    <li class="nav-item da-main-dropdown">
                                        <a class="nav-link da-dropdown-item" href="javascript:void(0)">Categories</a>
                                        <ul class="mega-menu">
                                            <li>
                                                <ul class="mega-block">

                                                    <li class="menu_title"><a href="javascript:void(0)">Breads &
                                                            Croissants</a></li>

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
                                                            href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>

                                                    </li>
                                                    <?php } ?>

                                                </ul>

                                                <ul class="mega-block">
                                                    <li class="menu_title"><a href="javascript:void(0)">Dessert Jars</a>
                                                    </li>
                                                    <?php  $sql = "SELECT 
            products.id,
            products.name,
            product_images.image_path,products.slug
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 3,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                    <li><a
                                                            href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>
                                                    </li>
                                                    <?php } ?>

                                                </ul>
                                                <ul class="mega-block">
                                                    <li class="menu_title"><a href="javascript:void(0)">Cookies</a></li>
                                                    <?php  $sql = "SELECT 
            products.id,
            products.name,
            product_images.image_path,products.slug
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 6,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                    <li><a
                                                            href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>
                                                    </li>
                                                    <?php } ?>

                                                </ul>
                                                <ul class="mega-block">
                                                    <li class="menu_title"><a href="javascript:void(0)">Donuts</a>
                                                    </li>
                                                    <?php  $sql = "SELECT 
            products.id,
            products.name,products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 9,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                    <li><a
                                                            href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>
                                                    </li>
                                                    <?php } ?>

                                                </ul>
                                                <ul class="mega-block">
                                                    <li class="menu_title"><a href="javascript:void(0)">Brownies
                                                        </a></li>
                                                    <?php  $sql = "SELECT 
            products.id,
            products.name,products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 12,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                    <li><a
                                                            href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>
                                                    </li>
                                                    <?php } ?>

                                                </ul>
                                                <ul class="mega-block">
                                                    <li class="menu_title"><a href="javascript:void(0)">Pastries
                                                        </a></li>
                                                    <?php  $sql = "SELECT 
            products.id,
            products.name,products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 15,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                    <li><a
                                                            href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>
                                                    </li>
                                                    <?php } ?>

                                                </ul>
                                                <ul class="mega-block">
                                                    <li class="menu_title"><a href="javascript:void(0)">Cupcakes &
                                                            Muffins
                                                        </a></li>
                                                    <?php  $sql = "SELECT products.id,
            products.name,products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 18,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                    <li><a
                                                            href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>
                                                    </li>
                                                    <?php } ?>

                                                </ul>
                                                <ul class="mega-block">
                                                    <li class="menu_title"><a href="javascript:void(0)">Celebration
                                                            Cakes
                                                        </a></li>
                                                    <?php  $sql = "SELECT 
            products.id,
            products.name,products.slug,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC LIMIT 21,3";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
?>
                                                    <li><a
                                                            href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a>
                                                    </li>
                                                    <?php } ?>

                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item da-dropdown">
                                        <a class="nav-link da-dropdown-item" href="javascript:void(0)">Products</a>

                                        <ul class="da-dropdown-menu scroll-box">

                                            <?php
                    $sql = "SELECT 
            products.id,products.slug,
            products.name,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) { ?>
                                                                                
                                 <li><a href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name']?></a></li>
                                                    <?php } ?>           
                                </ul>

                                </li>
                                <li><a class="dropdown-item" href="contact.php">Contact Us</a></li>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="da-mobile-menu-overlay"></div>
        <div id="da-mobile-menu" class="da-mobile-menu">
            <div class="da-menu-title">
                <img src="assets/img/logo/logo.png" alt="logo" width="100px" class="light">
                
                <button type="button" class="da-close-menu">×</button>
            </div>
            <div class="da-menu-inner">
                <div class="da-menu-content">
                    <ul>
                        <li>
                            <a href="index.php">Home</a>

                        </li>
                        <li>
                            <a href="about.php">About Us</a>

                        </li>
                        <li>
                            <a href="javascript:void(0)">Categories</a>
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
                            <ul class="sub-menu">
                                <li><a href="products.php?name=<?php echo urlencode($row['slug']); ?>"><?php echo htmlspecialchars($row['name']); ?></a>
                                </li>

                            </ul>
                            <?php } ?>
                        </li>
                       <li>
                            <a href="javascript:void(0)">Products</a>
                            <?php
                    $sql = "SELECT 
            products.id,products.slug,
            products.name,
            product_images.image_path
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        ORDER BY products.id DESC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $row) {
    ?>
                            <ul class="sub-menu">
                                <li><a href="/product/<?php echo $row['slug']; ?>"><?php echo $row['name'] ?></a>
                                </li>

                            </ul>
                            <?php } ?>
                        </li>

                    </ul>
                    </li>




                    <ul class="sub-menu">

                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="cart.php">Cart</a></li>
                        <li><a href="checkout.php">Checkout</a></li>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                    </li>

                    </ul>
                </div>
                <div class="header-res-lan-curr">
                    <!-- Social Start -->
                    <div class="header-res-social">
                        <div class="header-top-social">
                            <ul class="mb-0">
                                <li class="list-inline-item">
                                    <a href="#"><i class="ri-facebook-fill"></i></a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="#"><i class="ri-instagram-line"></i></a>
                                </li>

                            </ul>
                        </div>
                    </div>
                    <!-- Social End -->
                </div>
            </div>
        </div>
    </header>