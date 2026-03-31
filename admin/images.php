<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminLogin();

$db = getDbConnection();
$result = $db->query(
    'SELECT i.id, i.url, i.alt, i.description, i.image_date, a.title AS article_title
     FROM images i
     LEFT JOIN articles a ON a.id = i.article_id
     ORDER BY i.image_date DESC, i.created_at DESC'
);

$pageTitle = 'Gestion des images - Admin';
$metaDescription = 'CRUD des images pour le site Guerre Iran 2026.';
require_once __DIR__ . '/../includes/header.php';
?>
<section>
    <h1>Gestion des images</h1>
    <h2>BackOffice</h2>

    <p>
        <a href="/admin/image_create.php" class="btn">Ajouter une image</a>
        <a href="/admin/dashboard.php" class="btn">Retour dashboard</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Article</th>
                <th>Alt</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($image = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= (int) $image['id'] ?></td>
                    <td><?= e($image['article_title'] ?? 'Sans article') ?></td>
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
