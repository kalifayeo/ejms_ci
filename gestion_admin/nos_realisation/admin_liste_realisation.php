<?php
require_once '../includes/db.php'; // Connexion à la base de données

// Suppression d'une réalisation
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM nos_realisation WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin.php?page=nos_realisation/admin_liste_realisation');
    exit();
}

// Récupération de toutes les réalisations
$stmt = $pdo->prepare("SELECT * FROM nos_realisation ORDER BY ordre_affichage ASC, created_at DESC");
$stmt->execute();
$realisations = $stmt->fetchAll();
?>

<style>
    h1 {
        text-align: center;
        color: #e67e22;
        font-size: 2.5em;
        margin-bottom: 10px;
        animation: fadeInDown 1s ease-in-out;
    }

    .intro {
        text-align: center;
        font-size: 1.1em;
        color: #555;
        margin-bottom: 20px;
    }

    a {
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-add {
        display: inline-block;
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: bold;
        margin: 0 auto 30px auto;
        display: block;
        width: fit-content;
        animation: fadeIn 1s ease;
    }

    .btn-add:hover {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        transform: translateY(-3px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .realisation-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 20px;
    }

    .realisation-card {
        background: #fff;
        border-left: 5px solid #e67e22;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s, box-shadow 0.3s;
        position: relative;
        animation: fadeInUp 0.6s ease-in-out;
    }

    .realisation-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
    }

    .realisation-card h3 {
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .realisation-info p {
        margin: 8px 0;
        line-height: 1.5;
        color: #444;
    }

    .realisation-info img {
        margin-top: 8px;
        border-radius: 6px;
    }

    .realisation-actions {
        margin-top: 15px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .btn-edit,
    .btn-delete {
        flex: 1;
        padding: 10px;
        border-radius: 6px;
        text-align: center;
        font-weight: bold;
        color: white;
    }

    .btn-edit {
        background-color: #f39c12;
    }

    .btn-edit:hover {
        background-color: #e67e22;
    }

    .btn-delete {
        background-color: #e74c3c;
    }

    .btn-delete:hover {
        background-color: #c0392b;
    }

    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }

    @keyframes fadeInDown {
        from {opacity: 0; transform: translateY(-20px);}
        to {opacity: 1; transform: translateY(0);}
    }

    @keyframes fadeInUp {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }

    @media (max-width: 600px) {
        .btn-add {
            width: 100%;
            text-align: center;
        }

        .realisation-actions {
            flex-direction: column;
        }

        .btn-edit, .btn-delete {
            width: 100%;
        }
    }
</style>

<h1>🛠️ Gestion des Réalisations</h1>

<p class="intro">
    Retrouvez ci-dessous la liste des réalisations enregistrées. Vous pouvez en ajouter de nouvelles, modifier ou supprimer celles déjà existantes.
</p>

<a href="admin.php?page=nos_realisation/admin_modification_realisation" class="btn-add">➕ Ajouter une Réalisation</a>

<div class="realisation-list">
    <?php foreach ($realisations as $real): ?>
        <div class="realisation-card">
            <h3><?= htmlspecialchars($real['titre']) ?></h3>
            <div class="realisation-info">
                <p><strong>Description :</strong> <?= nl2br(htmlspecialchars($real['description'])) ?></p>
                <p><strong>Catégorie :</strong> <?= htmlspecialchars($real['categorie']) ?></p>
                <p><strong>Client :</strong> <?= htmlspecialchars($real['client']) ?></p>
                <p><strong>Technologies :</strong> <?= htmlspecialchars($real['technologies_utilisees']) ?></p>
                <p><strong>Tags :</strong> <?= htmlspecialchars($real['tags']) ?></p>
                <p><strong>Statut :</strong> <?= htmlspecialchars($real['status_publication']) ?></p>
                <p><strong>Ordre :</strong> <?= $real['ordre_affichage'] ?></p>
                <p><strong>Créé le :</strong> <?= $real['created_at'] ?></p>
                <p><strong>Mis à jour :</strong> <?= $real['updated_at'] ?></p>
                <p><strong>Date création :</strong> <?= $real['date_creation'] ?></p>

                <?php if ($real['image_couverture']): ?>
                    <p><strong>Image :</strong><br><img src="<?= htmlspecialchars($real['image_couverture']) ?>" width="120"></p>
                <?php endif; ?>

                <?php if ($real['icone']): ?>
                    <p><strong>Icône :</strong><br><img src="<?= htmlspecialchars($real['icone']) ?>" width="40"></p>
                <?php endif; ?>

                <?php if ($real['video_presentation']): ?>
                    <p><strong>Vidéo :</strong> <a href="<?= htmlspecialchars($real['video_presentation']) ?>" target="_blank">▶️ Voir</a></p>
                <?php endif; ?>

                <?php if ($real['lien_projet']): ?>
                    <p><strong>Lien :</strong> <a href="<?= htmlspecialchars($real['lien_projet']) ?>" target="_blank">🌐 Projet</a></p>
                <?php endif; ?>

                <?php if ($real['pdf_presentation']): ?>
                    <p><strong>PDF :</strong> <a href="<?= htmlspecialchars($real['pdf_presentation']) ?>" target="_blank">📄 Télécharger</a></p>
                <?php endif; ?>

                <?php if ($real['temoignage_client']): ?>
                    <p><strong>Témoignage :</strong> <?= htmlspecialchars($real['temoignage_client']) ?></p>
                <?php endif; ?>
            </div>

            <div class="realisation-actions">
                <a href="admin.php?page=nos_realisation/admin_modification_realisation&id=<?= $real['id'] ?>" class="btn-edit">✏️ Modifier</a>
                <a href="admin.php?page=nos_realisation/admin_liste_realisation&delete=<?= $real['id'] ?>" class="btn-delete" onclick="return confirm('Supprimer cette réalisation ?')">🗑️ Supprimer</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
