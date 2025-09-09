<?php
require '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: liste_inscriptions.php');
    exit;
}

$id = intval($_GET['id']);

// Récupérer les données existantes de l'inscription
$stmt = $pdo->prepare("SELECT * FROM inscriptions WHERE id = ?");
$stmt->execute([$id]);
$inscription = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$inscription) {
    echo "<p style='color:red; text-align:center;'>Inscription introuvable.</p>";
    exit;
}

// Pour le select formations, on va récupérer la liste pour le choix dans le formulaire
$formationsStmt = $pdo->query("SELECT id, titre FROM catalogue_formations ORDER BY titre");
$formations = $formationsStmt->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage des données postées
    $nom_complet = trim($_POST['nom_complet'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $niveau_etude = trim($_POST['niveau_etude'] ?? '');
    $profession = trim($_POST['profession'] ?? '');
    $commentaire = trim($_POST['commentaire'] ?? '');
    $formation_id = intval($_POST['formation_id'] ?? 0);

    // Validation simple
    if ($nom_complet === '') {
        $errors[] = "Le nom complet est obligatoire.";
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Un email valide est obligatoire.";
    }
    if ($formation_id <= 0) {
        $errors[] = "Veuillez sélectionner une formation.";
    }

    if (empty($errors)) {
        // Mise à jour en base
        $updateStmt = $pdo->prepare("UPDATE inscriptions SET 
            nom_complet = ?, email = ?, telephone = ?, niveau_etude = ?, 
            profession = ?, commentaire = ?, formation_id = ? 
            WHERE id = ?");

        $updateStmt->execute([
            $nom_complet,
            $email,
            $telephone,
            $niveau_etude,
            $profession,
            $commentaire,
            $formation_id,
            $id
        ]);

        $success = "Modification enregistrée avec succès.";
        // Recharger les données mises à jour pour afficher dans le formulaire
        $stmt->execute([$id]);
        $inscription = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Modifier une inscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fa;
            margin: 0;
            padding: 30px;
            color: #333;
        }
        h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 30px;
            font-weight: 700;
        }
        form {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.07);
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #555;
        }
        input[type="text"],
        input[type="email"],
        select,
        textarea {
            width: 100%;
            padding: 8px 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            resize: vertical;
            box-sizing: border-box;
        }
        textarea {
            min-height: 80px;
        }
        button {
            margin-top: 25px;
            background-color: #4caf50;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #388e3c;
        }
        .messages {
            max-width: 600px;
            margin: 10px auto 20px;
            text-align: center;
        }
        .messages .error {
            color: #f44336;
            margin-bottom: 10px;
        }
        .messages .success {
            color: #4caf50;
        }
        a.back-link {
            display: block;
            max-width: 600px;
            margin: 20px auto 0;
            text-align: center;
            text-decoration: none;
            color: #2196f3;
            font-weight: 600;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Modifier l'inscription</h2>

<div class="messages">
    <?php foreach ($errors as $error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>
    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
</div>

<form method="POST" novalidate>
    <label for="nom_complet">Nom complet *</label>
    <input type="text" id="nom_complet" name="nom_complet" value="<?= htmlspecialchars($inscription['nom_complet']) ?>" required />

    <label for="email">Email *</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($inscription['email']) ?>" required />

    <label for="telephone">Téléphone</label>
    <input type="text" id="telephone" name="telephone" value="<?= htmlspecialchars($inscription['telephone']) ?>" />

    <label for="niveau_etude">Niveau d'étude</label>
    <input type="text" id="niveau_etude" name="niveau_etude" value="<?= htmlspecialchars($inscription['niveau_etude']) ?>" />

    <label for="profession">Profession</label>
    <input type="text" id="profession" name="profession" value="<?= htmlspecialchars($inscription['profession']) ?>" />

    <label for="commentaire">Commentaire</label>
    <textarea id="commentaire" name="commentaire"><?= htmlspecialchars($inscription['commentaire']) ?></textarea>

    <label for="formation_id">Formation *</label>
    <select id="formation_id" name="formation_id" required>
        <option value="">-- Sélectionnez une formation --</option>
        <?php foreach ($formations as $formation): ?>
            <option value="<?= $formation['id'] ?>" <?= ($formation['id'] == $inscription['formation_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($formation['titre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Enregistrer les modifications</button>
</form>

<a href="admin.php?page=admin_formation/admin_liste_inscriptions" class="back-link">← Retour à la liste des slogans</a>

</body>
</html>
