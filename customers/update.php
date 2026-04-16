<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $customer_name = trim($_POST['customer_name']);
    $contact_number = trim($_POST['contact_number']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    if (empty($customer_name)) {
        die('Customer name is required.');
    }

    $sql = "UPDATE customers
            SET customer_name = :customer_name,
                contact_number = :contact_number,
                email = :email,
                address = :address
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':customer_name' => $customer_name,
        ':contact_number' => $contact_number,
        ':email' => $email,
        ':address' => $address,
        ':id' => $id
    ]);

    header('Location: index.php');
    exit;
} else {
    die('Invalid request method.');
}