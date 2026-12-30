<?php
header('Content-Type: application/json');

require_once __DIR__ . '/frostella_admin/config/database.php';

$keyword = trim($_GET['q'] ?? '');

if ($keyword === '' || strlen($keyword) < 2) { echo json_encode([]); exit; } try { $sql="SELECT 
            products.id,
            products.name,
            product_images.image_path,products.price,products.slug
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        WHERE products.name LIKE :keyword ORDER BY id DESC" ; $stmt=$pdo->prepare($sql);

    $stmt->execute([
    ':keyword' => '%' . $keyword . '%'
    ]);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

     if (count($products) > 0) {

        foreach ($products as $product) {
            ?>

<div class="search-result-item">

    <div class="search-result-image">
        <img src="/frostella_admin/uploads/<?php echo htmlspecialchars($product['image_path']); ?>"
            alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>

    <div class="search-result-content">

        <h6>
            <?php echo htmlspecialchars($product['name']); ?>
        </h6>

        <p>
            ₹<?php echo htmlspecialchars($product['price']); ?>
        </p>

    </div>

    <a href="/product/<?php echo $product['slug']; ?>">
        View
    </a>

</div>

<?php
        }

    } else {

        echo '<div class="no-results">No products found!</div>';

    }

} catch (PDOException $e) {

    http_response_code(500);
    echo '<div class="search-error">Unable to search products</div>';

}


?>