<?php
require_once '../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$editMode = false;
$stat = ['chiffre' => '', 'titre' => '', 'message' => ''];
$successMessage = ''; // ✅ Nouveau

// Récupération des données à modifier
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM nos_statistiques WHERE id = ?");
    $stmt->execute([$id]);
    $statFromDb = $stmt->fetch();
    if ($statFromDb) {
        $stat = $statFromDb;
        $editMode = true;
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formId = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $chiffre = $_POST['chiffre'];
    $titre = $_POST['titre'];
    $message = $_POST['message'];

    if ($formId > 0) {
        // Modification
        $stmt = $pdo->prepare("UPDATE nos_statistiques SET chiffre = ?, titre = ?, message = ? WHERE id = ?");
        $stmt->execute([$chiffre, $titre, $message, $formId]);
        $successMessage = "✅ Statistique mise à jour avec succès.";
    } else {
        // Ajout
        $stmt = $pdo->prepare("INSERT INTO nos_statistiques (chiffre, titre, message) VALUES (?, ?, ?)");
        $stmt->execute([$chiffre, $titre, $message]);
        $successMessage = "✅ Statistique ajoutée avec succès.";
    }

    // Recharge les données pour réafficher après POST
    $stat = ['chiffre' => $chiffre, 'titre' => $titre, 'message' => $message];
    $editMode = ($formId > 0);
}
?>


<style>
    .form-container {
        background: white;
        max-width: 600px;
        margin: 40px auto;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .form-container h2 {
        text-align: center;
        color: #f57c00;
    }

    .form-container .subtitle {
        text-align: center;
        color: #777;
        font-size: 1em;
        margin-top: -10px;
        margin-bottom: 20px;
    }

    .success-message {
        background-color: #e0f7e9;
        color: #2e7d32;
        border: 1px solid #b2dfdb;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: bold;
    }

    label {
        display: block;
        margin-top: 20px;
        font-weight: bold;
        color: #444;
    }

    input[type="text"],
    textarea {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 1em;
    }

    button {
        margin-top: 25px;
        width: 100%;
        padding: 12px;
        background-color: #388e3c;
        color: white;
        font-size: 1em;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    button:hover {
        background-color: #2e7d32;
    }

    .back-link {
        display: block;
        margin-top: 20px;
        text-align: center;
        color: #888;
        text-decoration: none;
    }

    .back-link:hover {
        color: #f57c00;
    }
</style>

<div class="form-container">
    <h2><?= $editMode ? 'Modifier la statistique' : 'Ajouter une statistique' ?></h2>
    <div class="subtitle">Veuillez remplir les champs ci-dessous pour <?= $editMode ? 'mettre à jour' : 'ajouter' ?> une statistique.</div>

    <?php if (!empty($successMessage)) : ?>
        <div class="success-message"><?= $successMessage ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

        <label for="chiffre">Chiffre</label>
        <input type="text" id="chiffre" name="chiffre" value="<?= htmlspecialchars($stat['chiffre']) ?>" required>

        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($stat['titre']) ?>" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" required><?= htmlspecialchars($stat['message']) ?></textarea>

        <button type="submit"><?= $editMode ? 'Mettre à jour' : 'Ajouter' ?></button>
    </form>

    <a href="admin.php?page=nos_statistique/admin_statistique" class="back-link">⬅️ Retour à la liste des statistiques</a>
</div>
