<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

requireAdminLogin();

$db = getDbConnection();
$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $db->prepare('DELETE FROM articles WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

header('Location: /admin/dashboard.php');
exit;
