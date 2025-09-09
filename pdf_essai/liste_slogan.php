<?php
// Connexion à la base de données (à adapter à ton projet)
require_once '../includes/db.php'; // suppose que ce fichier gère la connexion PDO

// Supprimer un slogan
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM ejms_config WHERE id = ?")->execute([$id]);
    header("Location: liste_slogan.php");
    exit;
}

// Récupération des slogans
$slogans = $pdo->query("SELECT * FROM ejms_config")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des slogans</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 40px auto;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
        a.button {
            padding: 6px 12px;
            text-decoration: none;
            background-color: #008CBA;
            color: white;
            border-radius: 4px;
        }
        a.delete {
            background-color: #e74c3c;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Gestion des slogans EJMS</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Slogan</th>
            <th>Fichier PDF</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($slogans as $slogan): ?>
            <tr>
                <td><?= $slogan['id'] ?></td>
                <td><?= htmlspecialchars($slogan['slogan']) ?></td>
                <td><a href="<?= htmlspecialchars($slogan['pdf_url']) ?>" target="_blank">Voir PDF</a></td>
                <td>
                    <a class="button" href="modifier_slogan.php?id=<?= $slogan['id'] ?>">Modifier</a>
                    <a class="button delete" href="liste_slogan.php?delete=<?= $slogan['id'] ?>" onclick="return confirm('Supprimer ce slogan ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
