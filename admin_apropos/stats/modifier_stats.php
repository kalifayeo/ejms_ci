<?php
require_once '../../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$titre = $valeur = $icone = "";
$message = "";

// Si on est en mode modification
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM stats_apropos WHERE id = ?");
    $stmt->execute([$id]);
    $stat = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($stat) {
        $titre = $stat['titre'];
        $valeur = $stat['valeur'];
        $icone = $stat['icone'];
    } else {
        $message = "Statistique introuvable.";
    }
}

// Liste des icônes disponibles (ajout de plus d'icônes FontAwesome)
$icons = [
    'fa fa-heart' => 'Cœur',
    'fa fa-cog' => 'Engrenage',
    'fa fa-trophy' => 'Trophée',
    'fa fa-bell' => 'Cloche',
    'fa fa-star' => 'Étoile',
    'fa fa-gear' => 'Réglage',
    'fa fa-home' => 'Maison',
    'fa fa-cloud' => 'Nuage',
    'fa fa-sun' => 'Soleil',
    'fa fa-moon' => 'Lune',
    'fa fa-tree' => 'Arbre',
    'fa fa-users' => 'Utilisateurs',
    'fa fa-rocket' => 'Fusée',
    'fa fa-paint-brush' => 'Pinceau',
    'fa fa-book' => 'Livre'
];

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = $_POST['titre'];
    $valeur = intval($_POST['valeur']);
    $icone = $_POST['icone'];

    if ($id > 0) {
        // Mise à jour
        $stmt = $pdo->prepare("UPDATE stats_apropos SET titre = ?, valeur = ?, icone = ? WHERE id = ?");
        $success = $stmt->execute([$titre, $valeur, $icone, $id]);
        $message = $success ? "Mise à jour réussie !" : "Erreur lors de la mise à jour.";
    } else {
        // Insertion
        $stmt = $pdo->prepare("INSERT INTO stats_apropos (titre, valeur, icone) VALUES (?, ?, ?)");
        $success = $stmt->execute([$titre, $valeur, $icone]);
        $message = $success ? "Ajout réussi !" : "Erreur lors de l'ajout.";
    }

    // Redirection
    header("Location: liste_stats.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $id > 0 ? "Modifier" : "Ajouter" ?> une Statistique</title>
    <link rel="stylesheet" href="admin_style.css">
    <!-- Ajouter Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

    <h1><?= $id > 0 ? "✏️ Modifier" : "➕ Ajouter" ?> une Statistique</h1>

    <?php if ($message): ?>
        <p><?= $message ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Titre :</label><br>
        <input type="text" name="titre" value="<?= htmlspecialchars($titre) ?>" required><br><br>

        <label>Valeur :</label><br>
        <input type="number" name="valeur" value="<?= htmlspecialchars($valeur) ?>" required><br><br>

        <label>Choisir une icône :</label><br>
        <select name="icone" required>
            <?php foreach ($icons as $value => $label): ?>
                <option value="<?= $value ?>" <?= $value === $icone ? 'selected' : '' ?>>
                    <i class="<?= $value ?>"></i> <?= $label ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit" class="btn"><?= $id > 0 ? "Mettre à jour" : "Ajouter" ?></button>
        <a href="liste_stats.php" class="btn">Retour</a>
    </form>

</body>
</html>
