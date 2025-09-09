<?php
include '../includes/db.php'; // Connexion avec PDO

// 🔥 Suppression directe d'une photo
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $pdo->prepare("SELECT fichier FROM photos WHERE id = ?");
    $stmt->execute([$id]);
    $photo = $stmt->fetch();

    if ($photo) {
        $filePath = 'uploads/photos/' . $photo['fichier'];
        if (file_exists($filePath)) {
            unlink($filePath); // Supprime le fichier
        }

        $stmt = $pdo->prepare("DELETE FROM photos WHERE id = ?");
        $stmt->execute([$id]);

        echo "<p style='color:green;'>✅ Photo supprimée avec succès.</p>";
        header("refresh:2; url=ajouter_photo.php"); // Redirection automatique après 2 sec
        exit;
    } else {
        echo "<p style='color:red;'>❌ Photo introuvable.</p>";
    }
}

// 🟢 Ajout de photo
if (isset($_POST['submit'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $fichier = $_FILES['fichier'];

    $targetDir = "uploads/photos/";
    $fileName = basename($fichier["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($fichier["tmp_name"], $targetFilePath)) {
        $stmt = $pdo->prepare("INSERT INTO photos (titre, description, fichier) VALUES (?, ?, ?)");
        $stmt->execute([$titre, $description, $fileName]);
        echo "<p style='color:green;'>✅ Photo ajoutée avec succès.</p>";
    } else {
        echo "<p style='color:red;'>❌ Erreur lors du téléchargement de la photo.</p>";
    }
}

// 📸 Récupération de toutes les photos
$stmt = $pdo->query("SELECT * FROM photos ORDER BY id DESC");
$photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>➕ Ajouter une photo</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Titre :</label><br>
    <input type="text" name="titre" required><br><br>

    <label>Description :</label><br>
    <textarea name="description"></textarea><br><br>

    <label>Choisir la photo :</label><br>
    <input type="file" name="fichier" accept="image/*" required><br><br>

    <button type="submit" name="submit">Ajouter</button>
</form>

<hr>

<h2>📸 Liste des photos</h2>
<?php if (count($photos) > 0): ?>
    <ul>
        <?php foreach ($photos as $photo): ?>
            <li>
                <strong><?= htmlspecialchars($photo['titre']) ?></strong><br>
                <?= nl2br(htmlspecialchars($photo['description'])) ?><br>
                <img src="uploads/photos/<?= htmlspecialchars($photo['fichier']) ?>" alt="" width="150"><br>
                <a href="modifier_photo.php?id=<?= $photo['id'] ?>">✏️ Modifier</a> |
                <a href="?delete=<?= $photo['id'] ?>" onclick="return confirm('❗ Supprimer cette photo ?')">🗑️ Supprimer</a>
            </li>
            <hr>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucune photo enregistrée.</p>
<?php endif; ?>
