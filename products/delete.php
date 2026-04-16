<?php
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM customers WHERE id = :id");
$stmt->execute([':id' => $id]);

header('Location: index.php');
exit;