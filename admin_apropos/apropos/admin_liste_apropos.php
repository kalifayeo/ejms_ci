<?php
require_once '../../includes/db.php';

// Suppression si besoin
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // On récupère d'abord les images pour les supprimer du serveur
    $stmt = $pdo->prepare("SELECT logo, image_presentation FROM a_propos WHERE id = ?");
    $stmt->execute([$id]);
    $apropos = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($apropos) {
        if (!empty($apropos['logo']) && file_exists('uploads/' . $apropos['logo'])) {
            unlink('uploads/' . $apropos['logo']);
        }
        if (!empty($apropos['image_presentation']) && file_exists('uploads/' . $apropos['image_presentation'])) {
            unlink('uploads/' . $apropos['image_presentation']);
        }

        $stmt = $pdo->prepare("DELETE FROM a_propos WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: admin_liste_apropos.php");
    exit;
}

// Récupération des données
$stmt = $pdo->query("SELECT * FROM a_propos");
$liste_apropos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste À Propos</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<h1>📘 Gestion de la page À Propos</h1>
<a href="admin_modifier_apropos.php" class="btn">➕ Ajouter un contenu</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom de l'entreprise</th>
            <th>Slogan</th>
            <th>Présentation</th>
            <th>Logo</th>
            <th>Date de création</th>
            <th>Vision</th>
            <th>Mission</th>
            <th>Valeurs</th>
            <th>Image Présentation</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($liste_apropos as $item): ?>
            <tr>
                <td><?= $item['id'] ?></td>
                <td><?= htmlspecialchars($item['nom_entreprise']) ?></td>
                <td><?= nl2br(htmlspecialchars($item['slogan'])) ?></td>
                <td><?= nl2br(htmlspecialchars($item['presentation'])) ?></td>
                <td>
                    <?php if (!empty($item['logo'])): ?>
                        <img src="uploads/<?= $item['logo'] ?>" width="60">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($item['date_creation']) ?></td>
                <td><?= nl2br(htmlspecialchars($item['vision'])) ?></td>
                <td><?= nl2br(htmlspecialchars($item['mission'])) ?></td>
                <td><?= nl2br(htmlspecialchars($item['valeurs'])) ?></td>
                <td>
                    <?php if (!empty($item['image_presentation'])): ?>
                        <img src="uploads/<?= $item['image_presentation'] ?>" width="60">
                    <?php endif; ?>
                </td>
                <td>
                    <a href="admin_modifier_apropos.php?id=<?= $item['id'] ?>">✏️ Modifier</a> |
                    <a href="admin_liste_apropos.php?delete=<?= $item['id'] ?>" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
