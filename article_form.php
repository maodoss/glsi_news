<?php
require 'config.php';

$categories = $pdo->query("SELECT * FROM Categorie ORDER BY libelle")->fetchAll();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = ['titre' => '', 'contenu' => '', 'categorie' => ''];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM Article WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    if (!$article) {
        die("Article introuvable.");
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $categorie = (int)$_POST['categorie'];

    if ($titre !== '' && $categorie > 0) {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE Article 
                                    SET titre = ?, contenu = ?, categorie = ?, dateModification = NOW() 
                                    WHERE id = ?");
            $stmt->execute([$titre, $contenu, $categorie, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO Article (titre, contenu, categorie) VALUES (?, ?, ?)");
            $stmt->execute([$titre, $contenu, $categorie]);
        }
        header("Location: index.php");
        exit;
    } else {
        $erreur = "Le titre et la catégorie sont obligatoires.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id > 0 ? 'Modifier' : 'Créer' ?> un article — MGLSI News</title>
    <link rel="stylesheet" href="style.css">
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

    <form method="post">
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