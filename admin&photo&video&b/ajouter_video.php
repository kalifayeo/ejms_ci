<?php
include '../includes/db.php';

// 🔁 Suppression directe via URL
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer'])) {
    $id = $_GET['supprimer'];

    // Récupère l'ancienne miniature
    $stmt = $pdo->prepare("SELECT miniature FROM videos WHERE id = ?");
    $stmt->execute([$id]);
    $video = $stmt->fetch();

    if ($video) {
        $miniPath = 'uploads/videos/' . $video['miniature'];
        if (!empty($video['miniature']) && file_exists($miniPath)) {
            unlink($miniPath); // Supprime la miniature
        }

        // Supprime la vidéo en BDD
        $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
        $stmt->execute([$id]);

        echo "<p style='color:green;'>✅ Vidéo supprimée avec succès. Redirection...</p>";
        header("refresh:2; url=ajouter_video.php");
        exit;
    } else {
        echo "<p style='color:red;'>❌ Vidéo introuvable.</p>";
    }
}

// ➕ Traitement de l'ajout
if (isset($_POST['submit'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $lien_video = $_POST['lien_video'];
    $miniature = $_FILES['miniature'];

    $fileName = null;

    if (!empty($miniature['name'])) {
        $targetDir = "uploads/videos/";
        $fileName = basename($miniature["name"]);
        $targetFilePath = $targetDir . $fileName;
        move_uploaded_file($miniature["tmp_name"], $targetFilePath);
    }

    $stmt = $pdo->prepare("INSERT INTO videos (titre, description, lien_video, miniature) VALUES (?, ?, ?, ?)");
    $stmt->execute([$titre, $description, $lien_video, $fileName]);

    echo "<p style='color:green;'>✅ Vidéo ajoutée avec succès. Redirection...</p>";
    header("refresh:2; url=videos.php");
    exit;
}

// 📥 Récupération des vidéos
$stmt = $pdo->query("SELECT * FROM videos ORDER BY id DESC");
$videos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>➕ Ajouter une vidéo</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Titre :</label><br>
    <input type="text" name="titre" required><br><br>

    <label>Description :</label><br>
    <textarea name="description"></textarea><br><br>

    <label>Lien de la vidéo :</label><br>
    <input type="url" name="lien_video" required><br><br>

    <label>Miniature (facultatif) :</label><br>
    <input type="file" name="miniature" accept="image/*"><br><br>

    <button type="submit" name="submit">Ajouter</button>
</form>

<hr>

<h2>📼 Liste des vidéos</h2>
<?php if (count($videos) > 0): ?>
    <ul>
        <?php foreach ($videos as $video): ?>
            <li>
                <strong><?= htmlspecialchars($video['titre']) ?></strong><br>
                <?= nl2br(htmlspecialchars($video['description'])) ?><br>
                <a href="<?= htmlspecialchars($video['lien_video']) ?>" target="_blank">🔗 Lien vers la vidéo</a><br>
                <?php if (!empty($video['miniature'])): ?>
                    <img src="uploads/videos/<?= htmlspecialchars($video['miniature']) ?>" alt="miniature" width="150"><br>
                <?php endif; ?>
                <a href="modifier_video.php?id=<?= $video['id'] ?>">✏️ Modifier</a> | 
                <a href="ajouter_video.php?supprimer=<?= $video['id'] ?>" onclick="return confirm('Supprimer cette vidéo ?')">🗑️ Supprimer</a>
            </li>
            <hr>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucune vidéo enregistrée.</p>
<?php endif; ?>
