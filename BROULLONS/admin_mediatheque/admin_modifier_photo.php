<?php
require_once '../includes/db.php';

$photo = [
    'id' => '',
    'titre' => '',
    'description' => '',
    'alt_text' => '',
    'fichier' => '',
    'type' => '',
    'section_associee' => '',
    'id_reference' => ''
];

// Si une photo existe à modifier
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM photos WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $photo = $stmt->fetch();
    if (!$photo) {
        die("Photo non trouvée !");
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $alt_text = $_POST['alt_text'];
    $type = $_POST['type'];
    $section_associee = $_POST['section_associee'];
    $id_reference = $_POST['id_reference'];
    $date_ajout = date('Y-m-d H:i:s');

    // Gestion de l'image
    $fichier = $photo['fichier'] ?? '';
    if (!empty($_FILES['fichier']['name'])) {
        $nom_fichier = uniqid() . '_' . $_FILES['fichier']['name'];
        move_uploaded_file($_FILES['fichier']['tmp_name'], 'uploads/photos/' . $nom_fichier);
        $fichier = $nom_fichier;
    }

    if (!empty($_POST['id'])) {
        // Modification
        $stmt = $pdo->prepare("UPDATE photos SET titre=?, description=?, alt_text=?, fichier=?, type=?, section_associee=?, id_reference=? WHERE id=?");
        $stmt->execute([$titre, $description, $alt_text, $fichier, $type, $section_associee, $id_reference, $_POST['id']]);
    } else {
        // Ajout
        $stmt = $pdo->prepare("INSERT INTO photos (titre, description, alt_text, fichier, type, section_associee, id_reference, date_ajout) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $description, $alt_text, $fichier, $type, $section_associee, $id_reference, $date_ajout]);
    }

    header("Location: admin_liste_photo.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= isset($photo['id']) && $photo['id'] ? 'Modifier une photo' : 'Ajouter une photo' ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            padding: 30px;
        }
        h1 {
            color: #333;
        }
        form {
            background: #fff;
            padding: 20px;
            max-width: 700px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 6px;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input[type="text"], input[type="file"], textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        textarea {
            height: 100px;
        }
        button {
            margin-top: 20px;
            padding: 12px 25px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #007BFF;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<a class="back-link" href="admin_liste_photo.php">← Retour à la liste des photos</a>

<h1><?= isset($photo['id']) && $photo['id'] ? 'Modifier la photo' : 'Ajouter une nouvelle photo' ?></h1>

<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= htmlspecialchars($photo['id']) ?>">

    <label for="titre">Titre</label>
    <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($photo['titre']) ?>" required>

    <label for="description">Description</label>
    <textarea name="description" id="description"><?= htmlspecialchars($photo['description']) ?></textarea>

    <label for="alt_text">Texte alternatif (accessibilité)</label>
    <input type="text" name="alt_text" id="alt_text" value="<?= htmlspecialchars($photo['alt_text']) ?>">

    <label for="fichier">Image <?= isset($photo['fichier']) && $photo['fichier'] ? '(Laisser vide pour ne pas changer)' : '' ?></label>
    <input type="file" name="fichier" id="fichier">

    <label for="type">Type de média</label>
    <input type="text" name="type" id="type" value="<?= htmlspecialchars($photo['type']) ?>">

    <label for="section_associee">Section associée</label>
    <input type="text" name="section_associee" id="section_associee" value="<?= htmlspecialchars($photo['section_associee']) ?>">

    <label for="id_reference">ID de référence (facultatif)</label>
    <input type="text" name="id_reference" id="id_reference" value="<?= htmlspecialchars($photo['id_reference']) ?>">

    <button type="submit"><?= isset($photo['id']) && $photo['id'] ? 'Mettre à jour' : 'Ajouter' ?></button>
</form>

</body>
</html>
