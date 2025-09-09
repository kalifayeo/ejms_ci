<?php
require_once '../includes/db.php';

// Vérifier si l'ID est passé en paramètre
if (!isset($_GET['id'])) {
    header("Location: liste_reseaux.php");
    exit;
}

// Récupérer les informations du réseau social à modifier
$stmt = $pdo->prepare("SELECT * FROM footer_socials WHERE id = ?");
$stmt->execute([$_GET['id']]);
$social = $stmt->fetch();

if (!$social) {
    header("Location: liste_reseaux.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE footer_socials SET platform = ?, icon_class = ?, url = ? WHERE id = ?");
    $stmt->execute([
        $_POST['platform'],
        $_POST['icon_class'],
        $_POST['url'],
        $_GET['id']
    ]);
    header("Location: liste_reseaux.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le réseau social</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">🌐 Modifier le réseau social</h2>

    <form method="post" class="card p-4 mb-4">
        <h5>Modifier les informations du réseau social</h5>
        <div class="row">
            <div class="mb-3 col-md-4">
                <label>Plateforme :</label>
                <input type="text" name="platform" class="form-control" value="<?= htmlspecialchars($social['platform']) ?>" required>
            </div>
            <div class="mb-3 col-md-4">
                <label>Classe de l'icône :</label>
                <input type="text" name="icon_class" class="form-control" value="<?= htmlspecialchars($social['icon_class']) ?>" placeholder="ex: fab fa-facebook" required>
            </div>
            <div class="mb-3 col-md-4">
                <label>URL :</label>
                <input type="url" name="url" class="form-control" value="<?= htmlspecialchars($social['url']) ?>" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success">✅ Sauvegarder</button>
    </form>

    <a href="liste_reseaux.php" class="btn btn-secondary">Retour à la liste</a>
</div>
</body>
</html>
