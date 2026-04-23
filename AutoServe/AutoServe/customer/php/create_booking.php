<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/app.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed'); }

$fields = ['name','email','phone','vehicle_type','vehicle_model','service','preferred_date','notes'];
foreach ($fields as $f) { $$f = trim($_POST[$f] ?? ''); }

$stmt = $pdo->prepare('INSERT INTO bookings (customer_name,email,phone,vehicle_type,vehicle_model,service,booking_date,notes,status) VALUES (?,?,?,?,?,?,?,?,?)');
$stmt->execute([$name,$email,$phone,$vehicle_type,$vehicle_model,$service,$preferred_date,$notes,'Pending']);
app_redirect('customer/html/booking.php?success=1');