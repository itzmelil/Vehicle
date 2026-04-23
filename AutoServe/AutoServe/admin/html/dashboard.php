<?php
require_once __DIR__ . '/../../config/database.php'; require_once __DIR__ . '/../../config/auth.php'; requireRole(['admin']);
$totSales=(float)$pdo->query('SELECT IFNULL(SUM(total),0) t FROM sales')->fetch()['t'];
$totBookings=(int)$pdo->query('SELECT COUNT(*) c FROM bookings')->fetch()['c'];
$totProducts=(int)$pdo->query('SELECT COUNT(*) c FROM products')->fetch()['c'];
$totServices=(int)$pdo->query('SELECT COUNT(*) c FROM services')->fetch()['c'];
$lowStock=(int)$pdo->query('SELECT COUNT(*) c FROM products WHERE stock <= 5')->fetch()['c'];
?>
<!doctype html><html><head><title>Admin Dashboard</title><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="layout"><aside class="sidebar"><h2>AutoServe Admin</h2><a class="active" href="dashboard.php">Dashboard</a><a href="pos.php">POS</a><a href="products.php">Products</a><a href="services.php">Services</a><a href="inventory_logs.php">Inventory Logs</a><a href="stock_in.php">Stock In</a><a href="stock_out.php">Stock Out</a><a href="bookings.php">Bookings</a><a href="reports.php">Reports</a><a href="../../auth/logout.php">Logout</a></aside>
<main class="main"><div class="topbar"><h1>Dashboard</h1><span>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></span></div>
<div class="cards"><div class="card"><h3>Total Sales</h3><p>₱<?= number_format($totSales,2) ?></p></div><div class="card"><h3>Total Bookings</h3><p><?= $totBookings ?></p></div><div class="card"><h3>Total Products</h3><p><?= $totProducts ?></p></div><div class="card"><h3>Total Services</h3><p><?= $totServices ?></p></div><div class="card"><h3>Low Stock Alert</h3><p><?= $lowStock ?></p></div></div>
</main></div></body></html>