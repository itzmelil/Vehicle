<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? AND role = ? LIMIT 1');
    $stmt->execute([$email, 'staff']);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        app_redirect('staff/html/dashboard.php');
    }

    $error = 'Invalid staff credentials.';
}
?>
<!doctype html>
<html>
<head>
    <title>Staff Login - AutoServe</title>
    <link rel="stylesheet" href="../customer/css/style.css">
</head>
<body class="auth-page">
<div class="auth-card">
    <h1>Staff Login</h1>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p>
        <a href="admin_login.php">Admin Login</a> |
        <a href="customer_login.php">Customer View</a>
    </p>
</div>
</body>
</html>