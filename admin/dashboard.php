<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminLogin();

$db = getDbConnection();
$result = $db->query(
    'SELECT a.id, a.title, a.slug, a.article_date, c.name AS category_name, a.created_at
     FROM articles a
     INNER JOIN categories c ON c.id = a.category_id
     ORDER BY a.article_date DESC, a.created_at DESC'
);

$imagesResult = $db->query('SELECT id, alt, image_date FROM images ORDER BY image_date DESC, created_at DESC LIMIT 10');

$pageTitle = 'Dashboard Admin - Guerre Iran 2026';
$metaDescription = 'Gestion des articles et images du site Guerre Iran 2026.';
require_once __DIR__ . '/../includes/header.php';
?>
<section>
    <h1>Dashboard administrateur</h1>
    <h2>Gestion des articles</h2>

    <p>
        <a href="/admin/article_create.php" class="btn">Ajouter un article</a>
        <a href="/admin/image_create.php" class="btn">Ajouter une image</a>
        <a href="/admin/images.php" class="btn">Voir les images</a>
        <a href="/admin/logout.php" class="btn">Se deconnecter</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Slug</th>
                <th>Categorie</th>
                <th>Date article</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($article = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= (int) $article['id'] ?></td>
                    <td><?= e($article['title']) ?></td>
                    <td><?= e($article['slug']) ?></td>
                    <td><?= e($article['category_name']) ?></td>
                    <td><?= e(formatArticleDate($article['article_date'])) ?></td>
                    <td><?= e($article['created_at']) ?></td>
                    <td class="actions">
                        <a href="/admin/article_edit.php?id=<?= (int) $article['id'] ?>">Modifier</a>
                        <a href="/admin/article_delete.php?id=<?= (int) $article['id'] ?>" onclick="return confirm('Supprimer cet article ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <h2>Dernieres images</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Alt</th>
                <th>Date image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($image = $imagesResult->fetch_assoc()): ?>
                <tr>
                    <td><?= (int) $image['id'] ?></td>
                    <td><?= e($image['alt']) ?></td>
                    <td><?= e(formatArticleDate($image['image_date'])) ?></td>
                    <td class="actions">
                        <a href="/admin/image_edit.php?id=<?= (int) $image['id'] ?>">Modifier</a>
                        <a href="/admin/image_delete.php?id=<?= (int) $image['id'] ?>" onclick="return confirm('Supprimer cette image ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
