<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if ($slug === '') {
    http_response_code(404);
    echo 'Article non trouve.';
    exit;
}

$db = getDbConnection();
$stmt = $db->prepare(
    'SELECT a.id, a.title, a.slug, a.article_date, a.content, a.image_url, a.alt_text, c.name AS category_name
     FROM articles a
     INNER JOIN categories c ON c.id = a.category_id
     WHERE a.slug = ?
     LIMIT 1'
);
$stmt->bind_param('s', $slug);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();
$stmt->close();

if (!$article) {
    http_response_code(404);
    echo 'Article non trouve.';
    exit;
}

$pageTitle = $article['title'] . ' - Guerre Iran Info';
$metaDescription = excerpt($article['content'], 155);

require_once __DIR__ . '/includes/header.php';

$imagesStmt = $db->prepare('SELECT url, alt, description, image_date FROM images WHERE article_id = ? ORDER BY image_date DESC');
$imagesStmt->bind_param('i', $article['id']);
$imagesStmt->execute();
$imagesResult = $imagesStmt->get_result();
?>
<article class="article-detail">
    <h1><?= e($article['title']) ?></h1>
    <h2><?= e($article['category_name']) ?> - <?= e(formatArticleDate($article['article_date'])) ?></h2>
    <img src="<?= e($article['image_url']) ?>" alt="<?= e($article['alt_text']) ?>" class="detail-image">
    <p><?= nl2br(e($article['content'])) ?></p>

    <h3>Contexte geopolitique</h3>
    <p>Ce dossier couvre les operations militaires, les reponses iraniennes et les impacts regionaux identifies au 30 mars 2026.</p>

    <h4>Lecture complementaire</h4>
    <p>Consultez aussi les articles lies aux categories timeline, nucleaire, victimes, economie et patrimoine.</p>

    <?php if ($imagesResult->num_rows > 0): ?>
        <h5>Galerie associee</h5>
        <div class="articles-grid">
            <?php while ($image = $imagesResult->fetch_assoc()): ?>
                <figure class="card">
                    <img src="<?= e($image['url']) ?>" alt="<?= e($image['alt']) ?>" class="card-image">
                    <figcaption class="card-content">
                        <h6><?= e(formatArticleDate($image['image_date'])) ?></h6>
                        <p><?= e($image['description']) ?></p>
                    </figcaption>
                </figure>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <h5>Galerie associee</h5>
        <p>Aucune image supplementaire pour le moment. Emplacements prets pour ajout futur.</p>
        <div class="photo-placeholders">
            <div class="photo-slot">
                <h6>Emplacement A</h6>
                <p>Photo de contexte militaire</p>
            </div>
            <div class="photo-slot">
                <h6>Emplacement B</h6>
                <p>Photo patrimoine ou infrastructure</p>
            </div>
            <div class="photo-slot">
                <h6>Emplacement C</h6>
                <p>Photo carte ou impact regional</p>
            </div>
        </div>
    <?php endif; ?>
</article>

<p><a href="/" class="btn">Retour a l accueil</a></p>
<?php $imagesStmt->close(); ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
