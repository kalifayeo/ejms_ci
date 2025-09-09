<?php
require_once '../includes/db.php';

// Supprimer une actualité si demandé
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $idToDelete = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM actualites WHERE id = ?");
    $stmt->execute([$idToDelete]);
    header("Location: admin_liste_actualite.php");
    exit;
}

// Récupérer toutes les actualités
$stmt = $pdo->query("SELECT * FROM actualites ORDER BY date_publication DESC");
$actualites = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Actualités</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
        }
        a.btn {
            display: inline-block;
            padding: 6px 12px;
            margin-right: 5px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.btn.delete {
            background-color: #e74c3c;
        }
        a.btn.add {
            background-color: #2ecc71;
            margin-bottom: 20px;
        }
        .truncate {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Liste des Actualités</h1>

        <a href="admin_modification_actualite.php" class="btn add">Ajouter une actualité</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Slug</th>
                    <th>Catégorie</th>
                    <th>Auteur</th>
                    <th>Date publication</th>
                    <th>Résumé</th>
                    <th>Contenu</th>
                    <th>Image</th>
                    <th>Galerie</th>
                    <th>Vidéo</th>
                    <th>Fichier</th>
                    <th>Tags</th>
                    <th>Vues</th>
                    <th>Status</th>
                    <th>Commentaires</th>
                    <th>Créé le</th>
                    <th>Modifié le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($actualites as $actu): ?>
                    <tr>
                        <td><?= $actu['id'] ?></td>
                        <td class="truncate"><?= htmlspecialchars($actu['titre']) ?></td>
                        <td><?= htmlspecialchars($actu['slug']) ?></td>
                        <td><?= htmlspecialchars($actu['categorie']) ?></td>
                        <td><?= htmlspecialchars($actu['auteur']) ?></td>
                        <td><?= htmlspecialchars($actu['date_publication']) ?></td>
                        <td class="truncate"><?= htmlspecialchars($actu['resume']) ?></td>
                        <td class="truncate"><?= htmlspecialchars(strip_tags($actu['contenu'])) ?></td>
                        <td><?= $actu['image'] ? "<img src='actualites/{$actu['image']}' width='50'>" : '—' ?></td>
                        <td><?= $actu['galerie_images'] ?></td>
                        <td><?= $actu['video_url'] ?></td>
                        <td><?= $actu['fichier_joint'] ? "<a href='../uploads/{$actu['fichier_joint']}' target='_blank'>Voir</a>" : '—' ?></td>
                        <td><?= htmlspecialchars($actu['tags']) ?></td>
                        <td><?= $actu['nombre_vues'] ?></td>
                        <td><?= $actu['status_publication'] ?></td>
                        <td><?= $actu['commentaires_actives'] ? 'Oui' : 'Non' ?></td>
                        <td><?= $actu['created_at'] ?></td>
                        <td><?= $actu['updated_at'] ?></td>
                        <td>
                            <a href="admin_modification_actualite.php?id=<?= $actu['id'] ?>" class="btn">Modifier</a>
                            <a href="admin_liste_actualite.php?delete=<?= $actu['id'] ?>" class="btn delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette actualité ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
