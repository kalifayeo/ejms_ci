<?php
include '../includes/db.php';

// Ajout d'une brochure
if (isset($_POST['submit'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $fichier = $_FILES['fichier'];

    $targetDir = "uploads/brochures/";
    $fileName = basename($fichier["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($fichier["tmp_name"], $targetFilePath)) {
        $stmt = $pdo->prepare("INSERT INTO brochures (titre, description, fichier_pdf) VALUES (?, ?, ?)");
        $stmt->execute([$titre, $description, $fileName]);

        echo "<p style='color:green;'>✅ Brochure ajoutée avec succès.</p>";
    } else {
        echo "<p style='color:red;'>❌ Erreur lors de l'envoi du fichier.</p>";
    }
}

// Suppression d'une brochure
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];

    // Récupérer le nom du fichier
    $stmt = $pdo->prepare("SELECT fichier_pdf FROM brochures WHERE id = ?");
    $stmt->execute([$id]);
    $brochure = $stmt->fetch();

    if ($brochure) {
        // Supprimer le fichier du serveur
        $filePath = "uploads/brochures/" . $brochure['fichier_pdf'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Supprimer l'enregistrement en base
        $stmt = $pdo->prepare("DELETE FROM brochures WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: ajouter_brochure.php");
        exit;
    }
}
?>

<h2>Ajouter une brochure</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Titre :</label><br>
    <input type="text" name="titre" required><br><br>

    <label>Description :</label><br>
    <textarea name="description"></textarea><br><br>

    <label>Choisir le fichier PDF :</label><br>
    <input type="file" name="fichier" accept="application/pdf" required><br><br>

    <button type="submit" name="submit">Ajouter</button>
</form>

<hr>

<h2>Liste des brochures</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Description</th>
        <th>Fichier</th>
        <th>Actions</th>
    </tr>
    <?php
    $stmt = $pdo->query("SELECT * FROM brochures ORDER BY id DESC");
    while ($row = $stmt->fetch()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['titre']}</td>
                <td>{$row['description']}</td>
                <td><a href='uploads/brochures/{$row['fichier_pdf']}' target='_blank'>📄 Télécharger</a></td>
                <td>
                    <a href='modifier_brochure.php?id={$row['id']}'>✏️ Modifier</a> |
                    <a href='ajouter_brochure.php?supprimer={$row['id']}' onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer cette brochure ?')\">🗑️ Supprimer</a>
                </td>
            </tr>";
    }
    ?>
</table>
