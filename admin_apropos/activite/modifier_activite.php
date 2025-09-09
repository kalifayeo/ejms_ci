<?php
require_once '../../includes/db.php';

$titre = '';
$description = '';
$icone = '';
$message = '';

// Si modification (via l'ID dans l'URL)
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM domaines_activite WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        $titre = $data['titre'];
        $description = $data['description'];
        $icone = $data['icone'];
    } else {
        $message = "Aucun domaine trouvé.";
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $icone = $_POST['icone'];

    // Gérer l'upload de l'icône
    if (isset($_FILES['icone_fichier']) && $_FILES['icone_fichier']['error'] === 0) {
        $fileName = $_FILES['icone_fichier']['name'];
        $fileTmp = $_FILES['icone_fichier']['tmp_name'];
        $fileType = $_FILES['icone_fichier']['type'];
        
        // Valider l'extension de l'image (par exemple png, jpg, jpeg, gif)
        $allowedExtensions = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($fileType, $allowedExtensions)) {
            // Déplacer le fichier dans le dossier uploads
            $filePath = 'uploads/' . basename($fileName);
            move_uploaded_file($fileTmp, $filePath);
            $icone = $fileName;  // Stocker le nom de l'image dans la base de données
        } else {
            $message = "Seules les images JPG, PNG et GIF sont autorisées.";
        }
    }

    // Mise à jour ou ajout
    if (isset($_GET['id'])) {
        // Mise à jour
        $stmt = $pdo->prepare("UPDATE domaines_activite SET titre = ?, description = ?, icone = ? WHERE id = ?");
        $stmt->execute([$titre, $description, $icone, $id]);
        $message = "Domaine mis à jour avec succès.";
    } else {
        // Ajout
        $stmt = $pdo->prepare("INSERT INTO domaines_activite (titre, description, icone) VALUES (?, ?, ?)");
        $stmt->execute([$titre, $description, $icone]);
        $message = "Nouveau domaine ajouté.";
    }

    // Redirection vers la liste
    header("Location: lister_activite.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= isset($_GET['id']) ? 'Modifier' : 'Ajouter' ?> un Domaine</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<h1><?= isset($_GET['id']) ? 'Modifier' : 'Ajouter' ?> un Domaine d’Activité</h1>

<?php if (!empty($message)): ?>
    <p style="color: green;"><?= $message ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label>Titre :</label><br>
    <input type="text" name="titre" value="<?= htmlspecialchars($titre) ?>" required><br><br>

    <label>Description :</label><br>
    <textarea name="description" required><?= htmlspecialchars($description) ?></textarea><br><br>

    <label>Icône (nom de fichier de l’image) :</label><br>
    <input type="text" name="icone" value="<?= htmlspecialchars($icone) ?>" placeholder="Nom de l'image si déjà téléchargée" /><br><br>

    <label>Choisir une icône à télécharger :</label><br>
    <input type="file" name="icone_fichier"><br><br>

    <button type="submit"><?= isset($_GET['id']) ? 'Mettre à jour' : 'Ajouter' ?></button>
    <a href="lister_activite.php" class="btn">⬅️ Retour</a>
</form>

<?php if (isset($icone) && !empty($icone)): ?>
    <h3>Icône actuelle :</h3>
    <img src="uploads/<?= htmlspecialchars($icone) ?>" alt="Icône" style="width: 100px; height: auto;">
<?php endif; ?>

</body>
</html>
