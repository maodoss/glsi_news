<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id > 0 ? 'Modifier' : 'Créer' ?> un article — MGLSI News</title>
    <link class="style" rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">

    <header class="masthead">
        <h1>MGLSI News</h1>
        <div class="tagline"><?= $id > 0 ? 'Modifier un article' : 'Créer un article' ?></div>
    </header>

    <?php if (!empty($erreur)): ?>
        <p class="error"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="index.php?action=<?= $id > 0 ? 'editArticle&id=' . $id : 'addArticle' ?>">
        <p>
            <label>Titre</label>
            <input type="text" name="titre" value="<?= htmlspecialchars($article['titre']) ?>" required>
        </p>
        <p>
            <label>Contenu</label>
            <textarea name="contenu" rows="8"><?= htmlspecialchars($article['contenu']) ?></textarea>
        </p>
        <p>
            <label>Catégorie</label>
            <select name="categorie" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($article['categorie'] == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <button type="submit"><?= $id > 0 ? 'Enregistrer' : 'Créer' ?></button>
            <a class="cancel-link" href="index.php">Annuler</a>
        </p>
    </form>

</div>
</body>
</html>
