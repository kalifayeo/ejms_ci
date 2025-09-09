<?php
// Connexion à la base de données (à adapter à ton projet)
require_once '../includes/db.php'; // suppose que ce fichier gère la connexion PDO

// Récupération
if (!isset($_GET['id'])) {
    header('Location: liste_slogan.php');
    exit;
}
$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM ejms_config WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    echo "Slogan introuvable.";
    exit;
}

// Modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slogan = $_POST['slogan'];
    $pdf = $_FILES['pdf'];

    $pdf_path = $data['pdf_url'];

    // Si un fichier est uploadé
    if ($pdf['size'] > 0 && $pdf['error'] === 0) {
        $target = 'uploads/' . basename($pdf['name']);
        move_uploaded_file($pdf['tmp_name'], $target);
        $pdf_path = $target;
    }

    $update = $pdo->prepare("UPDATE ejms_config SET slogan = ?, pdf_url = ? WHERE id = ?");
    $update->execute([$slogan, $pdf_path, $id]);

    header("Location: liste_slogan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le slogan</title>
</head>
<body>
    <h2>Modifier le slogan</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Slogan :</label><br>
        <textarea name="slogan" rows="4" cols="50"><?= htmlspecialchars($data['slogan']) ?></textarea><br><br>

        <label>Fichier PDF (laisser vide si inchangé) :</label><br>
        <input type="file" name="pdf"><br><br>

        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>
