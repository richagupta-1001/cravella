<?php require_once __DIR__ . '/frostella_admin/config/database.php';

$keyword = trim($_GET['q'] ?? '');

$products = [];

if ($keyword !== '') {
$sql = "SELECT 
            products.id,
            products.name,
            product_images.image_path,products.price,products.slug
        FROM products
        LEFT JOIN product_images 
        ON products.id = product_images.product_id
        WHERE products.name LIKE :keyword ORDER BY id DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([
':keyword' => '%' . $keyword . '%'
]);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<h2>Search Results</h2>

<p>
    Results for:
    <?php echo htmlspecialchars($keyword); ?>
</p>

<div class="row">

    <?php if (!empty($products)): ?>

    <?php foreach ($products as $product): ?>

    <div class="col-md-3 mb-4">

        <div class="product-card">

            <img src="/frostella_admin/uploads/<?php echo htmlspecialchars($product['image_path'] ?? ''); ?>"
                alt="<?php echo htmlspecialchars($product['name']); ?>" style="width:100%;">

            <h5>
                <?php echo htmlspecialchars($product['name']); ?>
            </h5>

            <p>
                ₹<?php echo htmlspecialchars($product['price']); ?>
            </p>

            <a href="/product/<?php echo $product['slug']; ?>" class="btn btn-primary">
                View Product
            </a>

        </div>

    </div>

    <?php endforeach; ?>

    <?php else: ?>

    <h4>No products found!</h4>

    <?php endif; ?>

</div>