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
                    <a href="index.php?action=editCategory&id=<?= $cat['id'] ?>">Modifier</a>
                    <a class="delete" href="index.php?action=deleteCategory&id=<?= $cat['id'] ?>" onclick="return confirm('Supprimer cette catégorie ? Les articles liés seront aussi supprimés.')">Supprimer</a>
                </span>
            </li>
        <?php endforeach; ?>
    </ul>
    <a class="btn-new" href="index.php?action=addCategory">+ Nouvelle catégorie</a>

    <h2>Articles<?php if ($categorieId > 0 && !empty($articles)) echo " — " . htmlspecialchars($articles[0]['categorieLibelle']); ?></h2>
    <a class="btn-new" href="index.php?action=addArticle">+ Nouvel article</a>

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
                    <a href="index.php?action=editArticle&id=<?= $art['id'] ?>">Modifier</a>
                    <a class="delete" href="index.php?action=deleteArticle&id=<?= $art['id'] ?>" onclick="return confirm('Supprimer cet article ?')">Supprimer</a>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
</body>
</html>
