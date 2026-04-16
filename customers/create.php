<?php
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container py-4">
    <h2 class="page-title">Add Customer</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="store.php" method="POST">
                <div class="mb-3">
                    <label for="customer_name" class="form-label">Customer Name</label>
                    <input type="text" name="customer_name" id="customer_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" id="contact_number" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" id="address" class="form-control" rows="4"></textarea>
                </div>

                <button type="submit" class="btn btn-success">Save Customer</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>