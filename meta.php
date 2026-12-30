<?php

// Cravella Website SEO Meta Configuration

$company = 'Cravella';
$company_type = 'Cakes, Pastries & Bakery Products';
$address = 'India';

// Default SEO Values
$title = "Cravella - Premium Cakes, Pastries & Fresh Bakery Products";

$metas = [
    'key' => 'Cravella Bakery, Online Cake Shop, Fresh Cakes, Chocolate Cakes, Pastries, Cupcakes, Brownies, Donuts, Cookies, Dessert Jars',
    'desc' => 'Welcome to Cravella! Explore delicious cakes, pastries, cupcakes, brownies and freshly baked treats. Order your favourite bakery products online.',
    'graph' => ''
];

$links = [
    'schema' => ''
];

// Get Current Page
$current_url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$current_page = basename($current_url);

// Default Product Slug
$product_slug = '';

// Support product.php?slug=product-name
if ($current_page == 'product.php') {

    $product_slug = $_GET['slug'] ?? $_GET['file_name'] ?? '';

}

// Support SEO URL: /frontend/product/product-name
elseif (strpos($current_url, '/product/') !== false) {

    $url_parts = explode('/product/', $current_url);
    $product_slug = basename(rtrim(end($url_parts), '/'));

}

// Page-wise SEO Settings

switch ($current_page) {

    case 'index.php':

        $title = "Cravella - Best Online Bakery for Cakes & Pastries";

        $metas['key'] = 'Online Bakery, Best Cakes, Chocolate Cake, Birthday Cakes, Fresh Pastries, Cravella Bakery';

        $metas['desc'] = 'Discover Cravella, your destination for delicious cakes, pastries, cupcakes, brownies and freshly baked treats. Order online and enjoy delightful desserts.';

        break;


    case 'about.php':

        $title = "About Us - $company Bakery";

        $metas['key'] = 'About Cravella, Premium Bakery, Fresh Cakes, Delicious Pastries, Quality Bakery Products';

        $metas['desc'] = 'Learn more about Cravella, where passion meets perfection. We offer delicious cakes, pastries and freshly baked treats made to delight every occasion.';

        break;


    case 'contact.php':

        $title = "Contact Us - $company";

        $metas['key'] = 'Contact Cravella, Cravella Customer Support, Bakery Enquiries, Cake Orders';

        $metas['desc'] = 'Get in touch with Cravella for cake orders, bakery enquiries, customer support and assistance. We are happy to help you.';

        break;


    case 'products.php':

        $title = "Shop All Cakes & Bakery Products - $company";

        $metas['key'] = 'Buy Cakes Online, Shop Bakery Products, Fresh Pastries, Cupcakes, Brownies, Cookies, Donuts';

        $metas['desc'] = 'Explore the delicious collection of Cravella bakery products. Shop cakes, pastries, cupcakes, brownies, cookies and more.';

        break;


    case 'category.php':

        $title = "Explore Bakery Categories - $company";

        $metas['key'] = 'Bakery Categories, Cakes, Pastries, Cupcakes, Brownies, Cookies, Desserts';

        $metas['desc'] = 'Explore different bakery categories at Cravella and discover delicious cakes, pastries, desserts and freshly baked treats.';

        break;


    case 'cart.php':

        $title = "Shopping Cart - $company";

        $metas['desc'] = 'Review your selected Cravella bakery products before checkout.';

        break;


    case 'wishlist.php':

        $title = "My Wishlist - $company";

        $metas['desc'] = 'View your favourite cakes, pastries and bakery products saved in your Cravella wishlist.';

        break;


    case 'login.php':

        $title = "Login - $company";

        $metas['desc'] = 'Login to your Cravella account to manage your orders and favourite bakery products.';

        break;


    case 'register.php':

        $title = "Create Account - $company";

        $metas['desc'] = 'Create your Cravella account and enjoy a delightful online bakery shopping experience.';

        break;

}


// Dynamic Product SEO
if (!empty($product_slug)) {

    require_once __DIR__ . '/frostella_admin/config/database.php';

    try {

        // PDO Prepared Statement
        $stmt = $pdo->prepare("
            SELECT name, slug, description,price, sale_price, stock, product_type,product_image, category_id
            FROM products
            WHERE slug = :slug
            AND status = 'active'
            LIMIT 1
        ");

        $stmt->execute([
            ':slug' => $product_slug
        ]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {

            $product_name = $product['name'];

            $product_description = !empty($product['description'])
                ? strip_tags($product['description'])
                : "Order delicious $product_name online from Cravella.";

            $title = "$product_name - Buy Online | $company";

            $metas['key'] = "$product_name, Buy $product_name Online, $product_name Bakery, Cravella Cakes, Fresh Bakery Products";

            $metas['desc'] = substr(
                trim($product_description),
                0,
                160
            );

        }

    } catch (PDOException $e) {

        error_log("Cravella SEO Error: " . $e->getMessage());

    }

}

?>