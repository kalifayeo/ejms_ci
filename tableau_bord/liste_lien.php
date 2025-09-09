<?php
require_once '../includes/db.php';

// Ajouter un lien
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO footer_links (label, url, type, position, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([
        $_POST['label'],
        $_POST['url'],
        $_POST['type'],
        $_POST['position']
    ]);
    header("Location: liste_lien.php");
    exit;
}

// Supprimer un lien
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM footer_links WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: liste_lien.php");
    exit;
}

// Récupérer tous les liens
$stmt = $pdo->query("SELECT * FROM footer_links ORDER BY type ASC, position ASC");
$links = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liens du footer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">🔗 Liens du footer</h2>

    <!-- Formulaire d'ajout -->
    <form method="post" class="card p-4 mb-4">
        <h5>Ajouter un lien</h5>
        <div class="mb-3">
            <label>Label :</label>
            <input type="text" name="label" class="form-control" required>
        </div>
        <div class="mb-3">
    <label>URL :</label>
    <input type="text" name="url" class="form-control" required placeholder="../services/application.php">
</div>

        <div class="mb-3">
            <label>Type :</label>
            <select name="type" class="form-select" required>
                <option value="service">Service</option>
                <option value="support">Support</option>
                <option value="legal">Legal</option>
                <option value="sitemap">Sitemap</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Position :</label>
            <input type="number" name="position" class="form-control" required>
        </div>
        <button type="submit" name="add" class="btn btn-success">Ajouter</button>
    </form>

    <!-- Liste -->
    <div class="card p-3">
        <h5>Liste des liens</h5>
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Label</th>
                    <th>URL</th>
                    <th>Type</th>
                    <th>Position</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($links as $link): ?>
                    <tr>
                        <td><?= htmlspecialchars($link['label']) ?></td>
                        <td><a href="<?= htmlspecialchars($link['url']) ?>" target="_blank"><?= htmlspecialchars($link['url']) ?></a></td>
                        <td><?= htmlspecialchars($link['type']) ?></td>
                        <td><?= $link['position'] ?></td>
                        <td>
                            <a href="modifier_lien_element.php?id=<?= $link['id'] ?>" class="btn btn-sm btn-primary">✏️ Modifier</a>
                            <a href="?delete=<?= $link['id'] ?>" onclick="return confirm('Supprimer ce lien ?');" class="btn btn-sm btn-danger">🗑️ Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($links) === 0): ?>
                    <tr><td colspan="5" class="text-center">Aucun lien enregistré.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
