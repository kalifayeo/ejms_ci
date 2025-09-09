<?php
require '../includes/db.php';

// Requête pour récupérer toutes les informations des inscriptions avec le titre de la formation
$sql = "SELECT 
            i.id, 
            i.nom_complet, 
            i.email, 
            i.telephone, 
            i.niveau_etude, 
            i.profession, 
            i.commentaire, 
            i.date_inscription, 
            f.titre AS formation
        FROM inscriptions i
        JOIN catalogue_formations f ON i.formation_id = f.id
        ORDER BY i.date_inscription DESC";

$stmt = $pdo->query($sql);
$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des inscriptions complètes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f4f4f4;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

<h2>Liste complète des inscriptions aux formations</h2>

<table>
    <thead>
        <tr>
            <th>Nom complet</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Niveau d’étude</th>
            <th>Profession</th>
            <th>Commentaire</th>
            <th>Formation</th>
            <th>Date d'inscription</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($inscriptions) > 0): ?>
            <?php foreach ($inscriptions as $inscription): ?>
                <tr>
                    <td><?= htmlspecialchars($inscription['nom_complet']) ?></td>
                    <td><?= htmlspecialchars($inscription['email']) ?></td>
                    <td><?= htmlspecialchars($inscription['telephone']) ?></td>
                    <td><?= htmlspecialchars($inscription['niveau_etude']) ?></td>
                    <td><?= htmlspecialchars($inscription['profession']) ?></td>
                    <td><?= nl2br(htmlspecialchars($inscription['commentaire'])) ?></td>
                    <td><?= htmlspecialchars($inscription['formation']) ?></td>
                    <td><?= htmlspecialchars($inscription['date_inscription']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" style="text-align: center;">Aucune inscription enregistrée pour le moment.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
