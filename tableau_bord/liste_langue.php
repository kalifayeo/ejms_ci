<?php
require_once '../includes/db.php';

// Ajouter une nouvelle langue
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $code = $_POST['code'];
    $label = $_POST['label'];
    $is_default = isset($_POST['is_default']) ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO footer_languages (code, label, is_default, created_at, updated_at) 
                           VALUES (?, ?, ?, NOW(), NOW())");
    $stmt->execute([$code, $label, $is_default]);
    header("Location: liste_langue.php");
    exit;
}

// Supprimer une langue
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM footer_languages WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: liste_langue.php");
    exit;
}

// Lire toutes les langues
$stmt = $pdo->query("SELECT * FROM footer_languages ORDER BY id DESC");
$languages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Langues - Footer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Langues - Footer</h2>

    <form action="" method="post" class="card p-4 mb-5">
        <h4>Ajouter une Langue</h4>
        <div class="mb-3">
            <label>Code de la Langue :</label>
            <input type="text" name="code" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Libellé de la Langue :</label>
            <input type="text" name="label" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Langue par défaut :</label>
            <input type="checkbox" name="is_default" class="form-check-input">
            <label class="form-check-label">Cochez pour définir comme langue par défaut</label>
        </div>
        <button type="submit" name="add" class="btn btn-success">Ajouter</button>
    </form>

    <h4>Liste des Langues</h4>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Libellé</th>
                <th>Langue par défaut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($languages as $language): ?>
            <tr>
                <td><?= $language['id'] ?></td>
                <td><?= htmlspecialchars($language['code']) ?></td>
                <td><?= htmlspecialchars($language['label']) ?></td>
                <td><?= $language['is_default'] ? 'Oui' : 'Non' ?></td>
                <td>
                    <a href="modifier_langue.php?id=<?= $language['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="?delete=<?= $language['id'] ?>" onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm">Supprimer</a>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
</body>
</html>
