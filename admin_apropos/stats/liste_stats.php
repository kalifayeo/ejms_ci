<?php
require_once '../../includes/db.php';

// Suppression si demandée
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM stats_apropos WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: liste_stats.php");
    exit;
}

// Récupération des statistiques
$stats = $pdo->query("SELECT * FROM stats_apropos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Statistiques</title>
    <link rel="stylesheet" href="admin_style.css">
    <!-- Ajouter la bibliothèque FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

    <h1>📊 Liste des Statistiques</h1>
    <a href="modifier_stats.php" class="btn">➕ Ajouter une statistique</a><br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Valeur</th>
            <th>Icône</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($stats as $stat): ?>
            <tr>
                <td><?= $stat['id'] ?></td>
                <td><?= htmlspecialchars($stat['titre']) ?></td>
                <td><?= $stat['valeur'] ?></td>
                <td>
                    <!-- Affichage de l'icône en utilisant la classe CSS récupérée depuis la base de données -->
                    <i class="<?= htmlspecialchars($stat['icone']) ?>"></i> <?= htmlspecialchars($stat['icone']) ?>
                </td>
                <td>
                    <a href="modifier_stats.php?id=<?= $stat['id'] ?>">✏️ Modifier</a> |
                    <a href="liste_stats.php?delete=<?= $stat['id'] ?>" onclick="return confirm('Supprimer cette statistique ?')">🗑️ Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
