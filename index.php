<?php
require 'config.php';

// Récupérer toutes les catégories
$categories = $pdo->query("SELECT * FROM Categorie ORDER BY libelle")->fetchAll();

// Filtre catégorie (optionnel)
$categorieId = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;

if ($categorieId > 0) {
    $stmt = $pdo->prepare("SELECT a.*, c.libelle AS categorieLibelle 
                            FROM Article a 
                            JOIN Categorie c ON a.categorie = c.id 
                            WHERE a.categorie = ? 
                            ORDER BY a.dateCreation DESC");
    $stmt->execute([$categorieId]);
} else {
    $stmt = $pdo->query("SELECT a.*, c.libelle AS categorieLibelle 
                          FROM Article a 
                          JOIN Categorie c ON a.categorie = c.id 
                          ORDER BY a.dateCreation DESC");
}
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MGLSI News</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">

    <header class="masthead">
        <h1>MGLSI News</h1>
        <div class="tagline">L'actualité des Master GLSI</div>
    </header>

    <nav class="categories">
        <ul>
            <li><a class="tag <?= $categorieId === 0 ? 'active' : '' ?>" href="index.php">Toutes</a></li>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a class="tag <?= $categorieId === (int)$cat['id'] ? 'active' : '' ?>"
                       href="index.php?categorie=<?= $cat['id'] ?>">
                        <?= htmlspecialchars($cat['libelle']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <h2>Gestion des catégories</h2>
    <ul class="categorie-list">
        <?php foreach ($categories as $cat): ?>
            <li>
                <span class="libelle"><?= htmlspecialchars($cat['libelle']) ?></span>
                <span class="actions">
                    <a href="categorie_form.php?id=<?= $cat['id'] ?>">Modifier</a>
                    <a class="delete" href="categorie_delete.php?id=<?= $cat['id'] ?>" onclick="return confirm('Supprimer cette catégorie ? Les articles liés seront aussi supprimés.')">Supprimer</a>
                </span>
            </li>
        <?php endforeach; ?>
    </ul>
    <a class="btn-new" href="categorie_form.php">+ Nouvelle catégorie</a>

    <h2>Articles<?php if ($categorieId > 0 && count($articles) > 0) echo " — " . htmlspecialchars($articles[0]['categorieLibelle']); ?></h2>
    <a class="btn-new" href="article_form.php">+ Nouvel article</a>

    <?php if (empty($articles)): ?>
        <p class="empty">Aucun article pour le moment.</p>
    <?php else: ?>
        <?php foreach ($articles as $art): ?>
            <article class="item">
                <span class="categorie-badge"><?= htmlspecialchars($art['categorieLibelle']) ?></span>
                <h3><?= htmlspecialchars($art['titre']) ?></h3>
                <div class="meta">
                    Créé le <?= $art['dateCreation'] ?> — Modifié le <?= $art['dateModification'] ?>
                </div>
                <div class="content"><?= nl2br(htmlspecialchars($art['contenu'])) ?></div>
                <div class="actions">
                    <a href="article_form.php?id=<?= $art['id'] ?>">Modifier</a>
                    <a class="delete" href="article_delete.php?id=<?= $art['id'] ?>" onclick="return confirm('Supprimer cet article ?')">Supprimer</a>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
</body>
</html>