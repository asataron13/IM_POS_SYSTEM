<?php
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die('Invalid customer ID.');
}

$stmt = $pdo->prepare("DELETE FROM customers WHERE id = :id");
$stmt->execute([':id' => $id]);

header('Location: index.php');
exit;