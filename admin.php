<?php
require_once __DIR__ . '/config/auth.php';

if (isAdminLoggedIn()) {
    header('Location: /admin/dashboard.php');
    exit;
}

header('Location: /admin/login.php');
exit;
