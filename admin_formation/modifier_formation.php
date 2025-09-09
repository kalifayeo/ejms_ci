<?php
require '../includes/db.php';

$message = '';

// Vérifier si l'ID de la formation est passé dans l'URL
if (isset($_GET['id'])) {
    $formation_id = $_GET['id'];

    // Récupérer les informations de la formation à modifier
    $sql = "SELECT * FROM catalogue_formations WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $formation_id]);
    $formation = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si la formation n'existe pas, rediriger vers la page des formations
    if (!$formation) {
        header("Location: admin_ajout_formation.php");
        exit;
    }

    // Traitement du formulaire de modification
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = $_POST['titre'];
        $description = $_POST['description'];
        $niveau = $_POST['niveau'];
        $duree = $_POST['duree'];
        $date_validite = $_POST['date_validite'];

        // Mise à jour de la formation dans la base de données
        $sql_update = "UPDATE catalogue_formations SET 
                        titre = :titre,
                        description = :description,
                        niveau = :niveau,
                        duree = :duree,
                        date_validite = :date_validite 
                      WHERE id = :id";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute([
            'titre' => $titre,
            'description' => $description,
            'niveau' => $niveau,
            'duree' => $duree,
            'date_validite' => $date_validite,
            'id' => $formation_id
        ]);

        $message = "Formation mise à jour avec succès !";
    }
} else {
    // Si l'ID n'est pas présent dans l'URL, rediriger vers la page des formations
    header("Location: admin_ajout_formation.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une formation</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        form { max-width: 500px; margin: auto; }
        label { display: block; margin-top: 10px; }
        input, textarea, select { width: 100%; padding: 8px; }
        .success { color: green; margin-top: 10px; }
    </style>
</head>
<body>

    <h2>Modifier la formation : <?= htmlspecialchars($formation['titre']) ?></h2>

    <?php if ($message): ?>
        <p class="success"><?= $message ?></p>
    <?php endif; ?>

    <!-- Formulaire de modification -->
    <form method="post">
        <label for="titre">Titre de la formation</label>
        <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($formation['titre']) ?>" required>

        <label for="description">Description</label>
        <textarea name="description" id="description" required><?= htmlspecialchars($formation['description']) ?></textarea>

        <label for="niveau">Niveau</label>
        <select name="niveau" id="niveau">
            <option value="Débutant" <?= $formation['niveau'] == 'Débutant' ? 'selected' : '' ?>>Débutant</option>
            <option value="Intermédiaire" <?= $formation['niveau'] == 'Intermédiaire' ? 'selected' : '' ?>>Intermédiaire</option>
            <option value="Avancé" <?= $formation['niveau'] == 'Avancé' ? 'selected' : '' ?>>Avancé</option>
        </select>

        <label for="duree">Durée (ex : 2 semaines)</label>
        <input type="text" name="duree" id="duree" value="<?= htmlspecialchars($formation['duree']) ?>" required>

        <label for="date_validite">Date de validité</label>
        <input type="date" name="date_validite" id="date_validite" value="<?= htmlspecialchars($formation['date_validite']) ?>" required>

        <br><br>
        <button type="submit">Mettre à jour</button>
    </form>

</body>
</html>
