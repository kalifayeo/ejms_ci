<?php
include '../includes/db.php';

// 🔁 Suppression directe via URL
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer'])) {
    $id = $_GET['supprimer'];

    $stmt = $pdo->prepare("SELECT miniature FROM videos WHERE id = ?");
    $stmt->execute([$id]);
    $video = $stmt->fetch();

    if ($video) {
        $miniPath = 'uploads/videos/' . $video['miniature'];
        if (!empty($video['miniature']) && file_exists($miniPath)) {
            unlink($miniPath);
        }

        $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
        $stmt->execute([$id]);

        echo "<p style='color:green; font-weight:bold;'>✅ Vidéo supprimée avec succès. Redirection...</p>";
        header("refresh:2; url=admin.php?page=videos");
        exit;
    } else {
        echo "<p style='color:red; font-weight:bold;'>❌ Vidéo introuvable.</p>";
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

    echo "<p style='color:green; font-weight:bold;'>✅ Vidéo ajoutée avec succès. Redirection...</p>";
    header("refresh:2; url=admin.php?page=videos");
    exit;
}

$stmt = $pdo->query("SELECT * FROM videos ORDER BY id DESC");
$videos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 style="font-size: 1.6rem; color: #ef6c00; margin-top: 40px; margin-bottom: 20px;">➕ Ajouter une vidéo</h2>
<form method="POST" enctype="multipart/form-data" style="background-color:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); max-width:600px; margin:0 auto 40px;">
    <label for="titre" style="font-weight:600; display:block; margin-bottom:6px;">Titre :</label>
    <input type="text" name="titre" id="titre" required style="width:100%; padding:10px; border:2px solid #ddd; border-radius:8px; margin-bottom:20px;">

    <label for="description" style="font-weight:600; display:block; margin-bottom:6px;">Description :</label>
    <textarea name="description" id="description" rows="4" style="width:100%; padding:10px; border:2px solid #ddd; border-radius:8px; margin-bottom:20px;"></textarea>

    <label for="lien_video" style="font-weight:600; display:block; margin-bottom:6px;">Lien de la vidéo :</label>
    <input type="url" name="lien_video" id="lien_video" required style="width:100%; padding:10px; border:2px solid #ddd; border-radius:8px; margin-bottom:20px;">

    <label for="miniature" style="font-weight:600; display:block; margin-bottom:6px;">Miniature (facultatif) :</label>
    <input type="file" name="miniature" id="miniature" accept="image/*" style="width:100%; padding:10px; border:2px solid #ddd; border-radius:8px; margin-bottom:20px;">

    <button type="submit" name="submit" style="background-color:#43a047; color:#fff; padding:10px 20px; border:none; border-radius:8px; font-weight:600; cursor:pointer;">Ajouter</button>
</form>

<h2 style="font-size: 1.6rem; color: #ef6c00; margin-top: 40px; margin-bottom: 20px;">📼 Liste des vidéos</h2>
<div class="video-list" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:20px;">
    <?php if (count($videos) > 0): ?>
        <?php foreach ($videos as $video): ?>
            <div class="video-card" style="background-color:#fff; border-left:6px solid #f57c00; border-radius:12px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.08); transition: transform 0.2s ease;">
                <h3 style="margin-top:0; font-size:1.2rem; color:#ef6c00;"><?= htmlspecialchars($video['titre']) ?></h3>
                <p style="font-size:0.95rem; margin:8px 0;"><?= nl2br(htmlspecialchars($video['description'])) ?></p>
                <p><a href="<?= htmlspecialchars($video['lien_video']) ?>" target="_blank" style="text-decoration:none; font-weight:600;">🔗 Voir la vidéo</a></p>
                <?php if (!empty($video['miniature'])): ?>
                    <img src="uploads/videos/<?= htmlspecialchars($video['miniature']) ?>" alt="Miniature" style="max-width:100%; height:auto; border-radius:8px; margin-top:10px;">
                <?php endif; ?>
                <p style="margin-top:10px;">
                    <a class="edit-link" href="modifier_video.php?id=<?= $video['id'] ?>" style="color:#ef6c00; text-decoration:none; font-weight:600; margin-right:16px;">✏️ Modifier</a>
                    <a class="delete-link" href="?supprimer=<?= $video['id'] ?>" style="color:#d32f2f; text-decoration:none; font-weight:600;" onclick="return confirm('Supprimer cette vidéo ?')">🗑️ Supprimer</a>
                </p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center;">Aucune vidéo enregistrée.</p>
    <?php endif; ?>
</div>
