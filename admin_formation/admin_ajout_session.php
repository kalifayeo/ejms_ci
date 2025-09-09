<?php
require '../includes/db.php';

$message = '';

// Récupération des formations pour la liste déroulante
$stmt = $pdo->query("SELECT id, titre FROM catalogue_formations");
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formation_id = $_POST['formation_id'];
    $date_session = $_POST['date_session'];
    $heure_debut = $_POST['heure_debut'];
    $heure_fin = $_POST['heure_fin'];
    $lieu = $_POST['lieu'];

    $sql = "INSERT INTO planning_sessions (formation_id, date_session, heure_debut, heure_fin, lieu)
            VALUES (:formation_id, :date_session, :heure_debut, :heure_fin, :lieu)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'formation_id' => $formation_id,
        'date_session' => $date_session,
        'heure_debut' => $heure_debut,
        'heure_fin' => $heure_fin,
        'lieu' => $lieu
    ]);

    $message = "Session ajoutée avec succès !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout d'une session</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        form { max-width: 600px; margin: auto; }
        label { display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 8px; }
        .success { color: green; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Ajouter une session de formation</h2>

    <?php if ($message): ?>
        <p class="success"><?= $message ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="formation_id">Formation concernée</label>
        <select name="formation_id" id="formation_id" required>
            <option value="">-- Choisir une formation --</option>
            <?php foreach ($formations as $formation): ?>
                <option value="<?= $formation['id'] ?>"><?= htmlspecialchars($formation['titre']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="date_session">Date de la session</label>
        <input type="date" name="date_session" id="date_session" required>

        <label for="heure_debut">Heure de début</label>
        <input type="time" name="heure_debut" id="heure_debut" required>

        <label for="heure_fin">Heure de fin</label>
        <input type="time" name="heure_fin" id="heure_fin" required>

        <label for="lieu">Lieu</label>
        <input type="text" name="lieu" id="lieu" required>

        <br><br>
        <button type="submit">Enregistrer la session</button>
    </form>
</body>
</html>
