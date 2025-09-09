<?php
require '../includes/db.php';

$message = '';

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

    $message = "✅ Session ajoutée avec succès !";
}
?>

<style>
    .form-wrapper {
        display: flex;
        background: white;
        border-radius: 12px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        width: 100%;
        max-width: 600px;
        margin: 30px auto;
        animation: fadeIn 0.6s ease-out;
    }

    .form-accent {
        width: 8px;
        background-color: #4caf50;
    }

    .form-container {
        flex: 1;
        padding: 40px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #2e7d32;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
    }

    input, select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        margin-bottom: 20px;
        transition: border 0.3s;
    }

    input:focus, select:focus {
        border-color: #4caf50;
        outline: none;
        background-color: #f9fffa;
    }

    button {
        background-color: #4caf50;
        color: white;
        padding: 14px;
        width: 100%;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background-color: #388e3c;
    }

    .success {
        background: #d0f0dc;
        color: #2e7d32;
        padding: 12px;
        text-align: center;
        border: 1px solid #b2dfdb;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    @media (max-width: 600px) {
        .form-wrapper {
            flex-direction: column;
        }

        .form-accent {
            height: 5px;
            width: 100%;
        }

        .form-container {
            padding: 25px;
        }
    }
</style>

<div class="form-wrapper">
    <div class="form-accent"></div>
    <div class="form-container">
        <h2>Ajouter une session de formation</h2>

        <?php if ($message): ?>
            <div class="success"><?= htmlspecialchars($message) ?></div>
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
            <input type="text" name="lieu" id="lieu" placeholder="Ex. Abidjan - Cocody" required>

            <button type="submit">📅 Enregistrer la session</button>
        </form>
    </div>
</div>
