<?php

require_once __DIR__ . '/frostella_admin/config/database.php';

header('Content-Type: application/json');

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid Product ID']);
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute(['id' => $id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    http_response_code(404);
    echo json_encode(['error' => 'Product not found']);
    exit;
}

$stmt = $pdo->prepare(
    "SELECT image_path FROM product_images WHERE product_id = :id"
);
$stmt->execute(['id' => $id]);

$images = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode([
    'name' => $product['name'],
    'description' => $product['description'],
    'price' => $product['price'],
    'sale_price' => $product['sale_price'],
    'sku' => $product['sku'],
    'stock' => $product['stock'],
    'images' => $images
]);