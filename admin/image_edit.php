<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminLogin();

$db = getDbConnection();
$id = (int) ($_GET['id'] ?? 0);
$error = '';
$articles = $db->query('SELECT id, title FROM articles ORDER BY article_date DESC, created_at DESC');

$stmt = $db->prepare('SELECT id, article_id, url, alt, description, image_date FROM images WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$image = $result->fetch_assoc();
$stmt->close();

if (!$image) {
    die('Image introuvable.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $articleId = (int) ($_POST['article_id'] ?? 0);
    $url = trim($_POST['url'] ?? '');
    $alt = trim($_POST['alt'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageDate = trim($_POST['image_date'] ?? '');

    if ($articleId <= 0 || $url === '' || $alt === '' || $description === '' || $imageDate === '') {
        $error = 'Tous les champs sont obligatoires.';
    } else {
        $updateStmt = $db->prepare('UPDATE images SET article_id = ?, url = ?, alt = ?, description = ?, image_date = ? WHERE id = ?');
        $updateStmt->bind_param('issssi', $articleId, $url, $alt, $description, $imageDate, $id);
        $updateStmt->execute();
        $updateStmt->close();

        header('Location: /admin/images.php');
        exit;
    }
}

$pageTitle = 'Modifier une image - Admin';
$metaDescription = 'Modification d une image et de ses metadonnees SEO.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="form-box">
    <h1>Modifier une image</h1>
    <h2>BackOffice</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="article_id">Article associe</label>
        <select id="article_id" name="article_id" required>
            <?php while ($article = $articles->fetch_assoc()): ?>
                <option value="<?= (int) $article['id'] ?>" <?= ((int) $article['id'] === (int) $image['article_id']) ? 'selected' : '' ?>>
                    <?= e($article['title']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="url">URL image</label>
        <input id="url" name="url" type="text" value="<?= e($image['url']) ?>" required>

        <label for="alt">Texte alt</label>
        <input id="alt" name="alt" type="text" value="<?= e($image['alt']) ?>" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required><?= e($image['description']) ?></textarea>

        <label for="image_date">Date image</label>
        <input id="image_date" name="image_date" type="date" value="<?= e($image['image_date']) ?>" required>

        <button type="submit" class="btn">Mettre a jour</button>
    </form>

    <p><a href="/admin/images.php">Retour images</a></p>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
