<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$categorie = ['libelle' => ''];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM Categorie WHERE id = ?");
    $stmt->execute([$id]);
    $categorie = $stmt->fetch();
    if (!$categorie) {
        die("Catégorie introuvable.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle']);

    if ($libelle !== '') {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE Categorie SET libelle = ? WHERE id = ?");
            $stmt->execute([$libelle, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO Categorie (libelle) VALUES (?)");
            $stmt->execute([$libelle]);
        }
        header("Location: index.php");
        exit;
    } else {
        $erreur = "Le libellé est obligatoire.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id > 0 ? 'Modifier' : 'Créer' ?> une catégorie — MGLSI News</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">

    <header class="masthead">
        <h1>MGLSI News</h1>
        <div class="tagline"><?= $id > 0 ? 'Modifier une catégorie' : 'Créer une catégorie' ?></div>
    </header>

    <?php if (!empty($erreur)): ?>
        <p class="error"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label>Libellé</label>
            <input type="text" name="libelle" value="<?= htmlspecialchars($categorie['libelle']) ?>" maxlength="20" required>
        </p>
        <p>
            <button type="submit"><?= $id > 0 ? 'Enregistrer' : 'Créer' ?></button>
            <a class="cancel-link" href="index.php">Annuler</a>
        </p>
    </form>

</div>
</body>
</html>