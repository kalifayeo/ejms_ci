<?php
require_once '../includes/db.php';

// Suppression AJAX
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $idToDelete = (int)$_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM actualites WHERE id = ?");
    $success = $stmt->execute([$idToDelete]);
    echo json_encode(['success' => $success]);
    exit;
}

// Récupération des actualités
$stmt = $pdo->query("SELECT * FROM actualites ORDER BY date_publication DESC");
$actualites = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .actualites-container {
        font-family: 'Segoe UI', sans-serif;
        padding: 40px;
        background-color: #f4f7f6;
        color: #333;
    }

    .actualites-container h2 {
        color: #4CAF50;
        font-size: 28px;
        margin-bottom: 10px;
        position: relative;
    }

    .actualites-container h2::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background-color: #ff7f00;
        margin-top: 8px;
        border-radius: 2px;
    }

    .intro {
        margin-bottom: 30px;
        font-size: 16px;
        color: #555;
        line-height: 1.6;
    }

    .btn-add {
        display: inline-block;
        background: linear-gradient(to right, #ff7f00, #ffa733);
        color: white;
        padding: 12px 24px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    }

    .menu-list {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
    }

    .menu-card {
        background-color: white;
        border-left: 6px solid #4CAF50;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.07);
        padding: 20px;
        width: calc(33.333% - 20px);
        min-width: 280px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }

    .menu-card h3 {
        margin-top: 0;
        color: #ff7f00;
        font-size: 20px;
    }

    .menu-info p {
        margin: 6px 0;
        font-size: 15px;
        color: #555;
    }

    .menu-info p strong {
        color: #333;
    }

    .menu-actions {
        margin-top: 20px;
    }

    .menu-actions a {
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 5px;
        margin-right: 10px;
        font-size: 14px;
        display: inline-block;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-edit {
        background-color: #4CAF50;
        color: white;
    }

    .btn-edit:hover {
        background-color: #43a047;
        transform: scale(1.05);
    }

    .btn-delete {
        background-color: #f44336;
        color: white;
    }

    .btn-delete:hover {
        background-color: #e53935;
        transform: scale(1.05);
    }

    @media (max-width: 900px) {
        .menu-card {
            width: 100%;
        }
    }
</style>

<div class="actualites-container">
    <h2>📰 Gestion des Actualités</h2>
    <p class="intro">
        Retrouvez ci-dessous la liste des actualités actuellement publiées. Vous pouvez en ajouter de nouvelles, modifier ou supprimer celles déjà existantes.
    </p>

    <a href="admin.php?page=actualite_ejms/admin_modification_actualite" class="btn-add">➕ Ajouter une actualité</a>

    <div class="menu-list">
        <?php foreach ($actualites as $actu): ?>
            <div class="menu-card" id="row-<?= $actu['id'] ?>">
                <h3><?= htmlspecialchars($actu['titre']) ?></h3>
                <div class="menu-info">
                    <p><strong>Date de publication :</strong> <?= htmlspecialchars($actu['date_publication']) ?></p>
                    <p><strong>Auteur :</strong> <?= htmlspecialchars($actu['auteur']) ?></p>
                    <p><strong>Catégorie :</strong> <?= htmlspecialchars($actu['categorie']) ?></p>
                    <p><strong>Résumé :</strong> <?= htmlspecialchars($actu['resume']) ?></p>
                    <p><strong>Contenu :</strong> <?= htmlspecialchars(strip_tags($actu['contenu'])) ?></p>
                    <p><strong>Tags :</strong> <?= htmlspecialchars($actu['tags']) ?></p>
                    <p><strong>Vues :</strong> <?= $actu['nombre_vues'] ?></p>
                    <p><strong>Statut :</strong> <?= $actu['status_publication'] ?></p>
                    <p><strong>Commentaires :</strong> <?= $actu['commentaires_actives'] ? 'Oui' : 'Non' ?></p>
                    <p><strong>Fichier joint :</strong>
    <?php 
    $fichier = $actu['fichier_joint'];
    $fichierPath = "actualite_ejms/fichiers/" . $fichier;
    if (!empty($fichier) && file_exists($fichierPath)) {
        echo "<a href='$fichierPath' target='_blank'>📎 Voir le document</a>";
    } else {
        echo "— Aucun document joint —";
    }
    ?>
</p>

<p><strong>Image :</strong><br>
    <?php 
    $image = $actu['image'];
    $imagePath = "actualite_ejms/actualites/" . $image;
    if (!empty($image) && file_exists($imagePath)) {
        echo "<img src='$imagePath' alt='Image actualité' style='max-width:120px; border-radius: 6px;'>";
    } else {
        echo "<img src='https://via.placeholder.com/120x80?text=No+Image' alt='Aucune image'>";
    }
    ?>
</p>

                </div>
                <div class="menu-actions">
                    <a href="admin.php?page=actualite_ejms/admin_modification_actualite&id=<?= $actu['id'] ?>" class="btn-edit">✏️ Modifier</a>
                    <a href="#" class="btn-delete" onclick="deleteActu(<?= $actu['id'] ?>); return false;">🗑️ Supprimer</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function deleteActu(id) {
    if (confirm("Voulez-vous vraiment supprimer cette actualité ?")) {
        fetch(window.location.pathname + "?delete_id=" + id)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('row-' + id).remove();
                } else {
                    alert("Erreur lors de la suppression.");
                }
            }).catch(error => {
                console.error("Erreur AJAX :", error);
                alert("Erreur réseau.");
            });
    }
}
</script>
