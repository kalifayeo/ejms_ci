<?php
require_once '../includes/db.php';

// Ajouter un nouveau réseau social
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO footer_socials (platform, icon_class, url, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([
        $_POST['platform'],
        $_POST['icon_class'],
        $_POST['url']
    ]);
    header("Location: liste_reseaux.php");
    exit;
}

// Supprimer un réseau social
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM footer_socials WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: liste_reseaux.php");
    exit;
}

// Liste des réseaux sociaux
$stmt = $pdo->query("SELECT * FROM footer_socials ORDER BY id DESC");
$socials = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réseaux sociaux</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">🌐 Réseaux sociaux</h2>

    <form method="post" class="card p-4 mb-4">
        <h5>Ajouter un réseau social</h5>
        <div class="row">
            <div class="mb-3 col-md-4">
                <label>Plateforme :</label>
                <input type="text" name="platform" class="form-control" required>
            </div>
            <div class="mb-3 col-md-4">
                <label>Classe de l'icône :</label>
                <input type="text" name="icon_class" class="form-control" placeholder="ex: fab fa-facebook" required>
            </div>
            <div class="mb-3 col-md-4">
                <label>URL :</label>
                <input type="url" name="url" class="form-control" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success">➕ Ajouter</button>
    </form>

    <h5 class="mb-3">Liste des réseaux sociaux</h5>
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>ID</th>
                <th>Plateforme</th>
                <th>Icône</th>
                <th>URL</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($socials as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= htmlspecialchars($s['platform']) ?></td>
                <td><i class="<?= $s['icon_class'] ?>"></i> <?= $s['icon_class'] ?></td>
                <td><a href="<?= $s['url'] ?>" target="_blank"><?= $s['url'] ?></a></td>
                <td>
                    <a href="modifier_liste_reseaux.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-warning">✏️ Modifier</a>
                    <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Supprimer ce réseau ?')" class="btn btn-sm btn-danger">🗑️ Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
