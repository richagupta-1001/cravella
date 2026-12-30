<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/frostella_admin/config/database.php';

try {

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    if ($id <= 0) {
        throw new Exception("Invalid product ID");
    }

    // Fetch product and category details
    $sql = "SELECT 
                p.id,
                p.category_id,
                p.name,
                p.sku,
                p.slug,
                p.description,
                p.price,
                p.sale_price,
                p.stock,
                p.product_type,
                p.status,
                p.created_at,
                c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        throw new Exception("Product not found");
    }

    // Fetch all images for this product
    $imageSql = "SELECT id, image_path
                 FROM product_images
                 WHERE product_id = ?
                 ORDER BY id ASC";

    $imageStmt = $pdo->prepare($imageSql);
    $imageStmt->execute([$id]);

    $product['images'] = $imageStmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "product" => $product
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

}
?>