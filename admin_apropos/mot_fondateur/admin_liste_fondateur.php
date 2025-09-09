<?php
require_once '../../includes/db.php';

// Suppression si besoin
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM mot_fondateur WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_liste_fondateur.php");
    exit;
}

// Récupération des données
$stmt = $pdo->query("SELECT * FROM mot_fondateur");
$fondateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des mots du fondateur</title>
    <link rel="stylesheet" href="admin_style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: auto;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        a.btn {
            padding: 6px 12px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            margin: 2px;
            border-radius: 4px;
        }
        a.btn-danger {
            background-color: #dc3545;
        }
    </style>
</head>
<body>

    <h1>Liste des mots du fondateur</h1>
    <a href="admin_modifier_fondateur.php" class="btn">Ajouter un mot</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Fonction</th>
                <th>Message</th>
                <th>Photo</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($fondateurs as $fondateur): ?>
                <tr>
                    <td><?= $fondateur['id'] ?></td>
                    <td><?= htmlspecialchars($fondateur['nom']) ?></td>
                    <td><?= htmlspecialchars($fondateur['fonction']) ?></td>
                    <td><?= nl2br(htmlspecialchars(substr($fondateur['message'], 0, 100))) ?>...</td>
                    <td>
                        <?php if (!empty($fondateur['photo'])): ?>
                            <img src="uploads/<?= $fondateur['photo'] ?>" height="50">
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="admin_modifier_fondateur.php?id=<?= $fondateur['id'] ?>" class="btn">Modifier</a>
                        <a href="admin_liste_fondateur.php?delete=<?= $fondateur['id'] ?>" class="btn btn-danger" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
