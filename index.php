<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDbConnection();
$result = $db->query(
    'SELECT a.id, a.title, a.slug, a.article_date, a.content, a.image_url, a.alt_text, c.name AS category_name
     FROM articles a
     INNER JOIN categories c ON c.id = a.category_id
     ORDER BY a.article_date DESC, a.created_at DESC'
);

$pageTitle = 'Guerre Iran 2026 : actualite complete, timeline, cartes, photos';
$metaDescription = 'La Guerre en Iran 2026: chronologie, frappes US-Israel, reponses iraniennes, bilan humain, patrimoine et impacts economiques.';

require_once __DIR__ . '/includes/header.php';
?>
<section>
    <h1>La Guerre en Iran 2026</h1>
    <h2>Chronologie des evenements</h2>
    <p>Debut du conflit le 28 fevrier 2026 avec les operations Epic Fury et Roaring Lion, suivies de frappes continues et d une escalade regionale jusqu au 30 mars 2026.</p>

    <h2>Frappes US-Israel</h2>
    <p>Les frappes visent missiles, nucleaire, defense et infrastructures strategiques sur plusieurs villes et sites iraniens, avec des effets militaires et civils importants.</p>

    <h2>Reponses iraniennes</h2>
    <p>L Iran riposte par missiles et drones, avec activite de proxys regionaux et tensions accrues autour du detroit d Ormuz.</p>

    <h2>Bilan humain et materiel</h2>
    <p>Les estimations evoquent plus de 2000 morts en Iran et des victimes en Israel, avec des milliers de blesses et des degats severes sur infrastructures publiques.</p>

    <h2>Impacts sur le patrimoine culturel</h2>
    <p>Des alertes UNESCO mentionnent des dommages sur des zones patrimoniales importantes, dont des sites majeurs a Isfahan.</p>

    <h2>Consequences economiques et regionales</h2>
    <p>Le conflit provoque choc petrolier, hausse des prix de l energie, perturbations du shipping et forte instabilite geostrategique au Moyen-Orient.</p>

    <h2>Galerie photo du conflit</h2>
    <p>Cette galerie presente trois visuels de reference sur la guerre en Iran 2026: la carte des zones frappees, des degats sur le patrimoine et une vue de site strategique.</p>
    <div class="photo-gallery">
        <figure class="card">
            <img src="/images/cartefrappeiran.jpg" alt="Carte des frappes Iran 2026" class="card-image" loading="lazy" decoding="async" width="768" height="768">
            <figcaption class="card-content">
                <h3>Carte des frappes et ripostes - mars 2026</h3>
                <p>Carte de situation des frappes israelo-americaines et des ripostes iraniennes. Elle permet de visualiser les zones de pression militaire regionale.</p>
            </figcaption>
        </figure>
        <figure class="card">
            <img src="/images/degatsmosque.jpg" alt="Degats Shah Mosque Isfahan" class="card-image" loading="lazy" decoding="async" width="1152" height="768">
            <figcaption class="card-content">
                <h3>Dommages sur le patrimoine a Isfahan</h3>
                <p>Image illustrant les degats signales pres de zones patrimoniales. Ce visuel soutient la section sur l impact culturel et la protection UNESCO.</p>
            </figcaption>
        </figure>
        <figure class="card">
            <img src="/images/frappesnatanz.jpg" alt="Frappes sur Natanz 2026" class="card-image" loading="lazy" decoding="async" width="1024" height="768">
            <figcaption class="card-content">
                <h3>Vue aerienne d un site strategique</h3>
                <p>Vue aerienne d un site strategique souvent cite dans les analyses de frappes. Elle complete la lecture des enjeux nucleaires et industriels.</p>
            </figcaption>
        </figure>
    </div>

    <h3>Articles et analyses</h3>

    <div class="articles-grid">
        <?php while ($article = $result->fetch_assoc()): ?>
            <article class="card">
                <img src="<?= e($article['image_url']) ?>" alt="<?= e($article['alt_text']) ?>" class="card-image" loading="lazy" decoding="async" width="1200" height="800">
                <div class="card-content">
                    <h3><?= e($article['title']) ?></h3>
                    <h4><?= e($article['category_name']) ?> - <?= e(formatArticleDate($article['article_date'])) ?></h4>
                    <p><?= e(excerpt($article['content'])) ?></p>
                    <a href="/<?= e($article['slug']) ?>" class="btn">Lire l article</a>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
