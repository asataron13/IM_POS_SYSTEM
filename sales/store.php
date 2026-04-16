<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = !empty($_POST['customer_id']) ? (int) $_POST['customer_id'] : null;
    $cashier_name = trim($_POST['cashier_name']);
    $cash_received = (float) $_POST['cash_received'];
    $product_ids = $_POST['product_ids'] ?? [];
    $quantities = $_POST['quantities'] ?? [];

    try {
        $pdo->beginTransaction();

        $total_amount = 0;
        $sale_items = [];

        foreach ($product_ids as $index => $product_id) {
            $product_id = (int) $product_id;
            $qty = (int) $quantities[$index];

            if ($qty > 0) {
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id FOR UPDATE");
                $stmt->execute([':id' => $product_id]);
                $product = $stmt->fetch();

                if (!$product) {
                    throw new Exception("Product not found.");
                }

                if ($qty > $product['stock']) {
                    throw new Exception("Not enough stock for " . $product['product_name']);
                }

                $subtotal = $product['price'] * $qty;
                $total_amount += $subtotal;

                $sale_items[] = [
                    'product_id' => $product_id,
                    'quantity' => $qty,
                    'unit_price' => $product['price'],
                    'subtotal' => $subtotal
                ];
            }
        }

        if (empty($sale_items)) {
            throw new Exception("Please select at least one product.");
        }

        if ($cash_received < $total_amount) {
            throw new Exception("Cash received is not enough.");
        }

        $change_amount = $cash_received - $total_amount;

        $stmt = $pdo->prepare("
            INSERT INTO sales (customer_id, total_amount, cash_received, change_amount, cashier_name)
            VALUES (:customer_id, :total_amount, :cash_received, :change_amount, :cashier_name)
        ");
        $stmt->execute([
            ':customer_id' => $customer_id,
            ':total_amount' => $total_amount,
            ':cash_received' => $cash_received,
            ':change_amount' => $change_amount,
            ':cashier_name' => $cashier_name
        ]);

        $sale_id = $pdo->lastInsertId();

        foreach ($sale_items as $item) {
            $stmt = $pdo->prepare("
                INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, subtotal)
                VALUES (:sale_id, :product_id, :quantity, :unit_price, :subtotal)
            ");
            $stmt->execute([
                ':sale_id' => $sale_id,
                ':product_id' => $item['product_id'],
                ':quantity' => $item['quantity'],
                ':unit_price' => $item['unit_price'],
                ':subtotal' => $item['subtotal']
            ]);

            $stmt = $pdo->prepare("
                UPDATE products
                SET stock = stock - :quantity
                WHERE id = :product_id
            ");
            $stmt->execute([
                ':quantity' => $item['quantity'],
                ':product_id' => $item['product_id']
            ]);
        }

        $receipt_number = 'RCPT-' . date('Ymd') . '-' . str_pad($sale_id, 5, '0', STR_PAD_LEFT);

        $stmt = $pdo->prepare("
            INSERT INTO receipts (sale_id, receipt_number)
            VALUES (:sale_id, :receipt_number)
        ");
        $stmt->execute([
            ':sale_id' => $sale_id,
            ':receipt_number' => $receipt_number
        ]);

        $pdo->commit();

        header("Location: receipt.php?id=" . $sale_id);
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Transaction failed: " . $e->getMessage());
    }
}