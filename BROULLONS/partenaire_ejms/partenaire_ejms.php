<?php
// Connexion à la base de données
require_once '../includes/db.php'; // Assurez-vous que ce fichier contient votre $pdo

// Traitement de la suppression
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer'])) {
    $id = (int) $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM partenaires WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: partenaire_ejms.php");
    exit;
}

// Récupération des partenaires
$stmt = $pdo->query("SELECT * FROM partenaires ORDER BY date_ajout DESC");
$partenaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Partenaires</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: center;
        }
        a {
            text-decoration: none;
            color: #007BFF;
        }
        .actions a {
            margin: 0 5px;
        }
        .ajouter {
            margin-bottom: 15px;
            display: inline-block;
            padding: 10px 15px;
            background-color: green;
            color: white;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <h1>Liste des partenaires</h1>

    <a class="ajouter" href="admin_modifier_partenaire.php">Ajouter un partenaire</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Logo</th>
                <th>Lien du site</th>
                <th>Date d'ajout</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($partenaires) > 0): ?>
                <?php foreach ($partenaires as $partenaire): ?>
                    <tr>
                        <td><?= htmlspecialchars($partenaire['id']) ?></td>
                        <td><?= htmlspecialchars($partenaire['nom']) ?></td>
                        <td>
                            <?php if (!empty($partenaire['logo'])): ?>
                                <img src="partenaires/<?= htmlspecialchars($partenaire['logo']) ?>" alt="Logo" style="height: 40px;">
                            <?php else: ?>
                                Aucun
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= htmlspecialchars($partenaire['lien_site']) ?>" target="_blank">
                                Visiter
                            </a>
                        </td>
                        <td><?= htmlspecialchars($partenaire['date_ajout']) ?></td>
                        <td class="actions">
                            <a href="admin_modifier_partenaire.php?id=<?= $partenaire['id'] ?>">Modifier</a>
                            |
                            <a href="partenaire_ejms.php?supprimer=<?= $partenaire['id'] ?>" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">Aucun partenaire trouvé.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
