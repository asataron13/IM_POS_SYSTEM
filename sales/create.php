<?php
require_once '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

$products = $pdo->query("SELECT * FROM products WHERE stock > 0 ORDER BY product_name ASC")->fetchAll();
$customers = $pdo->query("SELECT * FROM customers ORDER BY customer_name ASC")->fetchAll();
?>

<div class="container py-4">
    <h2 class="page-title">New Sale</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="store.php" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Customer</label>
                        <select name="customer_id" class="form-select">
                            <option value="">Walk-in Customer</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?= $customer['id'] ?>">
                                    <?= htmlspecialchars($customer['customer_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cashier Name</label>
                        <input type="text" name="cashier_name" class="form-control" required>
                    </div>
                </div>

                <h5 class="mt-3">Products</h5>

                <div class="row mb-2">
                    <div class="col-md-5"><strong>Product</strong></div>
                    <div class="col-md-3"><strong>Price</strong></div>
                    <div class="col-md-2"><strong>Stock</strong></div>
                    <div class="col-md-2"><strong>Qty</strong></div>
                </div>

                <?php foreach ($products as $product): ?>
                    <div class="row mb-2 align-items-center">
                        <div class="col-md-5">
                            <?= htmlspecialchars($product['product_name']) ?>
                            <input type="hidden" name="product_ids[]" value="<?= $product['id'] ?>">
                        </div>
                        <div class="col-md-3">
                            ₱<?= number_format($product['price'], 2) ?>
                        </div>
                        <div class="col-md-2">
                            <?= $product['stock'] ?>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="quantities[]" class="form-control" min="0" max="<?= $product['stock'] ?>" value="0">
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="mt-4 mb-3">
                    <label class="form-label">Cash Received</label>
                    <input type="number" step="0.01" name="cash_received" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">Complete Sale</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>