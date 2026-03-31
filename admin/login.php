<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (isAdminLoggedIn()) {
    header('Location: /admin/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $isValid = false;

    $db = getDbConnection();
    $stmt = $db->prepare('SELECT password_hash FROM users_bo WHERE username = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user) {
            $isValid = hash_equals($user['password_hash'], hash('sha256', $password));
        }
    }

    // Fallback keeps compatibility if users table is not initialized yet.
    if (!$isValid && hash_equals(ADMIN_USERNAME, $username) && hash_equals(ADMIN_PASSWORD, $password)) {
        $isValid = true;
    }

    if ($isValid) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: /admin/dashboard.php');
        exit;
    }

    $error = 'Identifiants invalides.';
}

$pageTitle = 'Connexion BackOffice - Guerre Iran 2026';
$metaDescription = 'Connexion au back office pour gerer les articles et images de la guerre en Iran 2026.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="form-box">
    <h1>Connexion administrateur</h1>
    <h2>BackOffice</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="username">Nom d utilisateur</label>
        <input id="username" name="username" type="text" required>

        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" required>

        <button type="submit" class="btn">Se connecter</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
