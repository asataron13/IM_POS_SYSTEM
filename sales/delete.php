<?php
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT * FROM sale_items WHERE sale_id = :sale_id");
    $stmt->execute([':sale_id' => $id]);
    $items = $stmt->fetchAll();

    foreach ($items as $item) {
        $stmt = $pdo->prepare("
            UPDATE products
            SET stock = stock + :quantity
            WHERE id = :product_id
        ");
        $stmt->execute([
            ':quantity' => $item['quantity'],
            ':product_id' => $item['product_id']
        ]);
    }

    $stmt = $pdo->prepare("DELETE FROM sales WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $pdo->commit();
    header('Location: index.php');
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    die("Delete failed: " . $e->getMessage());
}