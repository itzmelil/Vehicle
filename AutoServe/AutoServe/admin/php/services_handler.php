<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/app.php';
requireRole(['admin']);
$action = $_POST['action'] ?? '';
if ($action === 'add') {
  $stmt=$pdo->prepare('INSERT INTO services (service_name,price,description) VALUES (?,?,?)');
  $stmt->execute([$_POST['service_name'],$_POST['price'],$_POST['description']]);
}
if ($action === 'delete') {
  $stmt=$pdo->prepare('DELETE FROM services WHERE id=?');
  $stmt->execute([$_POST['id']]);
}
app_redirect('admin/html/services.php');