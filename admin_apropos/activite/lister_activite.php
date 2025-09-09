<?php
require_once '../../includes/db.php';

// Suppression
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $stmt = $pdo->prepare("DELETE FROM domaines_activite WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: lister_activite.php");
    exit;
}

// Récupération des domaines
$stmt = $pdo->query("SELECT * FROM domaines_activite ORDER BY id DESC");
$domaines = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Domaines d’Activité</title>
    <link rel="stylesheet" href="admin_style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        .actions a {
            margin-right: 10px;
        }
        .icone-img {
            width: 40px;
            height: auto;
        }
    </style>
</head>
<body>

<h1>Domaines d’Activité</h1>
<a href="modifier_activite.php" class="btn">➕ Ajouter un domaine</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Description</th>
            <th>Icône</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($domaines as $domaine): ?>
            <tr>
                <td><?= $domaine['id'] ?></td>
                <td><?= htmlspecialchars($domaine['titre']) ?></td>
                <td><?= htmlspecialchars($domaine['description']) ?></td>
                <td>
                    <?php if (!empty($domaine['icone'])): ?>
                        <img src="uploads/<?= htmlspecialchars($domaine['icone']) ?>" alt="Icône" class="icone-img">
                    <?php else: ?>
                        <em>Pas d'icône</em>
                    <?php endif; ?>
                </td>
                <td class="actions">
                    <a href="modifier_activite.php?id=<?= $domaine['id'] ?>">✏️ Modifier</a>
                    <a href="?supprimer=<?= $domaine['id'] ?>" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
