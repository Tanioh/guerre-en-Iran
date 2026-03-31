<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Guerre Iran 2026 : actualite complete, timeline, cartes, photos';
}

if (!isset($metaDescription)) {
    $metaDescription = 'Guerre Iran 2026 : actualite complete, timeline, cartes, photos, frappes, bilan humain, patrimoine et impacts regionaux.';
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($metaDescription) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-content">
        <a href="/" class="logo">Guerre Iran Info</a>
        <nav>
            <a href="/">Accueil</a>
            <a href="/guerre-iran-2026">Timeline 2026</a>
            <a href="/admin/login.php">Admin</a>
        </nav>
    </div>
</header>
<main class="container">
