<?php
require_once '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = :id");
$stmt->execute([':id' => $id]);
$customer = $stmt->fetch();

if (!$customer) {
    die('Customer not found.');
}
?>

<div class="container py-4">
    <h2 class="page-title">Edit Customer</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="update.php" method="POST">
                <input type="hidden" name="id" value="<?= $customer['id']; ?>">

                <div class="mb-3">
                    <label for="customer_name" class="form-label">Customer Name</label>
                    <input type="text" name="customer_name" id="customer_name" class="form-control"
                           value="<?= htmlspecialchars($customer['customer_name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" id="contact_number" class="form-control"
                           value="<?= htmlspecialchars($customer['contact_number']); ?>">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control"
                           value="<?= htmlspecialchars($customer['email']); ?>">
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" id="address" class="form-control" rows="4"><?= htmlspecialchars($customer['address']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-success">Update Customer</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>