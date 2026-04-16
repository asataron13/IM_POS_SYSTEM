<?php
require_once '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT sales.*, customers.customer_name, receipts.receipt_number, receipts.issued_at
    FROM sales
    LEFT JOIN customers ON sales.customer_id = customers.id
    INNER JOIN receipts ON sales.id = receipts.sale_id
    WHERE sales.id = :id
");
$stmt->execute([':id' => $id]);
$sale = $stmt->fetch();

if (!$sale) {
    die('Receipt not found.');
}

$stmt = $pdo->prepare("
    SELECT sale_items.*, products.product_name
    FROM sale_items
    INNER JOIN products ON sale_items.product_id = products.id
    WHERE sale_items.sale_id = :sale_id
");
$stmt->execute([':sale_id' => $id]);
$items = $stmt->fetchAll();
?>

<div class="container py-4">
    <div class="receipt-box">
        <div class="text-center mb-4">
            <h2>POS Receipt</h2>
            <p class="mb-1"><strong>Receipt No:</strong> <?= htmlspecialchars($sale['receipt_number']) ?></p>
            <p class="mb-1"><strong>Date:</strong> <?= $sale['issued_at'] ?></p>
        </div>

        <p><strong>Customer:</strong> <?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in Customer') ?></p>
        <p><strong>Cashier:</strong> <?= htmlspecialchars($sale['cashier_name']) ?></p>

        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>₱<?= number_format($item['unit_price'], 2) ?></td>
                        <td>₱<?= number_format($item['subtotal'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="mt-4">
            <p><strong>Total Amount:</strong> ₱<?= number_format($sale['total_amount'], 2) ?></p>
            <p><strong>Cash Received:</strong> ₱<?= number_format($sale['cash_received'], 2) ?></p>
            <p><strong>Change:</strong> ₱<?= number_format($sale['change_amount'], 2) ?></p>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary" onclick="window.print()">Print Receipt</button>
            <a href="index.php" class="btn btn-secondary">Back to Sales</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>