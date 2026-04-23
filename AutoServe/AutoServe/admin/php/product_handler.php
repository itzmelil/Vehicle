<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/app.php';
requireRole(['admin']);
$action = $_POST['action'] ?? '';
if ($action === 'add') {
  $stmt=$pdo->prepare('INSERT INTO products (name,price,stock,description) VALUES (?,?,?,?)');
  $stmt->execute([$_POST['name'],$_POST['price'],$_POST['stock'],$_POST['description']]);
}
if ($action === 'delete') {
  $stmt=$pdo->prepare('DELETE FROM products WHERE id=?');
  $stmt->execute([$_POST['id']]);
}
app_redirect('admin/html/products.php');