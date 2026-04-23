<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

requireRole(['staff', 'admin']);
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$cart = $input['cart'] ?? [];
$serviceId = !empty($input['service_id']) ? (int)$input['service_id'] : null;

if (empty($cart) && !$serviceId) {
    echo json_encode(['success' => false, 'message' => 'Cart/service empty']);
    exit;
}

try {
    $pdo->beginTransaction();

    foreach ($cart as $item) {
        $pid = (int)$item['id'];
        $qty = (int)$item['qty'];
        $price = (float)$item['price'];

        if ($pid <= 0 || $qty <= 0 || $price < 0) {
            throw new RuntimeException('Invalid cart item.');
        }

        $total = $price * $qty;

        $saleStmt = $pdo->prepare('INSERT INTO sales (product_id, quantity, total, date) VALUES (?, ?, ?, NOW())');
        $saleStmt->execute([$pid, $qty, $total]);

        $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
        $stockStmt->execute([$qty, $pid, $qty]);

        if ($stockStmt->rowCount() === 0) {
            throw new RuntimeException('Insufficient stock for one or more products.');
        }

        $logStmt = $pdo->prepare('INSERT INTO inventory_logs (product_id, action, quantity, date) VALUES (?, "stock_out", ?, NOW())');
        $logStmt->execute([$pid, $qty]);
    }

    if ($serviceId) {
        $serviceSaleStmt = $pdo->prepare('INSERT INTO sales (product_id, quantity, total, date) VALUES (NULL, 1, (SELECT price FROM services WHERE id = ?), NOW())');
        $serviceSaleStmt->execute([$serviceId]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Transaction saved']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo json_encode(['success' => false, 'message' => $e->getMessage() ?: 'Transaction failed']);
}