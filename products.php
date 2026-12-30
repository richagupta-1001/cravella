<?php

// =============================================
// DATABASE CONNECTION
// =============================================

require_once __DIR__ . '/frostella_admin/config/database.php';


// =============================================
// GET CATEGORY SLUG
// =============================================

$page_flname = trim($_GET['name'] ?? '');


// =============================================
// HEADER
// =============================================

include "header.php";


if ($page_flname === '') {

    echo '
    <div class="container py-5 text-center">
        <h3>Category slug is missing!</h3>
        <a href="index.php" class="btn btn-primary mt-3">
            Back to Home
        </a>
    </div>';

    include "footer.php";
    exit;
}


$flname = strtolower($page_flname);


// =============================================
// FETCH CATEGORY DETAILS
// =============================================

$category_sql = "SELECT id, name, slug, description
                 FROM categories
                 WHERE LOWER(TRIM(slug)) = :slug
                 LIMIT 1";

$category_stmt = $pdo->prepare($category_sql);

$category_stmt->execute([
    ':slug' => $flname
]);

$category = $category_stmt->fetch(PDO::FETCH_ASSOC);


// =============================================
// CATEGORY NOT FOUND
// =============================================

if (!$category) {

    echo '
    <div class="container py-5 text-center">
        <h3>Category not found!</h3>
        <p>Requested Category: '
        . htmlspecialchars($flname) .
        '</p>

        <a href="index.php" class="btn btn-primary mt-3">
            Back to Home
        </a>
    </div>';

    include "footer.php";
    exit;
}


$category_id = (int) $category['id'];


// =============================================
// FETCH CATEGORY IMAGES
// =============================================

$image_sql = "SELECT id, category_id, image_path
              FROM category_images
              WHERE category_id = :category_id
              ORDER BY id DESC";

$image_stmt = $pdo->prepare($image_sql);

$image_stmt->execute([
    ':category_id' => $category_id
]);

$images = $image_stmt->fetchAll(PDO::FETCH_ASSOC);


// =============================================
// FETCH CATEGORY PRODUCTS
// =============================================

$product_sql = "SELECT
                    p.id,
                    p.category_id,
                    p.name,
                    p.slug,
                    p.description,
                    p.price,
                    p.sale_price,
                    p.stock,
                    p.product_type,
                    p.status,

                    (
                        SELECT pi.image_path
                        FROM product_images pi
                        WHERE pi.product_id = p.id
                        ORDER BY pi.id ASC
                        LIMIT 1
                    ) AS product_image

                FROM products p

                WHERE p.category_id = :category_id
                AND p.status = 'active'

                ORDER BY p.id DESC";


$product_stmt = $pdo->prepare($product_sql);

$product_stmt->execute([
    ':category_id' => $category_id
]);

$products = $product_stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- =============================================
     CATEGORY BANNER
============================================= -->
<section class="da-breadcrumb margin-b-50">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="da-breadcrumb-inner">
                    <h2 class="da-breadcrumb-title"><?php echo htmlspecialchars($category['name']); ?></h2>

                    <ul class="da-breadcrumb-list">
                        <li class="da-breadcrumb-item"><a href="index.php">Home</a></li>
                        <li><i class="ri-arrow-right-double-fill"></i></li>
                        <li class="da-breadcrumb-item active"><?php echo htmlspecialchars($category['name']); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- =============================================
     CATEGORY DESCRIPTION
============================================= -->




<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="da-about-info">
            <?php echo htmlspecialchars($category['name']); ?>
        </h1>



    </div>


    <div class=" row g-4">

        <?php if (!empty($images)): ?>

        <?php foreach ($images as $image): ?>

        <?php

                $category_image = trim($image['image_path']);

                // Supports both filename and products-style relative paths
                if (strpos($category_image, '/') !== false) {
                    $category_image_url =
                        '/frostella_admin/uploads/' .
                        ltrim($category_image, '/');
                } else {
                    $category_image_url =
                        '/frostella_admin/uploads/categories/' .
                        $category_image;
                }

                ?>
        <section class="da-about padding-tb-50">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6 col-lg-12">
                        <div class="da-about-img">
                            <img src="<?php echo htmlspecialchars($category_image_url); ?>"
                                class="img-fluid rounded-circle w-100"
                                alt="<?php echo htmlspecialchars($category['name']); ?>">
                        </div>

                    </div>
                    <div class="col-xl-6 col-lg-12">
                        <div class="da-about-info">

                            <h2>Your Daily Dose of Sweet Happiness</h2>

                            <p> <?php
            echo htmlspecialchars(
                $category['description'] ?? ''
            );
            ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>




        <?php endforeach; ?>

        <?php else: ?>

        <div class=" col-12 text-center">
            <p>Category images not available.</p>
        </div>

        <?php endif; ?>

    </div>

</div>


<!-- =============================================
     CATEGORY PRODUCTS
============================================= -->



<div class="container-fluid team py-5">

    <div class="container ">

        <div class="text-center">
            <div class="section-detail">
                <h2 class="da-title">
                    Our Products
                </h2>
            </div>
            <p> <?php
            echo htmlspecialchars(
                $category['description'] ?? ''
            );
            ?></p>

        </div>


        <div class="row g-4">

            <?php if (!empty($products)): ?>

            <?php foreach ($products as $row): ?>

            <?php

                    // Product details
                    $product_id = (int) $row['id'];

                    $product_name = $row['name'] ?? '';

                    $product_slug = $row['slug'] ?? '';

                    $product_image = trim(
                        $row['product_image'] ?? ''
                    );

                    $price = (float) ($row['price'] ?? 0);

                    $sale_price = (float) ($row['sale_price'] ?? 0);

                    // Final product price
                    $final_price = ($sale_price > 0)
                        ? $sale_price
                        : $price;


                    // Product image URL
                    if ($product_image !== '') {

                        if (strpos($product_image, '/') !== false) {

                            $product_image_url =
                                '/frostella_admin/uploads/' .
                                ltrim($product_image, '/');

                        } else {

                            $product_image_url =
                                '/frostella_admin/uploads/products/' .
                                $product_image;

                        }

                    } else {

                        $product_image_url =
                            'assets/img/no-image.png';

                    }

                    ?>
            <div class="col-md-4 col-sm-6 col-xs-6 da-col-6 da-product-box">
                <div class="da-product-card" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                    <div class="da-pro-box">
                        <div class="da-pro-img" style="object-fit: cover;">
                            <a href="javascript:void(0)">
                                <div class="inner-img inner-img-slide-2 owl-carousel">
                                    <img class="da-product-img img-fluid w-100 rounded-top"
                                        src="<?php echo htmlspecialchars($product_image_url); ?>"
                                        alt="<?php echo htmlspecialchars($product_name); ?>">
                                    <img class="img-fluid w-100 rounded-top"
                                        src="<?php echo htmlspecialchars($product_image_url); ?>"
                                        alt="<?php echo htmlspecialchars($product_name); ?>">
                                </div>
                            </a>
                            <ul class="da-pro-actions">
                                <li class="da-btn-group">
                                    <button type="button" class="da-wishlist" data-id="<?php echo (int)$row['id']; ?>"
                                        style="border:0;background:none;cursor:pointer;">
                                        <i class=" ri-heart-line"></i>
                                    </button>
                                </li>
                                <li class="da-btn-group">
                                    <a href="/product/<?php echo $row['slug']; ?>"
                                        title="Quick View">

                                        <i class="ri-eye-line"></i>
                                    </a>
                                </li>

                                <li class="da-btn-group">
                                    <a href="javascript:void(0)" class="add-to-cart"
                                        data-id="<?php echo (int)$row['id']; ?>" title="Add To Cart">
                                        <form action="cart.php" method="POST">

                                            <input type="hidden" name="product_id"
                                                value="<?php echo (int)$row['id']; ?>">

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
                            <div class="da-pro-subtitle">
                                <a
                                    href="/product/<?php echo $row['slug']; ?>"><?php echo htmlspecialchars($row['name']); ?></a>
                                <span class="da-pro-rating">
                                    <i class="ri-star-fill"></i>
                                    <i class="ri-star-fill"></i>
                                    <i class="ri-star-fill"></i>
                                    <i class="ri-star-fill grey"></i>
                                    <i class="ri-star-fill grey"></i>
                                </span>
                            </div>
                            <h4 class="da-pro-title"><a
                                    href="/product/<?php echo $row['slug']; ?>"><?php echo htmlspecialchars($row['name']); ?></a>
                            </h4>
                            <div class="da-price">
                                <div class="inner-price">
                                    <span class="new-price"><?php echo htmlspecialchars($row['price']); ?></span>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>




            <?php endforeach; ?>

            <?php else: ?>

            <div class="col-12 text-center py-5">

                <h4>No products found in this category.</h4>

                <p>
                    We are currently updating our collection.
                    Please check back soon!
                </p>

                <a href="index.php" class="btn btn-primary">
                    Continue Shopping
                </a>

            </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<?php include "footer.php"; ?>