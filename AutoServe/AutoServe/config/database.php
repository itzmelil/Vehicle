<?php
require_once __DIR__ . '/app.php';

$dbHost = getenv('DB_HOST');
$dbName = getenv('DB_NAME');
$dbUser = getenv('DB_USER');
$dbPass = getenv('DB_PASS');

$dbHost = is_string($dbHost) && $dbHost !== '' ? $dbHost : 'localhost';
$dbName = is_string($dbName) && $dbName !== '' ? $dbName : 'autoserve';
$dbUser = is_string($dbUser) && $dbUser !== '' ? $dbUser : 'root';
$dbPass = is_string($dbPass) ? $dbPass : '';

$dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $dbHost, $dbName);
$pdo = new PDO($dsn, $dbUser, $dbPass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
