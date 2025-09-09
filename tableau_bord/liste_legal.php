<?php
require_once '../includes/db.php';

// Ajouter une nouvelle ligne
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $legal_mentions = $_POST['legal_mentions'];
    $privacy_policy = $_POST['privacy_policy'];
    $company_name = $_POST['company_name'];
    $registration_number = $_POST['registration_number'];
    $nif = $_POST['nif'];

    $stmt = $pdo->prepare("INSERT INTO footer_legal (legal_mentions, privacy_policy, company_name, registration_number, nif, created_at, updated_at) 
                           VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->execute([$legal_mentions, $privacy_policy, $company_name, $registration_number, $nif]);
    header("Location: liste_legal.php");
    exit;
}

// Supprimer une ligne
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM footer_legal WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: liste_legal.php");
    exit;
}

// Lire toutes les données
$stmt = $pdo->query("SELECT * FROM footer_legal ORDER BY id DESC");
$legals = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Mentions Légales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Mentions Légales - Footer</h2>

    <form action="" method="post" class="card p-4 mb-5">
        <h4>Ajouter une Mention Légale</h4>
        <div class="mb-3">
            <label>Mentions Légales :</label>
            <textarea name="legal_mentions" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Politique de Confidentialité :</label>
            <textarea name="privacy_policy" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Nom de la société :</label>
            <input type="text" name="company_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Numéro d'enregistrement :</label>
            <input type="text" name="registration_number" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>NIF :</label>
            <input type="text" name="nif" class="form-control" required>
        </div>
        <button type="submit" name="add" class="btn btn-success">Ajouter</button>
    </form>

    <h4>Liste des Mentions Légales</h4>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Mentions Légales</th>
                <th>Politique de Confidentialité</th>
                <th>Société</th>
                <th>Numéro d'Enregistrement</th>
                <th>NIF</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($legals as $legal): ?>
            <tr>
                <td><?= $legal['id'] ?></td>
                <td><?= htmlspecialchars($legal['legal_mentions']) ?></td>
                <td><?= htmlspecialchars($legal['privacy_policy']) ?></td>
                <td><?= htmlspecialchars($legal['company_name']) ?></td>
                <td><?= htmlspecialchars($legal['registration_number']) ?></td>
                <td><?= htmlspecialchars($legal['nif']) ?></td>
                <td>
                    <a href="modifier_legal.php?id=<?= $legal['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="?delete=<?= $legal['id'] ?>" onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm">Supprimer</a>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
</body>
</html>
