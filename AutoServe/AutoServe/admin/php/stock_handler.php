<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/app.php';
requireRole(['admin']);
$action = $_POST['action'];
$id = (int)$_POST['product_id'];
$qty = (int)$_POST['quantity'];
if ($action === 'stock_in') {
  $stmt = $pdo->prepare('UPDATE products SET stock = stock + ? WHERE id = ?');
  $stmt->execute([$qty,$id]);
} else {
  $stmt = $pdo->prepare('UPDATE products SET stock = GREATEST(stock - ?,0) WHERE id = ?');
  $stmt->execute([$qty,$id]);
}
$log = $pdo->prepare('INSERT INTO inventory_logs (product_id, action, quantity, date) VALUES (?,?,?,NOW())');
$log->execute([$id,$action,$qty]);
app_redirect('admin/html/inventory_logs.php');