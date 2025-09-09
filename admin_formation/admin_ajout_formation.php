<?php
require '../includes/db.php';

$message = '';

// Gérer l'ajout de formation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $niveau = $_POST['niveau'];
    $duree = $_POST['duree'];
    $date_validite = $_POST['date_validite'];

    $sql = "INSERT INTO catalogue_formations (titre, description, niveau, duree, date_validite)
            VALUES (:titre, :description, :niveau, :duree, :date_validite)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'titre' => $titre,
        'description' => $description,
        'niveau' => $niveau,
        'duree' => $duree,
        'date_validite' => $date_validite
    ]);

    $message = "Formation ajoutée avec succès !";
}

// Récupérer les formations existantes
$sql_formations = "SELECT * FROM catalogue_formations ORDER BY titre ASC";
$stmt_formations = $pdo->query($sql_formations);
$formations = $stmt_formations->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout d'une formation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            background: white;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        label {
            margin-top: 10px;
            display: block;
            font-weight: bold;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .success {
            text-align: center;
            color: green;
            margin-bottom: 20px;
        }
        .formations-list {
            max-width: 900px;
            margin: 40px auto;
        }
        .formation-item {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 5px solid #007bff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .formation-item p {
            margin: 5px 0;
        }
        .active { color: green; font-weight: bold; }
        .inactive { color: red; font-weight: bold; }
        a {
            text-decoration: none;
            color: #007bff;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <h2>Ajouter une nouvelle formation</h2>

    <?php if ($message): ?>
        <p class="success"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="titre">Titre de la formation</label>
        <input type="text" name="titre" id="titre" required>

        <label for="description">Description</label>
        <textarea name="description" id="description" rows="5" required></textarea>

        <label for="niveau">Niveau</label>
        <select name="niveau" id="niveau" required>
            <option value="Débutant">Débutant</option>
            <option value="Intermédiaire">Intermédiaire</option>
            <option value="Avancé">Avancé</option>
        </select>

        <label for="duree">Durée (ex : 2 semaines)</label>
        <input type="text" name="duree" id="duree" required>

        <label for="date_validite">Date de validité</label>
        <input type="date" name="date_validite" id="date_validite" required>

        <button type="submit">Enregistrer la formation</button>
    </form>

    <div class="formations-list">
        <h2>Formations existantes</h2>

        <?php if (empty($formations)): ?>
            <p style="text-align: center;">Aucune formation enregistrée.</p>
        <?php else: ?>
            <?php foreach ($formations as $formation): 
                $current_date = new DateTime();
                $valid_until = new DateTime($formation['date_validite']);
                $is_active = $current_date <= $valid_until;
            ?>
                <div class="formation-item">
                    <p><strong><?= htmlspecialchars($formation['titre']) ?></strong></p>
                    <p><strong>Niveau :</strong> <?= htmlspecialchars($formation['niveau']) ?></p>
                    <p><strong>Durée :</strong> <?= htmlspecialchars($formation['duree']) ?></p>
                    <p><strong>Valide jusqu'au :</strong> <?= htmlspecialchars($formation['date_validite']) ?></p>
                    <p><strong>Statut :</strong> 
                        <span class="<?= $is_active ? 'active' : 'inactive' ?>">
                            <?= $is_active ? 'Formation active' : 'Formation expirée' ?>
                        </span>
                    </p>
                    <a href="modifier_formation.php?id=<?= $formation['id'] ?>">Modifier cette formation</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</body>
</html>
