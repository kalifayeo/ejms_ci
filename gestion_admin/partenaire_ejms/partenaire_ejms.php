<?php
require_once '../includes/db.php';

// Suppression
if (isset($_GET['supprimer']) && is_numeric($_GET['supprimer'])) {
    $id = (int) $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM partenaires WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: partenaire_ejms/partenaire_ejms.php");
    exit;
}

// Récupération
$stmt = $pdo->query("SELECT * FROM partenaires ORDER BY date_ajout DESC");
$partenaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
  :root {
        --primary-color: #007bff;
        --primary-hover: #0056b3;
        --bg-light: #f4f6f9;
        --text-main: #333;
        --text-light: #666;
        --card-bg: #fff;
        --border-radius: 10px;
        --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .partenaires-wrapper {
        padding: 40px;
        background: var(--bg-light);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .partenaires-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
        flex-wrap: wrap;
    }

    .partenaires-header h2 {
        font-size: 28px;
        color: var(--text-main);
        margin-bottom: 5px;
    }

    .partenaires-header p {
        font-size: 15px;
        color: var(--text-light);
        margin-top: 0;
    }

    .ajouter-btn {
        background-color: var(--primary-color);
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: var(--border-radius);
        font-weight: 600;
        font-size: 14px;
        transition: background-color 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 123, 255, 0.2);
    }

    .ajouter-btn:hover {
        background-color: var(--primary-hover);
    }

    .partenaires-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    .partenaire-bloc {
        background: var(--card-bg);
        border-radius: var(--border-radius);
        padding: 20px;
        box-shadow: var(--box-shadow);
        display: flex;
        flex-direction: column;
        gap: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .partenaire-bloc:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    .partenaire-nom {
        font-size: 20px;
        font-weight: 600;
        color: var(--text-main);
    }

    .partenaire-bloc img {
        height: 60px;
        object-fit: contain;
        background: #fafafa;
        padding: 6px;
        border-radius: 6px;
        border: 1px solid #eee;
        max-width: 100%;
    }

    .partenaire-site a {
        display: inline-block;
        font-size: 14px;
        color: var(--primary-color);
        font-weight: 500;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .partenaire-site a:hover {
        color: var(--primary-hover);
        text-decoration: underline;
    }

    .partenaire-date {
        font-size: 13px;
        color: var(--text-light);
    }

    .partenaire-actions {
        margin-top: 8px;
    }

    .partenaire-actions a {
        font-size: 14px;
        margin-right: 15px;
        color: #444;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .partenaire-actions a:hover {
        color: var(--primary-hover);
        text-decoration: underline;
    }
</style>

<div class="partenaires-wrapper">
    <div class="partenaires-header">
        <div>
            <h2>Nos partenaires</h2>
            <p>Voici la liste des partenaires enregistrés sur la plateforme.</p>
        </div>
        <a class="ajouter-btn" href="admin.php?page=partenaire_ejms/admin_modifier_partenaire">+ Ajouter un partenaire</a>
    </div>

    <?php if (count($partenaires) > 0): ?>
        <div class="partenaires-grid">
            <?php foreach ($partenaires as $partenaire): ?>
                <div class="partenaire-bloc">
                    <div class="partenaire-nom"><?= htmlspecialchars($partenaire['nom']) ?></div>

                    <?php if (!empty($partenaire['logo'])): ?>
                        <img src="partenaire_ejms/partenaires/<?= htmlspecialchars($partenaire['logo']) ?>" alt="Logo de <?= htmlspecialchars($partenaire['nom']) ?>">
                    <?php else: ?>
                        <div style="font-size: 12px; color: #aaa;">Aucun logo</div>
                    <?php endif; ?>

                    <div class="partenaire-site">
                        <a href="<?= htmlspecialchars($partenaire['lien_site']) ?>" target="_blank">Visiter le site</a>
                    </div>

                    <div class="partenaire-date">Ajouté le : <?= htmlspecialchars($partenaire['date_ajout']) ?></div>

                    <div class="partenaire-actions">
                        <a href="admin.php?page=partenaire_ejms/admin_modifier_partenaire&id=<?= $partenaire['id'] ?>">Modifier</a>
                        |
                        <a href="partenaire_ejms.php?supprimer=<?= $partenaire['id'] ?>" onclick="return confirm('Confirmer la suppression ?');">Supprimer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Aucun partenaire trouvé.</p>
    <?php endif; ?>
</div>
