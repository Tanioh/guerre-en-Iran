<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default credentials requested by the project.
const ADMIN_USERNAME = 'admin';
const ADMIN_PASSWORD = 'admin123';

function isAdminLoggedIn(): bool
{
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireAdminLogin(): void
{
    if (!isAdminLoggedIn()) {
        header('Location: /admin/login.php');
        exit;
    }
}
