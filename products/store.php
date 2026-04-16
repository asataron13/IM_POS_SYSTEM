<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = trim($_POST['product_name']);
    $sku = trim($_POST['sku']);
    $category = trim($_POST['category']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];

    $sql = "INSERT INTO products (product_name, sku, category, price, stock) 
            VALUES (:product_name, :sku, :category, :price, :stock)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':product_name' => $product_name,
        ':sku' => $sku,
        ':category' => $category,
        ':price' => $price,
        ':stock' => $stock
    ]);

    header('Location: index.php');
    exit;
}