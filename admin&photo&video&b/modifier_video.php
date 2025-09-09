<?php
include '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ ID invalide.");
}

$id = (int) $_GET['id'];

// 🔁 Traitement de modification
if (isset($_POST['submit'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $lien_video = $_POST['lien_video'];
    $miniature = $_FILES['miniature'];

    // Si nouvelle miniature
    if (!empty($miniature['name'])) {
        // Supprime l'ancienne
        $stmt = $pdo->prepare("SELECT miniature FROM videos WHERE id = ?");
        $stmt->execute([$id]);
        $ancienne = $stmt->fetch();
        if ($ancienne && !empty($ancienne['miniature'])) {
            $oldPath = 'uploads/videos/' . $ancienne['miniature'];
            if (file_exists($oldPath)) unlink($oldPath);
        }

        $targetDir = "uploads/videos/";
        $fileName = basename($miniature["name"]);
        $targetFilePath = $targetDir . $fileName;
        move_uploaded_file($miniature["tmp_name"], $targetFilePath);

        $stmt = $pdo->prepare("UPDATE videos SET titre = ?, description = ?, lien_video = ?, miniature = ? WHERE id = ?");
        $stmt->execute([$titre, $description, $lien_video, $fileName, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE videos SET titre = ?, description = ?, lien_video = ? WHERE id = ?");
        $stmt->execute([$titre, $description, $lien_video, $id]);
    }

    echo "<p style='color:green;'>✅ Vidéo modifiée avec succès. Redirection...</p>";
    header("refresh:2; url=ajouter_video.php");
    exit;
}

// 🧾 Récupération des données
$stmt = $pdo->prepare("SELECT * FROM videos WHERE id = ?");
$stmt->execute([$id]);
$video = $stmt->fetch();

if (!$video) {
    die("❌ Vidéo introuvable.");
}
?>

<h2>✏️ Modifier une vidéo</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Titre :</label><br>
    <input type="text" name="titre" value="<?= htmlspecialchars($video['titre']) ?>" required><br><br>

    <label>Description :</label><br>
    <textarea name="description"><?= htmlspecialchars($video['description']) ?></textarea><br><br>

    <label>Lien de la vidéo :</label><br>
    <input type="url" name="lien_video" value="<?= htmlspecialchars($video['lien_video']) ?>" required><br><br>

    <label>Changer la miniature (optionnel) :</label><br>
    <input type="file" name="miniature" accept="image/*"><br><br>

    <button type="submit" name="submit">Enregistrer les modifications</button>
</form>
