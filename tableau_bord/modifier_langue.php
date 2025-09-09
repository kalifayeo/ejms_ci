<?php
require_once '../includes/db.php';

// Vérifier si l'ID de la langue est passé en paramètre
if (!isset($_GET['id'])) {
    echo "ID de langue manquant.";
    exit;
}

$id = $_GET['id'];

// Récupérer la langue existante
$stmt = $pdo->prepare("SELECT * FROM footer_languages WHERE id = ?");
$stmt->execute([$id]);
$language = $stmt->fetch();

if (!$language) {
    echo "Langue non trouvée.";
    exit;
}

// Mettre à jour les informations de la langue
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE footer_languages SET code = ?, label = ?, is_default = ? WHERE id = ?");
    $stmt->execute([$_POST['code'], $_POST['label'], $_POST['is_default'] ? 1 : 0, $id]);
    header("Location: liste_langue.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la langue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">✏️ Modifier la langue</h2>

    <form method="post" class="card p-4 mb-4">
        <h5>Mettre à jour les informations de la langue</h5>
        <div class="mb-3">
            <label for="code">Code de la langue (ex : fr, en, es) :</label>
            <input type="text" name="code" class="form-control" value="<?= htmlspecialchars($language['code']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="label">Nom de la langue (ex : Français, Anglais) :</label>
            <input type="text" name="label" class="form-control" value="<?= htmlspecialchars($language['label']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="is_default">Langue par défaut :</label>
            <input type="checkbox" name="is_default" value="1" <?= $language['is_default'] ? 'checked' : '' ?>>
        </div>
        <button type="submit" class="btn btn-success">✅ Sauvegarder</button>
    </form>

    <a href="liste_langue.php" class="btn btn-secondary">Retour à la liste</a>
</div>
</body>
</html>
