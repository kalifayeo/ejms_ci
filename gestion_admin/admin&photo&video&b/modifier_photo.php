<?php
include '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ ID manquant ou invalide.");
}

$id = (int) $_GET['id'];

// Traitement de la modification
if (isset($_POST['submit'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];

    // Vérifie si un fichier a été envoyé
    if (!empty($_FILES['fichier']['name'])) {
        $fichier = $_FILES['fichier'];
        $targetDir = "uploads/photos/";
        $fileName = basename($fichier["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($fichier["tmp_name"], $targetFilePath)) {
            $stmt = $pdo->prepare("UPDATE photos SET titre = ?, description = ?, fichier = ? WHERE id = ?");
            $stmt->execute([$titre, $description, $fileName, $id]);
        }
    } else {
        $stmt = $pdo->prepare("UPDATE photos SET titre = ?, description = ? WHERE id = ?");
        $stmt->execute([$titre, $description, $id]);
    }

    echo "<p style='color:green;'>✅ Photo modifiée avec succès. Redirection...</p>";
    header("refresh:2; url=ajouter_photo.php"); // Redirection après 2 secondes
    exit;
}

// Récupération des données de la photo
$stmt = $pdo->prepare("SELECT * FROM photos WHERE id = ?");
$stmt->execute([$id]);
$photo = $stmt->fetch();

if (!$photo) {
    die("❌ Photo introuvable.");
}
?>

<h2>✏️ Modifier une photo</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Titre :</label><br>
    <input type="text" name="titre" value="<?= htmlspecialchars($photo['titre']) ?>" required><br><br>

    <label>Description :</label><br>
    <textarea name="description"><?= htmlspecialchars($photo['description']) ?></textarea><br><br>

    <label>Changer la photo (optionnel) :</label><br>
    <input type="file" name="fichier" accept="image/*"><br><br>

    <button type="submit" name="submit">Enregistrer les modifications</button>
</form>
