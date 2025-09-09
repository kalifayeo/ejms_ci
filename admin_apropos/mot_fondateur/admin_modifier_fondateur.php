<?php
require_once '../../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$editMode = $id > 0;

// Récupération des données si en mode édition
if ($editMode) {
    $stmt = $pdo->prepare("SELECT * FROM mot_fondateur WHERE id = ?");
    $stmt->execute([$id]);
    $fondateur = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$fondateur) {
        die("Fondateur introuvable.");
    }
} else {
    $fondateur = ['nom' => '', 'fonction' => '', 'message' => '', 'photo' => ''];
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $fonction = $_POST['fonction'];
    $message = $_POST['message'];
    $photo = $fondateur['photo'];

    // Gestion du fichier uploadé
    if (!empty($_FILES['photo']['name'])) {
        $photo = time() . '_' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
    }

    if ($editMode) {
        $stmt = $pdo->prepare("UPDATE mot_fondateur SET nom = ?, fonction = ?, message = ?, photo = ? WHERE id = ?");
        $stmt->execute([$nom, $fonction, $message, $photo, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO mot_fondateur (nom, fonction, message, photo) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $fonction, $message, $photo]);
    }

    header("Location: admin_liste_fondateur.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $editMode ? 'Modifier' : 'Ajouter' ?> un mot du fondateur</title>
    <link rel="stylesheet" href="admin_style.css">
    <style>
        form {
            max-width: 600px;
            margin: auto;
        }
        label {
            display: block;
            margin-top: 12px;
        }
        input[type="text"],
        textarea {
            width: 100%;
            padding: 8px;
        }
        input[type="file"] {
            margin-top: 6px;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
        }
        img {
            margin-top: 10px;
            max-height: 100px;
        }
    </style>
</head>
<body>

    <h1><?= $editMode ? 'Modifier' : 'Ajouter' ?> un mot du fondateur</h1>

    <form method="post" enctype="multipart/form-data">
        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($fondateur['nom']) ?>" required>

        <label>Fonction :</label>
        <input type="text" name="fonction" value="<?= htmlspecialchars($fondateur['fonction']) ?>" required>

        <label>Message :</label>
        <textarea name="message" rows="5" required><?= htmlspecialchars($fondateur['message']) ?></textarea>

        <label>Photo :</label>
        <input type="file" name="photo">
        <?php if (!empty($fondateur['photo'])): ?>
            <img src="uploads/<?= $fondateur['photo'] ?>" alt="Photo actuelle">
        <?php endif; ?>

        <button type="submit"><?= $editMode ? 'Mettre à jour' : 'Ajouter' ?></button>
    </form>

</body>
</html>
