<?php
session_start();
require_once __DIR__ . '/../config/app.php';

session_unset();
session_destroy();
app_redirect('auth/admin_login.php');