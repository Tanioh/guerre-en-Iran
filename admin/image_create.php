<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminLogin();

$db = getDbConnection();
$articles = $db->query('SELECT id, title FROM articles ORDER BY article_date DESC, created_at DESC');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $articleId = (int) ($_POST['article_id'] ?? 0);
    $url = trim($_POST['url'] ?? '');
    $alt = trim($_POST['alt'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageDate = trim($_POST['image_date'] ?? '');

    if ($articleId <= 0 || $url === '' || $alt === '' || $description === '' || $imageDate === '') {
        $error = 'Tous les champs sont obligatoires.';
    } else {
        $stmt = $db->prepare('INSERT INTO images (article_id, url, alt, description, image_date, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->bind_param('issss', $articleId, $url, $alt, $description, $imageDate);
        $stmt->execute();
        $stmt->close();

        header('Location: /admin/images.php');
        exit;
    }
}

$pageTitle = 'Ajouter une image - Admin';
$metaDescription = 'Ajout d une image avec texte alt et description.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="form-box">
    <h1>Ajouter une image</h1>
    <h2>BackOffice</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="article_id">Article associe</label>
        <select id="article_id" name="article_id" required>
            <option value="">Choisir un article</option>
            <?php while ($article = $articles->fetch_assoc()): ?>
                <option value="<?= (int) $article['id'] ?>"><?= e($article['title']) ?></option>
            <?php endwhile; ?>
        </select>

        <label for="url">URL image</label>
        <input id="url" name="url" type="text" required>

        <label for="alt">Texte alt</label>
        <input id="alt" name="alt" type="text" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required></textarea>

        <label for="image_date">Date image</label>
        <input id="image_date" name="image_date" type="date" required>

        <button type="submit" class="btn">Enregistrer</button>
    </form>

    <p><a href="/admin/images.php">Retour images</a></p>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
