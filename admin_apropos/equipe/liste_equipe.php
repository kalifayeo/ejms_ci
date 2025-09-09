<?php
require_once '../../includes/db.php';

// Récupération des membres de l’équipe
$stmt = $pdo->query("SELECT * FROM equipe ORDER BY id DESC");
$equipe = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Suppression
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);

    // On récupère d'abord la photo pour la supprimer du dossier
    $stmt = $pdo->prepare("SELECT photo FROM equipe WHERE id = ?");
    $stmt->execute([$id]);
    $membre = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($membre && !empty($membre['photo']) && file_exists("uploads/" . $membre['photo'])) {
        unlink("uploads/" . $membre['photo']);
    }

    // Suppression dans la base
    $stmt = $pdo->prepare("DELETE FROM equipe WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: liste_equipe.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste de l’équipe</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <h1>👥 Membres de l’équipe</h1>

    <a href="modifier_equipe.php" class="btn">➕ Ajouter un membre</a>

    <table>
        <thead>
            <tr>
                <th>Photo</th>
                <th>Nom</th>
                <th>Poste</th>
                <th>Bio</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($equipe as $membre): ?>
            <tr>
                <td>
                    <?php if (!empty($membre['photo'])): ?>
                        <img src="uploads/<?= htmlspecialchars($membre['photo']) ?>" width="60" height="60" style="object-fit: cover;">
                    <?php else: ?>
                        <span>—</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($membre['nom']) ?></td>
                <td><?= htmlspecialchars($membre['poste']) ?></td>
                <td><?= nl2br(htmlspecialchars($membre['bio'])) ?></td>
                <td>
                    <a href="modifier_equipe.php?id=<?= $membre['id'] ?>">✏️ Modifier</a> |
                    <a href="liste_equipe.php?supprimer=<?= $membre['id'] ?>" onclick="return confirm('Supprimer ce membre ?')">🗑 Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
