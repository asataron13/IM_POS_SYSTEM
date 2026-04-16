<?php
require_once '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

$sql = "SELECT sales.*, customers.customer_name
        FROM sales
        LEFT JOIN customers ON sales.customer_id = customers.id
        ORDER BY sales.id DESC";
$stmt = $pdo->query($sql);
$sales = $stmt->fetchAll();
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title">Sales List</h2>
        <a href="create.php" class="btn btn-primary">New Sale</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Sale Date</th>
                        <th>Total</th>
                        <th>Cash</th>
                        <th>Change</th>
                        <th>Cashier</th>
                        <th width="220">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sales as $sale): ?>
                        <tr>
                            <td><?= $sale['id'] ?></td>
                            <td><?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in Customer') ?></td>
                            <td><?= $sale['sale_date'] ?></td>
                            <td>₱<?= number_format($sale['total_amount'], 2) ?></td>
                            <td>₱<?= number_format($sale['cash_received'], 2) ?></td>
                            <td>₱<?= number_format($sale['change_amount'], 2) ?></td>
                            <td><?= htmlspecialchars($sale['cashier_name']) ?></td>
                            <td>
                                <a href="receipt.php?id=<?= $sale['id'] ?>" class="btn btn-info btn-sm">View Receipt</a>
                                <a href="delete.php?id=<?= $sale['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this sale?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($sales) === 0): ?>
                        <tr>
                            <td colspan="8" class="text-center">No sales found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>