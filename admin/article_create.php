<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminLogin();

$db = getDbConnection();
$error = '';
$categories = $db->query('SELECT id, name FROM categories ORDER BY name ASC');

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
        $stmt = $db->prepare(
            'INSERT INTO articles (title, slug, article_date, content, category_id, image_url, alt_text, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->bind_param('ssssiss', $title, $slug, $articleDate, $content, $categoryId, $imageUrl, $altText);
        $stmt->execute();
        $stmt->close();

        header('Location: /admin/dashboard.php');
        exit;
    }
}

$pageTitle = 'Ajouter un article - Admin 2026';
$metaDescription = 'Ajout d un article timeline, frappes, victimes, economie ou patrimoine.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="form-box">
    <h1>Ajouter un article</h1>
    <h2>BackOffice</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="title">Titre</label>
        <input id="title" name="title" type="text" required>

        <label for="slug">Slug URL (ex: guerre-iran-2026)</label>
        <input id="slug" name="slug" type="text">

        <label for="article_date">Date article</label>
        <input id="article_date" name="article_date" type="date" required>

        <label for="category_id">Categorie</label>
        <select id="category_id" name="category_id" required>
            <option value="">Choisir une categorie</option>
            <?php while ($category = $categories->fetch_assoc()): ?>
                <option value="<?= (int) $category['id'] ?>"><?= e($category['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label for="content">Contenu</label>
        <textarea id="content" name="content" rows="8" required></textarea>

        <label for="image_url">URL image</label>
        <input id="image_url" name="image_url" type="text" required>

        <label for="alt_text">Texte alt image</label>
        <input id="alt_text" name="alt_text" type="text" required>

        <button type="submit" class="btn">Enregistrer</button>
    </form>

    <p><a href="/admin/dashboard.php">Retour dashboard</a></p>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
