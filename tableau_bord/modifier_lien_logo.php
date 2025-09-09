<?php
require_once '../includes/db.php';

// Récupérer l'ID
if (!isset($_GET['id'])) {
    header("Location: footer_company.php");
    exit;
}

$id = $_GET['id'];

// Récupérer les données existantes
$stmt = $pdo->prepare("SELECT * FROM footer_company_info WHERE id = ?");
$stmt->execute([$id]);
$company = $stmt->fetch();

if (!$company) {
    echo "Entrée non trouvée.";
    exit;
}

// Traitement de la modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = $_POST['description'];
    $copyright = $_POST['copyright'];

    // Gestion du logo
    $logo_url = $company['logo_url'];
    if (!empty($_FILES['logo']['name'])) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES["logo"]["name"]);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["logo"]["tmp_name"], $targetFile)) {
            $logo_url = "uploads/" . $fileName;
        }
    }

    $stmt = $pdo->prepare("UPDATE footer_company_info SET logo_url = ?, description = ?, copyright = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$logo_url, $description, $copyright, $id]);

    header("Location: lien_logo.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la société</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2>Modifier l'information de la société</h2>

    <form action="" method="post" enctype="multipart/form-data" class="card p-4 mt-4">
        <div class="mb-3">
            <label>Logo actuel :</label><br>
            <img src="../<?= $company['logo_url'] ?>" width="120">
        </div>
        <div class="mb-3">
            <label>Changer le logo :</label>
            <input type="file" name="logo" class="form-control">
        </div>
        <div class="mb-3">
            <label>Description :</label>
            <textarea name="description" class="form-control" required><?= htmlspecialchars($company['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Copyright :</label>
            <input type="text" name="copyright" class="form-control" value="<?= htmlspecialchars($company['copyright']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="lien_logo.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>
