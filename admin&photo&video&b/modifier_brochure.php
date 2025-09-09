<?php
include '../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: ajouter_brochure.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM brochures WHERE id = ?");
$stmt->execute([$id]);
$brochure = $stmt->fetch();

if (!$brochure) {
    echo "Brochure introuvable.";
    exit;
}

if (isset($_POST['update'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $fichier = $_FILES['fichier'];

    $fileName = $brochure['fichier_pdf'];

    if (!empty($fichier['name'])) {
        $targetDir = "uploads/brochures/";
        $fileName = basename($fichier["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($fichier["tmp_name"], $targetFilePath)) {
            // Supprimer l'ancien fichier si différent
            $oldFile = $targetDir . $brochure['fichier_pdf'];
            if ($brochure['fichier_pdf'] != $fileName && file_exists($oldFile)) {
                unlink($oldFile);
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE brochures SET titre = ?, description = ?, fichier_pdf = ? WHERE id = ?");
    $stmt->execute([$titre, $description, $fileName, $id]);

    header("Location: ajouter_brochure.php");
    exit;
}
?>

<h2>Modifier la brochure</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Titre :</label><br>
    <input type="text" name="titre" value="<?= htmlspecialchars($brochure['titre']) ?>" required><br><br>

    <label>Description :</label><br>
    <textarea name="description"><?= htmlspecialchars($brochure['description']) ?></textarea><br><br>

    <label>Remplacer le fichier PDF (facultatif) :</label><br>
    <input type="file" name="fichier" accept="application/pdf"><br><br>

    <button type="submit" name="update">Modifier</button>
</form>
