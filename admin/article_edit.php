<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminLogin();

$db = getDbConnection();
$id = (int) ($_GET['id'] ?? 0);
$error = '';
$categories = $db->query('SELECT id, name FROM categories ORDER BY name ASC');

$stmt = $db->prepare('SELECT id, title, slug, article_date, content, category_id, image_url, alt_text FROM articles WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();
$stmt->close();

if (!$article) {
    die('Article introuvable.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $articleDate = trim($_POST['article_date'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $content = trim($_POST['content'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');
    $altText = trim($_POST['alt_text'] ?? '');

    if ($slug === '') {
        $slug = slugify($title);
    }

    if ($title === '' || $slug === '' || $articleDate === '' || $categoryId <= 0 || $content === '' || $imageUrl === '' || $altText === '') {
        $error = 'Tous les champs sont obligatoires.';
    } else {
        $updateStmt = $db->prepare(
            'UPDATE articles
             SET title = ?, slug = ?, article_date = ?, content = ?, category_id = ?, image_url = ?, alt_text = ?
             WHERE id = ?'
        );
        $updateStmt->bind_param('ssssissi', $title, $slug, $articleDate, $content, $categoryId, $imageUrl, $altText, $id);
        $updateStmt->execute();
        $updateStmt->close();

        header('Location: /admin/dashboard.php');
        exit;
    }
}

$pageTitle = 'Modifier un article - Admin 2026';
$metaDescription = 'Modification d un article et de ses donnees SEO.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="form-box">
    <h1>Modifier un article</h1>
    <h2>BackOffice</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="title">Titre</label>
        <input id="title" name="title" type="text" value="<?= e($article['title']) ?>" required>

        <label for="slug">Slug URL</label>
        <input id="slug" name="slug" type="text" value="<?= e($article['slug']) ?>" required>

        <label for="article_date">Date article</label>
        <input id="article_date" name="article_date" type="date" value="<?= e($article['article_date']) ?>" required>

        <label for="category_id">Categorie</label>
        <select id="category_id" name="category_id" required>
            <?php while ($category = $categories->fetch_assoc()): ?>
                <option value="<?= (int) $category['id'] ?>" <?= ((int) $category['id'] === (int) $article['category_id']) ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="content">Contenu</label>
        <textarea id="content" name="content" rows="8" required><?= e($article['content']) ?></textarea>

        <label for="image_url">URL image</label>
        <input id="image_url" name="image_url" type="text" value="<?= e($article['image_url']) ?>" required>

        <label for="alt_text">Texte alt image</label>
        <input id="alt_text" name="alt_text" type="text" value="<?= e($article['alt_text']) ?>" required>

        <button type="submit" class="btn">Mettre a jour</button>
    </form>

    <p><a href="/admin/dashboard.php">Retour dashboard</a></p>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
