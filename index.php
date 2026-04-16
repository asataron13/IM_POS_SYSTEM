<?php
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

$productCount = $pdo->query("SELECT COUNT(*) AS total FROM products")->fetch()['total'];
$customerCount = $pdo->query("SELECT COUNT(*) AS total FROM customers")->fetch()['total'];
$salesCount = $pdo->query("SELECT COUNT(*) AS total FROM sales")->fetch()['total'];
$totalRevenue = $pdo->query("SELECT IFNULL(SUM(total_amount), 0) AS total FROM sales")->fetch()['total'];
?>

<div class="container py-4">
    <h2 class="page-title">Dashboard</h2>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="stat-card stat-blue">
                <h5>Total Products</h5>
                <h2><?= $productCount ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-green">
                <h5>Total Customers</h5>
                <h2><?= $customerCount ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-orange">
                <h5>Total Sales</h5>
                <h2><?= $salesCount ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-dark">
                <h5>Total Revenue</h5>
                <h2>₱<?= number_format($totalRevenue, 2) ?></h2>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>