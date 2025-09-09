<?php
require_once '../includes/db.php'; // Connexion à la base de données

// Suppression d'une réalisation
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM nos_realisation WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin_liste_realisation.php');
    exit();
}

// Récupération de toutes les réalisations
$stmt = $pdo->prepare("SELECT * FROM nos_realisation ORDER BY ordre_affichage ASC, created_at DESC");
$stmt->execute();
$realisations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Réalisations</title>
    <link rel="stylesheet" href="style_admin.css">
</head>
<body>
    <h1>🛠️ Gestion des Réalisations</h1>
    <a href="admin_modification_realisation.php" class="btn-ajouter">➕ Ajouter une Réalisation</a>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Description</th>
                <th>Catégorie</th>
                <th>Client</th>
                <th>Image couverture</th>
                <th>Galerie images</th>
                <th>Technologies utilisées</th>
                <th>Vidéo présentation</th>
                <th>Lien projet</th>
                <th>Témoignage client</th>
                <th>Statistiques</th>
                <th>Tags</th>
                <th>PDF</th>
                <th>Status</th>
                <th>Ordre</th>
                <th>Créé le</th>
                <th>Mis à jour</th>
                <th>Icône</th>
                <th>Date création</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($realisations as $real): ?>
            <tr>
                <td><?= $real['id'] ?></td>
                <td><?= htmlspecialchars($real['titre']) ?></td>
                <td><?= nl2br(htmlspecialchars($real['description'])) ?></td>
                <td><?= htmlspecialchars($real['categorie']) ?></td>
                <td><?= htmlspecialchars($real['client']) ?></td>
                <td>
                    <?php if ($real['image_couverture']): ?>
                        <img src="<?= htmlspecialchars($real['image_couverture']) ?>" alt="Image" width="80">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($real['galerie_images']) ?></td>
                <td><?= htmlspecialchars($real['technologies_utilisees']) ?></td>
                <td>
                    <?php if ($real['video_presentation']): ?>
                        <a href="<?= htmlspecialchars($real['video_presentation']) ?>" target="_blank">▶️ Voir</a>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($real['lien_projet']): ?>
                        <a href="<?= htmlspecialchars($real['lien_projet']) ?>" target="_blank">🌐 Lien</a>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($real['temoignage_client']) ?></td>
                <td><?= htmlspecialchars($real['statistiques_resultats']) ?></td>
                <td><?= htmlspecialchars($real['tags']) ?></td>
                <td>
                    <?php if ($real['pdf_presentation']): ?>
                        <a href="<?= htmlspecialchars($real['pdf_presentation']) ?>" target="_blank">📄 PDF</a>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($real['status_publication']) ?></td>
                <td><?= $real['ordre_affichage'] ?></td>
                <td><?= $real['created_at'] ?></td>
                <td><?= $real['updated_at'] ?></td>
                <td>
                    <?php if ($real['icone']): ?>
                        <img src="<?= htmlspecialchars($real['icone']) ?>" alt="Icône" width="40">
                    <?php endif; ?>
                </td>
                <td><?= $real['date_creation'] ?></td>
                <td>
                    <a href="admin_modification_realisation.php?id=<?= $real['id'] ?>">✏️ Modifier</a> |
                    <a href="?delete=<?= $real['id'] ?>" onclick="return confirm('Supprimer cette réalisation ?')">🗑️ Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
