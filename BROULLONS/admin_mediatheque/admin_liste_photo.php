<?php
require_once '../includes/db.php';

// Suppression si un ID est passé en GET
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer'])) {
    $id = (int) $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM photos WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_liste_photo.php");
    exit;
}

// Récupération des photos
$stmt = $pdo->query("SELECT * FROM photos ORDER BY date_ajout DESC");
$photos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des photos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 20px;
        }
        h1 {
            color: #333;
        }
        .top-link {
            margin-bottom: 20px;
            display: inline-block;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        img {
            max-height: 60px;
            border-radius: 4px;
        }
        .actions a {
            margin-right: 8px;
            color: #007BFF;
            text-decoration: none;
        }
        .actions a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h1>Liste des photos</h1>

<a href="admin_modifier_photo.php" class="top-link">➕ Ajouter une nouvelle image</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Titre</th>
            <th>Description</th>
            <th>Alt Text</th>
            <th>Type</th>
            <th>Section</th>
            <th>ID Réf.</th>
            <th>Date d'ajout</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($photos as $photo): ?>
            <tr>
                <td><?= htmlspecialchars($photo['id']) ?></td>
                <td><img src="uploads/photos/<?= htmlspecialchars($photo['fichier']) ?>" alt="<?= htmlspecialchars($photo['alt_text']) ?>"></td>
                <td><?= htmlspecialchars($photo['titre']) ?></td>
                <td><?= htmlspecialchars($photo['description']) ?></td>
                <td><?= htmlspecialchars($photo['alt_text']) ?></td>
                <td><?= htmlspecialchars($photo['type']) ?></td>
                <td><?= htmlspecialchars($photo['section_associee']) ?></td>
                <td><?= htmlspecialchars($photo['id_reference']) ?></td>
                <td><?= htmlspecialchars($photo['date_ajout']) ?></td>
                <td class="actions">
                    <a href="admin_modifier_photo.php?id=<?= $photo['id'] ?>">Modifier</a>
                    <a href="admin_liste_photo.php?supprimer=<?= $photo['id'] ?>" onclick="return confirm('Supprimer cette photo ?')">🗑 Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
