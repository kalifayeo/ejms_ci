<?php
require_once '../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: liste_lien.php");
    exit;
}

$id = $_GET['id'];

// Récupérer le lien à modifier
$stmt = $pdo->prepare("SELECT * FROM footer_links WHERE id = ?");
$stmt->execute([$id]);
$link = $stmt->fetch();

if (!$link) {
    echo "Lien introuvable.";
    exit;
}

// Mettre à jour le lien
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE footer_links SET label = ?, url = ?, type = ?, position = ? WHERE id = ?");
    $stmt->execute([
        $_POST['label'],
        $_POST['url'],
        $_POST['type'],
        $_POST['position'],
        $id
    ]);
    header("Location: liste_lien.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un lien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">✏️ Modifier un lien</h2>

    <form method="post" class="card p-4">
        <div class="mb-3">
            <label>Label :</label>
            <input type="text" name="label" class="form-control" value="<?= htmlspecialchars($link['label']) ?>" required>
        </div>
        <div class="mb-3">
    <label>URL :</label>
    <input type="text" name="url" class="form-control" value="<?= htmlspecialchars($link['url']) ?>" required placeholder="../services/application.php">
</div>

        <div class="mb-3">
            <label>Type :</label>
            <select name="type" class="form-select" required>
                <option value="service" <?= $link['type'] === 'service' ? 'selected' : '' ?>>Service</option>
                <option value="support" <?= $link['type'] === 'support' ? 'selected' : '' ?>>Support</option>
                <option value="legal" <?= $link['type'] === 'legal' ? 'selected' : '' ?>>Legal</option>
                <option value="sitemap" <?= $link['type'] === 'sitemap' ? 'selected' : '' ?>>Sitemap</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Position :</label>
            <input type="number" name="position" class="form-control" value="<?= $link['position'] ?>" required>
        </div>

        <div class="d-flex justify-content-between">
            <a href="footer_links.php" class="btn btn-secondary">↩️ Retour</a>
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        </div>
    </form>
</div>
</body>
</html>
